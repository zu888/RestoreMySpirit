<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Service $service
 * @var string[]|\Cake\Collection\CollectionInterface $admins
 */

if (!empty($duration)) {
    $durationInMinutes = floatval($duration) * 60;
} else {
    $durationInMinutes = null;
}

?>
<div class="row">
    <aside class="column" style="display: block; width: 100%; margin-bottom: 10px; padding: 20px">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Services'), ['action' => '/index'], ['class' => 'btn btn-primary']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80" style="display: block; width: 100%; padding: 20px">
        <div class="services form content">
            <?= $this->Form->create($service, ['enctype'=>"multipart/form-data"]) ?>
            <fieldset>
                <legend><?= __('Add New Service') ?></legend>
                <?php
                echo $this->Form->control('name', [
                    'label' => 'Name',
                    'type' => 'text',
                    'required' => true,
                    'data-validation' => 'Please enter a valid name containing only letters, apostrophes, and spaces',
                ]);
                echo '<p class="help-block">A valid name containing only letters, apostrophes, and spaces is required.</p><br>';

                echo $this->Form->control('cost', [
                    'label' => 'Cost',
                    'type' => 'text',
                    'required' => true,
                    'data-validation' => 'Please enter a valid cost with only numbers. Do not include the dollar sign ($)',
                ]);
                echo '<p class="help-block">A valid cost with only numbers is required. Do not include the dollar sign ($).</p><br>';

                echo $this->Form->control('description', [
                    'label' => 'Description',
                    'type' => 'text',
                    'required' => true,
                    'data-validation' => 'Please enter a valid description.',
                ]);
                echo '<p class="help-block">A valid description is required.</p><br>';

                echo $this->Form->control('duration', [
                    'label' => 'Duration',
                    'type' => 'text',
                    'required' => true,
                    'data-validation' => 'Please enter a valid duration.',
                    'timeFormat' => 'HH:mm'
                ]);
                echo '<p class="help-block">A valid duration is required. Format is as HH:mm.</p><br>';


                echo $this->Form->label('image', 'Image');
                echo '<br>';
                if (!empty($service->image)) {
                    echo $this->Html->image($service->image);
                }

                echo $this->Form->control('img', [
                    'type' => 'file',
                    'label' => false,
                    'data-validation' => 'Please upload a valid image.',
                    'accept' => 'image/jpeg, image/png, image/gif, image/jpg',
                ]);
                echo '<p class="help-block">A valid image is required. Only JPG, JPEG, PNG, and GIF image types are accepted.</p><br>';
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit'),['class' => 'btn btn-primary']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<!-- Include jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Include jQuery Timepicker -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.13.18/jquery.timepicker.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.13.18/jquery.timepicker.min.js"></script>

<!--Duration time picker function-->
<script>
    $(document).ready(function(){
        $('#duration').timepicker({
            'timeFormat': 'H:i',
            'step': 15 // increment every 15 minutes
        });
    });
</script>
