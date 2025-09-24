<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\TableRegistry;


/**
 * Equipes Model
 *
 * @property \App\Model\Table\EquipesTable&\Cake\ORM\Association\BelongsTo $ParentEquipes
 * @property \App\Model\Table\EquipesTable&\Cake\ORM\Association\HasMany $ChildEquipes
 * @property \App\Model\Table\RolesTable&\Cake\ORM\Association\HasMany $Roles
 *
 * @method \App\Model\Entity\Equipe newEmptyEntity()
 * @method \App\Model\Entity\Equipe newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Equipe[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Equipe get($primaryKey, $options = [])
 * @method \App\Model\Entity\Equipe findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Equipe patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Equipe[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Equipe|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Equipe saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Equipe[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Equipe[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Equipe[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Equipe[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class EquipesTable extends Table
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

        $this->setTable('equipes');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('ParentEquipes', [
            'className' => 'Equipes',
            'foreignKey' => 'parent_id',
        ]);
        $this->hasMany('ChildEquipes', [
            'className' => 'Equipes',
            'foreignKey' => 'parent_id',
        ]);
        $this->hasMany('Roles', [
            'foreignKey' => 'equipe_id',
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
            ->maxLength('nom', 50)
            ->requirePresence('nom', 'create')
            ->notEmptyString('nom');

        $validator
            ->scalar('description')
            ->maxLength('description', 255)
            ->allowEmptyString('description');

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
        $rules->add($rules->existsIn('parent_id', 'ParentEquipes'), ['errorField' => 'parent_id']);

        return $rules;
    }

    public function beforeFind ($event, $query, $options, $primary) 
    {
        //Est-ce que l'utilisateur est admin ?
        if(isset($_SESSION['Auth'])){
            $idUtil = $_SESSION['Auth']->id;
            $arrayRolesUtils = TableRegistry::getTableLocator()->get('RolesUtilisateurs')->find('list',['keyField' => 'role_id','valueField' => 'role_id'])->where(['utilisateur_id' => $idUtil])->toArray();
            if(!in_array(1,$arrayRolesUtils) && $primary){
                if(null != $query->clause('where')){
                    $query->clause('where')->add(['Equipes.id <>' => 1000]);
                }
                else{
                    $query->where(['Equipes.id <>' => 1000]);
                }
            }
        }

        $order = $query->clause('order');
        // S'il n'y a pas déjà un critère de tri, on met le tri par défaut
        if ($order === null || !count($order)) {
            // Si requete primaire (find direct sur cette table)
            if ($primary) $query->order( ['Equipes.nom' => 'ASC'] );
            // Sinon, requete associée (contain)
            else $query->order( ['ChildEquipes.nom' => 'ASC'] );
        }
    }
}
