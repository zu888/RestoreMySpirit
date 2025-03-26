<?php
/**
 * @var \App\View\AppView $this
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

<!--Change user password-->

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
<div class="row">
    <aside class="column">
        <div class="side-nav" style="background-color: #fff; border-radius: 10px; padding-left: 20px;">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('View Details'), ['action' => 'view'], ['class' => 'side-nav-item']) ?>
            </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="customers view content">
            <?= $this->Form->create() ?>
            <fieldset>
                <legend><?= __('Change Password') ?></legend>
                <?= $this->Form->control('Old Password', [
                    'type' => 'password',
                    'required' => true,
                    'value' => '',
                ]) ?>
                <?= $this->Form->control('New Password', [
                    'type' => 'password',
                    'required' => true,
                    'value' => '',
                    'data-validation' => 'Password must contain at least one uppercase letter, one lowercase letter, one digit, and be at least 8 characters long',
                    'pattern' => '^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$',
                ]) ?>
                <p class="help-block">A valid password containing at least one uppercase letter, one lowercase letter, one digit, and at least 8 characters long is required.

                <?= $this->Form->control('Confirm New Password', [
                    'type' => 'password',
                    'required' => true,
                    'value' => '',
                    'data-validation' => 'Password must contain at least one uppercase letter, one lowercase letter, one digit, and be at least 8 characters long',
                    'pattern' => '^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$',
                ]) ?>

            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
