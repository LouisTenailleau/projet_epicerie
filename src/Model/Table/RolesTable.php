<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\TableRegistry;

/**
 * Roles Model
 *
 * @property \App\Model\Table\UtilisateursTable&\Cake\ORM\Association\HasMany $Utilisateurs
 *
 * @method \App\Model\Entity\Role newEmptyEntity()
 * @method \App\Model\Entity\Role newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Role[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Role get($primaryKey, $options = [])
 * @method \App\Model\Entity\Role findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Role patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Role[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Role|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Role saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Role[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Role[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Role[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Role[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class RolesTable extends Table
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

        $this->setTable('roles');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->hasMany('RolesUtilisateurs', [
            'foreignKey' => 'role_id',
        ]);
        $this->hasMany('Utilisateurs', [
            'foreignKey' => 'role_id',
        ]);
        $this->belongsTo('Equipes', [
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
            ->scalar('nom_visible')
            ->notEmptyString('nom_visible');            
        
        $validator
            ->scalar('description')
            ->maxLength('description', 255)
            ->allowEmptyString('description');

        return $validator;
    }

    public function beforeFind ($event, $query, $options, $primary) 
    {
        //Est-ce que l'utilisateur est admin ?
        $roleAdmin_id = 1;
        if(isset($_SESSION['Auth'])){
            $idUtil = $_SESSION['Auth']->id;
            $arrayRolesUtils = TableRegistry::getTableLocator()->get('RolesUtilisateurs')->find('list',['keyField' => 'role_id','valueField' => 'role_id'])->where(['utilisateur_id' => $idUtil])->toArray();
            $isAdmin = in_array($roleAdmin_id,$arrayRolesUtils);
        }else{
            $isAdmin = true; //Cas où l'utilisateur n'est pas log
        }
        if(!$isAdmin){
            if(null != $query->clause('where')){
                $query->clause('where')->add(['Roles.id <>' => $roleAdmin_id]);
            }
            else{
                $query->where(['Roles.id <>' => $roleAdmin_id]);
            }
        }

        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order( ['Roles.nom' => 'ASC'] );
        }
    }
}
