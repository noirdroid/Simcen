<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Solicitude Entity
 *
 * @property int $id
 * @property \Cake\I18n\Time $fecha_envio
 * @property \Cake\I18n\Time $fecha_impresion
 * @property int $user_id
 * @property int $formato_id
 * @property int $estado_id
 * @property int $especialidade_id
 * @property int $impresora_id
 * @property string $nombre_fichero
 * @property int $cantidad_paginas
 * @property int $cantidad_copias
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Formato $formato
 * @property \App\Model\Entity\Estado $estado
 * @property \App\Model\Entity\Especialidade $especialidade
 * @property \App\Model\Entity\Impresora $impresora
 */
class Solicitude extends Entity
{

    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected $_accessible = [
        '*' => true,
        'id' => false
    ];
}
