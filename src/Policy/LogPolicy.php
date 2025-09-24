<?php
declare(strict_types=1);

namespace App\Policy;

use Authorization\IdentityInterface;

class LogPolicy extends GlobalPolicy
{

    #
    # Autorisations C-R-U-D (R only)
    #

    public function canIndex(IdentityInterface $user, $object) : bool {
        $allowed_roles = parent::RB_P;
        /*
        [
            "Bénéficiaires Resp", "Président"
        ];
        */
        return $this->allowed_by_role($user, $allowed_roles);
    }

    public function canChangelog(IdentityInterface $user, $object) : bool {
        $allowed_roles = parent::RB_P;
        return $this->allowed_by_role($user, $allowed_roles);
    }

}
