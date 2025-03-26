<!-- src/Template/Admins/login.ctp -->

<div class="admin-login">
    <h1><?= __('Admin Login') ?></h1>
    <?= $this->Form->create(null, ['class' => 'form']) ?>
    <?= $this->Flash->render('success', ['params' => ['class' => 'alert alert-success'], 'element' => 'default']) ?>
    <?= $this->Flash->render('error', ['params' => ['class' => 'alert alert-danger'], 'element' => 'default']) ?>
    <?= $this->Form->control('username', ['label' => __('Username')]) ?>
    <?= $this->Form->control('password', ['label' => __('Password')]) ?>
    <?= $this->Form->button(__('Login'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Form->end() ?>
</div>
