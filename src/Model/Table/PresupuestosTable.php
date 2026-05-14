<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Presupuestos Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Areas
 * @property \Cake\ORM\Association\BelongsTo $Proyectos
 * @property \Cake\ORM\Association\BelongsTo $Meses
 *
 * @method \App\Model\Entity\Presupuesto get($primaryKey, $options = [])
 * @method \App\Model\Entity\Presupuesto newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Presupuesto[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Presupuesto|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Presupuesto patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Presupuesto[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Presupuesto findOrCreate($search, callable $callback = null, $options = [])
 */
class PresupuestosTable extends Table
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

        $this->setTable('presupuestos');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Areas', [
            'foreignKey' => 'area_id'
        ]);
        $this->belongsTo('Proyectos', [
            'foreignKey' => 'proyecto_id'
        ]);
        $this->belongsTo('Meses', [
            'foreignKey' => 'mese_id'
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
            ->decimal('valor')
            ->notEmpty('valor')
            ->notEmpty('proyecto_id');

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
        $rules->add($rules->existsIn(['area_id'], 'Areas'));
        $rules->add($rules->existsIn(['proyecto_id'], 'Proyectos'));
        $rules->add($rules->existsIn(['mese_id'], 'Meses'));
        $rules->add($rules->isUnique(['mese_id', 'proyecto_id', 'area_id'], ['message'=>'Ya ese proyecto tiene presuesto en ese mes']));

        return $rules;
    }
}

