<?php

namespace Kimet\Trade\Entities\Content;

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
use Bitrix\Main\ORM\Event;
use Bitrix\Main\ORM\EventResult;
use Bitrix\Main\DB\SqlExpression;

class CommentsTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_comments';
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
            new TextField(
                'UF_ENTITY_TYPE',
                [
                    'title' => "Тип сущности",
                ]
            ),
            new IntegerField(
                'UF_ENTITY_ID',
                [
                    'title' => "ID сущности",
                ]
            ),
            new BooleanField(
                'UF_NEED_MODERATE',
                [
                    'title' => "Нужна модерация?",
                ]
            ),
            new BooleanField(
                'UF_HIDDEN',
                [
                    'title' => "Скрыто?",
                ]
            ),
            new BooleanField(
                'UF_FAILED_MODERATION',
                [
                    'title' => "Не прошла модерацию?",
                ]
            ),
            new TextField(
                'UF_COMMENT',
                [
                    'title' => "Комментарий",
                ]
            ),
            new IntegerField(
                'UF_CNT_VIEWS',
                [
                    'title' => "Количество просмотров",
                ]
            ),
            new IntegerField(
                'UF_CNT_CHILDS',
                [
                    'title' => "Количество потомков",
                ]
            ),
            new IntegerField(
                'UF_PARENT_ID',
                [
                    'title' => "ID родителя",
                ]
            ),
            new DatetimeField(
                'UF_DATETIME',
                [
                    'title' => "Дата и время комментария",
                ]
            ),
            new IntegerField(
                'UF_USER',
                [
                    'title' => "ID пользователя",
                ]
            ),
            new IntegerField(
                'UF_RATING',
                [
                    'title' => "Рейтинг",
                ]
            ),
            new IntegerField(
                'UF_MARGIN_LEFT',
                [
                    'title' => "Левый отступ",
                ]
            ),
            new IntegerField(
                'UF_MARGIN_RIGHT',
                [
                    'title' => "Правый отступ",
                ]
            )
        ];
    }

    /**
     * Событие перед добавлением записи
     * Вычисляем UF_MARGIN_LEFT и UF_MARGIN_RIGHT
     */
    public static function onBeforeAdd(Event $event)
    {
        $result = new EventResult();
        $data = $event->getParameter("fields");

        // Если поля уже заданы вручную - пропускаем
        if (isset($data['UF_MARGIN_LEFT']) && isset($data['UF_MARGIN_RIGHT'])) {
            return $result;
        }

        $parentId = (int)($data['UF_PARENT_ID'] ?? 0);

        if ($parentId > 0) {
            // Это ответ на существующий комментарий
            $parent = self::getList([
                'select' => ['UF_MARGIN_RIGHT'],
                'filter' => ['=ID' => $parentId],
                'limit' => 1
            ])->fetch();

            if ($parent) {
                $right = (int)$parent['UF_MARGIN_RIGHT'];

                // Сдвигаем все значения справа от родителя
                self::shiftMargins($right, 2);

                // Устанавливаем значения для нового комментария
                $data['UF_MARGIN_LEFT'] = $right;
                $data['UF_MARGIN_RIGHT'] = $right + 1;
            } else {
                // Родитель не найден - делаем корневым
                $data['UF_PARENT_ID'] = 0;
                $data['UF_MARGIN_LEFT'] = self::getNextLeftMargin();
                $data['UF_MARGIN_RIGHT'] = $data['UF_MARGIN_LEFT'] + 1;
            }
        } else {
            // Это корневой комментарий
            $data['UF_MARGIN_LEFT'] = self::getNextLeftMargin();
            $data['UF_MARGIN_RIGHT'] = $data['UF_MARGIN_LEFT'] + 1;
        }

        // Обновляем данные в событии
        $result->modifyFields($data);
        return $result;
    }

    /**
     * Событие после добавления записи
     * Обновляем UF_CNT_CHILDS у родителя
     */
    public static function onAfterAdd(Event $event)
    {
        $data = $event->getParameter("fields");
        $parentId = (int)($data['UF_PARENT_ID'] ?? 0);

        if ($parentId > 0) {

            $tmpParentId = $parentId;
            while ($tmpParentId > 0) {

                $parent = self::getList([
                    'select' => ['UF_PARENT_ID'],
                    'filter' => ['=ID' => $tmpParentId],
                    'limit' => 1
                ])->fetch();

                if ($parent) {
                    self::update(
                        $tmpParentId,
                        ['UF_CNT_CHILDS' => new SqlExpression('COALESCE(?#, 0) + 1', 'UF_CNT_CHILDS')]
                    );
                    $tmpParentId = (int)$parent['UF_PARENT_ID'];
                } else break;
            }
        }

        $objectStat = \Kimet\Trade\Entities\Content\CommentsStatTable::getList([
            'select' => ['ID', 'UF_CNT_COMMENTS'],
            'filter' => [
                '=UF_ENTITY_TYPE' => $data['UF_ENTITY_TYPE'],
                '=UF_ENTITY_ID' => $data['UF_ENTITY_ID']
            ],
            'limit' => 1
        ])->fetchObject();

        if(!$objectStat) {

            $objectStat = \Kimet\Trade\Entities\Content\CommentsStatTable::createObject();
            $objectStat->setUfEntityType($data['UF_ENTITY_TYPE']);
            $objectStat->setUfEntityId($data['UF_ENTITY_ID']);
            $objectStat->setUfCntComments(1);

        } else {

            $objectStat->setUfCntComments($objectStat->getUfCntComments() + 1);
        }

        $objectStat->save();
    }

    /**
     * Событие перед удалением записи
     * Сдвигаем границы для удаляемого узла
     */
    public static function onBeforeDelete(Event $event)
    {
        $id = $event->getParameter("id")['ID'];

        $comment = self::getList([
            'select' => ['UF_MARGIN_LEFT', 'UF_MARGIN_RIGHT', 'UF_PARENT_ID'],
            'filter' => ['=ID' => $id],
            'limit' => 1
        ])->fetch();

        if ($comment) {
            $left = (int)$comment['UF_MARGIN_LEFT'];
            $right = (int)$comment['UF_MARGIN_RIGHT'];
            $width = $right - $left + 1;

            // Удаляем все дочерние комментарии
            self::deleteByFilter([
                '>=UF_MARGIN_LEFT' => $left,
                '<=UF_MARGIN_RIGHT' => $right
            ]);

            // Сдвигаем границы
            self::shiftMargins($left, -$width);

            $tmpParentId = (int)$comment['UF_PARENT_ID'];
            while ($tmpParentId > 0) {

                $parent = self::getList([
                    'select' => ['UF_PARENT_ID'],
                    'filter' => ['=ID' => $tmpParentId],
                    'limit' => 1
                ])->fetch();

                if ($parent) {
                    self::update(
                        $tmpParentId,
                        ['UF_CNT_CHILDS' => new SqlExpression('?# - 1', 'UF_CNT_CHILDS')]
                    );
                    $tmpParentId = (int)$parent['UF_PARENT_ID'];
                } else break;
            }

            $objectStat = \Kimet\Trade\Entities\Content\CommentsStatTable::getList([
                'select' => ['ID', 'UF_CNT_COMMENTS'],
                'filter' => [
                    '=UF_ENTITY_TYPE' => $data['UF_ENTITY_TYPE'],
                    '=UF_ENTITY_ID' => $data['UF_ENTITY_ID']
                ],
                'limit' => 1
            ])->fetchObject();

            if($objectStat) {

                $cnt = $objectStat->getUfCntComments() - 1;
                $objectStat->setUfCntComments($cnt >= 0 ? $cnt : 0);
                $objectStat->save();
            }
        }
    }

    /**
     * Сдвигает все границы в таблице на указанную величину
     *
     * @param int $from Начиная с какого значения
     * @param int $delta На сколько сдвинуть
     */
    private static function shiftMargins(int $from, int $delta)
    {
        if ($delta == 0) return;

        $connection = \Bitrix\Main\Application::getConnection();

        // Сдвигаем левые границы
        $connection->query(
            "UPDATE " . self::getTableName() .
            " SET UF_MARGIN_LEFT = UF_MARGIN_LEFT + {$delta} " .
            "WHERE UF_MARGIN_LEFT >= {$from}"
        );

        // Сдвигаем правые границы
        $connection->query(
            "UPDATE " . self::getTableName() .
            " SET UF_MARGIN_RIGHT = UF_MARGIN_RIGHT + {$delta} " .
            "WHERE UF_MARGIN_RIGHT >= {$from}"
        );
    }

    /**
     * Получает следующее свободное левое значение для нового корневого комментария
     *
     * @return int
     */
    private static function getNextLeftMargin(): int
    {
        $result = self::getList([
            'select' => ['MAX_UF_MARGIN_RIGHT'],
            'runtime' => [
                new \Bitrix\Main\ORM\Fields\ExpressionField(
                    'MAX_UF_MARGIN_RIGHT',
                    'MAX(%s)',
                    ['UF_MARGIN_RIGHT']
                )
            ]
        ])->fetch();

        return (int)($result['MAX_UF_MARGIN_RIGHT'] ?? 0) + 1;
    }

    /**
     * Получение всех комментариев с определением уровня вложенности
     *
     * @param array $filter Дополнительный фильтр
     * @return array Комментарии с уровнем вложенности
     */
    public static function getTree(array $filter = []): array
    {
        $result = self::getList([
            'select' => ['*'],
            'filter' => $filter,
            'order' => ['UF_MARGIN_LEFT' => 'ASC']
        ])->fetchAll();

        // Вычисляем уровень вложенности на основе границ
        $stack = [];
        foreach ($result as &$item) {
            $level = count($stack);
            while (!empty($stack) && $stack[count($stack) - 1] < $item['UF_MARGIN_RIGHT']) {
                array_pop($stack);
                $level = count($stack);
            }
            $item['LEVEL'] = $level;
            $stack[] = $item['UF_MARGIN_RIGHT'];
        }

        return $result;
    }
}