<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EpicerieVisitesFixture
 */
class EpicerieVisitesFixture extends TestFixture
{
    //public $import = ['model' => 'EpicerieVisites'];
    public $records = [
        [
            'contrat_id' => 1,
            'planning_permanence_date' => '2022-04-26',
            'presence' => 1,
            'poids_sec' => 1.5,
            'poids_frais' => 1.5,
            'lait' => 1.5,
            'total_achats' => 1.5,
            'prix_total' => 1.5,
            'paiement' => 1.5,
            'espece' => 1,
            'dette' => 1.5,
            'observation' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
            'rectification_achats' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
            'utilisateur_id' => 1,
            'transaction_id' => 1,
        ],
    ];
}
