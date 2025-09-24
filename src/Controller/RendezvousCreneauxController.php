<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\RendezvousCreneau;
use App\Model\Table\RendezvousSettingsTable;
use Cake\Event\EventInterface;

/**
 * RendezvousCreneaux Controller
 *
 * @property \App\Model\Table\RendezvousCreneauxTable $RendezvousCreneaux
 * @method \App\Model\Entity\RendezvousCreneaux[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class RendezvousCreneauxController extends AppController
{
    public function beforeFilter(EventInterface $event)
    {
        $user = $this->request->getAttribute('identity') ?? null;
        if ($user === null) {
            $this->redirect([
                'controller'    => 'Utilisateurs',
                'action'        => 'login'
            ]);
        } else {
            $this->Authorization->authorize(new RendezvousCreneau());
        }
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $rendezvous_creneaux = $this->paginate($this->RendezvousCreneaux);

        // Charger les paramètres de rendez-vous
        $rendezvous_settings_table = new RendezvousSettingsTable();
        $rendezvous_settings = $rendezvous_settings_table->find()->first();

        // Transmettre les données à la vue
        $this->set(compact('rendezvous_creneaux', 'rendezvous_settings'));
    }

    /**
     * Met à jour les créneaux hebdomadaires.
     *
     * Cette fonction met à jour les créneaux hebdomadaires.
     *
     * @return \Cake\Http\Response|null Redirige vers l'action 'index' ou renvoie une réponse HTTP.
     */
    public function update_creneaux_hebdo()
    {
        if ($this->request->is('post')) {

            $data = $this->request->getData();

            // Charge les paramètres
            $rendezvous_settings_table = new RendezvousSettingsTable();
            $rendezvous_settings = $rendezvous_settings_table->find()->first();

            if (!$rendezvous_settings) {
                $rendezvous_settings = $rendezvous_settings_table->newEmptyEntity();
            }
            $rendezvous_settings->generer_avance = $data['generer_avance'];
            $rendezvous_settings->activer_generation = !$data['activer_generation'];
            if (isset($data['creneaux']) && $rendezvous_settings->activer_generation) {
                $this->RendezvousCreneaux->deleteAll([]);
            }
            $rendezvous_settings->derniere_maj = Date('Y-m-d');
            $rendezvous_settings_table->save($rendezvous_settings);
            if (isset($data['creneaux'])) {
                foreach ($data['creneaux'] as $creneau) {
                    if (!empty($creneau)) {
                        list($heure, $jour) = explode('-', $creneau);
                        $heure_debut = sprintf('%02d:00:00', $heure); // Formatage de l'heure
                        $creneau = $this->RendezvousCreneaux->newEmptyEntity();
                        $creneau->heure_debut = $heure_debut;
                        $creneau->jour_semaine = $jour;
                        $creneau->generer_avance = $data['generer_avance'];
                        $creneau->activer_generation = $data['activer_generation'];
                        $this->RendezvousCreneaux->save($creneau);
                    }
                }
                $this->Flash->success(__('Les créneaux hebdomadaires ont été mis à jour.'));
            }
        }
        return $this->redirect(['action' => 'index']);
    }
}
