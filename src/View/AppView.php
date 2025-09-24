<?php

declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     3.0.0
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */

namespace App\View;

/*
 * (EP)
 * Installation de Bootstrap-ui : voir https://github.com/FriendsOfCake/bootstrap-ui#appview-setup-using-uiview
 *
 * Il y a 2 methodes :
 * - (1) extend BootstrapUI\View\UIView
 * ou
 * - (2) use the trait
 *
 * On a utilisé la méthode (1)
 */


// Methode (1) - extend BootstrapUI\View\UIView

use BootstrapUI\View\UIView;

/**
 * Application View
 *
 * Your application's default view class
 *
 * @link https://book.cakephp.org/4/en/views.html#the-app-view
 */
class AppView extends UIView
{
    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading helpers.
     *
     * e.g. `$this->loadHelper('Html');`
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();
        $this->loadHelper('Menu');

        $template = $this->getTemplate();
        if ($template == "login" || $template == "logout") {
            $this->setLayout('login');
        } 
        else if ($template == "getDateFin" || $template == "genererBodyTablePermanence")
            $this->setLayout('ajax');
        else if ($this->request->getAttribute('identity') == null
                && $this->templatePath == "RendezvousFoyers"
                && in_array($template, (['add', 'edit', 'annulation', 'confirmation'])))
            $this->setLayout('rendezvous');
        else
            $this->setLayout('bootstrap_template');
    }
}



// Methode (2) - Use the trait

/*
use BootstrapUI\View\UIViewTrait;
use Cake\View\View;

class AppView extends View
{
    use UIViewTrait;

    /S*
     * Initialization hook method.
     S/
    public function initialize(): void
    {
        parent::initialize();

        // Call the initializeUI method from UIViewTrait
        $this->initializeUI();
    }
}
*/
