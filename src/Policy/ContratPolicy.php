<?php
declare(strict_types=1);

namespace App\Policy;

use Authorization\IdentityInterface;

class ContratPolicy extends GlobalPolicy
{

    public $canAddInPopup_allowed_roles = ['Ajouter',
        ...parent::RB_S,
        "Secrétaire Epicerie",
        #"Secrétaire", "Bénéficiaires Resp",
    ];
    public $canEditInPopup_allowed_roles = ['Editer',
        ...parent::RB_S,
        #"Secrétaire", "Bénéficiaires Resp", 
        "Secrétaire Epicerie",
        "Contrats", 
        "A.S.",
    ];
    public $canDeleteContract_allowed_roles = ['Supprimer',
        ...parent::RB,
        #"Bénéficiaires Resp",
    ];
    public $canGetDateFin_allowed_roles = ['Voir les données de fin',
        ...parent::RB_S,
        #"Secrétaire", "Bénéficiaires Resp",
        "Secrétaire Epicerie",
    ];




    #
    # Autorisations C-R-U-D
    #
        
    public function canAddInPopup(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canAddInPopup_allowed_roles);
    }

    public function canEditInPopup(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canEditInPopup_allowed_roles);
    }

    public function canDeleteContract(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canDeleteContract_allowed_roles);
    }

    
    #
    # AUTRES Autorisations
    #

    public function canGetDateFin(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canGetDateFin_allowed_roles);
    }
}
