<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\IdentityInterface;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * Admin Entity
 *
 * @property int $id
 * @property string $name
 * @property string|null $email
 * @property string|null $phoneno
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property string $username
 * @property string $password
 *
 * @property \App\Model\Entity\Appointment[] $appointments
 * @property \App\Model\Entity\Availability[] $availabilities
 * @property \App\Model\Entity\Service[] $services
 */
class Admin extends Entity implements IdentityInterface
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
        'email' => true,
        'phoneno' => true,
        'created' => true,
        'modified' => true,
        'username' => true,
        'password' => true,
        'appointments' => true,
        'availabilities' => true,
        'services' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected function _setPassword(string $password): string
    {
        $hasher = new DefaultPasswordHasher();
        return $hasher->hash($password);
    }
    protected $_hidden = [
        'password',
    ];

    public function getIdentifier()
    {
        return $this->id;
    }
    public function getOriginalData()
    {
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }
    /**
     * @return string
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }
    /**
     * @return string
     */
    public function getPhoneNo(): string
    {
        return $this->phoneno;
    }

    /**
     * @return string
     */
    public function getUsername(): string
    {
        return $this->username;
    }

    /**
     * @return string
     */

    public function getPassword(): string
    {
        $hasher = new DefaultPasswordHasher();
        return $hasher->hash($this->password);
    }
}
