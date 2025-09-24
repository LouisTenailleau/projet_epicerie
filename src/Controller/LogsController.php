<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Logs Controller
 *
 * @property \App\Model\Table\LogsTable $Logs
 * @method \App\Model\Entity\Log[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class LogsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index() {
        $logs = $this->Logs->find()
            ->contain(['Utilisateurs'])
            ->order(['date' => 'desc'])
            ->all();

        $this->set(compact('logs'));
    }

    public function changelog() {
    }

}
