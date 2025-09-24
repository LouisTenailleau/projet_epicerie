<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Contrat Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenDate|null $date_debut
 * @property int|null $duree
 * @property \Cake\I18n\FrozenDate|null $date_fin
 * @property int|null $permanence_id
 * @property int $famille_id
 * @property int $recurrence
 * @property int|null $transaction_id
 * @property int|null $horaire_id
 * @property int|null $frais_paye
 *
 * @property \App\Model\Entity\Permanence $permanence
 * @property \App\Model\Entity\Famille $famille
 * @property \App\Model\Entity\Transaction $transaction
 * @property \App\Model\Entity\Horaire $horaire
 * @property \App\Model\Entity\EpicerieVisite[] $epicerie_visites
 */
class Contrat extends Entity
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
        'id' => false,
    ];
    /*
    protected $_accessible = [
        'date_debut' => true,
        'duree' => true,
        'date_fin' => true,
        'permanence_id' => true,
        'famille_id' => true,
        'recurrence' => true,
        'transaction_id' => true,
        'horaire_id' => true,
        'frais' => true,
        'frais_paid' => true,
        'permanence' => true,
        'famille' => true,
        'transaction' => true,
        'horaire' => true,
        'epicerie_visites' => true,
        'temporaire' => true,
        'observation' => true,
        'created' => true,
        'modified' => true,
    ];
    */
}
