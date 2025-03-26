<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Appointment> $appointments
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
                    <th><?= h('id') ?></th>
                    <th><?= h('date') ?></th>
                    <th><?= h('start_time') ?></th>
                    <th><?= h('end_time') ?></th>
                    <th><?= h('service_id') ?></th>
                    <th><?= h('customer_id') ?></th>
                    <th><?= h('admin_id') ?></th>
                    <th><?= h('availability_id') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $appointment): ?>
                <tr>
                    <td><?= $this->Number->format($appointment->id) ?></td>
                    <td><?= h($appointment->date) ?></td>
                    <td><?= h($appointment->start_time) ?></td>
                    <td><?= h($appointment->end_time) ?></td>
                    <td><?= $appointment->has('service') ? $this->Html->link($appointment->service->name, ['controller' => 'Services', 'action' => 'view', $appointment->service->id]) : '' ?></td>
                    <td><?= $appointment->has('customer') ? $this->Html->link($appointment->customer->id, ['controller' => 'Customers', 'action' => 'view', $appointment->customer->id]) : '' ?></td>
                    <td><?= $appointment->has('admin') ? $this->Html->link($appointment->admin->name, ['controller' => 'Admins', 'action' => 'view', $appointment->admin->id]) : '' ?></td>
                    <td><?= $this->Number->format($appointment->availability_id) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $appointment->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $appointment->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $appointment->id], ['confirm' => __('Are you sure you want to delete # {0}?', $appointment->id)]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
