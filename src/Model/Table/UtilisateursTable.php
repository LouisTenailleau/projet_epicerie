<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\TableRegistry;

/**
 * Utilisateurs Model
 *
 * @property \App\Model\Table\RolesTable&\Cake\ORM\Association\BelongsTo $Roles
 * @property \App\Model\Table\EpicerieVisitesTable&\Cake\ORM\Association\HasMany $EpicerieVisites
 *
 * @method \App\Model\Entity\Utilisateur newEmptyEntity()
 * @method \App\Model\Entity\Utilisateur newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Utilisateur[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Utilisateur get($primaryKey, $options = [])
 * @method \App\Model\Entity\Utilisateur findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Utilisateur patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Utilisateur[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Utilisateur|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Utilisateur saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Utilisateur[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Utilisateur[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Utilisateur[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Utilisateur[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class UtilisateursTable extends Table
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

        $this->setTable('utilisateurs');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Roles', [
            'foreignKey' => 'role_id',
        ]);
        $this->belongsToMany('Permanences', [
            'through' => 'PermanencesUtilisateurs',
        ]);
        $this->hasMany('EpicerieVisites', [
            'foreignKey' => 'utilisateur_id',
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
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email','Veuillez saisir un email');

        $validator
            ->scalar('nom')
            ->maxLength('nom', 60)
            ->notEmptyString('nom','Veuillez saisir un nom');

        $validator
            ->scalar('prenom')
            ->maxLength('prenom', 60)
            ->notEmptyString('prenom', 'Veuillez saisir un prénom');

        $validator
            ->scalar('password')
            ->maxLength('password', 255)
            ->allowEmptyString('password');

        $validator
            ->nonNegativeInteger('role_id')
            ->notEmptyString('role_id','Veuillez saisir un rôle');

        $validator
            ->scalar('telephone')
            ->maxLength('telephone', 15,'Veuillez saisir un numéro de téléphone correct')
            ->allowEmptyString('telephone');

        $validator
            ->date('date_naissance')
            ->allowEmptyDate('date_naissance');

        $validator
            ->scalar('adresse')
            ->maxLength('adresse', 150)
            ->allowEmptyString('adresse');

        $validator
            ->scalar('code_postal')
            ->maxLength('code_postal', 6)
            ->allowEmptyString('code_postal');

        $validator
            ->scalar('ville')
            ->maxLength('ville', 42)
            ->allowEmptyString('ville');

        $validator
            ->date('date_entree')
            ->allowEmptyDate('date_entree');

        $validator
            ->date('date_sortie')
            ->allowEmptyDate('date_sortie');

        $validator
            ->scalar('observation')
            ->allowEmptyString('observation');

        $validator
            ->boolean('can_connect')
            ->notEmptyString('can_connect');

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
        $rules->add($rules->existsIn('role_id', 'Roles'), ['errorField' => 'role_id']);

        return $rules;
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
            $isAdmin = true;
        }
        if(!$isAdmin){
            $requete = TableRegistry::getTableLocator()->get('RolesUtilisateurs')->find()->where(['role_id' => $roleAdmin_id]);
            $ids_Utils = [];
            foreach($requete as $value){
                $ids_Utils[] = $value->utilisateur_id;
            }
            if(!empty($ids_Utils)){
                $query->where(['Utilisateurs.id NOT IN' => $ids_Utils]);
            }
        }

        //Ordonné par ASC sur nom prénom par défaut
        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order( ['Utilisateurs.nom' => 'ASC','Utilisateurs.prenom' => 'ASC'] );
        }
    }
}
