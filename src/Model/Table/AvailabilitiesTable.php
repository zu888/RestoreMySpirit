<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Availabilities Model
 *
 * @property \App\Model\Table\CustomersTable&\Cake\ORM\Association\BelongsTo $Customers
 * @property \App\Model\Table\AppointmentsTable&\Cake\ORM\Association\HasMany $Appointments
 *
 * @method \App\Model\Entity\Availability newEmptyEntity()
 * @method \App\Model\Entity\Availability newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Availability[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Availability get($primaryKey, $options = [])
 * @method \App\Model\Entity\Availability findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Availability patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Availability[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Availability|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Availability saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Availability[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Availability[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Availability[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Availability[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class AvailabilitiesTable extends Table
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

        $this->setTable('availabilities');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Customers', [
            'foreignKey' => 'customer_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('Appointments', [
            'foreignKey' => 'availability_id',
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
            ->integer('customer_id')
            ->notEmptyString('customer_id');

        $validator
            ->integer('dayOfWeek')
            ->allowEmptyString('dayOfWeek');

        $validator
            ->dateTime('start_time')
            ->requirePresence('start_time', 'create')
            ->notEmptyDateTime('start_time')
            ->add('start_time', 'availabilityOverlap', [
                'rule' => function ($value, $context) {
                    $query = $this->find();
                    if (isset($context['data']['id'])) {
                        $query->where(['id !=' => $context['data']['id']]);
                    }
                    $overlappingAvailability = $query
                        ->where([
                            'customer_id' => $context['data']['customer_id'],
                            'start_time <=' => $context['data']['end_time'],
                            'end_time >=' => $value,
                        ])
                        ->first();

                    return !$overlappingAvailability;
                },
                'message' => __('Overlapping start time exists. Please choose another time.')
            ])
            ->add('start_time', 'custom', [
                'rule' => function ($value, $context) {
                    $endTime = $context['data']['end_time'];
                    return strtotime($value) < strtotime($endTime);
                },
                'message' => __('Start time must be before end time.')
            ]);

        $validator
            ->dateTime('end_time')
            ->requirePresence('end_time', 'create')
            ->notEmptyDateTime('end_time')
            ->add('end_time', 'availabilityOverlap', [
                'rule' => function ($value, $context) {
                    $query = $this->find();
                    if (isset($context['data']['id'])) {
                        $query->where(['id !=' => $context['data']['id']]);
                    }
                    $overlappingAvailability = $query
                        ->where([
                            'customer_id' => $context['data']['customer_id'],
                            'start_time <=' => $value,
                            'end_time >=' => $value
                        ])
                        ->first();

                    return !$overlappingAvailability;
                },
                'message' => __('Overlapping end time exists. Please choose another time.')
            ])
            ->add('end_time', 'custom', [
                'rule' => function ($value, $context) {
                    $startTime = $context['data']['start_time'];
                    return strtotime($value) > strtotime($startTime);
                },
                'message' => __('End time must be after start time.')
            ]);

        $validator
            ->integer('duration')
            ->allowEmptyString('duration');

        $validator
            ->integer('bufferTime')
            ->allowEmptyString('bufferTime');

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
        $rules->add($rules->existsIn('customer_id', 'Customers'), ['errorField' => 'customer_id']);

        return $rules;
    }

    //Get date for specific admin
//    public function findAdminAvailabilities($adminSelected)
//    {
//        $avaiableDates = $this->find()
//            ->select(['start_time', 'end_time'])
//            ->where([
//                'admin_id' => $adminSelected,
//            ])
//            ->toArray();
//
//        return $avaiableDates;
//    }
}
