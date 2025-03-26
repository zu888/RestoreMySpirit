<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Aboutpage Model
 *
 * @method \App\Model\Entity\Aboutpage newEmptyEntity()
 * @method \App\Model\Entity\Aboutpage newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Aboutpage[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Aboutpage get($primaryKey, $options = [])
 * @method \App\Model\Entity\Aboutpage findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Aboutpage patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Aboutpage[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Aboutpage|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Aboutpage saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Aboutpage[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Aboutpage[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Aboutpage[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Aboutpage[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class AboutpageTable extends Table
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

        $this->setTable('aboutpage');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');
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
            ->scalar('title')
            ->maxLength('title', 255)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

        $validator
            ->scalar('titlesup')
            ->maxLength('titlesup', 255)
            ->requirePresence('titlesup', 'create')
            ->notEmptyString('titlesup');

        $validator
            ->scalar('intro')
            ->maxLength('intro', 1000)
            ->requirePresence('intro', 'create')
            ->notEmptyString('intro');

        $validator
            ->scalar('number')
            ->maxLength('number', 255)
            ->requirePresence('number', 'create')
            ->notEmptyString('number');

        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email');

        return $validator;
    }
}
