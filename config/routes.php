<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

/*
 * This file is loaded in the context of the `Application` class.
  * So you can use  `$this` to reference the application class instance
  * if required.
 */
return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);
        $builder->connect('/pages/*', 'Pages::display');
        $builder->fallbacks();
    });

    $routes->scope('/api', function (RouteBuilder $builder): void {
        $builder->setExtensions(['json']);

        $builder->connect('/articles', ['controller' => 'Articles', 'action' => 'index', 'prefix' => 'Api'], ['_method' => 'GET']);
        $builder->connect('/articles/:id', ['controller' => 'Articles', 'action' => 'view', 'prefix' => 'Api'], ['_method' => 'GET', 'pass' => ['id'], 'id' => '\d+']);
        $builder->connect('/articles', ['controller' => 'Articles', 'action' => 'add', 'prefix' => 'Api'], ['_method' => 'POST']);
        $builder->connect('/articles/:id', ['controller' => 'Articles', 'action' => 'edit', 'prefix' => 'Api'], ['_method' => ['PUT', 'PATCH'], 'pass' => ['id'], 'id' => '\d+']);
        $builder->connect('/articles/:id', ['controller' => 'Articles', 'action' => 'delete', 'prefix' => 'Api'], ['_method' => 'DELETE', 'pass' => ['id'], 'id' => '\d+']);
        $builder->connect('/articles/:id/publish', ['controller' => 'Articles', 'action' => 'publish', 'prefix' => 'Api'], ['_method' => 'POST', 'pass' => ['id'], 'id' => '\d+']);

        $builder->connect('/authors', ['controller' => 'Authors', 'action' => 'index', 'prefix' => 'Api'], ['_method' => 'GET']);
        $builder->connect('/authors/:id', ['controller' => 'Authors', 'action' => 'view', 'prefix' => 'Api'], ['_method' => 'GET', 'pass' => ['id'], 'id' => '\d+']);

        $builder->connect('/categories', ['controller' => 'Categories', 'action' => 'index', 'prefix' => 'Api'], ['_method' => 'GET']);
        $builder->connect('/categories/:id/articles', ['controller' => 'Categories', 'action' => 'articles', 'prefix' => 'Api'], ['_method' => 'GET', 'pass' => ['id'], 'id' => '\d+']);
    });
};
// api/v1 prefix routes
