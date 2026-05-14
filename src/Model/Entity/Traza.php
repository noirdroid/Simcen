<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Traza Entity
 *
 * @property int $id
 * @property int $user_id
 * @property int $accione_id
 * @property string $Tabla
 * @property \Cake\I18n\Time $Fecha
 * @property string $idObjeto
 * @property bool $activo
 * @property string $ip
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Accione $accione
 */
class Traza extends Entity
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
