<?php

#
# GESTION DES DROITS SUR LES BÉNÉVOLES
#

declare(strict_types=1);

namespace App\Policy;

use Authorization\IdentityInterface;
use Authorization\Policy\Result;

use Authorization\Policy\BeforePolicyInterface;
use PhpParser\Node\Stmt\Return_;

class UtilisateurPolicy extends GlobalPolicy implements BeforePolicyInterface
{

    public function before($user, $resource, $action)
    {
        if ($user->getOriginalData()->is_admin) {
            return true;
        }
        // fall through
    }
    
    public array $canLogin_allowed_roles = ['Login',
        '*',
    ];
    public array $canLogout_allowed_roles = ['Logout',
        '*',
    ];
    public array $canAccess_allowed_roles = ['Accès au menu Bénévoles',
        '*',
    ];
    public array $canIndex_allowed_roles = ['Liste bénévoles',
        '*',
    ];
    public array $canView_allowed_roles = ['Lister les bénévoles', '*',];
    public array $canAdd_allowed_roles = ['Ajouter un bénévole',
        ...parent::RB_S_P,
        "Secrétaire Bénévoles",
    ];
    public array $canEdit_allowed_roles = ['Editer un bénévole',
        ...parent::RB_S_P,
        "Secrétaire Bénévoles",
    ];
    public array $canEditSelf_allowed_roles = ['Editer sa propre fiche',
        "*",
    ];
    public array $canDelete_allowed_roles = ['Supprimer un bénévole',
        ...parent::RB_S_P,
        "Secrétaire Bénévoles",
    ];
    public array $canRoles_allowed_roles = ['Roles',
        ...parent::RB_S_P,
        "Secrétaire Bénévoles",
    ];
    public array $canEditRoles_allowed_roles = ['Editer les Roles',
        ...parent::RB_S_P,
        "Secrétaire Bénévoles",
    ];
    public array $canRoles_edit_allowed_roles = ['Editer les Roles',
        ...parent::RB_S_P,
        "Secrétaire Bénévoles",
    ];
    public array $canRoles_add_allowed_roles = ['Ajouter des Roles',
        ...parent::RB_S_P,
        "Secrétaire Bénévoles",
    ];
    public array $canRoles_delete_allowed_roles = ['Supprimer des Roles',
        ...parent::RB_S_P,
        "Secrétaire Bénévoles",
        "Logistique Resp",
    ];
    public array $canChangeRole_allowed_roles = ['Changer son propre Role',
        '*',
    ];

    
    #TODO: move tout ça dans EpicerieVisitePolicy !!! (rien à faire ici)

    public array $canSeeAchat_allowed_roles = ['Voir les achats',
        "Préparateur", "Accueil", "Vendeur", "Caissier", "Bénéficiaires Resp",
    ];
    public array $canPlanningAnnuel_allowed_roles = ['Voir le planning',
        '*'
    ];
    public array $canConfigurationPlanning_allowed_roles = ['Configurer le planning',
        ...parent::RB_S,
        "Secrétaire Epicerie",
    ];
    public array $canTotalCaisse_allowed_roles = ['Voir le total caisse',
        ...parent::RB,
    ];
    public array $canStatistiques_allowed_roles = ['Voir les stats',
        ...parent::RB_P,
    ];
    public array $canSeeConfig_allowed_roles = ['Voir la config',
        ...parent::RB_S_P,
        "Secrétaire Epicerie",
    ];
    public array $canSeeRapport_allowed_roles = ['Voir un rapport',
        ...parent::RB_S_P,
        "Secrétaire Epicerie",
    ];
    public array $canSeeRapports_allowed_roles = ['Voir les rapports',
        ...parent::RB_P,
        #"Bénéficiaires Resp","Président",
        "Trésorier",
    ];
    public array $canIndexRapports_allowed_roles = ['Voir la liste des rapports',
        ...parent::RB_P,
        "Trésorier",
    ];
    public array $canEditPermanencesVendeursConfig_allowed_roles = ['Définir la liste des vendeurs pour une permanence',
        ...parent::RB,
    ];
    


    #
    # LOGIN/LOGOUT
    #

    # ATTENTION : Action particulière - ce n'est pas qq d'autre qui la fait mais le concerné lui-même
    # Ce n'est pas "can login UN benevole quelconque" mais "can login SELF"
    # C'est meme une action SANS authentification, le user n'existe pas encore, il existera APRÈS le login
    # C'est juste une action PUBLIQUE accessible à tout le monde...
    # En fait, on devrait renommer cette fonction canLoginSelf()
    # cf action canEditSelf() plus bas
    # TODO:
    #public function canLoginSelf(IdentityInterface $user=null, $object)
    public function canLogin(IdentityInterface $user=null, $object) : bool 
    {
        #$allowed_roles = ["*"];
        #return $this->allowed_by_role($user, $allowed_roles);
        return $this->allowed_by_role($user, $this->canLogin_allowed_roles);
    }
    # Meme remarque que pour canLogin ci-dessus
    # TODO:
    #public function canLogoutSelf(IdentityInterface $user, $object)
    public function canLogout(IdentityInterface $user, $object) : bool 
    {
        # cf action canEditSelf() plus bas
        #return $user->id == $object->id;
        #$allowed_roles = ["*"];
        return $this->allowed_by_role($user, $this->canLogout_allowed_roles);
    }

    # Qui a accès au menu Bénévoles ?
    public function canAccess(IdentityInterface $user, $object) : bool 
    {
        return $this->allowed_by_role($user, $this->canAccess_allowed_roles);
    }


    #
    # CRUD Bénévole
    #

    public function canIndex(IdentityInterface $user, $object) : bool 
    {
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

    public function canEditSelf(IdentityInterface $user, $object) : bool {
        #return $user->id == $object->id;
        return 
            $this->allowed_by_role($user, $this->canEditSelf_allowed_roles) 
            && 
            $user->id == $object->id;
    }    

    public function canDelete(IdentityInterface $user, $object) : bool 
    {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        #return $this->allowed_by_role($user, $this->canDelete_allowed_roles);
        return $this->allowed_by_role($user, $this->$allowed_users);
        /*
        return $this->allowed_by_role($user, [
            ...parent::RB_S_P,
            "Secrétaire Bénévoles",
        ]);
        */
    }

    #
    # ROLES
    #
    
    public function canRoles(IdentityInterface $user, $object) : bool {
        #return $this->allowed_by_role($user, $this->canDelete_allowed_roles);
        # __METHOD__ => "App\Policy\UtilisateurPolicy::canRoles"
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }

    # TODO: actions redondantes ???
    public function canEditRoles(IdentityInterface $user, $object) : bool 
    {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }

    public function canRoles_edit(IdentityInterface $user, $object) : bool {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }

    public function canRoles_add(IdentityInterface $user, $object) : bool {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }

    # TODO: renommer en canChangeRoleSelf
    public function canChangeRole(IdentityInterface $user, $object) : bool {
        return true;
    }

    public function canRoles_delete(IdentityInterface $user, $object) : bool {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
        #$allowed_roles = ["Président", "Secrétaire", "Bénéficiaires Resp" , "Logistique Resp"];
        #return $this->allowed_by_role($user, $allowed_roles);
        /*
        return $this->allowed_by_role($user, [
            ...parent::RB_S_P,
            "Logistique Resp",
            "Secrétaire Bénévoles",
        ]);        
        */
    }


    #
    # Actions sur l'EPICERIE
    #

    public function canSeeAchat(IdentityInterface $user, $object) : bool 
    {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }

    public function canPlanningAnnuel(IdentityInterface $user, $object) : bool 
    {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }
    
    # TODO: à virer car déjà fait dans PlanningPermanencePolicy
    public function canConfigurationPlanning(IdentityInterface $user, $object) : bool 
    {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }
    
    public function canTotalCaisse(IdentityInterface $user, $object) : bool 
    {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }


    #
    # Rapports & Statistiques
    #

    public function canStatistiques(IdentityInterface $user, $object) : bool 
    {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }
    
    public function canSeeConfig(IdentityInterface $user, $object) : bool  {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }
    
    # TODO: redondance ?
    public function canSeeRapport(IdentityInterface $user, $object) : bool 
    {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }    
    
    public function canSeeRapports(IdentityInterface $user){
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }

    public function canIndexRapports(IdentityInterface $user, $object) : bool 
    {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }

    #
    # Configuration
    #

    public function canEditPermanencesVendeursConfig(IdentityInterface $user, $object) : bool 
    {
        $allowed_users = __FUNCTION__ . "_allowed_roles";
        return $this->allowed_by_role($user, $this->$allowed_users);
    }

}
