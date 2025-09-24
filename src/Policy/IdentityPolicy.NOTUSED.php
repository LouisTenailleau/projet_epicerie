<?php
declare(strict_types=1);

namespace App\Policy;

use Authorization\IdentityInterface;

class IdentityPolicy extends GlobalPolicy
{
    public function canAccess(IdentityInterface $user, $object) : bool
    {
        #debug($object);
        $allowed_roles = [
            "*",
        ];
        return $this->allowed_by_role($user, $allowed_roles);
    }
}
