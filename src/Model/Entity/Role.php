<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\ORM\TableRegistry;

/**
 * Role Entity
 *
 * @property int $id
 * @property string $nom
 * @property string $description
 *
 * @property \App\Model\Entity\Utilisateur[] $utilisateurs
 */
class Role extends Entity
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
        'id' => false,
        '*' => true,
    ];
    /*
    protected $_accessible = [
        'nom' => true,
        'description' => true,
        'utilisateurs' => true,
        'equipe_id' => true,
    ];
    */

    public function get_equipe() {
        if ($this->equipe_id) return TableRegistry::getTableLocator()->get('Equipes')->get($this->equipe_id);
        return null;
    }

    public function get_equipe_nom() {
        if (! $this->equipe_id) return "Pas d'équipe";
        return $this->get_equipe()->nom;
    }
}
