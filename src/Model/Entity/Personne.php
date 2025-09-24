<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Personne Entity
 *
 * @property int $id
 * @property string|null $nom
 * @property string|null $prenom
 * @property string $sexe
 * @property \Cake\I18n\FrozenDate|null $date_naissance
 * @property int $famille_id
 * @property int $lien_id
 * @property string|null $statut
 * @property string|null $num_portable
 * @property string|null $adresse_mail
 *
 * @property \App\Model\Entity\Famille $famille
 * @property \App\Model\Entity\Lien $lien
 * @property \App\Model\Entity\Contrat $contrat
 */
class Personne extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected $_accessible = [
        '*' => true,
        'id' => false
        /*
        'nom' => true,
        'prenom' => true,
        'sexe' => true,
        'date_naissance' => true,
        'famille_id' => true,
        'lien_id' => true,
        'statut' => true,
        'num_portable' => true,
        'adresse_mail' => true,
        'famille' => true,
        'lien' => true,
        'contrat' => true,
        */
    ];
}
