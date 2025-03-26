<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $item
 */
?>
    <div class="column-responsive column-80">
        <div class="items form content">
            <?= $this->Form->create($homepage,['enctype'=>"multipart/form-data"]) ?>
            <fieldset>
                <legend style = "padding-top: 20px;"><?= __('Edit Homepage') ?></legend>
                <?php
                    echo $this->Form->control('page_title', ['label'=>"Page Title"]);
                    echo $this->Form->control('firstimg', ['label'=>"Frist Img", 'type'=>'file']);
                    echo $this->Form->control('secondimg', ['label'=>"Second Img", 'type'=>'file']);
                    echo $this->Form->control('secondtext', ['label'=>"Second Text"]);
                    // echo '<br>';
                    // echo $this->Form->control('img', ['type'=>'file','label'=>false
                    // ]);
                    // echo '<br>';
                    // echo $this->Form->control('description',['type'=>'textarea']);

                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
