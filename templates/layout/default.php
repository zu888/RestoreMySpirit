<!DOCTYPE html>
<html lang="en">

<head>

    <?= $this->Html->charset() ?>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <?= $this->Html->meta('icon', '/webroot/assets/favicon.ico') ?>

    <title>Administration</title>

    <!-- Custom fonts for this template-->
    <?= $this->Html->css('/vendor/fontawesome-free/css/all.min.css') ?>
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <?= $this->Html->css('sb-admin-2.css') ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>

    <?= $this->Html->script('/vendor/jquery/jquery.min.js') ?>

</head>

<body id="page-top">



<!-- Page Wrapper -->
<div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <!-- Sidebar - Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= $this->Url->build('/') ?>">
            <div class="sidebar-brand-icon rotate-n-15">

            </div>
            <div class="sidebar-brand-text mx-3" >RestoreMySpirit</div>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider my-0">



        <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading">
            Functions
        </div>

        <!-- Nav Item - Pages Collapse Menu -->

        <!--        Nav Item Customers menu-->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseEnquiries"
               aria-expanded="true" aria-controls="collapseEnquiries">
                <i class="fas fa-fw fa-question-circle"></i>

                <span>Enquiries</span>
            </a>
            <div id="collapseEnquiries" class="collapse" aria-labelledby="headingEnquiries" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Enquiry Functions:</h6>
                    <a <?php echo $this->Html->link('List all enquiry', ['controller' => 'Enquiries', 'action' => 'index'], ['class' => 'collapse-item']); ?></a>

                </div>
            </div>
        </li>


        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCustomers"
               aria-expanded="true" aria-controls="collapseCustomers">
                <i class="fas fa-fw fa-solid fa-user"></i>
                <span>Customers</span>
            </a>
            <div id="collapseCustomers" class="collapse" aria-labelledby="headingCustomers" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Customer Functions:</h6>
                    <a <?php echo $this->Html->link('List all customers', ['controller' => 'Customers', 'action' => 'index'], ['class' => 'collapse-item']); ?></a>
                    <a <?php echo $this->Html->link('Message customers', ['controller' => 'Messages', 'action' => 'index'], ['class' => 'collapse-item']); ?></a>
                </div>
            </div>
        </li>

        <!--        Nav Item Admins menu-->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAdmins"
               aria-expanded="true" aria-controls="collapseAdmins">
                <i class="fas fa-fw fa-solid fa-user-cog"></i>
                <span>Admins</span>
            </a>
            <div id="collapseAdmins" class="collapse" aria-labelledby="headingAdmins" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Admin Functions:</h6>
                    <a <?php echo $this->Html->link('List all admins', ['controller' => 'Customers', 'action' => 'adminlist'], ['class' => 'collapse-item']); ?></a>
                    <a <?php echo $this->Html->link('Add new admin', ['controller' => 'Customers', 'action' => 'addadmin'], ['class' => 'collapse-item']); ?></a>
                </div>
            </div>
        </li>


        <!--        Nav Item Services menu-->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseServices"
               aria-expanded="true" aria-controls="collapseServices">
                <i class="fas fa-fw fa-store"></i>
                <span>Services</span>
            </a>
            <div id="collapseServices" class="collapse" aria-labelledby="headingServices" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Service Functions:</h6>
                    <a <?php echo $this->Html->link('List all services', ['controller' => 'Services', 'action' => '/index'], ['class' => 'collapse-item']); ?> </a>
                    <a <?php echo $this->Html->link('Add new service', ['controller' => 'Services', 'action' => 'add'], ['class' => 'collapse-item']); ?> </a>
                </div>
            </div>
        </li>

        <!--        Nav Item Appointment menu-->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAppointments"
               aria-expanded="true" aria-controls="collapseAppointments">
                <i class="fas fa-fw fa-calendar-check"></i>
                <span>Appointments</span>
            </a>
            <div id="collapseAppointments" class="collapse" aria-labelledby="headingAppointments" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Appointment Functions:</h6>
                    <a <?php echo $this->Html->link('List all appointments', ['controller' => 'Appointments', 'action' => 'index'], ['class' => 'collapse-item']); ?> </a>
                    <a <?php echo $this->Html->link('Add new appointment', ['controller' => 'Appointments', 'action' => 'add'], ['class' => 'collapse-item']); ?> </a>
                    <a <?php echo $this->Html->link('Appointment calendar', ['controller' => 'Appointments', 'action' => 'appointmentCalendar'], ['class' => 'collapse-item']); ?> </a>
                </div>
            </div>
        </li>

        <!--        Nav Item Availability menu-->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAvailabilities"
               aria-expanded="true" aria-controls="collapseAvailabilities">
                <i class="fas fa-fw fa-clock"></i>
                <span>Availabilities</span>
            </a>
            <div id="collapseAvailabilities" class="collapse" aria-labelledby="headingAvailabilities" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Availability Functions:</h6>
                    <a <?php echo $this->Html->link('List all availabilities', ['controller' => 'Availabilities', 'action' => 'index'], ['class' => 'collapse-item']); ?> </a>
                    <a <?php echo $this->Html->link('Add new availability', ['controller' => 'Availabilities', 'action' => 'add'], ['class' => 'collapse-item']); ?> </a>
                    <a <?php echo $this->Html->link('Availability calendar', ['controller' => 'Availabilities', 'action' => 'availabilityCalendar'], ['class' => 'collapse-item']); ?> </a>
                </div>
            </div>
        </li>

        <!--        Nav Item Products menu-->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseItems"
               aria-expanded="true" aria-controls="collapseItems">
                <i class="fas fa-fw fa-shopping-cart"></i>
                <span>Products</span>
            </a>
            <div id="collapseItems" class="collapse" aria-labelledby="headingItems" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Product Functions:</h6>
                    <a <?php echo $this->Html->link('List all items', ['controller' => 'Items', 'action' => 'adminindex'], ['class' => 'collapse-item']); ?> </a>
                    <a <?php echo $this->Html->link('Add new item', ['controller' => 'Items', 'action' => 'add'], ['class' => 'collapse-item']); ?> </a>
                </div>
            </div>
        </li>

                    <!-- CMS Menus -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCMS"
               aria-expanded="true" aria-controls="collapseCMS">
                <i class="fas fa-fw fa-wrench"></i>
                <span>Manage Content</span>
            </a>
            <div id="collapseCMS" class="collapse" aria-labelledby="headingItems" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Content Function:</h6>
                    <?php echo $this->Html->link('FAQs', ['controller' => 'Faqs', 'action' => 'adminindex'], ['class' => 'collapse-item']); ?>
                    <?php echo $this->Html->link('Homepage', ['controller' => 'Homepage', 'action' => 'adminindex'], ['class' => 'collapse-item']); ?>
                    <?php echo $this->Html->link('About', ['controller' => 'Aboutpage', 'action' => 'adminindex'], ['class' => 'collapse-item']); ?>
                </div>
            </div>
        </li>

        <!-- Nav Item - Utilities Collapse Menu -->
        <!-- <li class="nav-item">
             <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                aria-expanded="true" aria-controls="collapseUtilities">
                 <i class="fas fa-fw fa-wrench"></i>
                 <span>Utilities</span>
             </a>
             <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                  data-parent="#accordionSidebar">
                 <div class="bg-white py-2 collapse-inner rounded">
                     <h6 class="collapse-header">Custom Utilities:</h6>
                     <a class="collapse-item" href="utilities-color.html">Colors</a>
                     <a class="collapse-item" href="utilities-border.html">Borders</a>
                     <a class="collapse-item" href="utilities-animation.html">Animations</a>
                     <a class="collapse-item" href="utilities-other.html">Other</a>
                 </div>
             </div>
         </li>-->

         <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <!-- <div class="sidebar-heading">
            Addons
        </div>-->

        <!-- Nav Item - Pages Collapse Menu -->
        <!--  <li class="nav-item">
             <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                aria-expanded="true" aria-controls="collapsePages">
                 <i class="fas fa-fw fa-folder"></i>
                 <span>Pages</span>
             </a>
             <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                 <div class="bg-white py-2 collapse-inner rounded">
                     <h6 class="collapse-header">Login Screens:</h6>
                     <a class="collapse-item" href="login.html">Login</a>
                     <a class="collapse-item" href="register.html">Register</a>
                     <a class="collapse-item" href="forgot-password.html">Forgot Password</a>
                     <div class="collapse-divider"></div>-->
                     <!--        <h6 class="collapse-header">Other Pages:</h6>
                             <a class="collapse-item" href="404.html">404 Page</a>
                             <a class="collapse-item" href="blank.html">Blank Page</a>
                         </div>
                     </div>
                 </li>-->

                <!-- Nav Item - Charts -->
        <!-- <li class="nav-item">
            <a class="nav-link" href="charts.html">
                <i class="fas fa-fw fa-chart-area"></i>
                <span>Charts</span></a>
        </li>-->

        <!-- Nav Item - Tables -->
        <!-- <li class="nav-item">
             <a class="nav-link" href="tables.html">
                 <i class="fas fa-fw fa-table"></i>
                 <span>Tables</span></a>
         </li>-->

         <!-- Divider -->
        <!-- <hr class="sidebar-divider d-none d-md-block">-->

        <!-- Sidebar Toggler (Sidebar) -->
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>

    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                <!-- Sidebar Toggle (Topbar) -->
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <div style="text-align: right;">
                    <a> <?php echo $this->Html->link('Dashboard', ['controller' => 'Appointments', 'action' => 'index'], ['class' => 'btn btn-primary']); ?> </a>
                </div>

<!--                <div style="text-align: right;">-->
<!--                    <a> --><?php //echo $this->Html->link('Website', ['controller' => 'Pages', 'action' => 'home'], ['class' => 'btn btn-primary']); ?><!-- </a>-->
<!--                </div>-->

                <!-- Topbar Navbar -->
                <ul class="navbar-nav ml-auto">

                    <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                    <li class="nav-item dropdown no-arrow d-sm-none">
                        <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-search fa-fw"></i>
                        </a>


                        <!-- Dropdown - Messages -->
                        <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                             aria-labelledby="searchDropdown">
                            <form class="form-inline mr-auto w-100 navbar-search">
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light border-0 small"
                                           placeholder="Search for..." aria-label="Search"
                                           aria-describedby="basic-addon2">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button">
                                            <i class="fas fa-search fa-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </li>



                    <!-- Nav Item - Alerts -->
                    <!-- <li class="nav-item dropdown no-arrow mx-1">
                         <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                             <i class="fas fa-bell fa-fw"></i>-->
                    <!-- Counter - Alerts -->
                    <!-- <span class="badge badge-danger badge-counter">3+</span>
                 </a>-->
                    <!-- Dropdown - Alerts -->
                    <!-- <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                          aria-labelledby="alertsDropdown">
                         <h6 class="dropdown-header">
                             Alerts Center
                         </h6>
                         <a class="dropdown-item d-flex align-items-center" href="#">
                             <div class="mr-3">
                                 <div class="icon-circle bg-primary">
                                     <i class="fas fa-file-alt text-white"></i>
                                 </div>
                             </div>
                             <div>
                                 <div class="small text-gray-500">December 12, 2019</div>
                                 <span class="font-weight-bold">A new monthly report is ready to download!</span>
                             </div>
                         </a>
                         <a class="dropdown-item d-flex align-items-center" href="#">
                             <div class="mr-3">
                                 <div class="icon-circle bg-success">
                                     <i class="fas fa-donate text-white"></i>
                                 </div>
                             </div>
                             <div>
                                 <div class="small text-gray-500">December 7, 2019</div>
                                 $290.29 has been deposited into your account!
                             </div>
                         </a>
                         <a class="dropdown-item d-flex align-items-center" href="#">
                             <div class="mr-3">
                                 <div class="icon-circle bg-warning">
                                     <i class="fas fa-exclamation-triangle text-white"></i>
                                 </div>
                             </div>
                             <div>
                                 <div class="small text-gray-500">December 2, 2019</div>
                                 Spending Alert: We've noticed unusually high spending for your account.
                             </div>
                         </a>
                         <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                     </div>
                 </li>-->

                    <!-- Nav Item - Messages -->
                    <!--<li class="nav-item dropdown no-arrow mx-1">
                         <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                             <i class="fas fa-envelope fa-fw"></i>-->
                    <!-- Counter - Messages -->
                    <!-- <span class="badge badge-danger badge-counter">7</span>
                 </a>-->
                    <!-- Dropdown - Messages -->
                    <!-- <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                             aria-labelledby="messagesDropdown">
                            <h6 class="dropdown-header">
                                Message Center
                            </h6>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="dropdown-list-image mr-3">
                                    <?=$this->Html->image('undraw_profile_1.svg', ['class' => 'rounded-circle'])?>
                                    <div class="status-indicator bg-success"></div>
                                </div>
                                <div class="font-weight-bold">
                                    <div class="text-truncate">Hi there! I am wondering if you can help me with a
                                        problem I've been having.</div>
                                    <div class="small text-gray-500">Emily Fowler · 58m</div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="dropdown-list-image mr-3">
                                    <?=$this->Html->image('undraw_profile_2.svg', ['class' => 'rounded-circle'])?>
                                    <div class="status-indicator"></div>
                                </div>
                                <div>
                                    <div class="text-truncate">I have the photos that you ordered last month, how
                                        would you like them sent to you?</div>
                                    <div class="small text-gray-500">Jae Chun · 1d</div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="dropdown-list-image mr-3">
                                   //=$this->Html->image('undraw_profile_3.svg', ['class' => 'rounded-circle'])?>
                                    <div class="status-indicator bg-warning"></div>
                                </div>
                                <div>
                                    <div class="text-truncate">Last month's report looks great, I am very happy with
                                        the progress so far, keep up the good work!</div>
                                    <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="dropdown-list-image mr-3">
                                    <img class="rounded-circle" src="https://source.unsplash.com/Mv9hjnEUHR4/60x60"
                                         alt="...">
                                    <div class="status-indicator bg-success"></div>
                                </div>
                                <div>
                                    <div class="text-truncate">Am I a good boy? The reason I ask is because someone
                                        told me that people say this to all dogs, even if they aren't good...</div>
                                    <div class="small text-gray-500">Chicken the Dog · 2w</div>
                                </div>
                            </a>
                            <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
                        </div>
                    </li>-->

                    <!-- Messages -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Messages', 'action' => 'index']) ?>">
                            <i class="fas fa-envelope fa-fw"></i>
                            <!-- Counter - Messages -->
                            <?php if ($unreadCount > 0): ?>
                                <span class="badge badge-danger badge-counter"><?= $unreadCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <div class="topbar-divider d-none d-sm-block"></div>

                    <!-- Nav Item - User Information -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small" style = 'font-size: large'><?php echo 'Welcome back, '.$this->request->getAttribute('identity')->get('first_name'); ?></span>
                            <?=$this->Html->image('undraw_profile.svg', ['class' => 'img-profile rounded-circle'])?>
                        </a>
                        <!-- Dropdown - User Information -->
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                             aria-labelledby="userDropdown">
                            <?php $loggedInUserId = ($this->request->getAttribute('identity')->id); ?>
                            <a class="dropdown-item" href="<?= $this->Url->build(['controller' => 'Customers', 'action' => 'viewadmin', $loggedInUserId]) ?>">

                            <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Profile
                            </a>
                            <a class="dropdown-item" href="<?= $this->Url->build(['controller' => 'Customers', 'action' =>'adminresetpassword']) ?>">
                                <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                Change Password
                            </a>

                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>
                        </div>
                    </li>

                </ul>

            </nav>
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">

                <?= $this->Flash->render() ?>
                <?= $this->fetch('content') ?>

            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- End of Main Content -->

    </div>
    <!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <a class="btn btn-primary" href="<?= $this->Url->build(['controller' => 'Customers', 'action' => 'logout']) ?>">Logout</a>



            </div>
        </div>
    </div>
</div>

<!-- Bootstrap core JavaScript-->
<?= $this->Html->script('/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>

<!-- Core plugin JavaScript-->
<?= $this->Html->script('/vendor/jquery-easing/jquery.easing.min.js') ?>

<!-- Custom scripts for all pages-->
<?= $this->Html->script('sb-admin-2.min.js') ?>

<?= $this->fetch('script') ?>

</body>

</html>
