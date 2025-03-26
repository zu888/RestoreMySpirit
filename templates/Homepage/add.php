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
            <?= $this->Html->link(__('List Homepage'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="homepage form content">
            <?= $this->Form->create($homepage) ?>
            <fieldset>
                <legend><?= __('Add Homepage') ?></legend>
                <?php
                    echo $this->Form->control('page_title');
                    echo $this->Form->control('firstimg');
                    echo $this->Form->control('firsttext');
                    echo $this->Form->control('secondimg');
                    echo $this->Form->control('secondtext');
                    echo $this->Form->control('servicetitle');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
