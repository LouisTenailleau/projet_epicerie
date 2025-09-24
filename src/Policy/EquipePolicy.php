<?php
declare(strict_types=1);

namespace App\Policy;

use Authorization\IdentityInterface;

class EquipePolicy extends GlobalPolicy
{

    public array $canIndex_allowed_roles = ['Voir la liste',
        '*',
    ];
    public array $canView_allowed_roles = ['Voir le détail',
        '*',
    ];
    public array $canAdd_allowed_roles = ['Ajouter',
        ...parent::RB_S_P,
        "Secrétaire Bénévoles",        
        #"Bénéficiaires Resp", "Président", "Secrétaire",

    ];
    public array $canEdit_allowed_roles = ['Editer',
        ...parent::RB_S_P,
        "Secrétaire Bénévoles",        
    ];
    public array $canDelete_allowed_roles = ['Supprimer',
        ...parent::RB_S_P,
        "Secrétaire Bénévoles",        
    ];


    #
    # Autorisations C-R-U-D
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

    // idem canAdd
    public function canEdit(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canAdd_allowed_roles);
    }

    // idem canAdd
    public function canDelete(IdentityInterface $user, $object) : bool
    {
        return $this->allowed_by_role($user, $this->canAdd_allowed_roles);
    }
}
