<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SolicitudesFixture
 *
 */
class SolicitudesFixture extends TestFixture
{

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'fecha_envio' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '', 'precision' => null],
        'fecha_impresion' => ['type' => 'date', 'length' => null, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null],
        'user_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'formato_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'estado_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'especialidade_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'impresora_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'nombre_fichero' => ['type' => 'string', 'length' => 255, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'cantidad_paginas' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'cantidad_copias' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        '_indexes' => [
            'usuario_id' => ['type' => 'index', 'columns' => ['user_id'], 'length' => []],
            'estado_id' => ['type' => 'index', 'columns' => ['estado_id'], 'length' => []],
            'especialidade_id' => ['type' => 'index', 'columns' => ['especialidade_id'], 'length' => []],
            'impresora_id' => ['type' => 'index', 'columns' => ['impresora_id'], 'length' => []],
            'formato_id' => ['type' => 'index', 'columns' => ['formato_id'], 'length' => []],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
            'solicitudes_ibfk_1' => ['type' => 'foreign', 'columns' => ['user_id'], 'references' => ['users', 'id'], 'update' => 'restrict', 'delete' => 'restrict', 'length' => []],
            'solicitudes_ibfk_2' => ['type' => 'foreign', 'columns' => ['estado_id'], 'references' => ['estados', 'id'], 'update' => 'restrict', 'delete' => 'restrict', 'length' => []],
            'solicitudes_ibfk_3' => ['type' => 'foreign', 'columns' => ['especialidade_id'], 'references' => ['especialidades', 'id'], 'update' => 'restrict', 'delete' => 'restrict', 'length' => []],
            'solicitudes_ibfk_4' => ['type' => 'foreign', 'columns' => ['impresora_id'], 'references' => ['impresoras', 'id'], 'update' => 'restrict', 'delete' => 'restrict', 'length' => []],
            'solicitudes_ibfk_5' => ['type' => 'foreign', 'columns' => ['formato_id'], 'references' => ['formatos', 'id'], 'update' => 'restrict', 'delete' => 'restrict', 'length' => []],
        ],
        '_options' => [
            'engine' => 'InnoDB',
            'collation' => 'utf8_general_ci'
        ],
    ];
    // @codingStandardsIgnoreEnd

    /**
     * Records
     *
     * @var array
     */
    public $records = [
        [
            'id' => 1,
            'fecha_envio' => '2022-07-12',
            'fecha_impresion' => '2022-07-12',
            'user_id' => 1,
            'formato_id' => 1,
            'estado_id' => 1,
            'especialidade_id' => 1,
            'impresora_id' => 1,
            'nombre_fichero' => 'Lorem ipsum dolor sit amet',
            'cantidad_paginas' => 1,
            'cantidad_copias' => 1
        ],
    ];
}
