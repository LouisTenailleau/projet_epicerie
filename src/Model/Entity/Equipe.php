<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Equipe Entity
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string $nom
 * @property string|null $description
 *
 * @property \App\Model\Entity\Equipe $parent_equipe
 * @property \App\Model\Entity\Equipe[] $child_equipes
 * @property \App\Model\Entity\Role[] $roles
 */
class Equipe extends Entity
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
        'parent_id' => true,
        'nom' => true,
        'description' => true,
        'parent_equipe' => true,
        'child_equipes' => true,
        'roles' => true,
    ];
}
