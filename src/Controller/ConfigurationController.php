<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use App\Model\Entity\Utilisateur;
use Cake\I18n\FrozenDate;

class ConfigurationController extends AppController
{

    public function vendeurs() {
        # CONFIG
        $this->request->allowMethod(['GET']);

        $this->Authorization->authorize(new Utilisateur(),'editPermanencesVendeursConfig');         
        
        # MAIN
        
        # 1. recherche des bénévoles vendeurs
        $vendeurs = $this->getAllVendeursAtToday();

        #Nécessaire pour la comparaison avec la méthode in_array dans la vue
        foreach ($vendeurs as $vendeur) {
            foreach ($vendeur->permanences as $permanence) {
                unset($permanence->_joinData);
            }
        }

        # Array des permanences
        $permanencesResult = $this->getTableLocator()->get('Permanences')->find();
        foreach ($permanencesResult as $key => $value) {
            $permanences[$value['nom'].' '.$value['couleur']] = $value;
        }

        $pageTitle = 'Configuration/Vendeurs';
        $this->set(compact(
            'vendeurs',
            'pageTitle',
            'permanences'
        ));
        
    }

    public function validerVendeurs() {
        //CONFIG
        $this->request->allowMethod(['POST']);
        $this->Authorization->authorize(new Utilisateur(),'editPermanencesVendeursConfig');

        $datas = $this->recupDataVendeursPermanence();

        $permanencesResult = $this->getTableLocator()->get('Permanences')->find();
        
        foreach ($permanencesResult as $key => $value) {
            $permanences[$value['nom'].' '.$value['couleur']] = $value['id'];
        }
        $permanencesUtilisateursTable = $this->getTableLocator()->get('PermanencesUtilisateurs');

        foreach ($datas as $idUtilisateur => $permsInitiales) {
            foreach ($permsInitiales as $key => $value) {
                $ligne = $permanencesUtilisateursTable->newEmptyEntity();
                $ligne->utilisateur_id = $idUtilisateur;
                switch ($key) {
                    case 'MJ': // Lundi Jaune
                        $ligne->permanence_id = $permanences['mardi jaune'];
                        break;
                    case 'MV': // Lundi Vert
                        $ligne->permanence_id = $permanences['mardi vert'];
                        break;
                    case 'VB': // Vendredi Bleu
                        $ligne->permanence_id = $permanences['vendredi bleu'];
                        break;
                    case 'VR': // Vendredi Vert
                        $ligne->permanence_id = $permanences['vendredi rose'];
                        break;
                    case 'SV': // Samedi Vert
                        $ligne->permanence_id = $permanences['samedi violet'];
                        break;
                    case 'SO': // Samedi Orange
                        $ligne->permanence_id = $permanences['samedi orange'];
                        break;
                    default:
                        $this->Flash->error("<i data-feather='x-circle'></i> Erreur : un code de permanence n'a pas été reconnu.",['escape' => false]);
                        return $this->redirect("/Configuration/vendeurs");
                }

                switch ($value) {
                    case '0':
                        $ligne = $permanencesUtilisateursTable->find()
                            ->where(['permanence_id' => $ligne->permanence_id,
                                     'utilisateur_id' => $ligne->utilisateur_id])
                            ->first();
                        if ($ligne != null) $permanencesUtilisateursTable->delete($ligne);
                        break;
                    case '1':
                        $permanencesUtilisateursTable->save($ligne);
                        break;
                    default:
                        $this->Flash->error("<i data-feather='x-circle'></i> Erreur sur une valeur des checkbox.",['escape' => false]);
                        return $this->redirect("/Configuration/vendeurs");
                }
            }
            
        }

        //$this->logDB();

        $this->Flash->success("<i data-feather='info'></i> Données sauvegardées.",['escape' => false]);
        return $this->redirect("/Configuration/vendeurs");
    }

    public function checkAllVendeurs() {
        //CONFIG
        $this->request->allowMethod(['GET']);
        $this->Authorization->authorize(new Utilisateur(),'editPermanencesVendeursConfig');

        $vendeurs = $this->getAllVendeursAtToday();
        $permanences = $this->getTableLocator()->get('Permanences')->find()->all();

        foreach ($vendeurs as $vendeur) {
            foreach ($permanences as $permanence) {
                $ligne = $this->getTableLocator()->get('PermanencesUtilisateurs')->newEmptyEntity();
                $ligne->utilisateur_id = $vendeur->id;
                $ligne->permanence_id = $permanence->id;
                $this->getTableLocator()->get('PermanencesUtilisateurs')->save($ligne);
            }
        }

        $this->Flash->success("<i data-feather='info'></i> Données sauvegardées.",['escape' => false]);
        return $this->redirect("/Configuration/vendeurs");
    }

    public function removeAllVendeurs() {
        //CONFIG
        $this->request->allowMethod(['GET']);
        $this->Authorization->authorize(new Utilisateur(),'editPermanencesVendeursConfig');

        $roleVendeurID = $this->getTableLocator()->get('Roles')->find()->where(['nom' => 'vendeur'])->first()->id;
        $vendeursIds = $this->getTableLocator()->get('Utilisateurs')->find('list', ['valueField' => 'id'])
            ->where([
                'OR' => ['date_sortie >=' => FrozenDate::now(), 'date_sortie IS' => null],
                'id IN' => $arrayIdsUtils = $this->getTableLocator()->get('RolesUtilisateurs')->find()
                                                 ->select(['utilisateur_id'])
                                                 ->where(['role_id' => $roleVendeurID])
            ])
            ->contain('Permanences')
            ->order(['nom' => 'ASC','prenom' => 'ASC']);        
            $this->getTableLocator()->get('PermanencesUtilisateurs')->deleteAll(['utilisateur_id IN' => $vendeursIds]);

        $this->Flash->success("<i data-feather='info'></i> Données sauvegardées.",['escape' => false]);
        return $this->redirect("/Configuration/vendeurs");
    }

    private function recupDataVendeursPermanence() {
        $request_data = $this->request->getData();
        foreach ($request_data as $row => $value) {
            $datas[substr($row, 3)][substr($row, 0, 2)] = $value;
        }

        return $datas;
    }

    private function getAllVendeursAtToday() {
        $roleVendeurID = $this->getTableLocator()->get('Roles')->find()->where(['nom' => 'vendeur'])->first()->id;
        return $this->getTableLocator()->get('Utilisateurs')->find()
            ->where([
                'OR' => ['date_sortie >=' => FrozenDate::now(), 'date_sortie IS' => null],
                'id IN' => $arrayIdsUtils = $this->getTableLocator()->get('RolesUtilisateurs')->find()
                                                 ->select(['utilisateur_id'])
                                                 ->where(['role_id' => $roleVendeurID])
            ])
            ->contain('Permanences')
            ->order(['nom' => 'ASC','prenom' => 'ASC'])
            ->all();
    }
}
