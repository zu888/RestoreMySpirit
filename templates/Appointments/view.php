<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Appointment $appointment
 * @var \Cake\Collection\CollectionInterface|string[] $adminNames
 */
?>
<!--<div class="row">-->
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Appointment'), ['action' => 'edit', $appointment->id], ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->postLink(__('Delete Appointment'), ['action' => 'delete', $appointment->id], ['confirm' => __('Are you sure you want to delete this?', $appointment->id), 'class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('List Appointments'), ['action' => 'index'], ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('New Appointment'), ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="appointments view content">
            <h3 style = "padding-top: 20px;">Appointment Details</h3>
            <table class="table">
                <tr>
                    <th><?= __('Appointment ID') ?></th>
                    <td><?= h($appointment->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Start Time') ?></th>
                    <td><?= h($appointment->start_time) ?></td>
                </tr>
                <tr>
                    <th><?= __('End Time') ?></th>
                    <td><?= h($appointment->end_time) ?></td>
                </tr>
                <tr>
                    <th><?= __('Service') ?></th>
                    <td><?= h($appointment->service->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Customer') ?></th>
                    <td><?= h($appointment->customer->first_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Staff') ?></th>
                    <td><?= h($adminNames[$appointment->customer_admin]) ?></td>
                </tr>
                <tr>
                    <th><?= __('Payment made?') ?></th>
                    <td><?= $appointment->payment ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Note') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph($appointment->note); ?>
                </blockquote>
            </div>
        </div>
    </div>
<!--</div>-->
