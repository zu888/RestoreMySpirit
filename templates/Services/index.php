<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Service> $services
 */
echo $this->Html->css('/vendor/datatables/dataTables.bootstrap4.min.css', ['block'=>true]);
echo $this->Html->script('/vendor/datatables/jquery.dataTables.min.js', ['block'=>true]);
echo $this->Html->script('/vendor/datatables/dataTables.bootstrap4.min.js', ['block'=>true]);
echo $this->Html->script('/js/demo/datatables-demo.js', ['block'=>true]);

?>


<div class="services index content">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h3 ><?= __('Services') ?></h3>
        <a href="<?=$this->Url->build(['action' => 'add'])?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus-circle fa-sm text-white-50"></i> New Service</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
            <tr>
<!--                <th>--><?php //= h('ID') ?><!--</th>-->
                <th><?= h('Name') ?></th>
                <th data-sortable="false"><?= h('Cost') ?></th>
                <th data-sortable="false"><?= h('Description') ?></th>
                <th data-sortable="false"><?= h('Duration') ?></th>
                <th data-sortable="false"><?= h('Image') ?></th>
                <th data-sortable="false" class="actions"><?= __('Actions') ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($services as $service): ?>
                <?php if (!$service->archived): ?>
                    <tr>
<!--                        <td>--><?php //= $this->Number->format($service->id) ?><!--</td>-->
                        <td><?= h($service->name) ?></td>
                        <td><?= '$' . $this->Number->format($service->cost) ?></td>
                        <td><?= h($service->description) ?></td>
                        <td>    <?= date('H:i', strtotime($service->duration)).'h' ?>
                        </td>
                        <td>
                            <?= $this->Html->image('../' .$service->image, [
                                'alt' => $service->name,
                                'style' => 'max-width: 100px; max-height: 100px;'
                            ]) ?>
                        </td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['action' => 'view', $service->id]) ?>
                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $service->id]) ?>
                            <?= $this->Form->postLink(__('Archive'), ['action' => 'archive', $service->id], ['confirm' => __('Are you sure you want to archive this service? This cannot be undone, and you will not be able to access this service again.', $service->id)]) ?>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>



<!--<div class="services index content">-->
<!--    --><?php //= $this->Html->link(__('New Service'), ['action' => 'add'], ['class' => 'button float-right']) ?>
<!--    <h3>--><?php //= __('Services') ?><!--</h3>-->
<!--    <div class="table-responsive">-->
<!--        <table>-->
<!--            <thead>-->
<!--                <tr>-->
<!--                    <th>--><?php //= $this->Paginator->sort('id') ?><!--</th>-->
<!--                    <th>--><?php //= $this->Paginator->sort('name') ?><!--</th>-->
<!--                    <th>--><?php //= $this->Paginator->sort('cost') ?><!--</th>-->
<!--                    <th class="actions">--><?php //= __('Actions') ?><!--</th>-->
<!--                </tr>-->
<!--            </thead>-->
<!--            <tbody>-->
<!--                --><?php //foreach ($services as $service): ?>
<!--                <tr>-->
<!--                    <td>--><?php //= $this->Number->format($service->id) ?><!--</td>-->
<!--                    <td>--><?php //= h($service->name) ?><!--</td>-->
<!--                    <td>--><?php //= $this->Number->format($service->cost) ?><!--</td>-->
<!--                    <td class="actions">-->
<!--                        --><?php //= $this->Html->link(__('View'), ['action' => 'view', $service->id]) ?>
<!--                        --><?php //= $this->Html->link(__('Edit'), ['action' => 'edit', $service->id]) ?>
<!--                        --><?php //= $this->Form->postLink(__('Delete'), ['action' => 'delete', $service->id], ['confirm' => __('Are you sure you want to delete # {0}?', $service->id)]) ?>
<!--                    </td>-->
<!--                </tr>-->
<!--                --><?php //endforeach; ?>
<!--            </tbody>-->
<!--        </table>-->
<!--    </div>-->
<!--    <div class="paginator">-->
<!--        <ul class="pagination">-->
<!--            --><?php //= $this->Paginator->first('<< ' . __('first')) ?>
<!--            --><?php //= $this->Paginator->prev('< ' . __('previous')) ?>
<!--            --><?php //= $this->Paginator->numbers() ?>
<!--            --><?php //= $this->Paginator->next(__('next') . ' >') ?>
<!--            --><?php //= $this->Paginator->last(__('last') . ' >>') ?>
<!--        </ul>-->
<!--        <p>--><?php //= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?><!--</p>-->
<!--    </div>-->
<!--</div>-->
