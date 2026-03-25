<?php

namespace Gbitstudio\OpenCartTestUtils;

/**
 * Класс для инициализации окружения OpenCart (константы и базовые заглушки)
 */
class OpenCartEnv
{
    /**
     * Инициализирует базовые константы OpenCart
     */
    public static function initConstants()
    {
        if (!defined('DIR_APPLICATION')) {
            define('DIR_APPLICATION', sys_get_temp_dir() . '/opencart/admin/');
        }
        if (!defined('DIR_CATALOG')) {
            define('DIR_CATALOG', sys_get_temp_dir() . '/opencart/catalog/');
        }
        if (!defined('DIR_IMAGE')) {
            define('DIR_IMAGE', sys_get_temp_dir() . '/opencart/image/');
        }
        if (!defined('DIR_SYSTEM')) {
            define('DIR_SYSTEM', sys_get_temp_dir() . '/opencart/system/');
        }
        if (!defined('DIR_STORAGE')) {
            define('DIR_STORAGE', sys_get_temp_dir() . '/opencart/storage/');
        }
        if (!defined('DIR_MODIFICATION')) {
            define('DIR_MODIFICATION', DIR_STORAGE . 'modification/');
        }
        if (!defined('DIR_CACHE')) {
            define('DIR_CACHE', DIR_STORAGE . 'cache/');
        }
        if (!defined('DIR_LOGS')) {
            define('DIR_LOGS', DIR_STORAGE . 'logs/');
        }
        if (!defined('DIR_CONFIG')) {
            define('DIR_CONFIG', DIR_SYSTEM . 'config/');
        }
        if (!defined('HTTP_SERVER')) {
            define('HTTP_SERVER', 'http://localhost/');
        }
        if (!defined('HTTPS_SERVER')) {
            define('HTTPS_SERVER', 'https://localhost/');
        }
    }

    /**
     * Инициализирует базовые классы-заглушки для OpenCart
     */
    public static function initBaseClasses()
    {
        if (!class_exists('\Registry')) {
            eval('class Registry {
                private $data = [];
                public function get($key) { return $this->data[$key] ?? null; }
                public function set($key, $value) { $this->data[$key] = $value; }
                public function has($key) { return isset($this->data[$key]); }
            }');
        }

        if (!class_exists('\Controller')) {
            eval('abstract class Controller {
                protected $registry;
                public function __construct($registry) { $this->registry = $registry; }
                public function __get($key) { return $this->registry->get($key); }
                public function __set($key, $value) { $this->registry->set($key, $value); }
            }');
        }

        if (!class_exists('\Model')) {
            eval('abstract class Model {
                protected $registry;
                public function __construct($registry) { $this->registry = $registry; }
                public function __get($key) { return $this->registry->get($key); }
                public function __set($key, $value) { $this->registry->set($key, $value); }
            }');
        }
        
        if (!class_exists('\Config')) {
            eval('class Config {
                private $data = [];
                public function get($key) { return $this->data[$key] ?? null; }
                public function set($key, $value) { $this->data[$key] = $value; }
                public function has($key) { return isset($this->data[$key]); }
                public function load($filename) {}
            }');
        }

        if (!class_exists('\Session')) {
            eval('class Session {
                public $data = [];
                public function __construct($session_id = "") { $this->session_id = $session_id; }
                public function getId() { return $this->session_id; }
            }');
        }

        if (!class_exists('\Language')) {
            eval('class Language {
                private $directory;
                private $data = [];
                public function __construct($directory = "") { $this->directory = $directory; }
                public function get($key) { return $this->data[$key] ?? $key; }
                public function set($key, $value) { $this->data[$key] = $value; }
                public function load($filename) { return $this->data; }
            }');
        }

        if (!class_exists('\Document')) {
            eval('class Document {
                private $title;
                private $description;
                private $keywords;
                private $links = [];
                private $styles = [];
                private $scripts = [];
                public function setTitle($title) { $this->title = $title; }
                public function getTitle() { return $this->title; }
                public function setDescription($description) { $this->description = $description; }
                public function getDescription() { return $this->description; }
                public function setKeywords($keywords) { $this->keywords = $keywords; }
                public function getKeywords() { return $this->keywords; }
                public function addLink($href, $rel) { $this->links[$href] = ["href" => $href, "rel" => $rel]; }
                public function getLinks() { return $this->links; }
                public function addStyle($href, $rel = "stylesheet", $media = "screen") { $this->styles[$href] = ["href" => $href, "rel" => $rel, "media" => $media]; }
                public function getStyles() { return $this->styles; }
                public function addScript($href, $position = "header") { $this->scripts[$position][$href] = $href; }
                public function getScripts($position = "header") { return $this->scripts[$position] ?? []; }
            }');
        }

        if (!class_exists('\DB')) {
            eval('class DB {
                private $adaptor;
                public function __construct($adaptor, $hostname, $username, $password, $database, $port = NULL) {}
                public function query($sql, $params = []) { return new stdClass(); }
                public function escape($value) { return $value; }
                public function countAffected() { return 0; }
                public function getLastId() { return 0; }
                public function connected() { return true; }
            }');
        }

        if (!class_exists('\Request')) {
            eval('class Request {
                public $get = [];
                public $post = [];
                public $cookie = [];
                public $files = [];
                public $server = [];
                public function __construct() {
                    $this->get = $_GET;
                    $this->post = $_POST;
                    $this->cookie = $_COOKIE;
                    $this->files = $_FILES;
                    $this->server = $_SERVER;
                }
            }');
        }

        if (!class_exists('\Response')) {
            eval('class Response {
                private $headers = [];
                private $level = 0;
                private $output;
                public function addHeader($header) { $this->headers[] = $header; }
                public function redirect($url, $status = 302) { header("Location: " . $url, true, $status); exit; }
                public function setCompression($level) { $this->level = $level; }
                public function getOutput() { return $this->output; }
                public function setOutput($output) { $this->output = $output; }
                public function output() { echo $this->output; }
            }');
        }
    }
}
