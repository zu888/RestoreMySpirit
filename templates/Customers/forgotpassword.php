<?php
/**
 * @var \App\View\AppView $this
 */

$this->layout = 'customerlayout';
$this->assign('title', 'Forget Password');
?>

<div class="container login">
    <div class="row">
        <div class="column column-50 column-offset-25">
            <div class="users form content">
                <?= $this->Form->create() ?>
                <fieldset>
                    <legend><?= __('Forgot Password') ?></legend>
                    <?= $this->Flash->render() ?>
                    <p>Enter your email address registered with our system below to reset your password: </p>
                    <?php
                    echo $this->Form->control('email', [
                        'type' => 'email',
                        'required' => true,
                        'autofocus' => true,
                        'label' => false
                    ]);
                    ?>
                </fieldset>
                <?= $this->Form->button(__('Send verification email'),['style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff']) ?>
                <?= $this->Form->end() ?>
                <hr class="hr-between-buttons">
                <?= $this->Html->link(__('Back to login'), ['controller' => 'Customers', 'action' => 'login'], ['class' => 'button','style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff']) ?>
            </div>
        </div>
    </div>
</div>
