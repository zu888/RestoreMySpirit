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
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            About Us
        </title>
        <?= $this->Html->meta('icon', '/webroot/assets/favicon.ico') ?>
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Saira+Extra+Condensed:500,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,800,800i" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->

        <?= $this->Html->css(['about']) ?>

        <?= $this->fetch('css'); ?>

    </head>
    <body id="page-top">
        <!-- Navigation-->
        <nav id="sideNav" style="background-color: #1D809F";>
            <a class="navbar-brand js-scroll-trigger" href="#page-top">
                <span class="d-block d-lg-none">Steve</span>
                <span class="d-none d-lg-block"><img class="img-fluid img-profile rounded-circle mx-auto mb-2" src="
                <?=$this->Url->image('profile.jpg');?>" alt="..." /></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav">
                    <br />
                    <li class="nav-item">
                        <?= $this->Html->link(__('Home'), ['controller' => 'Pages', 'action' => 'display', 'home'], ['class' => 'nav-link js-scroll-trigger', 'style' => 'color: white']) ?>
                    </li>
                    <br />
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="#about" STYLE="color: white">About</a></li>
                    <br />

                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="#Contact Me"STYLE="color: white">ContactMe</a></li>

                </ul>
            </div>
        </nav>
        <!-- Page Content-->
        <div class="container-fluid p-0">
            <!-- About-->
            <section class="resume-section" id="about">
                <div class="resume-section-content">
                    <h1 class="mb-0">
                        <?php echo $aboutpage->title; ?>
                    <!-- <span class="text-blue"><?php echo $aboutpage->titlesup; ?></span> -->
                        <br />
                    </h1>

                    <p class="lead mb-5"> <br /><?php echo $aboutpage->intro; ?></p>

                </div>
            </section>


            <hr class="m-0" />

            <!-- ContactMe-->
            <section class="resume-section" id="Contact Me">
                <div class="resume-section-content">
                    <h2 class="mb-5">Contact Me</h2>
                    <div class="d-flex flex-column flex-md-row justify-content-between mb-5">
                        <div class="flex-grow-1">
                            <h3 class="mb-0">Contact me via the phone</h3>
                            <br />
                            <div class="subheading mb-3">Phone: <?php echo $aboutpage->number; ?></div>

                        </div>

                    </div>
                    <div class="d-flex flex-column flex-md-row justify-content-between">
                        <div class="flex-grow-1">
                            <h3 class="mb-0">Contact me via the email</h3>
                            <br />
                            <div class="subheading mb-3"> E-mail:  <?php echo $aboutpage->email; ?> </div>

                        </div>

                    </div>
                    <br />
                    <div class="social-icons">
                        <h3 class="mb-0">Contact me via the social app</h3>
                        <br />
                        <a class="social-icon" href="#!"><i class="fab fa-linkedin-in"></i></a>
                        <a class="social-icon" href="#!"><i class="fab fa-github"></i></a>
                        <a class="social-icon" href="#!"><i class="fab fa-twitter"></i></a>
                        <a class="social-icon" href="#!"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
            </section>
            <hr class="m-0" />

        </div>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="<?=$this->Url->script("about.js");?>"></script>
    </body>
</html>

