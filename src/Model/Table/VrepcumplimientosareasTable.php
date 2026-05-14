<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Vrepcumplimientosareas Model
 *
 * @method \App\Model\Entity\Vrepcumplimientosarea get($primaryKey, $options = [])
 * @method \App\Model\Entity\Vrepcumplimientosarea newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Vrepcumplimientosarea[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcumplimientosarea|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Vrepcumplimientosarea patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcumplimientosarea[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepcumplimientosarea findOrCreate($search, callable $callback = null, $options = [])
 */
class VrepcumplimientosareasTable extends Table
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

        $this->setTable('vrepcumplimientosareas');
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
            ->requirePresence('nombre_area', 'create')
            ->notEmpty('nombre_area');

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

