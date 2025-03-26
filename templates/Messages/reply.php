<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Message $message
 * @var \App\Model\Table\CustomersTable $customers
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
<?php $loggedInUserRole = ($this->request->getAttribute('identity')->role); ?>
<?php if ($loggedInUserRole == 'admin' || $loggedInUserRole == 'superadmin') ://if the user is an admin, let them decide who they are sending a message to.?>
    <div class="row">
        <aside class="column">
            <div class="side-nav" style="padding-left: 15px;padding-top: 5px; background-color: #fff; border-radius: 5px;">
                <h4 class="heading"><?= __('Actions') ?></h4>
                <?= $this->Html->link(__('Your Messages'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            </div>
        </aside>
        <div class="column-responsive column-80">
            <div class="messages form content">
                <?= $this->Form->create($message) ?>
                <fieldset >
                    <legend ><?= __('New Message') ?></legend>
                    <?php
                    echo $this->Form->label('subject', 'Subject');
                    echo $this->Form->text('title', [
                        'maxlength' => 100,
                        'label' => false,
                        'id' => 'subject',
                        'required' => true,
                        'readonly' => true,
                        'value' => $message->title
                    ]);


                    echo $this->Form->label('message', 'Message');
                    echo $this->Form->control('body', [
                        'maxlength' => 2000,
                        'label' => false,
                        'id' => 'message',
                        'required' => true
                    ]);

                    echo $this->Form->hidden('sent');
                    echo $this->Form->hidden('senderId');
                    echo $this->Form->hidden('recipient_id', ['options' => $customers]);
                    //$customers comes from the MessagesController, and is a list of all customer names.
                    ?>
                </fieldset>
                <?= $this->Form->button(__('Submit'), ['style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff']) ?>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
<?php else ://if the user is a customer, the message will automatically be sent to an admin account. ?>
    <div class="row">
        <aside class="column">
            <div class="side-nav" style="padding-left: 15px;padding-top: 5px; background-color: #fff; border-radius: 5px;">
                <h4 class="heading"><?= __('Actions') ?></h4>
                <?= $this->Html->link(__('Your Messages'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            </div>
        </aside>
        <div class="column-responsive column-80">
            <div class="messages form content">
                <?= $this->Form->create($message) ?>
                <fieldset>
                    <legend><?= __('Contact our team below:') ?></legend>
                    <?php
                    echo $this->Form->label('subject', 'Subject');
                    echo $this->Form->text('title', [
                        'maxlength' => 100,
                        'label' => false,
                        'id' => 'subject',
                        'required' => true,
                        'readonly' => true,
                        'value' => $title
                    ]);


                    echo $this->Form->label('message', 'Message');
                    echo $this->Form->control('body', [
                        'maxlength' => 2000,
                        'label' => false,
                        'id' => 'message',
                        'required' => true
                    ]); echo $this->Form->hidden('sent');
                    echo $this->Form->hidden('senderId');
                    echo $this->Form->hidden('recipientId');

                    ?>
                </fieldset>
                <?= $this->Form->button(__('Submit'), ['style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff']) ?>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>



<?php endif ?>
