<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Permanences Controller
 *
 * @property \App\Model\Table\PermanencesTable $Permanences
 * @method \App\Model\Entity\Permanence[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class PermanencesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $permanences = $this->paginate($this->Permanences);

        $this->set(compact('permanences'));
    }

    /**
     * View method
     *
     * @param string|null $id Permanence id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $permanence = $this->Permanences->get($id, [
            'contain' => ['Contrats'],
        ]);

        $this->set(compact('permanence'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $permanence = $this->Permanences->newEmptyEntity();
        if ($this->request->is('post')) {
            $permanence = $this->Permanences->patchEntity($permanence, $this->request->getData());
            if ($this->Permanences->save($permanence)) {
                $this->Flash->success(__('The permanence has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The permanence could not be saved. Please, try again.'));
        }
        $this->set(compact('permanence'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Permanence id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $permanence = $this->Permanences->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $permanence = $this->Permanences->patchEntity($permanence, $this->request->getData());
            if ($this->Permanences->save($permanence)) {
                $this->Flash->success(__('The permanence has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The permanence could not be saved. Please, try again.'));
        }
        $this->set(compact('permanence'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Permanence id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $permanence = $this->Permanences->get($id);
        if ($this->Permanences->delete($permanence)) {
            $this->Flash->success(__('The permanence has been deleted.'));
        } else {
            $this->Flash->error(__('The permanence could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
