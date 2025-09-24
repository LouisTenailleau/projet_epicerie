<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/* (EP) Etat n'est pas une Entity...
abstract class Etat
{
    const EnAttente = 0;
    const EnCours = 1;
    const Encaissement = 2;
    const Finished = 3;
    const Absent = 4;
    const Excuse = 5;
}
*/

/* php 8.1 only
enum Etat: int
{
    case EnAttente = 0;
    case EnCours = 1;
    case Encaissement = 2;
    case Finished = 3;
    case Absent = 4;
    case Excuse = 5;    
}
*/

/**
 * EpicerieVisite Entity
 *
 * @property int $contrat_id
 * @property \Cake\I18n\FrozenDate $date
 * @property int $presence
 * @property string|null $poids_sec
 * @property string|null $poids_frais
 * @property string|null $lait
 * @property string|null $total_achats
 * @property string|null $prix_total
 * @property string|null $paiement
 * @property string|null $dette
 * @property string|null $observation
 * @property string|null $rectification_achats
 *
 * @property \App\Model\Entity\Contrat $contrat
 */
class EpicerieVisite extends Entity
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
        'planning_permanence_date' => true,
        'is_started' => true,
        'is_paid' => true,
        'absences' => true,
        'poids_sec' => true,
        'poids_frais' => true,
        'lait' => true,
        'total_achats' => true,
        'prix_total' => true,
        'paiement' => true,
        'dette' => true,
        'observation' => true,
        'rectification_achats' => true,
        'contrat' => true,
        'etat' => true,
        'date_report' => true,
        'etat_modified' => true,
    ];


}   


