<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\ORM\TableRegistry;
use Cake\I18n\FrozenDate;

/**
 * PlanningPermanence Entity
 *
 * @property \Cake\I18n\FrozenDate $date
 * @property int|null $permanence_id
 *
 * @property \App\Model\Entity\Permanence $permanence
 */
class PlanningPermanence extends Entity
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
        'permanence_id' => true,
        'permanence' => true,
    ];

    protected function _getPermanenceSuivante() {
        return TableRegistry::getTableLocator()->get('PlanningPermanences')->find()
            ->where([
                'date >' => $this->date->format('Y-m-d'),
                'permanence_id IS NOT' => null
            ])
            ->contain(['Permanences'])
            ->order(['date' => 'ASC'])
            ->first();
    }

    protected function _getPermanencePrecedente() {
        return TableRegistry::getTableLocator()->get('PlanningPermanences')->find()
            ->where([
                'date <' => $this->date->format('Y-m-d'),
                'permanence_id IS NOT' => null
            ])
            ->order(['date' => 'DESC'])
            ->first();
    }
}
