<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Clasificaciones Model
 *
 * @property \Cake\ORM\Association\HasMany $Solicitudes
 * @property \Cake\ORM\Association\BelongsToMany $Tipousuarios
 *
 * @method \App\Model\Entity\Clasificacione get($primaryKey, $options = [])
 * @method \App\Model\Entity\Clasificacione newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Clasificacione[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Clasificacione|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Clasificacione patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Clasificacione[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Clasificacione findOrCreate($search, callable $callback = null, $options = [])
 */
class ClasificacionesTable extends Table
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

        $this->setTable('clasificaciones');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id');

        $this->hasMany('Solicitudes', [
            'foreignKey' => 'clasificacione_id'
        ]);
        $this->belongsToMany('Tipousuarios', [
            'foreignKey' => 'clasificacione_id',
            'targetForeignKey' => 'tipousuario_id',
            'joinTable' => 'clasificaciones_tipousuarios'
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

