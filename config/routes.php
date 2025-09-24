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


$routes->scope('/', function (RouteBuilder $builder) {

    //$builder->connect('/'                               , 'Familles::index');
    $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'Home']);

    $builder->connect('/BeneficiairesUdaf', 'Familles::indexUdaf');
    $builder->connect('/Beneficiaires', 'Familles::index');
    $builder->connect('/Beneficiaires/Daily/', 'Familles::viewDailyList');
    $builder->connect('/Beneficiaires/Daily/{pfDate}', 'Familles::viewDailyList')
        ->setPatterns(['pfDate' => '[0-9]{6}'])
        ->setPass(['pfDate']);
    $builder->connect('/Beneficiaires/creation', 'Familles::add');
    $builder->connect('/Beneficiaires/modification/{id}', 'Familles::modify')
        ->setPatterns(['id' => '\d+'])
        ->setPass(['id']);
    $builder->connect('/Beneficiaires/suppression', 'Familles::delete');

    //$builder->connect('/'                               , 'Contrats::index');
    $builder->connect('/Contrats', 'Contrats::index');
    $builder->connect('/Contrats/creation', 'Contrats::add');
    $builder->connect('/Contrats/modification/{id}', 'Contrats::modify')
        ->setPatterns(['id' => '\d+'])
        ->setPass(['id']);
    $builder->connect('/Contrats/suppression', 'Contrats::delete');

    $builder->connect('/Familles', 'Familles::index');
    $builder->connect('/Familles/creation', 'Familles::add');
    $builder->connect('/Familles/modification/{id}', 'Familles::modify')
        ->setPatterns(['id' => '\d+'])
        ->setPass(['id']);
    $builder->connect('/Familles/suppression', 'Familles::delete');
    $builder->connect('/Familles/recherche', 'Familles::search');

    $builder->connect('/Utilisateurs', 'Utilisateurs::index');
    $builder->connect('/Utilisateurs/creation', 'Utilisateurs::add');
    $builder->connect('/Utilisateurs/modification/{id}', 'Utilisateurs::modify')
        ->setPatterns(['id' => '\d+'])
        ->setPass(['id']);
    $builder->connect('/Utilisateurs/suppression', 'Utilisateurs::delete');

    $builder->connect('/RendezvousFoyers', 'RendezvousFoyers::index');
    $builder->connect('/prendre-un-rendez-vous', 'RendezvousFoyers::add');

    $builder->connect('/annuler-rendez-vous/{annulation_token}', 'RendezvousFoyers::annulation')
        ->setPass(['annulation_token']);

    $builder->connect('/modifier-rendez-vous/{modification_token}', 'RendezvousFoyers::edit')
        ->setPass(['modification_token']);

    $builder->connect('/confirmation-rendez-vous/{confirmation_token}', 'RendezvousFoyers::confirmation')
        ->setPass(['confirmation_token']);



    #Login & Logout
    $builder->connect('/Login', 'Utilisateurs::login');
    $builder->connect('/Logout', 'Utilisateurs::logout');
    $builder->connect('/Home', ['controller' => 'Pages', 'action' => 'display', 'Home']);

    $builder->connect('/Planning', 'PlanningPermanences::index');
    $builder->connect('/Planning/Config', 'PlanningPermanences::config');
    $builder->connect('/Familles/Absent/{familleId}', 'Familles::absent')
        ->setPass(['familleId']);
    $builder->connect('/Planning/{pfAnnee}', 'PlanningPermanences::index')
        ->setPatterns(['pfAnnee' => '[12][0-9]{3}'])
        ->setPass(['pfAnnee']);
    $builder->connect('/Config', ['controller' => 'Configuration', 'action' => 'vendeurs']);

    $builder->fallbacks();
});

#Crud-view pages
//$routes->scope('/crud', function (RouteBuilder $builder) {
//    $builder->connect('/contrats/{action}'     , ['controller' => 'Contrats']);
//    $builder->connect('/visites/{action}'      , ['controller' => 'EpicerieVisites']);
//    $builder->connect('/familles/{action}'     , ['controller' => 'Familles']);
//    $builder->connect('/personnes/{action}'    , ['controller' => 'Personnes']);
//    $builder->connect('/roles/{action}'        , ['controller' => 'Roles']);
//    $builder->connect('/utilisateurs/{action}/{id}' , ['controller' => 'Utilisateurs'])
//        ->setPatterns(['id' => '\d+'])
//        ->setPass(['id'])
//    ;
//
//    $builder->fallbacks();
//});
