<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Homepage Entity
 *
 * @property int $id
 * @property string $page_title
 * @property string $firstimg
 * @property string $firsttext
 * @property string $secondimg
 * @property string $secondtext
 * @property string $servicetitle
 */
class Homepage extends Entity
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
        'page_title'=>true,
        'firstimg' => true,
        'firsttext' => true,
        'secondimg' => true,
        'secondtext' => true,
        'servicetitle' => true,
    ];
}
