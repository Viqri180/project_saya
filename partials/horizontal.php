<?php

    if(!empty($_SESSION['lang'])){
        $sessionlang = $_SESSION['lang'];
        require_once ('assets/lang-php/' .$sessionlang. '.php');
    }else{
        require_once ('assets/lang-php/en.php');
    }
?>
<header id="page-topbar">
    <div class="navbar-header">
        <div class="d-flex">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <a href="index.php" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="assets/images/logo-sm.png" alt="logo-sm" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="assets/images/logo-dark.png" alt="logo-dark" height="20">
                    </span>
                </a>

                <a href="index.php" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="assets/images/logo-sm.png" alt="logo-sm-light" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="assets/images/logo-light.png" alt="logo-light" height="20">
                    </span>
                </a>
            </div>

            <button type="button" class="btn btn-sm px-3 font-size-24 d-lg-none header-item" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                <i class="ri-menu-2-line align-middle"></i>
            </button>

            <!-- App Search-->
            <form class="app-search d-none d-lg-block">
                <div class="position-relative">
                    <input type="text" class="form-control" placeholder="Search...">
                    <span class="ri-search-line"></span>
                </div>
            </form>

            <div class="dropdown dropdown-mega d-none d-lg-block ms-2">
                <button type="button" class="btn header-item waves-effect" data-bs-toggle="dropdown" aria-haspopup="false" aria-expanded="false">
                    Mega Menu
                    <i class="mdi mdi-chevron-down"></i> 
                </button>
                <div class="dropdown-menu dropdown-megamenu">
                    <div class="row">
                        <div class="col-sm-8">
                
                            <div class="row">
                                <div class="col-md-4">
                                    <h5 class="font-size-14"><?php echo $lang["t-ui-components"]; ?></h5>
                                    <ul class="list-unstyled megamenu-list">
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-lightbox"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-range-slider"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-sweetalert"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-rating"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-forms"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-tables"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-charts"]; ?></a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="col-md-4">
                                    <h5 class="font-size-14"><?php echo $lang["t-applications"]; ?></h5>
                                    <ul class="list-unstyled megamenu-list">
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-ecommerce"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-calendar"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-email"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-projects"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-tasks"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-contacts"]; ?></a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="col-md-4">
                                    <h5 class="font-size-14"><?php echo $lang["t-extra-pages"]; ?></h5>
                                    <ul class="list-unstyled megamenu-list">
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-light-sidebar"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-compact-sidebar"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-horizontal-layout"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-maintenance"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-coming-soon"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-timeline"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-faqs"]; ?></a>
                                        </li>
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="row">
                                <div class="col-sm-6">
                                    <h5 class="font-size-14"><?php echo $lang["t-ui-components"]; ?></h5>
                                    <ul class="list-unstyled megamenu-list">
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-lightbox"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-range-slider"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-sweetalert"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-rating"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-forms"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-tables"]; ?></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);"><?php echo $lang["t-charts"]; ?></a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="col-sm-5">
                                    <div>
                                        <img src="assets/images/megamenu-img.png" alt="megamenu-img" class="img-fluid mx-auto d-block">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="d-flex">

            <div class="dropdown d-inline-block d-lg-none ms-2">
                <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-search-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="ri-search-line"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                    aria-labelledby="page-header-search-dropdown">
                    
                    <form class="p-3">
                        <div class="mb-3 m-0">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search ...">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit"><i class="ri-search-line"></i></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item waves-effect"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <?php
                        if(!empty($_SESSION['lang'])){
                            $language = $_SESSION['lang'];
                            if($language == "en"){
                                $imgpath = 'assets/images/flags/us.jpg';
                            } elseif($language == "sp"){
                                $imgpath ='assets/images/flags/spain.jpg';
                            } elseif($language == "gr"){
                                $imgpath = 'assets/images/flags/germany.jpg';
                            } elseif($language == "it"){
                                $imgpath = 'assets/images/flags/italy.jpg';
                            } elseif($language == "ru"){
                                $imgpath = 'assets/images/flags/russia.jpg';
                            }
                        }else{
                            $imgpath= 'assets/images/flags/us.jpg';
                        }
                    ?>


                    <img class="" src="<?php echo $imgpath;  ?>" alt="Header Language" height="16">
                </button>
                <div class="dropdown-menu dropdown-menu-end">

                        
                    <!-- item-->
                    <a href="?lang=en" class="dropdown-item notify-item">
                        <img src="assets/images/flags/us.jpg" alt="user-image" class="me-1" height="12"> <span class="align-middle">English</span>
                    </a>
                    
                    <!-- item-->
                    <a href="?lang=sp" class="dropdown-item notify-item">
                        <img src="assets/images/flags/spain.jpg" alt="user-image" class="me-1" height="12"> <span class="align-middle">Spanish</span>
                    </a>

                    <!-- item-->
                    <a href="?lang=gr" class="dropdown-item notify-item">
                        <img src="assets/images/flags/germany.jpg" alt="user-image" class="me-1" height="12"> <span class="align-middle">German</span>
                    </a>

                    <!-- item-->
                    <a href="?lang=it" class="dropdown-item notify-item">
                        <img src="assets/images/flags/italy.jpg" alt="user-image" class="me-1" height="12"> <span class="align-middle">Italian</span>
                    </a>

                    <!-- item-->
                    <a href="?lang=ru" class="dropdown-item notify-item">
                        <img src="assets/images/flags/russia.jpg" alt="user-image" class="me-1" height="12"> <span class="align-middle">Russian</span>
                    </a>
                </div>
            </div>

            <div class="dropdown d-none d-lg-inline-block ms-1">
                <button type="button" class="btn header-item noti-icon waves-effect"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="ri-apps-2-line"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <div class="px-lg-2">
                        <div class="row g-0">
                            <div class="col">
                                <a class="dropdown-icon-item" href="#">
                                    <img src="assets/images/brands/github.png" alt="Github">
                                    <span>GitHub</span>
                                </a>
                            </div>
                            <div class="col">
                                <a class="dropdown-icon-item" href="#">
                                    <img src="assets/images/brands/bitbucket.png" alt="bitbucket">
                                    <span>Bitbucket</span>
                                </a>
                            </div>
                            <div class="col">
                                <a class="dropdown-icon-item" href="#">
                                    <img src="assets/images/brands/dribbble.png" alt="dribbble">
                                    <span>Dribbble</span>
                                </a>
                            </div>
                        </div>

                        <div class="row g-0">
                            <div class="col">
                                <a class="dropdown-icon-item" href="#">
                                    <img src="assets/images/brands/dropbox.png" alt="dropbox">
                                    <span>Dropbox</span>
                                </a>
                            </div>
                            <div class="col">
                                <a class="dropdown-icon-item" href="#">
                                    <img src="assets/images/brands/mail_chimp.png" alt="mail_chimp">
                                    <span>Mail Chimp</span>
                                </a>
                            </div>
                            <div class="col">
                                <a class="dropdown-icon-item" href="#">
                                    <img src="assets/images/brands/slack.png" alt="slack">
                                    <span>Slack</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dropdown d-none d-lg-inline-block ms-1">
                <button type="button" class="btn header-item noti-icon waves-effect" data-toggle="fullscreen">
                    <i class="ri-fullscreen-line"></i>
                </button>
            </div>

            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-notifications-dropdown"
                      data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="ri-notification-3-line"></i>
                    <span class="noti-dot"></span>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                    aria-labelledby="page-header-notifications-dropdown">
                    <div class="p-3">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="m-0"> Notifications </h6>
                            </div>
                            <div class="col-auto">
                                <a href="#!" class="small"> View All</a>
                            </div>
                        </div>
                    </div>
                    <div data-simplebar style="max-height: 230px;">
                        <a href="" class="text-reset notification-item">
                            <div class="d-flex">
                                <div class="avatar-xs me-3">
                                    <span class="avatar-title bg-primary rounded-circle font-size-16">
                                        <i class="ri-shopping-cart-line"></i>
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <h6 class="mb-1">Your order is placed</h6>
                                    <div class="font-size-12 text-muted">
                                        <p class="mb-1">If several languages coalesce the grammar</p>
                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 3 min ago</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="" class="text-reset notification-item">
                            <div class="d-flex">
                                <img src="assets/images/users/avatar-3.jpg"
                                    class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                <div class="flex-1">
                                    <h6 class="mb-1">James Lemire</h6>
                                    <div class="font-size-12 text-muted">
                                        <p class="mb-1">It will seem like simplified English.</p>
                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 1 hours ago</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="" class="text-reset notification-item">
                            <div class="d-flex">
                                <div class="avatar-xs me-3">
                                    <span class="avatar-title bg-success rounded-circle font-size-16">
                                        <i class="ri-checkbox-circle-line"></i>
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <h6 class="mb-1">Your item is shipped</h6>
                                    <div class="font-size-12 text-muted">
                                        <p class="mb-1">If several languages coalesce the grammar</p>
                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 3 min ago</p>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <a href="" class="text-reset notification-item">
                            <div class="d-flex">
                                <img src="assets/images/users/avatar-4.jpg"
                                    class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                <div class="flex-1">
                                    <h6 class="mb-1">Salena Layfield</h6>
                                    <div class="font-size-12 text-muted">
                                        <p class="mb-1">As a skeptical Cambridge friend of mine occidental.</p>
                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 1 hours ago</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="p-2 border-top">
                        <div class="d-grid">
                            <a class="btn btn-sm btn-link font-size-14 text-center" href="javascript:void(0)">
                                <i class="mdi mdi-arrow-right-circle me-1"></i> View More..
                            </a>
                        </div>
                    </div>
                </div>
            </div>


            <div class="dropdown d-inline-block user-dropdown">
                <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="rounded-circle header-profile-user" src="assets/images/users/avatar-1.jpg"
                        alt="Header Avatar">
                    <span class="d-none d-xl-inline-block ms-1">Julia</span>
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <!-- item-->
                    <a class="dropdown-item" href="#"><i class="ri-user-line align-middle me-1"></i> Profile</a>
                    <a class="dropdown-item" href="#"><i class="ri-wallet-2-line align-middle me-1"></i> My Wallet</a>
                    <a class="dropdown-item d-block" href="#"><span class="badge bg-success float-end mt-1">11</span><i class="ri-settings-2-line align-middle me-1"></i> Settings</a>
                    <a class="dropdown-item" href="#"><i class="ri-lock-unlock-line align-middle me-1"></i> Lock screen</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="#"><i class="ri-shut-down-line align-middle me-1 text-danger"></i> Logout</a>
                </div>
            </div>

            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">
                    <i class="ri-settings-2-line"></i>
                </button>
            </div>
            
        </div>
    </div>
</header>
    
    <div class="topnav">
        <div class="container-fluid">
            <nav class="navbar navbar-light navbar-expand-lg topnav-menu">
    
                <div class="collapse navbar-collapse" id="topnav-menu-content">
                    <ul class="navbar-nav">

                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                <i class="ri-dashboard-line me-2"></i> <?php echo $lang["t-dashboards"]; ?>
                            </a>
                        </li>
    
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-uielement" role="button"
                            >
                                <i class="ri-pencil-ruler-2-line me-2"></i><?php echo $lang["t-ui-elements"]; ?> <div class="arrow-down"></div>
                            </a>

                            <div class="dropdown-menu mega-dropdown-menu px-2 dropdown-mega-menu-xl"
                                aria-labelledby="topnav-uielement">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div>
                                            <a href="ui-alerts.php" class="dropdown-item"><?php echo $lang["t-alerts"]; ?></a>
                                            <a href="ui-buttons.php" class="dropdown-item"><?php echo $lang["t-buttons"]; ?></a>
                                            <a href="ui-cards.php" class="dropdown-item"><?php echo $lang["t-cards"]; ?></a>
                                            <a href="ui-carousel.php" class="dropdown-item"><?php echo $lang["t-carousel"]; ?></a>
                                            <a href="ui-dropdowns.php" class="dropdown-item"><?php echo $lang["t-dropdowns"]; ?></a>
                                            <a href="ui-grid.php" class="dropdown-item"><?php echo $lang["t-grid"]; ?></a>
                                            <a href="ui-images.php" class="dropdown-item"><?php echo $lang["t-images"]; ?></a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div>
                                            <a href="ui-lightbox.php" class="dropdown-item"><?php echo $lang["t-lightbox"]; ?></a>
                                            <a href="ui-modals.php" class="dropdown-item"><?php echo $lang["t-modals"]; ?></a>
                                            <a href="ui-offcanvas.php" class="dropdown-item"><?php echo $lang["t-offcanvas"]; ?></a>
                                            <a href="ui-rangeslider.php" class="dropdown-item"><?php echo $lang["t-range-slider"]; ?></a>
                                            <a href="ui-roundslider.php" class="dropdown-item"><?php echo $lang["t-round-slider"]; ?></a>
                                            <a href="ui-session-timeout.php" class="dropdown-item"><?php echo $lang["t-session-timeout"]; ?></a>
                                            <a href="ui-progressbars.php" class="dropdown-item"><?php echo $lang["t-progress-bars"]; ?></a>                                           
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div>
                                            <a href="ui-sweet-alert.php" class="dropdown-item"><?php echo $lang["t-sweetalert"]; ?></a>
                                            <a href="ui-tabs-accordions.php" class="dropdown-item"><?php echo $lang["t-tabs-accordions"]; ?></a>
                                            <a href="ui-typography.php" class="dropdown-item"><?php echo $lang["t-typography"]; ?></a>
                                            <a href="ui-video.php" class="dropdown-item"><?php echo $lang["t-Video"]; ?></a>
                                            <a href="ui-general.php" class="dropdown-item"><?php echo $lang["t-general"]; ?></a>
                                            <a href="ui-rating.php" class="dropdown-item"><?php echo $lang["t-rating"]; ?></a>
                                            <a href="ui-notifications.php" class="dropdown-item"><?php echo $lang["t-notifications"]; ?></a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </li>
                        
                       

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-apps" role="button"
                            >
                                <i class="ri-apps-2-line me-2"></i><?php echo $lang["t-apps"]; ?> <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-apps">

                                <a href="calendar.php" class="dropdown-item"><?php echo $lang["t-calendar"]; ?></a>
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-email"
                                        role="button">
                                        Email <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-email">
                                        <a href="email-inbox.php" class="dropdown-item"><?php echo $lang["t-inbox"]; ?></a>
                                        <a href="email-read.php" class="dropdown-item"><?php echo $lang["t-read-email"]; ?></a>
                                    </div>
                                </div>
                            </div>
                        </li>
    
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-components" role="button"
                            >
                                <i class="ri-stack-line me-2"></i><?php echo $lang["t-components"]; ?> <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-components">
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-form"
                                        role="button">
                                        <?php echo $lang["t-advanced-ui"]; ?> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-form">
                                        <a href="advance-rangeslider.php" class="dropdown-item"><?php echo $lang["t-range-slider"]; ?></a>
                                        <a href="advance-roundslider.php" class="dropdown-item"><?php echo $lang["t-round-slider"]; ?></a>
                                        <a href="advance-session-timeout.php" class="dropdown-item"><?php echo $lang["t-session-timeout"]; ?></a>
                                        <a href="advance-sweet-alert.php" class="dropdown-item"><?php echo $lang["t-sweetalert"]; ?></a>
                                        <a href="advance-rating.php" class="dropdown-item"><?php echo $lang["t-rating"]; ?></a>
                                        <a href="advance-notification.php" class="dropdown-item"><?php echo $lang["t-notifications"]; ?></a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-form"
                                        role="button">
                                        <?php echo $lang["t-forms"]; ?> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-form">
                                        <a href="form-elements.php" class="dropdown-item"><?php echo $lang["t-form-elements"]; ?></a>
                                        <a href="form-validation.php" class="dropdown-item"><?php echo $lang["t-form-validation"]; ?></a>
                                        <a href="form-advanced.php" class="dropdown-item"><?php echo $lang["t-form-advanced-plugins"]; ?></a>
                                        <a href="form-editors.php" class="dropdown-item"><?php echo $lang["t-form-editors"]; ?></a>
                                        <a href="form-uploads.php" class="dropdown-item"><?php echo $lang["t-form-file-upload"]; ?></a>
                                        <a href="form-wizard.php" class="dropdown-item"><?php echo $lang["t-form-wizard"]; ?></a>
                                        <a href="form-mask.php" class="dropdown-item"><?php echo $lang["t-form-mask"]; ?></a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-table"
                                        role="button">
                                        <?php echo $lang["t-tables"]; ?> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-table">
                                        <a href="tables-basic.php" class="dropdown-item"><?php echo $lang["t-basic-tables"]; ?></a>
                                        <a href="tables-datatable.php" class="dropdown-item"><?php echo $lang["t-data-tables"]; ?></a>
                                        <a href="tables-responsive.php" class="dropdown-item"><?php echo $lang["t-responsive-table"]; ?></a>
                                        <a href="tables-editable.php" class="dropdown-item"><?php echo $lang["t-editable-table"]; ?></a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-charts"
                                        role="button">
                                        <?php echo $lang["t-charts"]; ?> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-charts">
                                        <a href="charts-apex.php" class="dropdown-item"><?php echo $lang["t-apex-charts"]; ?></a>
                                        <a href="charts-chartjs.php" class="dropdown-item"><?php echo $lang["t-chartjs-charts"]; ?></a>
                                        <a href="charts-flot.php" class="dropdown-item"><?php echo $lang["t-flot-charts"]; ?></a>
                                        <a href="charts-knob.php" class="dropdown-item"><?php echo $lang["t-jquery-knob-charts"]; ?></a>
                                        <a href="charts-sparkline.php" class="dropdown-item"><?php echo $lang["t-sparkline-charts"]; ?></a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-icons"
                                        role="button">
                                        <?php echo $lang["t-icons"]; ?> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-icons">
                                        <a href="icons-remix.php" class="dropdown-item"><?php echo $lang["t-remix-icons"]; ?></a>
                                        <a href="icons-materialdesign.php" class="dropdown-item"><?php echo $lang["t-material-design"]; ?></a>
                                        <a href="icons-dripicons.php" class="dropdown-item"><?php echo $lang["t-dripicons"]; ?></a>
                                        <a href="icons-fontawesome.php" class="dropdown-item"><?php echo $lang["t-font-awesome"]; ?></a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-map"
                                        role="button">
                                        <?php echo $lang["t-maps"]; ?> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-map">
                                        <a href="maps-google.php" class="dropdown-item"><?php echo $lang["t-google-maps"]; ?></a>
                                        <a href="maps-vector.php" class="dropdown-item"><?php echo $lang["t-vector-maps"]; ?></a>
                                    </div>
                                </div>
                            </div>
                        </li>
    
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-more" role="button"
                            >
                                <i class="ri-file-copy-2-line me-2"></i><?php echo $lang["t-pages"]; ?> <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-more">
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-auth"
                                        role="button">
                                        <?php echo $lang["t-authentication"]; ?> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-auth">
                                        <a href="auth-login.php" class="dropdown-item"><?php echo $lang["t-login"]; ?></a>
                                        <a href="auth-register.php" class="dropdown-item"><?php echo $lang["t-register"]; ?></a>
                                        <a href="auth-recoverpw.php" class="dropdown-item"><?php echo $lang["t-recover-password"]; ?></a>
                                        <a href="auth-lock-screen.php" class="dropdown-item"><?php echo $lang["t-lock-screen"]; ?></a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-utility"
                                        role="button">
                                        <?php echo $lang["t-utility"]; ?> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-utility">
                                        <a href="pages-starter.php" class="dropdown-item"><?php echo $lang["t-starter-page"]; ?></a>
                                        <a href="pages-timeline.php" class="dropdown-item"><?php echo $lang["t-timeline"]; ?></a>
                                        <a href="pages-directory.php" class="dropdown-item"><?php echo $lang["t-directory"]; ?></a>
                                        <a href="pages-invoice.php" class="dropdown-item"><?php echo $lang["t-invoices"]; ?></a>
                                        <a href="pages-404.php" class="dropdown-item"><?php echo $lang["t-error-404"]; ?></a>
                                        <a href="pages-500.php" class="dropdown-item"><?php echo $lang["t-error-500"]; ?></a>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-layout" role="button">
                                <i class="ri-layout-3-line me-2"></i><span key="t-layouts"><?php echo $lang["t-layouts"]; ?></span> <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-layout">
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-layout-verti"
                                        role="button">
                                        <span key="t-vertical"><?php echo $lang["t-vertical"]; ?></span> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-layout-verti">
                                        <a href="layouts-dark-sidebar.php" class="dropdown-item" key="t-dark-sidebar"><?php echo $lang["t-dark-sidebar"]; ?></a>
                                        <a href="layouts-compact-sidebar.php" class="dropdown-item" key="t-compact-sidebar"><?php echo $lang["t-compact-sidebar"]; ?></a>
                                        <a href="layouts-icon-sidebar.php" class="dropdown-item" key="t-icon-sidebar"><?php echo $lang["t-icon-sidebar"]; ?></a>
                                        <a href="layouts-boxed.php" class="dropdown-item" key="t-boxed-width"><?php echo $lang["t-boxed-layout"]; ?></a>
                                        <a href="layouts-preloader.php" class="dropdown-item" key="t-preloader"><?php echo $lang["t-preloader"]; ?></a>
                                        <a href="layouts-colored-sidebar.php" class="dropdown-item" key="t-colored-sidebar"><?php echo $lang["t-colored-sidebar"]; ?></a>
                                    </div>
                                </div>
    
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-layout-hori"
                                        role="button">
                                        <span key="t-horizontal"><?php echo $lang["t-horizontal"]; ?></span> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-layout-hori">
                                        <a href="layouts-horizontal.php" class="dropdown-item" key="t-horizontal"><?php echo $lang["t-horizontal"]; ?></a>
                                        <a href="layouts-hori-topbar-light.php" class="dropdown-item" key="t-topbar-light"><?php echo $lang["t-topbar-light"]; ?></a>
                                        <a href="layouts-hori-boxed-width.php" class="dropdown-item" key="t-boxed-width"><?php echo $lang["t-boxed-width"]; ?></a>
                                        <a href="layouts-hori-preloader.php" class="dropdown-item" key="t-preloader"><?php echo $lang["t-preloader"]; ?></a>
                                        <a href="layouts-hori-colored-header.php" class="dropdown-item" key="t-colored-topbar"><?php echo $lang["t-colored-header"]; ?></a>
                                    </div>
                                </div>
                            </div>
                        </li>
    
                    </ul>
                </div>
            </nav>
        </div>
    </div>