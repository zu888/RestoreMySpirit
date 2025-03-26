<!-- src/Template/Layout/admin_login.ctp -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?= $this->fetch('title') ?></title>
    <?= $this->Html->css('admin_login') ?>
    <?= $this->Html->script('jquery') ?>
</head>
<body>
<?= $this->Flash->render() ?>
<?= $this->fetch('content') ?>
</body>
</html>
