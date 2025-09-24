<?php
declare(strict_types=1);

namespace App\Controller;

#use App\Model\Entity\Etat;
use Cake\I18n\FrozenDate;
#use Cake\I18n\FrozenTime;
use \Cake\Http\Response;
#use App\Model\Entity\Utilisateur;
use Exception;
use Etat;

/**
 * EpicerieVisites Controller
 *
 * @property \App\Model\Table\EpicerieVisitesTable $EpicerieVisites
 * @method \App\Model\Entity\EpicerieVisite[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class EpicerieVisitesController extends AppController
{

    /* 
    **********************************************
    Valeur de l'ETAT d'une Visite : 

        EnAttente = 0 (valeur initiale par défaut)

        EnCours = 1
        Encaissement = 2
        Finished = 3
        
        Absent = 4
        Excuse = 5

    **********************************************
    */

    #private const TODAY = FrozenDate::now();
    #private const NOW = FrozenTime::now();


    # => Calls template /templates/EpicerieVisites/achats.php
    #public function achats($idContrat = null,$date = null) {
    #public function achats(\App\Model\Entity\Famille $famille, string $date) {
    public function achats(int $contrat_id, string $date) {

        $this->request->allowMethod(['GET']);
        if(!isset($contrat_id) || !isset($date)){
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/");
        }
        $date = FrozenDate::createFromFormat('dmy',$date);

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()
            ->where(['contrat_id' => $contrat_id,'EpicerieVisites.planning_permanence_date' => $date])
            ->contain(["Utilisateurs","Contrats"])
            ->firstOrFail();
        #debug($visite); exit;
            //Controle de l'état
        $this->Authorization->authorize($visite);

        $allLigneAchats = $this->getTableLocator()->get('AchatLignes')->find()
            ->where([
                'date' => $visite->planning_permanence_date,
                'contrat_id' => $visite->contrat_id
            ])->all();

        $ligneAchats = [];
        foreach($allLigneAchats as $row){
            $ligneAchats[$row->article_id] = $row;
        }
        
        $groupsArticles = $this->getTableLocator()->get('ArticleGroups')->find()->contain(['Articles'])->orderAsc('ordre')->all();

        $contrat = $visite->contrat;
        #$permanence = $this->getTableLocator()->get('PlanningPermanences')->find()->where(['date' => $date])->first();
        $permanence = $this->getTableLocator()->get('PlanningPermanences')->get(['date' => $date]);
        #$famille = $this->getTableLocator()->get('Familles')->get(['id' => $contrat->famille_id])
        
        // Get famille pour cette ligne achats, avec tous ses contrats, du contrat utilisé pour cette ligne jusqu'au contrat le plus ancien
        $famille = $this->getTableLocator()->get('Familles')->find()->where(['id' => $contrat->famille_id])
            ->contain([
                'Contrats' => function ($q) use ($date) {
                    $q->where(['Contrats.date_debut <=' => $date]);
                    return $q->orderDesc('Contrats.date_debut');
                },
                'Personnes',
                'Personnes.Liens'
                #'Liens',
                #'Familles.Contrats.Permanences',
                #'Familles.Contrats.Horaires',
                #'Familles.Contrats.Transactions',                
            ])
            ->first();

        if(!isset($famille)){
            $this->Flash->error("<i data-feather='alert-circle'></i> La famille du contrat n'a pas été trouvée.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/");
        }

        # TODO: meme code que dans FamillesController.viewDailyList() => à factoriser
        /*
            Calcul de la dette en cours éventuelle (ancienne)
            On cherche la dernière dette dans la visite PRÉCÉDENTE (sauf absence, dans ce cas on regarde encore plus avant)
        */
        $dette = 0.00;
        // Get contrats ids (only)
        $contrats_ids = [];
        foreach ($famille->contrats as $c) {
            $contrats_ids[] = $c->id;
        }
        // Get toutes les visites précédentes pour cette famille (c'est à dire pour cette liste de contrats ids) en partant de la plus récente
        $visitePrecedentes = $this->getTableLocator()->get('EpicerieVisites')
            ->find()
            ->where([
                'planning_permanence_date <' => $permanence->date,
                #'contrat_id' => $contrat->id,
                'contrat_id IN' => $contrats_ids,
                #'contrat_id IN' => [300000],
                'etat NOT IN' => [Etat::Absent, Etat::Excuse],
            ])
            ->order(['planning_permanence_date' => 'DESC'])
            ->toList();
            #->first();
        // Dans cette liste de visites, je prend la 1ère pour reporter sa dette s'il y en a une (nouvelle) de contractée
        if(count($visitePrecedentes)>0){
            $dette = $visitePrecedentes[0]->dette;
        }

        #$dette = 10;
        $this->set(compact('famille','contrat','permanence','visite','dette','ligneAchats','groupsArticles'));

        # => Now calls template /templates/EpicerieVisites/achats.php
    } # achats()
    
    
    /**
     * Change Visite state (Etat-Transition)
     * state_from => state_to
     * => cf state diagram "Visite lifecycle" - /doc/design/diagrammeEtatVisite.plantuml
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    private function changeStateFromTo(
        #int|int[] $state_from, 
        array $state_from, 
        int $state_to=null, # null = no state change (TRANSITION RÉFLEXIVE) : state_to = state_from
        string $log_msg, string $flash_type, string $flash_msg, 
        string $redirect_entity_action
    ) {
        # Get caller function name
        $caller = debug_backtrace()[1]['function'];
        #debug("caller is $caller");

        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite($caller=='startVisite');
        #$data = $this->getRequestDataForVisite(false);
        if ($data instanceof Response) return $data;

        $perm_date = $data['permanence']->date;
        $perm_date_dmy = $perm_date->format('dmy');
        
        # On recup l'entité Visite en cours (ou on la crée)
        #$tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $tableVisites = $this->EpicerieVisites;
        # Si $state_from peut être null (initial, pas de visite encore créée) => first()
        # Sinon => firstOrFail()
        $getFirstEntityMethodName = in_array(null, $state_from) ? 'first' : 'firstOrFail';
        $visite = $tableVisites->find()->where([
            'contrat_id' => $data['contrat']->id,
            'planning_permanence_date' => $data['permanence']->date
        ])->$getFirstEntityMethodName();        
        #])->firstOrFail();
        $VISITE_WAS_NULL = ! isset($visite);
        if ( $VISITE_WAS_NULL ) {
            if (! in_array(null, $state_from) ) throw new Exception("Visite should not be empty !");
            $visite = $tableVisites->newEmptyEntity(); # etat=0 par défaut (EnAttente)
            $visite->planning_permanence_date = $data['permanence']->date;
            $visite->contrat_id = $data['contrat']->id;
            $visite->absences = $data['famille']->nb_absences;
        }
        
        # Controle autorisation dans src/Policy/EpicerieVisitePolicy.php/canNameOfCalledMethod()
        # Ce controle (fait par la Policy) vérifie que le Role a le droit de faire cette action 
        # et aussi (optionnel) que le contexte est OK pour cette action (l'état actuel de la visite ou d'autres aspects)
        # ex: src/Policy/EpicerieVisitePolicy.php/canAnnulerValidationPaiement()
        # On peut aussi (si besoin) donner explicitement le nom de la methode a checker :
        #       $this->Authorization->authorize($visite, 'annulerValidationPaiement');
        # (EP) Je sais pas pourquoi dans ces 5 cas, on ne check pas l'autorisation...
        # Normalement : 
        # - pour editArticles() il faudrait une methode canEditArticles() dans App\Policy\EpicerieVisitePolicy
        # - pour editColis() il faudrait une methode canEditColis() dans App\Policy\EpicerieVisitePolicy
        # - ...
        # Pas nécessaire non plus dans le cas d'un état initial (visite pas créée => visite créée par défaut EnAttente)
        if (! in_array($caller, ['absenceExcuse', 'editArticles', 'editColis', 'editPaiements', 'editObservation']))
            $this->Authorization->authorize($visite);
        
        # Controle de l'état actuel (state_from)
        #TODO: Double Check => pas forcément nécessaire vu que ça peut être déjà fait juste au-dessus avec la Policy...
        #if ($visite->etat != $state_from) {
        if (! in_array($visite->etat, $state_from) ) {
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$perm_date_dmy);
        }
        
        # CAS PARTICULIERS
        # Pré-traitements spécifiques pour certaines actions
        #debug($caller); 
        #debug($data['contrat']->id); # 8374
        #debug($perm_date); # FrozenDate
        if ($caller == 'absenceExcuse') $this->_absenceExcuse($visite,$data);
        if ($caller == 'annulerAbsence') {
            # PRÉSENT : par défaut, cas général (on est dans le PRÉSENT) on retourne à l'état WAITING
            #$state_to = Etat::EnAttente;
            # PASSÉ ? => BUYING
            $this->_annulerAbsence($visite->absences, $data['famille']);
            if ($perm_date < $this->TODAY) $state_to = Etat::EnCours;                
        }
        if ($caller == 'annulerAbsenceExcuse') $this->_annulerAbsenceExcuse($visite, $data);        
        if ($caller == 'startVisite') {
            $log_msg = "A assigné ".$data['vendeur']->prenom.' '.$data['vendeur']->nom." à la visite de la famille ".$data['famille']->lienPrincipal->nom;
            $this->_startVisite($visite,$data);
        }
        if ($caller == 'editArticles') $this->_editArticles($visite, $data);
        if ($caller == 'editColis') $this->_editColis($visite);
        if ($caller == 'editPaiements') $this->_editPaiements($visite);
        if ($caller == 'editObservation') $visite->observation = $this->request->getData()["observation"];
        if ($caller == 'annulerVente') $this->_annulerVente($visite, $data['contrat']->id, $perm_date);

        # NO STATE CHANGE (pas de changement de condition => boucle RÉFLÉXIVE)
        # En général, ces actions "réfléxives" changent une propriété de la Visite et donc il faut la sauvegarder
        # SAUF pour quelques actions qui ne modifient pas la visite (ex: accessEncaissement => C retourne simplement à l'encaissement)
        #$NO_STATE_CHANGE = is_null($state_to) || ($state_to==$state_from[0]);
        $NO_STATE_CHANGE = !$VISITE_WAS_NULL && ( is_null($state_to) || $visite->etat==$state_to );
        #if ( $state_from==[Etat::EnCours] && $state_to==Etat::EnCours ) {
        if ($NO_STATE_CHANGE) {
            # Pas indispensable, juste une optimisation
            $actions_for_which_visite_is_unchanged_and_does_not_need_to_be_saved = [
                'accessEncaissement', # pas de changement sur la visite
            ];
            /*
            $actions_for_which_visite_must_be_saved_anyway = [
                'startVisite', #  => Enregistrer le nouveau vendeur
                'absenceExcuse', # => enregistrer la nouvelle date de report
                'editArticles', # => enregistrer les articles choisis
                'editColis', # => enregistrer la composition du colis
                'editPaiements', # => enregistrer les moyens de paiements utilisés
                'editObservation', # => enregistrer l'observation
            ];
            */
            #if ($caller == 'accessEncaissement') {}
            #if (in_array($caller,['accessEncaissement','absenceExcuse'])) {}
            #else throw new Exception("no state change, cas inconnu : $caller");
            #if ($caller != 'accessEncaissement')
            if (! in_array($caller,$actions_for_which_visite_is_unchanged_and_does_not_need_to_be_saved))
                $tableVisites->save($visite);
        }

        # STATE CHANGE
        # La Visite passe dans le nouvel état $state_to
        # => On sauvegarde le nouvel état de la Visite (et l'heure du changement d'état)
        # => et on log + message flash
        # If state_from => state_to are different
        # and
        # visite not already in state state_to
        else {
            $visite->etat = $state_to;
            $visite->etat_modified = $this->NOW;
            $tableVisites->save($visite);

            # LOG
            if ($log_msg) $this->logDB("$log_msg : famille ".$data['famille']->lienPrincipal->nom);

            # FLASH
            if ($flash_msg) {
                if ($flash_type=='success')
                    $this->Flash->success("<i data-feather='check-circle'></i> $flash_msg", ['escape' => false]);
                elseif ($flash_type=='warning')
                    $this->Flash->warning("<i data-feather='info'></i> $flash_msg",['escape' => false]);
                else
                    $this->Flash->info("<i data-feather='info'></i> $flash_msg",['escape' => false]);
            }
        }

        # default $entity_id = permanence id
        $entity_id = $redirect_entity_action=='/Beneficiaires/Daily' ? $perm_date_dmy : $data['contrat']->id.'/'.$perm_date_dmy;
        return $this->redirect($redirect_entity_action.'/'.$entity_id);
    }


    ######################################
    # TRANSITIONS AVEC CHANGEMENT D'ETAT #
    ######################################

    # Initial (visite non créée) | EnAttente ==>> Absent
    # Déclenche la déclaration d'absence d'un bénéficiaire (pour une permanence donnée)
    public function absent() {
        $this->request->allowMethod(['POST']);
        
        $data = $this->_setAsAbsent();


        #$data = $this->getRequestDataForVisite(false);  
        if ($data instanceof Response) return $data;

        #debug($data);
        #return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));


        /*
        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->first();
        if(!isset($visite)){
            $visite = $tableVisites->newEmptyEntity();
            $visite->planning_permanence_date = $data['permanence']->date;
            $visite->contrat_id = $data['contrat']->id;
            $visite->absences = $data['famille']->nb_absences;
        }
        //Controle de l'état
        if($visite->etat != Etat::EnAttente){
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }

        $visite->etat = Etat::Absent;
        $visite->etat_modified = FrozenTime::now();
        $tableVisites->save($visite);  

        $data['famille']->nb_absences = $visite->absences + 1;
        $this->Familles->save($data['famille']);

        $this->logDB("Famille absente ".$data['famille']->lienPrincipal->nom);
        */

        $this->Flash->success("<i data-feather='check-circle'></i> Famille notée absente (absence n°".$data['famille']->nb_absences.")",['escape' => false]);

        # Retour à la permanence en cours
        return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
    }
    # Marquer un bénéficiaire Absent pour une permanence donnée (visite)
    public function _setAsAbsent(array $request_data=null) {

        #$SAVE=false;
        $SAVE=true;

        $data = $this->getRequestDataForVisite(false, $request_data);  
        if ($data instanceof Response) return $data;

        #$tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $tableVisites = $this->EpicerieVisites;
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->first();
        if (!isset($visite)) {
            $visite = $tableVisites->newEmptyEntity(); # etat=0 par défaut (EnAttente)
            $visite->planning_permanence_date = $data['permanence']->date;
            $visite->contrat_id = $data['contrat']->id;
            $visite->absences = $data['famille']->nb_absences;
        }
        //Controle de l'état
        if ($visite->etat != Etat::EnAttente) {
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }

        # Update visite (état et heure modif)
        $visite->etat = Etat::Absent;
        #$visite->etat_modified = FrozenTime::now();
        $visite->etat_modified = $this->NOW;
        if ($SAVE) $tableVisites->save($visite);  

        # Update famille (nb absences) 
        $data['famille']->nb_absences = $visite->absences + 1;
        #if ($SAVE) $this->Familles->save($data['famille']);
        $tableFamilles = $this->getTableLocator()->get('Familles');
        if ($SAVE) $tableFamilles->save($data['famille']);

        $user = $request_data['user'] ?? null;
        $this->logDB("Famille absente ".$data['famille']->lienPrincipal->nom, $user);

        return $data;
    }

    # Initial (pas de visite créée) | Absent | Excuse ==>> Excusé
    public function absenceExcuse() {
        $data = $this->getRequestDataForVisite(false);  
        return $this->changeStateFromTo(
            [null,Etat::Absent,Etat::Excuse], Etat::Excuse, 
            'Absence excusée pour '.$data['famille']->lienPrincipal->nom, 
            'success', 'Famille excusée',
            '/Beneficiaires/Daily'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);  
        if ($data instanceof Response) return $data;
        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->first();
        # Si pas de visite existante, on la crée
        if (!isset($visite)) {
            $visite = $tableVisites->newEmptyEntity();
            $visite->planning_permanence_date = $data['permanence']->date;
            $visite->contrat_id = $data['contrat']->id;
            $visite->absences = $data['famille']->nb_absences;
        }
        $this->_absenceExcuse($visite, $data);
        # On passe la visite en état "excusé"
        $visite->etat = Etat::Excuse;
        #$visite->etat_modified = FrozenTime::now();
        $visite->etat_modified = $this->NOW;
        $this->logDB('Absence excusée pour '.$data['famille']->lienPrincipal->nom);
        # On sauve la visite
        $tableVisites->save($visite);
        # Retour à la permanence (liste visites)
        $this->Flash->success("<i data-feather='check-circle'></i> Famille excusée.",['escape' => false]);
        return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        */
    }
    private function _absenceExcuse(\App\Model\Entity\EpicerieVisite $visite, $data) {
        # RAZ nb absences de la famille (puisqu'elle est excusée)
        $data['famille']->nb_absences = 0;
        #$this->Familles->save($data['famille']);
        $tableFamilles = $this->getTableLocator()->get('Familles');
        $tableFamilles->save($data['famille']);
        $dateReport = $this->request->getData()["permanence"];
        # On a saisi une nouvelle date de report
        if (isset($dateReport) && $dateReport != '') {
            $visite->date_report = $dateReport;
            $data['contrat']->planning_permanence_date = $dateReport;
            $this->getTableLocator()->get('Contrats')->save($data['contrat']);
            $this->Flash->info("<i data-feather='info'></i> Report enregistré.",['escape' => false]);
        }
        # Pas de date report saisie, on supprime ce report s'il existe déjà dans la visite et dans le contrat
        elseif (isset($visite->date_report)) {
            $visite->date_report = null;
            $data['contrat']->planning_permanence_date = null;
            $this->getTableLocator()->get('Contrats')->save($data['contrat']);
            $this->Flash->warning("<i data-feather='info'></i> Report supprimé.",['escape' => false]);
        }
        # On supprime le vendeur éventuellement affecté à cette visite
        $visite->utilisateur_id = null;
    }


    # Initial (visite pas encore créée) | EnAttente => EnAttente
    public function startVisite() {
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite();  
        if ($data instanceof Response) return $data;
        */
        return $this->changeStateFromTo(
            [null,Etat::EnAttente], Etat::EnAttente, 
            '',
            #"A assigné ".$data['vendeur']->prenom.' '.$data['vendeur']->nom." à la visite de la famille ".$data['famille']->lienPrincipal->nom,
            'success', 'Bénéficiaire mis en attente',
            '/Beneficiaires/Daily'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite();
        # Si on fait "démarrer" sans choisir un vendeur => $data = Cake\Http\Response
        if ($data instanceof Response) {
            /S
            #debug($data);
            object(Cake\Http\Response) id:0 {
                'status' => (int) 302           # (redirection) indique que la ressource est temporairement déplacée vers l'URL contenue dans l'en-tête Location
                'contentType' => 'text/html'
                'headers' => [ ]
                'file' => null
                'fileRange' => [ ]
                'cookies' => object(Cake\Http\Cookie\CookieCollection) id:1 {
                protected cookies => [ ]
                }
                'cacheDirectives' => [ ]
                'body' => ''
            }  
            S/
            return $data;
        }
        /S si normal (vendeur précisé), $data a cette structure :
        #debug($data);
        [
            'contrat' => object(App\Model\Entity\Contrat) id:0 { },
            'permanence' => object(App\Model\Entity\PlanningPermanence) id:4 { },   # date + permanence_id
            'famille' => object(App\Model\Entity\Famille) id:6 { },
            'vendeur' => object(App\Model\Entity\Utilisateur) id:22 { },
        ]
        s/
        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->first();
        if(!isset($visite)){
            $visite = $tableVisites->newEmptyEntity();
            $visite->planning_permanence_date = $data['permanence']->date;
            $visite->contrat_id = $data['contrat']->id;
            $visite->absences = $data['famille']->nb_absences;
        }
        $this->_startVisite($visite,$data);
        $visite->etat = Etat::EnAttente;
        #$visite->etat_modified = FrozenTime::now();
        $visite->etat_modified = $this->NOW;
        $tableVisites->save($visite);
        $this->logDB("A assigné ".$data['vendeur']->prenom.' '.$data['vendeur']->nom." à la visite de la famille ".$data['famille']->lienPrincipal->nom);
        $this->Flash->success("<i data-feather='check-circle'></i> Bénéficiaire mis en attente.",['escape' => false]);
        return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        */
    }  
    private function _startVisite(\App\Model\Entity\EpicerieVisite $visite,$data) {
        $visite->utilisateur_id = $data['vendeur']->id;
        if ($data['famille']->nb_absences > 0) {
            $data['famille']->nb_absences = 0;
            #$this->Familles->save($data['famille']);
            $tableFamilles = $this->getTableLocator()->get('Familles');
            $tableFamilles->save($data['famille']);
            $this->Flash->info("<i data-feather='info'></i> Absences de la famille remises à 0.",['escape' => false]);
        }
    }




    # WAITING|BUYING => BUYING
    /**
     * Edit method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function accessEdit() {
        return $this->changeStateFromTo(
            [Etat::EnAttente, Etat::EnCours], Etat::EnCours, 
            'Etat de la vente : En cours', 'info', 'Etat de la visite : En cours',
            '/EpicerieVisites/achats'
        );

        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);  
        if ($data instanceof Response) return $data;

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();
        
        //Controle de l'état
        $this->Authorization->authorize($visite);
        #if ( !($visite->etat == Etat::EnAttente || $visite->etat == Etat::EnCours) ) {
        if ( !(in_array($visite->etat, [Etat::EnAttente, Etat::EnCours]) ) ) {
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }

        if ($visite->etat != Etat::EnCours) {
            $visite->etat = Etat::EnCours;
            $visite->etat_modified = NOW;
            $tableVisites->save($visite);
            $this->logDB("Etat de la vente : En cours, famille : ".$data['famille']->lienPrincipal->nom);
            $this->Flash->info("<i data-feather='info'></i> Etat de la visite : En cours.",['escape' => false]);
        }
       
        return $this->redirect('/EpicerieVisites/achats/'.$data['contrat']->id.'/'.$data['permanence']->date->format('dmy'));
        */
    }


    # WAITING <= BUYING
    public function annulerVente() {
        return $this->changeStateFromTo(
            [Etat::EnCours], Etat::EnAttente, 
            'Vente annulée', 'warning', 'Vente annulée, le bénéficiaire a été mis en attente',
            '/Beneficiaires/Daily'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if ($data instanceof Response) return $data;

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();

        //Controle de l'état
        $this->Authorization->authorize($visite);
        if ($visite->etat != Etat::EnCours) {
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }

        $this->getTableLocator()->get('AchatLignes')->deleteAll(['contrat_id' => $data['contrat']->id,'date' => $data['permanence']->date]);
        $visite->etat = Etat::EnAttente;
        $visite->etat_modified = NOW;
        $tableVisites->save($visite); 
        
        $this->logDB("Vente annulée : famille ".$data['famille']->lienPrincipal->nom);

        $this->Flash->warning("<i data-feather='info'></i> Vente annulée, le bénéficiaire a été mis en attente.",['escape' => false]);
        return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        */
    }
    private function _annulerVente(\App\Model\Entity\EpicerieVisite $visite, $contrat_id, $perm_date) {
        #$this->getTableLocator()->get('AchatLignes')->deleteAll(['contrat_id' => $data['contrat']->id,'date' => $perm_date]);
        $this->getTableLocator()->get('AchatLignes')->deleteAll(['contrat_id' => $contrat_id, 'date' => $perm_date]);
        $visite->poids_sec = 0;
        $visite->poids_frais = 0;
        $visite->lait = 0;
        $visite->total_achats = 0;
        $visite->total_colis = 0;
        $visite->prix_total = 0;
    }


    # BUYING => PAYING
    public function validerAchats() {
        return $this->changeStateFromTo(
            [Etat::EnCours], Etat::Encaissement, 
            'Achats validés', 'success', 'Vente terminée, le bénéficiaire est attendu pour le paiement',
            '/Beneficiaires/Daily'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if($data instanceof Response){
            return $data;
        }

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();
        
        //Controle de l'état
        $this->Authorization->authorize($visite);
        if ($visite->etat != Etat::EnCours) {
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }

        $visite->etat = Etat::Encaissement;
        $visite->etat_modified = NOW;
        $tableVisites->save($visite);

        $this->logDB("Achats validés : famille ".$data['famille']->lienPrincipal->nom);

        $this->Flash->success("<i data-feather='info'></i> Vente terminée, le bénéficiaire est attendu pour le paiement.",['escape' => false]);
        return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        */
    }
    

    # BUYING <= PAYING
    public function annulerValidationAchats() {
        return $this->changeStateFromTo(
            [Etat::Encaissement], Etat::EnCours, 
            'Retour aux achats (à re-valider)', 'warning', 'Retour aux achats (à re-valider)',
            '/Beneficiaires/Daily'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if ($data instanceof Response) return $data;

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();
        
        //Controle de l'état
        $this->Authorization->authorize($visite);
        if($visite->etat != Etat::Encaissement){
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }

        $visite->etat = Etat::EnCours;
        $visite->etat_modified = NOW;
        $tableVisites->save($visite);

        $this->logDB("Achats annulés : famille ".$data['famille']->lienPrincipal->nom);

        return $this->redirect('/Beneficiaires/Daily/'.$data['permanence']->date->format('dmy'));
        */
    }

    # PAYING ==> PAID
    public function validerPaiement() {
        return $this->changeStateFromTo(
            [Etat::Encaissement], Etat::Finished, 
            'Paiement validé', 'success', 'Le paiement a été validé : visite finie',
            '/Beneficiaires/Daily'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if($data instanceof Response){
            return $data;
        }

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();
        
        //Controle de l'état
        $this->Authorization->authorize($visite);
        if($visite->etat != Etat::Encaissement){
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        } 
        
        $visite->etat = Etat::Finished;
        $visite->etat_modified = NOW;
        $tableVisites->save($visite);

        $this->logDB("Paiement validé : famille ".$data['famille']->lienPrincipal->nom);

        $this->Flash->success("<i data-feather='check-circle'></i> Le paiement a été validé : visite finie.",['escape' => false]);
        return $this->redirect('/Beneficiaires/Daily/'.$data['permanence']->date->format('dmy'));
        */
    }

    # PAYING <== PAID
    public function annulerValidationPaiement() {
        $this->changeStateFromTo(
            [Etat::Finished], Etat::Encaissement, 
            'Paiement annulé', 'success', 'Le paiement a été annulé',
            '/EpicerieVisites/achats'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if($data instanceof Response){
            return $data;
        }
        #debug($data); exit;

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();
        
        // Controle Auth dans src/Policy/EpicerieVisitePolicy.php/canAnnulerValidationPaiement()
        $this->Authorization->authorize($visite);
        
        //Controle de l'état
        if ($visite->etat != Etat::Finished) {
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }

        $visite->etat = Etat::Encaissement;
        $visite->etat_modified = FrozenTime::now();
        $tableVisites->save($visite);

        $this->logDB("Paiement annulé : famille ".$data['famille']->lienPrincipal->nom);

        $this->Flash->success("<i data-feather='check-circle'></i> Le paiement a été annulé.",['escape' => false]);
        return $this->redirect('/EpicerieVisites/achats/'.$data['contrat']->id.'/'.$data['permanence']->date->format('dmy'));
        */
    }

    # BUYING <== PAID
    public function annulerPaiementAndAchats() {
        return $this->changeStateFromTo(
            [Etat::Finished], Etat::EnCours, 
            'Paiement et achats annulés', 'warning', 'Le paiement et les achats ont été annulés',
            '/Beneficiaires/Daily'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if($data instanceof Response){
            return $data;
        }

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();
        //Controle de l'état
        $this->Authorization->authorize($visite);
        if($visite->etat != Etat::Finished){
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        } 
        $visite->etat = Etat::EnCours;
        $visite->etat_modified = FrozenTime::now();
        $tableVisites->save($visite);

        $this->logDB("Paiement et achats annulés : famille ".$data['famille']->lienPrincipal->nom);

        $this->Flash->success("<i data-feather='check-circle'></i> Le paiement et les achats ont été annulés.",['escape' => false]);
        return $this->redirect('/Beneficiaires/Daily/'.$data['permanence']->date->format('dmy'));    
        */
    }


    # Absent ==>> WAITING (ou BUYING si visite passée)
    #TODO: Vérifier qu'on n'appelle jamais cette fonction pour une permanence FUTURE 
    # (on ne peut pas annuler une future absence...)
    public function annulerAbsence() {
        return $this->changeStateFromTo(
            [Etat::Absent], Etat::EnAttente, 
            'Absence annulée', 'success', 'Absence annulée',
            '/Beneficiaires/Daily'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if ($data instanceof Response) return $data;

        // On recup la visite
        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where([
                'contrat_id' => $data['contrat']->id,
                'planning_permanence_date' => $data['permanence']->date
            ])->firstOrFail();
        
        // Pré-requis (postulat, condition initiale) : le B doit déjà etre déclaré absent, sinon sortie (erreur, état incorrect)
        if($visite->etat != Etat::Absent){
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }

        $nombreAbsences = $visite->absences;

        # EP 12/4/23 : changement
        # On ne supprime plus la visite, mais on change seulement son champ "état" :
        # 4 ("absent") => 0 ("en attente")
        ###$tableVisites->delete($visite);
        $PRESENT = False;
        $PASSED = True;
        # Si permanence EN COURS (PRÉSENT) => Etat "en attente" (de l'affectation d'un vendeur)
        if ($PRESENT)
            $visite->etat = Etat::EnAttente;
        else if ($PASSED)
            $visite->etat = Etat::EnCours;
        else {
            # FUTURE => pas possible, erreur
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : on ne peut pas annuler une absence future...",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }
        $tableVisites->save($visite);

        /S
            (LT)
            Imaginons 2 permanences (permanence X qui a eu lieu il y a 2 semaines et permanence Y qui a eu lieu hier). 
            On essaie ici de ne pas modifier le nombre d'absences si l'absence à annuler a eu lieu sur une permanence X. 
            Il faut que ce soit fait seulement sur la dernière permanence (la Y). 
            C'est pas optimal je pense, mais c'est la seule idée que j'ai eu pour pallier à ce problème...
            De manière plus technique, le if vérifie que le nombre d'absences enregistré en BD (au moment où la visite a été créée), 
            corresponde avec la valeur des absences de la famille -1 
            (-1 a cause du fait qu'on veuille annuler). 
            Si ça correspond, on revient aux absences enregistrées.
        S/
        if ($nombreAbsences == $data['famille']->nb_absences - 1) {
            $data['famille']->nb_absences = $nombreAbsences;
            $this->getTableLocator()->get('Familles')->save($data['famille']);
            $this->Flash->info("<i data-feather='info'></i> Famille modifiée (nombre absences = ".$data['famille']->nb_absences.")",['escape' => false]);
        }

        $this->logDB("Absence annulée : famille ".$data['famille']->lienPrincipal->nom);

        $this->Flash->success("<i data-feather='check-circle'></i> Absence annulée.",['escape' => false]);
        return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        */
    }
    private function _annulerAbsence($nombreAbsences, $data_famille) {
        # EP 12/4/23 : changement
        # On ne supprime plus la visite, mais on change seulement son champ "état" :
        # 4 ("absent") => 0 ("en attente")
        ###$tableVisites->delete($visite);
        /*
        # PRÉSENT : par défaut, cas général (on est dans le PRÉSENT) on retourne à l'état WAITING
        $state_to = Etat::EnAttente;
        # PASSÉ ? => BUYING
        if ($perm_date < self::TODAY)
            $state_to = Etat::EnCours;
        */
        # FUTUR => anomalie (on ne peut pas annuler une absence future)
        /*
        else {
            # FUTURE => pas possible, erreur
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : on ne peut pas annuler une absence future...",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }
        */
        ##$tableVisites->save($visite);

        /*
            (LT)
            Imaginons 2 permanences (permanence X qui a eu lieu il y a 2 semaines et permanence Y qui a eu lieu hier). 
            On essaie ici de ne pas modifier le nombre d'absences si l'absence à annuler a eu lieu sur une permanence X. 
            Il faut que ce soit fait seulement sur la dernière permanence (la Y). 
            C'est pas optimal je pense, mais c'est la seule idée que j'ai eu pour pallier à ce problème...
            De manière plus technique, le if vérifie que le nombre d'absences enregistré en BD (au moment où la visite a été créée), 
            corresponde avec la valeur des absences de la famille -1 
            (-1 a cause du fait qu'on veuille annuler). 
            Si ça correspond, on revient aux absences enregistrées.
        */
        if ($nombreAbsences == $data_famille->nb_absences - 1) {
            $data_famille->nb_absences = $nombreAbsences;
            $this->getTableLocator()->get('Familles')->save($data_famille);
            $this->Flash->info("<i data-feather='info'></i> Famille modifiée (nombre absences = ".$data_famille->nb_absences.")",['escape' => false]);
        }
    }


    # Excuse ==>> Absent
    # Absent excusé => Absent NON excusé
    public function annulerAbsenceExcuse() {
        return $this->changeStateFromTo(
            [Etat::Excuse], Etat::Absent, 
            'Excuse annulée', 'success', 'Excuse annulée',
            '/Beneficiaires/Daily'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if($data instanceof Response){
            return $data;
        }

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();

        //Controle de l'état
        if($visite->etat != Etat::Excuse){
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }

        $this->_annulerAbsenceExcuse();
        /S
        if (isset($visite->date_report) && $visite->date_report == $data['contrat']->planning_permanence_date){
            $data['contrat']->planning_permanence_date = null;
            $this->getTableLocator()->get('Contrats')->save($data['contrat']);
        }
        $data['famille']->nb_absences = $visite->absences;
        $this->getTableLocator()->get('Familles')->save($data['famille']);
        $this->Flash->info("<i data-feather='info'></i> Absences de la famille remises à $visite->absences.",['escape' => false]);
        $tableVisites->delete($visite);  
        S/

        $this->logDB("Absence annulée : famille ".$data['famille']->lienPrincipal->nom);

        $this->Flash->success("<i data-feather='check-circle'></i> Absence annulée.",['escape' => false]);
        return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        */
    }
    private function _annulerAbsenceExcuse(\App\Model\Entity\EpicerieVisite $visite, $data) {
        if ( isset($visite->date_report) && $visite->date_report == $data['contrat']->planning_permanence_date ) {
            $data['contrat']->planning_permanence_date = null;
            $this->getTableLocator()->get('Contrats')->save($data['contrat']);
        }
        $data['famille']->nb_absences = $visite->absences;
        $this->getTableLocator()->get('Familles')->save($data['famille']);
        $this->Flash->info("<i data-feather='info'></i> Absences de la famille remises à $visite->absences.",['escape' => false]);
        # (EP) new : on ne supprime plus l'absence, on supprime seulement l'excuse (ça devient une absence NON excusée)
        ##$tableVisites->delete($visite);          
    }



    ####################################################
    #  "TRANSITIONS RÉFLEXIVES" SANS CHANGEMENT D'ETAT #
    ####################################################

    # PAYING => PAYING (retour)
    public function accessEncaissement() {
        return $this->changeStateFromTo(
            [Etat::Encaissement], null, 
            '','','',
            '/EpicerieVisites/achats'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if($data instanceof Response){
            return $data;
        }

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();
        
        //Controle de l'état
        $this->Authorization->authorize($visite);
        if($visite->etat != Etat::Encaissement){
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        } 
        return $this->redirect('/EpicerieVisites/achats/'.$data['contrat']->id.'/'.$data['permanence']->date->format('dmy'));
        */
    }


    # BUYING ==>> BUYING
    public function editArticles() {
        return $this->changeStateFromTo(
            [Etat::EnCours], null, 
            '','','',
            '/EpicerieVisites/achats'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if($data instanceof Response){
            return $data;
        }

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();
        
        //Controle de l'état
        if($visite->etat != Etat::EnCours){
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }

        $this->_editArticles($visite);

        #$this->getTableLocator()->get('EpicerieVisites')->save($visite);
        $tableVisites->save($visite);

        return $this->redirect('/EpicerieVisites/achats/'.$data['contrat']->id.'/'.$data['permanence']->date->format('dmy'));
        */
    }
    private function _editArticles(\App\Model\Entity\EpicerieVisite $visite, $data) {
        $articles = $this->getTableLocator()->get('Articles')->find()->all();

        $total = 0;
        foreach ($articles as $article){
            $case1 = $this->request->getData()["$article->id-50"];
            $case2 = $this->request->getData()["$article->id-100"];
            $case3 = $this->request->getData()["$article->id-150"];
            $case4 = $this->request->getData()["$article->id-200"];
            $caseXX = $this->request->getData()["$article->id-autreMontant"];

            $ligneAchat = $this->getTableLocator()->get('AchatLignes')->find()
                ->where([
                    'contrat_id' => $data['contrat']->id,
                    'date' => $data['permanence']->date->format('Y-m-d'),
                    'article_id' => $article->id
                ])
                ->first();

            // Si on ne trouve pas la ligne achat qui correspond a la vente et à la visite:
            if(!isset($ligneAchat)) {
                $ligneAchat = $this->getTableLocator()->get('AchatLignes')->newEmptyEntity();
                $ligneAchat->contrat_id = $data['contrat']->id;
                $ligneAchat->date = $data['permanence']->date->format('Y-m-d');
                $ligneAchat->article_id = $article->id;
            }
            $ligneAchat->q50 = $case1; $total += intval($case1) * 0.5;
            $ligneAchat->q100 = $case2; $total += intval($case2);
            $ligneAchat->q150 = $case3; $total += intval($case3) * 1.5;
            $ligneAchat->q200 = $case4; $total += intval($case4) * 2;
            $ligneAchat->autre_montant = $caseXX; $total += floatval($caseXX);

            $this->getTableLocator()->get('AchatLignes')->save($ligneAchat);

            if($case1 == '' && '' == $case2 && '' == $case3 && '' == $case4 && '' == $caseXX){
                $this->getTableLocator()->get('AchatLignes')->delete($ligneAchat);
            }
        }

        $visite->total_achats = $total;
        $visite->prix_total = $visite->total_achats + $visite->total_colis;
    }    

    # BUYING ==>> BUYING
    public function editColis() {
        return $this->changeStateFromTo(
            [Etat::EnCours], null, 
            '','','',
            '/EpicerieVisites/achats'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if($data instanceof Response){
            return $data;
        }

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();
        
        //Controle de l'état
        if($visite->etat != Etat::EnCours){
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }
        $this->_editColis($visite);
        $this->getTableLocator()->get('EpicerieVisites')->save($visite);
        return $this->redirect('/EpicerieVisites/achats/'.$data['contrat']->id.'/'.$data['permanence']->date->format('dmy'));
        */
    }
    private function _editColis(\App\Model\Entity\EpicerieVisite $visite) {
        #$total = 0;
        /* C'est tout à l'envers 
        floatval($this->request->getData()["lait"]) > 0 ? $visite->lait = floatval($this->request->getData()["lait"]) : $visite->lait = 0 ;
        floatval($this->request->getData()["poids_frais"]) > 0 ? $visite->poids_frais = floatval($this->request->getData()["poids_frais"]) : $visite->poids_frais = 0 ;
        floatval($this->request->getData()["poids_sec"]) > 0 ? $visite->poids_sec = floatval($this->request->getData()["poids_sec"]) : $visite->poids_sec = 0;
        */
        #$visite->lait = floatval($this->request->getData()["lait"]) > 0 ? floatval($this->request->getData()["lait"]) : 0;
        $visite->lait = max(0, floatval($this->request->getData()["lait"]));
        $visite->poids_frais = max(0, floatval($this->request->getData()["poids_frais"]));
        $visite->poids_sec = max(0, floatval($this->request->getData()["poids_sec"]));
        $visite->total_colis = $this->request->getData()["total_colis"];
        $visite->prix_total = $visite->total_achats + $visite->total_colis;
    }
    

    # PAYING ==>> PAYING
    public function editPaiements() {
        return $this->changeStateFromTo(
            [Etat::Encaissement], null, 
            '','','',
            '/EpicerieVisites/achats'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if($data instanceof Response){
            return $data;
        }

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();
        
        //Controle de l'état
        if($visite->etat != Etat::Encaissement){
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé : l'état de la vente ne vous permet pas d'effectuer cette action.",['escape' => false]);
            return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
        }
        $this->_editPaiements($visite);
        $this->getTableLocator()->get('EpicerieVisites')->save($visite);
        return $this->redirect('/EpicerieVisites/achats/'.$data['contrat']->id.'/'.$data['permanence']->date->format('dmy'));
        */
    }
    private function _editPaiements(\App\Model\Entity\EpicerieVisite $visite) {
        $visite->chq_ca = max(0, floatval($this->request->getData()["chq_ca"]));
        $visite->dette = max(0, floatval($this->request->getData()["dette"]));
        $visite->especes = max(0, floatval($this->request->getData()["especes"]));
        $visite->cb = max(0, floatval($this->request->getData()["cb"]));
        $visite->sole = max(0, $this->request->getData()["sole"]);
        $total = $visite->chq_ca + $visite->dette + $visite->especes + $visite->cb + ($visite->sole * 15);
        $visite->paiement = $total;
    }


    # EnCours | Encaissement | Finished ==>> SAME (réflexif)
    # (il faut au moins que la visite existe...)
    public function editObservation() {
        return $this->changeStateFromTo(
            [Etat::EnCours, Etat::Encaissement, Etat::Finished], null, 
            '','','',
            '/EpicerieVisites/achats'
        );
        /*
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite(false);   
        if($data instanceof Response){
            return $data;
        }
        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->firstOrFail();
        $visite->observation = $this->request->getData()["observation"];
        $tableVisites->save($visite);
        return $this->redirect('/EpicerieVisites/achats/'.$data['contrat']->id.'/'.$data['permanence']->date->format('dmy'));
        */
    }
}
