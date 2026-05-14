<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Tipoimpresoras Model
 *
 * @property \Cake\ORM\Association\HasMany $Impresoras
 *
 * @method \App\Model\Entity\Tipoimpresora get($primaryKey, $options = [])
 * @method \App\Model\Entity\Tipoimpresora newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Tipoimpresora[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Tipoimpresora|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Tipoimpresora patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Tipoimpresora[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Tipoimpresora findOrCreate($search, callable $callback = null, $options = [])
 */
class TipoimpresorasTable extends Table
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

        $this->setTable('tipoimpresoras');
        $this->setDisplayField('nombre_area');
        $this->setPrimaryKey('id');

        $this->hasMany('Impresoras', [
            'foreignKey' => 'tipoimpresora_id'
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
            ->requirePresence('nombre_area', 'create')
            ->notEmpty('nombre_area');

        return $validator;
    }
}

