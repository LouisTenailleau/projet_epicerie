<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Table\PagesTable;
use Authorization\IdentityInterface;

/**
 * Pages policy
 */
class PagesTablePolicy
{
    public function canDisplay(IdentityInterface $user) : bool 
    {
        return true;
    }
}
