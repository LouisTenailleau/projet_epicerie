<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Personnes Model
 *
 * @property \App\Model\Table\FamillesTable&\Cake\ORM\Association\BelongsTo $Familles
 * @property \App\Model\Table\LiensTable&\Cake\ORM\Association\BelongsTo $Liens
 *
 * @method \App\Model\Entity\Personne newEmptyEntity()
 * @method \App\Model\Entity\Personne newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Personne[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Personne get($primaryKey, $options = [])
 * @method \App\Model\Entity\Personne findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Personne patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Personne[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Personne|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Personne saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Personne[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Personne[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Personne[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Personne[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class PersonnesTable extends Table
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

        $this->setTable('personnes');
        #$this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->setDisplayField('nom');

        $this->belongsTo('Familles', [
            'foreignKey' => 'famille_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Liens', [
            'foreignKey' => 'lien_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Situationfams', [
            'foreignKey' => 'situationfam_id',
            #'joinType' => 'INNER',
        ]);
        $this->belongsTo('Situationpros', [
            'foreignKey' => 'situationpro_id',
            #'joinType' => 'INNER',
        ]);
        $this->hasOne('Contrats', [
            'foreignKey' => 'famille_id',
            'joinType' => 'LEFT',
            'bindingKey' => 'famille_id',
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
            ->maxLength('nom', 42)
            ->notEmptyString('nom','Veuillez saisir un nom');

        $validator
            ->scalar('prenom')
            ->maxLength('prenom', 42)
            ->notEmptyString('prenom','Veuillez saisir un prénom');

        $validator
            ->scalar('lien')
            ->notEmptyString('lien','Veuillez définir le lien');

        $validator
            ->scalar('sexe')
            ->maxLength('sexe', 1)
            ->requirePresence('sexe', 'create')
            ->notEmptyString('sexe','Veuillez sélectionner le sexe');

        $validator
            ->date('date_naissance')
            ->allowEmptyDate('date_naissance');

        $validator
            ->scalar('statut')
            ->maxLength('statut', 42)
            ->allowEmptyString('statut');

        $validator
            ->scalar('num_portable')
            ->maxLength('num_portable', 15)
            ->allowEmptyString('num_portable');

        $validator
            ->scalar('adresse_mail')
            ->maxLength('adresse_mail', 70)
            ->allowEmptyString('adresse_mail');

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
        $rules->add($rules->existsIn(['famille_id'], 'Familles'), ['errorField' => 'famille_id']);
        $rules->add($rules->existsIn(['lien_id'], 'Liens'), ['errorField' => 'lien_id']);

        return $rules;
    }

    public function beforeFind ($event, $query, $options, $primary) 
    {
        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order( ['Personnes.nom' => 'ASC','Personnes.prenom' => 'ASC'] );
        }
    }
}
