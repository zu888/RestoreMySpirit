<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Availability Entity
 *
 * @property int $id
 * @property int $customer_id
 * @property int|null $dayOfWeek
 * @property \Cake\I18n\FrozenTime $start_time
 * @property \Cake\I18n\FrozenTime $end_time
 * @property int|null $duration
 * @property int|null $bufferTime
 *
 * @property \App\Model\Entity\Customer $customer
 * @property \App\Model\Entity\Appointment[] $appointments
 */
class Availability extends Entity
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
        'customer_id' => true,
        'dayOfWeek' => true,
        'start_time' => true,
        'end_time' => true,
        'duration' => true,
        'bufferTime' => true,
        'customer' => true,
        'appointments' => true,
    ];
}
