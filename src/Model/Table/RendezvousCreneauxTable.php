<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RendezvousCreneaux Model
 *
 * @method \App\Model\Entity\RendezvousCreneaux newEmptyEntity()
 * @method \App\Model\Entity\RendezvousCreneaux newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\RendezvousCreneaux[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RendezvousCreneaux get($primaryKey, $options = [])
 * @method \App\Model\Entity\RendezvousCreneaux findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\RendezvousCreneaux patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\RendezvousCreneaux[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\RendezvousCreneaux|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RendezvousCreneaux saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RendezvousCreneaux[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\RendezvousCreneaux[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\RendezvousCreneaux[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\RendezvousCreneaux[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class RendezvousCreneauxTable extends Table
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

        $this->setTable('rendezvous_creneaux');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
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
            ->scalar('jour_semaine')
            ->requirePresence('jour_semaine', 'create')
            ->notEmptyString('jour_semaine');

        $validator
            ->time('heure_debut')
            ->allowEmptyTime('heure_debut');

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
        $rules->add($rules->isUnique(['jour_semaine', 'heure_debut'], ['allowMultipleNulls' => true]), ['errorField' => 'jour_semaine']);

        return $rules;
    }
}