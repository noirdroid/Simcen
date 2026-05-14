<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Impresora Entity
 *
 * @property int $id
 * @property string $nombre_impresora
 * @property int $tipoimpresora_id
 * @property bool $funcionamiento
 * @property int $marca_id
 *
 * @property \App\Model\Entity\Tipoimpresora $tipoimpresora
 * @property \App\Model\Entity\Marca $marca
 * @property \App\Model\Entity\Solicitude[] $solicitudes
 * @property \App\Model\Entity\Formato[] $formatos
 */
class Impresora extends Entity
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
