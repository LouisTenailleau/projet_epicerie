<?php
declare(strict_types=1);

namespace App\Controller;

use Etat;
#use App\Model\Entity\Etat;
use App\Model\Entity\Contrat;
use App\Model\Entity\EpicerieVisite;
use App\Model\Entity\Famille;
use App\Model\Entity\Personne;
use Cake\Http\Response;

use Cake\I18n\FrozenDate;
use Cake\I18n\FrozenTime;

use Cake\Core\Configure;

const MYDEBUG = false;
#const MYDEBUG = true;

function mydebug($arg) {
    if ( Configure::read('debug') && MYDEBUG ) debug($arg);
}


/**
 * Familles Controller
 *
 * @property \App\Model\Table\FamillesTable $Familles
 * @method \App\Model\Entity\Famille[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class FamillesController extends AppController
{



    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function indexUdaf() {  

        /*
	    $personnes = $this->Familles->find()->contain([
	        'Personnes' => [
	            'sort' => 'Personnes.prenom'
	        ],
	        'Personnes.Liens',
            /#
            'Familles.Contrats' => function ($q) {
                return $q->order(['Contrats.date_fin' => 'desc']);
            },
            #/            
	        'Contrats' => [
	            'sort' => ['Contrats.date_fin' => 'DESC']
	        ]
	    ]);     
        */

        # Selection familles ACTIVES sur l'année dernière
        $last_year = FrozenDate::now()->year-1;
        $dateDebut = FrozenDate::createFromFormat('Y-m-d',"$last_year-01-01");
        $dateFin = FrozenDate::createFromFormat('Y-m-d',"$last_year-12-31");
        #debug($dateFin->diff($dateDebut));
        $famillesActivesIds = $this->getTableLocator()->get('Contrats')->find('list',['keyField' => 'id','valueField' => 'famille_id'])
            ->where([
                'date_fin >=' => $dateDebut,
                'date_debut <=' => $dateFin, 
            ])
            ->toArray();

        # Liste de toutes les personnes principales de chaque famille (active l'an dernier), 
        # avec les autres personnes et les contrats de la famille
        $personnes = $this->getTableLocator()->get('Personnes')->find()
            ->where(['famille_id IN' => $famillesActivesIds])
            ->where(['Liens.nom' => 'principal'])
            ->contain([
                # Personne
                'Liens',
                'Situationfams',
                'Situationpros',
                # Familles                
                'Familles.Personnes',
                'Familles.Personnes.Liens',
                #'Familles.Personnes.Situationfams',
                #'Familles.Personnes.Situationpros',
                'Familles.Contrats' => function ($q) {
                    return $q->order(['Contrats.date_fin' => 'desc']);
                },
                'Familles.Contrats.Permanences',
                'Familles.Contrats.Horaires',
                'Familles.Contrats.Transactions',
           ])
           ->order(['Personnes.nom'=>'asc', 'Personnes.prenom'=>'asc']);
        
        /*
        // Filtre par défaut
        $filtreActif = 'All';

        if ($this->request->is(['get'])) {
            $form = $this->request->getQuery();
            if(isset($form)){
                $filtreActif = isset($form['filters']) ? $form['filters'] : 'All';
            }
        }
    
        //$TODAY = new FrozenDate( date('Y-m-d') );
        $TODAY = FrozenDate::now();

        switch($filtreActif) {

            case 'All':
                //$filtreActif = 'All';
                break;

            case 'SansContrats':
                //$filtreActif = 'SansContrats';
                $personnes = $personnes->all()->filter(function ($person, $key) {
                    return (empty($person->famille->contrats));
                });
                break;

            // Contrats datant de moins d'1 mois
            case 'NewOnly': 
                //$filtreActif = 'NewOnly';
                $personnes = $personnes->all()->filter(
                    function ($person, $key) use($TODAY) {
                        return
                            $person->famille->contrats
                            && 
                            new FrozenDate($person->famille->contrats[0]->date_debut) >= $TODAY->subMonth(1);
                    }
                );
                break;

            // On filtre sur les familles "inactives" (pas de contrat OU dernier contrat terminé)
            case 'Inactifs':
                //$filtreActif = 'Inactifs';
                $personnes = $personnes->all()->filter(function ($person, $key) use($TODAY) {
                    if(!empty($person->famille->contrats))
                        return new FrozenDate($person->famille->contrats[0]->date_fin) < $TODAY;
                    return true;
                });
                break;
                
            // Actif ou ContratTemporaire ou Filtre inconnu => Actif
            default:
                // On filtre sur les familles "actives" (au moins 1 contrat ET en cours)
                #if ($filtreActif != 'ContratsTemp') $filtreActif = 'Actifs';
                if (! in_array($filtreActif,['ContratsTemp', 'ContratsSusp']) ) $filtreActif = 'Actifs';
                $personnes = $personnes->all()->filter(function ($p, $key) use($TODAY) {
                    return 
                        $p->famille->contrats 
                        // Contrat actif = commencé et pas fini
                        && new FrozenDate($p->famille->contrats[0]->date_fin) >= $TODAY
                        && new FrozenDate($p->famille->contrats[0]->date_debut) <= $TODAY;
                });
                break;
        
        } // end switch

        // Contrats temporaires (et actifs)
        if ($filtreActif == 'ContratsTemp') {
            $personnes = $personnes->filter(
                function ($p, $key) {
                    return $p->famille->contrats[0]->temporaire;
                }
            );
        }

        // Contrats temporaires (et actifs)
        if ($filtreActif == 'ContratsSusp') {
            $personnes = $personnes->filter(
                function ($p, $key) {
                    return (
                        # Suspension contrat activée...
                        $p->famille->contrat_susp_date_deb
                        &&
                        # ... et active à la date du jour (ni passée, ni future)
                        (
                            $p->famille->contrat_susp_date_deb <= $this->TODAY
                            &&
                            $p->famille->contrat_susp_date_fin >= $this->TODAY
                        )
                    );
                }
            );
        }
        */

        // Dans tous les cas, ne garder QUE LE DERNIER contrat (si existe) :
        $personnes = $personnes->toList();
        /*
        foreach ($personnes as $p)
            if ($p->famille->contrats) $p->famille->contrats = [ $p->famille->contrats[0] ];
        */

        #$this->set(compact('last_year', 'personnes','filtreActif'));
        $this->set(compact('last_year', 'personnes'));
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     * @uses \templates\Familles\index.php
     */
    public function index() {  
        // Liste de toutes les familles, avec seulement le contact ppal, et tous ses contrats
        $personnes = $this->getTableLocator()->get('Personnes')->find()
           ->contain([
                # Personne
                'Liens',
                'Situationfams',
                'Situationpros',
                # Famille
                'Familles.Contrats' => function ($q) {
                    return $q->order(['Contrats.date_fin' => 'desc']);
                },
                'Familles.Contrats.Permanences',
                'Familles.Contrats.Horaires',
                'Familles.Contrats.Transactions',
           ])
           ->where(['Liens.nom' => 'principal'])
           ->order(['Personnes.nom'=>'asc', 'Personnes.prenom'=>'asc']);
        
        // Filtre par défaut
        $filtreActif = 'All';

        if ($this->request->is(['get'])) {
            $form = $this->request->getQuery();
            if(isset($form)){
                isset($form['filters']) ? $filtreActif = $form['filters'] : $filtreActif = 'All';
            }
        }
    
        //$TODAY = new FrozenDate( date('Y-m-d') );
        $TODAY = FrozenDate::now();

        switch($filtreActif) {

            case 'All':
                //$filtreActif = 'All';
                break;

            case 'SansContrats':
                //$filtreActif = 'SansContrats';
                $personnes = $personnes->all()->filter(function ($p, $key) {
                    return (empty($p->famille->contrats));
                });
                break;

            // Contrats datant de moins d'1 mois
            case 'NewOnly': 
                //$filtreActif = 'NewOnly';
                $personnes = $personnes->all()->filter(
                    function ($p, $key) use($TODAY) {
                        return
                            $p->famille->contrats
                            && 
                            new FrozenDate($p->famille->contrats[0]->date_debut) >= $TODAY->subMonth(1);
                    }
                );
                break;

            // Pas de contrat OU dernier contrat terminé
            case 'Inactifs':
                //$filtreActif = 'Inactifs';
                $personnes = $personnes->all()->filter(function ($p, $key) use($TODAY) {
                    if(!empty($p->famille->contrats))
                        return new FrozenDate($p->famille->contrats[0]->date_fin) < $TODAY;
                    return true;
                });
                break;
                
            // Actifs (par défaut et aussi si filtre inconnu) ou Contrat temporaire ou contrat suspendu ou Etudiants (car ils sont aussi actifs)
            default:
                // On filtre sur les familles "actives" (au moins 1 contrat ET en cours)
                #if ($filtreActif != 'ContratsTemp') $filtreActif = 'Actifs';
                if (! in_array($filtreActif,['ContratsTemp', 'ContratsSusp', 'Etudiants']) ) $filtreActif = 'Actifs';
                $personnes = $personnes->all()->filter(function ($p, $key) use($TODAY) {
                    return 
                        $p->famille->contrats 
                        // Contrat actif = commencé et pas fini
                        && new FrozenDate($p->famille->contrats[0]->date_fin) >= $TODAY
                        && new FrozenDate($p->famille->contrats[0]->date_debut) <= $TODAY;
                });
                break;
        
        } // end switch

        // Contrats temporaires (et actifs)
        if ($filtreActif == 'ContratsTemp') {
            $personnes = $personnes->filter(
                function ($p, $key) {
                    return $p->famille->contrats[0]->temporaire;
                }
            );
        }

        // Contrats temporaires (et actifs)
        if ($filtreActif == 'ContratsSusp') {
            $personnes = $personnes->filter(
                function ($p, $key) {
                    return (
                        # Suspension contrat activée...
                        $p->famille->contrat_susp_date_deb
                        &&
                        # ... et active à la date du jour (ni passée, ni future)
                        (
                            $p->famille->contrat_susp_date_deb <= $this->TODAY
                            &&
                            $p->famille->contrat_susp_date_fin >= $this->TODAY
                        )
                    );
                }
            );
        }

        // Contrats temporaires (et actifs)
        if ($filtreActif == 'Etudiants') {
            $personnes = $personnes->filter(
                function ($p, $key) {
                    return $p->situationpro && $p->situationpro->nom=="Étudiant(e)";
                }
            );
        }        

        // Dans tous les cas, ne garder QUE LE DERNIER contrat (si existe) :
        $personnes = $personnes->toList();
        foreach ($personnes as $p)
            if ($p->famille->contrats) $p->famille->contrats = [ $p->famille->contrats[0] ];

        $this->set(compact('personnes','filtreActif'));
    }

    /**
     * View method
     *
     * @param string|null $id Famille id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view(int $id = null) {
        $famille = $this->Familles->get($id, [
            'contain' => [
                'Personnes', 
                'Personnes.Liens', 
                'Personnes.Situationpros', 
                'Contrats' => [
                    'sort' => ['Contrats.date_fin'=>'DESC', 'Contrats.date_debut'=>'DESC']
                ], 
                'Contrats.Permanences', 
                'Contrats.Horaires', 
                'Contrats.Transactions',
                'Contrats.ReportHoraire',
                'Contrats.ContratTypes',
                'Contrats.EpicerieVisites' => ['sort' => ['EpicerieVisites.planning_permanence_date' => 'DESC']],
                'Contrats.EpicerieVisites.Utilisateurs'
            ]
        ]);

        $persPrincipale = null;
        foreach ($famille->personnes as $personne) {
            if ($personne->lien_id == 1) {
                $persPrincipale = $personne;
                break;
            }
        }

        /* 
        Création des listes pour les SELECT (liens, situation fam et pro, transaction, horaires, permanences, contrats)
        (https://book.cakephp.org/4/en/orm/retrieving-data-and-resultsets.html#finding-key-value-pairs)
        */

        $liens = $this->Familles->Personnes->Liens->find('list')->all();
        /*
        dump($liens);
        foreach ($liens as $id => $name) {echo "$id : $name";}
        $liens_set = $this->Familles->Personnes->Liens->find()->all();
        $liens = [];
        foreach ($liens_set as $lien) {
            $liens[$lien->id] = $lien->nom;
        }
        #dump($liens);
        */

        $situationfams = $this->Familles->Personnes->Situationfams->find('list')->all();
        /*
        $situationfams_set = $this->Familles->Personnes->Situationfams->find()->all();
        $situationfams = [];
        foreach ($situationfams_set as $situationfam) {
            $situationfams[$situationfam->id] = $situationfam->nom;
        }
        */
        
        $situationpros = $this->Familles->Personnes->Situationpros->find('list')->all();
        /*
        $situationpros_set = $this->Familles->Personnes->Situationpros->find()->all();
        $situationpros = [];
        foreach ($situationpros_set as $situationpro) {
            $situationpros[$situationpro->id] = $situationpro->nom;
        } 
        */       

        # TODO : utiliser plutôt cette méthode => https://book.cakephp.org/4/en/orm/retrieving-data-and-resultsets.html#customize-key-value-output
        $permanences_set = $this->Familles->Contrats->Permanences->find()->all();
        $permanences = [];
        foreach ($permanences_set as $permanence) {
            $permanences[$permanence->id] = $permanence->nom.' '.$permanence->couleur;
        }

        $horaires_set = $this->Familles->Contrats->Horaires->find()->all();
        $horaires = [];
        foreach ($horaires_set as $horaire) {
            $horaires[$horaire->id] = $horaire->heure_debut->format('H') . 'H - ' . $horaire->heure_fin->format('H') . 'H';
        }

        $transactions = $this->Familles->Contrats->Transactions->find('list')->all();
        /*
        $transactions_set = $this->Familles->Contrats->Transactions->find()->all();
        $transactions = [];
        foreach ($transactions_set as $transaction) {
            $transactions[$transaction->id] = $transaction->type;
        }
        */

        $contrat_types = $this->Familles->Contrats->ContratTypes->find('list')->all();
        /*
        $contrat_types_set = $this->Familles->Contrats->ContratTypes->find()->all();
        $contrat_types = [];
        foreach ($contrat_types_set as $contrat_type) {
            $contrat_types[$contrat_type->id] = $contrat_type->name;
        }        
        #mymydebug($contrat_types);
        */

        $newRecurrence = isset($famille->contrats[0]->recurrence) ? $famille->contrats[0]->recurrence + 1 : 1;

        if(isset($famille->contrats[0]->planning_permanence_date) && $famille->contrats[0]->planning_permanence_date >= FrozenDate::now() && $famille->contrats[0]->planning_permanence_date >= $famille->contrats[0]->date_debut && $famille->contrats[0]->planning_permanence_date <= $famille->contrats[0]->date_fin){
            $nextVisite = $this->getTableLocator()->get('PlanningPermanences')->find()
                ->where(['date' => $famille->contrats[0]->planning_permanence_date])
                ->contain('Permanences')
                ->firstOrFail();
            if ($nextVisite->date > $famille->contrats[0]->date_fin || $nextVisite->date < $famille->contrats[0]->date_debut) {
                $nextVisite = null;
            } else {
                $nextVisite->date = $nextVisite->date->format('d/m/Y').' (report)';
            }
        } elseif (isset($famille->contrats[0])) {
            $nextVisite = $this->getTableLocator()->get('PlanningPermanences')->find()
                ->where([
                    'permanence_id' => $famille->contrats[0]->permanence->id,
                    'date >=' => $famille->contrats[0]->date_debut,
                    'date >=' => FrozenDate::now()
                ])
                ->orderAsc('date')
                ->contain('Permanences')
                ->firstOrFail();
            if ($nextVisite->date > $famille->contrats[0]->date_fin || $nextVisite->date < $famille->contrats[0]->date_debut) {
                $nextVisite = null;
            } else {
                $nextVisite->date = $nextVisite->date->format('d/m/Y');
            }
        }else{
            $nextVisite = null;
        }

        $queryPlanningPermanences = $this->getTableLocator()->get('PlanningPermanences')->find()
            ->where([
                'date >=' => date('Y-m-d'),
                'permanence_id IS NOT' => null
            ])
            ->order([
                'date' => 'ASC'
            ])
            ->contain(['Permanences']);       

        $addPersonne = new Personne();
        $addContrat = new Contrat();
        
        
        // GESTION SOLS et CHEQUES CA
        
        //$nb_sol_and_chq_ca = $famille->nb_sol_and_chq_ca;
        $nb_sol_and_chq_ca = $famille->getNbSolAndChqCAForPermDay();
        //$nb_sol_and_chq_ca = $famille->nbSolAndChqCA;
        $nb_total_sol_used = $nb_sol_and_chq_ca["nb_sol_used"];
        $nb_total_chq_ca_used = $nb_sol_and_chq_ca["nb_chq_ca_used"];
        $nb_total_chq_ca_allowed = $nb_sol_and_chq_ca["nb_chq_ca_allowed"];
        
        /*
        // - Compte total Cheques CA autorisés
        $nb_total_chq_ca_allowed = 0;
        foreach ($famille->personnes as $personne) {
            if ($personne->date_naissance) {
                $age = FrozenDate::now()->diff($personne->date_naissance)->y;
                // autorisé si (18 <= $age <= 30)
                if ( 18<=$age && $age<=30) $nb_total_chq_ca_allowed ++;
            }
            
        }
        // sur 4 mois
        $nb_total_chq_ca_allowed *= 4;

        // - Compte total SOLs et Cheques CA utilisés
        $nb_chq_ca_solde_init = $famille->chq_ca_solde_init;
        $nb_sol_solde_init = $famille->sol_solde_init;
        
        $nb_total_sol_used = 0;
        $nb_total_chq_ca_used = 0;
        if ($famille->is_allowed_sol || $nb_total_chq_ca_allowed>0) {
            foreach($famille->contrats as $contrat) {
                $nb_sol_for_contrat = 0;
                $nb_chq_ca_for_contrat = 0;
                foreach($contrat->epicerie_visites as $visite) {
                     $nb_sol_for_contrat += $visite->sole;
                     $nb_chq_ca_for_contrat += $visite->chq_ca;
                }
                $nb_total_sol_used += $nb_sol_for_contrat;
                $nb_total_chq_ca_used += $nb_chq_ca_for_contrat;
            }
        }
        $nb_total_sol_used += $nb_sol_solde_init;
        (int) ($nb_total_chq_ca_used /= 15); // nb chq = total montant / 15 €  
        $nb_total_chq_ca_used += $nb_chq_ca_solde_init;
        */

        # TRI des personnes
        # 0 - Tri des personnes par age décroissant
        usort($famille->personnes, function ($item1, $item2) {
            return $item1['date_naissance'] <=> $item2['date_naissance'];
        });
        # 1 - Principal en 1er
        $personnes_sorted = [];
        foreach ($famille->personnes as $personne)
            if ($personne->lien->nom=="principal") {
                $personnes_sorted[] = $personne;
                break;
            }
        # 2 - Conjoint en 2e
        foreach ($famille->personnes as $personne)
            if ($personne->lien->nom=="conjoint") {
                $personnes_sorted[] = $personne;
                break;
            }
        # 3 - Toutes les autres à la suite (par age décroisant)
        foreach ($famille->personnes as $personne)
            if (!in_array($personne->lien->nom, ['principal','conjoint'])) $personnes_sorted[] = $personne;

        /* DEBUG LE TRI
        #echo "<pre>";
        var_dump("SORTED");
        var_dump("------");
        foreach ($personnes_sorted as $personne) { 
                #var_dump($personne->nom);
                var_dump($personne->prenom);
                var_dump($personne->date_naissance);
        }
        var_dump("UNSORTED");
        var_dump("------");
        foreach ($famille->personnes as $personne) { 
            #var_dump($personne->nom);
            var_dump($personne->prenom);
            var_dump($personne->date_naissance);
        }
        echo "</pre>";
        */

        $famille->personnes = $personnes_sorted;
        $this->set(compact(
            'famille', 
            'nb_total_sol_used', 
            'nb_total_chq_ca_used', 
            'nb_total_chq_ca_allowed', 
            'persPrincipale', 
            'liens', 
            'situationfams',
            'situationpros',
            'permanences', 
            'horaires', 
            'transactions',
            'contrat_types',
            'addPersonne', 
            'addContrat', 
            'newRecurrence',
            'nextVisite'
        ));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $famille = $this->Familles->newEmptyEntity();
        $personne = new Personne();

        if ($this->request->is('post')) {
            $famillestable = $this->getTableLocator()->get('Familles');
            $famille = $famillestable->patchEntity($famille, $this->request->getData()["famille"]);
            $famillestable->save($famille);

            $personnestable = $this->getTableLocator()->get('Personnes');
            $personne = $personnestable->patchEntity($personne, $this->request->getData()["personne"]);
            $personne->famille_id = $famille->id;
            $personne->lien_id = '1';

            if ($personnestable->save($personne)) {
                $this->logDB("Famille ajoutée : $personne->nom");

                $this->Flash->success(__('La famille a bien été ajoutée.'));
                return $this->redirect(['action' => "view/$famille->id"]);
            }
            $this->Flash->error(__('La famille ne peut pas être ajoutée, veuillez réessayer.'));
        }

        $liens = $this->Familles->Personnes->Liens->find('list', ['limit' => 200]);

        $liens_set = $this->Familles->Personnes->Liens->find()->all();
        $liens = [];
        foreach ($liens_set as $lien) {
            $liens[$lien->id] = $lien->nom;
        }

        $this->set(compact('famille', 'personne', 'liens'));


    }

    /**
     * Edit method
     *
     * @param string|null $id Famille id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit(int $id = null)
    {
        $famille = $this->Familles->get($id, [
            'contain' => [],
        ]);
        $lienPrincipal = $this->getTableLocator()->get('Liens')->find()->where(['nom' => 'principal'])->firstOrFail();
        $personnePrincipal = $this->getTableLocator()->get('Personnes')->find()->where(['famille_id' => $famille->id,'lien_id' => $lienPrincipal->id])->first();

        if ($this->request->is(['patch', 'post', 'put'])) {
            //var_dump($this->request->getData());
            //mydebug("XXXX");
            $famille = $this->Familles->patchEntity($famille, $this->request->getData());
            //var_dump($famille);
            //exit;
            if ($this->Familles->save($famille)) {
                $this->logDB("Famille modifiée : ".$personnePrincipal->nom);
                $this->Flash->success(__('La famille a bien été modifiée.'));
                return $this->redirect(['action' => 'view', $famille->id]);
            }
            $this->Flash->error(__('La famille n\'a pas pu être enregistrée, veuillez réessayer.'));
        }
        $this->set(compact('famille', 'personnePrincipal'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Famille id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete(int $id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $famille = $this->Familles->get($id);
        $personnes = $this->getTableLocator()->get('Personnes')->find()->where(['famille_id' => $famille->id])->toArray();
        $contrats = $this->getTableLocator()->get('Contrats')->find()->where(['famille_id' => $famille->id])->toArray();

        foreach($contrats as $contrat){
            $this->getTableLocator()->get('AchatLignes')->deleteAll(['contrat_id' => $contrat->id]);
            $this->getTableLocator()->get('EpicerieVisites')->deleteAll(['contrat_id' => $contrat->id]);
            $this->getTableLocator()->get('Contrats')->delete($contrat);
        }

        foreach ($personnes as $personne) {
            $this->getTableLocator()->get('Personnes')->delete($personne);
        }
        if ($this->Familles->delete($famille)) {
            $this->logDB("Famille supprimée : ".$personne->nom);
            $this->Flash->success(__('La famille a été supprimée'));
        } else {
            $this->Flash->error(__('Une erreur s`\'est produite pendant la suppression. Veuillez réessayer.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    #TODO: (EP)MOVE TO EpicerieVisitesController !!!
    /**
     * Affiches les familles par permanences
     */
    #public function viewDailyList(?string $pfDate) {
    public function viewDailyList(string $pfDate = null) {

        // Nouvelle solution EP (au lieu de ancienne LT)
        $EP=true;
        //$EP=false;
        $visite = new EpicerieVisite();

        // Si pas de date donnée
        if (!isset($pfDate)) {
            $form = $this->request->getQuery();
            //if (!isset($form['id']) || $form['id'] == '') {
            // Si id given, on prend cette date
            if (isset($form['id']) && $form['id']!='') 
                $pfDate = $form['id'];
            // sinon, on cherche la permanence la plus proche à partir d'aujourd'hui
            else
                $pfDate = $this->getTableLocator()->get('PlanningPermanences')->find()
                    ->where(['date >=' => FrozenDate::now()->format('Y-m-d')])
                    ->first()
                    ->date->format('dmy');
        }

        // Date de permanence demandée, avec le nom et la couleur du jour (mardi jaune, ...)
        $permanencePlanif = $this->getTableLocator()->get('PlanningPermanences')
            ->get(FrozenDate::createFromFormat('dmy',$pfDate)->format('Y-m-d'),
                ['contain' => ['Permanences']]
            );

        // ???
        if ($permanencePlanif->permanence_id == null)
            $permanencePlanif = $permanencePlanif->permanenceSuivante;

        $permanences = $this->rechercheListe13Permanences($permanencePlanif->date);

        $datePermanenceFormat = $permanencePlanif->date->format('Y-m-d');
        $permanence = $this->getTableLocator()->get('Permanences')->get($permanencePlanif->permanence_id);
        #debug($permanence); exit;
        $permanenceSuivante = $permanencePlanif->permanenceSuivante;
        $permanencePrecedente = $permanencePlanif->permanencePrecedente;

        /* 
        * 1 - Recup de TOUTES les familles convoquées
        *
        * 2 - Traitement supplémentaire SEULEMENT SI DATE PASSÉE OU PRÉSENTE (on ne fait rien si FUTURE)
        * Ce traitement ajoute les champs liés aux visites effectuées (totaux, vendeur, …)
        * 
        * NB : on pourrait éventuellement faire ce traitement aussi pour une date future, ça ajouterait des champs visite vides par défaut)
        */

        $contratsIDsWithVisite = [];
        $contratsIDsWithVisite = $this->getTableLocator()->get('EpicerieVisites')
            ->find('list',['keyField'=>'contrat_id', 'valueField'=>'contrat_id'])
            ->where(['planning_permanence_date' => $permanencePlanif->date])
            ->all()->toList();

        // $familles_actives = find les familles (contact ppal) qui ont un contrat actif à la date $JP
        $famillesActives = $this->Familles->find()

            # 1 - Contains Contrat, Personnes, Liens
            ->contain([

                # - contains CONTRATS
                'Contrats' => function($q) use ($datePermanenceFormat,$permanencePlanif,$contratsIDsWithVisite,$EP) {

                    $selectContratsActifsForPermanence = [
                        # \MR (RG)
                        # 1) Contrat commence AVANT (ou le jour J) et finit APRÈS (ou le jour J) le jour de la Permanence
                        'Contrats.date_debut <=' => $datePermanenceFormat,
                        'Contrats.date_fin >=' => $datePermanenceFormat,
                        # 2) Jour de permanence du contrat (mardi, vendredi, ou samedi) = celui de la Permanence
                        'OR' => [
                            ['Contrats.permanence_id' => $permanencePlanif->permanence_id],
                            ['Contrats.planning_permanence_date' => $datePermanenceFormat]
                        ]
                    ];

                    // Si il y a des visites existantes (perm passée ou présente)
                    $q = empty($contratsIDsWithVisite) ?
                        // Pas de visite (perm présente ou future)
                        $q->where(
                            $selectContratsActifsForPermanence
                        )
                        :
                        $q->where([
                            'OR' => [
                                ['Contrats.id IN' => $contratsIDsWithVisite],
                                $selectContratsActifsForPermanence
                            ]
                        ]);

                    # On trie les contrats pour avoir la date_debut la plus récente en 1er => indice [0]
                    $q->order(['Contrats.date_debut' => 'desc',]);

                    $res = $q->contain([
                        'Transactions',
                        'Permanences',
                        'Horaires',
                        'ContratTypes',
                        
                        //EP1 (toutes les visites)
                        //'EpicerieVisites',
                        
                        /*
                        //LT (seulement la visite pour la perm)
                        'EpicerieVisites' => function($q) use ($datePermanenceFormat){
                            return $q->where([
                                'EpicerieVisites.planning_permanence_date' => $datePermanenceFormat
                            ]);
                        },
                        'EpicerieVisites.Utilisateurs',
                        'EpicerieVisites.Contrats',
                        */

                        //EP2 (toutes les visites, en utilisant un alias pour pouvoir garder EpicerieVisites comme avant)
                        //'EpicVisAll',                        

                    ]); // contain 2 (lié à contrat)

                    if ($EP) $res = $res->contain([
                        // (toutes les visites)
                        'EpicerieVisites',
                    ]);
                    else $res = $res->contain([
                        // (seulement la visite pour la perm)
                        'EpicerieVisites' => function($q) use ($datePermanenceFormat) {
                            return $q->where([
                                'EpicerieVisites.planning_permanence_date' => $datePermanenceFormat
                            ]);
                        },
                    ]);

                    return $res->contain([
                        'EpicerieVisites.Utilisateurs',
                        'EpicerieVisites.Contrats',
                    ]);

                }, // Contrats

                # - contains also PERSONNES & LIENS
                'Personnes',
                'Personnes.Liens'

            ]) // contain 1
            
            # 2) all()
            # EP 2023/06/20 : ajout condition contrat suspendu
            # On prend seulement les familles qui ont au moins 1 contrat (actif et NON SUSPENDU)
            //->all()->filter(function ($famille, $key) use ($permanencePlanif) {
            #->all()->filter(function ($famille, $key) {
            ->all()->filter(function ($famille, $key) use ($permanencePlanif, $contratsIDsWithVisite) {
                #return isset($famille->contrats[0]);
                # On supprime la famille si pas de contrat en cours
                if (! isset($famille->contrats[0]) ) return false;
                # On supprime aussi la famille si le contrat est SUSPENDU (pour cette permanence) ET qu'il n'y a pas de visite existante pour le contrat en cours (pour cette permanence) 
                #$is_contrat_suspendu = $famille->contrat_susp_date_deb || $famille->contrat_susp_date_fin;
                $is_contrat_suspendu = $famille->contrat_susp_date_deb;
                if ($is_contrat_suspendu) {
                    #if ($famille->contrat_susp_date_deb) $is_contrat_suspendu = $famille->contrat_susp_date_deb <= $permanencePlanif->date;
                    $is_contrat_suspendu = $famille->contrat_susp_date_deb <= $permanencePlanif->date;
                    if ($famille->contrat_susp_date_fin) $is_contrat_suspendu = $is_contrat_suspendu && $famille->contrat_susp_date_fin >= $permanencePlanif->date;
                }
                if ($is_contrat_suspendu) return in_array($famille->contrats[0]->id, $contratsIDsWithVisite);
                # Sinon, par défaut, on garde la famille
                return true;
            })
            
            # 3) sort
            ->sortBy(
                function ($famille) {
                    return $famille->horaireDebut.' '.$famille->nom;
                }
                ,SORT_ASC
                ,SORT_STRING
            )
        ; // famillesActives

        /*
        * Pour chaque famille, et pour la permanence en cours, on ajoute :
        * 
        * - 1) LA visite (si elle existe)
        *   => s'il y en a une, on l'ajoute à l'objet Famille (elle sera accessible par $famille->visite_for_this_perm)
        * 
        * ET
        *
        * - 2) la dette précédente le cas échéant (seulement pour une perm du PRÉSENT)
        *
        */
        if ($EP) {
        $TODAY = FrozenDate::now();
        foreach($famillesActives as $famille) {
            #mydebug($famille);

            # 1) On ajoute LA visite (si elle existe) (pour cette perm)
            # Par défaut, pas de visite (null)
            $famille->visite_for_this_perm = null;
            foreach($famille->contrats as $contrat)
                foreach($contrat->epicerie_visites as $visite) {
                    //mydebug($visite->planning_permanence_date);
                    //mydebug($permanencePlanif->date);
                    if ($visite->planning_permanence_date == $permanencePlanif->date) 
                    $famille->visite_for_this_perm = $visite;
                }
            
            # TODO: meme code que dans EpicerieVisitesController.achats() => à factoriser
            # 2) On ajoute la dette précédente le cas échéant (pour cette perm, et seulement si cette perm est au PRÉSENT)
            # Calcul de la dette en cours éventuelle (ancienne)
            # On cherche la dernière dette dans la visite PRÉCÉDENTE (sauf absence, dans ce cas on regarde encore plus avant)
            # Par défaut, pas de dette précédente
            $dette = 0.00;
            if ($permanencePlanif->date==$TODAY) {
                // Get contrats ids (only)
                $contrats_ids = [];
                foreach ($famille->contrats as $c) {
                    $contrats_ids[] = $c->id;
                }
                // Get toutes les visites précédentes pour cette famille (c'est à dire pour cette liste de contrats ids) en partant de la plus récente
                $visitePrecedentes = $this->getTableLocator()->get('EpicerieVisites')
                    ->find()
                    ->where([
                        'planning_permanence_date <' => $permanencePlanif->date,
                        #'contrat_id' => $contrat->id,
                        'contrat_id IN' => $contrats_ids,
                        #'contrat_id IN' => [300000],
                        'etat NOT IN' => [Etat::Absent, Etat::Excuse],
                    ])
                    ->order(['planning_permanence_date' => 'DESC'])
                    ->all()
                    ->toList();
                    #->first();
                // Dans cette liste de visites, je prend la 1ère pour reporter sa dette s'il y en a une (nouvelle) de contractée
                if(count($visitePrecedentes)>0){
                    $dette = $visitePrecedentes[0]->dette;
                }
            }
            $famille->dette_prec = $dette;

        }
        } // if EP

        $famillesAchats = [];
        $famillesColis = [];
        $famillesContratsTemporaires = [];
        $famillesContratsExceptionnels = [];
        foreach($famillesActives as $famille) {

            /*
            #mydebug($famille->lastContrat);
            if ( Configure::read('debug') ) {
                foreach ($famille->personnes as $p)
                    if ($p->nom=='GALICHET') {
                        mydebug("GALICHET:");
                        mydebug($famille->contrats);
                        mydebug($famille->lastContrat);
                        mydebug($famille->lastContrat->planning_permanence_date);
                        mydebug($permanencePlanif->permanence_id);
                        mydebug("Personnes :");
                        mydebug($famille->personnes);
                    }
            }
            */
            // report
            if (
                # /Model/Entity/Famille.php/_getLastContrat()
                isset($famille->lastContrat->planning_permanence_date) && $famille->lastContrat->planning_permanence_date == $permanencePlanif->date 
                || 
                $permanencePlanif->permanence_id != $famille->lastContrat->permanence_id
            ) {
                if ( Configure::read('debug') ) {
                    #/*
                    mydebug($famille->lastContrat);
                    mydebug($famille->lastContrat->planning_permanence_date);
                    mydebug($permanencePlanif->permanence_id);
                    mydebug("Personnes :");
                    mydebug($famille->personnes);
                    #*/
                }
                $famille->lienPrincipal->prenom .= ' <strong>(REPORT)</strong> ';
            }
            
            // contrats tempo
            #if ($famille->lastContrat->temporaire)
            if ($famille->lastContrat->contrat_type->name == "temporaire")
                $famillesContratsTemporaires[] = $famille;

            elseif ($famille->lastContrat->contrat_type->name == "exceptionnel")
                $famillesContratsExceptionnels[] = $famille;
                
            // achats
            elseif ($famille->lastContrat->transaction->type == 'achat')
                $famillesAchats[] = $famille;
            
            // colis
            elseif ($famille->lastContrat->transaction->type == 'colis')
                $famillesColis[] = $famille;
        
        } // foreach $familles

        # 1. recherche des bénévoles vendeurs
        $roleVendeurID = $this->getTableLocator()->get('Roles')->find()->where(['nom' => 'vendeur'])->first()->id;
        $vendeursQuery = $this->getTableLocator()->get('Utilisateurs')->find()
            ->where([
                'OR' => ['date_sortie >=' => FrozenDate::now(), 'date_sortie IS' => null],
                'Utilisateurs.id IN' => $arrayIdsUtils = $this->getTableLocator()->get('RolesUtilisateurs')->find()
                                                 ->select(['utilisateur_id'])
                                                 ->where(['role_id' => $roleVendeurID])
            ])
            ->innerJoinWith('Permanences', function ($q) use ($permanence) {
                return $q->where(['Permanences.id' => $permanence->id]);
            })
            ->order(['Utilisateurs.nom' => 'ASC','Utilisateurs.prenom' => 'ASC'])
            ->all();

        $vendeurs = [];
        foreach($vendeursQuery as $vendeur)
            $vendeurs[$vendeur->id] = $vendeur->prenom.' '.$vendeur->nom;
        

        //Totaux si resp Benef : 
        $user = $this->request->getAttribute('identity') ?? null;
        $totaux = [
            'especes' => 0,
            'cb' => 0,
            'sols' => 0,
            'dettes' => 0,
            'chq_ca' => 0,
            'all' => 0,
        ];
        if ($user->can('totalCaisseToday',new Famille())) {
            $visites = $this->getTableLocator()->get('EpicerieVisites')
                ->find()->where(['planning_permanence_date' => $datePermanenceFormat])->all();
            foreach($visites as $visite){
                $totaux['especes'] += $visite->especes;
                $totaux['cb'] += $visite->cb;
                $totaux['sols'] += $visite->sole;
                $totaux['dettes'] += $visite->dette;
                $totaux['chq_ca'] += $visite->chq_ca;
                $totaux['all'] += $visite->paiement - floatval($visite->sole * 15) - floatval($visite->dette);
            }
        }

        # Liste des dates de permanence possibles pour REPORT (absence excusée)
        # Par défaut, aucune date dispo
        $permanencesReport = null;
        #if ($user->can('seeAbsenceExcuse',new Famille())) {
        if ($user->can('seeAbsenceExcuse',$visite)) {
            /*
            \MR - MANAGEMENT RULE (\RG - RÈGLE de GESTION)
            Limitation de la date à laquelle la visite peut être reportée : 
                On ne doit pas pouvoir reporter à une date passée, mais seulement à une date du présent ou du futur (et un futur pas trop lointain).
                Si J est le jour de la visite à reporter, la contrainte sur la date R de report est donc : 
                    - (ancienne version : jour_report_min = Today)
                    - jour_report_min = max(Today, J-13)
                    - jour_report_max = J+13
                    - [ jour_report_min <= R <= jour_report_max ] - J
                    - ( -J => il faut exclure la date J, on ne peut pas reporter une visite à la date du jour de la visite elle-même...)
            */
            $J = $permanencePlanif->date;
            #$jour_report_min = ($J==$this->TODAY) ? $this->TODAY->addDay() : $this->TODAY;
            #$jour_report_max = $J->addDays(13);
            $allPermanencesReport = $this->getTableLocator()->get('PlanningPermanences')->find()
                ->where([
                    /* OLD pas bon
                    #'date >' => $permanencePlanif->date,
                    # Date future (sauf date de la permanence)
                    'date >' => $this->TODAY,
                    'date !=' => $permanencePlanif->date,
                    # Mais pas trop de dates quand même... donc on limite à date permanence + 6 semaines
                    'date <' => $permanencePlanif->date->addWeeks(6),
                    #'date <' => $permanencePlanif->date->addDays(30),
                    */
                    # (EP) Nouvelle règle (voir commentaire ci-dessus)
                    # ancienne version
                    #'date >=' => $jour_report_min,
                    'date >=' => max($this->TODAY, $J->subDays(13)),
                    'date <=' => $J->addDays(13),
                    'date !=' => $J,
                    # On évite (filtre) les dates de fermeture
                    'permanence_id IS NOT' => null
                ])
                ->order(['date' => 'ASC',])
                ->contain('Permanences')
                ->all();
            /* DEBUG
            echo "<pre>";
            var_dump($this->TODAY);
            var_dump($this->NOW);
            #echo "<br>";
            var_dump(FrozenDate::now());
            var_dump(FrozenTime::now());
            echo "</pre>";
            #var_dump($allPermanencesReport);
            */
            $permanencesReport = [];
            foreach($allPermanencesReport as $permanence)
                $permanencesReport[$permanence->date->format('Y-m-d')] = 
                    $permanence->date->format('d/m/Y').' : '.$permanence->permanence->nom.' '.$permanence->permanence->couleur;
        }

        $isNextPermanence = $this->getTableLocator()->get('PlanningPermanences')->find()
            ->where(['date >' => FrozenDate::now()])
            ->orderAsc('date')
            ->first();

        # TODO: ???
        # Attention, uniquement dans le cas d'une permanence PRÉSENTE (today) et une visite pas encore commencée (bouton "Démarrer"),
        # On a besoin d'afficher la dette PRÉCÉDENTE (= à payer pendant CETTE visite
        /*
            Calcul de la dette en cours éventuelle (ancienne)
            On cherche la dernière dette dans la visite PRÉCÉDENTE (sauf absence, dans ce cas on regarde encore plus avant)
        */
        /*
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
        */

        /*
        \MR - MANAGEMENT RULE (\RG - RÈGLE de GESTION)
        Limitation de l'action (bouton) "Excuser" :
            On doit limiter la possibilité de reporter une visite du passé OU une visite du futur (cette visite ne doit pas être trop loin dans le passé ou dans le futur)
            Si J est le jour de la visite à reporter, on doit avoir la contrainte : 
            [ Présent - 13 jours <= J <= Présent + 14 jours]
            En dehors de cet intervalle, le bouton "Excuser" ne doit pas apparaitre (et l'action "absenceExcuse" doit être interdite)
            Il est aussi inutile d'afficher le bouton si la liste des permanences de report est vide
        */
        /*
        $jour_min = $TODAY->subDays(13);
        $jour_max = $TODAY->addDays(14);
        debug($TODAY);
        debug($jour_min);
        debug($jour_max);
        */
        $PERM_DATE = $permanencePlanif->date;
        $STILL_TIME_TO_EXCUSE = ( ($TODAY->subDays(13) <= $PERM_DATE) && ($PERM_DATE <= $TODAY->addDays(14)) ) && $permanencesReport;        

        //mydebug($famillesAchats); exit;
        $pageTitle = 'Epicerie';
        $this->set(compact(
            'pageTitle',
            'vendeurs',
            'pfDate',
            'permanences',
            'permanencePlanif',
            'famillesColis',
            'famillesAchats',
            'famillesContratsTemporaires',
            'famillesContratsExceptionnels',
            'permanence',
            'permanenceSuivante',
            'permanencePrecedente',
            'totaux',
            'permanencesReport',
            'isNextPermanence',
            'STILL_TIME_TO_EXCUSE'
        ));
    } // viewDailyList


    #TODO: (EP)MOVE TO EpicerieVisitesController ?
    public function genererBodyTablePermanence() {
        $this->request->allowMethod(['AJAX','GET']);
        
        $form = $this->request->getQuery();

        $query = $this->getTableLocator()->get("EpicerieVisites")->find();
        $now = FrozenTime::now()->addSeconds(-5);

        $maxCreated = $this->getTableLocator()->get("EpicerieVisites")->find()->select([
                'created' => $this->getTableLocator()->get("EpicerieVisites")->find()->func()->max('created',['time'])
            ])
            ->where([
                'planning_permanence_date IS' => $form['datePermanence']
            ])
            ->first()->created;  

        $maxModified = $this->getTableLocator()->get("EpicerieVisites")->find()->select([
            'etat_modified' => $this->getTableLocator()->get("EpicerieVisites")->find()->func()->max('etat_modified',['time'])
        ])
        ->where([
            'planning_permanence_date IN' => $form['datePermanence']
        ])
        ->first()->etat_modified;   

        $doisRecharger = 'Non';
        if($maxCreated >= $now || $maxModified >= $now){
            $doisRecharger = 'Oui';
        }

        $this->set(compact('doisRecharger'));
    }


    #TODO: (EP)MOVE TO EpicerieVisitesController ?
    /**
     * POST method to change the permanence of the last contrat of a family
     */
    public function changePermanence(int $pfId)
    {
        $this->request->allowMethod(['POST']);

        if (!isset($pfId)) {
            $this->Flash->error("<i data-feather='alert-circle'></i> Accès refusé.",['escape' => false]);            
            return $this->redirect('/Familles');
        }

        $famille = $this->Familles->get($pfId, [
            'contain' => [
                'Contrats' => [
                    'sort' => ['Contrats.date_fin'=>'DESC', 'Contrats.date_debut'=>'DESC']
                ], 
                'Contrats.Permanences', 
                'Contrats.Horaires', 
                'Contrats.Transactions',
                'Contrats.ReportHoraire'
            ]
        ]);
        if (empty($famille->contrats)) {
            $this->Flash->error("<i data-feather='alert-circle'></i> Erreur.",['escape' => false]);
            return $this->redirect("/Familles"); // Cas d'erreur qui n'est pas censé arriver
        }
        
        $date = $this->request->getData('dateReport');

        $permanence = $this->getTableLocator()->get('PlanningPermanences')->get($date);

        if ($permanence->permanence_id == $famille->contrats[0]->permanence_id) {
            $famille->contrats[0]->planning_permanence_date = null;
            $this->getTableLocator()->get('Contrats')->save($famille->contrats[0]);
            $this->Flash->info("<i data-feather='check-circle'></i> Report Supprimé.",['escape' => false]);
            return $this->redirect("/Familles/view/$pfId");
        }
        $famille->contrats[0]->planning_permanence_date = $date;
        $this->getTableLocator()->get('Contrats')->save($famille->contrats[0]);
        $this->Flash->success("<i data-feather='check-circle'></i> Report Ajouté.",['escape' => false]);
        return $this->redirect("/Familles/view/$pfId");
    }

    /* (EP 21/4/23 MOVED to EpicerieVisitesController)

    # Initial | EnAttente ==>> Absent
    # Déclenche la déclaration d'absence d'un bénéficiaire (pour une permanence donnée)
    public function absent() {
        $this->request->allowMethod(['POST']);
        
        $data = $this->_setAsAbsent();


        #$data = $this->getRequestDataForVisite(false);  
        if ($data instanceof Response) return $data;

        #debug($data);
        #return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));


        /S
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
        S/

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

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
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
        $visite->etat_modified = FrozenTime::now();
        if ($SAVE) $tableVisites->save($visite);  

        # Update famille (nb absences) 
        $data['famille']->nb_absences = $visite->absences + 1;
        if ($SAVE) $this->Familles->save($data['famille']);

        $user = $request_data['user'] ?? null;
        $this->logDB("Famille absente ".$data['famille']->lienPrincipal->nom, $user);

        return $data;
    }

    # Initial => EnAttente
    public function startVisite() {
        $this->request->allowMethod(['POST']);
        $data = $this->getRequestDataForVisite();  
        
        if($data instanceof Response){
            return $data;
        }

        $tableVisites = $this->getTableLocator()->get('EpicerieVisites');
        $visite = $tableVisites->find()->where(['contrat_id' => $data['contrat']->id,'planning_permanence_date' => $data['permanence']->date])->first();
        if(!isset($visite)){
            $visite = $tableVisites->newEmptyEntity();
            $visite->planning_permanence_date = $data['permanence']->date;
            $visite->contrat_id = $data['contrat']->id;
            $visite->etat = Etat::EnAttente;
            $visite->etat_modified = FrozenTime::now();
            $visite->absences = $data['famille']->nb_absences;
            if($data['famille']->nb_absences > 0){
                $data['famille']->nb_absences = 0;
                $this->Familles->save($data['famille']);
                $this->Flash->info("<i data-feather='info'></i> Absences de la famille remises à 0.",['escape' => false]);
            }
        }

        $this->logDB("A assigné ".$data['vendeur']->prenom.' '.$data['vendeur']->nom." à la visite de la famille ".$data['famille']->lienPrincipal->nom);

        $visite->utilisateur_id = $data['vendeur']->id;
        $tableVisites->save($visite);

        $this->Flash->success("<i data-feather='check-circle'></i> Bénéficiaire mis en attente.",['escape' => false]);
        return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
    }


    # Initial | Absent ==>> Excusé
    public function absenceExcuse() {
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

        # RAZ nb absences de la famille (puisqu'elle est excusée)
        $data['famille']->nb_absences = 0;
        $this->Familles->save($data['famille']);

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

        # On passe la visite en état "excusé"
        $visite->etat = Etat::Excuse;
        #$visite->etat_modified = FrozenTime::now();
        $visite->etat_modified = $this->NOW;

        $this->logDB("Absence excusée pour ".$data['famille']->lienPrincipal->nom);

        # On supprime le vendeur éventuellement affecté à cette visite
        $visite->utilisateur_id = null;
        
        # On sauve la visite
        $tableVisites->save($visite);

        # Retour à la permanence (liste visites)
        $this->Flash->success("<i data-feather='check-circle'></i> Famille excusée.",['escape' => false]);
        return $this->redirect("/Beneficiaires/Daily/".$data['permanence']->date->format('dmy'));
    }
    */


    #TODO: (EP)MOVE TO EpicerieVisitesController ?
    /* Fonction permettant de trouver la liste des 13 permanences (avant / après) à partir d'une date donnée
     *
     * @param IN $date : la date
     * 
     * @return la liste des 13 permanences
     */
    private function rechercheListe13Permanences (FrozenDate $date) : array {

        $ppTable = $this->getTableLocator()->get('PlanningPermanences');

        # Liste des permanences non NULL avant la date (Limite de 6)
        $beforeDate = $ppTable->find()
            ->where([
                'date <' => $date,
                # sauf fermeture
                'permanence_id IS NOT' => null
            ])
            ->contain(['Permanences'])
            ->order(['date' => 'DESC'])->limit(6)
            ->toArray();
        $beforeDate = array_reverse($beforeDate);
        
        # Liste des permanences non NULL après la date (Limite de 6 + 1 pour la permanence du jour ou de la permanence suivante)
        $afterDate = $ppTable->find()
            ->where([
                'date >=' => $date,
                # sauf fermeture
                'permanence_id IS NOT' => null
            ])
            ->contain(['Permanences'])
            ->order(['date' => 'ASC'])->limit(7)
            ->toArray();

        return array_merge($beforeDate, $afterDate);
    }

}
