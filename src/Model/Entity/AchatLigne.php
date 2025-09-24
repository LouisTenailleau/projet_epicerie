<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AchatLigne Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenDate $date
 * @property int $contrat_id
 * @property int $article_id
 * @property int|null $q50
 * @property int|null $q100
 * @property int|null $q150
 * @property int|null $q200
 * @property int|null $q250
 * @property int|null $q300
 * @property int|null $q350
 * @property int|null $q400
 * @property int|null $autre_montant
 *
 * @property \App\Model\Entity\Contrat $contrat
 * @property \App\Model\Entity\Article $article
 */
class AchatLigne extends Entity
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
        'q50' => true,
        'q100' => true,
        'q150' => true,
        'q200' => true,
        'q250' => true,
        'q300' => true,
        'q350' => true,
        'q400' => true,
        'autre_montant' => true,
        'contrat' => true,
        'article' => true,
    ];
}
