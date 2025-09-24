<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Role;
use APP\Model\Entity\Equipe;

/**
 * Roles Controller
 *
 * @property \App\Model\Table\RolesTable $Roles
 * @method \App\Model\Entity\Role[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class RolesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $roles = $this->Roles->find('all')->contain(['RolesUtilisateurs.Utilisateurs','Equipes'])->order('Roles.nom')->toArray();
        
        $pageTitle = 'Configuration/Roles';
        $this->set(compact('roles','pageTitle'));
    }

    /**
     * View method
     *
     * @param string|null $id Role id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $role = $this->Roles->get($id, [
            'contain' => ['RolesUtilisateurs','Equipes','RolesUtilisateurs.Utilisateurs'],
        ]);

        $pageTitle = 'Configuration/Roles';
        $this->set(compact('role','pageTitle'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $role = $this->Roles->newEmptyEntity();
        $this->add_edit($role);
    }

    /**
     * Edit method
     *
     * @param string|null $id Role id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $role = $this->Roles->get($id, [
            'contain' => ['Equipes'],
        ]);
        $this->add_edit($role);
    }

    /** 
     * Add & Edit method
     */
    protected function add_edit($role){
        $equipes = $this->getTableLocator()->get('Equipes')
            ->find('list' , [
                'keyField' => 'id', 
                'valueField' => 'nom'
                ])
            ->all()
            ->toArray();
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            $role = $this->Roles->patchEntity($role, $this->request->getData());

            if ($this->Roles->save($role)) {
                $this->logDB("Rôle sauvegardé : $role->nom");
                $this->Flash->success(__('Le rôle a été sauvegardé.'));
                return $this->redirect(['action' => 'view', $role->id]);
            }
            $this->Flash->error(__('Le rôle n\'a pas pu être sauvegardé, veuillez réessayer.'));
        }

        $pageTitle = 'Configuration/Roles';
        $this->set(compact('role','equipes','pageTitle'));
        $this->render('add_edit');
    }

    /**
     * Delete method
     *
     * @param string|null $id Role id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $role = $this->Roles->get($id);
        if ($this->Roles->delete($role)) {
            $this->Flash->success(__('Le rôle a bien été supprimé.'));
        } else {
            $this->Flash->error(__('Le rôle n\'a as pu être supprimé, veuillez réessayer.'));
        }
        return $this->redirect(['action' => 'index']);
    }

}
