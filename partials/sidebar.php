<?php

    if(!empty($_SESSION['lang'])){
        $sessionlang = $_SESSION['lang'];
        require_once ('assets/lang-php/' .$sessionlang. '.php');
    }else{
        require_once ('assets/lang-php/en.php');
    }
?>
<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!-- User details -->
        <div class="user-profile text-center mt-3">
            <div class="">
                <img src="assets/images/users/avatar-1.jpg" alt="" class="avatar-md rounded-circle">
            </div>
            <div class="mt-3">
                <h4 class="font-size-16 mb-1">Kelly Beck</h4>
                <span class="text-muted"><i class="ri-record-circle-line align-middle font-size-14 text-success"></i> Online</span>
            </div>
        </div>

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Menu</li>

                <li>
                    <a href="index.php" class="waves-effect">
                        <i class="ri-dashboard-line"></i><span class="badge rounded-pill bg-success float-end">30</span>
                        <span><?php echo $lang["t-dashboards"]; ?></span>
                    </a>
                </li>

                <li>
                    <a href="calendar.php" class=" waves-effect">
                        <i class="ri-calendar-2-line"></i>
                        <span><?php echo $lang["t-calendar"]; ?></span>
                    </a>
                </li>
                
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-mail-send-line"></i>
                        <span><?php echo $lang["t-email"]; ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="email-inbox.php"><?php echo $lang["t-inbox"]; ?></a></li>
                        <li><a href="email-read.php"><?php echo $lang["t-read-email"]; ?></a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-layout-3-line"></i>
                        <span><?php echo $lang["t-layouts"]; ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li>
                            <a href="javascript: void(0);" class="has-arrow"><span><?php echo $lang["t-vertical"]; ?></span></a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="layouts-dark-sidebar.php"><?php echo $lang["t-dark-sidebar"]; ?></a></li>
                                <li><a href="layouts-compact-sidebar.php"><?php echo $lang["t-compact-sidebar"]; ?></a></li>
                                <li><a href="layouts-icon-sidebar.php"><?php echo $lang["t-icon-sidebar"]; ?></a></li>
                                <li><a href="layouts-boxed.php"><?php echo $lang["t-boxed-layout"]; ?></a></li>
                                <li><a href="layouts-preloader.php"><?php echo $lang["t-preloader"]; ?></a></li>
                                <li><a href="layouts-colored-sidebar.php"><?php echo $lang["t-colored-sidebar"]; ?></a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow"><?php echo $lang["t-horizontal"]; ?></a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="layouts-horizontal.php"><?php echo $lang["t-horizontal"]; ?></a></li>
                                <li><a href="layouts-hori-topbar-light.php"><?php echo $lang["t-topbar-light"]; ?></a></li>
                                <li><a href="layouts-hori-boxed-width.php"><?php echo $lang["t-boxed-width"]; ?></a></li>
                                <li><a href="layouts-hori-preloader.php"><?php echo $lang["t-preloader"]; ?></a></li>
                                <li><a href="layouts-hori-colored-header.php"><?php echo $lang["t-colored-header"]; ?></a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li class="menu-title"><?php echo $lang["t-pages"]; ?></li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-account-circle-line"></i>
                        <span><?php echo $lang["t-authentication"]; ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="auth-login.php"><?php echo $lang["t-login"]; ?></a></li>
                        <li><a href="auth-register.php"><?php echo $lang["t-register"]; ?></a></li>
                        <li><a href="auth-recoverpw.php"><?php echo $lang["t-recover-password"]; ?></a></li>
                        <li><a href="auth-lock-screen.php"><?php echo $lang["t-lock-screen"]; ?></a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-profile-line"></i>
                        <span><?php echo $lang["t-utility"]; ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="pages-starter.php"><?php echo $lang["t-starter-page"]; ?></a></li>
                        <li><a href="pages-timeline.php"><?php echo $lang["t-timeline"]; ?></a></li>
                        <li><a href="pages-directory.php"><?php echo $lang["t-directory"]; ?></a></li>
                        <li><a href="pages-invoice.php"><?php echo $lang["t-invoices"]; ?></a></li>
                        <li><a href="pages-404.php"><?php echo $lang["t-error-404"]; ?></a></li>
                        <li><a href="pages-500.php"><?php echo $lang["t-error-500"]; ?></a></li>
                    </ul>
                </li>

                <li class="menu-title"><?php echo $lang["t-components"]; ?></li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-pencil-ruler-2-line"></i>
                        <span><?php echo $lang["t-ui-elements"]; ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="ui-alerts.php"><?php echo $lang["t-alerts"]; ?></a></li>
                        <li><a href="ui-buttons.php"><?php echo $lang["t-buttons"]; ?></a></li>
                        <li><a href="ui-cards.php"><?php echo $lang["t-cards"]; ?></a></li>
                        <li><a href="ui-carousel.php"><?php echo $lang["t-carousel"]; ?></a></li>
                        <li><a href="ui-dropdowns.php"><?php echo $lang["t-dropdowns"]; ?></a></li>
                        <li><a href="ui-grid.php"><?php echo $lang["t-grid"]; ?></a></li>
                        <li><a href="ui-images.php"><?php echo $lang["t-images"]; ?></a></li>
                        <li><a href="ui-lightbox.php"><?php echo $lang["t-lightbox"]; ?></a></li>
                        <li><a href="ui-modals.php"><?php echo $lang["t-modals"]; ?></a></li>
                        <li><a href="ui-offcanvas.php"><?php echo $lang["t-offcanvas"]; ?></a></li>
                        <li><a href="ui-progressbars.php"><?php echo $lang["t-progress-bars"]; ?></a></li>
                        <li><a href="ui-tabs-accordions.php"><?php echo $lang["t-tabs-accordions"]; ?></a></li>
                        <li><a href="ui-typography.php"><?php echo $lang["t-typography"]; ?></a></li>
                        <li><a href="ui-video.php"><?php echo $lang["t-Video"]; ?></a></li>
                        <li><a href="ui-general.php"><?php echo $lang["t-general"]; ?></a></li>
                        
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-vip-crown-2-line"></i>
                        <span><?php echo $lang["t-advanced-ui"]; ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="advance-rangeslider.php"><?php echo $lang["t-range-slider"]; ?></a></li>
                        <li><a href="advance-roundslider.php"><?php echo $lang["t-round-slider"]; ?></a></li>
                        <li><a href="advance-session-timeout.php"><?php echo $lang["t-session-timeout"]; ?></a></li>
                        <li><a href="advance-sweet-alert.php"><?php echo $lang["t-sweetalert"]; ?></a></li>
                        <li><a href="advance-rating.php"><?php echo $lang["t-rating"]; ?></a></li>
                        <li><a href="advance-notifications.php"><?php echo $lang["t-notifications"]; ?></a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="waves-effect">
                        <i class="ri-eraser-fill"></i>
                        <span class="badge rounded-pill bg-danger float-end">8</span>
                        <span><?php echo $lang["t-forms"]; ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="form-elements.php"><?php echo $lang["t-form-elements"]; ?></a></li>
                        <li><a href="form-validation.php"><?php echo $lang["t-form-validation"]; ?></a></li>
                        <li><a href="form-advanced.php"><?php echo $lang["t-form-advanced-plugins"]; ?></a></li>
                        <li><a href="form-editors.php"><?php echo $lang["t-form-editors"]; ?></a></li>
                        <li><a href="form-uploads.php"><?php echo $lang["t-form-file-upload"]; ?></a></li>
                        <li><a href="form-wizard.php"><?php echo $lang["t-form-wizard"]; ?></a></li>
                        <li><a href="form-mask.php"><?php echo $lang["t-form-mask"]; ?></a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-table-2"></i>
                        <span><?php echo $lang["t-tables"]; ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="tables-basic.php"><?php echo $lang["t-basic-tables"]; ?></a></li>
                        <li><a href="tables-datatable.php"><?php echo $lang["t-data-tables"]; ?></a></li>
                        <li><a href="tables-responsive.php"><?php echo $lang["t-responsive-table"]; ?></a></li>
                        <li><a href="tables-editable.php"><?php echo $lang["t-editable-table"]; ?></a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-bar-chart-line"></i>
                        <span><?php echo $lang["t-charts"]; ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="charts-apex.php"><?php echo $lang["t-apex-charts"]; ?></a></li>
                        <li><a href="charts-chartjs.php"><?php echo $lang["t-chartjs-charts"]; ?></a></li>
                        <li><a href="charts-flot.php"><?php echo $lang["t-flot-charts"]; ?></a></li>
                        <li><a href="charts-knob.php"><?php echo $lang["t-jquery-knob-charts"]; ?></a></li>
                        <li><a href="charts-sparkline.php"><?php echo $lang["t-sparkline-charts"]; ?></a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-brush-line"></i>
                        <span><?php echo $lang["t-icons"]; ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="icons-remix.php"><?php echo $lang["t-remix-icons"]; ?></a></li>
                        <li><a href="icons-materialdesign.php"><?php echo $lang["t-material-design"]; ?></a></li>
                        <li><a href="icons-dripicons.php"><?php echo $lang["t-dripicons"]; ?></a></li>
                        <li><a href="icons-fontawesome.php"><?php echo $lang["t-font-awesome"]; ?></a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-map-pin-line"></i>
                        <span><?php echo $lang["t-maps"]; ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="maps-google.php"><?php echo $lang["t-google-maps"]; ?></a></li>
                        <li><a href="maps-vector.php"><?php echo $lang["t-vector-maps"]; ?></a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-share-line"></i>
                        <span><?php echo $lang["t-multi-level"]; ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="javascript: void(0);"><?php echo $lang["t-level-1.1"]; ?></a></li>
                        <li><a href="javascript: void(0);" class="has-arrow"><?php echo $lang["t-level-1.2"]; ?></a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="javascript: void(0);"><?php echo $lang["t-level-2.1"]; ?></a></li>
                                <li><a href="javascript: void(0);"><?php echo $lang["t-level-2.2"]; ?></a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->