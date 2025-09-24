<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ContratsFixture
 */
class ContratsFixture extends TestFixture
{
    //public $import = ['table' => 'Contrats'];
    public $records = [
        [
            'id' => 1,
            'date_debut' => '2022-04-26',
            'duree' => 1,
            'date_fin' => '2022-04-26',
            'permanence_id' => 1,
            'famille_id' => 1,
            'recurrence' => 1,
            'transaction_id' => 1,
            'horaire_id' => 1,
            //'frais_paye' => 1,
            'planning_permanence_date' => '2022-04-26',
            'changement_horaire_id' => 1,
            'observation' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
        ],
    ];
}
