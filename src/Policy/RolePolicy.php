<?php
declare(strict_types=1);

namespace App\Policy;

use Authorization\IdentityInterface;

class RolePolicy extends GlobalPolicy
{

    #private $ADMIN = ["Bénéficiaires Resp", "Président", "Secrétaire",];


    #
    # Autorisations C-R-U-D
    #

    public function canIndex(IdentityInterface $user, $object) : bool 
    {
        $allowed_roles = [
            "*",
        ];
        return $this->allowed_by_role($user, $allowed_roles);
    }

    public function canView(IdentityInterface $user, $object) : bool 
    {
        #return $this->allowed_by_role($user, parent::RB_S_P);
        #return $this->allowed_by_role($user, $this->ADMIN);
        return $this->allowed_by_role($user, [
            ...parent::RB_S_P,
            "Secrétaire Bénévoles",
        ]);        
    }

    public function canAdd(IdentityInterface $user, $object) : bool 
    {
        #return $this->allowed_by_role($user, parent::RB_S_P);
        return $this->allowed_by_role($user, [
            ...parent::RB_S_P,
            "Secrétaire Bénévoles",
        ]);        
    }

    public function canEdit(IdentityInterface $user, $object) : bool 
    {
        return $this->allowed_by_role($user, [
            ...parent::RB_S_P,
            "Secrétaire Bénévoles",
        ]);        
    }

    public function canDelete(IdentityInterface $user, $object) : bool 
    {
        return $this->allowed_by_role($user, [
            ...parent::RB_S_P,
            "Secrétaire Bénévoles",
        ]);        
    }

}
