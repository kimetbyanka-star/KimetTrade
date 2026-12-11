<?php

namespace Kimet\Trade\Entities\Moex\Portfolio;

use Bitrix\Main\DB\SqlExpression;
use Bitrix\Main\ORM\Event;
use Bitrix\Main\SystemException;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DateField;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\BooleanField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

class SecuritiesPortfolioItemsTable extends DataManager
{
    public const OPERATION_BUY = 14;
    public const OPERATION_SELL = 15;
    public const MONEY_TICKER_ID = 0;

    public static function onAfterAdd(\Bitrix\Main\ORM\Event $event)
    {
        $fields = $event->getParameter('fields');

        $sign = match ((int)($fields['UF_OPERATION'] ?? 0)) {
            self::OPERATION_BUY => 1,
            self::OPERATION_SELL => -1,
            default => 0,
        };

        $key = [
            'UF_PORTFOLIO_ID' => (int)($fields['UF_PORTFOLIO_ID'] ?? 0),
            'UF_USER_ID' => (int)($fields['UF_USER_ID'] ?? 0),
        ];
        $volume = abs((float)($fields['UF_VOLUME'] ?? 0));

        if ($sign === 0 || $volume == 0 || in_array(0, $key, true)) {
            return;
        }

        $tickerId = (int)($fields['UF_TICKER_ID'] ?? 0);
        self::changePosition($key, $tickerId, (string)($fields['UF_TITLE'] ?? ''), $sign * $volume);

        // Сделка по самим деньгам уже учтена выше
        if ($tickerId === self::MONEY_TICKER_ID) {
            return;
        }

        $sum = abs((float)($fields['UF_SUM'] ?? 0)) ?: $volume * abs((float)($fields['UF_PRICE'] ?? 0));
        $commission = (float)($fields['UF_COM_BROCKER'] ?? 0) + (float)($fields['UF_COM_MARKET'] ?? 0);

        // Покупка: -(сумма + комиссии). Продажа: сумма - комиссии
        self::changePosition($key, self::MONEY_TICKER_ID, 'Деньги', -$sign * $sum - $commission);
    }

    private static function changePosition(array $key, int $tickerId, string $title, float $delta): void
    {
        $key['UF_TICKER_ID'] = $tickerId;

        $position = SecuritiesPortfolioTable::getList([
            'select' => ['ID'],
            'filter' => $key,
            'limit' => 1,
        ])->fetch();

        if ($position) {
            // Считаем в самой БД, чтобы параллельные операции не затирали друг друга
            $result = SecuritiesPortfolioTable::update($position['ID'], [
                'UF_VOLUME' => new SqlExpression('COALESCE(?#, 0) + ?f', 'UF_VOLUME', $delta),
            ]);
        } else {
            $result = SecuritiesPortfolioTable::add($key + [
                'UF_TITLE' => $title,
                'UF_VOLUME' => $delta,
            ]);
        }

        if (!$result->isSuccess()) {
            throw new SystemException(implode('; ', $result->getErrorMessages()));
        }
    }

    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_securities_portfolio_items';
    }

    /**
     * Returns entity map definition.
     *
     * @return array
     */
    public static function getMap()
    {
        return [
            new IntegerField(
                'ID',
                [
                    'primary' => true,
                    'autocomplete' => true,
                    'title' => "ID"
                ]
            ),
            new IntegerField(
                'UF_PORTFOLIO_ID',
                [
                    'title' => "ID портфеля",
                ]
            ),
            new IntegerField(
                'UF_USER_ID',
                [
                    'title' => "ID пользователя",
                ]
            ),
            new TextField(
                'UF_TITLE',
                [
                    'title' => "Наименование",
                ]
            ),
            new IntegerField(
                'UF_TICKER_ID',
                [
                    'title' => "Тикер",
                ]
            ),
            new IntegerField(
                'UF_OPERATION',
                [
                    'title' => "Тип операции",
                ]
            ),
            new FloatField(
                'UF_VOLUME',
                [
                    'title' => "Объем",
                ]
            ),
            new FloatField(
                'UF_PRICE',
                [
                    'title' => "Цена, руб.",
                ]
            ),
            new FloatField(
                'UF_NKD',
                [
                    'title' => "НКД, руб.",
                ]
            ),
            new FloatField(
                'UF_SUM',
                [
                    'title' => "Сумма",
                ]
            ),
            new FloatField(
                'UF_COM_BROCKER',
                [
                    'title' => "Комиссия брокера",
                ]
            ),
            new FloatField(
                'UF_COM_MARKET',
                [
                    'title' => "Комиссия биржи",
                ]
            ),
            new DatetimeField(
                'UF_DATETIME',
                [
                    'title' => "Дата и время",
                ]
            ),
        ];
    }
}

?>