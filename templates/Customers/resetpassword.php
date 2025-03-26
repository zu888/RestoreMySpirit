<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */

$this->layout = 'customerlayout';
$this->assign('title', 'Reset Password');
?>
<div class="container login">
    <div class="row">
        <div class="column column-50 column-offset-25">
            <div class="users form content">
                <?= $this->Form->create($customer) ?>
                <fieldset>
                    <legend><?= __('Reset Your Password') ?></legend>
                    <?= $this->Flash->render() ?>
                    <?php
                    echo $this->Form->control('password', [
                        'type' => 'password',
                        'label' => 'New Password',
                        'required' => true,
                        'autofocus' => true,
                        'value' => ''
                    ]);
                    echo '<p class="help-block">Your password must contain: at least one uppercase letter, one lowercase letter, one digit/special character, and be at least 8 characters long (required).</p><br>';
                    echo PHP_EOL;
                    echo $this->Form->control('password_confirm', [
                        'type' => 'password',
                        'label' => 'Repeat New Password',
                        'required' => true,
                        'value' => ''
                    ]);
                    ?>
                </fieldset>
                <?= $this->Form->button(__('Reset Password'),['style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff']) ?>
                <?= $this->Form->end() ?>
                <hr class="hr-between-buttons">
                <?= $this->Html->link(__('Back to login'), ['controller' => 'Customers', 'action' => 'login'], ['class' => 'button','style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff']) ?>
            </div>
        </div>
    </div>
</div>
