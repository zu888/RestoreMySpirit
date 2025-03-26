<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $item
 */
?>

<!--Add new product-->
    <div class="column-responsive column-80">
        <div class="items form content">
            <?= $this->Form->create($item,['enctype'=>"multipart/form-data"]) ?>
            <fieldset>
                <legend style=""><?= __('Add New Item') ?></legend>
                <?php
                    echo $this->Form->control('name');
                    echo '<p class="help-block">A valid name containing only letters, apostrophes, and spaces is required.</p><br>';
                    echo $this->Form->control('price');
                    echo '<p class="help-block">A valid price with only numbers is required. Do not include the dollar sign ($).</p><br>';
                    echo $this->Form->label('image', 'Image');
                    echo '<br>';

                    echo $this->Form->control('img', ['type'=>'file','label'=>false
                        ]);
                echo '<p class="help-block">A valid image is required. Only JPEG, PNG, and GIF image types are accepted.</p><br>';
                    echo $this->Form->control('description',['type'=>'textarea']);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
