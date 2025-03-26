<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Appointment> $appointments
 * @var \Cake\Collection\CollectionInterface|string[] $adminNames
 */


echo $this->Html->css('/vendor/datatables/dataTables.bootstrap4.min.css', ['block'=>true]);
echo $this->Html->script('/vendor/datatables/jquery.dataTables.min.js', ['block'=>true]);
echo $this->Html->script('/vendor/datatables/dataTables.bootstrap4.min.js', ['block'=>true]);
echo $this->Html->script('/js/demo/datatables-demo.js', ['block'=>true]);

?>
<div class="appointments index content">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= __('Appointments') ?></h1>
        <a href="<?=$this->Url->build(['action' => 'add'])?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus-circle fa-sm text-white-50"></i> New Appointment</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th><?= h('ID') ?></th>
                    <th><?= h('Staff') ?></th>
                    <th><?= h('Appointment Time') ?></th>
                    <th><?= h('Service') ?></th>
                    <th><?= h('Customer') ?></th>
                    <th><?= h('Payment') ?></th>
                    <th data-sortable="false" class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $appointment): ?>
                <tr>
                    <td><?= h($appointment->id) ?></td>
                    <td><?= isset($adminNames[$appointment->customer_admin]) ? h($adminNames[$appointment->customer_admin]) : '' ?></td>
                    <td><?= h($appointment->start_time) ?></td>
                    <td><?= h($appointment->service->name) ?></td>
                    <td><?= h($appointment->customer->first_name)?></td>
                    <td><?= h($appointment->payment ? __('Yes') : __('No')) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $appointment->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $appointment->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $appointment->id], ['confirm' => __('Are you sure you want to delete this?', $appointment->id)]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
