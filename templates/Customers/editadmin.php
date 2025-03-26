<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
 */
?>

<!--Edit admin-->

<aside class="column">
    <div class="side-nav">
        <h4 style = "padding-bottom: 15px;"class="heading"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('Admins List'), ['action' => 'adminlist'], ['class' => 'btn btn-primary']) ?>
        <?= $this->Html->link(__('View Details'), ['action' => 'viewadmin',$customer->id], ['class' => 'btn btn-primary']) ?>
        <?php $loggedInUserId = ($this->request->getAttribute('identity')->id); ?>
        <?php if ($customer->id != $loggedInUserId): ?>
            <?= $this->Form->postLink(
                    __('Archive Account'),
                    ['action' => 'admindelete', $customer->id],
                    ['confirm' => __('Are you sure you want to Archive this account? This cannot be undone, and will archive all information from the admin\'s record.', $customer->id), 'class' => 'btn btn-primary']
                ) ?>
        <?php endif; ?>
    </div>
</aside>


    <div class="column-responsive column-80">
        <div class="admins form content">
            <?= $this->Form->create($customer) ?>
            <fieldset>
                <legend style = "padding-top: 20px;"><?= __('Edit admin') ?></legend>
                <?php

                echo $this->Form->control('first_name', [
                    'label'=> 'First Name',
                    'type' => 'text',
                    'required' => true,
                    'data-validation' => 'Please enter a valid first name containing only letters, hyphens, apostrophes, and spaces',
                ]);

                echo $this->Form->control('last_name', [
                    'label'=> 'Last Name',
                    'type' => 'text',
                    'required' => true,
                    'data-validation' => 'Please enter a valid last name containing only letters, hyphens, apostrophes, and spaces',
                ]);

                echo $this->Form->control('email', [
                    'label'=> 'Email',
                    'type' => 'email',
                    'required' => true,
                    'id' => 'email-input',
                    'data-validation' => 'Please enter a valid email address',
                ]);

                echo $this->Form->control('phone_no', [
                    'label'=> 'Phone Number',
                    'type' => 'tel',
                    'required' => true,
                    'pattern' => '^[0-9]{10}$',
                    'data-validation' => 'Please enter a valid phone number',
                ]);

                echo $this->Form->hidden('description');

                echo $this->Form->control('username', [
                    'label'=> 'Username',
                    'type' => 'text',
                    'required' => true,
                    'id' => 'username-input',
                    'maxLength' => 50,
                    'minLength' => 8,
                    'data-validation' => 'Username should not be more than 50 characters long',
                ]);

                echo $this->Form->control('Confirm Password', [
                    'label'=> 'Password',
                    'type' => 'password',
                    'required' => true,
                    'value' => '',
                    'data-validation' => 'Password must contain at least one uppercase letter, one lowercase letter, one digit, and be at least 8 characters long',
                ]);

                // Set the role field to default value "customer"
                echo $this->Form->hidden('role', ['default' => 'admin']);


                // Add JavaScript code to validate form fields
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

                <script>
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
            <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
