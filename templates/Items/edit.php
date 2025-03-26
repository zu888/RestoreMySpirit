<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $item
 */
?>
    <aside class="column">
        <div class="side-nav">
            <h4 style = "padding-bottom: 15px;"class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Products List'), ['action' => 'adminindex'], ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $item->id],
                ['confirm' => __('Are you sure you want to delete this product?', $item->id), 'class' => 'btn btn-primary']
            ) ?>
        </div>


    </aside>
    <div class="column-responsive column-80">
        <div class="items form content">
            <?= $this->Form->create($item,['enctype'=>"multipart/form-data"]) ?>
            <fieldset>
                <legend style = "padding-top: 20px;"><?= __('Edit Item') ?></legend>
                <?php
                    echo $this->Form->control('name');
                    echo $this->Form->control('price');
                    echo $this->Form->label('image', 'Image');
                    echo '<br>';
                    echo $this->Form->control('img', ['type'=>'file','label'=>false
                    ]);
                    echo '<br>';
                    echo $this->Form->control('description',['type'=>'textarea']);

                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
