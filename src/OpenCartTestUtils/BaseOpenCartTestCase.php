<?php

namespace Gbitstudio\OpenCartTestUtils;

use PHPUnit\Framework\TestCase;
use Mockery;

/**
 * Базовый класс для Unit тестов OpenCart
 */
abstract class BaseOpenCartTestCase extends TestCase
{
    /**
     * Очистка Mockery после каждого теста
     */
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Создает Registry Mock
     * 
     * @return Mockery\MockInterface
     */
    protected function createRegistryMock()
    {
        $registry = Mockery::mock('Registry');
        
        $config = Mockery::mock('Config');
        $config->shouldReceive('get')->andReturnUsing(function ($key) {
            return $key;
        })->byDefault();
        $config->shouldReceive('has')->andReturn(true)->byDefault();
        $registry->shouldReceive('get')->with('config')->andReturn($config)->byDefault();
        
        $load = Mockery::mock('Loader');
        $load->shouldReceive('model')->andReturnUsing(function ($path) use ($registry) {
            $modelName = 'model_' . str_replace('/', '_', (string)$path);
            $model = Mockery::mock('Model');
            $registry->shouldReceive('get')->with($modelName)->andReturn($model);
            return $model;
        })->byDefault();
        $load->shouldReceive('language')->andReturn([])->byDefault();
        $load->shouldReceive('view')->andReturn('')->byDefault();
        $load->shouldReceive('controller')->andReturnUsing(function($path, $data = []) {
            return '';
        })->byDefault();
        
        $registry->shouldReceive('get')->with('load')->andReturn($load)->byDefault();
        
        $registry->shouldReceive('get')->with('log')->andReturn($this->createLogMock())->byDefault();
        $registry->shouldReceive('get')->with('db')->andReturn($this->createDbMock())->byDefault();
        $registry->shouldReceive('get')->with('request')->andReturn($this->createRequestMock())->byDefault();
        $registry->shouldReceive('get')->with('response')->andReturn($this->createResponseMock())->byDefault();
        $registry->shouldReceive('get')->with('session')->andReturn($this->createSessionMock())->byDefault();
        $registry->shouldReceive('get')->with('document')->andReturn($this->createDocumentMock())->byDefault();
        $registry->shouldReceive('get')->with('language')->andReturn($this->createLanguageMock())->byDefault();
        $registry->shouldReceive('get')->with('url')->andReturn($this->createUrlMock())->byDefault();
        
        return $registry;
    }

    /**
     * Создает Mock логгера
     */
    protected function createLogMock()
    {
        $log = Mockery::mock('Log');
        $log->shouldReceive('write')->andReturn(null);
        return $log;
    }

    /**
     * Создает мок модели с заданными методами
     */
    protected function createModelMock(array $methods = [])
    {
        $model = Mockery::mock('Model');
        foreach ($methods as $method => $return) {
            if (is_callable($return)) {
                $model->shouldReceive($method)->andReturnUsing($return);
            } else {
                $model->shouldReceive($method)->andReturn($return);
            }
        }
        return $model;
    }

    /**
     * Создает Mock базы данных
     */
    protected function createDbMock()
    {
        $db = Mockery::mock('DB');
        $db->shouldReceive('query')->andReturn(new \stdClass())->byDefault();
        $db->shouldReceive('escape')->andReturnUsing(function($value) { return $value; })->byDefault();
        $db->shouldReceive('countAffected')->andReturn(0)->byDefault();
        $db->shouldReceive('getLastId')->andReturn(0)->byDefault();
        return $db;
    }

    /**
     * Создает Mock запроса
     */
    protected function createRequestMock()
    {
        $request = Mockery::mock('Request');
        $request->get = [];
        $request->post = [];
        $request->server = [];
        $request->cookie = [];
        $request->files = [];
        return $request;
    }

    /**
     * Создает Mock ответа
     */
    protected function createResponseMock()
    {
        $response = Mockery::mock('Response');
        $response->shouldReceive('addHeader')->byDefault();
        $response->shouldReceive('setOutput')->byDefault();
        $response->shouldReceive('redirect')->byDefault();
        return $response;
    }

    /**
     * Создает Mock сессии
     */
    protected function createSessionMock()
    {
        $session = Mockery::mock('Session');
        $session->data = [];
        return $session;
    }

    /**
     * Создает Mock документа
     */
    protected function createDocumentMock()
    {
        $document = Mockery::mock('Document');
        $document->shouldReceive('setTitle')->byDefault();
        $document->shouldReceive('setDescription')->byDefault();
        $document->shouldReceive('setKeywords')->byDefault();
        $document->shouldReceive('addLink')->byDefault();
        $document->shouldReceive('addStyle')->byDefault();
        $document->shouldReceive('addScript')->byDefault();
        return $document;
    }

    /**
     * Создает Mock языка
     */
    protected function createLanguageMock()
    {
        $language = Mockery::mock('Language');
        $language->shouldReceive('get')->andReturnUsing(function($key) { return $key; })->byDefault();
        $language->shouldReceive('load')->andReturn([])->byDefault();
        return $language;
    }

    /**
     * Создает Mock URL
     */
    protected function createUrlMock()
    {
        $url = Mockery::mock('Url');
        $url->shouldReceive('link')->andReturnUsing(function($route, $args = '', $secure = false) {
            return $route . ($args ? '&' . $args : '');
        })->byDefault();
        return $url;
    }

    /**
     * Вспомогательный метод для создания экземпляра контроллера или модели
     */
    protected function instantiateComponent(string $className, $registry = null)
    {
        if (!$registry) {
            $registry = $this->createRegistryMock();
        }
        
        return new $className($registry);
    }
}
