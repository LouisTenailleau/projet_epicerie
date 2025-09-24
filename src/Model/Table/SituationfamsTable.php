<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Situationfams Model
 *
 * @property \App\Model\Table\PersonnesTable&\Cake\ORM\Association\HasMany $Personnes
 *
 * @method \App\Model\Entity\Situationfam newEmptyEntity()
 * @method \App\Model\Entity\Situationfam newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Situationfam[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Situationfam get($primaryKey, $options = [])
 * @method \App\Model\Entity\Situationfam findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Situationfam patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Situationfam[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Situationfam|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Situationfam saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Situationfam[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Situationfam[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Situationfam[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Situationfam[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class SituationfamsTable extends Table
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

        $this->setTable('situationfams');
        #$this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->setDisplayField('nom');

        $this->hasMany('Personnes', [
            'foreignKey' => 'situationfam_id',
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
            ->scalar('nom')
            ->maxLength('nom', 20)
            ->requirePresence('nom', 'create')
            ->notEmptyString('nom')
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
        $rules->add($rules->isUnique(['nom']), ['errorField' => 'nom']);

        return $rules;
    }
}
