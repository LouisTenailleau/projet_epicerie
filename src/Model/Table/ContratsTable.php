<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Contrats Model
 *
 * @property \App\Model\Table\PermanencesTable&\Cake\ORM\Association\BelongsTo $Permanences
 * @property \App\Model\Table\FamillesTable&\Cake\ORM\Association\BelongsTo $Familles
 * @property \App\Model\Table\TransactionsTable&\Cake\ORM\Association\BelongsTo $Transactions
 * @property \App\Model\Table\HorairesTable&\Cake\ORM\Association\BelongsTo $Horaires
 * @property \App\Model\Table\EpicerieVisitesTable&\Cake\ORM\Association\HasMany $EpicerieVisites
 *
 * @method \App\Model\Entity\Contrat newEmptyEntity()
 * @method \App\Model\Entity\Contrat newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Contrat[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Contrat get($primaryKey, $options = [])
 * @method \App\Model\Entity\Contrat findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Contrat patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Contrat[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Contrat|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Contrat saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Contrat[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Contrat[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Contrat[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Contrat[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class ContratsTable extends Table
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

        $this->setTable('contrats');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Permanences', [
            'foreignKey' => 'permanence_id',
        ]);
        $this->belongsTo('Familles', [
            'foreignKey' => 'famille_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Transactions', [
            'foreignKey' => 'transaction_id',
        ]);
        $this->belongsTo('Horaires', [
            'foreignKey' => 'horaire_id',
        ]);
        $this->belongsTo('ReportHoraire',[
            'foreignKey' => 'changement_horaire_id',
            'className' => 'Horaires'
        ]);
        $this->belongsTo('ContratTypes', [
            'foreignKey' => 'contrat_type_id',
        ]);

        $this->hasMany('EpicerieVisites', [
            'foreignKey' => 'contrat_id',
        ]);

        /*
        //EP2
        $this->hasMany('EpicVisAll', [
            'foreignKey' => 'contrat_id',
            'className' => 'EpicerieVisites'
        ]);
        */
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
            ->date('date_debut')
            ->notEmptyDate('date_debut','Veuillez saisir la date de début');

        $validator
            ->notEmptyString('duree','Veuillez saisir la durée du contrat');

        $validator
            ->date('date_fin')
            ->notEmptyDate('date_fin','Veuillez saisir une date');

        $validator
            ->notEmptyString('duree')
            ->integer('duree')
            ->naturalNumber('duree','Veuillez saisir une valeur positive')
            ->lessThan('duree',50,'La durée ne peut déspasser 50 visites.');

        $validator
            ->allowEmptyString('frais_paid');

        $validator
            ->allowEmptyString('frais');

        $validator
            ->notEmptyString('permanence_id','Veuillez choisir une permanence')

            ->notEmptyString('transaction_id','Veuillez choisir le type de transactions')

            ->notEmptyString('horaire_id',"Veuillez choisir l'horraire de visite");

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
        $rules->add($rules->existsIn(['permanence_id'], 'Permanences'), ['errorField' => 'permanence_id']);
        $rules->add($rules->existsIn(['famille_id'], 'Familles'), ['errorField' => 'famille_id']);
        $rules->add($rules->existsIn(['transaction_id'], 'Transactions'), ['errorField' => 'transaction_id']);
        $rules->add($rules->existsIn(['horaire_id'], 'Horaires'), ['errorField' => 'horaire_id']);

        return $rules;
    }

    public function findDateFin(Query $query, array $options){
        debug($query);
        return true;


    }

    public function beforeFind ($event, $query, $options, $primary) 
    {
        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order( ['Contrats.famille_id' => 'DESC'] );
        }
    }
}
