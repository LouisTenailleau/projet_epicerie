<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Situationfams Controller
 *
 * @property \App\Model\Table\SituationfamsTable $Situationfams
 * @method \App\Model\Entity\Situationfam[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class SituationfamsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $situationfams = $this->paginate($this->Situationfams);

        $this->set(compact('situationfams'));
    }

    /**
     * View method
     *
     * @param string|null $id Situationfam id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $situationfam = $this->Situationfams->get($id, [
            'contain' => ['Personnes'],
        ]);

        $this->set(compact('situationfam'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $situationfam = $this->Situationfams->newEmptyEntity();
        if ($this->request->is('post')) {
            $situationfam = $this->Situationfams->patchEntity($situationfam, $this->request->getData());
            if ($this->Situationfams->save($situationfam)) {
                $this->Flash->success(__('The situationfam has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The situationfam could not be saved. Please, try again.'));
        }
        $this->set(compact('situationfam'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Situationfam id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $situationfam = $this->Situationfams->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $situationfam = $this->Situationfams->patchEntity($situationfam, $this->request->getData());
            if ($this->Situationfams->save($situationfam)) {
                $this->Flash->success(__('The situationfam has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The situationfam could not be saved. Please, try again.'));
        }
        $this->set(compact('situationfam'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Situationfam id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $situationfam = $this->Situationfams->get($id);
        if ($this->Situationfams->delete($situationfam)) {
            $this->Flash->success(__('The situationfam has been deleted.'));
        } else {
            $this->Flash->error(__('The situationfam could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
