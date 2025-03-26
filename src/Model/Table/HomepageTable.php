<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Homepage Model
 *
 * @method \App\Model\Entity\Homepage newEmptyEntity()
 * @method \App\Model\Entity\Homepage newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Homepage[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Homepage get($primaryKey, $options = [])
 * @method \App\Model\Entity\Homepage findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Homepage patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Homepage[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Homepage|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Homepage saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Homepage[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Homepage[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Homepage[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Homepage[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class HomepageTable extends Table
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

        $this->setTable('homepage');
        $this->setDisplayField('id');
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
            ->scalar('firstimg')
            ->maxLength('firstimg', 255)
            ->requirePresence('firstimg', 'create')
            ->notEmptyString('firstimg');

        $validator
            ->scalar('firsttext')
            ->maxLength('firsttext', 255)
            ->requirePresence('firsttext', 'create')
            ->notEmptyString('firsttext');

        $validator
            ->scalar('secondimg')
            ->maxLength('secondimg', 255)
            ->requirePresence('secondimg', 'create')
            ->notEmptyString('secondimg');

        $validator
            ->scalar('secondtext')
            ->maxLength('secondtext', 255)
            ->requirePresence('secondtext', 'create')
            ->notEmptyString('secondtext');

        $validator
            ->scalar('servicetitle')
            ->maxLength('servicetitle', 255)
            ->requirePresence('servicetitle', 'create')
            ->notEmptyString('servicetitle');

        $validator
            ->scalar('page_title')
            ->maxLength('page_title', 255)
            ->requirePresence('page_title', 'create')
            ->notEmptyString('page_title');

        return $validator;
    }
}
