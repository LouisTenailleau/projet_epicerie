<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Contrat;
use Cake\Event\EventInterface;
use Cake\I18n\FrozenTime;

/**
 * Contrats Controller
 *
 * @property \App\Model\Table\ContratsTable $Contrats
 * @method \App\Model\Entity\Contrat[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class ContratsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        /*$this->paginate = [
            'contain' => ['Permanences', 'Familles', 'Transactions', 'Horaires'],
        ];
        $contrats = $this->paginate($this->Contrats);

        $this->set(compact('contrats'));*/
        $this->redirect('/Home');
    }

    /**
     * View method
     *
     * @param string|null $id Contrat id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        /*
        $contrat = $this->Contrats->get($id, [
            'contain' => ['Permanences', 'Familles', 'Transactions', 'Horaires', 'EpicerieVisites'],
        ]);

        $this->set(compact('contrat'));*/
        $this->redirect('/Home');
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        /*
        $contrat = $this->Contrats->newEmptyEntity();
        if ($this->request->is('post')) {
            $contrat = $this->Contrats->patchEntity($contrat, $this->request->getData());
            if ($this->Contrats->save($contrat)) {
                $this->Flash->success(__('The contrat has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The contrat could not be saved. Please, try again.'));
        }
        $permanences = $this->Contrats->Permanences->find('list', ['limit' => 200]);
        $familles = $this->Contrats->Familles->find('list', ['limit' => 200]);
        $transactions = $this->Contrats->Transactions->find('list', ['limit' => 200]);
        $horaires = $this->Contrats->Horaires->find('list', ['limit' => 200]);
        $this->set(compact('contrat', 'permanences', 'familles', 'transactions', 'horaires'));
        */
        $this->redirect('/Home');
    }

    /**
     * Edit method
     *
     * @param string|null $id Contrat id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        /*
        $contrat = $this->Contrats->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $contrat = $this->Contrats->patchEntity($contrat, $this->request->getData());
            if ($this->Contrats->save($contrat)) {
                $this->Flash->success(__('The contrat has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The contrat could not be saved. Please, try again.'));
        }
        $permanences = $this->Contrats->Permanences->find('list', ['limit' => 200]);
        $familles = $this->Contrats->Familles->find('list', ['limit' => 200]);
        $transactions = $this->Contrats->Transactions->find('list', ['limit' => 200]);
        $horaires = $this->Contrats->Horaires->find('list', ['limit' => 200]);
        $this->set(compact('contrat', 'permanences', 'familles', 'transactions', 'horaires'));*/
        $this->redirect('/Home');
    }

    /**
     * Delete method
     *
     * @param string|null $id Contrat id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        /*
        $this->request->allowMethod(['post', 'delete']);
        $contrat = $this->Contrats->get($id);
        if ($this->Contrats->delete($contrat)) {
            $this->Flash->success(__('The contrat has been deleted.'));
        } else {
            $this->Flash->error(__('The contrat could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
        */
        $this->redirect('/Home');
    }

    /**
     * AddInPopup method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function addInPopup($idFamille = null)
    {
        $contrat = $this->Contrats->newEmptyEntity();
        if ($this->request->is(['patch', 'post', 'put'])) {
            $contrat = $this->Contrats->patchEntity($contrat, $this->request->getData());
            $contrat->famille_id = $idFamille;

            //Controles sur les dates de début et de fin + messages erreur
            if(!$this->_isDateDebutGreaterOrEqualThanMaxDateFin($contrat)){
                $this->Flash->warning("<i data-feather='alert-triangle'></i>La date de début doit être superieure ou égale à la date de fin du dernier contrat",['escape' => false]);
                $this->Flash->error(__('Le contrat n\'a pas pu être modifié, veuillez réessayer.'));
                return $this->redirect(['controller' => 'Familles','action' => 'view', $contrat->famille_id]);
            }
            elseif(!$this->_isDateDebutLessThanDateFin($contrat)){
                $this->Flash->warning("<i data-feather='alert-triangle'></i>La date de début doit être superieure à la date de fin",['escape' => false]);
                $this->Flash->error(__('Le contrat n\'a pas pu être ajouté, veuillez réessayer.'));
                return $this->redirect(['controller' => 'Familles','action' => 'view', $contrat->famille_id]);
            }

            //Si aucun souci, ajout en BD
            if ($this->Contrats->save($contrat)) {
                $this->Flash->success(__('Le contrat a bien été ajouté à la famille.'));
                $this->logDB("Ajout d'un contrat");
                $this->redirect(['controller' => 'Familles', 'action' => 'view', $idFamille]);
            } else {
                $this->Flash->error(__('Le contrat n\'a pas pu être ajouté à la famille, veuillez réessayer.'));
            }
        }
        $this->redirect(['controller' => 'Familles','action' => 'view', $contrat->famille_id]);
    }

    /**
     * EditInPopup method
     *
     * @param string|null $id Contrat id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function editInPopup($id = null)
    {
        $contrat = $this->Contrats->get($id, [
            'contain' => [],
            #'contain' => ['ContratTypes'],
        ]);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $contrat = $this->Contrats->patchEntity($contrat, $this->request->getData());

            //Tests sur les date de début et de fin
            if(!$this->_isDateDebutGreaterOrEqualThanMaxDateFin($contrat)){
                $this->Flash->warning("<i data-feather='alert-triangle'></i>La date de début doit être superieure ou égale à la date de fin du dernier contrat",['escape' => false]);
                $this->Flash->error(__('Le contrat n\'a pas pu être modifié, veuillez réessayer.'));
                return $this->redirect(['controller' => 'Familles','action' => 'view', $contrat->famille_id]);
            }
            elseif(!$this->_isDateDebutLessThanDateFin($contrat)){
                $this->Flash->warning("<i data-feather='alert-triangle'></i>La date de début doit être superieure à la date de fin",['escape' => false]);
                $this->Flash->error(__('Le contrat n\'a pas pu être modifié, veuillez réessayer.'));
                return $this->redirect(['controller' => 'Familles','action' => 'view', $contrat->famille_id]);
            }elseif(!$this->_isDateFinLessOrEqualThanDateDebut($contrat)){
                $this->Flash->warning("<i data-feather='alert-triangle'></i>La date de fin du contrat doit être inférieure à la date de début d'un contrat plus récent",['escape' => false]);
                $this->Flash->error(__('Le contrat n\'a pas pu être modifié, veuillez réessayer.'));
                return $this->redirect(['controller' => 'Familles','action' => 'view', $contrat->famille_id]);
            }

            //Si aucun souci, sauvegarde des données
            if ($this->Contrats->save($contrat)) {
                $this->Flash->success(__('Le contrat a bien été modifié.'));
                $this->logDB("Edition de contrat");
                $this->redirect(['controller' => 'Familles','action' => 'view', $contrat->famille_id]);
            }
            else{
                $this->Flash->error(__('Le contrat n\'a pas pu être modifié, veuillez réessayer.'));
            }
        }
        $this->redirect(['controller' => 'Familles','action' => 'view', $contrat->famille_id]);
    }

    /** 
     * Retournes vrai si la date de début du contrat est supérieur à la date de fin du dernier contrat
     */
    private function _isDateDebutGreaterOrEqualThanMaxDateFin(Contrat $pfContrat) :bool{
        $contrats = $this->Contrats->find()
            ->where([
                'famille_id' => $pfContrat->famille_id,
                'recurrence <' => $pfContrat->recurrence])
            ->toArray();
        
        foreach($contrats as $contrat){
            if($pfContrat->date_debut < $contrat->date_fin){
                return false;
            }
        }
        return true;
    }

    /** 
     * Retournes vrai si la date de début du contrat est supérieur à la date de fin du dernier contrat
     */
    private function _isDateFinLessOrEqualThanDateDebut(Contrat $pfContrat) :bool{
        $contrats = $this->Contrats->find()
            ->where([
                'famille_id' => $pfContrat->famille_id,
                'recurrence >' => $pfContrat->recurrence])
            ->toArray();
        
        foreach($contrats as $contrat){
            if(!($pfContrat->date_fin <= $contrat->date_debut)){
                return false;
            }
        }
        return true;
    }

    /**
     * Retournes si la date de début est inféreieure à la de fin
     */
    private function _isDateDebutLessThanDateFin(Contrat $pfContrat){
        return $pfContrat->date_debut < $pfContrat->date_fin;
    }

    /**
     * Delete method
     *
     * @param string|null $id Contrat id.
     * @return \Cake\Http\Response|null|void Redirects to view famille.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function deleteContract($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $contratstable = $this->getTableLocator()->get('Contrats');
        $contrat = $this->Contrats->get($id);
        if ($this->Contrats->delete($contrat)) {
            $this->logDB("Suppression de contrat");
            $this->Flash->success(__('Le contrat a bien été retiré de la famille.'));
        } else {
            $this->Flash->error(__('Le contrat n\'a pas pu être supprimé, veuillez réessayer.'));
        }

        return $this->redirect(['controller' => 'Familles', 'action' => 'view', $contrat->famille_id]);
    }

    /**
     * Ajax method to get the end date of a contrat when editing it (from number of visites).
     */
    public function getDateFin(){
        $this->request->allowMethod(['AJAX','GET']);
        
        $form = $this->request->getQuery();

        # id de type permanence : "mardi jaune", "mardi vert", "vendredi rose"...
        $permanenceId = $form['permanenceId'];

        # Date début contrat
        $dateDebut = $form['dateDebut'];
        
        # Nombre de visites
        $nb_visites = $form['duree'];

        $nextPermanence = $this->getTableLocator()->get('PlanningPermanences')->find()
            ->where([
                'permanence_id' => $permanenceId,
                'date >=' => $dateDebut
            ])
            ->order(['date' => 'ASC'])
            ->toArray();
        
        $date = null;
        if($nb_visites > 0)
            $date = $nextPermanence[$nb_visites-1]->date->addDays(1)->format('Y-m-d');
        
        # Return date fin contrat (correspondant au nb de visites)
        $this->set(compact('date'));
    }
}
