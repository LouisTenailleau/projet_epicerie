<?php
declare(strict_types=1);

namespace App\Policy;

use Authorization\IdentityInterface;

class MessagePolicy extends GlobalPolicy
{
    #public $RB_S_P = ["Bénéficiaires Resp", "Président", "Secrétaire",];

    #
    # Autorisations C-R-U-D
    #
        
    public function canIndex(IdentityInterface $user, $object) : bool 
    {
        return $this->allowed_by_role($user, [
            ...parent::RB_S_P,
            "Secrétaire Bénévoles",
        ]);
        #return $this->allowed_by_role($user, parent::RB_S_P);
        #return $this->allowed_by_role($user, $this->RB_S_P);
        /*
        $allowed_roles = [
            "Bénéficiaires Resp", "Président", "Secrétaire",
        ];
        $allowed_roles = $this->RB_S_P;
        return $this->allowed_by_role($user, $allowed_roles);
        */
    }

    public function canEdit(IdentityInterface $user, $object) : bool 
    {
        return $this->allowed_by_role($user, [
            ...parent::RB_S_P,
            "Secrétaire Bénévoles",
        ]);
    }

    public function canViewPrivateMessage(IdentityInterface $user, $object) : bool 
    {
        return $this->allowed_by_role($user, [
            ...parent::RB_S_P,
            "Secrétaire Bénévoles",
        ]);
    }

}