<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Availability $availability
 * @var string[]|\Cake\Collection\CollectionInterface $customers
 */

echo $this->Html->css('//cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css', ['block' =>true]);
echo $this->Html->script('//cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js', ['block' =>true]);

?>
<!--<div class="row">-->
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $availability->id],
                ['confirm' => __('Are you sure you want to delete this?', $availability->id), 'class' => 'btn btn-primary']
            ) ?>
            <?= $this->Html->link(__('List Availabilities'), ['action' => 'index'], ['class' => 'btn btn-primary']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="availabilities form content">
            <?= $this->Form->create($availability, ['novalidate' => true]) ?>
            <fieldset>
                <legend><?= __('Edit Availability') ?></legend>
                <?php
                    echo $this->Form->control('customer_id', ['options' => $customers, 'label' => 'Staff']);
                    echo $this->Form->control('start_time', ['type' => 'text', 'value' => date("Y-m-d H:i", strtotime($availability->start_time))]);
                    echo $this->Form->control('end_time', ['type' => 'text', 'value' => date("Y-m-d H:i", strtotime($availability->end_time))]);
//                    echo $this->Form->control('dayOfWeek');
//                    echo $this->Form->control('duration');
//                    echo $this->Form->control('bufferTime');
                ?>
            </fieldset>
            <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary float-right']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
<!--</div>-->


<script>
    $(document).ready(function() {
        //time picker for start time
        $('input#start-time').datetimepicker({
            format: 'Y-m-d H:i',
            step:30,

            onShow:function( ct ){
                this.setOptions({
                    maxDate:$('#end-time').val()?$('#end-time').val():false
                })
            }
        });

        //time picker for end time
        $('input#end-time').datetimepicker({
            format: 'Y-m-d H:i',
            step:30,

            onShow:function( ct ){
                this.setOptions({
                    minDate:$('#start-time').val()?$('#start-time').val():false
                })
            }
        });
    });
</script>

