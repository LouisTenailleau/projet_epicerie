<?php

declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\RendezvousCreneau;
use Authorization\IdentityInterface;

/**
 * RendezvousCreneau policy
 */
class RendezvousCreneauPolicy extends GlobalPolicy
{
    public array $rendezvous_allowed_roles = [
        'Voir détail',
        ...parent::RB_S_P,
        "A.S.",
    ];

    public function canIndex(IdentityInterface $user, $object): bool
    {
        return $this->allowed_by_role($user, $this->rendezvous_allowed_roles);
    }
    
    public function canUpdate_creneaux_hebdo(IdentityInterface $user, $object): bool
    {
        return $this->allowed_by_role($user, $this->rendezvous_allowed_roles);
    }
}