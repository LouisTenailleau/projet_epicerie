<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * RolesFixture
 */
class RolesFixture extends TestFixture
{
    //public $connection = 'test';
    
    //public $import = ['table' => 'Roles'];
    public $records = [
        [
            'id' => 1, 
            'nom' => 'Administrateur',
            'equipe_id' => 1,
            'description' =>'',
        ],
        [
            'id' => 2, 
            'nom' => 'Président',
            'equipe_id' => 1,
            'description' => NULL,
        ],
        [
            'id' => 3, 
            'nom' => 'Trésorier',
            'equipe_id' => 1,
            'description' => NULL,
        ],
        [
            'id' => 4, 
            'nom' => 'Secrétaire (bureau)',
            'equipe_id' => 1,
            'description' => NULL,
        ],
        [
            'id' => 5, 
            'nom' => 'Magasinier',
            'equipe_id' => 2,
            'description' => NULL,
        ],
        [
            'id' => 6, 
            'nom' => 'Responsable logistique',
            'equipe_id' => 3,
            'description' => NULL,
        ],
        [
            'id' => 7, 
            'nom' => 'Bénéficiaires Resp',
            'equipe_id' => 4,
            'description' => NULL,
        ],
        [
            'id' => 8, 
            'nom' => 'C.I.S.P.',
            'equipe_id' => 4,
            'description' => NULL,
        ],
        [
            'id' => 9, 
            'nom' => 'A.S',
            'equipe_id' => 4,
            'description' => NULL,
        ],
        [
            'id' => 10,
            'nom' => 'Inscription D.A.',
            'equipe_id' => 4,
            'description' => NULL
        ],
        [
            'id' => 11,
            'nom' => 'Contrats, carte, frais de dossier',
            'equipe_id' => 4,
            'description' => NULL
        ],
        [
            'id' => 12,
            'nom' => 'Secrétaire (épicerie)',
            'equipe_id' => 4,
            'description' => NULL
        ],
        [
            'id' => 13,
            'nom' => 'Accueil',
            'equipe_id' => 4,
            'description' => NULL
        ],
        [
            'id' => 14,
            'nom' => 'Insertion/Ecoute',
            'equipe_id' => 4,
            'description' => NULL
        ],
        [
            'id' => 15,
            'nom' => 'Caisse',
            'equipe_id' => 4,
            'description' => NULL
        ],
        [
            'id' => 16,
            'nom' => 'Préparateur (colis)',
            'equipe_id' => 4,
            'description' => NULL
        ],
        [
            'id' => 17,
            'nom' => 'Vendeur (achats)',
            'equipe_id' => 4,
            'description' => NULL
        ],
        [
            'id' => 18,
            'nom' => 'Service Civique',
            'equipe_id' => 4,
            'description' => NULL
        ],
        [
            'id' => 19,
            'nom' => 'Solidaribus Resp.',
            'equipe_id' => 5,
            'description' => NULL
        ],
        [
            'id' => 20,
            'nom' => 'Solidaribus',
            'equipe_id' => 5,
            'description' => NULL
        ],
        [
            'id' => 21,
            'nom' => 'Kokeliko Resp.',
            'equipe_id' => 6,
            'description' => NULL
        ],
        [
            'id' => 22,
            'nom' => 'Café Logos Resp.',
            'equipe_id' => 7,
            'description' => NULL
        ],
        [
            'id' => 23,
            'nom' => 'Resto-Rue / Distribution / Resp.',
            'equipe_id' => 9,
            'description' => NULL
        ],
        [
            'id' => 24,
            'nom' => 'Resto-Rue / Distribution / Equipe A / Resp.',
            'equipe_id' => 10,
            'description' => NULL
        ],
        [
            'id' => 25,
            'nom' => 'Resto-Rue / Distribution / Equipe A',
            'equipe_id' => 10,
            'description' => NULL
        ],
        [
            'id' => 26,
            'nom' => 'Resto-Rue / Distribution / Equipe B / Resp.',
            'equipe_id' => 11,
            'description' => NULL
        ],
        [
            'id' => 27,
            'nom' => 'Resto-Rue / Distribution / Equipe B',
            'equipe_id' => 11,
            'description' => NULL
        ],
        [
            'id' => 28,
            'nom' => 'Resto-Rue / Cuisine / Resp.',
            'equipe_id' => 12,
            'description' => NULL
        ],
        [
            'id' => 29,
            'nom' => 'Resto-Rue / Cuisine / Equipe A / Resp.',
            'equipe_id' => 13,
            'description' => NULL
        ],
        [
            'id' => 30,
            'nom' => 'Resto-Rue / Cuisine / Equipe A',
            'equipe_id' => 13,
            'description' => NULL
        ],
        [
            'id' => 31,
            'nom' => 'Resto-Rue / Cuisine / Equipe B / Resp.',
            'equipe_id' => 14,
            'description' => NULL
        ],
        [
            'id' => 32,
            'nom' => 'Resto-Rue / Cuisine / Equipe B',
            'equipe_id' => 14,
            'description' => NULL
        ],
    ];
}
