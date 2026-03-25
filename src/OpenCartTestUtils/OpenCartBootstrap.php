<?php

namespace Gbitstudio\OpenCartTestUtils;

/**
 * Класс для загрузки реального окружения OpenCart
 */
class OpenCartBootstrap
{
    private $rootDir;
    private $type; // 'admin' or 'catalog'

    public function __construct(string $rootDir, string $type = 'catalog')
    {
        $this->rootDir = rtrim($rootDir, '/') . '/';
        $this->type = $type;
    }

    /**
     * Загружает конфиг и инициализирует константы
     */
    public function bootstrap()
    {
        $configFile = $this->rootDir . ($this->type === 'admin' ? 'admin/' : '') . 'config.php';
        
        if (!file_exists($configFile)) {
            throw new \RuntimeException("OpenCart configuration file not found at $configFile");
        }

        require_once($configFile);

        // Инициализируем системные классы, если они еще не загружены
        if (!defined('DIR_SYSTEM')) {
            throw new \RuntimeException("DIR_SYSTEM not defined. Check your config.php.");
        }

        require_once(DIR_SYSTEM . 'startup.php');
    }

    /**
     * Создает реальный Registry с базовыми компонентами
     */
    public function createRegistry()
    {
        $registry = new \Registry();

        // Config
        $config = new \Config();
        $config->load('default');
        $config->load($this->type);
        $registry->set('config', $config);

        // Loader
        $loader = new \Loader($registry);
        $registry->set('load', $loader);

        // DB (если константы определены)
        if (defined('DB_HOSTNAME')) {
            $db = new \DB(DB_DRIVER, DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE, DB_PORT);
            $registry->set('db', $db);
        }

        // Request
        $registry->set('request', new \Request());

        // Response
        $response = new \Response();
        $response->addHeader('Content-Type: text/html; charset=utf-8');
        $registry->set('response', $response);

        // Session
        $session = new \Session($config->get('session_engine'), $registry);
        $registry->set('session', $session);

        // Cache
        $cache = new \Cache($config->get('cache_engine'), $config->get('cache_expire'));
        $registry->set('cache', $cache);

        // Document
        $registry->set('document', new \Document());

        // Language
        $language = new \Language($config->get('language_directory'));
        $language->load($config->get('language_directory'));
        $registry->set('language', $language);

        return $registry;
    }
}
