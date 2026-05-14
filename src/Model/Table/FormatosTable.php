<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Formatos Model
 *
 * @property \Cake\ORM\Association\HasMany $Solicitudes
 *
 * @method \App\Model\Entity\Formato get($primaryKey, $options = [])
 * @method \App\Model\Entity\Formato newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Formato[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Formato|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Formato patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Formato[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Formato findOrCreate($search, callable $callback = null, $options = [])
 */
class FormatosTable extends Table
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

        $this->setTable('formatos');
        $this->setDisplayField('nombre_formato');
        $this->setPrimaryKey('id');

        $this->hasMany('Solicitudes', [
            'foreignKey' => 'formato_id'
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
            ->requirePresence('nombre_formato', 'create')
            ->notEmpty('nombre_formato');

        $validator
            ->requirePresence('tamano_formato', 'create')
            ->notEmpty('tamano_formato');

        $validator
            ->notEmpty('costo_unitario_hoja');

        return $validator;
    }
}

