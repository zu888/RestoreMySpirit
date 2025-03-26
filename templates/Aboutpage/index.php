<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Aboutpage> $aboutpage
 */
?>
<div class="aboutpage index content">
    <?= $this->Html->link(__('New Aboutpage'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Aboutpage') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('title') ?></th>
                    <th><?= $this->Paginator->sort('titlesup') ?></th>
                    <th><?= $this->Paginator->sort('intro') ?></th>
                    <th><?= $this->Paginator->sort('number') ?></th>
                    <th><?= $this->Paginator->sort('email') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($aboutpage as $aboutpage): ?>
                <tr>
                    <td><?= $this->Number->format($aboutpage->id) ?></td>
                    <td><?= h($aboutpage->title) ?></td>
                    <td><?= h($aboutpage->titlesup) ?></td>
                    <td><?= h($aboutpage->intro) ?></td>
                    <td><?= h($aboutpage->number) ?></td>
                    <td><?= h($aboutpage->email) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $aboutpage->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $aboutpage->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $aboutpage->id], ['confirm' => __('Are you sure you want to delete # {0}?', $aboutpage->id)]) ?>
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
