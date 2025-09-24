<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AchatLignes Model
 *
 * @property \App\Model\Table\ContratsTable&\Cake\ORM\Association\BelongsTo $Contrats
 * @property \App\Model\Table\ArticlesTable&\Cake\ORM\Association\BelongsTo $Articles
 *
 * @method \App\Model\Entity\AchatLigne newEmptyEntity()
 * @method \App\Model\Entity\AchatLigne newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\AchatLigne[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\AchatLigne get($primaryKey, $options = [])
 * @method \App\Model\Entity\AchatLigne findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\AchatLigne patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\AchatLigne[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\AchatLigne|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\AchatLigne saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\AchatLigne[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\AchatLigne[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\AchatLigne[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\AchatLigne[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class AchatLignesTable extends Table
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

        $this->setTable('achat_lignes');
        $this->setDisplayField(['id', 'date', 'contrat_id', 'article_id']);
        $this->setPrimaryKey(['id', 'date', 'contrat_id', 'article_id']);

        $this->belongsTo('Contrats', [
            'foreignKey' => 'contrat_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Articles', [
            'foreignKey' => 'article_id',
            'joinType' => 'INNER',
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
            ->nonNegativeInteger('q50')
            ->allowEmptyString('q50');

        $validator
            ->nonNegativeInteger('q100')
            ->allowEmptyString('q100');

        $validator
            ->nonNegativeInteger('q150')
            ->allowEmptyString('q150');

        $validator
            ->nonNegativeInteger('q200')
            ->allowEmptyString('q200');

        $validator
            ->nonNegativeInteger('q250')
            ->allowEmptyString('q250');

        $validator
            ->nonNegativeInteger('q300')
            ->allowEmptyString('q300');

        $validator
            ->nonNegativeInteger('q350')
            ->allowEmptyString('q350');

        $validator
            ->nonNegativeInteger('q400')
            ->allowEmptyString('q400');

        $validator
            ->nonNegativeInteger('autre_montant')
            ->allowEmptyString('autre_montant');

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
        $rules->add($rules->existsIn('article_id', 'Articles'), ['errorField' => 'article_id']);

        return $rules;
    }
}
