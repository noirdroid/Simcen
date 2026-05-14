<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Vrepsolicitudesatrasada Entity
 *
 * @property int $id
 * @property \Cake\I18n\Time $fecha_envio
 * @property string $nombre_fichero
 * @property int $cantidad_copias
 * @property string $especialidad
 * @property string $usuario
 */
class Vrepsolicitudesatrasada extends Entity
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
