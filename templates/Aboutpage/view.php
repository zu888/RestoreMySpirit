<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Aboutpage $aboutpage
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Aboutpage'), ['action' => 'edit', $aboutpage->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Aboutpage'), ['action' => 'delete', $aboutpage->id], ['confirm' => __('Are you sure you want to delete # {0}?', $aboutpage->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Aboutpage'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Aboutpage'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="aboutpage view content">
            <h3><?= h($aboutpage->title) ?></h3>
            <table>
                <tr>
                    <th><?= __('Title') ?></th>
                    <td><?= h($aboutpage->title) ?></td>
                </tr>
                <tr>
                    <th><?= __('Titlesup') ?></th>
                    <td><?= h($aboutpage->titlesup) ?></td>
                </tr>
                <tr>
                    <th><?= __('Intro') ?></th>
                    <td><?= h($aboutpage->intro) ?></td>
                </tr>
                <tr>
                    <th><?= __('Number') ?></th>
                    <td><?= h($aboutpage->number) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($aboutpage->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($aboutpage->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
