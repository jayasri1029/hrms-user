<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
         content="Reset your account password securely using email verification and OTP-based recovery.">
    <meta name="keywords"
        content="Reset your account password securely using email verification and OTP-based recovery.">
    <meta name="author" content="BSIT Software Services PVT LTD">
    <meta name="robots" content="index, follow">
    <title>Forgot Password</title>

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

    <style>
    .custom-alert {
        padding: 15px;
        border-radius: 4px;
        margin: 10px 0;
        position: relative;
        display: block;
    }

    .custom-alert.success {
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
    }

    .custom-alert.danger {
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
    }

    .custom-alert.warning {
        background-color: #fff3cd;
        border: 1px solid #ffeeba;
        color: #856404;
    }

    .custom-alert .close-btn {
        position: absolute;
        top: 8px;
        right: 12px;
        border: none;
        background: transparent;
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
    }

    .d-none {
        display: none !important;
    }
    </style>

</head>

<body class="account-page bg-white">

    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>
    <?php
$CI =& get_instance();


?>


    <?php $email = $this->session->flashdata('otp_email'); ?>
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
                                <div class="card-body p-5">
                                    <div style='margin-bottom:10px;height:40px'>
                                        <?php
                                                 $alertMessage = '';
                                                 $alertClass = '';

                                                      if ($this->session->flashdata('error')) {
                                                                    $alertMessage = $this->session->flashdata('error');
                                                                    $alertClass = 'danger';
                                                      } elseif ($this->session->flashdata('success')) {
                                                                    $alertMessage = $this->session->flashdata('success');
                                                                    $alertClass = 'success';
                                                         }
                                                       ?>

                                        <?php if (!empty($alertMessage)) : ?>
                                        <div id="alertBox" class="custom-alert <?= $alertClass ?>">
                                            <span id="alertMessage"><?= $alertMessage ?></span>
                                            <button class="close-btn" onclick="closeAlert()">×</button>
                                        </div>
                                        <script>
                                        setTimeout(() => {
                                            let alertBoxs = document.getElementById('alertBox')
                                            alertBoxs.classList.remove('show');
                                            alertBoxs.classList.add('d-none')
                                        }, 2500);
                                        </script>
                                        <?php else: ?>
                                        <div id="alertBox" class="custom-alert d-none">
                                            <span id="alertMessage"></span>
                                            <button class="close-btn" onclick="closeAlert()">×</button>
                                        </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="login-userheading">
                                        <h3>Forgot password?</h3>
                                        <h4>If you forgot your password, well, then we’ll email you instructions to
                                            reset your password.</h4>
                                    </div>
                                    <?php if (!isset($email)) : ?>
                                    <form method="post" action="<?= base_url('Auth/reset_password_request') ?>">

                                        <div class="mb-3">
                                            <label class="form-label">Email <span class="text-danger"> *</span></label>
                                            <div class="input-group">
                                                <input type="email" name="emailaddress" placeholder="Enter your email"
                                                    value="<?= isset($email) ? $email : '' ?>"
                                                    class="form-control border-end-0" required>
                                                <span class="input-group-text border-start-0">
                                                    <i class="ti ti-mail"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="form-login">
                                            <button type="submit" class="btn btn-login">Send OTP</button>
                                        </div>
                                        <div class="signinform text-center">
                                            <h4>Return to<a href="login" class="hover-a"> login </a></h4>
                                        </div>
                                        <div class="form-setlogin or-text">
                                            <!-- <h4>OR</h4> -->
                                        </div>

                                    </form>
                                    <?php else: ?>
                                    <form onsubmit="return valid()" method="post"
                                        action="<?= base_url('Auth/verify_otp_and_reset') ?>">

                                        <input type="hidden" name="email" value="<?= $email ?>">

                                        <div class="form-group mb-2">
                                            <input type="text" name="otp" id="otp" class="form-control"
                                                placeholder="Enter OTP">
                                        </div>
                                        <div class="form-group mb-2">
                                            <input type="password" name="new_password" id="new" class="form-control"
                                                placeholder="New Password">
                                        </div>
                                        <div class="form-group mb-3">
                                            <input type="password" name="confirm_password" id="confirm"
                                                class="form-control" placeholder="Confirm Password">
                                        </div>



                                        <div class="form-login">
                                            <button type="submit" class="btn btn-login">Reset Password</button>
                                        </div>
                                        <div class="signinform text-center">
                                            <h4>Return to<a href="login" class="hover-a"> login </a></h4>
                                        </div>
                                        <div class="form-setlogin or-text">
                                            <!-- <h4>OR</h4> -->
                                        </div>

                                    </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php $this->load->view('layout/loginfooter');?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
    function showAlert(message, type = 'danger') {
        const alertBox = document.getElementById('alertBox');
        const alertMessage = document.getElementById('alertMessage');

        alertMessage.innerText = message;
        alertBox.className = `custom-alert ${type}`;
        alertBox.classList.remove('d-none');
        setTimeout(() => {
            alertBox.classList.remove('show');
            alertBox.classList.add('d-none')
        }, 2500)
    }

    function closeAlert() {
        document.getElementById('alertBox').classList.add('d-none');
    }

    function valid() {
        const otp = document.getElementById('otp').value.trim();
        const newPassword = document.getElementById('new').value.trim();
        const confirmPassword = document.getElementById('confirm').value.trim();

        if (!otp) {
            showAlert("OTP is required.");
            return false;
        }
        if (!newPassword) {
            showAlert("New password is required.");
            return false;
        }
        if (newPassword.length < 8) {
            showAlert("Password must be at least 8 characters long.");
            return false;
        }
        if (!/[A-Z]/.test(newPassword)) {
            showAlert("Password must contain at least one uppercase letter.");
            return false;
        }
        if (!/[a-z]/.test(newPassword)) {
            showAlert("Password must contain at least one lowercase letter.");
            return false;
        }
        if (!/\d/.test(newPassword)) {
            showAlert("Password must contain at least one number.");
            return false;
        }
        if (!/[\W_]/.test(newPassword)) {
            showAlert("Password must contain at least one special character.");
            return false;
        }
        if (!confirmPassword) {
            showAlert("Confirm Password is required.");
            return false;
        }
        if (newPassword !== confirmPassword) {
            showAlert("New passwords do not match.");
            return false;
        }


    }
    </script>
    <!-- /Main Wrapper -->


    <!-- jQuery -->
    <script src="assets/js/jquery-3.7.1.min.js" type="d9937e0df7762e6a65e2cde0-text/javascript"></script>

    <!-- Feather Icon JS -->
    <script src="assets/js/feather.min.js" type="d9937e0df7762e6a65e2cde0-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/bootstrap.bundle.min.js" type="d9937e0df7762e6a65e2cde0-text/javascript"></script>

    <!-- Custom JS -->
    <script src="assets/js/script.js" type="d9937e0df7762e6a65e2cde0-text/javascript"></script>


    <script src="<?= base_url('cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')?>"
        data-cf-settings="d9937e0df7762e6a65e2cde0-|49" defer></script>
    <script defer
        src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"rayId":"9638f6595fcc17d7","version":"2025.7.0","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}'
        crossorigin="anonymous"></script>
</body>

</html>