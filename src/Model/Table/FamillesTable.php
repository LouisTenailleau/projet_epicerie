<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Familles Model
 *
 * @property \App\Model\Table\ContratsTable&\Cake\ORM\Association\HasMany $Contrats
 * @property \App\Model\Table\PersonnesTable&\Cake\ORM\Association\HasMany $Personnes
 *
 * @method \App\Model\Entity\Famille newEmptyEntity()
 * @method \App\Model\Entity\Famille newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Famille[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Famille get($primaryKey, $options = [])
 * @method \App\Model\Entity\Famille findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Famille patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Famille[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Famille|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Famille saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Famille[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Famille[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Famille[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Famille[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class FamillesTable extends Table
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

        $this->setTable('familles');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Contrats', [
            'foreignKey' => 'famille_id',
        ]);
        $this->hasMany('Personnes', [
            'foreignKey' => 'famille_id',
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
            ->scalar('adresse')
            ->maxLength('adresse', 50)
            ->notEmptyString('adresse','Veuillez saisir une adresse');

        $validator
            ->scalar('complement_adresse')
            ->maxLength('complement_adresse', 42)
            ->allowEmptyString('complement_adresse');

        $validator
            ->scalar('quartier')
            ->maxLength('quartier', 42)
            ->allowEmptyString('quartier');

        $validator
            ->boolean('politique_ville')
            ->allowEmptyString('politique_ville');

        $validator
            ->scalar('code_postal')
            ->maxLength('code_postal', 6)
            ->notEmptyString('code_postal','Veuillez saisir un code postal');

        $validator
            ->scalar('ville')
            ->maxLength('ville', 42)
            ->notEmptyString('ville','Veuillez saisir une ville');

        $validator
            ->scalar('oriente_par')
            ->maxLength('oriente_par', 42)
            ->allowEmptyString('oriente_par');

        $validator
            ->date('rdv_cispas1',['ymd'],'Veuillez saisir une date valide.')
            ->allowEmptyDate('rdv_cispas1');
        $validator
            ->date('rdv_cispas2',['ymd'],'Veuillez saisir une date valide.')
            ->allowEmptyDate('rdv_cispas2');

        $validator
            ->notEmptyString('nb_absences')
            ->nonNegativeInteger('nb_absences','Veuillez saisir un nombre supérieur à 0')
            ->range('nb_absences',[0,10],'Veuillez saisir un nombre compris entre 0 et 10');
            #->range('nb_absences',[0,3],'Veuillez saisir une valeur comprise entre 0 et 3');

        # Période de suspension de contrat : si la date fin est précisée MAIS PAS la date début => ERROR
        $validator
            ->allowEmptyDate('contrat_susp_date_fin')
            #->date('contrat_susp_date_fin',['ymd'],'Veuillez saisir une date valide.')
            ->add('contrat_susp_date_fin', 'custom', [
                #'rule' => 'contrat_susp_date_deb_must_be_set_if_date_fin_set',
                'rule' => function ($value, $context) {
                    // Custom logic that returns true/false
                    #debug($context);
                    #if ( !array_key_exists('contrat_susp_date_deb', $context['data']) ) return false;
                    if (!$context['data']['contrat_susp_date_deb']) return false;
                    return true;
                },                
                'message' => 'La date de début de suspension du contrat doit être définie'
            ]);            

        return $validator;
    }

    public function contrat_susp_date_deb_must_be_set_if_date_fin_set() {

    }

    public function findActifs(Query $query, array $options){
        if (!empty($options['date_fin'])){
            $query->leftJoinWith('Contrats')
                ->where(['OR' => ['Contrats.date_fin >' => $options['date_fin'], 'Contrats.date_fin is' => null]] );
        }
        $query->InnerJoinWith('Personnes')->where(['Personnes.lien_id' => 1]);
        return $query;
    }
}
