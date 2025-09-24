<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\RendezvousFoyer;
use Cake\Event\EventInterface;
use Cake\Utility\Security;
use Cake\Mailer\Mailer;

/**
 * RendezvousFoyers Controller
 *
 * @property \App\Model\Table\RendezvousFoyersTable $RendezvousFoyers
 * @method \App\Model\Entity\RendezvousFoyer[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class RendezvousFoyersController extends AppController
{

    private $redirect_page;
    private $user;

    private $rendezvous_entity;

    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Paginator');
    }

    public function beforeFilter(EventInterface $event)
    {
        // Pages publiques
        $this->Authentication->allowUnauthenticated(['add', 'edit', 'annulation', 'confirmation']);
        $this->user = $this->request->getAttribute('identity') ?? null;
        $this->redirect_page = $this->user == null ? "add" : "index";

        $this->rendezvous_entity = new \App\Model\Entity\RendezvousFoyer();
        $this->rendezvous_entity->init_tables();

        $params = $this->request->getAttribute('params');
        $action = $params['action'];

        // Si l'accès est demandé sur une page privée, on vérifie l'identité, si non connecté -> renvoie vers page de login
        if (!in_array($action, ['add', 'edit', 'annulation', 'confirmation'])) {
            if ($this->user === null) {
                $this->redirect([
                    'controller'    => 'Utilisateurs',
                    'action'        => 'login'
                ]);
            } else {
                $this->Authorization->authorize(new RendezvousFoyer());
            }
        }
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        // Filtre par défaut
        $filtre_actif = 'prochains_rendezvous';

        $rendezvous_condition = [];

        // Ordre par défaut
        $rendezvous_order = ['RendezvousFoyers.date_heure' => 'ASC'];

        // Prépare les conditions du select en fonction du filtre choisi
        if ($this->request->is(['get'])) {

            $form = $this->request->getQuery();
            if (isset($form['filters'])) $filtre_actif = $form['filters'];

            switch ($filtre_actif) {
                case 'Tout':
                    $rendezvous_order = ['RendezvousFoyers.date_heure' => 'DESC'];
                    break;
                case 'prochains_rendezvous':
                    $rendezvous_condition = [
                        'RendezvousFoyers.date_heure >=' => date('Y-m-d H:i:s'),
                        'RendezvousFoyers.status' => 'CONFIRMED'
                    ];
                    break;
                case 'rendezvous_passes':
                    $rendezvous_condition = [
                        'RendezvousFoyers.date_heure <' => date('Y-m-d H:i:s'),
                    ];
                    break;
                case 'rendezvous_annules':
                    $rendezvous_condition = [
                        'OR' => [
                            ['RendezvousFoyers.status' => 'REFUSED'],
                            ['RendezvousFoyers.status' => 'CANCELLED']
                        ]
                    ];
                    break;
                case 'CONFIRMED':
                case 'REFUSED':
                case 'CANCELLED':
                case 'ABSENT':
                case 'DONE':
                    $rendezvous_condition = [
                        'RendezvousFoyers.status' => $filtre_actif,
                    ];
                    break;
                case 'LISTE_NOIRE_RDV':
                    $rendezvous_condition = ['RendezvousFoyers.liste_noire' => true];
                    break;
                case 'LISTE_NOIRE':
                    // Permet de récupérer juste un seul rendez-vous d'une personne sur liste noire
                    $rendezvous_condition = ['RendezvousFoyers.liste_noire' => true];

                    $requete = $this->RendezvousFoyers->find()
                        ->distinct(['RendezvousFoyers.nom', 'RendezvousFoyers.prenom'])
                        ->where($rendezvous_condition);

                    $rendezvous = $this->paginate($requete);

                    $this->set(compact('rendezvous', 'filtre_actif'));
                    return;
                default:
                    break;
            }
        }

        if ($filtre_actif !== 'LISTE_NOIRE_RDV') {
            $rendezvous_condition[] = ['RendezvousFoyers.liste_noire' => false];
        }

        $this->paginate = [
            'conditions' => $rendezvous_condition,
            'order' => $rendezvous_order,
        ];

        $rendezvous = $this->paginate($this->RendezvousFoyers);

        $this->set(compact('rendezvous', 'filtre_actif'));
    }

    /**
     * Génère des créneaux horaires quotidiens pour les 14 prochains jours à partir des créneaux horaires hebdomadaires.
     *
     * Cette fonction génère des créneaux horaires quotidiens pour les 14 prochains jours en récupérant
     * les créneaux horaires hebdomadaires depuis la table 'RendezvousCreneauxHebdo' et en les insérant dans la table 'RendezvousCreneaux'.
     *
     * @return void
     */

    /**
     * View method
     *
     * @param string|null $id Rendezvous id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $rendezvous = $this->get_rendezvous_by_verifications($id, false, false, '', null);

        $this->set(compact('rendezvous'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {

        $rendezvous = $this->RendezvousFoyers->newEmptyEntity();

        // Récupére les créneaux disponibles 
        $rendezvous_creneaux = $this->rendezvous_entity->get_creneaux_libres();

        if ($this->request->is('post')) {


            $index = $this->request->getData('date_choisi');

            if (isset($rendezvous_creneaux[$index])) {

                // Convertit la date au format de la base de données
                $date_format_bd = $this->rendezvous_entity->format_date_to_db($rendezvous_creneaux[$index]['date'], $rendezvous_creneaux[$index]['heure']);

                // Vérifie à nouveau si le créneau est libre (pour éviter une même date pour plusieurs rdv si page non actualisé depuis un moment)
                if ($this->rendezvous_entity->is_creneau_libre($rendezvous_creneaux[$index]['date'], $rendezvous_creneaux[$index]['heure'])) {

                    $rendezvous->date_heure = $date_format_bd;

                    // Génére les tokens de confirmation / annulation
                    $rendezvous->confirmation_token = Security::hash(Security::randomBytes(32));
                    $rendezvous->modification_token = Security::hash(Security::randomBytes(32));
                    $rendezvous->annulation_token = Security::hash(Security::randomBytes(32));

                    $rendezvous = $this->RendezvousFoyers->patchEntity($rendezvous, $this->request->getData());
                    if (!$this->is_in_liste_noire($rendezvous)) {
                        if ($this->RendezvousFoyers->save($rendezvous)) {

                            // Envoi le mail de confirmation
                            $this->envoyer_mail_confirmation($rendezvous, false);

                            $this->Flash->success(__('Votre rendez-vous a bien été pris, vous allez recevoir une confirmation par mail.'));
                            return $this->redirect(['action' => 'confirmation', $rendezvous->confirmation_token]);
                        }
                    } else {
                        $this->Flash->error(__('Désolé, vous ne pouvez pas reprendre un rendez-vous.'));
                        return $this->redirect(['action' => $this->redirect_page]);
                    }
                }
            }
            $this->Flash->error(__('Une erreur s\'est produite lors de la prise du rendez-vous. Veuillez réessayer.'));
        }
        $this->set(compact('rendezvous', 'rendezvous_creneaux'));
    }

    /**
     * Edit method
     *
     * @param string|null $token Rendezvous modification token.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($token = null)
    {
        // Vérifie si le rendezvous existe bien et que le token est valide
        $rendezvous = $this->get_rendezvous_by_verifications(null, false, false, 'modification', $token);

        // Récupére les créneaux libres
        $rendezvous_creneaux = $this->rendezvous_entity->get_creneaux_libres();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $index = $this->request->getData('date_choisi');

            $index = $this->request->getData('date_choisi');

            if (isset($rendezvous_creneaux[$index])) {

                $date_format_bd = $this->rendezvous_entity->format_date_to_db($rendezvous_creneaux[$index]['date'], $rendezvous_creneaux[$index]['heure']);

                if ($this->rendezvous_entity->is_creneau_libre($rendezvous_creneaux[$index]['date'], $rendezvous_creneaux[$index]['heure'])) {

                    $rendezvous->date_heure = $date_format_bd;
                    $rendezvous->status = 'CONFIRMED';
                    $rendezvous->confirmation_token = Security::hash(Security::randomBytes(32));
                    $rendezvous->modification_token = Security::hash(Security::randomBytes(32));
                    $rendezvous->annulation_token = Security::hash(Security::randomBytes(32));

                    if ($this->RendezvousFoyers->save($rendezvous)) {

                        // Envoi le mail de confirmation
                        $this->envoyer_mail_confirmation($rendezvous, true);

                        $this->Flash->success(__('Le créneau du rendez-vous a bien été déplacé.'));
                        if ($this->redirect_page === "index") {
                            return $this->redirect(['action' => 'view', $rendezvous->id]);
                        } else {
                            return $this->redirect(['action' => 'confirmation', $rendezvous->confirmation_token]);
                        }
                    } else {
                        $this->Flash->error(__('Le créneau du rendez-vous n\'a pas pu être déplacé. Veuillez réessayer.'));
                    }
                }
            } else {
                $this->Flash->error(__('Créneau sélectionné invalide.'));
            }
        }
        $this->set(compact('rendezvous', 'rendezvous_creneaux'));
    }

    /**
     * Delete method
     *
     * @param string|null $id RendezvousFoyer id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $rendezvous = $this->RendezvousFoyers->get($id);
        if ($this->RendezvousFoyers->delete($rendezvous)) {
            $this->Flash->success(__('Le rendez-vous a bien été supprimé.'));
        } else {
            $this->Flash->error(__('Le rendez-vous n\'a as pu être supprimé, veuillez réessayer.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    /**
     * Annulation méthode
     *
     * @param string|null $id Rendezvous id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function annulation($token = null)
    {
        // Vérifie si le rendezvous existe bien et que le token est valide
        $rendezvous = $this->get_rendezvous_by_verifications(null, false, false, 'annulation', $token);
        if ($this->request->is('post')) {
            $rendezvous->status = 'CANCELLED';
            $rendezvous->annulation_token = null;
            $rendezvous->modification_token = Security::hash(Security::randomBytes(32));
            $rendezvous->confirmation_token = null;

            if ($this->RendezvousFoyers->save($rendezvous)) {

                // Envoi du mail d'annulation
                $this->envoyer_mail_annulation($rendezvous, true);

                $this->Flash->success(__('Votre rendez-vous a bien été annulé.'));
            } else {
                $this->Flash->error(__('Une erreur est survenue. Veuillez réessayez.'));
            }
            return $this->redirect(['action' => $this->redirect_page]);
        }
        $this->set(compact('rendezvous'));
    }

    /**
     * Met à jour le statut d'un rendez-vous.
     *
     * Cette fonction permet de mettre à jour le statut d'un rendez-vous spécifié par son identifiant.
     *
     * @param int|null $id L'identifiant du rendez-vous à mettre à jour.
     * @param string|null $status Le nouveau statut du rendez-vous.
     * @return \Cake\Http\Response|null Redirige vers la vue du rendez-vous mis à jour.
     */
    public function update_status($id = null, $status = null)
    {
        $this->request->allowMethod(['post']);

        // Vérifie si le rendezvous existe et qu'il n'est pas 'CANCELLED' ou 'REFUSED'
        $rendezvous = $this->get_rendezvous_by_verifications($id, false, true, '', null);

        if ($this->request->is('post')) {
            $motif_annulation = $this->request->getData('motif_annulation');

            if (!empty($motif_annulation)) {
                $rendezvous->motif_annulation = $motif_annulation;
            }

            switch ($status) {
                case 'REFUSED':
                    $confirmation = 'Le rendez-vous a été refusé.';

                    // Génére le token permettant le changement de créneau
                    $rendezvous->modification_token = Security::hash(Security::randomBytes(32));

                    // Envoi du mail d'annulation
                    $this->envoyer_mail_annulation($rendezvous, false);

                    break;
                case 'ABSENT':
                    $confirmation = 'Le statut du rendez-vous est passé à "Non honoré".';
                    break;
                case 'DONE':
                    $confirmation = 'Le statut du rendez-vous est passé à "Honoré".';
                    break;
                default:
                    $confirmation = "";
                    break;
            }

            $rendezvous->annulation_token = null;
            $rendezvous->confirmation_token = null;

            if ($status !== null && in_array($status, ['CONFIRMED', 'REFUSED', 'CANCELLED', 'ABSENT', 'DONE'], true)) {
                $rendezvous->status = $status;
                if ($this->RendezvousFoyers->save($rendezvous)) {
                    $this->Flash->success($confirmation);
                } else {
                    $this->Flash->error(__('Une erreur s\'est produite lors de la mise à jour du statut, veuillez réessayez.'));
                }
            } else {
                $this->Flash->error(__('Statut invalide.'));
            }
        }
        return $this->redirect(['action' => 'view', $id]);
    }

    /**
     * Confirme un rendez-vous à l'aide d'un token de confirmation.
     *
     * Cette fonction permet de confirmer un rendez-vous spécifié par son token de confirmation.
     *
     * @param string|null $token Le token de confirmation du rendez-vous.
     * @return \Cake\Http\Response|null Redirige vers l'index si le rendez-vous est introuvable, annulé ou déjà passé.
     */
    public function confirmation($token = null)
    {
        // Vérifie si le rendezvous existe bien, que sa date est pas passé et que le token est valide
        $rendezvous = $this->get_rendezvous_by_verifications(null, true, true, 'confirmation', $token);

        $this->set(compact('rendezvous'));
    }

    /**
     * Ajoute une personne dans la liste noire.
     *
     * @param int $id L'identifiant du rendez-vous de la personne à ajouter dans la liste noire.
     * @return void
     */
    public function liste_noire_add($id = null)
    {
        $this->request->allowMethod(['post']);

        // Vérifie si le rendezvous existe
        $rendezvous = $this->get_rendezvous_by_verifications($id, false, false, '', null);

        if ($this->request->is('post')) {

            $rendezvous_personne = $this->RendezvousFoyers->find()
                ->where([
                    'nom' => $rendezvous->nom,
                    'prenom' => $rendezvous->prenom
                ]);
            foreach ($rendezvous_personne as $rdv) {
                $motif_liste_noire = $this->request->getData('liste_noire_motif');
                $rdv->liste_noire_motif = $motif_liste_noire;
                $rdv->liste_noire = true;
                $this->RendezvousFoyers->save($rdv);
            }
            $this->Flash->success('Cette personne est passée sur liste noire.');
        }
        return $this->redirect(['action' => 'view', $id]);
    }

    /**
     * Supprime une personne de la liste noire.
     *
     * @param int $id L'identifiant du rendez-vous de la personne à retirer de la liste noire.
     * @return void
     */
    public function liste_noire_delete($id = null)
    {
        // Vérifie si le rendezvous existe bien
        $rendezvous = $this->get_rendezvous_by_verifications($id, false, false, '', null);

        // Tous les rendez-vous de la personne
        $rendezvous_personne = $this->RendezvousFoyers->find()
            ->where([
                'nom' => $rendezvous->nom,
                'prenom' => $rendezvous->prenom
            ]);
        foreach ($rendezvous_personne as $rdv) {
            $rdv->liste_noire = false;
            $rdv->liste_noire_motif = null;
            $this->RendezvousFoyers->save($rdv);
        }
        $this->Flash->success(__('Cette personne a bien été supprimée de la liste noire.'));
        return $this->redirect(['action' => 'view', $id]);
    }

    /**
     * Cette méthode vérifie si le rendez-vous spécifié est déjà dans la liste noire.
     *
     * @param \App\Model\Entity\RendezvousFoyer $rendezvous Le rendez-vous à vérifier.
     * @return bool Retourne vrai si le rendez-vous est dans la liste noire, sinon faux.
     */
    public function is_in_liste_noire($rendezvous)
    {
        $liste_noir = $this->RendezvousFoyers->find()
            ->where([
                'liste_noire' => true,
                'nom' => $rendezvous->nom,
                'prenom' => $rendezvous->prenom
            ])
            ->count();

        return $liste_noir > 0;
    }

    /**
     * Cette méthode envoie un mail de confirmation ou de modification de rendez-vous à l'utilisateur.
     *
     * @param \App\Model\Entity\RendezvousFoyer $rendezvous Le rendez-vous modifié / pris.
     * @param bool $is_modification Indique si le rendez-vous est modifié ou pris.
     * @return void
     */
    private function envoyer_mail_confirmation($rendezvous, $is_modification)
    {
        if (!empty($rendezvous->email)) {
            // Envoi du mail de confirmation
            $email = new Mailer('default');
            $email->setTo($rendezvous->email)
                ->setSubject("Main Tendue 31 : " . ($is_modification ? "votre nouveau rendez-vous" : "votre rendez-vous") . " pour l'inscription à l'épicerie sociale")
                ->setEmailFormat('html')
                ->setViewVars([
                    'date_heure' => $this->rendezvous_entity->format_date_to_fr($rendezvous->date_heure),
                    'situation' => $rendezvous->situation,
                    'annulation_token' => $rendezvous->annulation_token,
                    'titre' => $is_modification ? "Confirmation de votre nouveau créneau de votre rendez-vous" : "Confirmation de votre rendez-vous"
                ])
                ->viewBuilder()
                ->setTemplate('confirmation_rendezvous');
            $email->deliver();
        }
    }

    /**
     * Cette méthode envoie un mail d'annulation de rendez-vous à l'utilisateur.
     *
     * @param \App\Model\Entity\RendezvousFoyer $rendezvous Le rendez-vous annulé / refusé.
     * @param bool $is_annulation Indique si le rendez-vous est annulé ou refusé.
     * @return void
     */
    private function envoyer_mail_annulation($rendezvous, $is_annulation)
    {
        if (!empty($rendezvous->email)) {
            // Envoi du mail d'annulation
            $email = new Mailer('default');
            $email->setTo($rendezvous->email)
                ->setSubject('Main Tendue 31 : votre rendez-vous a été annulé')
                ->setEmailFormat('html')
                ->setViewVars([
                    'date_heure' => $this->rendezvous_entity->format_date_to_fr($rendezvous->date_heure),
                    'motif_annulation' => $rendezvous->motif_annulation,
                    'is_annulation' => $is_annulation ? true : "",
                    'modification_token' => $rendezvous->modification_token,

                ])
                ->viewBuilder()
                ->setTemplate('annulation_rendezvous');
            $email->deliver();
        }
    }

    /**
     * Retourne le rendez-vous en fonction des vérifications spécifiées.
     *
     * @param int|null $rendezvous_id L'ID du rendez-vous.
     * @param bool $is_past_date Indique s'i la vérification' de la date passée est activée.
     * @param bool $is_cancelled Indique si la vérification de l'annulation est activée.
     * @param string $token_type Le type de token à utiliser pour la recherche.
     * @param string|null $token Le token spécifique à utiliser pour la recherche.
     * @return RendezvousFoyer|null Le rendez-vous trouvé ou null s'il n'est pas trouvé ou s'il ne satisfait pas les vérifications.
     */
    private function get_rendezvous_by_verifications($rendezvous_id, $is_past_date, $is_cancelled, $token_type, $token)
    {
        if ($token_type === '') {
            $rendezvous = $this->RendezvousFoyers->get($rendezvous_id);
        } else {
            switch ($token_type) {
                case 'annulation':
                    $rendezvous = $this->RendezvousFoyers->findByAnnulationToken($token)->first();
                    break;
                case 'modification':
                    $rendezvous = $this->RendezvousFoyers->findByModificationToken($token)->first();
                    break;
                case 'confirmation':
                    $rendezvous = $this->RendezvousFoyers->findByConfirmationToken($token)->first();
                    break;
                default:
                    $this->Flash->error(__('Ce type de token n\'existe pas.'));
                    return $this->redirect(['action' => $this->redirect_page]);
            }
        }

        // Si le rendez-vous est null
        if (!$rendezvous) {
            $this->Flash->error(__('Rendez-vous introuvable.'));
            return $this->redirect(['action' => $this->redirect_page]);
        }

        // Si le rendez-vous est passé
        if ($is_past_date) {
            $date_actuelle = new \DateTime();
            if ($rendezvous->date_heure < $date_actuelle) {
                $this->Flash->error(__('Ce rendez-vous est déjà passé.'));
                return $this->redirect(['action' => $this->redirect_page]);
            }
        }

        // Si le rendez-vous est annulé
        if ($is_cancelled) {
            if ($rendezvous->status === 'CANCELLED' || $rendezvous->status === 'REFUSED') {
                $this->Flash->error(__('Ce rendez-vous a été annulé.'));
                return $this->redirect(['action' => $this->redirect_page]);
            }
        }

        return $rendezvous;
    }
}
