<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\IdentityInterface;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * Customer Entity
 *
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string|null $email
 * @property string $phone_no
 * @property string|null $description
 * @property string $username
 * @property string $password
 * @property string $role
 * @property string $nonce
 * @property \Cake\I18n\FrozenTime $nonce_expiry
 * @property boolean $correspondence
 * @property \App\Model\Entity\Appointment[] $appointments
 */
class Customer extends Entity implements IdentityInterface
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
        'first_name' => true,
        'last_name' => true,
        'email' => true,
        'phone_no' => true,
        'description' => true,
        'username' => true,
        'password' => true,
        'appointments' => true,
        'correspondence' => true,
        'nonce' => true,
        'expiry' => true,
        'role' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @return string the password hashed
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

    /**
     * @return string
     */
    public function getFirstName(): string
    {
        return $this->first_name;
    }

    /**
     * @return string
     */
    public function getLastName(): string
    {
        return $this->last_name;
    }

    /**
     * @return string|null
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
        return $this->phone_no;
    }

    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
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
        return $this->password;
    }

    /**
     * @return Appointment[]
     */
    public function getAppointments(): array
    {
        return $this->appointments;
    }

    public function getRole(): string{
        return $this->role;
    }

    public function isCorrespondence(): bool
    {
        //return $this->correspondence;
        return isset($this->correspondence) ? (bool)$this->correspondence : false;

    }


}
