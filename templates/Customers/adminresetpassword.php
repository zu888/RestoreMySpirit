<?php
/**
 * @var \App\View\AppView $this
 */
?>

<!--Reset password for admin-->

    <aside class="column">
        <div class="side-nav" >
            <h4 style = "padding-bottom: 15px;"class="heading"><?= __('Actions') ?></h4>
            <?php $loggedInUserId = ($this->request->getAttribute('identity')->id); ?>
            <?= $this->Html->link(__('View Details'), ['action' => 'viewadmin',$loggedInUserId], ['class' => 'btn btn-primary']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="customers view content">
            <?= $this->Form->create() ?>
            <fieldset>
                <legend style = "padding-top: 20px;"><?= __('Change Password') ?></legend>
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
            <?= $this->Form->button(__('Submit'),['class' => 'btn btn-primary']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
