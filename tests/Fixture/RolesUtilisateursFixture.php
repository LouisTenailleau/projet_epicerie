<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * RolesUtilisateursFixture
 */
class RolesUtilisateursFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'utilisateur_id' => 1,
                'role_id' => 1,
            ],
        ];
        parent::init();
    }
}
