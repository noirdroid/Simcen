<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Vrepcumplimientosproyectos Model
 *
 * @method \App\Model\Entity\Vrepcumplimientosproyecto get($primaryKey, $options = [])
 * @method \App\Model\Entity\Vrepcumplimientosproyecto newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Vrepcumplimientosproyecto[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcumplimientosproyecto|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Vrepcumplimientosproyecto patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcumplimientosproyecto[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcumplimientosproyecto findOrCreate($search, callable $callback = null, $options = [])
 */
class VrepcumplimientosproyectosTable extends Table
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

        $this->setTable('vrepcumplimientosproyectos');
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
            ->decimal('presupuesto')
            ->allowEmpty('presupuesto');

        $validator
            ->decimal('costo')
            ->requirePresence('costo', 'create')
            ->notEmpty('costo');

        $validator
            ->decimal('porciento')
            ->allowEmpty('porciento');

        return $validator;
    }
}

