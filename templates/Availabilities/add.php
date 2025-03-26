<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Availability $availability
 * @var \Cake\Collection\CollectionInterface|string[] $customers
 */
echo $this->Html->css('//cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css', ['block' =>true]);
echo $this->Html->script('//cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js', ['block' =>true]);
echo $this->Html->script('//cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js', ['block' =>true]);

?>
<!--<div class="row">-->
    <div class="column-responsive column-80">
        <div class="availabilities form content">
            <?= $this->Form->create($availability, ['novalidate' => true]) ?>
            <fieldset>
                <legend><?= __('Add Availability') ?></legend>
                <?php
                    echo $this->Form->control('customer_id', ['options' => $customers, 'label' => 'Staff', 'empty' => '-- Select One Please --']);
                    echo $this->Form->control('start_time', ['type' => 'text']);
                    echo $this->Form->control('end_time', ['type' => 'text']);
//                    echo $this->Form->control('dayOfWeek', ['label' => 'Recurring Each Week?', 'type' => 'checkbox']);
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
            format:'Y-m-d H:i',
            step:30,
            // maxTime: ,

            onShow:function( ct ){
                this.setOptions({
                    maxDate:$('#end-time').val()?$('#end-time').val():false
                })
            },


            // onChangeDateTime:function(dp,$input){
            //     // Update the max date of end time picker
            //     console.log($input.val());
            //     $('input#end-time').datetimepicker({
            //         maxTime:$input.val()? $input.val():false
            //     });
            // }

        });

        //time picker for end time
        $('input#end-time').datetimepicker({
            format: 'Y-m-d H:i',
            step:30,
            // minTime: ,

            onShow:function( ct ){
                this.setOptions({
                    minDate:$('#start-time').val()?$('#start-time').val():false
                })
            },

            // onChangeDateTime:function(dp,$input){
            //     // Update the min date of start time picker
            //     $('input#start-time').datetimepicker({
            //         minTime:$input.val()? $input.val():false
            //     });
            // }
        });

        // // Get a reference to the checkbox element
        // const checkbox = document.getElementById('dayofweek');
        //
        // // Initialize a variable to hold the checkbox value
        // let checkboxValue = false;
        //
        // // Add an event listener to the checkbox element
        // checkbox.addEventListener('change', (event) => {
        //     // Update the variable with the new checkbox value
        //     checkboxValue = event.target.checked;
        //     if (checkboxValue === true){
        //         var startTime = Date.parse(document.getElementById('start-time').value);
        //
        //         if (startTime != null){
        //             console.log(startTime)
        //             var dayOfWeek = moment(startTime, 'DD/MM/YYYY');
        //             console.log(dayOfWeek);
        //         }
        //
        //     }
        //
        //
        //     console.log(checkboxValue);
        // });


    });
</script>

