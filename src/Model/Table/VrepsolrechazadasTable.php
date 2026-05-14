<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Vrepsolrechazadas Model
 *
 * @method \App\Model\Entity\Vrepsolrechazada get($primaryKey, $options = [])
 * @method \App\Model\Entity\Vrepsolrechazada newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Vrepsolrechazada[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Vrepsolrechazada|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Vrepsolrechazada patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepsolrechazada[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepsolrechazada findOrCreate($search, callable $callback = null, $options = [])
 */
class VrepsolrechazadasTable extends Table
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

        $this->setTable('vrepsolrechazadas');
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
            ->date('fecha_envio')
            ->requirePresence('fecha_envio', 'create')
            ->notEmpty('fecha_envio');

        $validator
            ->requirePresence('nombre_fichero', 'create')
            ->notEmpty('nombre_fichero');

        $validator
            ->integer('cantidad_copias')
            ->requirePresence('cantidad_copias', 'create')
            ->notEmpty('cantidad_copias');

        $validator
            ->requirePresence('especialidad', 'create')
            ->notEmpty('especialidad');

        $validator
            ->requirePresence('usuario', 'create')
            ->notEmpty('usuario');

        return $validator;
    }
}

