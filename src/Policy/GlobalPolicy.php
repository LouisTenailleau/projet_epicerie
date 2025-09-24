<?php
declare(strict_types=1);

namespace App\Policy;

use Authorization\IdentityInterface;

# See https://book.cakephp.org/4/en/tutorials-and-examples/cms/authorization.html

# This class declares global policies and is inherited by all policies
# This mainly checks if users have access to crud-view and it gives the ACL-like functionality through the allowed_by_role method

class GlobalPolicy
{

    /* Composition du CA (au 12/8/22) :
        - Christian Soulié (Président) 
        - Patrick Rayapin (Vice-Président) 
        - Michel Martinez (Trésorier) 
        - Laure Mouden (Secrétaire) 
        - Oury Pailler 
        - Vaihirau Costes-Ori  
        - Serge Galiano
    
    Anciens membres :
        - Marcel BEI
        - Claude GARRIC
    */

    const RB = ["Bénéficiaires Resp"];
    const RB_C = [ ...self::RB, "Caisse" ];
    const RB_V = [ ...self::RB, "Vendeur" ];
    const RB_P = [ ...self::RB, "Président" ];
    const RB_S = [ ...self::RB, "Secrétaire" ];
    const RB_S_P = [ ...self::RB_S, "Président" ];
    /*
    const RB_S = [
        "Bénéficiaires Resp", "Secrétaire",
    ];
    const RB_P = [
        "Bénéficiaires Resp", "Président", 
    ];
    const RB_S_P = [
        "Bénéficiaires Resp", "Secrétaire", "Président", 
    ];
    */

    const CA_membres = [
        "Président",
        "Trésorier",
        "Vice-Président CA",
        "Secrétaire CA", 
        "Membre CA", // Oury, Vaihirau Costes-Ori, Serge Galiano
    ];

    // Action autorisée à :
    public array $canIndex_allowed_roles = ['Voir liste',
        ...self::RB_P,
        /*
        "Bénéficiaires Resp",
        "Président",
        */
    ];
    // Action autorisée à : 
    public array $canView_allowed_roles = ['Voir détail',
        ...self::RB_P,
    ];
    // Action autorisée à : personne
    public array $canAdd_allowed_roles = ['Ajouter',
    ];
    // Action autorisée à : personne
    public array $canEdit_allowed_roles = ['Editer',
    ];
    // Action autorisée à : personne
    public array $canDelete_allowed_roles = ['Supprimer',
    ];
    // Action autorisée à :
    public array $canSearch_allowed_roles = ['Rechercher',
        ...self::RB,
    ];


    # Checks if user role is allowed to use action
    public function allowed_by_role(IdentityInterface $user, array $allowed_roles) : bool
    {
        #debug(self::RB_S);
        // Supprime le 1er élément, pas utilisé (nom de l'action)
        //array_shift($allowed_roles);

        # Makes so "Administrateur" role is allowed to do any action
        array_push($allowed_roles, "Administrateur"); 
        if (in_array("*", $allowed_roles)) return true;
        else {
            $role = $user->get_role();
            if ($role) return (in_array($role->nom, $allowed_roles));
                #return (in_array($user->get_role()->nom, $allowed_roles));
            /*
            else
                return false;
            */
        }

        # Accès refusé par défaut
        return false;
    }
    


    #
    # Autorisations C-R-U-D
    #

    // (EP) Autorisation par défaut pour l'action "index" (Read all)
    public function canIndex(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canIndex_allowed_roles);
        #return $this->allowed_by_role($user, $allowed_roles);
    }
    
    // (EP) Autorisation par défaut pour l'action "view" (Read 1)
    public function canView(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canView_allowed_roles);
    }

    // (EP) Autorisation par défaut pour l'action "add" (Create)
    public function canAdd(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canAdd_allowed_roles);
    }

    // (EP) Autorisation par défaut pour l'action "edit" (Update)
    public function canEdit(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canEdit_allowed_roles);
    }

    // (EP) Autorisation par défaut pour l'action "delete" (Delete)
    public function canDelete(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canDelete_allowed_roles);
    }


    #
    # Autorisations AUTRES (find)
    #

    // (EP) Autorisation par défaut pour l'action "search"
    public function canSearch(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canSearch_allowed_roles);
    }
    
}
