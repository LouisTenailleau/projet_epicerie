<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RendezvousSettings Model
 *
 * @method \App\Model\Entity\RendezvousSetting newEmptyEntity()
 * @method \App\Model\Entity\RendezvousSetting newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\RendezvousSetting[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RendezvousSetting get($primaryKey, $options = [])
 * @method \App\Model\Entity\RendezvousSetting findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\RendezvousSetting patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\RendezvousSetting[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\RendezvousSetting|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RendezvousSetting saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RendezvousSetting[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\RendezvousSetting[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\RendezvousSetting[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\RendezvousSetting[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class RendezvousSettingsTable extends Table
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

        $this->setTable('rendezvous_settings');
        $this->setDisplayField('generer_avance');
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
            ->scalar('generer_avance')
            ->notEmptyString('generer_avance');

        $validator
            ->boolean('activer_generation')
            ->notEmptyString('activer_generation');

        return $validator;
    }
}