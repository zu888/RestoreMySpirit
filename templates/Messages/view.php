<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Message $message
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav" style="padding-left: 15px;padding-top: 5px; background-color: #fff; border-radius: 5px;">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(__('Delete Message'), ['action' => 'delete', $message->id], ['confirm' => __('Are you sure you want to delete # {0}?', $message->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Messages'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?php
            $identity = $this->request->getAttribute('identity');
            //if the user is logged in or an admin, they can mark a message unread.
            if ($message->recipientId == $identity->id || in_array($identity->role, ['admin', 'superadmin'])):
                ?>
                <?= $this->Form->postLink(__('Mark Unread'), ['action' => 'markUnread', $message->id], ['class' => 'side-nav-item']) ?>
            <?php endif; ?>

            <?= $this->Html->link(__('Reply'), ['action' => 'reply', '?' => ['replyingTo' => $message->id]], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="messages view content">
            <h3><?= h($message->title) ?></h3>
            <table>
                <!--<tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($message->id) ?></td>
                </tr>-->

                    <th><?= __('Sent By') ?></th>
                    <td><?= $customers[$message->senderId] ?></td>
                <!--
                <tr>
                    <th><?= __('RecipientId') ?></th>
                    <td><?= $this->Number->format($message->recipientId) ?></td>
                </tr>-->

                    <th><?= __('Date') ?></th>
                    <td><?= h($message->sent) ?></td>

            </table>
            <!--<div class="text">
                <strong><?= __('Subject') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($message->title)); ?>
                </blockquote>
            </div>-->
            <div class="text">
                <!--<strong><?= __('Message') ?></strong>-->
                <blockquote>
                    <?= $this->Text->autoParagraph(h($message->body)); ?>
                </blockquote>
            </div>

            <?php if (!empty($previousMessages)): ?>
                <hr class="message-separator"> <!-- Add a horizontal line as a separator -->
                <?php $previousMessages = $previousMessages->toArray(); ?>
                <?php $reversedMessages = array_reverse($previousMessages); ?>
                <?php foreach ($reversedMessages as $previousMessage): ?>
                    <div class="previous-message">
                        <h4><?= h($previousMessage->title) ?></h4>
                        <table>
                            <th><?= __('Sent By') ?></th><td><?= $customers[$previousMessage->senderId] ?></td>
                            <th><?= __('Date') ?></th><td><?= h($previousMessage->sent) ?></td>
                        </table>
                        <hr class="message-separator"> <!-- Add a horizontal line as a separator -->
                        <blockquote>
                            <?= $this->Text->autoParagraph(h($previousMessage->body)); ?>
                        </blockquote>
                    </div>
                    <hr class="message-separator"> <!-- Add a horizontal line as a separator -->
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</div>

<style>
    .message-separator {
        margin: 20px 0; /* Add desired margin */
        border: none;
        border-top: 1px solid #ccc; /* Customize separator appearance */
    }
</style>
