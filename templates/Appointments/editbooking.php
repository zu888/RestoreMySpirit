<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Appointment $appointment
 * @var \Cake\Collection\CollectionInterface|string[] $services
 * @var \Cake\Collection\CollectionInterface|string[] $customers
 * @var \Cake\Collection\CollectionInterface|string[] $availabilities
 * @var \Cake\Collection\CollectionInterface|string[] $admins
 */

//debug($admins);
//echo $this->Html->css('styles.css');
echo $this->Html->script('/vendor/jquery-easing/jquery.easing.min.js');
echo $this->Html->script('/vendor/jquery/jquery.js', ['block' =>true]);


echo $this->Html->css('//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', ['block' =>true]);
echo $this->Html->script('//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['block' =>true]);


?>

<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <link href="https://fonts.googleapis.com/css?family=Raleway:400,700" rel="stylesheet">

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'cake']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>

    <style>
        body {
            background-color: #1D809F;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }


        body::after {
            content: "";
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            z-index: -1;
            opacity: 0.5;
            filter: brightness(50%);
        }



        .top-nav {
            background-color: rgba(255, 255, 255);
        }
    </style>
</head>
<body>

<main class="main">
    <div class="container">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </div>
</main>
<footer>
</footer>
</body>
</html>
<body id="page-top">
<div class="row">
    <aside class="column">
        <div class="side-nav" style="background-color: #fff; border-radius: 10px; padding-left: 20px; padding-top: 20px;">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('My Account'), ['controller' =>'Customers','action' => 'view'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('View Appointment'), ['action' => 'customerview', $appointment->id], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>

    <div class="column-responsive column-80">
        <div class="User form" style="background-color: white; border-radius: 10px; padding: 20px;">
            <?= $this->Form->create($appointment, ['novalidate' => true]) ?>
            <fieldset>
                <legend><?= __('Edit Appointment') ?></legend>
                <?php
                $paidornot = $appointment->payment;
                if(!$paidornot) {
                    echo $this->Form->control('service_id', ['options' => $services, 'empty' => '-- Select One Please --']);
                } else {
                    echo $this->Form->control('service_id', ['options' => $services, 'empty' => '-- Select One Please --', 'disabled'=>true]);
                }


                echo $this->Form->control('customer_admin', ['options' => $admins, 'label' => 'Preferred Staff', 'empty' => '-- Select One Please --']);
                echo $this->Form->control('start_time', ['options' => $availabilities, 'label' => 'Appointment Time']);




                echo $this->Form->control('end_time', ['options' => [], 'label' => false, 'hidden'=>true]);
                echo $this->Form->control('customer_id', ['options' => $customers, 'hidden'=>true, 'label'=>false]);
                echo $this->Form->control('availability_id', ['options' => [], 'label' => false, 'hidden'=>true]);
                ?>
            </fieldset>
            <?= $this->Html->link(__('Cancel'), ['controller' => 'Customers', 'action' => 'view']) ?>
            <?= $this->Form->button(__('Submit'), ['controller' => 'Customers', 'action' => 'view', 'class' => 'btn btn-primary float-right']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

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
                            // console.log(result);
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

        // autofill hidden information
        $('select#start-time').on('change', function() {
            //the selected staff/admin by the users
            var adminSelected = $('select#customer-admin').val();

            //the selected service by the users
            var serviceSelected = $('select#service-id').val();
            var startTime = $(this).val();

            if (adminSelected && serviceSelected){
                $.ajax({
                    url: "<?= $this->Url->build(['controller' => 'Appointments', 'action' => 'hiddenFormComplete']); ?>"+ "?adminId=" + adminSelected + "&serviceId=" + serviceSelected + "&appStartTime=" + startTime,
                    method: 'POST',
                    headers:{
                        'X-CSRF-Token': $('[name="_csrfToken"]').val()
                    },
                    success: function(result) {
                        if (result){
                            // console.log(result);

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
