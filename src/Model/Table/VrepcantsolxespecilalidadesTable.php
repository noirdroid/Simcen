<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Vrepcantsolxespecilalidades Model
 *
 * @method \App\Model\Entity\Vrepcantsolxespecilalidade get($primaryKey, $options = [])
 * @method \App\Model\Entity\Vrepcantsolxespecilalidade newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Vrepcantsolxespecilalidade[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcantsolxespecilalidade|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Vrepcantsolxespecilalidade patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcantsolxespecilalidade[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcantsolxespecilalidade findOrCreate($search, callable $callback = null, $options = [])
 */
class VrepcantsolxespecilalidadesTable extends Table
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

        $this->setTable('vrepcantsolxespecilalidades');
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
            ->integer('id')
            ->requirePresence('id', 'create')
            ->notEmpty('id');

        $validator
            ->requirePresence('nombre', 'create')
            ->notEmpty('nombre');

        $validator
            ->requirePresence('cant_total', 'create')
            ->notEmpty('cant_total');

        $validator
            ->requirePresence('cant_cola', 'create')
            ->notEmpty('cant_cola');

        return $validator;
    }
}

