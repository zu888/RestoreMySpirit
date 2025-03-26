<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Appointment $appointment
 * @var string[]|\Cake\Collection\CollectionInterface $services
 * @var string[]|\Cake\Collection\CollectionInterface $customers
 * @var string[]|\Cake\Collection\CollectionInterface $availabilities
 * @var string[]|\Cake\Collection\CollectionInterface $admins
 *
 */
echo $this->Html->css('//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', ['block' =>true]);
echo $this->Html->script('//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['block' =>true]);
echo $this->Html->script('//cdn.ckeditor.com/ckeditor5/37.0.1/classic/ckeditor.js', ['block' =>true]);
echo $this->Html->css('//cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css', ['block' =>true]);
echo $this->Html->script('//cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js', ['block' =>true]);

?>
<!--<div class="row">-->
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $appointment->id],
                ['confirm' => __('Are you sure you want to delete this?', $appointment->id), 'class' => 'btn btn-primary']
            ) ?>
            <?= $this->Html->link(__('List Appointments'), ['action' => 'index'], ['class' => 'btn btn-primary']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="appointments form content">
            <?= $this->Form->create($appointment, ['novalidate' => true]) ?>
            <fieldset>
                <legend><?= __('Edit Appointment') ?></legend>
                <?php
                    echo $this->Form->control('service_id', ['options' => $services, 'empty' => '-- Select One Please --']);
                    echo $this->Form->control('customer_admin', ['options' => $admins, 'label' => 'Staff', 'empty' => '-- Select One Please --']);
                    echo $this->Form->control('start_time', ['options' => $availabilities, 'label' => 'Appointment Time']);
                    echo $this->Form->control('end_time', ['options' => [], 'label' => false, 'hidden'=>true]);
                    echo $this->Form->control('customer_id', ['options' => $customers, 'empty' => '-- Select One Please --']);
                    echo $this->Form->control('availability_id', ['options' => [], 'label' => false, 'hidden'=>true]);
                    echo $this->Form->control('note');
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
        $('select#customer-admin, select#service-id').on('change', function() {
            //the selected staff/admin by the users
            var adminSelected = $('select#customer-admin').val();

            //the selected service by the users
            var serviceSelected = $('select#service-id').val();

            if (adminSelected && serviceSelected){
                $.ajax({
                    url: "<?= $this->Url->build(['controller' => 'Appointments', 'action' => 'findAdminAvailabilities']); ?>"+ "?adminId=" + adminSelected + "&serviceId=" + serviceSelected,
                    method: 'POST',
                    headers:{
                        'X-CSRF-Token': $('[name="_csrfToken"]').val()
                    },
                    success: function(result) {
                        if (result){
                            console.log(result);
                            var appointmentTimeSelect = $('select#start-time');
                            // Clear previous list
                            appointmentTimeSelect.empty();

                            if (result.availableSlots.length == 0){
                                // if there is no available time for this staff
                                var emptyOption = $('<option>').attr('value', '').text('-- There is no available time for this staff, please select other staff --');
                                appointmentTimeSelect.append(emptyOption);
                            }else {
                                //add empty options so that we can have the on change appointment time to be triggered
                                var emptyOption = $('<option>').attr('value', '').text('-- Select appointment time --');
                                appointmentTimeSelect.append(emptyOption);
                            }

                            // Add new available time slots
                            result.availableSlots.forEach(function(slot) {
                                var option = $('<option>').attr('value', slot).text(slot);
                                appointmentTimeSelect.append(option);
                            });
                        }

                    }
                });
            }
        });

        // $('#admin-id').select2();
        ClassicEditor
            .create( document.querySelector( '#note' ),{
                removePlugins: ['CKFinderUploadAdapter', 'CKFinder', 'EasyImage', 'Image', 'ImageCaption', 'ImageStyle', 'ImageToolbar', 'ImageUpload', 'MediaEmbed'],
            } )
            .catch( error => {
                console.error( error );
            } );

        // autofill hidden information
        $('select#start-time').on('change', function() {
            //the selected staff/admin by the users
            var adminSelected = $('select#customer-admin').val();

            //the selected service by the users
            var serviceSelected = $('select#service-id').val();
            var startTime = $(this).val();

            console.log(adminSelected, serviceSelected, startTime);

            if (adminSelected && serviceSelected){
                $.ajax({
                    url: "<?= $this->Url->build(['controller' => 'Appointments', 'action' => 'hiddenFormComplete']); ?>"+ "?adminId=" + adminSelected + "&serviceId=" + serviceSelected + "&appStartTime=" + startTime,
                    method: 'POST',
                    headers:{
                        'X-CSRF-Token': $('[name="_csrfToken"]').val()
                    },
                    success: function(result) {
                        if (result){
                            console.log(result);

                            var availabilityIdSelect = $('select#availability-id');

                            availabilityIdSelect.empty();
                            var idOption = $('<option>').attr('value', result.availabilityId.id).text(result.availabilityId.id);
                            availabilityIdSelect.append(idOption);

                            var endTimeSelect = $('select#end-time');

                            endTimeSelect.empty();
                            var endTimeOption = $('<option>').attr('value', result.endTime).text(result.endTime);
                            endTimeSelect.append(endTimeOption);
                        }

                    }
                });
            }
        });

    });
</script>
