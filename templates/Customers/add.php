<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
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
<div class="row">
    <aside class="column">
        <div class="side-nav" style="padding-left: 15px;padding-top: 5px; background-color: #fff; border-radius: 5px;"
        <?php if ($this->Identity->isLoggedIn()) : ?>

                  <?php else : ?>
            <!-- Menu items for non-logged in users -->
            <li class="sidebar-nav-item"><?php echo $this->Html->link('User Log in', ['controller' => 'Customers', 'action' => 'login']); ?></li>

        <?php endif; ?>  </div>
    </aside>

    <div class="column-responsive column-80">
        <div class="customers form content">
            <?= $this->Form->create($customer) ?>
            <fieldset>
                <legend><?= __('Register Customer') ?></legend>
                <?php
                echo $this->Form->control('first_name', [
                    'type' => 'text',
                    'required' => true,
                    'data-validation' => 'Please enter a valid first name containing only letters, hyphens, apostrophes, and spaces',
                ]);

                echo '<p class="help-block">Your first name should contain only letters, hyphens, apostrophes, and spaces. (Required)</p><br>';

                echo $this->Form->control('last_name', [
                    'type' => 'text',
                    'required' => true,
                    'data-validation' => 'Please enter a valid last name containing only letters, hyphens, apostrophes, and spaces',
                ]);

                echo '<p class="help-block">Your first name should contain only letters, hyphens, apostrophes, and spaces. (Required)</p><br>';
                echo PHP_EOL;
                echo $this->Form->control('email', [
                    'type' => 'email',
                    'required' => true,
                    'id' => 'email-input',
                    'data-validation' => 'Please enter a valid email address',
                ]);


                echo '<p class="help-block">You may enter a valid email address (e.g. test@example.com) (Required).</p><br>';
                echo PHP_EOL;
                echo $this->Form->control('phone_no', [
                    'type' => 'tel',
                    'required' => true,
                    'pattern' => '^[0-9]{10}$',//10 numbers
                    'data-validation' => 'Please enter a valid phone number',
                ]);

                echo '<p class="help-block">Your phone number should be 10 digits long (required).</p><br>';
                echo PHP_EOL;
                echo $this->Form->hidden('description');

                echo $this->Form->control('username', [
                    'type' => 'text',
                    'required' => true,
                    'id' => 'username-input',
                    'minLength' => 8,
                    'maxLength' => 50,
                    'data-validation' => 'Username should not be more than 50 characters long',
                ]);

                echo '<p class="help-block">Your username must be between 8 and 50 characters long (required).</p><br>';
                echo PHP_EOL;
                echo $this->Form->control('password', [
                    'type' => 'password',
                    'required' => true,
                    'data-validation' => 'Password must contain at least one uppercase letter, one lowercase letter, one digit/special character, and be at least 8 characters long',
                ]);
                echo '<p class="help-block">Your password must contain: at least one uppercase letter, one lowercase letter, one digit/special character, and be at least 8 characters long (required).</p><br>';
                echo PHP_EOL;

                echo $this->Form->control('permission to email you promotional material', [
                    'type' => 'checkbox',
                    'checked' => $customer->isCorrespondence(),
                ]);
                echo PHP_EOL;

                //honeypot field as antispam measure
                echo $this->Form->control('website', [
                    'type' => 'text',
                    'label' => false,
                    'div' => false,
                    'style' => 'display:none;',
                ]);

                // Set the role field to default value "customer"
                echo $this->Form->hidden('role', ['default' => 'customer']);


                // JavaScript code to validate form fields
                echo $this->Html->scriptBlock('

  // Get all form fields
  const formFields = document.querySelectorAll("form input, form select");

  // Add event listener to each form field
  formFields.forEach((field) => {
    field.addEventListener("blur", () => {
      // Get field value and validation message
      const value = field.value;
      let validationMessage = "";

      // Validate field value
      switch (field.name) {
        case "first_name":
          if (!/^[a-zA-Z\s\'\p{L}\-]+$/.test(value)) {
            validationMessage = "Please enter a valid first name containing only letters, hyphens, apostrophes, and spaces";
          }
          break;
        case "last_name":
          if (!/^[a-zA-Z\s\'-]+$/.test(value)) {
            validationMessage = "Please enter a valid last name containing only letters, hyphens, apostrophes, and spaces";
          }
          break;
        case "email":
         if (!/\S+@\S+\.\S+/.test(value)) {
validationMessage = "Please enter a valid email address";
            }
          break;
        case "phone_no":
          if (!/^[0-9]{10}$/.test(value)) {
            validationMessage = "Please enter a valid phone number";
          }
          break;
        case "username":
          if (value.length > 50) {
            validationMessage = "Username should not be more than 50 characters long";
          }
          break;
        case "password":
          if (!/(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*])(?=.{8,})/.test(value)) {
            validationMessage = "Password must contain at least one uppercase letter, one lowercase letter, one special character (!@#$%^&*), and be at least 8 characters long";
          }
          break;
        default:
          break;
      }

      // Remove any existing validation messages and red borders
      const existingMessage = field.parentNode.querySelector(".validation-message");
      if (existingMessage) {
        existingMessage.remove();
      }
      field.classList.remove("invalid");

      // Show validation message if there is one
      if (validationMessage) {
        // Field value is invalid, add red validation message
        const messageElement = document.createElement("div");
        messageElement.classList.add("validation-message");
        messageElement.style.color = "red";
        messageElement.textContent = validationMessage;
        field.parentNode.appendChild(messageElement);
        field.classList.add("invalid");
      }
    });
  });
');


                ?>

                <script>//email validation
                    document.getElementById('email-input').addEventListener('blur', function() {
                        var email = this.value;
                        if (email !== '') {
                            var xhr = new XMLHttpRequest();
                            xhr.open('GET', '/check-email/' + email);
                            xhr.onload = function() {
                                var response = JSON.parse(xhr.responseText);
                                if (response.exists) {
                                    alert('Email already exists in the database');
                                }
                            };
                            xhr.send();
                        }
                    });
                </script>


            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>

</div>

<!-- Bootstrap core JS-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Core theme JS-->
<script src="js/scripts.js"></script>
<?= $this->Html->script('/webroot/js/check-email-and-username.js') ?>
