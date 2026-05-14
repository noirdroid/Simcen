<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Vrepcantimpresionesximpresoras Model
 *
 * @method \App\Model\Entity\Vrepcantimpresionesximpresora get($primaryKey, $options = [])
 * @method \App\Model\Entity\Vrepcantimpresionesximpresora newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Vrepcantimpresionesximpresora[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcantimpresionesximpresora|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Vrepcantimpresionesximpresora patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcantimpresionesximpresora[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcantimpresionesximpresora findOrCreate($search, callable $callback = null, $options = [])
 */
class VrepcantimpresionesximpresorasTable extends Table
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

        $this->setTable('vrepcantimpresionesximpresoras');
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
            ->requirePresence('nombre_impresora', 'create')
            ->notEmpty('nombre_impresora');

        $validator
            ->requirePresence('cant', 'create')
            ->notEmpty('cant');

        return $validator;
    }
}

