<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Availability> $availabilities
 */

echo $this->Html->css('/vendor/datatables/dataTables.bootstrap4.min.css', ['block'=>true]);
echo $this->Html->script('/vendor/datatables/jquery.dataTables.min.js', ['block'=>true]);
echo $this->Html->script('/vendor/datatables/dataTables.bootstrap4.min.js', ['block'=>true]);
echo $this->Html->script('/js/demo/datatables-demo.js', ['block'=>true]);

?>
<div class="availabilities index content">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= __('Availabilities') ?></h1>
        <a href="<?=$this->Url->build(['action' => 'add'])?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus-circle fa-sm text-white-50"></i> New Availability</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th><?= h('Staff') ?></th>
                    <th><?= h('Start Time') ?></th>
                    <th><?= h('End Time') ?></th>
<!--                    <th>--><?php //= h('Day Of Week') ?><!--</th>-->
<!--                    <th>--><?php //= h('Duration') ?><!--</th>-->
<!--                    <th>--><?php //= h('BufferTime') ?><!--</th>-->
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($availabilities as $availability): ?>
                <tr>
                        <!--    need to fix !!!                -->
                    <td><?= h($availability->customer->first_name) ?></td>
                    <td><?= h($availability->start_time) ?></td>
                    <td><?= h($availability->end_time) ?></td>
<!--                    <td>--><?php //= $availability->dayOfWeek === null ? '' : $this->Number->format($availability->dayOfWeek) ?><!--</td>-->
<!--                    <td>--><?php //= h(($availability->start_time->diff($availability->end_time))->format('%H:%I:%S')) ?><!--</td>-->
<!--                    <td>--><?php //= $availability->bufferTime === null ? '' : $this->Number->format($availability->bufferTime) ?><!--</td>-->
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $availability->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $availability->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $availability->id], ['confirm' => __('Are you sure you want to delete this?', $availability->id)]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
