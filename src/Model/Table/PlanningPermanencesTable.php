<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PlanningPermanences Model
 *
 * @property \App\Model\Table\PermanencesTable&\Cake\ORM\Association\BelongsTo $Permanences
 *
 * @method \App\Model\Entity\PlanningPermanence newEmptyEntity()
 * @method \App\Model\Entity\PlanningPermanence newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\PlanningPermanence[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PlanningPermanence get($primaryKey, $options = [])
 * @method \App\Model\Entity\PlanningPermanence findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\PlanningPermanence patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\PlanningPermanence[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\PlanningPermanence|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PlanningPermanence saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PlanningPermanence[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\PlanningPermanence[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\PlanningPermanence[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\PlanningPermanence[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class PlanningPermanencesTable extends Table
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

        $this->setTable('planning_permanences');
        $this->setDisplayField('date');
        $this->setPrimaryKey('date');

        $this->belongsTo('Permanences', [
            'foreignKey' => 'permanence_id',
        ]);
        $this->hasMany('EpicerieVisites')
            ->setForeignKey('planning_permanence_date')
            ->setBindingKey('date');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->nonNegativeInteger('permanence_id')
            ->allowEmptyString('permanence_id');

        return $validator;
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
        $rules->add($rules->isUnique(['date']), ['errorField' => 'date']);
        $rules->add($rules->existsIn('permanence_id', 'Permanences'), ['errorField' => 'permanence_id']);

        return $rules;
    }
}
