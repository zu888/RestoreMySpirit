<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Customer> $customers
 */

    echo $this->Html->css('/vendor/datatables/dataTables.bootstrap4.min.css', ['block'=>true]);
    echo $this->Html->script('/vendor/datatables/jquery.dataTables.min.js', ['block'=>true]);
    echo $this->Html->script('/vendor/datatables/dataTables.bootstrap4.min.js', ['block'=>true]);
    echo $this->Html->script('/js/demo/datatables-demo.js', ['block'=>true]);
?>

<!--Customer Index-->

<div class="customers index content">
    <h3><?= __('Customers') ?></h3>
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
<!--                    <th>--><?php //= h('ID') ?><!--</th>-->
                    <th><?= h('First Name') ?></th>
                    <th><?= h('Last Name') ?></th>
                    <th data-sortable="false"><?= h('Email') ?></th>
                    <th data-sortable="false"><?= h('Phone Number') ?></th>
                    <th data-sortable="false" class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $customer): ?>
                <tr>
<!--                    <td>--><?php //= $this->Number->format($customer->id) ?><!--</td>-->
                    <td><?= h($customer->first_name) ?></td>
                    <td><?= h($customer->last_name) ?></td>
                    <td><?= h($customer->email) ?></td>
                    <td><?= h($customer->phone_no) ?></td>

                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'admincustomerview', $customer->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'admincustomeredit', $customer->id]) ?>
                        <?= $this->Form->postLink(__('Archive'), ['action' => 'admincustomerarchive', $customer->id], ['confirm' => __('Are you sure you want to archive this account? This cannot be undone, and will remove all information from the customer\'s record.', $customer->id)]) ?>
                             </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
