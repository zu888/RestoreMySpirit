<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Customer;
use Authorization\IdentityInterface;

/**
 * Customer policy
 */
class CustomerPolicy
{
    /**
     * Check if $user can add Customer
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Customer $customer
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Customer $customer)
    {
        return false;
    }

    /**
     * Check if $user can edit Customer
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Customer $customer
     * @return bool
     */
    public function canEdit(IdentityInterface $user, Customer $customer)
    {
        return $this->isUser($user, $customer);
    }

    public function canEditadmin(IdentityInterface $user, Customer $customer)
    {
        return $this->isUser($user, $customer);
    }

    public function canAdmincustomeredit(IdentityInterface $user, Customer $customer){
         return $this->isUser($user, $customer);
    }

    /**
     * Check if $user can delete Customer
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Customer $customer
     * @return bool
     */
    public function canDelete(IdentityInterface $user, Customer $customer)
    {
        return $this->isUser($user, $customer);
    }

    /**
     * Check if $user can view Customer
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Customer $customer
     * @return bool
     */
    public function canView(IdentityInterface $user, Customer $customer)
    {
        return $this->isUser($user, $customer);
    }

    /**
     * Gets the user's identifier
     *
     * @param \Authorization\IdentityInterface $user
     * @param \App\Policy\CustomerPolicy $customer
     * @return bool
     */
    protected function isUser(IdentityInterface $user, Customer $customer)
    {
        return $customer->id === $user->getIdentifier();
    }
    public function isAdmin(IdentityInterface $user)
    {
        // Update this logic based on your application's authentication and authorization rules
        // For example, assuming 'role' is a property of the $user object that represents the user's role
        return $user->role === 'admin';
    }

}
