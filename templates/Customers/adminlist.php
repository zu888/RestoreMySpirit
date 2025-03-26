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

<!--List all admins in the system-->

<div class="customers index content">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h3 ><?= __('Admins') ?></h3>
        <a href="<?=$this->Url->build(['action' => 'addadmin'])?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus-circle fa-sm text-white-50"></i> New Admin</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
            <tr>
<!--                <th>--><?php //= h('ID') ?><!--</th>-->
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
                        <?= $this->Html->link(__('View'), ['action' => 'viewadmin', $customer->id]) ?>
                        <?php $loggedInUserId = ($this->request->getAttribute('identity')->id); ?>
                        <?php $loggedInUserRole = ($this->request->getAttribute('identity')->role); ?>
                        <?php if ($customer->id == $loggedInUserId ||$loggedInUserRole == 'superadmin' ): ?>

                            <?= $this->Html->link(__('Edit'), ['action' => 'editadmin', $customer->id]) ?>
                            <?php if ($customer->id != $loggedInUserId): ?>
                            <?= $this->Form->postLink(__('Archive'), ['action' => 'admindelete', $customer->id], ['confirm' => __('Are you sure you want to Archive this account? This cannot be undone, and will archive all information from the admin\'s record.', $customer->id)]) ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
