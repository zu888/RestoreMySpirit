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
            <?= $this->Html->link(__('List Aboutpage'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="aboutpage form content">
            <?= $this->Form->create($aboutpage) ?>
            <fieldset>
                <legend><?= __('Add Aboutpage') ?></legend>
                <?php
                    echo $this->Form->control('title');
                    echo $this->Form->control('titlesup');
                    echo $this->Form->control('intro');
                    echo $this->Form->control('number');
                    echo $this->Form->control('email');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
