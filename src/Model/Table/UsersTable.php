<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Users Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Role
 *
 * @method \App\Model\Entity\User get($primaryKey, $options = [])
 * @method \App\Model\Entity\User newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\User[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\User|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\User patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\User[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\User findOrCreate($search, callable $callback = null, $options = [])
 */
class UsersTable extends Table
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

        $this->setTable('users');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id');

        $this->belongsTo('Areas', [
            'foreignKey' => 'area_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Especialidades', [
            'foreignKey' => 'especialidade_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Roles', [
            'foreignKey' => 'role_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Tipousuarios', [
            'foreignKey' => 'tipousuario_id',
        ]);


        $this->hasMany('Solicitudes', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('Trazas', [
            'foreignKey' => 'user_id',
        ]);
    }
    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */

    /*public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->notEmpty('username', 'A username is required')
            ->notEmpty('password', 'A password is required')
            ->notEmpty('role_id', 'A role is required')
            ;
    }
     * 
     * 
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create'); // id field is not required when creating a new user

        $validator
            ->requirePresence('username', 'create')
            ->notEmpty('username')
            ->add('username', 'unique', ['rule' => 'validateUnique','message' => 'Ya existe este usuario', 'provider' => 'table'])
            ->requirePresence('nombre', 'create')
            ->notEmpty('nombre')
            ->add('nombre', 'unique', ['rule' => 'validateUnique','message' => 'Ya existe este usuario', 'provider' => 'table'])
            ->add('username',['sololetras' => ['rule'=>'sololetras','message'=>__('Solo puede contener letras'),'provider'=>'table']])
            ->add('nombre',['sololetras' => ['rule'=>'sololetras','message'=>__('Solo puede contener letras'),'provider'=>'table']]);
            //->add('nombre',['validarNombreApe' => ['rule'=>'validarNombreApe','message'=>__('Escriba el nombre completo correctamente'),'provider'=>'table']]);




        $validator
            ->notEmpty('area_id')
            ->notEmpty ('especialidade_id');

        $validator
            ->requirePresence('password', 'create')
            ->notEmpty('password', 'Teclee la contrasena', 'create')
            ->add('password', [
                'length' => [
                    'rule' => ['minLength', 8],
                    'message' => 'La contrasena debe contener al menos 8 caracteres.',
                ]
            ])
            ->add('password', 'custom', [
                'rule' => [$this, 'checkCharacters'],
                'message' => 'La contrasena debe tener numeros, mayusculas, minusculas y caracteres especiales'
            ])
            ->add('password', 'compareWith', [
                'rule' => ['compareWith', 'confirm_password'],
                'message' => 'Las contrasenas no coinciden.'
            ])

            ->notEmpty('npassword')
            ->add('npassword', [
                'length' => [
                    'rule' => ['minLength', 8],
                    'message' => 'La contrasena debe contener al menos 8 caracteres.',
                ]
            ])
            ->add('npassword', 'custom', [
                'rule' => [$this, 'checkCharacters'],
                'message' => 'La contrasena debe tener numeros, mayusculas, minusculas y caracteres especiales'
            ])
            ->add('npassword', 'compareWith', [
                'rule' => ['compareWith', 'confirm_password'],
                'message' => 'Las contrasenas no coinciden.'
            ]);


        /* $validator
             ->notEmpty('nombre')
             ->add('nombre',['sololetras' => ['rule'=>'sololetras','message'=>__('Solo puede contener letras'),'provider'=>'table']])
             ->add('nombre',['validarTexto' => ['rule'=>'validarTexto','message'=>__('Error, detectado tres o mas veces repetido el mismo caracter de forma consecutiva'),'provider'=>'table']]);
 */

        $validator
            ->requirePresence('role_id', 'create')
            ->notEmpty('role_id');


        return $validator;
    }

    public function checkCharacters($password, array $context)
    {
        // number
        if (!preg_match("#[0-9]#", $password)) {
            return false;
        }
        // Uppercase
        if (!preg_match("#[A-Z]#", $password)) {
            return false;
        }
        // lowercase
        if (!preg_match("#[a-z]#", $password)) {
            return false;
        }
        // special characters
        if (!preg_match("#\W+#", $password) ) {
            return false;
        }
        return true;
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
        $rules->add($rules->isUnique(['username']));
        $rules->add($rules->existsIn(['role_id'], 'Roles'));
        return $rules;
    }

    public function sololetras($value)
    {
        return (preg_match('/^[a-zA-Z. áéíóúÁÉÍÓÚñÑ‘]{1,}$/i', $value) == 1) && (trim($value) != '');

    }

    /* public function validarTexto($texto)
     {
         $letrasRepetidas = [];
         $maxRepetidas = 2;
 // Recorre cada letra del texto
         for ($i = 0; $i < strlen($texto); $i++) {
             $letra = strtolower($texto[$i]);
 // Verifica si la letra ya se encuentra en el array de letras repetidas
             if (array_key_exists($letra,
                 $letrasRepetidas)) {
                 $letrasRepetidas[$letra]++;
                 // Verifica si se ha excedido el mÃ¡ximo de repeiciones permitidas
                 if ($letrasRepetidas[$letra] > $maxRepetidas) {
                     return false;
                 }
             } else {
                 $letrasRepetidas[$letra] = 1;
             }
         }
         return true;
     }*/

     function validarNombreApe($nombre) {
        // Validar que solo contenga letras y espacios
        if(!preg_match("/^[a-zA-Z ]+$/", $nombre)) {
            return false;
        }

        // Validar que tenga un máximo de 2 apellidos
        $nombreArr = explode(" ", $nombre);
        if(count($nombreArr) > 3) {
            return false;
        }

        // Validar que las letras iniciales estén en mayúsculas
        foreach($nombreArr as $parte) {
            if(ctype_alpha($parte[0]) && $parte[0] != strtoupper($parte[0])) {
                return false;
            }
        }

        // Validar que no haya más de 3 caracteres consecutivos iguales
        $lastChar = "";
        $charCount = 1;
        foreach(str_split($nombre) as $char) {
            if($char == $lastChar) {
                $charCount++;
                if($charCount > 3) {
                    return false;
                }
            } else {
                $charCount = 1;
            }
            $lastChar = $char;
        }

        return true;
    }



}

