<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ContratTypes Controller
 *
 * @property \App\Model\Table\ContratTypesTable $ContratTypes
 * @method \App\Model\Entity\ContratType[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class ContratTypesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $contratTypes = $this->paginate($this->ContratTypes);

        $this->set(compact('contratTypes'));
    }

    /**
     * View method
     *
     * @param string|null $id Contrat Type id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $contratType = $this->ContratTypes->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('contratType'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $contratType = $this->ContratTypes->newEmptyEntity();
        if ($this->request->is('post')) {
            $contratType = $this->ContratTypes->patchEntity($contratType, $this->request->getData());
            if ($this->ContratTypes->save($contratType)) {
                $this->Flash->success(__('The contrat type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The contrat type could not be saved. Please, try again.'));
        }
        $this->set(compact('contratType'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Contrat Type id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $contratType = $this->ContratTypes->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $contratType = $this->ContratTypes->patchEntity($contratType, $this->request->getData());
            if ($this->ContratTypes->save($contratType)) {
                $this->Flash->success(__('The contrat type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The contrat type could not be saved. Please, try again.'));
        }
        $this->set(compact('contratType'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Contrat Type id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $contratType = $this->ContratTypes->get($id);
        if ($this->ContratTypes->delete($contratType)) {
            $this->Flash->success(__('The contrat type has been deleted.'));
        } else {
            $this->Flash->error(__('The contrat type could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
