<?php

namespace Kimet\Trade;

use Monolog\Level;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Kimet\Trade\Monolog\Handler\BitrixHlblHandler;
use SergiX44\Nutgram\Nutgram;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;
use Symfony\Component\Cache\Psr16Cache;
use SergiX44\Nutgram\Configuration;
use Bitrix\Main\EventManager;

use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\UserTable;

class Application
{
    private static ?Application $instance = null;
    private $logger;
    private $currentUserObject = null;
    private static $iblockByCodes = [
        "Indicators" => 9,
        "IndicatorVariants" => 10,
        "AIChats" => 8,
        "Tickers" => 5,
        "TradingPlatforms" => 3,
        "Products" => 11,
        "News" => 6,
        "Parsers" => 7,
        "ContentPlatforms" => 4,
        "MarketReviews" => 15
    ];

    private function __construct()
    {
        \Bitrix\Main\Loader::includeModule('iblock');
        $this->loadDependencies();
        $this->initLogger();
    }

    public static function getIblockId($code): int
    {
        return self::$iblockByCodes[$code];
    }

    public static function getInstance(): Application
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public static function getNutgramInstance():Nutgram
    {
        $psr6Cache = new FilesystemAdapter();
        $psr16Cache = new Psr16Cache($psr6Cache);

        $bot = new Nutgram(Application::getEnvConfigParam('telegram-bot.token'), new Configuration(
            cache: $psr16Cache
        ));

        return $bot;
    }

    public static function getMaxBotInstance():\BushlanovDev\MaxMessengerBot\Api
    {

        $rawLogger = new Logger('raw_logger');
        $rawLogger->pushHandler(new StreamHandler($_SERVER["DOCUMENT_ROOT"] . '/bots/logs/max.log', Logger::DEBUG));

        $token = Application::getEnvConfigParam('max-bot.token');
        $bot = new \BushlanovDev\MaxMessengerBot\Api($token, null, null, $rawLogger);
        //$bot = new \PHPMaxBot($token);

        return $bot;
    }

    public static function getEnvConfigParam(string $name, $default = null)
    {
        global $envConfig;

        $value = $envConfig;
        $namePath = explode('.', $name);
        if(is_array($namePath) && count($namePath) > 0) {
            foreach ($namePath as $path) {
                if (isset($value[$path])) $value = $value[$path];
                else return $default;
            }
        }

        return $value;
    }

    public static function getQueuesBrokerExchange(string $name, string $queue = null)
    {
        return self::getEnvConfigParam("queues-broker.prefix").$name.($queue ? '.'.$queue : '');
    }

    public static function addTask($class, $type, $queue, $params = [])
    {
        $data = [
            'command' => $class,
            'params' => $params
        ];

        $task = new $class();
        $task->queueTask(Application::getQueuesBrokerExchange($queue), $type, $data, true);
        $task->destroy();
    }

    public function currentUserObjectInited()
    {
        return !is_null($this->currentUserObject);
    }

    private function initUser()
    {

        if (!$this->currentUserObjectInited()) {

            $currentUser = CurrentUser::get();
            $userId = $currentUser->getId();

            if ($userId > 0) {

                $this->currentUserObject = UserTable::getList([
                    'select' => ['ID', 'PERSONAL_PHOTO'],
                    'filter' => ['ID' => $userId]
                ])->fetchObject();
            }
        }
    }

    public function getCurrentUserPersonalPhoto($width = 100, $height = 100)
    {
        $this->initUser();

        if ($this->currentUserObject > 0) {

            $photoId = $this->currentUserObject->getPersonalPhoto();
            if($photoId > 0) {

                $photoSrc = \CFile::ResizeImageGet(
                    $this->currentUserObject->getPersonalPhoto(),
                    ["width" => $width, "height" => $height],
                    BX_RESIZE_IMAGE_PROPORTIONAL,
                    true
                )["src"];

                return $photoSrc;
            }
        }

        return null;
    }

    private function loadDependencies(): void
    {
        //$autoload = __DIR__ . '/../vendor/autoload.php';
        //if (file_exists($autoload)) require_once $autoload;

        include_once __DIR__ . '/../config.php';
        include_once __DIR__ . '/FileLoader.php';

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/permissions',
            ['Core.php']
        );


        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/helpers/moex',
            ['AbstractEntry.php', 'ValidationTrait.php', 'Market.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/helpers/http'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/helpers/algoritm'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/helpers/realty'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/helpers/tbank'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/data',
            ['Data.php', 'Collection.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/helpers/system'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/ai/router',
            ['Data.php', 'Collection.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/entities/base',
            ['ElementsCollection.php', 'SectionsCollection.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/entities/content',
            ['ContentPlatformsElementTable.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/entities/helpers'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/entities/telegram'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/entities/max'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/entities/tickers',
            ['ContentPlatformsElementTable.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/entities/indicators',
            ['ContentPlatformsElementTable.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/entities/moex',
            ['ContentPlatformsElementTable.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/tasks',
            ['BaseTask.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/parsers',
            ['BaseParser.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/connectors',
            ['BaseConnector.php', 'BaseHttpConnector.php', 'JsonHttpConnector.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/log'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/bots/telegram/helpers'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/bots/telegram/conversations'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/bots/telegram/manager'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/bots/max/helpers'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/bots/max/conversations'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/bots/max/callbacks'
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/indicators',
            ['CoreIndicator.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/components/forms',
            ['AbstractForm.php', 'AbstractFormController.php', 'AbstractValidator.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/events',
            ['AbstractEvent.php']
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/repository',
            []
        );

        FileLoader::includeFromDirectory(
            $_SERVER['DOCUMENT_ROOT'] . '/local/lib/usecase/realty',
            []
        );
    }

    private function initLogger(): void
    {
        $this->logger = new Logger('app');
        $this->logger->pushHandler(new BitrixHlblHandler(
            2,
            Logger::DEBUG,
            true
        ));
    }

    public function getLogger()
    {
        return $this->logger;
    }

    public function attachEventListener(string $module, string $eventName, string $class, string $function = "execute"): void
    {
        $handler = EventManager::getInstance()->addEventHandler(
            $module,
            $eventName,
            [
                $class,
                $function
            ]
        );
    }

    /**
     * Функция для склонения слов после числительных
     *
     * @param int $number Число
     * @param array $forms Массив форм слова [1, 2, 5]
     * @param bool $includeNumber Включать число в результат
     * @return string
     */
    public static function plural($number, $forms, $includeNumber = true) {
        $number = abs($number);
        $result = '';

        if ($includeNumber) {
            $result .= $number . ' ';
        }

        // Правила склонения для русского языка
        $mod100 = $number % 100;
        $mod10 = $number % 10;

        if ($mod100 >= 11 && $mod100 <= 19) {
            $result .= $forms[2]; // множественное число (5 книг)
        } elseif ($mod10 == 1) {
            $result .= $forms[0]; // единственное число (1 книга)
        } elseif ($mod10 >= 2 && $mod10 <= 4) {
            $result .= $forms[1]; // 2,3,4 книги
        } else {
            $result .= $forms[2]; // множественное число
        }

        return $result;
    }
}
