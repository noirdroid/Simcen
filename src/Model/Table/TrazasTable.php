<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Trazas Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Users
 * @property \Cake\ORM\Association\BelongsTo $Acciones
 *
 * @method \App\Model\Entity\Traza get($primaryKey, $options = [])
 * @method \App\Model\Entity\Traza newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Traza[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Traza|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Traza patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Traza[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Traza findOrCreate($search, callable $callback = null, $options = [])
 */
class TrazasTable extends Table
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

        $this->setTable('trazas');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Acciones', [
            'foreignKey' => 'accione_id',
            'joinType' => 'INNER'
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
            ->allowEmpty('Tabla');

        $validator
            ->dateTime('Fecha')
            ->allowEmpty('Fecha');

        $validator
            ->allowEmpty('idObjeto');

        $validator
            ->boolean('activo')
            ->allowEmpty('activo');

        $validator
            ->allowEmpty('ip');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'));
        $rules->add($rules->existsIn(['accione_id'], 'Acciones'));

        return $rules;
    }
}

