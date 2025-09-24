<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Horaires Controller
 *
 * @property \App\Model\Table\HorairesTable $Horaires
 * @method \App\Model\Entity\Horaire[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class HorairesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $horaires = $this->paginate($this->Horaires);

        $this->set(compact('horaires'));
    }

    /**
     * View method
     *
     * @param string|null $id Horaire id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $horaire = $this->Horaires->get($id, [
            'contain' => ['Contrats'],
        ]);

        $this->set(compact('horaire'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $horaire = $this->Horaires->newEmptyEntity();
        if ($this->request->is('post')) {
            $horaire = $this->Horaires->patchEntity($horaire, $this->request->getData());
            if ($this->Horaires->save($horaire)) {
                $this->Flash->success(__('The horaire has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The horaire could not be saved. Please, try again.'));
        }
        $this->set(compact('horaire'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Horaire id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $horaire = $this->Horaires->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $horaire = $this->Horaires->patchEntity($horaire, $this->request->getData());
            if ($this->Horaires->save($horaire)) {
                $this->Flash->success(__('The horaire has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The horaire could not be saved. Please, try again.'));
        }
        $this->set(compact('horaire'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Horaire id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $horaire = $this->Horaires->get($id);
        if ($this->Horaires->delete($horaire)) {
            $this->Flash->success(__('The horaire has been deleted.'));
        } else {
            $this->Flash->error(__('The horaire could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
