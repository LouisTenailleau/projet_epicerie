<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * EpicerieVisites Model
 *
 * @property \App\Model\Table\ContratsTable&\Cake\ORM\Association\BelongsTo $Contrats
 * @property \App\Model\Table\UtilisateursTable&\Cake\ORM\Association\BelongsTo $Utilisateurs
 *
 * @method \App\Model\Entity\EpicerieVisite newEmptyEntity()
 * @method \App\Model\Entity\EpicerieVisite newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\EpicerieVisite[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\EpicerieVisite get($primaryKey, $options = [])
 * @method \App\Model\Entity\EpicerieVisite findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\EpicerieVisite patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\EpicerieVisite[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\EpicerieVisite|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\EpicerieVisite saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\EpicerieVisite[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\EpicerieVisite[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\EpicerieVisite[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\EpicerieVisite[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class EpicerieVisitesTable extends Table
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

        $this->setTable('epicerie_visites');
        $this->setDisplayField('contrat_id');
        $this->setPrimaryKey(['contrat_id', 'planning_permanence_date']);
        $this->addBehavior('Timestamp');
        

        $this->belongsTo('Contrats', [
            'foreignKey' => 'contrat_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Utilisateurs', [
            'foreignKey' => 'utilisateur_id',
        ]);
        $this->belongsTo('PlanningPermanences')
            ->setForeignKey('planning_permanence_date')
            ->setBindingKey('date');
        $this->belongsTo('Transactions', [
            'foreignKey' => 'transaction_id',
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
            ->decimal('poids_sec')
            ->allowEmptyString('poids_sec');

        $validator
            ->decimal('poids_frais')
            ->allowEmptyString('poids_frais');

        $validator
            ->decimal('lait')
            ->allowEmptyString('lait');

        $validator
            ->decimal('total_achats')
            ->allowEmptyString('total_achats');

        $validator
            ->decimal('total_colis')
            ->allowEmptyString('total_colis');

        $validator
            ->decimal('prix_total')
            ->allowEmptyString('prix_total');

        $validator
            ->decimal('paiement')
            ->allowEmptyString('paiement');

        $validator
            ->decimal('dette')
            ->allowEmptyString('dette');

        $validator
            ->scalar('observation')
            ->allowEmptyString('observation');

        $validator
            ->scalar('rectification_achats')
            ->allowEmptyString('rectification_achats');

        $validator
            ->nonNegativeInteger('utilisateur_id')
            ->allowEmptyString('utilisateur_id');

        $validator
            ->nonNegativeInteger('transaction_id')
            ->allowEmptyString('transaction_id');

        $validator
            ->nonNegativeInteger('absences')
            ->requirePresence('absences', 'create')
            ->notEmptyString('absences');

        $validator
            ->dateTime('etat_modified')
            ->notEmptyDateTime('etat_modified');

        $validator
            ->nonNegativeInteger('etat')
            ->notEmptyString('etat');

        $validator
            ->date('date_report')
            ->allowEmptyDate('date_report');

        $validator
            ->decimal('cb')
            ->allowEmptyString('cb');

        $validator
            ->decimal('especes')
            ->allowEmptyString('especes');

        $validator
            ->decimal('chq_ca')
            ->allowEmptyString('chq_ca');

        $validator
            ->allowEmptyString('sole');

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
        $rules->add($rules->existsIn('contrat_id', 'Contrats'), ['errorField' => 'contrat_id']);
        $rules->add($rules->existsIn('utilisateur_id', 'Utilisateurs'), ['errorField' => 'utilisateur_id']);
        $rules->add($rules->existsIn('transaction_id', 'Transactions'), ['errorField' => 'transaction_id']);

        return $rules;
    }

    public function beforeFind ($event, $query, $options, $primary) 
    {
        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order( ['EpicerieVisites.planning_permanence_date' => 'DESC'] );
        }
    }
}
