<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Situationpros Controller
 *
 * @property \App\Model\Table\SituationprosTable $Situationpros
 * @method \App\Model\Entity\Situationpro[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class SituationprosController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $situationpros = $this->paginate($this->Situationpros);

        $this->set(compact('situationpros'));
    }

    /**
     * View method
     *
     * @param string|null $id Situationpro id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $situationpro = $this->Situationpros->get($id, [
            'contain' => ['Personnes'],
        ]);

        $this->set(compact('situationpro'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $situationpro = $this->Situationpros->newEmptyEntity();
        if ($this->request->is('post')) {
            $situationpro = $this->Situationpros->patchEntity($situationpro, $this->request->getData());
            if ($this->Situationpros->save($situationpro)) {
                $this->Flash->success(__('The situationpro has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The situationpro could not be saved. Please, try again.'));
        }
        $this->set(compact('situationpro'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Situationpro id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $situationpro = $this->Situationpros->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $situationpro = $this->Situationpros->patchEntity($situationpro, $this->request->getData());
            if ($this->Situationpros->save($situationpro)) {
                $this->Flash->success(__('The situationpro has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The situationpro could not be saved. Please, try again.'));
        }
        $this->set(compact('situationpro'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Situationpro id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $situationpro = $this->Situationpros->get($id);
        if ($this->Situationpros->delete($situationpro)) {
            $this->Flash->success(__('The situationpro has been deleted.'));
        } else {
            $this->Flash->error(__('The situationpro could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
