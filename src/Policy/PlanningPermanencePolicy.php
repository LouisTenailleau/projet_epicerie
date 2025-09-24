<?php
declare(strict_types=1);

namespace App\Policy;

use Authorization\IdentityInterface;

class PlanningPermanencePolicy extends GlobalPolicy
{
    public array $canIndex_allowed_roles = [
        'Voir liste',

        ...parent::RB_S_P,
        "Secrétaire Epicerie",

        #"Bénéficiaires Resp",
        #"Président", 
        #"Secrétaire", 
        "Trésorier", 
        "Caisse",
        "Vendeur",
        "Accueil"
    ];


    #
    # Autorisations C-R-U-D
    #

    public function canIndex(IdentityInterface $user, $object) : bool 
    {
        return $this->allowed_by_role($user, $this->canIndex_allowed_roles);
        #return $this->allowed_by_role($user, $allowed_roles);
    }

    public function canAddConges(IdentityInterface $user, $object) : bool 
    {
        $allowed_roles = parent::RB_P;
        # ["Président", "Bénéficiaires Resp"];
        return $this->allowed_by_role($user, $allowed_roles);
    }

    public function canDeleteConges(IdentityInterface $user, $object) : bool 
    {
        $allowed_roles = parent::RB_P;
        # ["Président", "Bénéficiaires Resp"];
        return $this->allowed_by_role($user, $allowed_roles);
    }


    #
    # Autorisations AUTRES
    #

    public function canConfig(IdentityInterface $user, $object) : bool 
    {
        $allowed_roles = parent::RB_P;
        # ["Président", "Bénéficiaires Resp"];
        return $this->allowed_by_role($user, $allowed_roles);
    }

}
