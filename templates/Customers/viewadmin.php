<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
 */
?>

<!--View admin-->

<?= $this->Html->charset() ?>

    <aside class="column">
        <div class="side-nav" >
            <h4 style = "padding-bottom: 15px;"class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Admins List'), ['action' => 'adminlist'], ['class' => 'btn btn-primary']) ?>
            <?php $loggedInUserId = ($this->request->getAttribute('identity')->id); ?>
            <?php $loggedInUserRole = ($this->request->getAttribute('identity')->role); ?>
            <?php if ($loggedInUserRole == 'admin'||$loggedInUserRole == 'superadmin'): ?>
                <?= $this->Html->link(__('Edit Details'), ['action' => 'editadmin', $customer->id], ['class' => 'btn btn-primary']) ?>
                <?php if ($customer->id != $loggedInUserId): ?>
                    <?= $this->Form->postLink(
                    __('Archive Account'),
                    ['action' => 'admindelete', $customer->id],
                    ['confirm' => __('Are you sure you want to Archive this account? This cannot be undone, and will archive all information from the admin\'s record.', $customer->id), 'class' => 'btn btn-primary']
                    ) ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </aside>

    <div class="column-responsive column-80">
        <div class="admins view content">
            <legend style = "padding-top: 20px;"><?= __('Admin Information') ?></legend>
            <table class="table">
                <tr>
                    <th><?= __('First Name') ?></th>
                    <td><?= h($customer->first_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Last Name') ?></th>
                    <td><?= h($customer->last_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($customer->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Phone Number') ?></th>
                    <td><?= h($customer->phone_no) ?></td>
                </tr>
                <tr >
                    <th><?= __('Username') ?></th>
                    <td><?= h($customer->username) ?></td>
                </tr>
                <tr style="display:none">
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($customer->id) ?></td>
                </tr>
                </tr>
            </table>

