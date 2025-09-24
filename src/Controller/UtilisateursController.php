<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\RendezvousFoyer;
use App\Model\Entity\Utilisateur;
use Cake\I18n\FrozenDate;
use Cake\I18n\FrozenTime;

/**
 * Utilisateurs Controller
 *
 * @property \App\Model\Table\UtilisateursTable $Utilisateurs
 * @method \App\Model\Entity\Utilisateur[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class UtilisateursController extends AppController
{


    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Paginator');
    }

    public function afficher_menu_par_role($menu, $userId)
    {
        $user = $this->Utilisateurs->get($userId, ['contain' => 'Roles']);
        $userRole = $this->Utilisateurs->Roles->find()->where(['id = ' => $user->role_id])->nom;

        $menuAfficheParRole = array(
            "benevoles"  => array("Administrateur", "Bénéficiaires Resp", "Président", "Secrétaire"),
            "nouveau_benevole"  => array("Administrateur", "Bénéficiaires Resp", "Président"),
            "liste_benevoles" => array("Administrateur", "Bénéficiaires Resp", "Président", "Secrétaire"),
            "liste_roles"   => array("Administrateur", "Bénéficiaires Resp", "Président", "Secrétaire"),
            "liste_equipes"   => array("Administrateur", "Bénéficiaires Resp", "Président", "Secrétaire"),
            "beneficiaires"  => array("Administrateur", "Bénéficiaires Resp", "Président", "Secrétaire"),
            "nouvelle_famille"  => array("Administrateur", "Bénéficiaires Resp"),
            "liste_generale" => array("Administrateur", "Bénéficiaires Resp", "Président", "Trésorier", "Commission", "CISP"),
            "liste_par_criteres"   => array("Administrateur", "Bénéficiaires Resp", "Président", "Trésorier", "Commission", "CISP"),
            "recherche"   => array("Administrateur", "Bénéficiaires Resp", "Président", "Trésorier", "Commission", "CISP"),
            "epicerie_achats"  => array("Administrateur", "Bénéficiaires Resp", "Préparateur", "Accueil", "Vendeur", "Caissier"),
            "configuration_planning"  => array("Administrateur", "Bénéficiaires Resp"),
            "planning_annuel" => array("Administrateur", "Bénéficiaires Resp", "Préparateur", "Accueil", "Vendeur", "Caissier"),
            "total_caisse"   => array("Administrateur", "Bénéficiaires Resp"),
            "statistiques"   => array("Administrateur", "Bénéficiaires Resp"),
            "rapports" => array("Administrateur", "Bénéficiaires Resp", "Préparateur", "Président", "Trésorier"),
            "rapport_trimestriel"   => array("Administrateur", "Bénéficiaires Resp", "Préparateur", "Président", "Trésorier"),
            "rapport_annuel"   => array("Administrateur", "Bénéficiaires Resp", "Préparateur", "Président", "Trésorier"),
        );

        return in_array($userRole, $menuAfficheParRole[$menu]);
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {

        if ($this->request->is(['get'])) {

            // Filtre par défaut = Actifs
            $filtreActif = 'Actifs';
            $TODAY = new FrozenTime(date('d-m-Y'));

            $form = $this->request->getQuery();
            if (isset($form['filters'])) $filtreActif = $form['filters'];

            // Exclure les Admin et trier
            $query = $this->Utilisateurs->find()
                /* ca bug, why ? !!!
                ->contain([
                    'Roles', 'Roles.Equipes'
                ])
                */
                ->where(['email !=' => 'admin@admin.default'])
                ->orderAsc('prenom');
            #debug($query);

            switch ($filtreActif) {

                case 'Inactifs':
                    $query->where([
                        'date_sortie <=' => $TODAY
                    ]);
                    break;

                case 'Actifs':
                case 'Actifs_Benevoles':
                case 'Actifs_Membres':
                case 'Actifs_Salaries':
                case 'Actifs_Civiques':
                case 'Actifs_Stagiaires':
                case 'Actifs_Benevoles_et_Membres':
                case 'Actifs_ni_Benevoles_ni_Membres':
                case 'Actifs_Anniversaires':

                    # Actifs
                    $query->where([
                        'OR' => ['date_sortie IS' => null, 'date_sortie >' => $TODAY]
                    ]);

                    # Répartition des actifs
                    switch ($filtreActif) {
                            # Et bénévoles
                        case 'Actifs_Benevoles':
                            $query->where(['is_benevole' => 1]);
                            break;
                            # Et Membre
                        case 'Actifs_Membres':
                            $query->where(['is_membre' => 1]);
                            break;
                        case 'Actifs_Salaries':
                            $query->where(['is_salarie' => 1]);
                            break;
                        case 'Actifs_Civiques':
                            $query->where(['is_service_civique' => 1]);
                            break;
                        case 'Actifs_Stagiaires':
                            $query->where(['is_stagiaire' => 1]);
                            break;
                            # Et Bénévole & Membre
                        case 'Actifs_Benevoles_et_Membres':
                            $query->where([
                                'is_benevole' => 1,
                                'is_membre' => 1
                            ]);
                            break;
                        case 'Actifs_ni_Benevoles_ni_Membres':
                            $query->where([
                                #'OR' => ['date_sortie IS' => null, 'date_sortie > ' => $NOW],
                                'is_benevole' => 0,
                                'is_membre' => 0,
                            ]);
                            break;
                            # Retourne les users dont le jour de naissance est compris entre le mois précédent et le mois suivant (du mois courant)
                        case 'Actifs_Anniversaires':
                            $TODAY = new FrozenDate('now');
                            #$TODAY = $TODAY->addMonth(-1);
                            $three_months = [
                                #$TODAY->addMonth(-3)->format('m'),
                                #$TODAY->addMonth(-2)->format('m'),
                                # mois précédent
                                $TODAY->addMonth(-1)->format('m'),
                                # mois en cours
                                $TODAY->format('m'),
                                # mois suivant
                                $TODAY->addMonth(1)->format('m'),
                                #$TODAY->addMonth(2)->format('m'),
                                #$TODAY->addMonth(3)->format('m'),
                            ];
                            #debug($three_months);
                            $query
                                ->where([
                                    "DATE_FORMAT(date_naissance,'%m') IN" => $three_months,
                                    #"DATE_FORMAT(date_naissance,'%m') AS mois IN" => $three_months,
                                ]);
                            # OVERWRITE pour supprimer le tri par défaut sur le prénom
                            #->orderAsc("DATE_FORMAT(date_naissance,'%m-%d')", \Cake\ORM\Query::OVERWRITE)
                            break;
                    } # switch Actifs
                    break;

                    # All
                default:
                    $filtreActif = 'All';
                    #break;

            } # switch($filtreActif)

            #$this->Paginator->paginate = [
            $this->paginate = [
                'contain' => ['Roles', 'Roles.Equipes'],
                'limit' => 4000,
                //'order' => ['Utilisateurs.prenom' => 'ASC']
                /*
                # Définir la liste des colonnes TRIABLES (sortable)
                'sortableFields' => [
                    'id', 'title', 'Users.username', 'created'
                ],
                */
                # By default CakePHP limits the maximum number of rows that can be fetched to 100. 
                # If this default is not appropriate for your application, you can adjust it as part of the pagination options (for example reducing it to 10)
                'maxLimit' => 4000
            ];

            # On pagine AVANT de faire le traitement Anniversaires
            # car ce traitement Anniversaires (un sortBy) doit être fait sur un array (et non pas sur un Query) 
            $utilisateurs = $this->paginate($query);

            # Traitement spécifique si Anniversaires : 
            # Les 3 mois sélectionnés peuvent être 2,3,4 ou 6,7,8 => tri simple
            # Mais ça peut aussi être 11,12,1 ou 12,1,2 => tri complexe (12 avant 1)
            # Dans ce cas, on soustrait 12 à tous les mois >=11, donc :
            # 11 devient -1
            # 12 devient 0
            # 1 reste 1
            # 2 reste 2
            # ...
            # Et on fait le tri sur ce nouveau critère (qu'on appelle neworder)
            if ($filtreActif == 'Actifs_Anniversaires') {
                #$collection = new \Cake\Collection\Collection($utilisateurs);
                #$sorted = $collection->sortBy(function ($u) {
                $utilisateurs = $utilisateurs->sortBy(function ($u) {
                    $m = $u->date_naissance->month;
                    # Soustraire 12 au mois SSI ce mois est 11 ou 12
                    $order = $m + ($m >= 11) * (-12);
                    #$order = sprintf("%02d", $order).'-'.$u->date_naissance->format('d');
                    $order = sprintf("%02d", $order) . $u->date_naissance->format('d');
                    #debug($order);
                    # to integer
                    $u->neworder = $order + 0;
                    #debug($u->neworder);
                    return $u->neworder;
                    #$u->order = $order.'-'.$u->date_naissance->format('d');
                    #return $u->order;
                }, SORT_ASC);
                /*
                foreach($utilisateurs as $u) {
                    debug($u->date_naissance);
                    debug($u->neworder);
                }
                */
            }

            $this->set(compact('utilisateurs', 'filtreActif'));
        }
    }

    /**
     * View method
     *
     * @param string|null $id Utilisateur id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $utilisateur = $this->Utilisateurs->get($id, [
            'contain' => ['Roles'],
        ]);
        $roles = $this->getTableLocator()->get('RolesUtilisateurs')->find('all')->where(['utilisateur_id' => $id])->contain(['Roles'])->toArray();
        $equipe = $this->getTableLocator()->get('Equipes')->get($utilisateur->role->equipe_id);
        $this->set(compact('utilisateur', 'equipe', 'roles'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $utilisateur = $this->Utilisateurs->newEmptyEntity();
        $this->add_edit($utilisateur);
    }

    /**
     * Edit method
     *
     * @param string|null $id Utilisateur id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $utilisateur = $this->Utilisateurs->get($id);
        $this->add_edit($utilisateur);
    }

    /**
     * Delete method
     *
     * @param string|null $id Utilisateur id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $utilisateur = $this->Utilisateurs->get($id);
        $this->getTableLocator()->get('RolesUtilisateurs')->deleteAll(['utilisateur_id' => $utilisateur->id]);
        if ($this->Utilisateurs->delete($utilisateur)) {
            $this->logDB("Bénévole supprimé : $utilisateur->prenom $utilisateur->nom");
            $this->Flash->success(__('Le bénévole à bien été supprimé.'));
        } else {
            $this->Flash->error(__('Le bénévole n\' pas pu être supprimé, veuillez réessayer.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Login method
     */
    public function login()
    {
        // Vérifie que l'envoi des mails de rappel pour les rendez-vous
        $derniere_maj = $this->request->getSession()->read('derniere_maj');
        $date_actuelle = Date('Y-m-d');
        if ($derniere_maj !== $date_actuelle) {
            $rendezvous = new RendezvousFoyer();
            $rendezvous->init_tables();
            $rendezvous->start_daily_update();
            $this->request->getSession()->write('derniere_maj', $date_actuelle);
        }

        $result = $this->Authentication->getResult();
        // If the user is logged in send them away.
        if ($result->isValid()) {
            $user = $this->request->getAttribute('identity') ?? null;
            if ($user->can_connect) {
                if (isset($user->date_sortie)) {
                    if ($user->date_sortie <= new FrozenTime(date('d-m-Y'))) {
                        $this->Flash->error('Vous n\'êtes pas autorisé à vous connecter. Contactez un responsable si vous pensez qu\'il s\'agit d\'une erreur.');
                        return $this->redirect('/Logout');
                    }
                }

                $this->logDB("Connexion");

                $rolesUtilisateurs = [];
                foreach ($this->getTableLocator()->get('RolesUtilisateurs')->find()->where(['utilisateur_id' => $user->id]) as $roleUtil) {
                    $rolesUtilisateurs[] = $roleUtil->role_id;
                }
                $_SESSION['listeRoles'] = $this->getTableLocator()->get('Roles')->find('list', ['keyField' => 'id', 'valueField' => 'nom'])->where(['id IN' => $rolesUtilisateurs])->toArray();
                $target = $this->Authentication->getLoginRedirect() ?? '/Home';
                return $this->redirect($target);
            } else {
                $this->Flash->error('Vous n\'êtes pas autorisé à vous connecter. Contactez un responsable si vous pensez qu\'il s\'agit d\'une erreur.');
                return $this->redirect('/Logout');
            }
        } else if ($this->request->is('post')) {
            $this->Flash->error('Login et/ou mot de passe incorrect');
        }
    }

    /**
     * Logout method
     */
    public function logout()
    {
        $this->logDB("Déconnexion");

        $this->Authentication->logout();
        return $this->redirect([
            'controller' => 'Utilisateurs',
            'action' => 'login'
        ]);
    }

    public function editSelf($idUtil = null)
    {
        $utilisateur = $this->Utilisateurs->get($idUtil, [
            'contain' => [],
        ]);
        $this->Authorization->authorize($utilisateur);
        $this->add_edit($utilisateur, true);
    }

    private function add_edit(Utilisateur $utilisateur, bool $editSelf = false)
    {
        $tableRolesUtilisateurs = $this->getTableLocator()->get('RolesUtilisateurs');

        $allRoles = $this->Utilisateurs->Roles->find('list', ['keyField' => 'id', 'valueField' => 'nom'])->order(['nom' => 'ASC'])->toArray();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $role_id_init = $utilisateur->role_id;
            $ancienPass = $utilisateur->password;
            $utilisateur = $this->Utilisateurs->patchEntity($utilisateur, $this->request->getData());
            unset($utilisateur->password);

            //Récupère la date des DatesPickers et la transforme de String en Date pour insertion en BD
            if ($this->request->getData('date_entree') != '')
                $utilisateur->date_entree = new FrozenTime($this->request->getData('date_entree'));
            else {
                date_default_timezone_set('Europe/Paris');
                $utilisateur->date_entree = new FrozenTime(date('d-m-Y'));
            }
            if ($this->request->getData('date_sortie') != '')
                $utilisateur->date_sortie = new FrozenTime($this->request->getData('date_sortie'));

            # Si utilisateur est admin , il peut se connecter
            if ($utilisateur->role_id == 1)
                $utilisateur->can_connect = true;

            # Mot de passe
            if (
                $utilisateur->can_connect
                && ($this->request->getData('password') == null || $this->request->getData('password') == '')
                && !isset($ancienPass)
            )
                $utilisateur->password = '&pYcerY;mt31!';   // MOT DE PASSE PAR DEFAUT <------

            if ($this->request->getData('password') != null && $this->request->getData('password') != '')
                $utilisateur->password = $this->request->getData('password');

            if ($this->Utilisateurs->save($utilisateur)) {

                // Role de la liste
                $roleLieUtilisateur = $this->request->getData('role_liste');
                $roleAdmin = $this->getTableLocator()->get('Roles')->find()->where(['nom' => 'Administrateur'])->first();
                $adminAvant = false;

                // Suppression de tous les liens aux rôles pour les réinsérer proprement
                if (isset($roleLieUtilisateur) && is_array($roleLieUtilisateur)) {
                    if (isset($roleAdmin)) {
                        $tableRolesUtilisateurs->deleteAll(['utilisateur_id' => $utilisateur->id, 'role_id IS NOT' => $roleAdmin->id]);
                        $wouldBeAdmin = in_array($roleAdmin->id, $roleLieUtilisateur);
                    } else {
                        $tableRolesUtilisateurs->deleteAll(['utilisateur_id' => $utilisateur->id]);
                    }
                }

                //Ajout de tous les liens Utilisateurs <-> roles
                if (isset($roleLieUtilisateur) && !empty($roleLieUtilisateur)) {
                    foreach ($roleLieUtilisateur as $id_role) {
                        $role_utilisateur = $tableRolesUtilisateurs->newEmptyEntity();
                        $role_utilisateur->utilisateur_id = $utilisateur->id;
                        $role_utilisateur->role_id = $id_role;
                        $tableRolesUtilisateurs->save($role_utilisateur);
                    }
                }

                if (isset($wouldBeAdmin) && !$wouldBeAdmin)
                    $tableRolesUtilisateurs->deleteAll(['utilisateur_id' => $utilisateur->id, 'role_id IS' => $roleAdmin->id]);

                if ($utilisateur->id == $_SESSION['Auth']->id) {
                    $_SESSION['Auth']->role_id = $utilisateur->role_id;

                    unset($_SESSION['listeRoles']);
                    $rolesUtilisateurs = [];
                    foreach ($this->getTableLocator()->get('RolesUtilisateurs')->find()->where(['utilisateur_id' => $utilisateur->id]) as $roleUtil) {
                        $rolesUtilisateurs[] = $roleUtil->role_id;
                    }
                    $_SESSION['listeRoles'] = $this->getTableLocator()->get('Roles')->find('list', ['keyField' => 'id', 'valueField' => 'nom'])->where(['id IN' => $rolesUtilisateurs])->toArray();
                }

                $this->logDB("Bénévole sauvegardé : $utilisateur->prenom $utilisateur->nom");
                $this->Flash->success(__('Action réalisée avec succès !'));
                return $this->redirect(['action' => 'view', $utilisateur->id]);
            }
            $this->Flash->error(__('Le bénévole n\'a pas pu être modifié, veuillez réessayer.'));
        }

        $roles = null;
        if (isset($utilisateur->id)) {
            $roleSet_id = $tableRolesUtilisateurs->find('list', ['valueField' => 'role_id'])->where(['utilisateur_id' => $utilisateur->id])->toArray();
            if (!empty($roleSet_id)) $roles = $this->Utilisateurs->Roles->find('list', ['keyField' => 'id', 'valueField' => 'nom'])->where(['id IN' => $roleSet_id])->toArray();
        }

        $this->set(compact('utilisateur', 'roles', 'allRoles', 'editSelf'));
        $this->render('add_edit');
    }


    public function roles()
    {
        $rolesUtilisateursTable = $this->getTableLocator()->get('RolesUtilisateurs');
        $response = $rolesUtilisateursTable->find('all')->contain(['Utilisateurs', 'Roles'])->groupBy('utilisateur_id')->toArray();
        $pageTitle = 'Configuration';
        $this->set(compact('response', 'pageTitle'));
    }

    public function roles_edit($utilisateur_id = null)
    {
        if (!isset($utilisateur_id)) {
            $this->Flash->error(__("<i data-feather='alert-circle'></i>Erreur"), ['escape' => false]);
            return $this->redirect('/Utilisateurs/roles');
        }

        $roles = $this->Utilisateurs->Roles->find('list', ['keyField' => 'id', 'valueField' => 'nom'])->order(['nom' => 'ASC'])->toArray();

        $utilisateur = $this->Utilisateurs->get($utilisateur_id, ['contain' => 'Roles']);
        $autreRoles = $this->getTableLocator()->get('RolesUtilisateurs')->find('all')->where(['utilisateur_id' => $utilisateur_id])->contain(['Utilisateurs', 'Roles'])->toArray();

        $pageTitle = 'Configuration';
        $this->set(compact('autreRoles', 'utilisateur', 'roles', 'pageTitle'));
    }

    public function roles_delete($utilisateur_id = null, $role_id = null)
    {
        if (!isset($utilisateur_id) || !isset($role_id)) {
            $this->Flash->error(__("<i data-feather='alert-circle'></i>Erreur"), ['escape' => false]);
            return $this->redirect('/Utilisateurs/roles');
        }
        $role_principal = $this->Utilisateurs->get($utilisateur_id, ['contain' => 'Roles'])->role;
        $row = $this->getTableLocator()->get('RolesUtilisateurs')->find()->where(['utilisateur_id' => $utilisateur_id, 'role_id' => $role_id])->firstOrFail();

        if ($role_principal->id == $row->role_id) {
            $this->Flash->error(__("<i data-feather='alert-circle'></i> Impossible de supprimer le rôle principal !"), ['escape' => false]);
            return $this->redirect('/Utilisateurs/roles_edit/' . $utilisateur_id);
        }

        if ($this->getTableLocator()->get('RolesUtilisateurs')->delete($row)) {
            $this->Flash->success(__("<i data-feather='check-circle'></i> Rôle supprimé !"), ['escape' => false]);
            return $this->redirect('/Utilisateurs/roles_edit/' . $utilisateur_id);
        } else {
            $this->Flash->error(__("<i data-feather='alert-circle'></i> Une erreur est survenue... Veuillez réessayer"), ['escape' => false]);
            return $this->redirect('/Utilisateurs/roles_edit/' . $utilisateur_id);
        }
    }

    public function roles_add($utilisateur_id = null)
    {
        if (!isset($utilisateur_id)) {
            $this->Flash->error(__("<i data-feather='alert-circle'></i>Erreur"), ['escape' => false]);
            return $this->redirect('/Utilisateurs/roles');
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $tableRolesUtilisateurs = $this->getTableLocator()->get('RolesUtilisateurs');
            $row = $tableRolesUtilisateurs->newEmptyEntity();
            $row->utilisateur_id = $utilisateur_id;
            $row->role_id = $this->request->getData('role');

            if ($tableRolesUtilisateurs->save($row)) {
                $this->Flash->success(__("<i data-feather='check-circle'></i> Rôle ajouté !"), ['escape' => false]);
                return $this->redirect('/Utilisateurs/roles_edit/' . $utilisateur_id);
            } else {
                $this->Flash->error(__("<i data-feather='alert-circle'></i> Une erreur est survenue... Veuillez réessayer"), ['escape' => false]);
                return $this->redirect('/Utilisateurs/roles_edit/' . $utilisateur_id);
            }
        }
    }

    public function changeRole()
    {
        if (!$this->request->is(['patch', 'post', 'put'])) {
            $this->Flash->error(__("<i data-feather='alert-circle'></i> Action interdite."), ['escape' => false]);
            return $this->redirect('/');
        }
        $id_roleSouhaite = $this->request->getData('roleAChanger');
        if (in_array($id_roleSouhaite, $this->getTableLocator()->get('RolesUtilisateurs')->find('list', ['keyField' => 'role_id', 'valueField' => 'role_id'])->where(['utilisateur_id' => $_SESSION['Auth']->id])->toArray())) {
            //Mise a jour du rôle dans la session
            $_SESSION['Auth']->role_id = $id_roleSouhaite;
            //Sauvegarde en BD
            $user = $this->request->getAttribute('identity') ?? null;
            $user->role_id = $id_roleSouhaite;

            //Sauvegarde en Session 
            unset($_SESSION['listeRoles']);
            $rolesUtilisateurs = [];
            foreach ($this->getTableLocator()->get('RolesUtilisateurs')->find()->where(['utilisateur_id' => $_SESSION['Auth']->id]) as $roleUtil) {
                $rolesUtilisateurs[] = $roleUtil->role_id;
            }
            $_SESSION['listeRoles'] = $this->getTableLocator()->get('Roles')->find('list', ['keyField' => 'id', 'valueField' => 'nom'])->where(['id IN' => $rolesUtilisateurs])->toArray();

            if ($this->Utilisateurs->save($user)) {
                $this->Flash->success(__("<i data-feather='check-circle'></i> Rôle mis à jour."), ['escape' => false]);

                //Récupération de l'URL et redirection dessus
                if ($this->request->getData('URL') != null) {
                    return $this->redirect($this->request->getData('URL'));
                }
                return $this->redirect('/');
            }
            $this->Flash->error(__("<i data-feather='alert-circle'></i> Erreur de mise à jour."), ['escape' => false]);

            return $this->redirect('/');
        }
        $this->Flash->error(__("<i data-feather='alert-circle'></i> Tricheur ! Tu ne peux pas avoir ce rôle."), ['escape' => false]);
        return $this->redirect('/Logout');
    }
}
