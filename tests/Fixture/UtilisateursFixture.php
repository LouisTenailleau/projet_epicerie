<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * UtilisateursFixture
 */
class UtilisateursFixture extends TestFixture
{

    //public $connection = 'test';
    
    //public $import = ['table' => 'Utilisateurs'];
    public $records = [
        [
            // President
            'id' => 1,
            'email' => 'pres@role.fr', 
            'nom' => 'Ident', 
            'prenom' => 'Pres', 
            'password' => '$2y$10$jHG23AUhPj5I7X19YzEkp.nEw/BL3VjP8GxuFGrapqqYAdxkfTCKG', 
            'role_id' => 2,
            'created' => '2022-04-15 16:38:46', 
            'modified' => '2022-04-15 17:38:46', 
            'date_entree' => '2022-04-15', 
            'can_connect' => 1,
        ],
        [
            // Tresorier
            'id' => 2,
            'email' => 'tres@role.fr',
            'nom' => 'Orier',
            'prenom' => 'Tres',
            'password' => '$2y$10$jHG23AUhPj5I7X19YzEkp.nEw/BL3VjP8GxuFGrapqqYAdxkfTCKG',
            'role_id' => 3,
            'created' => '2022-04-15 16:38:46',
            'modified' => '2022-04-15 17:38:46',
            'date_entree' => '2022-04-15',
            'can_connect' => 0,
        ],
        [
            'id' => 3,
            'email' => 'secr@role.fr',
            'nom' => 'Etaire',
            'prenom' => 'Secr',
            'password' => '$2y$10$jHG23AUhPj5I7X19YzEkp.nEw/BL3VjP8GxuFGrapqqYAdxkfTCKG',
            'role_id' => 4,
            'created' => '2022-04-15 16:38:46',
            'modified' => '2022-04-15 17:38:46',
            'date_entree' => '2022-04-15',
            'can_connect' => 0,
        ],
        [
            'id' => 4,
            'email' => 'resp_benef@role.fr',
            'nom' => 'Benef',
            'prenom' => 'Resp',
            'password' => '$2y$10$jHG23AUhPj5I7X19YzEkp.nEw/BL3VjP8GxuFGrapqqYAdxkfTCKG',
            'role_id' => 7,
            'created' => '2022-04-15 16:38:46',
            'modified' => '2022-04-15 17:38:46',
            'date_entree' => '2022-04-15',
            'can_connect' => 0,
        ],
        [
            'id' => 5,
            'email' => 'mag@role.fr',
            'nom' => 'Inier',
            'prenom' => 'Magas',
            'password' => '$2y$10$jHG23AUhPj5I7X19YzEkp.nEw/BL3VjP8GxuFGrapqqYAdxkfTCKG',
            'role_id' => 2,
            'created' => '2022-04-15 16:38:46',
            'modified' => '2022-04-15 17:38:46',
            'date_entree' => '2022-04-15',
            'can_connect' => 0,
        ],
        [
            'id' => 6,
            'email' => 'cisp@role.fr',
            'nom' => 'SP',
            'prenom' => 'CI',
            'password' => '$2y$10$jHG23AUhPj5I7X19YzEkp.nEw/BL3VjP8GxuFGrapqqYAdxkfTCKG',
            'role_id' => 8,
            'created' => '2022-04-15 16:38:46',
            'modified' => '2022-04-15 17:38:46',
            'date_entree' => '2020-04-15',  
            'date_sortie' => '2021-04-25',              
            'can_connect' => 0,
        ],
        [
            'id' => 7,
            'email' => 'vend@role.fr',
            'nom' => 'Eur',
            'prenom' => 'Vend',
            'password' => '$2y$10$jHG23AUhPj5I7X19YzEkp.nEw/BL3VjP8GxuFGrapqqYAdxkfTCKG',
            'role_id' => 17,                
            'created' => '2022-04-15 16:38:46',
            'modified' => '2022-04-15 17:38:46',
            'date_entree' => '2022-04-15',
            'can_connect' => 0,
        ],
        [
            'id' => 8,
            'email' => 'prep@role.fr',
            'nom' => 'Ateur',
            'prenom' => 'Prepar',
            'password' => '$2y$10$jHG23AUhPj5I7X19YzEkp.nEw/BL3VjP8GxuFGrapqqYAdxkfTCKG',
            'role_id' => 16,
            'created' => '2022-04-15 16:38:46',
            'modified' => '2022-04-15 17:38:46',
            'date_entree' => '2022-04-15',
            'can_connect' => 0,
        ],
        [
            'id' => 9,
            'email' => 'caiss@role.fr',
            'nom' => 'Ier',
            'prenom' => 'Caiss',
            'password' => '$2y$10$jHG23AUhPj5I7X19YzEkp.nEw/BL3VjP8GxuFGrapqqYAdxkfTCKG',
            'role_id' => 15,
            'created' => '2022-04-15 16:38:46',
            'modified' => '2022-04-15 17:38:46',
            'date_entree' => '2022-04-15',
            'can_connect' => 0,
        ],
        [
            'id' => 10,
            'email' => 'acc@role.fr',
            'nom' => 'Ueil',
            'prenom' => 'Acc',
            'password' => '$2y$10$jHG23AUhPj5I7X19YzEkp.nEw/BL3VjP8GxuFGrapqqYAdxkfTCKG',
            'role_id' => 13,
            'created' => '2022-04-15 16:38:46',
            'modified' => '2022-04-15 17:38:46',
            'date_entree' => '2022-04-15',
            'can_connect' => 0,
        ],
        [
            'id' => 11,
            'email' => 'admin@admin.default',
            'nom' => 'Admin',
            'prenom' => 'Istrateur',
            'password' => '$2y$10$Y9BD8qDGh3x/QUVxKqK1WeiTYUvkv3DTLhmJW5HDvOjkNFZArE0Ra',
            'role_id' => 1,
            'telephone' => '0102030405',
            'created' => '2022-04-25 20:16:47',
            'modified' => '2022-04-25 20:16:47',
            'date_entree' => NULL,
            'can_connect' => 1,
        ],
        [
            'id' =>12,
            'email' => 'louis.tnlsvt@gmail.com',
            'nom' => 'Louis',
            'prenom' => 'P\'tit',
            'password' => '$2y$10$twBR4oWO7q1xu/S/WEI2J.hz8H2ZnRIoRf/TYajVjDoE0NiXQVNx2',
            'role_id' => 1,
            'telephone' => '0623685560',
            'date_naissance' => '2002-09-06',
            'adresse' => '465, cote de gasc',
            'code_postal' => '81170',
            'ville' => 'Les Cabannes', 
            'created' => '2022-04-25 20:17:30',
            'modified' => '2022-04-25 20:17:30',
            'date_entree' => '2021-04-25',
            'date_sortie' => '2022-04-25',
            'can_connect' => 1,
        ]
];
}
