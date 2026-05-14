<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Vrepcantsolxformatos Model
 *
 * @method \App\Model\Entity\Vrepcantsolxformato get($primaryKey, $options = [])
 * @method \App\Model\Entity\Vrepcantsolxformato newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Vrepcantsolxformato[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcantsolxformato|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Vrepcantsolxformato patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcantsolxformato[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcantsolxformato findOrCreate($search, callable $callback = null, $options = [])
 */
class VrepcantsolxformatosTable extends Table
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

        $this->setTable('vrepcantsolxformatos');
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
            ->requirePresence('nombre_formato', 'create')
            ->notEmpty('nombre_formato');

        $validator
            ->requirePresence('cant', 'create')
            ->notEmpty('cant');

        return $validator;
    }
}

