<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Horaire Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $heure_debut
 * @property \Cake\I18n\FrozenTime $heure_fin
 *
 * @property \App\Model\Entity\Contrat[] $contrats
 */
class Horaire extends Entity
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
        'heure_debut' => true,
        'heure_fin' => true,
        'contrats' => true,
    ];
}
