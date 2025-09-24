<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Horaires Model
 *
 * @property \App\Model\Table\ContratsTable&\Cake\ORM\Association\HasMany $Contrats
 *
 * @method \App\Model\Entity\Horaire newEmptyEntity()
 * @method \App\Model\Entity\Horaire newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Horaire[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Horaire get($primaryKey, $options = [])
 * @method \App\Model\Entity\Horaire findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Horaire patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Horaire[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Horaire|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Horaire saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Horaire[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Horaire[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Horaire[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Horaire[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class HorairesTable extends Table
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

        $this->setTable('horaires');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->hasMany('Contrats', [
            'foreignKey' => 'horaire_id',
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
            ->time('heure_debut')
            ->requirePresence('heure_debut', 'create')
            ->notEmptyTime('heure_debut');

        $validator
            ->time('heure_fin')
            ->requirePresence('heure_fin', 'create')
            ->notEmptyTime('heure_fin');

        return $validator;
    }

    public function beforeFind ($event, $query, $options, $primary) 
    {
        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order( ['Horaires.heure_debut' => 'ASC'] );
        }
    }
}
