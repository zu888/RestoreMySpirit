<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Message> $messages
 */
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<div class="messages index content">
    <?php if ($this->Identity->get('role') === 'admin' || $this->Identity->get('role') === 'superadmin')://if user is admin, loads C, U, and D action buttons?>
        <?= $this->Html->link(__('Write new message'), ['action' => 'add'], ['class' => 'button float-right', 'style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff']) ?>
 <?php else : ?>
        <?= $this->Html->link(__('Contact us now'), ['action' => 'add'], ['class' => 'button float-right', 'style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff']) ?>
    <?php endif; ?>

    <?= $this->Form->button(__('Show unread messages only'), ['id' => 'toggleUnreadButton', 'class' => 'button float-right' , 'style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff; margin-right: 10px']) ?>
    <h3><?= __('Your messages') ?></h3>
    <?php if ($this->Identity->get('role') === 'admin' || $this->Identity->get('role') === 'superadmin'): //if user is admin, loads C, U, and D action buttons?>
        <div class="search-box">
            <?= $this->Form->create(null, ['type' => 'get', 'url' => ['controller' => 'Messages', 'action' => 'index']]) ?>
            <?= $this->Form->control('search', ['label' => false, 'placeholder' => 'Search messages by sender and receiver']) ?>
            <?= $this->Form->button(__('Search'), ['class' => 'button', 'style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff; margin-right: 10px']) ?>
            <?= $this->Form->end() ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">

        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('title') ?></th>
                    <th><?= $this->Paginator->sort('Date') ?></th>
                    <th><?= $this->Paginator->sort('From') ?></th>
                    <th><?= $this->Paginator->sort('To') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($messages as $message): ?>
                <?php
                //This section manages access to messages, customers can only
                //access their own messages.
                // Check if the message is sent or received by the user
                $userId = $this->request->getAttribute('identity')->id;
                if ($this->request->getAttribute('identity')->role == 'customer') {
                    // Skip messages that are not sent to or received by this customer (not applicable to admins)
                    $userId = $this->request->getAttribute('identity')->id;
                    if ($message->senderId != $userId && $message->recipientId != $userId) {
                        continue; // Skip this message
                    }
                }
                ?>
                <tr  <?php if ($message->unread&&$message->recipientId === $userId) { echo 'style="background-color: lightblue"'; } //if unread, colour message blue?>>

                    <td><?= h($message->title) ?></td>
                    <td><?= h($message->sent) ?></td>
                    <td>
                        <?php //this section will rename the sender if the user is the sender.
                        foreach ($customers as $customerId => $customerName) {
                            if ($customerId == $message->senderId) {
                                $senderName = $customerName;
                                break;
                            }
                        }
                        if ($senderName) {//checking if the sender is the user, changes the value of sender if so.
                            if ($this->request->getAttribute('identity')->id == $message->senderId) {
                                echo h('You');
                            } else {
                                echo h($senderName);
                            }
                        }

                        ?>
                    </td>
                    <td>
                        <?php //this section will rename the recipient if the user is the recipient.
                        foreach ($customers as $customerId => $customerName) {
                            if ($customerId == $message->recipientId) {
                                $recipientName = $customerName;
                                break;
                            }
                        }
                        if ($recipientName) {//checking if the recipient is the user, changes the value of recipient if so.
                            if ($this->request->getAttribute('identity')->id == $message->recipientId) {
                                echo h('You');
                            } else {
                                echo h($recipientName);
                            }
                        }

                        ?>
                    </td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $message->id]) ?>
                       </td>
                </tr>
            <?php endforeach; ?>


            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
         </div>
</div>
<script>//JS for toggle unread button.
    $(document).ready(function () {
        var button = $('#toggleUnreadButton');
        var allMessagesVisible = false;

        // Add click event listener to the toggle button
        button.click(function () {
            // Toggle the visibility of read and unread messages
            $('tr:not(:first):not([style*="background-color: lightblue"])').toggle();

            // Update button text based on the current state
            if (allMessagesVisible) {
                button.text('Show unread messages only');
            } else {
                button.text('Show all messages');
            }
            allMessagesVisible = !allMessagesVisible;
        });
    });

</script>

