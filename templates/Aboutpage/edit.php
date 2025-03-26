<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $item
 */
?>
    <div class="column-responsive column-80">
        <div class="items form content">
            <?= $this->Form->create($aboutpage) ?>
            <fieldset>
                <legend style = "padding-top: 20px;"><?= __('Edit Aboutpage') ?></legend>
                <?php
                   
                    echo $this->Form->control('title', ['label'=>"Title"]);
                    echo $this->Form->control('intro', ['label'=>"Intro",'type'=>"textarea"]);
                    echo $this->Form->control('number', [
                        'label'=>"Phone Number",
                        'type'=>'text',
                        'maxLength'=>10,
                        'pattern'=>'^[0-9]{10}$', 
                    ]);
                    echo $this->Form->control('email', ['label'=>"Email"]);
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
