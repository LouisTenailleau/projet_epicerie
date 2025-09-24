<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * HorairesFixture
 */
class HorairesFixture extends TestFixture
{
    //public $import = ['table' => 'Horaires'];

    public $records = [
        [
            'id' => 1,
            'heure_debut' => '07:52:44',
            'heure_fin' => '07:52:44',
        ]
    ];
}
