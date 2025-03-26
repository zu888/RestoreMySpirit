<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
 */
?>

<!--Customer Edit as Admin-->

<aside class="column">
    <div class="side-nav">
        <h4 style = "padding-bottom: 15px;"class="heading"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('Customers List'), ['action' => 'index'], ['class' => 'btn btn-primary']) ?>
        <?= $this->Html->link(__('View Details'), ['action' => 'admincustomerview',$customer->id], ['class' => 'btn btn-primary']) ?>
        <?= $this->Form->postLink(__('Archive Account'), ['action' => 'admincustomerarchive', $customer->id], ['confirm' => __('Are you sure you want to archive this account? This cannot be undone, and will remove all information from the customer\'s record.'), 'class' => 'btn btn-primary']) ?>
    </div>
</aside>


<div class="column-responsive column-80">
    <div class="admins form content">
        <?= $this->Form->create($customer) ?>
        <fieldset>
            <legend style = "padding-top: 20px;"><?= __('Edit customer') ?></legend>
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

            echo $this->Form->control('username', [
                'label'=> 'Username',
                'type' => 'text',
                'required' => true,
                'id' => 'username-input',
                'maxLength' => 50,
                'data-validation' => 'Username should not be more than 50 characters long',
            ]);

            echo $this->Form->control('description', [
                'label'=>'Description',
                    ]);


            // Set the role field to default value "customer"
            echo $this->Form->hidden('role', ['default' => 'customer']);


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
          if (value && !/\S+@\S+\.\S+/.test(value)) {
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
