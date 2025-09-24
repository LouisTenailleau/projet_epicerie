<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EquipesFixture
 */
class EquipesFixture extends TestFixture
{
    //public $import = ['table' => 'Equipes'];
    public $records = [
        [
            'id' => 1,
            'parent_id' => NULL,
            'nom' => 'Gouvernance (bureau)',
        ],
        [
            'id' => 2,
            'parent_id' => NULL,
            'nom' => 'Achats (appro général)',
        ],
        [
            'id' => 3,
            'parent_id' => NULL,
            'nom' => 'Logistique générale',
        ],
        [
            'id' => 4,
            'parent_id' => NULL,
            'nom' => 'Épicerie Graine2Vie',
        ],
        [
            'id' => 5,
            'parent_id' => NULL,
            'nom' => 'Solidaribus (Logistique & Maraude)',
        ],
        [
            'id' => 6,
            'parent_id' => NULL,
            'nom' => 'Chorale KoKeLiKo',
        ],
        [
            'id' => 7,
            'parent_id' => NULL,
            'nom' => 'Café-Logos',
        ],
        [
            'id' => 8,
            'parent_id' => NULL,
            'nom' => 'Resto-Rue',
        ],
        [
            'id' => 9,
            'parent_id' => 8,
            'nom' => 'Resto-Rue / Distribution',
        ],
        [
            'id' => 10,
            'parent_id' => 9,
            'nom' => 'Resto-Rue / Distribution / Equipe A',
        ],
        [
            'id' => 11,
            'parent_id' => 9,
            'nom' => 'Resto-Rue / Distribution / Equipe B',
        ],
        [
            'id' => 12,
            'parent_id' => 8,
            'nom' => 'Resto-Rue / Cuisine',
        ],
        [
            'id' => 13,
            'parent_id' => 12,
            'nom' => 'Resto-Rue / Cuisine / Equipe A',
        ],
        [
            'id' => 14,
            'parent_id' => 12,
            'nom' => 'Resto-Rue / Cuisine / Equipe B',
        ]
    ];
}
