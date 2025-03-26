<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Service Entity
 *
 * @property int $id
 * @property string $name
 * @property string $cost
 * @property time $duration
 * @property string $description
 * @property string|null $image
 * @property boolean $archived
 *
 * @property \App\Model\Entity\Appointment[] $appointments
 * @property \App\Model\Entity\Admin[] $admins
 */
class Service extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'name' => true,
        'cost' => true,
        'duration' => true,
        'description' => true,
        'appointments' => true,
        'admins' => true,
        'archived'=>true
    ];
}
