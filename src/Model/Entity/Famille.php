<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\I18n\FrozenDate;
use Cake\ORM\TableRegistry;

/**
 * Famille Entity
 *
 * @property int $id
 * @property string|null $adresse
 * @property string|null $complement_adresse
 * @property string|null $quartier
 * @property bool|null $politique_ville
 * @property string|null $code_postal
 * @property string|null $ville
 * @property string|null $oriente_par
 *
 * @property \App\Model\Entity\Contrat[] $contrats
 * @property \App\Model\Entity\Personne[] $personnes
 */
class Famille extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected $_accessible = [
        '*' => true,
        'id' => false
    ];
    /*
    protected $_accessible = [
        'adresse' => true,
        'complement_adresse' => true,
        'quartier' => true,
        'politique_ville' => true,
        'code_postal' => true,
        'ville' => true,
        'oriente_par' => true,
        'nb_absences' => true,
        'vu_cisp' => true,
        'contact_date' => true,
        'nb_abscences' => true,
        'observation' => true,
        'contrats' => true,
        'personnes' => true,
        'created' => true,
        'modified' => true,
    ];
    */

    
    
    /**
     * GESTION SOLS et CHEQUES CA (utilisés et autorisés)
     * 
     * Retourne le nb de Sol et/ou de Chq CA utilisés AVANT le jour $day
     * Si $day null => $day = demain (retourne le nb utilisés jqa aujourd'hui inclus)
     * 
     * Used as $famille->nbSolAndChqCAForPermDay
     * @return array : [ nb_sol_used, nb_chq_ca_used, nb_chq_ca_allowed ]
     */
    //protected function _getNbSolAndChqCA() {
    public function getNbSolAndChqCAForPermDay(FrozenDate $day = null) {
        
        // Si $day null => jusqu'à today
        if ($day==null) $day = FrozenDate::now()->addDay(1);

        // - Compte total Cheques CA autorisés (sur 4 mois)
        $nb_total_chq_ca_allowed = 0;
        if (! $this->is_allowed_sol)
            foreach ($this->personnes as $personne) {
                if ($personne->date_naissance) {
                    $age = FrozenDate::now()->diff($personne->date_naissance)->y;
                    // autorisé si (18 <= $age <= 30)
                    if ( 18<=$age && $age<=30) $nb_total_chq_ca_allowed ++;
                }
            }
        $nb_total_chq_ca_allowed *= 4;
        
        // - Compte total SOLs et Cheques CA utilisés
        $nb_total_sol_used = $this->sol_solde_init;
        $nb_total_chq_ca_used = $this->chq_ca_solde_init;
        $montant_total_chq_ca_used = 0;
        // Si SOL autorisé OU Chq CA autorisé
        //debug($this); exit;
        //debug($this->contrats); exit;
        if ($this->is_allowed_sol || $nb_total_chq_ca_allowed>0) {
            foreach($this->contrats as $contrat) {
                //debug($contrat); exit;
                $nb_sol_for_contrat = 0;
                $montant_chq_ca_for_contrat = 0;
                foreach($contrat->epicerie_visites as $visite) {
                    // on ne regarde que les visites ANTÉRIEURES à $day
                    if ($visite->planning_permanence_date < $day) {
                        $nb_sol_for_contrat += $visite->sole;
                        $montant_chq_ca_for_contrat += $visite->chq_ca;
                    }
                }
                $nb_total_sol_used += $nb_sol_for_contrat;
                $montant_total_chq_ca_used += $montant_chq_ca_for_contrat;
            }
        }
        $nb_total_chq_ca_used += (int) ($montant_total_chq_ca_used / 15); // nb chq = total montant / 15 €
        //$nb_total_sol_used += $nb_sol_solde_init;
        //(int) ($nb_total_chq_ca_used /= 15); // nb chq = total montant / 15 €
        //$nb_total_chq_ca_used += $nb_chq_ca_solde_init;
        

        /*
        return [
            "nb_sol_used" => 2,
            "nb_chq_ca_used" => 3,
            "nb_chq_ca_allowed" => 5,
        ];
        */
        return [
            "nb_sol_used" => $nb_total_sol_used,
            "nb_chq_ca_used" => $nb_total_chq_ca_used,
            "nb_chq_ca_allowed" => $nb_total_chq_ca_allowed,
        ];
    }
    
    
    /**
     * Retournes le contrat actif
     * @return Contrat : contrat actif
     */
    protected function _getcontratActif() {
        if(!isset($this->contrats) || empty($this->contrats)){
            throw new \Exception("[Famille/getContratActif] Les contrats n'ont pas pu être chargés.", 1);
        }
        foreach($this->contrats as $contrat){
            if($contrat->date_debut <= FrozenDate::now() && $contrat->date_fin >= FrozenDate::now()){
                return $contrat;
            }
        }

        return null;
    }


    # Retourne la composition de la famille : nb adultes et nb enfants
    # A LA DATE $atDate (ou par défaut aujourd'hui)
    # Règles :
    # - les enfants sont considérés comme "adulte" à partir de 15 ans
    # - les "hébergeur" ne sont pas comptabilisés
    public function getNbAdultesEnfants(FrozenDate $atDate = null) : array {
        # Par défaut, on calcule par rapport à today
        if (is_null($atDate)) $atDate = FrozenDate::now();
        if(!isset($this->personnes) || empty($this->personnes))
            throw new \Exception("[Famille/getEnfants] Personnes n'a pas pu être chargé.", 1);
        $composition = [
            'adultes' => 0, # [],
            'enfants' => 0  # []
        ];
        foreach($this->personnes as $personne) {
            if (!isset($personne->lien))
                throw new \Exception("[Famille/getEnfants] Le lien de la personne n'a pu être chargé.", 2);
            # Si c'est un enfant => est-il adulte ?
            if ($personne->lien->nom == 'enfant') {
                if ( isset($personne->date_naissance) && $personne->date_naissance->diffInYears($atDate) >= 15 )
                    $composition['adultes']++;
                    #$composition['adultes'][] = $personne;
                else
                    $composition['enfants']++;
                    #$composition['enfants'][] = $personne;
            }
            # Hébergeur ? => non comptabilisé
            #if ($personne->lien->nom != 'enfant' && $personne->lien->nom != 'hébergeur')
            #if (! in_array($personne->lien->nom, ['enfant','hébergeur']) )
            elseif ($personne->lien->nom != 'hébergeur')
                $composition['adultes']++;
                #$composition['adultes'][] = $personne;
        }
        return $composition;
    }

    protected function _getEnfants() {
        if(!isset($this->personnes) || empty($this->personnes)){
            throw new \Exception("[Famille/getEnfants] Personnes n'a pas pu être chargé.", 1);
        }
        $arrayEnfants = [];
        foreach($this->personnes as $personne){
            if(!isset($personne->lien)){
                throw new \Exception("[Famille/getEnfants] Le lien de la personne n'a pu être chargé.", 2);
            }
            if($personne->lien->nom == 'enfant'){
                if(isset($personne->date_naissance) && $personne->date_naissance->diffInYears(FrozenDate::now()) < 15){
                    $arrayEnfants[] = $personne;
                }elseif(!isset($personne->date_naissance)){
                    $arrayEnfants[] = $personne;
                }
            }
        }
        return $arrayEnfants;
    }

    protected function _getAdultes() {
        if(!isset($this->personnes) || empty($this->personnes)){
            throw new \Exception("[Famille/getEnfants] Personnes n'a pas pu être chargé.", 1);
        }
        $arrayAdultes = [];
        foreach($this->personnes as $personne){
            if(!isset($personne->lien)){
                throw new \Exception("[Famille/getEnfants] Le lien de la personne n'a pu être chargé.", 2);
            }
            if($personne->lien->nom != 'enfant' && $personne->lien->nom != 'hébergeur'){
                $arrayAdultes[] = $personne;
            }
            //Si c'est un enfant mais qu'il est adulte
            elseif ($personne->lien->nom == 'enfant' && isset($personne->date_naissance)) {
                if ($personne->date_naissance->diffInYears(FrozenDate::now()) >= 15) {
                    $arrayAdultes[] = $personne;
                }
            }
        }
        return $arrayAdultes;
    }

    protected function _getLienPrincipal() {
        if (!isset($this->personnes) || empty($this->personnes))
            throw new \Exception("[Famille/getLienPrincipal] Famille->personnes pas chargé", 1);
        foreach($this->personnes as $personne) {
            if (!isset($personne->lien))
                throw new \Exception("[Famille/getLienPrincipal] Personne->lien pas chargé", 2);
            if ($personne->lien->nom == 'principal')
                return $personne;
        }
        return null;
    }

    protected function _getLastContrat(){
        if(!isset($this->contrats) || empty($this->contrats))
            throw new \Exception("[Famille/getLastContrat] Les contrats n'ont pas pu être chargés.", 1);
        #$this->contrats = $this->contrats->sort('id');
        #debug($this->contrats);
        return $this->contrats[0];
    }

    protected function _getHoraireDebut(){
        if(!isset($this->lastContrat)){
            throw new \Exception("[Famille/getHoraire] Erreur sur le dernier contrat.", 1);
        }
        return TableRegistry::getTableLocator()->get('Horaires')->get($this->lastContrat->horaire_id)->heure_debut;
    }

    protected function _getListIdsContrats(){
        $contrats = TableRegistry::getTableLocator()->get('Contrats')->find()
            ->where([
                'famille_id IS' => $this->id
            ]);
        $array = [];
        foreach ($contrats as $contrat){
            $array[] = $contrat->id;
        }
        return $array;
    }

    public function _getNom() {
        $lienPrinc = TableRegistry::getTableLocator()->get('Liens')->find()->where(['nom' => 'principal'])->firstOrFail();
        $personne = TableRegistry::getTableLocator()->get('Personnes')->find()->where(['famille_id' => $this->id,'lien_id' => $lienPrinc->id])->firstOrFail();
        return $personne->nom.' '.$personne->prenom;
    }


    # (EP 2023-01-06) SUPPRESSION DE CETTE FONCTION
    #
    # Elle fait pas du tout ce qu'il faut cette fonction.
    # Au lieu de retourner la dernière dette, elle retourne la dette éventuelle de la toute première visite de la famille
    # 
    # MAIS : dans tous les cas, cette fonction n'a aucun sens ici car la dette "précédente"
    # n'a pas de sens pour une FAMILLE mais pour une VISITE.
    # On peut faire $visite->dettePrecedente
    # MAIS PAS $famille->dettePrecedente
    # Donc => on supprime
    /*
    public function _getDettePrecedente() {

        if(!isset($this->contrats[0])){
            throw new \Exception("[EpicerieVisite/getDettePrecedente] Le contrat n'a pas été chargé.", 1);
        }
        $famille = $this->id;
        $contrats = TableRegistry::getTableLocator()->get('Contrats')->find('list')->where(['famille_id' => $famille])->all()->toList();
        if (!empty($contrats)) {
            $visitePrec = TableRegistry::getTableLocator()->get('EpicerieVisites')->find()
                ->where([
                    'planning_permanence_date <' => FrozenDate::now(),
                    'contrat_id IN' => $contrats,
                    'etat NOT IN' => [Etat::Absent, Etat::Excuse]
                ])
                ->orderAsc('planning_permanence_date')
                ->first();
            if(isset($visitePrec)) return $visitePrec->dette;
        }
        return null;
    */  

}
