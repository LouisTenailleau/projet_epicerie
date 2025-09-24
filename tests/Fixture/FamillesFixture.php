<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FamillesFixture
 */
class FamillesFixture extends TestFixture
{
    //public $import = ['table' => 'Familles'];
    public $records = [
        [
            'id' => 1,
            'adresse' => 'Lorem ipsum dolor sit amet',
            'complement_adresse' => 'Lorem ipsum dolor sit amet',
            'quartier' => 'Lorem ipsum dolor sit amet',
            'politique_ville' => 1,
            'code_postal' => '',
            'ville' => 'Lorem ipsum dolor sit amet',
            'oriente_par' => 'Lorem ipsum dolor sit amet',
            'vu_cisp' => 1,
            'observation' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
        ],
    ];
}
