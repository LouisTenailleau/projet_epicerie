<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * RendezvousSetting Entity
 *
 * @property int $id
 * @property string $generer_avance
 * @property bool $activer_generation
 */
class RendezvousSetting extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'generer_avance' => true,
        'activer_generation' => true,
        'derniere_maj' => true
    ];
}