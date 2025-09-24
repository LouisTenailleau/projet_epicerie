<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Message;

/**
 * Messages Controller
 *
 * @property \App\Model\Table\PersonnesTable $Personnes
 * @method \App\Model\Entity\Personne[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class MessagesController extends AppController
{
    /**
     * List method
     * @uses \templates\Messages\index.php
     */
    public function index()
    {
        $messages = $this->paginate($this->Messages);

        $pageTitle = 'Configuration/Messages Accueil';
        $this->set(compact('messages','pageTitle'));
    }

    public function edit($slug = null){
        if($slug == null){
            header('location: /Messages');
        }
        $message = $this->Messages->get($slug);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $message = $this->Messages->patchEntity($message, $this->request->getData());
            if($message->message == null || $message->message == ''){
                $message->message = "Aucune annonce pour le moment ! Peut-être une nouvelle bientôt ? <BR><BR>Toute l'équipe de Main Tendue vous souhaite une très bonne journée !<span class='text-warning'><i data-feather=\"sun\"></i></span>";
            }

            $type_message = ($message->id == 1) ? 'publique' : 'privée';

            if ($this->Messages->save($message) && $this->logDB("Mise à jour annonce $type_message")) {
                $this->Flash->success(__('Le message a été modifié.'));

                return $this->redirect(['action' => '/']);
            }
            $this->Flash->error(__('Le message n\'a pas été modifié. Veuillez réessayer.'));
        }

        $pageTitle = 'Configuration/Messages Accueil';
        $this->set(compact('message','pageTitle'));
    }
}