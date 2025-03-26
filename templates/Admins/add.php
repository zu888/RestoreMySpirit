<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Admin $admin
 */
?>



    <div class="column-responsive column-80">
        <div class="admins form content">

            <?= $this->Form->create($admin) ?>


                <legend><?= __('Add New Admin') ?></legend>
                <?php
                    echo $this->Form->control('name',[
                        'label' => 'Name', // Set the custom label for the field
                        'type' => 'text',
                        'required' => true,
                        'data-validation' => 'Please enter a valid first name containing only letters, hyphens, apostrophes, and spaces',
                    ]);
                    echo $this->Form->control('email',[
                        'label' => 'Email', // Set the custom label for the field
                        'type' => 'email',
                        'id' => 'email-input',
                        'data-validation' => 'Please enter a valid email address',
                    ]);
                    echo $this->Form->control('phoneno',[
                        'label' => 'Phone number', // Set the custom label for the field
                        'type' => 'tel',
                        'required' => true,
                        'pattern' => '^[0-9]{10}$',
                        'data-validation' => 'Please enter a valid phone number',
                    ]);
                    echo $this->Form->control('username',[
                        'label' => 'Username', // Set the custom label for the field
                        'type' => 'text',
                        'required' => true,
                        'id' => 'username-input',
                        'maxLength' => 50,
                        'data-validation' => 'Username should not be more than 50 characters long',
                    ]);
                    echo $this->Form->control('password',[
                        'label' => 'Password', // Set the custom label for the field
                        'type' => 'password',
                        'required' => true,
                        'data-validation' => 'Password must contain at least one uppercase letter, one lowercase letter, one digit, and be at least 8 characters long',
                    ]);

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
        case "name":
          if (!/^[a-zA-Z\s\'\p{L}\-]+$/.test(value)) {
            validationMessage = "Please enter a valid first name containing only letters, hyphens, apostrophes, and spaces";
          }
          break;
        case "email":
          if (!/\S+@\S+\.\S+/.test(value)) {
            validationMessage = "Please enter a valid email address";
          }
          break;
        case "phoneno":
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
            <?= $this->Form->button(__('Submit'),['class' => 'btn btn-primary']) ?>
            <?= $this->Form->end() ?>
        </div>

</div>
<!-- Bootstrap core JS-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Core theme JS-->
<script src="js/scripts.js"></script>
<?= $this->Html->script('/webroot/js/check-email-and-username.js') ?>



