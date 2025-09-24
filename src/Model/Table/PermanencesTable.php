<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Permanences Model
 *
 * @property \App\Model\Table\ContratsTable&\Cake\ORM\Association\HasMany $Contrats
 *
 * @method \App\Model\Entity\Permanence newEmptyEntity()
 * @method \App\Model\Entity\Permanence newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Permanence[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Permanence get($primaryKey, $options = [])
 * @method \App\Model\Entity\Permanence findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Permanence patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Permanence[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Permanence|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Permanence saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Permanence[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Permanence[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Permanence[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Permanence[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class PermanencesTable extends Table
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

        $this->setTable('permanences');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->hasMany('Contrats', [
            'foreignKey' => 'id',
        ]);
        $this->belongsToMany('PlanningPermanences', [
            'foreignKey' => 'permanence_id',
        ]);
        $this->belongsToMany('Utilisateurs', [
            'through' => 'PermanencesUtilisateurs',
        ]);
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
            ->nonNegativeInteger('id')
            ->allowEmptyString('id', null, 'create');

        $validator
            ->scalar('nom')
            ->maxLength('nom', 15)
            ->requirePresence('nom', 'create')
            ->notEmptyString('nom')
            ->notEmptyString('couleur')
            ->add('nom', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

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
        return $rules;
    }

    public function beforeFind ($event, $query, $options, $primary) 
    {
        //Ordonné par ASC sur nom et couleur
        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order( ['Permanences.id' => 'ASC'] );
        }
    }
}
