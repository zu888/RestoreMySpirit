<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.10.0
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

use Cake\Cache\Cache;
use Cake\Core\Configure;
use Cake\Core\Plugin;
use Cake\Datasource\ConnectionManager;
use Cake\Error\Debugger;
use Cake\Http\Exception\NotFoundException;

$this->disableAutoLayout();


$checkConnection = function (string $name) {
    $error = null;
    $connected = false;
    try {
        $connection = ConnectionManager::get($name);
        $connected = $connection->connect();
    } catch (Exception $connectionError) {
        $error = $connectionError->getMessage();
        if (method_exists($connectionError, 'getAttributes')) {
            $attributes = $connectionError->getAttributes();
            if (isset($attributes['message'])) {
                $error .= '<br />' . $attributes['message'];
            }
        }
    }

    return compact('connected', 'error');
};
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <?= $this->Html->meta('icon', '/webroot/assets/favicon.ico') ?>
    <!-- Bootstrap icons-->

    <!-- Core theme CSS (includes Bootstrap)-->

    <?= $this->Html->css('items') ?>

    <?= $this->fetch('css'); ?>
    <?= $this->Html->css('styles') ?>

    <?= $this->Html->css('vendor/fontawesome-free/css/all.min') ?>

    <?= $this->Html->script('vendor/jquery/jquery.min') ?>


</head>
<body>
<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-dark bg-light bg-opacity-75 top-nav"style="position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 9999;">
    <div class="container px-4 px-lg-5">
        <!--Navigation Menu-->
        <div class="navbar top-nav-title">
            <?= $this->Html->link('RestoreMySpirit', '/', ['class' => 'navbar-brand']) ?>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <!--Same menu for all roles-->
                <li><?php echo $this->Html->link('About', ['controller' => 'Pages', 'action' => 'about'], ['class' => 'nav nav-item nav-link']); ?></li>
                <li><?php echo $this->Html->link('Contact', ['controller' => 'Pages', 'action' => 'about', '#' => 'Contact Me'], ['class' => 'nav nav-item nav-link']); ?></li>
                <li><?php echo $this->Html->link('Services', ['controller' => 'Services', 'action' => 'customer_index'],['class' => 'nav nav-item nav-link']); ?></li>
                <li><?php echo $this->Html->link('Products', ['controller' => 'Items', 'action' => 'index'], ['class' => 'nav nav-item nav-link']); ?></li>
                <li><?php echo $this->Html->link('Blogs', ['controller' => 'Blogs', 'action' => 'index'],['class' => 'nav nav-item nav-link']); ?></li>
                <li><?php echo $this->Html->link('FAQs', ['controller' => 'Pages', 'action' => 'faqs'],['class' => 'nav nav-item nav-link']); ?></li>

            </ul>
            <form class="d-flex">
                <?php if ($this->Identity->isLoggedIn() && $this->Identity->get('role') === 'customer') : ?>
                    <!-- Menu items for Logged-in Customers -->
                    <?= $this->Html->link('Make a Booking', ['controller' => 'Appointments', 'action' => 'booking'],
                        ['class' => 'btn btn-outline-dark']); ?>
                    <?php
                    echo $this->Html->tag('li', null, ['class' => 'nav nav-item dropdown']) .
                        $this->Html->link($this->request->getAttribute('identity')->get('first_name') . ' ' . $this->request->getAttribute('identity')->get('last_name'),
                            '#',
                            ['class' => 'nav-link dropdown-toggle', 'id' => 'navbarDropdown', 'role' => 'button', 'data-bs-toggle' => 'dropdown', 'aria-expanded' => 'false']) .
                        $this->Html->tag('ul', null, ['class' => 'dropdown-menu', 'aria-labelledby' => 'navbarDropdown']) .
                        $this->Html->tag('li', $this->Html->link('My Account', ['controller' => 'Customers', 'action' => 'view'], ['class' => 'nav-link dropdown-item'])) .
                        $this->Html->tag('li', $this->Html->link('Messages', ['controller' => 'Messages', 'action' => 'index'], ['class' => 'nav-link dropdown-item'])) .
                        $this->Html->tag('li', null, ['class' => 'dropdown-divider']) .
                        $this->Html->tag('li', $this->Html->link('Logout', ['controller' => 'Customers', 'action' => 'logout'], ['class' => 'nav-link dropdown-item'])) .
                        $this->Html->tag('/ul') .
                        $this->Html->tag('/li');
                    ?>
                <?php elseif ($this->Identity->isLoggedIn() && $this->Identity->get('role') === 'admin'|| $this->Identity->get('role') ==='superadmin' ): ?>
                    <!-- Menu items for Admins -->
                    <?php
                    echo $this->Html->tag('li', null, ['class' => 'nav nav-item dropdown']) .
                        $this->Html->link($this->request->getAttribute('identity')->get('first_name') . ' ' . $this->request->getAttribute('identity')->get('last_name'),
                            '#',
                            ['class' => 'nav-link dropdown-toggle', 'id' => 'navbarDropdown', 'role' => 'button', 'data-bs-toggle' => 'dropdown', 'aria-expanded' => 'false']) .
                        $this->Html->tag('ul', null, ['class' => 'dropdown-menu', 'aria-labelledby' => 'navbarDropdown']) .
                        $this->Html->tag('li', $this->Html->link('Dashboard', ['controller' => 'Customers', 'action' => 'index'], ['class' => 'nav-link dropdown-item'])) .
                        $this->Html->tag('li', $this->Html->link('Messages', ['controller' => 'Messages', 'action' => 'index'], ['class' => 'nav-link dropdown-item'])) .
                        $this->Html->tag('li', null, ['class' => 'dropdown-divider']) .
                        $this->Html->tag('li', $this->Html->link('Logout', ['controller' => 'Customers', 'action' => 'logout'], ['class' => 'nav-link dropdown-item'])) .
                        $this->Html->tag('/ul') .
                        $this->Html->tag('/li');
                    ?>
                <?php else : ?>
                    <!-- Menu items for Non-Logged-In Users -->
                    <?= $this->Html->link('Log In', ['controller' => 'Customers',
                        'action' => 'login'], ['class' => 'btn btn-outline-dark']) ?>
                    <?= $this->Html->link('Sign Up', ['controller' => 'Customers', 'action' => 'add'],
                        ['class' => 'nav nav-item nav-link active']); ?>
                <?php endif; ?>
            </form>
        </div>
    </div>
</nav>


<!-- Header-->
<header class="py-5", style="background-color: #1D809F">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-dark">
            <h1 class="display-4 fw-bolder">Products</h1>
            <p class="lead fw-normal text-dark-50 mb-0">Let's See What's new</p>
        </div>
    </div>
</header>

<!-- Section-->
<div class='items-lists'>



    <div class='items-lists-inner'>

        <?php foreach ($items as $item): ?>
            <div class='items-list'>

                <div class="img-box">
                    <img src="<?=$this->Url->Build($item->imageSrc)?>" height="200px" width="200px">
                </div>
                <div class="price">
                    <?php echo $this->Number->format($item->price, [
                        'precision' => 2, //
                        'places' => 2, // decimal
                        'thousands' => ',',    //
                        'before' => '$', //
                        'after' => '' // after price
                    ])?></div>
                <div class="name"><?= $item->name ?></div>

                <div class="description"><?= $item->description ?></div>
                <div class="action">
                <?php if (!empty($user) && ($user['role'] === 'admin' || $user['role'] === 'superadmin')) {?>
                    <div class="view"><?= $this->Html->link("Edit",['action'=> 'edit', $item->id])?></div>
                    <?= $this->Form->postLink("Delete",['action'=>'delete',$item->id], ['class'=>'del','confirm'=>'Are you sure to delete?']) ?>
                    <?php }?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Footer-->
<footer class="py-5 bg-dark">
    <div class="container"><p class="m-0 text-center text-white">RestoreMySpirit <br>Contact: steve@gmail.com</br></p></div>
</footer>

<!-- Core theme JS-->
<script src="<?=$this->Url->script("Items.js");?>"></script>
</body>
</html>
