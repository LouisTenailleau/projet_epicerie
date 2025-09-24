<?php
declare(strict_types=1);

namespace App\Policy;

#use App\Model\Entity\Etat;
use Etat;
use Authorization\IdentityInterface;
use Cake\I18n\FrozenDate;
use Cake\ORM\TableRegistry;


# Nouvelle solution EP (au lieu de ancienne LT)
const EP=true;
#const EP=false;

class EpicerieVisitePolicy extends GlobalPolicy
{

    #public array $RB = ["Bénéficiaires Resp",];

    public array $canAchats_allowed_roles = [
        'Editer la partie Achats (le Vendeur qui a fait la vente est aussi autorisé)',

        ...parent::RB_C
        #"Bénéficiaires Resp",
        #"Caisse",
    ];

    public array $canAccessEdit_allowed_roles = [
        "Editer (le Vendeur qui a fait la vente est aussi autorisé)",
        
        ...parent::RB_V,
        #"Bénéficiaires Resp",
        #"Vendeur"
    ];

    // = canAccessEdit_allowed_roles
    public array $canEditAchats_allowed_roles = [
        "Editer Achats (vendeur autorisé si à l'origine de la vente)",
        
        ...parent::RB_V,
    ];

    // = canAchats et Etat EnCours
    public array $canEditColis_allowed_roles = [
        'Editer la partie Colis (le Vendeur qui a fait la vente est aussi autorisé)',
        
        ...parent::RB_C,
        #"Caisse",
    ];
    
    // = canAchats
    public array $canSeeColis_allowed_roles = [
        'Voir la partie Achats (le Vendeur qui a fait la vente est aussi autorisé)',
    
        ...parent::RB_C,
    ];

    public array $canEncaisser_allowed_roles = [
        'Encaisser',

        ...parent::RB_C,
    ];

    // = canEncaisser && Encaissement
    /*
    public array $canEditPaiements_allowed_roles = [
        'Editer Paiement',

        ...parent::RB_C,
    ];
    */

    public array $canDoPayment_allowed_roles = [
        'Procéder au paiement',

        ...parent::RB_V,
        #"Bénéficiaires Resp",

        //"Président",
        //"Trésorier",
        //"Secrétaire",
        #"Vendeur",

        //"Magasinier",

        //"C.I.S.P.",
        //"A.S.",
        //"Inscription D.A.",
        //"Contrats",
        //"Secrétaire Epicerie",
        //"Accueil",
        //"Suivi social, Ecoute",
        //"Caisse",
        //"Préparateur",
        // "Services civique"

        //"Solidaribus Resp",

        //"Kokeliko Resp",
        
        //"Logos-Café Resp",
    ];

    public array $canCancelPayment_allowed_roles = [
        'Annuler le paiement',

        ...parent::RB_C,

        "C.I.S.P.", "A.S.",
        "Secrétaire Epicerie",
        "Accueil",
        "Suivi social, Ecoute",
        //"Caisse",
        //"Préparateur",
        //"Vendeur",
        // "Services civique"

        "Solidaribus Resp",

        "Kokeliko Resp",
        
        "Logos-Café Resp",
    ];
    
    public array $canModifierVendeur_allowed_roles = [
        'Modifier Vendeur',

        ...parent::RB,

        //"Président",
        //"Trésorier",
        //"Secrétaire",

        //"Magasinier",

        //"C.I.S.P.",
        //"A.S.",
        //"Inscription D.A.",
        //"Contrats",
        "Secrétaire Epicerie",
        "Accueil",
        //"Caisse",
        //"Suivi social, Ecoute",
        //"Caisse",
        //"Préparateur",
        //"Vendeur",
        // "Services civique"

        //"Solidaribus Resp",

        //"Kokeliko Resp",
        
        //"Logos-Café Resp",
    ];

    public array $canGoToPayement_allowed_roles = [
        'Faire passer au Paiement',
        
        ...parent::RB_V,
    ];

    public array $canAnnulerVente_allowed_roles = [
        'Annuler la vente',

        ...parent::RB_V,
    ];

    public array $canValiderAchats_allowed_roles = [
        'Valider les Achats',

        ...parent::RB_V,
    ];

    public array $canAccessEncaissement_allowed_roles = [
        "Accéder à l Encaissement (aussi le vendeur à l origine de la vente)",

        ...parent::RB_C,
    ];

    public array $canAnnulerValidationAchats_allowed_roles = [
        "Invalider les Achats",

        ...parent::RB_C,
        "Vendeur",
    ];

    public array $canValiderPaiement_allowed_roles = [
        "Valider le Paiement",

        ...parent::RB_C,
    ];

    public array $canAnnulerValidationPaiement_allowed_roles = [
        "Invalider le Paiement",

        ...parent::RB_C,
    ];

    public array $canAnnulerPaiementAndAchats_allowed_roles = [
        "Invalider le Paiement ET les Achats",

        ...parent::RB_C,
    ];

    public array $canEditObservation_allowed_roles = [
        "Editer les Observations (notes)",

        ...parent::RB_C,
        "Vendeur",
        "Accueil"
    ];

    public array $canAnnulerAbsence_allowed_roles = [
        "Annuler une Absence",

        ...parent::RB_S,

        #"Secrétaire",
        "C.I.S.P.", "A.S.",
        "Secrétaire Epicerie",
        "Accueil",
    ];

    public array $canAnnulerAbsenceExcuse_allowed_roles = [
        "Annuler une Absence Excusée",
        ...parent::RB_S,
        "Secrétaire Epicerie",
    ];



    public function canAbsent(IdentityInterface $user, $object) : bool {
        $allowed_roles = [
            ...parent::RB_S,
            "Secrétaire Epicerie",
            "Accueil",
        ];
        return $this->allowed_by_role($user, $allowed_roles);
    }
    public function canStartVisite(IdentityInterface $user, $object) : bool {
        $allowed_roles = [
            ...parent::RB,
            "Accueil",
        ];    
        return $this->allowed_by_role($user, $allowed_roles);
    }
    public function canSeeAbsenceExcuse(IdentityInterface $user, $object) : bool {
        #$allowed_roles = parent::RB_S;
        $allowed_roles = [ 
            ...parent::RB_S,
            "Secrétaire Epicerie",
        ];
        /*
        [
            "Bénéficiaires Resp",
            "Secrétaire",
        ];
        */
        return $this->allowed_by_role($user, $allowed_roles);
    }

    public function canAbsenceExcuse(IdentityInterface $user, $object) : bool
    {
        
        # 1) Condition d'état (QUOI/WHAT)

        /* AVANT : dans FamillePolicy
        # object = une entité Famille
        $condition = EP ?
        !is_null($object->visite_for_this_perm)
        :
        isset($object->contrats[0]->epicerie_visites) && !empty($object->contrats[0]->epicerie_visites);
        if ($condition) { 
            $visite = EP ? $object->visite_for_this_perm : $object->contrats[0]->epicerie_visites[0];
            if (! in_array($visite->etat, [Etat::Absent,Etat::Excuse,Etat::EnAttente]) ) return false;
            #if ($visite->etat != Etat::Absent && $visite->etat != Etat::Excuse) return false;
        }
        */
        
        # NOW, dans EpicericVisitePolicy
        # object = une entité Visite
        $visite = $object;
        if ( $visite && !in_array($visite->etat, [Etat::Absent,Etat::Excuse,Etat::EnAttente]) ) return false;

        # 2) Condition de Rôle (QUI/WHO)
        
        $allowed_roles = [ 
            ...parent::RB_S,
            "Secrétaire Epicerie",
        ];
        /*
        [
            "Bénéficiaires Resp",
            #"Secrétaire",
        ];
        */
        return $this->allowed_by_role($user, $allowed_roles);
    }    

    public function canAchats(IdentityInterface $user, $object) : bool {
        # devrait etre hérité de GlobalPolicy, pourquoi non ?
        #debug(CA_membres);
        return 
            $this->allowed_by_role($user, $this->canAchats_allowed_roles) 
            || 
            // C'est le vendeur qui a fait la vente et on est EnCours ou Encaissement
            $object->utilisateur_id == $user->id  
            && ($object->etat == Etat::EnCours || $object->etat == Etat::Encaissement);
    }

    public function canAccessEdit(IdentityInterface $user, $object) : bool {
        return 
            // Le Vendeur est autorisé si c'est lui qui a fait la vente et si PRÉSENT
            $user->id == $object->utilisateur_id && $this->allowedByRoleTodayOnly($user,$this->canAccessEdit_allowed_roles,$object) 
            ||
            // Resp Benef toujours autorisé
            $this->allowed_by_role($user, parent::RB);
            #$this->allowed_by_role($user, ["Bénéficiaires Resp",]);
    }

    public function canEditAchats(IdentityInterface $user, $object) : bool {
        return 
            $object->etat == Etat::EnCours
            &&
            $this->canAccessEdit($user,$object);
    }

    // Seulement si le contrat de la personne dont la visite est éditée est bien Colis
    public function canEditColis(IdentityInterface $user, $object) : bool {
        $contrat = TableRegistry::getTableLocator()->get('Contrats')->get($object->contrat_id);
        $transaction = TableRegistry::getTableLocator()->get('Transactions')->get($contrat->transaction_id);
        if ($transaction->type != 'colis') return false;
        return $object->etat == Etat::EnCours && $this->canAchats($user,$object);
    }
    
    public function canSeeColis(IdentityInterface $user, $object) : bool {
        $contrat = TableRegistry::getTableLocator()->get('Contrats')->get($object->contrat_id);
        $transaction = TableRegistry::getTableLocator()->get('Transactions')->get($contrat->transaction_id);
        if ($transaction->type != 'colis') return false;
        return $this->canAchats($user,$object);
    }

    public function canEncaisser(IdentityInterface $user, $object) : bool {
        return $this->allowedIfRBOrByRoleTodayOnly($user,$this->canEncaisser_allowed_roles,$object);
    }

    public function canEditPaiements(IdentityInterface $user, $object) : bool {
        #$object->etat = Etat::Absent;
        #echo $object->etat;
        #echo Etat::Encaissement;
        #echo in_array($object->etat, [Etat::Encaissement, Etat::Finished]);
        #dump($this->canEncaisser($user,$object));
        return 
            #$object->etat == Etat::Encaissement
            in_array($object->etat, [Etat::Encaissement, Etat::Finished])
            && $this->canEncaisser($user,$object);
    }

    // Peut accepter le report d'une dette ou même son augmentation (RB only, exceptionnel)
    public function canAcceptReportOrBiggerDette(IdentityInterface $user, $object) : bool {
        return 
            $object->etat == Etat::Encaissement
            && $this->allowed_by_role($user, parent::RB);
    }

    public function canDoPayment(IdentityInterface $user, $object) : bool {
        return $this->allowedIfRBOrByRoleTodayOnly($user,$this->canDoPayment_allowed_roles,$object);
    }

    public function canCancelPayment(IdentityInterface $user, $object) : bool {
        return $this->allowedIfRBOrByRoleTodayOnly($user,$this->canCancelPayment_allowed_roles,$object); 
    }

    public function canModifierVendeur(IdentityInterface $user, $object) : bool {
        return 
            ! $object->is_started 
            && $this->allowedByRoleTodayOnly($user,$this->canModifierVendeur_allowed_roles,$object) 
            || $this->allowed_by_role($user,parent::RB);
    }

    public function canGoToPayement(IdentityInterface $user, $object) : bool {
        return $this->allowedIfRBOrByRoleTodayOnly($user,$this->canGoToPayement_allowed_roles,$object);
    }

    public function canAnnulerVente(IdentityInterface $user, $object) : bool {
        $allowed_roles = $this->canAnnulerVente_allowed_roles;
        return $this->allowedIfRBOrByRoleTodayOnly($user,$allowed_roles,$object);
    }

    public function canValiderAchats(IdentityInterface $user, $object) : bool {
        $allowed_roles = $this->canValiderAchats_allowed_roles;
        return $this->allowedIfRBOrByRoleTodayOnly($user,$allowed_roles,$object);
    }

    public function canAccessEncaissement(IdentityInterface $user, $object) : bool {
        $allowed_roles = $this->canAccessEncaissement_allowed_roles;
        return 
            $this->allowed_by_role($user, $allowed_roles) 
            || $this->allowedByRoleTodayOnly($user,["Vendeur"],$object) && $user->id == $object->utilisateur_id;
    }

    public function canAnnulerValidationAchats(IdentityInterface $user, $object) : bool {
        $allowed_roles = $this->canAnnulerValidationAchats_allowed_roles;
        return $this->allowedIfRBOrByRoleTodayOnly($user,$allowed_roles,$object);
    }

    public function canValiderPaiement(IdentityInterface $user, $object) : bool {
        $allowed_roles = $this->canValiderPaiement_allowed_roles;
        return $this->allowedIfRBOrByRoleTodayOnly($user,$allowed_roles,$object);
    }

    public function canAnnulerValidationPaiement(IdentityInterface $user, $object) : bool {
        $allowed_roles = $this->canAnnulerValidationPaiement_allowed_roles;
        return $this->allowedIfRBOrByRoleTodayOnly($user,$allowed_roles,$object);
    }

    public function canAnnulerPaiementAndAchats(IdentityInterface $user, $object) : bool {
        $allowed_roles = $this->canAnnulerPaiementAndAchats_allowed_roles;
        return $this->allowedIfRBOrByRoleTodayOnly($user,$allowed_roles,$object);
    }

    public function canEditObservation(IdentityInterface $user, $object) : bool {
        $allowed_roles = $this->canEditObservation_allowed_roles;
        return $this->allowed_by_role($user,$allowed_roles);
    }

    public function canAnnulerAbsence(IdentityInterface $user, $object) : bool {
        $allowed_roles = $this->canAnnulerAbsence_allowed_roles;
        return $this->allowedIfRBOrByRoleTodayOnly($user,$allowed_roles,$object);
    }

    public function canAnnulerAbsenceExcuse(IdentityInterface $user, $object) : bool {
        $allowed_roles = $this->canAnnulerAbsenceExcuse_allowed_roles;
        return $this->allowed_by_role($user,$allowed_roles);
    }

    #private function allowedByDate(IdentityInterface $user, array $roles, $object) : bool {
    private function allowedByRoleTodayOnly(IdentityInterface $user, array $roles, $object) : bool {

        return 
            // Accès habituel par role
            $this->allowed_by_role($user,$roles) 
            // Mais seulement si PRÉSENT
            && $object->planning_permanence_date == FrozenDate::now()
            ;

    }

    private function allowedIfRBOrByRoleTodayOnly(IdentityInterface $user, array $roles, $object) : bool {
        return 
            $this->allowed_by_role($user,parent::RB)
            || 
            $this->allowedByRoleTodayOnly($user,$roles,$object);
    }

    
} // end of class
