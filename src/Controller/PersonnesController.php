<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\Familles;
use App\Model\Entity\Famille;
use App\Model\Entity\Utilisateur;
use App\Model\Entity\Message;

/**
 * Personnes Controller
 *
 * @property \App\Model\Table\PersonnesTable $Personnes
 * @method \App\Model\Entity\Personne[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class PersonnesController extends AppController
{
    public function isAuthorized(Utilisateur $user)
    {
        if ($this->action === 'index') {
            return false;
        }
        else if($user->role_id == 1){
            return $user->role_id == 1;
        }
        return parent::isAuthorized($user);
    }

    /**
     * List method
     */
    public function list()
    {
        $this->paginate = [
            'contain' => ['Familles', 'Liens'],
        ];
        $personnes = $this->paginate($this->Personnes);

        $this->set(compact('personnes'));
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        /*$this->paginate = [
            'contain' => ['Familles', 'Liens', 'Contrats' => ['sort' => ['Contrats.recurrence' => 'DESC']],'Contrats.Permanences', 'Contrats.Horaires', 'Contrats.Transactions'],
        ];

        // On ne conserve que les bénéficiaires qui ont un lien "Principal"
        $personnes = $this->paginate($this->Personnes->find('all')
            ->where(['Liens.id' => 1])
            ->order(['Personnes.prenom' => 'ASC'])
        );

        $this->set(compact('personnes'));*/

        $this->redirect(['controller' => 'Familles', 'action' => 'index']);
    }

    /**
     * View method
     *
     * @param string|null $id Personne id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        /*$personne = $this->Personnes->get($id, [
            'contain' => ['Familles', 'Liens'],
        ]);

        $this->set(compact('personne'));*/
        $this->redirect('/Home');
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        /*$personne = $this->Personnes->newEmptyEntity();
        $famille = new famille();

        if ($this->request->is('post')) {
            $famillestable = $this->getTableLocator()->get('Familles');
            $famille = $famillestable->patchEntity($famille, $this->request->getData()["famille"]);
            $famillestable->save($famille);

            $personne = $this->Personnes->patchEntity($personne, $this->request->getData()["personne"]);
            $personne->famille = $famille;
            if ($this->Personnes->save($personne)) {
                $this->Flash->success(__('La famille a bien été ajoutée.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('La famille ne peut pas être ajoutée, veuillez réessayer.'));
        }

        $liens = $this->Personnes->Liens->find('list', ['limit' => 200]);

        $liens_set = $this->Personnes->Liens->find()->all();
        $liens = [];
        foreach ($liens_set as $lien) {
            $liens[$lien->id] = $lien->nom;
        }

        $this->set(compact('personne', 'liens'));*/
        $this->redirect('/Home');
    }

    /**
     * Edit method
     *
     * @param string|null $id Personne id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        /*$personne = $this->Personnes->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $personne = $this->Personnes->patchEntity($personne, $this->request->getData());
            if ($this->Personnes->save($personne)) {
                $this->Flash->success(__('The personne has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The personne could not be saved. Please, try again.'));
        }
        $familles = $this->Personnes->Familles->find('list', ['limit' => 200]);
        $liens = $this->Personnes->Liens->find('list', ['limit' => 200]);
        $this->set(compact('personne', 'familles', 'liens'));*/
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
        $personne = $this->Personnes->newEmptyEntity();
        if ($this->request->is(['patch', 'post', 'put'])) {
            $personne = $this->Personnes->patchEntity($personne, $this->request->getData()["personne"]);
            $personne->famille_id = $idFamille;
            if ($this->Personnes->save($personne)) {
                $this->Flash->success(__('Le membre a bien été ajouté à la famille.'));
                $this->redirect(['controller' => 'Familles','action' => 'view', $personne->famille_id]);
            }
            else{
                $this->Flash->error(__('Le membre n\'a pas pu être ajouté à la famille, veuillez réessayer.'));
            }
        }
        $familles = $this->Personnes->Familles->find('list', ['limit' => 200]);
        $liens = $this->Personnes->Liens->find('list', ['limit' => 200]);
        $this->redirect(['controller' => 'Familles','action' => 'view', $personne->famille_id]);
    }

    /**
     * EditInPopup method
     *
     * @param string|null $id Personne id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function editInPopup($id = null)
    {
        $personne = $this->Personnes->get($id, [
            'contain' => [],
        ]);

        if ($this->request->is(['patch', 'post', 'put'])) {

            //Avant changements
            $lienPrincipal = $this->getTableLocator()->get('Liens')->find()->where(['nom' => 'principal'])->firstOrFail();
            $lienDivers = $this->getTableLocator()->get('Liens')->find()->where(['nom' => 'divers'])->firstOrFail();

            $id_lienInitial = $personne->lien_id;
            $id_lienVoulu = $this->request->getData('lien_id');

            //On patch l'entitée avec les nouvelles valeurs du formulaire
            $personne = $this->Personnes->patchEntity($personne, $this->request->getData());

            //Si le lien voulu par le formulaire est différent de ce qui est déjà défini
            if($id_lienInitial != $id_lienVoulu){
                $personnePrincipale = $this->Personnes->find()
                    ->where([
                        'famille_id' => $personne->famille_id,
                        'lien_id' => $lienPrincipal->id
                    ])
                    ->first();
                //Si c'est la seule personne avec le lien principal
                if(isset($personnePrincipale)  && $id_lienVoulu == $lienPrincipal->id){
                    $personne->lien_id = $lienPrincipal->id;
                    $personnePrincipale->lien_id = $lienDivers->id;
                    $this->Personnes->save($personnePrincipale);
                    $this->Flash->warning("<i data-feather='alert-triangle'></i> Le lien 'divers' a été appliqué à $personnePrincipale->nom $personnePrincipale->prenom",['escape' => false]);
                }else if($personnePrincipale->id == $personne->id){
                    $personne->lien_id = $lienPrincipal->id;
                    $this->Flash->error("<i data-feather='alert-triangle'></i> Vous ne pouvez pas modifier le lien de cette personne ! Une famille doit avoir au moins un lien principal.",['escape' => false]);
                }
            }

            if ($this->Personnes->save($personne)) {
                $this->Flash->success(__('Le membre a bien été modifié.'));

                $this->redirect(['controller' => 'Familles','action' => 'view', $personne->famille_id]);
            }
            else{
                $this->Flash->error(__('Le membre n\'a pas pu être modifié, veuillez réessayer.'));
            }
        }
        $this->redirect(['controller' => 'Familles','action' => 'view', $personne->famille_id]);
    }


    /**
     * Delete method
     *
     * @param string|null $id Personne id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        /*$this->request->allowMethod(['post', 'delete']);
        $personne = $this->Personnes->get($id);
        if ($this->Personnes->delete($personne)) {
            $this->Flash->success(__('Le membre a bien été supprimé.'));
        } else {
            $this->Flash->error(__('Le membre n\'a pas pu être supprimé, veuillez réessayer.'));
        }

        return $this->redirect(['controller' => 'Familles','action' => 'view', $personne->famille_id]);*/
        $this->redirect('/Home');
    }

    /**
     * Delete method
     *
     * @param string|null $id Personne id.
     * @return \Cake\Http\Response|null|void Redirects to view famille.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function deleteMember($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $personnestable = $this->getTableLocator()->get('Personnes');
        $personne = $this->Personnes->get($id);
        if ($this->Personnes->delete($personne)) {
            $this->Flash->success(__('Le membre a bien été retiré de la famille.'));
        } else {
            $this->Flash->error(__('Le membre n\'a pas pu être supprimé, veuillez réessayer.'));
        }

        return $this->redirect(['controller' => 'Familles', 'action' => 'view', $personne->famille_id]);
    }
}
