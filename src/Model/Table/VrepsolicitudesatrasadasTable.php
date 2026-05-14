<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Vrepsolicitudesatrasadas Model
 *
 * @method \App\Model\Entity\Vrepsolicitudesatrasada get($primaryKey, $options = [])
 * @method \App\Model\Entity\Vrepsolicitudesatrasada newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Vrepsolicitudesatrasada[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Vrepsolicitudesatrasada|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Vrepsolicitudesatrasada patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepsolicitudesatrasada[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Vrepsolicitudesatrasada findOrCreate($search, callable $callback = null, $options = [])
 */
class VrepsolicitudesatrasadasTable extends Table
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

        $this->setTable('vrepsolicitudesatrasadas');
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

