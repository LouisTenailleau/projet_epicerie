<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Equipe;
use Cake\Http\Exception\ForbiddenException;

/**
 * Equipes Controller
 *
 * @property \App\Model\Table\EquipesTable $Equipes
 * @method \App\Model\Entity\Equipe[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class EquipesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $equipes = $this->Equipes->find('all')->contain(['Roles','ParentEquipes','Roles.RolesUtilisateurs','Roles.RolesUtilisateurs.Utilisateurs'])->orderAsc('Equipes.nom')->toArray();

        $pageTitle = 'Configuration/Equipes';
        $this->set(compact('equipes','pageTitle'));
    }

    /**
     * View method
     *
     * @param string|null $id Equipe id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $equipe = $this->Equipes->get($id, [
            'contain' => ['Roles','Roles.RolesUtilisateurs','Roles.RolesUtilisateurs.Utilisateurs','ParentEquipes','ChildEquipes'],
        ]);
        $pageTitle = 'Configuration/Equipes';
        $this->set(compact('equipe','pageTitle'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $equipe = $this->Equipes->newEmptyEntity();
        $this->add_edit($equipe);
    }

    /**
     * Edit method
     *
     * @param string|null $id Equipe id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $equipe = $this->Equipes->get($id, [
            'contain' => [],
        ]);
        $this->add_edit($equipe);
    }

    protected function add_edit($equipe){
        if ($this->request->is(['patch', 'post', 'put'])) {
            $equipe = $this->Equipes->patchEntity($equipe, $this->request->getData());

            if ($this->Equipes->save($equipe)) {
                $this->logDB("Sauvegarde Equipe : $equipe->nom");
                $this->Flash->success(__('L\'équipe a bien été sauvegardée.'));
                return $this->redirect(['action' => 'view', $equipe->id]);
            }
            $this->Flash->error(__('L\'équipe n\'a pas pu être sauvegardée, veuillez réessayer.'));
        }
        $equipes = $this->getTableLocator()->get('Equipes')
            ->find('list' , [
                'keyField' => 'id', 
                'valueField' => 'nom'
                ])
            ->all()
            ->toArray();
        $pageTitle = 'Configuration/Equipes';
        $this->set(compact('equipe','equipes','pageTitle'));
        $this->render('add_edit');
    }

    /**
     * Delete method
     *
     * @param string|null $id Equipe id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $equipe = $this->Equipes->get($id);
        if ($this->Equipes->delete($equipe)) {
            $this->Flash->success(__('L\'équipe a bien été supprimée.'));
        } else {
            $this->Flash->error(__('L\'équipe n\'a as pu être supprimée, veuillez réessayer.'));
        }
        return $this->redirect(['action' => 'index']);
    }

}
