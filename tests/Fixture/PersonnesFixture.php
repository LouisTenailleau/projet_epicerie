<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PersonnesFixture
 */
class PersonnesFixture extends TestFixture
{
    //public $import = ['table' => 'Personnes'];
    public $records = [
        [
            'id' => 1,
            'nom' => 'Lorem ipsum dolor sit amet',
            'prenom' => 'Lorem ipsum dolor sit amet',
            'sexe' => '',
            'date_naissance' => '2022-04-26',
            'famille_id' => 1,
            'lien_id' => 1,
            //'statut' => 'Lorem ipsum dolor sit amet',
            'num_portable' => 'Lorem ipsum d',
            'adresse_mail' => 'Lorem ipsum dolor sit amet',
        ],
    ];
}
