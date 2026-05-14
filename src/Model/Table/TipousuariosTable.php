<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Tipousuarios Model
 *
 * @property \Cake\ORM\Association\HasMany $Users
 * @property \Cake\ORM\Association\BelongsToMany $Clasificaciones
 *
 * @method \App\Model\Entity\Tipousuario get($primaryKey, $options = [])
 * @method \App\Model\Entity\Tipousuario newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Tipousuario[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Tipousuario|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Tipousuario patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Tipousuario[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Tipousuario findOrCreate($search, callable $callback = null, $options = [])
 */
class TipousuariosTable extends Table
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

        $this->setTable('tipousuarios');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id');

        $this->hasMany('Users', [
            'foreignKey' => 'tipousuario_id'
        ]);
        $this->belongsToMany('Clasificaciones', [
            'foreignKey' => 'tipousuario_id',
            'targetForeignKey' => 'clasificacione_id',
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

