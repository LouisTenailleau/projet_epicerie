<?php
declare(strict_types=1);

namespace App\Policy;

use Etat;
#use App\Model\Entity\Etat;
use Authorization\IdentityInterface;
use Cake\I18n\FrozenDate;
use Cake\I18n\FrozenTime;



// Nouvelle solution EP (au lieu de ancienne LT)
#const EP=true;
//const EP=false;

class FamillePolicy extends GlobalPolicy
{

    ########
    # CRUD #
    ########

    # - Create
    public array $canAdd_allowed_roles = ['Ajouter une nouvelle famille',
        ...parent::RB_S,
        "Secrétaire Epicerie",
    ];

    # - Read (all)
    # class attr
    #static public $canIndex_allowed_roles_static = [
    # instance attr
    public array $canIndex_allowed_roles = ['Voir la liste des familles',
        ...parent::RB_S_P,
        "Trésorier",
        "Secrétaire Epicerie",
        
        "Service Civique",
        "C.I.S.P.", "A.S.",
        "Inscription D.A.",
        "Contrats",
        "Suivi social, Ecoute",
        "Service civique",
        
        "Logos-Café Resp",
    ];
    # - Read (all) for a specific permanence day
    public array $canViewDailyList_allowed_roles = ['Voir liste visites',
        ...parent::RB_S_P,
        "Secrétaire Epicerie",

        "C.I.S.P.", "A.S.",
        "Contrats",
        "Service Civique",

        "Accueil",
        "Caisse",
        "Préparateur",
        "Vendeur",
    ];        
    
    # - Read (one)
    public array $canView_allowed_roles = ["Voir le détail",
        ...parent::RB_S_P,
        "Secrétaire Epicerie",    
        #"Bénéficiaires Resp",
        #"Secrétaire",
        #"Président",
        "Trésorier",
        
        "C.I.S.P.", "A.S.",
        "Contrats", // Anne-Marie : Frais de dossier
    ];

    # - Update
    public array $canEdit_allowed_roles = ["Modifier une famille",
        ...parent::RB_S,
        "Secrétaire Epicerie",    

        #"Bénéficiaires Resp",
        #"Secrétaire",
        "C.I.S.P.", "A.S.",
    ];

    # - Delete
    public array $canDelete_allowed_roles = ["Supprimer tout une famille",
        ...parent::RB,
    ];


    ##################
    # AUTRES ACTIONS #
    ##################

    public array $canChangePermanence_allowed_roles = ['Modifier une permanence',
        ...parent::RB_S_P,
        "Secrétaire Epicerie",    
    ];



    #
    # Autorisations C-R-U-D
    #

    public function canIndex(IdentityInterface $user, $object) : bool
    {
        /*
        //debug($user->role_id);
        debug($user->get_role()->nom);
        debug($user->get_equipe()->nom);
        debug($user->get_equipe_nom());
        */
        #return $this->allowed_by_role($user, self::$canIndex_allowed_roles_static);
        return $this->allowed_by_role($user, $this->canIndex_allowed_roles);
    }

    public function canIndexUdaf(IdentityInterface $user, $object) : bool
    {
        /*
        //debug($user->role_id);
        debug($user->get_role()->nom);
        debug($user->get_equipe()->nom);
        debug($user->get_equipe_nom());
        */
        #return $this->allowed_by_role($user, self::$canIndex_allowed_roles_static);
        return $this->allowed_by_role($user, $this->canIndex_allowed_roles);
    }

    public function canView(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canView_allowed_roles);
    }

    public function canAdd(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canAdd_allowed_roles);
    }

    public function canEdit(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canEdit_allowed_roles);
    }

    public function canDelete(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canDelete_allowed_roles);
    }



    # TODO: move to EpicerieVisitePolicy (?)
    #
    # Autorisations sur l'activité EPICERIE
    #

    public function canViewDailyList(IdentityInterface $user, $object) : bool {
        return $this->allowed_by_role($user, $this->canViewDailyList_allowed_roles);
    }

    public function canChangePermanence(IdentityInterface $user, $object) : bool {
        return $this->allowed_by_role($user, $this->canChangePermanence_allowed_roles);
    }

    public function canTotalCaisseToday(IdentityInterface $user, $object) : bool
    {
        $allowed_roles = [
            ...parent::RB_S,
            "Secrétaire Epicerie",    
            "Caisse",
        ];
        return $this->allowed_by_role($user, $allowed_roles);
    }

    public function canTotalCaisse(IdentityInterface $user, $object) : bool
    {
        #$allowed_roles = parent::RB_S_P;
        $allowed_roles = [ 
            ...parent::RB_S_P,
            "Secrétaire Epicerie",
        ];
        /*
        [
            #"Bénéficiaires Resp",
            "Président",
            "Secrétaire",
        ];
        */
        return $this->allowed_by_role($user, $allowed_roles);
    }

    # (EP) MOVED TO EpicerieVisitesPolicy

    /*
    public function canAbsenceExcuse(IdentityInterface $user, $object) : bool
    {
        # object = une entité Famille ?

        # 1) Condition d'état (QUOI/WHAT)
        $condition = EP ?
                !is_null($object->visite_for_this_perm)
                :
                isset($object->contrats[0]->epicerie_visites) && !empty($object->contrats[0]->epicerie_visites);
        if ($condition) { 
            $visite = EP ? $object->visite_for_this_perm : $object->contrats[0]->epicerie_visites[0];
            if (! in_array($visite->etat, [Etat::Absent,Etat::Excuse,Etat::EnAttente]) ) return false;
            #if ($visite->etat != Etat::Absent && $visite->etat != Etat::Excuse) return false;
        }

        # 2) Condition de Rôle (QUI/WHO)
        $allowed_roles = [ 
            ...parent::RB_S,
            "Secrétaire Epicerie",
        ];
        /S
        [
            "Bénéficiaires Resp",
            #"Secrétaire",
        ];
        S/
        return $this->allowed_by_role($user, $allowed_roles);
    }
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
        /S
        [
            "Bénéficiaires Resp",
            "Secrétaire",
        ];
        S/
        return $this->allowed_by_role($user, $allowed_roles);
    }
    */


    public function canGenererBodyTablePermanence(IdentityInterface $user, $object) : bool {
        return $this->canViewDailyList($user,$object);
    }
}
