<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Homepage $homepage
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Homepage'), ['action' => 'edit', $homepage->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Homepage'), ['action' => 'delete', $homepage->id], ['confirm' => __('Are you sure you want to delete # {0}?', $homepage->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Homepage'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Homepage'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="homepage view content">
            <h3><?= h($homepage->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('page_title') ?></th>
                    <td><?= h($homepage->pagetitle) ?></td>
                </tr>
                <tr>
                    <th><?= __('Firstimg') ?></th>
                    <td><?= h($homepage->firstimg) ?></td>
                </tr>
                <tr>
                    <th><?= __('Firsttext') ?></th>
                    <td><?= h($homepage->firsttext) ?></td>
                </tr>
                <tr>
                    <th><?= __('Secondimg') ?></th>
                    <td><?= h($homepage->secondimg) ?></td>
                </tr>
                <tr>
                    <th><?= __('Secondtext') ?></th>
                    <td><?= h($homepage->secondtext) ?></td>
                </tr>
                <tr>
                    <th><?= __('Servicetitle') ?></th>
                    <td><?= h($homepage->servicetitle) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($homepage->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
