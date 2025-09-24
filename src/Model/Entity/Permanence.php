<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\ORM\TableRegistry;
use Cake\I18n\FrozenDate;

/**
 * Permanence Entity
 *
 * @property int $id
 * @property string $nom
 *
 * @property \App\Model\Entity\Contrat[] $contrats
 */
class Permanence extends Entity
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
        'nom' => true,
        'couleur' => true,
        'contrats' => true,
    ];

    # (EP 05/23)
    # Used as $permanence->nameAndColor
    protected function _getNameAndColor() {
        return $this->nom.' '.$this->couleur;
    }

    # (EP 05/23)
    # Used as $permanence->colored
    protected function _getColored() {
        $day_type = $this->nameAndColor;
        #return ucwords($day_type);
        $colors = array(
            'vert' => 'green',
            
            'bleu' => 'blue',
            #'bleu' => 'aqua',
            
            'orange' => 'orange',
            
            'jaune' => 'gold',
            #'jaune' => 'yellow',
            
            'rose' => 'magenta',
            #'rose' => 'pink',
            
            'violet' => 'darkviolet',
            #'violet' => 'violet',
            #'violet' => 'darkorchid',
            #'violet' => 'rebeccapurple',
            #'violet' => 'blueviolet',
            #'violet' => 'indigo',
            #'violet' => 'purple',
        );
        $perm_color = explode(' ',$day_type)[1];
        return "<span style='color:".$colors[$perm_color].";'>".ucwords($day_type).'</span>';
    }

    /**
     * Retourne la permanence de la semaine inverse
     * @return Permanence : permanence inverse
     */
    protected function _getSamePermanenceForNextWeek() {
        return TableRegistry::getTableLocator()->get('Permanences')->find()
            ->where([
                'nom' => $this->nom,
                'couleur <>' => $this->couleur  
            ])
            ->firstOrFail();
    }

    protected function _getNextPermanenceDate() {
        return TableRegistry::getTableLocator()->get('PlanningPermanences')->find()
            ->where([
                'permanence_id' => $this->id,
                'date >=' => date('Y-m-d')  
            ])
            ->order(['date' => 'ASC'])
            ->first()->date;
    }
}
