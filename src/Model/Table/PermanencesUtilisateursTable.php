<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PermanencesUtilisateurs Model
 *
 * @property \App\Model\Table\UtilisateursTable&\Cake\ORM\Association\BelongsTo $Utilisateurs
 * @property \App\Model\Table\PermanencesTable&\Cake\ORM\Association\BelongsTo $Permanences
 *
 */
class PermanencesUtilisateursTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('permanences_utilisateurs');
        $this->setDisplayField(['utilisateur_id', 'permanence_id']);
        $this->setPrimaryKey(['utilisateur_id', 'permanence_id']);

        $this->belongsTo('Utilisateurs');
        $this->belongsTo('Permanences');
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('utilisateur_id', 'Utilisateurs'), ['errorField' => 'id']);
        $rules->add($rules->existsIn('permanence_id', 'Permanences'), ['errorField' => 'id']);

        return $rules;
    }
}
