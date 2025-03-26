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

<!--Customer login page-->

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

<div class="users form" style="background-color: white; border-radius: 10px; padding: 20px;">
    <?= $this->Flash->render() ?>
    <h3>Customer Login</h3>
    <?= $this->Form->create() ?>
    <fieldset>
        <?= $this->Form->control('username', ['required' => true]) ?>
        <?= $this->Form->control('password', [
            'required' => true,
            'type' => 'password', // Ensures that the password field is displayed as a password input
            'value' => '', // Resets the value to prevent displaying the hashed password
            'autocomplete' => 'off', // Prevents browser from automatically filling the password field with previously entered values
        ]) ?>
    </fieldset>
    <?= $this->Form->submit(__('Login'),['style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff']); ?>
    <?= $this->Form->end() ?>
    <?= $this->Html->link("Forgot Password? Reset here", ['controller' => 'Customers', 'action' => 'forgotpassword'], ['class' => 'btn btn-outline-dark']) ?>
    <div></div>
    <?= $this->Html->link("No account? Register here", ['controller' => 'Customers', 'action' => 'add'], ['class' => 'btn btn-outline-dark']) ?>

</div>


