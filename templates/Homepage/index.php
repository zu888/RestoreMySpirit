<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Homepage> $homepage
 */
?>
<div class="homepage index content">
    <?= $this->Html->link(__('New Homepage'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Homepage') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('page_title') ?></th>
                    <th><?= $this->Paginator->sort('firstimg') ?></th>
                    <th><?= $this->Paginator->sort('firsttext') ?></th>
                    <th><?= $this->Paginator->sort('secondimg') ?></th>
                    <th><?= $this->Paginator->sort('secondtext') ?></th>
                    <th><?= $this->Paginator->sort('servicetitle') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($homepage as $homepage): ?>
                <tr>
                    <td><?= $this->Number->format($homepage->id) ?></td>
                    <td><?= h($homepage->pagetitle) ?></td>
                    <td><?= h($homepage->firstimg) ?></td>
                    <td><?= h($homepage->firsttext) ?></td>
                    <td><?= h($homepage->secondimg) ?></td>
                    <td><?= h($homepage->secondtext) ?></td>
                    <td><?= h($homepage->servicetitle) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $homepage->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $homepage->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $homepage->id], ['confirm' => __('Are you sure you want to delete # {0}?', $homepage->id)]) ?>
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
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
