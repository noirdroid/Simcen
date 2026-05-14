<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Presupuesto Entity
 *
 * @property int $id
 * @property int $area_id
 * @property int $proyecto_id
 * @property int $mese_id
 * @property float $valor
 *
 * @property \App\Model\Entity\Area $area
 * @property \App\Model\Entity\Proyecto $proyecto
 * @property \App\Model\Entity\Mese $mese
 */
class Presupuesto extends Entity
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
