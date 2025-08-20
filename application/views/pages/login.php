<!DOCTYPE html>
<html lang="en">


<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
       content="Login to your account to access personalized features, manage your profile, track updates, and stay connected.">
    <meta name="keywords"
       content="Login to your account to access personalized features, manage your profile, track updates, and stay connected.">
    <meta name="author" content="Bsit">
    <meta name="robots" content="index, follow">
    <title>Login</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="account-page bg-white">

    <div id="global-loader" >
			<div class="whirly-loader"> </div>
		</div>
	
    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <div class="account-content">
            <div class="login-wrapper login-new">
                <div class="row w-100">
                    <div class="col-lg-5 mx-auto">
                        <div class="login-content user-login">
                            <div class="login-logo">
                                <img src="assets/img/logo.svg" alt="img">
                                <a href="index-2.html" class="login-logo logo-white">
                                    <img src="assets/img/logo-white.svg" alt="Img">
                                </a>
                            </div>

                            <div class="card">
                                <div style='margin-top:10px;height:20px;margin-left:10px;margin-right:10px;'>
                                    <?php $CI =& get_instance(); ?>
                                    <?php if ($CI->session->flashdata('error')): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert" id='alertBox'>
                                        <?= $CI->session->flashdata('error') ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                     <script>setTimeout(() => {
                                            let alertBoxs = document.getElementById('alertBox')
                                            alertBoxs.classList.remove('show');
                                            alertBoxs.classList.add('d-none')
                                        }, 2500);</script>

                                    <?php endif; ?>
                                    <?php if ($CI->session->flashdata('password_success')): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert" id='alertBoxs'>
                                        <?= $CI->session->flashdata('password_success') ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                     <script>setTimeout(() => {
                                            let alertBoxs = document.getElementById('alertBoxs')
                                            alertBoxs.classList.remove('show');
                                            alertBoxs.classList.add('d-none')
                                        }, 2500);</script>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body p-5">
                                    <div class="login-userheading">
                                        <center>
                                            <h3>Sign In</h3>
                                        </center>
                                        <h4>Access the Employee panel using your email and passcode.</h4>
                                    </div>
                                    <form method="post" action="<?= base_url('Login/auth') ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Email <span class="text-danger"> *</span></label>
                                            <div class="input-group">
                                                <input type="text" class="form-control border-end-0" id="emailaddress"
                                                    name="email" placeholder="Enter your email"
                                                    value="<?= $this->session->flashdata('old_email'); ?>">
                                                <span class="input-group-text border-start-0">
                                                    <i class="ti ti-mail"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Password <span class="text-danger">
                                                    *</span></label>
                                            <div class="pass-group">
                                                <input type="password" class="pass-input form-control" id="password"
                                                    name="password" placeholder="Enter your password"
                                                    value="<?= $this->session->flashdata('old_password'); ?>">
                                                <span class="ti toggle-password ti-eye-off text-gray-9"></span>
                                            </div>
                                        </div>
                                        <div class="form-login authentication-check">
                                            <div class="row">
                                                <div class="col-12 d-flex align-items-center justify-content-between">
                                                    <div class="custom-control custom-checkbox">
                                                        <!-- <label class="checkboxs ps-4 mb-0 pb-0 line-height-1 fs-16 text-gray-6">
                                                                <input type="checkbox" class="form-control">
                                                                <span class="checkmarks"></span>Remember me
                                                            </label> -->
                                                    </div>
                                                    <div class="text-end">
                                                        <a class="text-orange fs-16 fw-medium"
                                                            href="forgetpassword">Forgot Password?</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-login">
                                            <button type="submit" class="btn btn-primary w-100">Sign In</button>
                                        </div>
                                    </form>
                                    <!-- <div class="signinform">
                                                <h4>New on our platform?<a href="register.html" class="hover-a"> Create an account</a></h4>
                                            </div>
                                            <div class="form-setlogin or-text">
                                                <h4>OR</h4>
                                            </div> -->
                                    <!-- <div class="mt-2">
                                                <div class="d-flex align-items-center justify-content-center flex-wrap">
                                                    <div class="text-center me-2 flex-fill">
                                                        <a href="javascript:void(0);"
                                                            class="br-10 p-2 btn btn-info d-flex align-items-center justify-content-center">
                                                            <img class="img-fluid m-1" src="assets/img/icons/facebook-logo.svg" alt="Facebook">
                                                        </a>
                                                    </div>
                                                    <div class="text-center me-2 flex-fill">
                                                        <a href="javascript:void(0);"
                                                            class="btn btn-white br-10 p-2  border d-flex align-items-center justify-content-center">
                                                            <img class="img-fluid m-1" src="assets/img/icons/google-logo.svg" alt="Facebook">
                                                        </a>
                                                    </div>
                                                    <div class="text-center flex-fill">
                                                        <a href="javascript:void(0);"
                                                            class="bg-dark br-10 p-2 btn btn-dark d-flex align-items-center justify-content-center">
                                                            <img class="img-fluid m-1" src="assets/img/icons/apple-logo.svg" alt="Apple">
                                                        </a>
                                                    </div>
                                                </div>
                                            </div> -->
                                </div>
                            </div>

                        </div>
                        <?php $this->load->view('layout/loginfooter');?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->

    <!-- jQuery -->
    <script src="assets/js/jquery-3.7.1.min.js" type="5ac712e9c89354462b87a3d9-text/javascript"></script>

    <!-- Feather Icon JS -->
    <script src="assets/js/feather.min.js" type="5ac712e9c89354462b87a3d9-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/bootstrap.bundle.min.js" type="5ac712e9c89354462b87a3d9-text/javascript"></script>

    <!-- Custom JS -->
    <script src="assets/js/script.js" type="5ac712e9c89354462b87a3d9-text/javascript"></script>

    <script src="<?= base_url('cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')?>"
        data-cf-settings="5ac712e9c89354462b87a3d9-|49" defer></script>
    <script defer
        src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"rayId":"9638f6508e89cb4f","version":"2025.7.0","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}'
        crossorigin="anonymous"></script>
</body>


</html>