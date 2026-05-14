<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Motivosrechazos Model
 *
 * @property \Cake\ORM\Association\HasMany $Solicitudes
 *
 * @method \App\Model\Entity\Motivosrechazo get($primaryKey, $options = [])
 * @method \App\Model\Entity\Motivosrechazo newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Motivosrechazo[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Motivosrechazo|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Motivosrechazo patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Motivosrechazo[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Motivosrechazo findOrCreate($search, callable $callback = null, $options = [])
 */
class MotivosrechazosTable extends Table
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

        $this->setTable('motivosrechazos');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id');

        $this->hasMany('Solicitudes', [
            'foreignKey' => 'motivosrechazo_id'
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
            ->integer('id')
            ->allowEmpty('id', 'create');

        $validator
            ->requirePresence('nombre', 'create')
            ->notEmpty('nombre');

        return $validator;
    }
}

