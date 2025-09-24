<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\PlanningPermanence;
use Cake\I18n\FrozenDate;
use Cake\Datasource\ConnectionManager;


/**
 * Equipes Controller
 *
 * @property \App\Model\Table\PlanningPermanencesTable $PlanningPermanences
 * @method \App\Model\Entity\PlanningPermanences[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class PlanningPermanencesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index(Int $pfAnnee = null){
        if(!isset($pfAnnee)){
            $pfAnnee = FrozenDate::now()->subMonth(8)->format('Y');
        }
        $today = FrozenDate::now();
        $arrayAnneesPossibles = [];
        $anneeMax = intval(FrozenDate::now()->addYears(2)->format('Y'));
        for($i = 2021; $i < $anneeMax; $i++){
            $arrayAnneesPossibles[] = $i;
        }
        if(!in_array($pfAnnee,$arrayAnneesPossibles)){
            $this->Flash->info("<i data-feather='info'></i> Atttends un peu... Tu essaies d'accéder à des données qui n'existent pas.",['escape' => false]);
            return $this->redirect(['action' => 'index']);
        }

        //Génération des permanences
        $lastPermanence = $this->PlanningPermanences->find()
            ->where([
                'permanence_id IS NOT' => null
            ])
            ->order(['date' => 'DESC'])
            ->first();
        if($lastPermanence->date < (new FrozenDate(strval($pfAnnee).'-08-31'))->addYears(1)->subMonth()){
            $this->genererPermanences((new FrozenDate(strval($pfAnnee).'-08-31'))->addYears(1));
        }
        $arrayMois = [
            1 => 'Janvier',
            2 => 'Février',
            3 => 'Mars',
            4 => 'Avril',
            5 => 'Mai',
            6 => 'Juin',
            7 => 'Juillet',
            8 => 'Août',
            9 => 'Septembre',
            10 => 'Octobre',
            11 => 'Novembre',
            12 => 'Décembre'
        ];
        $arrayJours = [
            'Mon' => 'Lundi',
            'Tue' => 'Mardi',
            'Wed' => 'Mercredi',
            'Thu' => 'Jeudi',
            'Fri' => 'Vendredi',
            'Sat' => 'Samedi',
            'Sun' => 'Dimanche',
        ];
        $queryPlanningPermanences = $this->PlanningPermanences->find()
            ->where([
                'date >=' => "$pfAnnee-09-01",
                'date <=' => strval($pfAnnee+1)."-08-31",
            ])
            ->contain('Permanences');
        
        $arrayPlanningPermanences = [];
        foreach($queryPlanningPermanences as $row){
            $arrayPlanningPermanences[$row->date->format('Y-m-d')] = $row;
        }

        if(empty($arrayPlanningPermanences)){
            $this->Flash->error("<i data-feather='info'></i> Cette erreur n'est pas censée arriver, mais aucune valeur n'a été trouvée...",['escape' => false]);
            return $this->redirect(['action' => 'index']);
        }

        $couleurBackground = [
            'jaune' => 'bg-yellow',
            'vert' => 'bg-success',
            'violet' => 'bg-purple',
            'rose' => 'table-danger',
            'orange' => 'bg-warning',
            'bleu' => 'bg-info',
            'NULL' => 'bg-grey'
        ];
        $this->set(compact('arrayPlanningPermanences','arrayMois','arrayJours','couleurBackground','pfAnnee','arrayAnneesPossibles'));
        return;
    }

    public function config(){

        $queryConges = $this->PlanningPermanences->find()
            ->where([
                'permanence_id IS' => null
            ])
            ->order(['date' => 'asc']);

        $arrayAllConges = [];
        foreach($queryConges as $row){
            $arrayAllConges[] = $row->date->format('Y-m-d');
        }
    
        $conges = [];
        for ($i=0; $i < count($arrayAllConges) ; $i++) { 
            $conges[$arrayAllConges[$i]] = null;
            $dateInit = $arrayAllConges[$i];
            $autreDate = new FrozenDate($dateInit);
            $j = 0;
            while(true){
                if(in_array($autreDate->addDays(1)->format('Y-m-d'),$arrayAllConges)){
                    $j++;
                    $autreDate = $autreDate->addDays(1);
                }else{
                    $i += $j;
                    $conges[$dateInit] = $arrayAllConges[$i];
                    break;
                }
            }
        }
        $this->set(compact('conges'));
        return;
    }

    public function addConges() {
        $this->request->allowMethod('POST');

        if($this->request->getData('date_debut') == null || null == $this->request->getData('date_fin')){
            $this->Flash->error("<i data-feather='alert-circle'></i> Erreur sur les données envoyées.",['escape' => false]);
            return $this->redirect(['action' => 'config']);
        }

        $date_debut = new FrozenDate($this->request->getData('date_debut'));
        $date_fin = new FrozenDate($this->request->getData('date_fin'));

        if($date_debut > $date_fin){
            $this->Flash->error("<i data-feather='alert-circle'></i> Erreur : La date de début dois être inférieure ou égale à la date de fin.",['escape' => false]);
            return $this->redirect(['action' => 'config']);
        }

        $connection = ConnectionManager::get('default');
        $connection->begin();

        while($date_debut <= $date_fin){
            $permanence = $this->PlanningPermanences->findOrCreate(['date' => $date_debut->format('Y-m-d')]);
            if(isset($permanence->permanence_id)){
                //On tente de supprimer la permanence
                $planningDate = $this->getTableLocator()->get('Contrats')->find()
                    ->where([
                        'planning_permanence_date IN' => $permanence->date->format('Y-m-d')
                    ])->first();
                if(isset($planningDate)){
                    $connection->rollback();
                    $this->Flash->error("<i data-feather='alert-circle'></i> Oups... Malheuresement je ne suis pas capable de faire ça : Remplacer une permanence déjà existante. Non mais sincèrement, tu veux écraser une permanence déjà existante ? Ca va pas la tête !!! (Merci de contacter Etienne, le super responsable Informatique)",['escape' => false]);
                    return $this->redirect(['action' => 'config']);
                }
            }
            $permanence->permanence_id = null;
            $this->PlanningPermanences->save($permanence);
            $date_debut = $date_debut->addDays(1);
        }

        $dateDernierePermanence = $this->PlanningPermanences->find()->order(['date' => 'DESC'])->first()->date;
        $this->genererPermanences($dateDernierePermanence,$date_debut);
        $connection->commit();
        $this->Flash->success("<i data-feather='check-circle'></i> Les dates de fermeture ont été ajoutées.",['escape' => false]);
        return $this->redirect(['action' => 'config']);
    }

    public function deleteConges() {
        $this->request->allowMethod('POST');

        if($this->request->getData('date_debut') == null || null == $this->request->getData('date_fin')){
            $this->Flash->error("<i data-feather='alert-circle'></i> Erreur sur les données envoyées.",['escape' => false]);
            return $this->redirect(['action' => 'config']);
        }

        $date_debut = new FrozenDate($this->request->getData('date_debut'));
        $date_fin = new FrozenDate($this->request->getData('date_fin'));

        while($date_debut <= $date_fin){
            $permanence = $this->PlanningPermanences->get(['date' => $date_debut->format('Y-m-d')]);
            $this->PlanningPermanences->delete($permanence);
            $date_debut = $date_debut->addDays(1);
        }

        $dateDernierePermanence = $this->PlanningPermanences->find()->order(['date' => 'DESC'])->first()->date;
        $this->genererPermanences($dateDernierePermanence,$date_debut);

        $this->Flash->success("<i data-feather='check-circle'></i> Les dates de fermeture ont été supprimées. Pensez à regénérer les dates de permanences.",['escape' => false]);
        return $this->redirect(['action' => 'config']);
    }

    private function genererPermanences(FrozenDate $dateFin,FrozenDate $dateInit = null) :void {
        if (!isset($dateInit)) {
            $dateInit = $this->PlanningPermanences->find()
                ->where([
                    'permanence_id IS NOT' => null
                ])
                ->order(['date' => 'DESC'])
                ->first()->date->addDays(1);
        }

        // $setJoursPermanences = ['mardi', 'vendredi', 'samedi'];
        $setJoursPermanences = $this->getTableLocator()->get('Permanences')->find()
            ->select(['nom'])
            ->distinct(['nom'])
            ->order(['nom' => 'ASC']) // IMPORTANT car un beforeFind est appliqué avec la colonne id (Hors, il est impossible de faire appel à une colonne non demandée, ici : id)
            ->all()
            ->extract('nom');

        // $arrayINIT = [
        //     'mardi' => [
        //          (int) 0 => (int) 1,
        //          (int) 1 => (int) 2,
        //     ],
        //     'vendredi' => [
        //          (int) 0 => (int) 3,
        //          (int) 1 => (int) 4,
        //     ],
        //     'samedi' => [
        //          (int) 0 => (int) 5,
        //          (int) 1 => (int) 6,
        //     ],
        // ]
        $arrayINIT = [];
        foreach($setJoursPermanences as $jourPermanence){
            $arrayINIT[$jourPermanence] = $this->getTableLocator()->get('Permanences')->find()
                ->where(['nom' => $jourPermanence])
                ->extract('id')->toArray();
        }

        /*
        /    $arrayindexJours = [
        /        'mardi' => (int) 0,
        /        'vendredi' => (int) 1,
        /        'samedi' => (int) 0
        /    ]
        */
        $arrayindexJours = [];
        foreach($setJoursPermanences as $jourPermanence){
            $permanenceId = $this->PlanningPermanences->find()
                ->where([
                    'permanence_id IN' => $arrayINIT[$jourPermanence],
                    'date <' => $dateInit->format('Y-m-d')
                    ])
                ->order(['date' => 'DESC'])
                ->first()->permanence_id;
            $arrayindexJours[$jourPermanence] = array_search($permanenceId,$arrayINIT[$jourPermanence]);
        }
        
        $this->logDB("Génération des permanences de ".$dateInit->format('d-m-Y')." jusqu'a ".$dateFin->format('d-m-Y'));

        while($dateInit <= $dateFin){
            if(in_array($dateInit->format('N'),[2,5,6])){
                
                $permanenceAEcrase = $this->PlanningPermanences->find()->where(['date' => $dateInit->format('Y-m-d')])->first();

                if(!isset($permanenceAEcrase->date) || isset($permanenceAEcrase->permanence_id)){
                    $newPermanence = new PlanningPermanence();
                    $newPermanence->date = $dateInit->format('Y-m-d');
                    switch ($dateInit->format('N')) {
                        case 2: //Mardi
                            $arrayindexJours['mardi'] = $this->switchPermanence($arrayindexJours['mardi']);
                            $newPermanence->permanence_id = $arrayINIT['mardi'][$arrayindexJours['mardi']];
                            break;
                        case 5: //Vendredi
                            $arrayindexJours['vendredi'] = $this->switchPermanence($arrayindexJours['vendredi']);
                            $newPermanence->permanence_id = $arrayINIT['vendredi'][$arrayindexJours['vendredi']];
                            break;
                        case 6:
                            $arrayindexJours['samedi'] = $this->switchPermanence($arrayindexJours['samedi']);
                            $newPermanence->permanence_id = $arrayINIT['samedi'][$arrayindexJours['samedi']];
                            break;
                    }
                    $this->PlanningPermanences->save($newPermanence);
                }
            }
            $dateInit = $dateInit->addDays(1);
        }
        
        $this->Flash->info("<i data-feather='info'></i> De nouvelles permanences sont disponibles.",['escape' => false]);
    }

    private function switchPermanence(Int $pfIndexPermanence){
        switch($pfIndexPermanence){
            case 0:
                return $pfIndexPermanence = 1;
                break;
            case 1:
                return $pfIndexPermanence = 0;
                break;
            default:
                throw new \Exception("Index non défini.", 1);
        }
    }
}