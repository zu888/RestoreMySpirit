<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Enquiry $enquiry
 */

?>

<div class="row">

    <div class="column-responsive column-100">
        <div class="enquiries form content">
            <?= $this->Form->create($enquiry) ?>
            <fieldset>
                <legend><?= __('Enquiry Form') ?></legend>
                <?php
                    echo $this->Form->control('name',['label'=>'Name']);
                    echo $this->Form->control('email', ['label'=>'Email',
                    'data-validation' => 'Please enter a valid email address',
                    ]);
                    echo $this->Form->control('question',['type'=>'textarea', 'label'=>'Question']);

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
        case "name":
          if (!/^[a-zA-Z\s\'\p{L}\-]+$/.test(value)) {
            validationMessage = "Please enter a valid name containing only letters, hyphens, apostrophes, and spaces";
          }
          break;
        case "email":
         if (!/\S+@\S+\.\S+/.test(value)) {
            validationMessage = "Please enter a valid email address";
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

            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>


