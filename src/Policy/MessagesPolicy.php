<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\messages;
use Authorization\IdentityInterface;

/**
 * messages policy
 */
class messagesPolicy
{
    /**
     * Check if $user can add messages
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\messages $messages
     * @return bool
     */
    public function canAdd(IdentityInterface $user, messages $messages)
    {
        return true;
    }

    /**
     * Check if $user can edit messages
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\messages $messages
     * @return bool
     */
    public function canEdit(IdentityInterface $user, messages $messages)
    {
        return false;
    }

    /**
     * Check if $user can delete messages
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\messages $messages
     * @return bool
     */
    public function canDelete(IdentityInterface $user, messages $messages)
    {
        return $this->isRecipient($user,$messages);
    }

    /**
     * Check if $user can view messages
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\messages $messages
     * @return bool
     */
    public function canView(IdentityInterface $user, messages $messages)
    {
        return $this->isRecipient($user,$messages);
    }

    protected function isRecipient(IdentityInterface $user, messages $message)
    {
        return $message->recipientId === $user->getIdentifier();
    }
}
