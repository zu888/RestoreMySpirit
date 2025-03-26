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

use Cake\Datasource\ConnectionManager;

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

/*if (!Configure::read('debug')) :
    throw new NotFoundException(
        'Please replace templates/Pages/home.php with your own version or re-enable debug mode.'
    );
endif;*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <meta name="description" content=""/>
    <meta name="author" content=""/>
    <!-- Favicon-->
    <?= $this->Html->meta('icon', '/webroot/assets/favicon.ico') ?>


    <title><?php echo $homepage->page_title; ?></title>
    <!-- Font Awesome icons (free version)-->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- Simple line icons-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.5.5/css/simple-line-icons.min.css"
          rel="stylesheet"/>
    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,700,300italic,400italic,700italic"
          rel="stylesheet" type="text/css"/>
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css" rel="stylesheet"/>


    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>

</head>
<body id="page-top">
<!-- Navigation-->


<!-- Header-->
<header class="masthead" style="background-size: 100%;background-image:linear-gradient(90deg, rgba(255, 255, 255, 0.5) 0%, rgba(255, 255, 255, 0.5) 100%),url('assets/img/homepage/<?php echo $homepage->firstimg;?>')">
    <nav class="navbar navbar-expand-lg navbar-dark bg-light bg-opacity-75 top-nav"style="position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 9999;">
        <div class="container px-4 px-lg-5">
            <!--Navigation Menu-->
            <div class="navbar top-nav-title">

                <?php echo $this->Html->link($homepage->page_title, '/', ['class' => 'navbar-brand'])?>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <!--Same menu for all roles-->
                    <li><?php echo $this->Html->link('About', ['controller' => 'Pages', 'action' => 'about'], ['class' => 'nav nav-item nav-link']); ?></li>
                    <li><?php echo $this->Html->link('Contact Us', ['controller' => 'Enquiries', 'action' => 'add'], ['class' => 'nav nav-item nav-link']); ?></li>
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
                            $this->Html->tag('li', $this->Html->link('Dashboard', ['controller' => 'Appointments', 'action' => 'index'], ['class' => 'nav-link dropdown-item'])) .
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

    <div style="center center/ cover; filter: brightness(75%);">
        <div class="container px-4 px-lg-5 text-center" style="filter: brightness(100%);">
            <?php if (!$this->Identity->isLoggedIn()) : ?>
            <h1 class="mb-1">RestoreMySpirit</h1>
                <h3 class="mb-5"><em>Speak to the beyond!</em></h3>

                <a class="btn btn-primary btn-xl"style="color: black;filter:brightness(150%)" href="#services">Find Out More</a>
            <?php else : ?>
            <!-- If user is logged in, the button redirects to the menu below. -->
            <h1 class="mb-5"><em>Welcome, <?php echo $this->request->getAttribute('identity')->get('first_name'); ?>!</em></h1>
                <h3 class="mb-5"><em>Speak to the beyond!</em></h3>

                <a class="btn btn-primary btn-xl"style="color: black;filter:brightness(150%)" href="#bottommenu">Get started!</a>
            <?php endif ?>

        </div>
    </div>
</header>
<!-- Menu options go to top if user is logged in -->
<?php if ($this->Identity->isLoggedIn()) : ?>
<section class="content-section text-black" id="bottommenu">
    <div class="container px-4 px-lg-5 text-center">
        <?php if ($this->Identity->get('role') === 'admin' || $this->Identity->get('role') === 'superadmin') : ?>
            <!-- Menu items for admins -->
            <h2 class="mb-4">Hi, <?php echo $this->request->getAttribute('identity')->get('first_name'); ?>!</h2>
            <?= $this->Html->link('Administration', ['controller' => 'Customers',
                'action' => 'index'], ['class' => 'btn btn-xl btn-light me-4']) ?>
            <?= $this->Html->link('Add a Booking', ['controller' => 'Appointments',
                'action' => 'add'], ['class' => 'btn btn-xl btn-dark']) ?>
            <?= $this->Html->link('Messages', ['controller' => 'Messages',
                'action' => 'index'], ['class' => 'btn btn-xl btn-dark']) ?>
        <?php elseif ($this->Identity->isLoggedIn()) : ?>
            <!-- Menu items for logged in users -->
            <h2 class="mb-4">Hi, <?php echo $this->request->getAttribute('identity')->get('first_name'); ?>!</h2>
            <?= $this->Html->link('Account Details', ['controller' => 'Customers',
                'action' => 'view'], ['class' => 'btn btn-xl btn-dark me-4']) ?>
            <?= $this->Html->link('Make a Booking', ['controller' => 'Appointments',
                'action' => 'booking'], ['class' => 'btn btn-xl btn-dark me-4']) ?>
            <?= $this->Html->link('Messages', ['controller' => 'Messages',
                'action' => 'index'], ['class' => 'btn btn-xl btn-dark']) ?>
        <?php endif;  ?>
    </div>
</section>
<?php endif;  ?>
<!-- Services-->






<!-- Portfolio-->
<section class="content-section" id="services-links">
    <div class="container px-4 px-lg-5">
        <div class="content-section-heading text-center">
            <h3 class="text-secondary mb-0">Our Services</h3>
            <!-- <h2 class="mb-5">View all services</h2> -->
            <h2 class="mb-5"><?php echo $homepage->servicetitle; ?></h2>
        </div>
        <div class="row gx-0 justify-content-center">
            <div class="col-lg-6"style="width: 520px;">
                <?= $this->Html->link(
                    $this->Html->image(
                        '../assets/img/img1.jpg',
                        ['alt' => '...', 'style' => 'width: 530px; height: 250px; object-fit: cover;filter: brightness(50%);']
                    ) .
                    '<div class="caption">
            <div class="caption-content">
                <div class="h2">Spiritual Healing</div>
                <p class="mb-0">We will cleanse you of spiritual toxins</p>
            </div>
        </div>',
                    ['controller' => 'Services',
                        'action' => 'customer_view/1'],
                    ['escape' => false, 'class' => 'portfolio-item']
                ); ?>
            </div>


            <div class="col-lg-6"style="width: 520px;">
                <?= $this->Html->link(
                    $this->Html->image(
                        '../assets/img/img2.jpg',
                        ['alt' => '...', 'style' => 'width: 530px; height: 250px; object-fit: cover;filter: brightness(50%);']
                    ) .
                    '<div class="caption">
            <div class="caption-content">
                <div class="h2">Readings and mentoring</div>
                <p class="mb-0">Let our team look into your future and provide an insight</p>
            </div>
        </div>',
                    ['controller' => 'Services',
                        'action' => 'customer_view/3'],
                    ['escape' => false, 'class' => 'portfolio-item']
                ); ?>
            </div>

            <div class="col-lg-6"style="width: 520px;">
                <?= $this->Html->link(
                    $this->Html->image(
                        '../assets/img/img3.jpg',
                        ['alt' => '...', 'style' => 'width: 530px; height: 250px; object-fit: cover;filter: brightness(50%);']
                    ) .
                    '<div class="caption">
            <div class="caption-content">
                <div class="h2">Reiki</div>
                <p class="mb-0">Look into our accredited Reiki services</p>
            </div>
        </div>',
                    ['controller' => 'Services',
                        'action' => 'customer_view/2'],
                    ['escape' => false, 'class' => 'portfolio-item']
                ); ?>
            </div>

            <div class="col-lg-6" style="width: 520px;">
                <?= $this->Html->link(
                    $this->Html->image(
                        '../assets/img/img4.jpg',
                        ['alt' => '...', 'style' => 'width: 530px; height: 250px; object-fit: cover; filter: brightness(50%);']
                    ) .
                    '<div class="caption">
            <div class="caption-content">
                <div class="h2">All Services</div>
                <p class="mb-0">View all of our services</p>
            </div>
        </div>',
                    ['controller' => 'Services',
                        'action' => 'customer_index'],
                    ['escape' => false, 'class' => 'portfolio-item']
                ); ?>
            </div>

        </div>


    </div>
</section>

<!-- Steve-->
<section class="callout" id="aboutsteve" style='background-image: linear-gradient(90deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.1) 100%), url("assets/img/homepage/<?php echo $homepage->secondimg; ?>");'>
    <div class="container px-4 px-lg-5 text-center" style="background-image: url('../../webroot/assets/img/steve.jpg'); background-position: center top; background-repeat: no-repeat; background-size: cover;">
        <h2 class="mx-auto mb-5">
            <?php echo $homepage->secondtext; ?>
        </h2>
        <?= $this->Html->link(__('Learn more'), ['controller' => 'Pages',
            'action' => 'about'], ['class' => 'btn btn-primary btn-xl']) ?>
    </div>
</section>
<!-- Call to Action-->
<?php if (!$this->Identity->isLoggedIn()) : ?>
<section class="content-section bg-primary text-white" id="bottommenu">
    <div class="container px-4 px-lg-5 text-center">

            <!-- Menu items for non-logged in users -->
            <h2 class="mb-4">Get started now!</h2>
            <?= $this->Html->link('Sign Up', ['controller' => 'Customers',
                'action' => 'add'], ['class' => 'btn btn-xl btn-light me-4']) ?>
            <?= $this->Html->link('Log in', ['controller' => 'Customers',
                'action' => 'login'], ['class' => 'btn btn-xl btn-dark']) ?>


    </div>
</section>

<?php endif; ?>
<!-- Map-->
<
<div class="map" id="contact">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.326026022289!2d144.9859624152919!3d-37.85777536567566!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad6683f4543b9a3%3A0xe515c02aa96e609!2s3%20Crimea%20St%2C%20St%20Kilda%20VIC%203182%2C%20Australia!5e0!3m2!1sen!2sus!4v1653186865117!5m2!1sen!2sus"
        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    <br/>
    <small><a href="https://www.google.com/maps/place/3+Crimea+St,+St+Kilda+VIC+3182/">View Larger Map</a></small>
</div>

<!-- Footer-->
<footer class="footer text-center">
    <div class="container px-4 px-lg-5">
        <ul class="list-inline mb-5">

        </ul>
        <p class="text-muted small mb-0">Copyright &copy; Team SEALZ MMXXIII</p>
    </div>
</footer>
<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>
<!-- Bootstrap core JS-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Core theme JS-->
<script src="js/scripts.js"></script>
</body>
</html>
