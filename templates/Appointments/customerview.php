<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Appointment $appointment
 * @var \Cake\Collection\CollectionInterface|string[] $adminNames
 */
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
            <?= $this->Html->link(__('Edit Appointment'), ['action' => 'editbooking', $appointment->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('Make Payment'), ['controller'=>'Customers', 'action' => 'checkout',$appointment->id], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>





<div class="column-responsive column-80">
    <div class="appointments view content">
        <h3 style = "padding-top: 20px;">Appointment Details</h3>
        <table class="table">
            <tr>
                <th><?= __('Appointment Date') ?></th>
                <td><?= h($appointment->start_time->format('Y-m-d')) ?></td>
            </tr>
            <tr>
                <th><?= __('Appointment Time') ?></th>
                <td><?= h($appointment->start_time->format('g:i a')) ?></td>
            </tr>
            <tr>
                <th><?= __('Service') ?></th>
                <td><?= h($appointment->service->name) ?></td>
            </tr>
            <tr>
                <th><?= __('Staff') ?></th>
                <td><?= h($adminNames[$appointment->customer_admin]) ?></td>
            </tr>
            <tr>
                <th><?= __('Payment Made?') ?></th>
                <td><?= $appointment->payment ? __('Yes') : __('No'); ?></td>
            </tr>
        </table>


    </div>
</div>

<!--</div>-->
