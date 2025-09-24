<?php

declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\RendezvousFoyer;
use Authorization\IdentityInterface;

/**
 * RendezvousFoyer policy
 */
class RendezvousFoyerPolicy extends GlobalPolicy
{
    public array $rendezvous_allowed_roles = [
        'Gestion rendezvous',
        ...parent::RB_S_P,
        "A.S.",
    ];

    public function canIndex(IdentityInterface $user, $object): bool
    {
        return $this->allowed_by_role($user, $this->rendezvous_allowed_roles);
    }

    public function canView(IdentityInterface $user, $object): bool
    {
        return $this->allowed_by_role($user, $this->rendezvous_allowed_roles);
    }

    public function canDelete(IdentityInterface $user, $object): bool
    {
        return $this->allowed_by_role($user, $this->rendezvous_allowed_roles);
    }

    public function canUpdate_status(IdentityInterface $user, $object): bool
    {
        return $this->allowed_by_role($user, $this->rendezvous_allowed_roles);
    }

    public function canListe_noire_delete(IdentityInterface $user, $object): bool
    {
        return $this->allowed_by_role($user, $this->rendezvous_allowed_roles);
    }
    public function canListe_noire_add(IdentityInterface $user, $object): bool
    {
        return $this->allowed_by_role($user, $this->rendezvous_allowed_roles);
    }
}
