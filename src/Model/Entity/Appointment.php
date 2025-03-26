<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Appointment Entity
 *
 * @property int $id
 * @property int $customer_admin
 * @property \Cake\I18n\FrozenTime $start_time
 * @property \Cake\I18n\FrozenTime $end_time
 * @property int $service_id
 * @property int $customer_id
 * @property int $availability_id
 * @property string|null $note
 * @property bool|null $payment
 *
 * @property \App\Model\Entity\Service $service
 * @property \App\Model\Entity\Customer $customer
 * @property \App\Model\Entity\Availability $availability
 */
class Appointment extends Entity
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
        'customer_admin' => true,
        'start_time' => true,
        'end_time' => true,
        'service_id' => true,
        'customer_id' => true,
        'availability_id' => true,
        'note' => true,
        'payment' => true,
        'service' => true,
        'customer' => true,
        'availability' => true,
    ];
}
