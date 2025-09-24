<?php

declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */

namespace App\Controller;

use NavbarCell;

use Cake\Controller\Controller;
use App\Model\Entity\ContactDonnee;
use App\Model\Entity\Contrat;
use App\Model\Entity\EpicerieVisite;
use App\Model\Entity\Famille;
use App\Model\Entity\Horaire;
use App\Model\Entity\Lien;
use App\Model\Entity\Permanence;
use App\Model\Entity\Personne;
use App\Model\Entity\Role;
use App\Model\Entity\Transaction;
use App\Model\Entity\Utilisateur;
use APP\Modek\Entity\Log;

use Cake\I18n\FrozenDate;
use Cake\I18n\FrozenTime;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link https://book.cakephp.org/4/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{

    #protected const TODAY = FrozenDate::now();
    #protected const NOW = FrozenTime::now();
    #protected $TODAY = FrozenDate::now();
    #protected $NOW = FrozenTime::now();

    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('FormProtection');`
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Authentication.Authentication');
        $this->loadComponent('RequestHandler');
        $this->loadComponent('Flash');
        $this->loadComponent('FormProtection');
        /*
        $this->loadComponent('Crud.Crud', [
            'actions' => [
                'Crud.Index',
                'Crud.View',
                'Crud.Add',
                'Crud.Edit',
                'Crud.Delete',
                'Crud.Lookup',
            ],
            'listeners' => [
                'CrudView.View',
                'Crud.Redirect',
                'Crud.RelatedModels',
                'Crud.Search',
                'CrudView.ViewSearch',
            ]
        ]);
        */
        $this->loadComponent('Authorization.Authorization', [
            'skipAuthorization' => []
        ]);
        date_default_timezone_set('Europe/Paris');

        # EP : definition constantes TODAY et NOW pour tous les controleurs (tous très dépendants du temps)
        # PB : Objet en php7 MAIS string en php8 !!!
        #define("TODAY", FrozenDate::now());
        #define("NOW", FrozenTime::now());
        #debug(TODAY);
        $this->TODAY = FrozenDate::now();
        $this->NOW = FrozenTime::now();
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated(['login']);
        //debug($this->Authentication->getIdentity());
        $action = $this->getRequest()->getParam("action");
        # Does not enforce authentication or authorization on login and logout pages
        //debug($this->getRequest());
        if ($action == 'login' and $action == 'logout') {
            $this->Authorization->skipAuthorization();
        }

        #if ($action != 'login' and $action != 'logout' and $action != 'editSelf') { # Does not enforce authentication or authorization on login and logout pages
        else if (!in_array($action, ['login', 'logout', 'editSelf'])) { # Does not enforce authentication or authorization on login and logout pages
            if (is_null($this->Authentication->getIdentity())) { # Logs user out when autentication expired
                $this->redirect([
                    'controller'    => 'Utilisateurs',
                    'action'        => 'logout'
                ]);
            } else {
                if ($this->getName() == "Pages") # Does not enforce authorization on PagesController actions
                    $this->Authorization->skipAuthorization();
                elseif (in_array($this->getName(), ['EpicerieVisites', 'Rapports', 'Configuration', "RendezvousFoyers", "RendezvousCreneaux"])) {
                    // On ne fait rien (authorization check in controller)
                } else {
                    $entity_name = 'App\Model\Entity\\' . substr($this->getRequest()->getParam("controller"), 0, -1);
                    $this->Authorization->authorize(new $entity_name, $action);
                }
            }
        }
    } // beforeFilter()

    public function isAuthorized(Utilisateur $user)
    {
        return true;
    }

    /**
     * Créer et sauvegarde un log lié à l'utilisateur connecté avec comme description $action
     * 
     * @param String $action
     * 
     * @return true si le log s'est bien enregistré, false sinon
     */
    public function logDB(string $action = null, Utilisateur $user = null)
    {

        # equivalent : $user = isset($this->request->getAttribute('identity')) ? $this->request->getAttribute('identity') : null;
        if (is_null($user)) $user = $this->request->getAttribute('identity') ?? null;
        #debug($user);

        $log = $this->fetchTable('Logs')->newEmptyEntity();

        //Date
        $log->date = date('Y-m-d H:i:s');

        //Id Utilisateur
        $log->utilisateur_id = $user->id;

        //URL
        $url = $this->getRequest()->getRequestTarget();
        $url = preg_replace('#\?{1}redirect=[^ ]{0,}#', '', $url);

        //Sauvegarde de la description de l'action

        if (isset($url)) $log->description = "($url) ";
        if (isset($action)) $log->description .= $action;

        return $this->fetchTable('Logs')->save($log);
    }

    protected function getRequestDataForVisite(bool $vendeurSet = true, array $request_data = null)
    {

        if (is_null($request_data)) $request_data = $this->request->getData();
        /*
        $contrat = $this->getTableLocator()->get('Contrats')->find()->where(['id' => $this->request->getData()["contratId"]])->first();
        $permanence = $this->getTableLocator()->get('PlanningPermanences')->find()->where(['date' => $this->request->getData()["date"]])->first();
        if($vendeurSet){
            $vendeur = $this->getTableLocator()->get('Utilisateurs')->find()->where(['id' => $this->request->getData()["vendeur"]])->first();
        }
        */
        $contrat = $this->getTableLocator()->get('Contrats')->find()->where(['id' => $request_data["contratId"]])->first();
        $permanence = $this->getTableLocator()->get('PlanningPermanences')->find()->where(['date' => $request_data["date"]])->first();
        if ($vendeurSet) $vendeur = $this->getTableLocator()->get('Utilisateurs')->find()->where(['id' => $request_data["vendeur"]])->first();

        if (!isset($contrat) || !isset($permanence)) {
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé.", ['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/");
        }
        if ($vendeurSet && !isset($vendeur)) {
            $this->Flash->warning("<i data-feather='info'></i> Veuillez chosir un vendeur.", ['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/" . $permanence->date->format('dmy'));
        }

        $famille = $this->getTableLocator()->get('Familles')->find()->where(['id' => $contrat->famille_id])->contain(['Personnes', 'Personnes.Liens'])->first();
        if (!isset($famille)) {
            $this->Flash->error("<i data-feather='alert-circle'></i> La famille du contrat n'a pas été trouvée.", ['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/");
        }

        $data = [];
        $data['contrat'] = $contrat;
        $data['permanence'] =  $permanence;
        $data['famille'] = $famille;

        if ($vendeurSet) $data['vendeur'] = $vendeur;

        return $data;
    }
}
