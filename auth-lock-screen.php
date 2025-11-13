<?php include 'partials/session.php'; ?>
<?php include 'partials/main.php'; ?>

    <head>
        
    <?php includeFileWithVariables('partials/title-meta.php', array('title' => 'Lock screen')); ?>

    <?php include 'partials/head-css.php'; ?>

    </head>

    <body class="auth-body-bg">
        <div class="bg-overlay"></div>
        <div class="wrapper-page">
            <div class="container-fluid p-0">
                <div class="card">
                    <div class="card-body">
    
                        <div class="text-center mt-4">
                            <div class="mb-3">
                                <a href="index.php" class="auth-logo">
                                    <img src="assets/images/logo-dark.png" height="30" class="logo-dark mx-auto" alt="">
                                    <img src="assets/images/logo-light.png" height="30" class="logo-light mx-auto" alt="">
                                </a>
                            </div>
                        </div>
    
                        <div class="p-3">
                            <form class="form-horizontal mt-3" action="index.php">
    
                                <div class="text-center mb-4">
                                    <img src="assets/images/users/avatar-1.jpg" class="rounded-circle avatar-lg img-thumbnail" alt="thumbnail">
                                </div>
    
                                <div class="form-group mb-3 row " >
                                    <div class="col-12">
                                        <input class="form-control" type="password" id="password-input" value=""  name="password"  placeholder="Password">
                                        <span></span>
                                    </div>
                                </div>
    
                                <div class="form-group text-center row mt-3">
                                    <div class="col-12">
                                        <button class="btn btn-info w-100 waves-effect waves-light" type="submit">Log In</button>
                                    </div>
                                </div>
    
                                <div class="form-group mt-4 mb-0 row">
                                    <div class="col-12 text-center">
                                        <a href="auth-login.php" class="text-muted">Not you?</a>
                                    </div>
                                </div>
                            </form>
                        </div>
    
                    </div>
                    <!-- end cardbody -->
                </div>
                <!-- end card -->
            </div>
        </div>

        <?php include 'partials/vendor-scripts.php'; ?>
        
        <script src="assets/js/app.js"></script>

    </body>
</html>
