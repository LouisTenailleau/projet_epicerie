<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RendezvousFoyers Model
 *
 * @method \App\Model\Entity\RendezvousFoyer newEmptyEntity()
 * @method \App\Model\Entity\RendezvousFoyer newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\RendezvousFoyer[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RendezvousFoyer get($primaryKey, $options = [])
 * @method \App\Model\Entity\RendezvousFoyer findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\RendezvousFoyer patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\RendezvousFoyer[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\RendezvousFoyer|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RendezvousFoyer saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RendezvousFoyer[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\RendezvousFoyer[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\RendezvousFoyer[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\RendezvousFoyer[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class RendezvousFoyersTable extends Table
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

        $this->setTable('rendezvous_foyers');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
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
            ->scalar('nom')
            ->maxLength('nom', 42)
            ->notEmptyString('nom', 'Veuillez saisir votre nom');

        $validator
            ->scalar('prenom')
            ->maxLength('prenom', 42)
            ->notEmptyString('prenom', 'Veuillez saisir votre prénom');

        // $validator
        //     ->email('email')
        //     ->maxLength('email', 70)
        //     ->notEmptyString('email', 'Veuillez entrer votre adresse mail');

        $validator
            ->scalar('tel')
            ->maxLength('tel', 15)
            ->notEmptyString('tel', 'Veuillez entrer votre numéro de téléphone');

        $validator
            ->scalar('date_heure')
            ->notEmptyDateTime('date_heure', 'Veuillez choisir un créneau de rendez-vous');

        $validator
            ->scalar('annulation_token')
            ->notEmptyString('annulation_token');

        $validator
            ->scalar('modification_token')
            ->notEmptyString('modification_token');

        $validator
            ->scalar('confirmation_token')
            ->notEmptyString('confirmation_token');

        $validator
            ->scalar('motif_annulation ')
            ->allowEmptyString('motif_annulation');

        $validator
            ->notEmptyString('status')
            ->inList('status', ['CONFIRMED', 'REFUSED', 'CANCELLED', 'ABSENT', 'DONE']);

        $validator
            ->notEmptyString('situation', 'Veuillez entrer votre situation')
            ->inList('situation', ['ETUDIANTS', 'RETRAITES', 'HANDICAP', 'SALARIES', 'CHOMEURS', 'INDEPENDANTS', 'AUTRE']);

        $validator
            ->scalar('liste_noire_motif')
            ->allowEmptyString('liste_noire_motif');

        return $validator;
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->loadModel('RendezvousCreneaux');
    }
}
