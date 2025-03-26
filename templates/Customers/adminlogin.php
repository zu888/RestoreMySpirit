<!DOCTYPE html>
<html>
<head>

<!--    Admin Login Page-->
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?php $this->assign('title', 'Admins') ?>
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

<div class="users form" style="background-color: white; border-radius: 10px; padding: 20px;">
    <?= $this->Flash->render() ?>
    <h3>Admin Login</h3>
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
    <?= $this->Form->submit(__('Login'),['id'=>'login-button','style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff']); ?>
    <?= $this->Html->link("Forgot Password? Reset here", ['controller' => 'Customers', 'action' => 'forgotpassword'], ['class' => 'btn btn-outline-dark']) ?>
    <?= $this->Form->end() ?>

<script>
    $(document).ready(function() {
        $('#login-button').click(function(event) {
            // Get the value of the role field
            var role = $('input[name="role"]:checked').val();

            // Check if the user is an admin or superadmin
            if (role == 'admin' || role == 'superadmin') {
                return true; // Allow the form to be submitted
            } else {
                // If the user is not an admin or superadmin, show the confirmation message box
                var confirmBox = confirm('You do not have admin or superadmin privileges. Are you sure you want to log in?');
                if (!confirmBox) {
                    event.preventDefault();
                    return false;
                } else {
                    window.location.href = '<?= $this->Url->build(['controller' => 'Pages', 'action' => 'display', 'home']) ?>'; // Redirect to the homepage
                }
            }
        });
    });
</script>
</div>







