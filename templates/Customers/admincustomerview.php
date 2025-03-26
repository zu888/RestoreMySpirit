<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
 */
?>

<?= $this->Html->charset() ?>

<!--Customer view as Admin-->

<aside class="column">
    <div class="side-nav" >
        <h4 style = "padding-bottom: 15px;"class="heading"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('Customers List'), ['action' => 'index'], ['class' => 'btn btn-primary']) ?>
        <?= $this->Html->link(__('Edit Details'), ['action' => 'admincustomeredit', $customer->id], ['class' => 'btn btn-primary']) ?>

        <?= $this->Form->postLink(__('Archive Account'), ['action' => 'admincustomerarchive', $customer->id], ['confirm' => __('Are you sure you want to archive this account? This cannot be undone, and will remove all information from the customer\'s record.'), 'class' => 'btn btn-primary']) ?>

    </div>
</aside>

<div class="column-responsive column-80">
    <div class="admins view content">
        <legend style = "padding-top: 20px;"><?= __('Customer Information') ?></legend>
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
            <tr>
                <th><?= __('Username') ?></th>
                <td><?= h($customer->username) ?></td>
            </tr>
            <tr>
                <th><?= __('Description') ?></th>
                <td><?= h($customer->description) ?></td>
            </tr>


            <tr style="display:none">
                <th><?= __('Id') ?></th>
                <td><?= $this->Number->format($customer->id) ?></td>
            </tr>
            </tr>
        </table>


