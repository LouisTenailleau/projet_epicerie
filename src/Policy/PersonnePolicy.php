<?php
declare(strict_types=1);

namespace App\Policy;

use Authorization\IdentityInterface;

#
# Policy sur les Bénéficiaires individuels (personnes d'une famille)
#

class PersonnePolicy extends GlobalPolicy
{

    public array $canAddInPopup_allowed_roles = ['Ajouter',
        ...parent::RB_S,
        "Secrétaire Epicerie",
        "A.S.",
    ];
    public array $canEditInPopup_allowed_roles = ['Modifier',
        ...parent::RB_S,
        "Secrétaire Epicerie",
        "A.S.",
    ];
    public array $canDeleteMember_allowed_roles = ['Supprimer',
        ...parent::RB_S,
        "Secrétaire Epicerie",
        "A.S.",
    ];

    #
    # Autorisations C-R-U-D
    #

    public function canAddInPopup(IdentityInterface $user, $object) : bool 
    {
        return $this->allowed_by_role($user, $this->canAddInPopup_allowed_roles);
        /*
        #$allowed_roles = parent::RB_S_P;
        $allowed_roles = [
            ...parent::RB_S,
            "A.S.",
        ];
        [
            "Président", "Secrétaire", "Bénéficiaires Resp" 
        ];
        return $this->allowed_by_role($user, $allowed_roles);
        */
    }

    public function canEditInPopup(IdentityInterface $user, $object) : bool 
    {
        return $this->allowed_by_role($user, $this->canEditInPopup_allowed_roles);
    }

    #public function candeleteMember(IdentityInterface $user, $object) : bool 
    public function canDeleteMember(IdentityInterface $user, $object) : bool 
    {
        return $this->allowed_by_role($user, $this->canDeleteMember_allowed_roles);
    }

}
