<!DOCTYPE html>
<html lang="en">


<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="View and update your personal profile information, contact details, and account settings securely.">
    <meta name="keywords"
        content="View and update your personal profile information, contact details, and account settings securely.">
    <meta name="author" content="BSIT Software Services Pvt Ltd">
    <meta name="robots" content="index, follow">
    <title>Profile</title>

    <!-- <script src="assets/js/theme-script.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script> -->

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- animation CSS -->
    <link rel="stylesheet" href="assets/css/animate.css">

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">

    <!-- Datatable CSS -->
    <link rel="stylesheet" href="assets/css/dataTables.bootstrap5.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">

    <!-- Color Picker Css -->
    <link rel="stylesheet" href="assets/plugins/%40simonwep/pickr/themes/nano.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>
    <?php
      $CI =& get_instance();
      $user_name = $CI->session->userdata('user_name');
      $user_email = $CI->session->userdata('user_email');


     ?>


    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <?php $this->load->view('layout/header');?>
        <?php $this->load->view('layout/sidebar');?>
        <!-- /Two Col Sidebar -->
        <?php if ($this->session->flashdata('goto_bank_tab')): ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const targetTab = document.querySelector('a[href="#bank_setting"]');
            if (targetTab) {
                const tab = new bootstrap.Tab(targetTab);
                tab.show();
            }
        });
        </script>


        <?php endif; ?>
        <?php if ($this->session->flashdata('goto_bank_tab_pass')): ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const targetTab = document.querySelector('a[href="#friends_setting"]');
            if (targetTab) {
                const tab = new bootstrap.Tab(targetTab);
                tab.show();
            }
        });
        </script>


        <?php endif; ?>
        <div class="page-wrapper">
            <div class="content">
                <div class="page-header">
                    <!-- <div class="page-title">
							<h4>Profile</h4>
							<h6>User Profile</h6>
						</div> -->
                </div>
                <!-- /product list -->
                <div class="card">
                    <div class="content-page">
                        <div class="content">

                            <!-- Start Content-->
                            <div class="container-fluid">
                                <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                                    <div class="flex-grow-1">
                                        <h4 class="fs-18 fw-semibold m-0">Profile</h4>
                                    </div>

                                    <!-- <div class="text-end">
                            <ol class="breadcrumb m-0 py-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Components</a></li>
                                <li class="breadcrumb-item active">Profile</li>
                            </ol>
                        </div> -->
                                </div>

                                <div class="row">
                                    <div class="col-12">
                                        <div class="card">
                                            <img src="<?= base_url('assets/images/profile-bg.jpg')?>" class="rounded-top-2 img-fluid"
                                                   alt="image data">

                                            <div class="card-body">
                                                <div class="align-items-center">
                                                    <div id="profileAlert"
                                                        class="alert alert-success alert-dismissible fade d-none"
                                                        role="alert">
                                                        <span id="profileAlertMessage"></span>
                                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                            aria-label="Close">X</button>
                                                    </div>

                                                    <div class="hando-main-sections d-flex">
                                                        <div class="hando-profile-main">
                                                            <!-- Profile Picture Display -->
                                                            <?php
                                                    $default = base_url('assets/images/users/default.jpg');
                                                    $session_image = $this->session->userdata('user_image');
                                                    $image_path = FCPATH . 'assets/images/users/' . $session_image;

                                                    $image = (!empty($session_image) && file_exists($image_path))
                                                                ? base_url('assets/images/users/' . $session_image)
                                                             : $default;
                                                ?>

                                                            <div style="position: relative; display: inline-block;">
                                                                <img id="profileImage" src="<?= $image ?>"
                                                                    class="rounded-circle img-fluid avatar-xxl img-thumbnail"
                                                                    style="width:100px;height:100px;"
                                                                    alt="Profile Image">

                                                                <!-- Camera Icon Label -->
                                                                <label for="fileInput"
                                                                    style="position: absolute;  right: 0; cursor: pointer;">
                                                                    <span class="img-thumbnail"
                                                                        style="background: #fff; border-radius: 50%; padding: 6px; display: inline-block;">
                                                                        <i class="fa-solid fa-camera"
                                                                            style="color: black;"></i>
                                                                    </span>
                                                                </label>

                                                                <!-- Hidden File Input -->
                                                                <input type="file" name="file" id="fileInput"
                                                                    style="display: none;"
                                                                    accept=".jpg,.jpeg,.png,.webp">
                                                            </div>


                                                            <!-- JavaScript -->
                                                            <script>
                                                            function showProfileAlertAndReload(message, type =
                                                                'success') {
                                                                const alertBox = document.getElementById(
                                                                'profileAlert');
                                                                const alertMessage = document.getElementById(
                                                                    'profileAlertMessage');

                                                                alertBox.classList.remove('d-none', 'alert-success',
                                                                    'alert-danger');
                                                                alertBox.classList.add('alert-' + type, 'show');
                                                                alertMessage.textContent = message;

                                                                // Wait 2.5 seconds then reload
                                                                setTimeout(() => {
                                                                    location.reload();
                                                                }, 2000);
                                                            }


                                                            document.getElementById('fileInput').addEventListener(
                                                                'change',
                                                                function() {
                                                                    let formData = new FormData();
                                                                    formData.append('file', this.files[0]);

                                                                    fetch('<?= base_url("Profile/upload_profile_image") ?>', {
                                                                            method: 'POST',
                                                                            body: formData
                                                                        }).then(response => response.json())
                                                                        .then(data => {
                                                                            if (data.status === 'success') {
                                                                                // Update profile image immediately (optional)
                                                                                document.getElementById(
                                                                                        'profileImage')
                                                                                    .src = data.image + '?' +
                                                                                    new Date()
                                                                                    .getTime();

                                                                                // Show alert and reload
                                                                                showProfileAlertAndReload(
                                                                                    'Profile image updated successfully!',
                                                                                    'success');
                                                                            } else {
                                                                                // Create a temporary element to strip HTML
                                                                                var tempDiv = document
                                                                                    .createElement("div");
                                                                                tempDiv.innerHTML = data
                                                                                .message;
                                                                                var cleanMessage = tempDiv
                                                                                    .textContent ||
                                                                                    tempDiv.innerText ||
                                                                                    "Image upload failed";

                                                                                alert(cleanMessage);
                                                                            }

                                                                        }).catch(error => {
                                                                            console.error('Upload error:',
                                                                                error);
                                                                            alert(
                                                                                'An unexpected error occurred.');
                                                                        });
                                                                });
                                                            </script>

                                                        </div>


                                                        <div class="overflow-hidden ms-md-4 ms-0 "
                                                            style='margin-top:10px;'>
                                                            <h4 class="m-0 text-dark fs-20 mt-2 mt-md-0">
                                                                <?= $user_name?></h4>
                                                            <p class="my-1 text-muted fs-16">
                                                                <?= isset($profile['designation_name']) ? $profile['designation_name'] : 'Application Developer' ?><br />
                                                                BSIT Software
                                                                Solutions Pvt Ltd</p>

                                                            <!-- <span class="fs-15"><i
                                                        class="mdi mdi-message me-2 align-middle"></i>Speaks:
                                                    <span>English <span
                                                            class="badge bg-primary-subtle text-primary px-2 py-1 fs-13 fw-normal">native</span>
                                                        , Canada, Alberta </span></span> -->
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <style>
                                .nav-link {
                                    margin-bottom: 10px;
                                }

                                .nav-item .active {
                                    background-color: #FE9F43;
                                    color: white !important;
                                }
                                </style>

                                <div class="row ">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-body pt-0">
                                                <ul class="nav nav-underline border-bottom pt-2" id="pills-tab"
                                                    role="tablist">

                                                    <li class="nav-item" role="presentation">
                                                        <a class="nav-link active p-2" id="setting_tab"
                                                            data-bs-toggle="tab" href="#profile_setting" role="tab">
                                                            <span class="d-block d-sm-none"><i class="fa-solid fa-user"></i></span>
                                                            <span class="d-none d-sm-block">Profile</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link p-2" id="friend_tab" data-bs-toggle="tab"
                                                            href="#friends_setting" role="tab">
                                                            <span class="d-block d-sm-none"><i class="fa-solid fa-lock"></i></span>
                                                            <span class="d-none d-sm-block">Change Password</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link p-2" id="bank_tab" data-bs-toggle="tab"
                                                            href="#bank_setting" role="tab">
                                                            <span class="d-block d-sm-none"><i class="fa-solid fa-building-columns"></i></span>
                                                            <span class="d-none d-sm-block">Bank Details</span>
                                                        </a>
                                                    </li>
                                                </ul>

                                                <div class="tab-content text-muted">


                                                    <div class="tab-pane active show pt-4" id="profile_setting"
                                                        role="tabpanel">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="card border">
                                                                    <div class="card-header">
                                                                        <h4 class="card-title mb-0">Personal Information
                                                                        </h4>
                                                                    </div>

                                                                    <div class="card-body">
                                                                        <?php if ($this->session->flashdata('success')): ?>
                                                                        <div class="alert alert-success alert-dismissible fade show"
                                                                            role="alert" id='sucbox'>
                                                                            <?= $this->session->flashdata('success'); ?>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="alert"
                                                                                aria-label="Close"><i
                                                                                    class="fa-solid fa-xmark"></i></button>
                                                                            <script>
                                                                            let alertBox = document.getElementById(
                                                                                'sucbox');
                                                                            setTimeout(() => {
                                                                                alertBox.classList.remove(
                                                                                    'show');
                                                                                alertBox.classList.add(
                                                                                'd-none');
                                                                            }, 2500);
                                                                            </script>
                                                                        </div>
                                                                        <?php endif; ?>
                                                                        <div id="formAlert"
                                                                            class="alert alert-dismissible fade d-none"
                                                                            role="alert">
                                                                            <span id="formAlertMessage"></span>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="alert"
                                                                                aria-label="Close"><i
                                                                                    class="fa-solid fa-xmark"></i></button>
                                                                        </div>





                                                                        <form onsubmit='return valid()' method="post"
                                                                            action="<?= base_url('Profile/update') ?>">
                                                                            <div class="row">
                                                                                <div
                                                                                    class="form-group mb-3 col-12 col-md-6">
                                                                                    <label class="form-label">First
                                                                                        Name</label>
                                                                                    <input class="form-control "
                                                                                        type="text" name="First_Name"
                                                                                        value="<?= isset($profile['First_Name']) ? $profile['First_Name'] : '' ?>">
                                                                                </div>

                                                                                <div
                                                                                    class="form-group mb-3 col-12 col-md-6">
                                                                                    <label class="form-label">Last
                                                                                        Name</label>
                                                                                    <input class="form-control "
                                                                                        type="text" name="Last_Name"
                                                                                        value="<?= isset($profile['Last_Name']) ? $profile['Last_Name'] : '' ?>">
                                                                                </div>
                                                                            </div>

                                                                            <div class="row">
                                                                                <div
                                                                                    class="form-group mb-3 col-12 col-md-6">
                                                                                    <label class="form-label">Contact
                                                                                        Phone</label>
                                                                                    <div class="input-group">
                                                                                        <span
                                                                                            class="input-group-text"><i
                                                                                                class="fa-solid fa-phone"></i></span>
                                                                                        <input class="form-control "
                                                                                            type="text"
                                                                                            name="Phone_Number"
                                                                                            value="<?= isset($profile['Phone_Number']) ? $profile['Phone_Number'] : '' ?>">
                                                                                    </div>
                                                                                </div>

                                                                                <div
                                                                                    class="form-group mb-3 col-12 col-md-6">
                                                                                    <label class="form-label">Email
                                                                                        Address</label>
                                                                                    <div class="input-group">
                                                                                        <span
                                                                                            class="input-group-text"><i
                                                                                                class="fa-solid fa-at"></i></span>
                                                                                        <input class="form-control "
                                                                                            type="text" name="Email"
                                                                                            value="<?= isset($profile['Email']) ? $profile['Email'] : '' ?>"
                                                                                            Disabled>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="row">
                                                                                <div
                                                                                    class="form-group mb-3 col-12 col-md-6">
                                                                                    <label
                                                                                        class="form-label">Gender</label>
                                                                                    <select class="form-control"
                                                                                        name="Gender">
                                                                                        <option>
                                                                                            Select Your Gender</option>
                                                                                        <option
                                                                                            <?= (isset($profile['Gender']) && $profile['Gender'] == 'Male') ? 'selected' : '' ?>>
                                                                                            Male</option>
                                                                                        <option
                                                                                            <?= (isset($profile['Gender']) && $profile['Gender'] == 'Female') ? 'selected' : '' ?>>
                                                                                            Female</option>
                                                                                        <option
                                                                                            <?= (isset($profile['Gender']) && $profile['Gender'] == 'Other') ? 'selected' : '' ?>>
                                                                                            Other</option>
                                                                                    </select>
                                                                                </div>

                                                                                <div
                                                                                    class="form-group mb-3 col-12 col-md-6">
                                                                                    <label class="form-label">Date of
                                                                                        Birth</label>
                                                                                    <input class="form-control"
                                                                                        type="date" name="Date_of_Birth"
                                                                                        value="<?= isset($profile['Date_of_Birth']) ? $profile['Date_of_Birth'] : '' ?>">
                                                                                </div>
                                                                            </div>

                                                                            <div class="row">
                                                                                <div
                                                                                    class="form-group mb-3 col-12 col-md-6">
                                                                                    <label class="form-label">Aadhar
                                                                                        Number</label>
                                                                                    <input class="form-control"
                                                                                        type="text"
                                                                                        name="Aadhaar_Number"
                                                                                        value="<?= isset($profile['Aadhaar_Number']) ? $profile['Aadhaar_Number'] : '' ?>">
                                                                                </div>

                                                                                <div
                                                                                    class="form-group mb-3 col-12 col-md-6">
                                                                                    <label class="form-label">Pan
                                                                                        Number</label>
                                                                                    <input class="form-control"
                                                                                        type="text" name="PAN_Number"
                                                                                        value="<?= isset($profile['PAN_Number']) ? $profile['PAN_Number'] : '' ?>">
                                                                                </div>
                                                                            </div>



                                                                            <div class="row">
                                                                                <div
                                                                                    class="form-group mb-3 col-12 col-md-6">
                                                                                    <label class="form-label">Employment
                                                                                        Type</label>
                                                                                    <select class="form-control"
                                                                                        name="Employee_Type">
                                                                                        <option>
                                                                                            Please Select Employmeny
                                                                                            Type</option>
                                                                                        <option
                                                                                            <?= (isset($profile['Employee_Type']) && $profile['Employee_Type'] == 'Full Time') ? 'selected' : '' ?>>
                                                                                            Full Time</option>
                                                                                        <option
                                                                                            <?= (isset($profile['Employee_Type']) && $profile['Employee_Type'] == 'Contract') ? 'selected' : '' ?>>
                                                                                            Contract</option>
                                                                                    </select>
                                                                                </div>
                                                                                <div
                                                                                    class="form-group mb-3 col-12 col-md-6">
                                                                                    <label class="form-label">Date of
                                                                                        Joining</label>
                                                                                    <input class="form-control"
                                                                                        type="date" name="Joining_Date"
                                                                                        max="<?= date('Y-m-d') ?>"
                                                                                        value="<?= isset($profile['Joining_Date']) ? $profile['Joining_Date'] : '' ?>">
                                                                                </div>


                                                                            </div>

                                                                            <!-- <div class="form-group mb-3">
                                                                              <label class="form-label">Address</label>
                                                                            <textarea class="form-control" name="Address" style='height:100px'><?= isset($profile['Address']) ? $profile['Address'] : '' ?></textarea>
                                                                        </div> -->

                                                                            <!-- Hidden user ID -->
                                                                            <input type="hidden" name="Employee_ID"
                                                                                value="<?= $profile['Employee_ID'] ?? '' ?>">

                                                                            <button type="submit"
                                                                                class="btn btn-primary btns">Update</button>
                                                                        </form>
                                                                        <script>
                                                                        function showFormAlert(message, type =
                                                                        'danger') {
                                                                            const alertBox = document.getElementById(
                                                                                'formAlert');
                                                                            const alertMessage = document
                                                                                .getElementById(
                                                                                    'formAlertMessage');

                                                                            alertBox.classList.remove('d-none',
                                                                                'alert-success',
                                                                                'alert-danger');
                                                                            alertBox.classList.add('alert-' + type,
                                                                                'show');
                                                                            alertMessage.textContent = message;

                                                                            // Optional: Auto-hide after 5 seconds
                                                                            setTimeout(() => {
                                                                                alertBox.classList.remove(
                                                                                    'show');
                                                                                alertBox.classList.add(
                                                                                'd-none');
                                                                            }, 5000);
                                                                        }

                                                                        function valid() {
                                                                            const firstName = document.querySelector(
                                                                                    'input[name="First_Name"]').value
                                                                                .trim();
                                                                            const lastName = document.querySelector(
                                                                                    'input[name="Last_Name"]').value
                                                                                .trim();
                                                                            const phone = document.querySelector(
                                                                                    'input[name="Phone_Number"]').value
                                                                                .trim();
                                                                            const gender = document.querySelector(
                                                                                'select[name="Gender"]').value;
                                                                            const dob = document.querySelector(
                                                                                'input[name="Date_of_Birth"]').value;
                                                                            const aadhar = document.querySelector(
                                                                                    'input[name="Aadhaar_Number"]')
                                                                                .value.trim();
                                                                            const pan = document.querySelector(
                                                                                    'input[name="PAN_Number"]').value
                                                                                .trim();
                                                                            const employeeType = document.querySelector(
                                                                                    'select[name="Employee_Type"]')
                                                                                .value;
                                                                            const joiningDate = document.querySelector(
                                                                                'input[name="Joining_Date"]').value;
                                                                            const employeeId = document.querySelector(
                                                                                'input[name="Employee_ID"]').value;

                                                                            const phoneRegex = /^[6-9][0-9]{9}$/;

                                                                            const aadharRegex = /^[0-9]{12}$/;
                                                                            const panRegex =
                                                                                /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
                                                                            const nameRegex = /^[A-Za-z\s]+$/;

                                                                            if (!nameRegex.test(firstName)) {
                                                                                showFormAlert(
                                                                                    "First name should not be empty or Invalid Name."
                                                                                );
                                                                                return false;
                                                                            }
                                                                            if (!nameRegex.test(lastName)) {
                                                                                showFormAlert(
                                                                                    "Last name should not be empty or Invalid Name."
                                                                                );
                                                                                return false;
                                                                            }
                                                                            if (!phoneRegex.test(phone)) {
                                                                                showFormAlert(
                                                                                    "Phone number must be a valid 10-digit number and start with 6,7,8 or 9."
                                                                                );
                                                                                return false;
                                                                            }
                                                                            if (gender !== 'Male' && gender !==
                                                                                'Female' &&
                                                                                gender !== 'Other') {
                                                                                showFormAlert(
                                                                                    "Please select a valid gender.");
                                                                                return false;
                                                                            }
                                                                            if (!dob) {
                                                                                showFormAlert(
                                                                                    "Date of birth is required.");
                                                                                return false;
                                                                            }

                                                                            const dobDate = new Date(dob);
                                                                            const today = new Date();
                                                                            let age = today.getFullYear() - dobDate
                                                                                .getFullYear();
                                                                            const m = today.getMonth() - dobDate
                                                                                .getMonth();
                                                                            if (m < 0 || (m === 0 && today.getDate() <
                                                                                    dobDate
                                                                                    .getDate())) {
                                                                                age--;
                                                                            }
                                                                            if (age < 18) {
                                                                                showFormAlert(
                                                                                    "Employee must be at least 18 years old."
                                                                                    );
                                                                                return false;
                                                                            }

                                                                            if (!aadharRegex.test(aadhar)) {
                                                                                showFormAlert(
                                                                                    "Aadhaar number must be a 12-digit numeric value."
                                                                                );
                                                                                return false;
                                                                            }

                                                                            if (!panRegex.test(pan)) {
                                                                                showFormAlert(
                                                                                    "PAN number must be in valid format (e.g., ABCDE1234F)."
                                                                                );
                                                                                return false;
                                                                            }

                                                                            if (employeeType !== 'Full Time' &&
                                                                                employeeType !==
                                                                                'Contract') {
                                                                                showFormAlert(
                                                                                    "Please select a valid employment type."
                                                                                    );
                                                                                return false;
                                                                            }

                                                                            if (!joiningDate) {
                                                                                showFormAlert(
                                                                                    "Joining date is required.");
                                                                                return false;
                                                                            }

                                                                            // AJAX check for unique phone number
                                                                            $.ajax({
                                                                                url: '<?= base_url("Profile/check_phone_unique") ?>',
                                                                                method: 'POST',
                                                                                data: {
                                                                                    phone: phone,
                                                                                    employee_id: employeeId
                                                                                },
                                                                                dataType: 'json',
                                                                                success: function(response) {
                                                                                    if (response.exists) {
                                                                                        showFormAlert(
                                                                                            "This phone number is already used by another user."
                                                                                        );
                                                                                    } else {
                                                                                        document
                                                                                            .querySelector(
                                                                                                'form')
                                                                                            .submit();
                                                                                    }
                                                                                },
                                                                                error: function() {
                                                                                    showFormAlert(
                                                                                        "Failed to verify phone number uniqueness."
                                                                                    );
                                                                                }
                                                                            });

                                                                            return false; // Prevent default form submit
                                                                        }
                                                                        </script>




                                                                    </div><!-- end card-body -->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end education -->

                                                    <div class="tab-pane pt-4" id="friends_setting" role="tabpanel">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="card border mb-0">
                                                                    <div class="card-header">
                                                                        <h4 class="card-title mb-0">Change Password</h4>
                                                                    </div>

                                                                    <div class="card-body">
                                                                        <!-- <h5 class="mt-4">Change Password</h5> -->
                                                                        <?php if ($this->session->flashdata('errors')): ?>
                                                                        <div class="alert alert-danger alert-dismissible fade show"
                                                                            role="alert" id='sucbox'>
                                                                            <?= $this->session->flashdata('errors');  ?>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="alert"
                                                                                aria-label="Close">x</button>
                                                                            <script>
                                                                            let alertBox = document.getElementById(
                                                                                'sucbox');
                                                                            setTimeout(() => {
                                                                                alertBox.classList.remove(
                                                                                    'show');
                                                                                alertBox.classList.add(
                                                                                'd-none');
                                                                            }, 4500);
                                                                            </script>
                                                                        </div>

                                                                        <?php endif; ?>

                                                                        <?php if ($this->session->flashdata('password_success')): ?>
                                                                        <div id="passwordSuccessAlert"
                                                                            class="alert alert-success alert-dismissible fade show"
                                                                            role="alert">
                                                                            <strong>Password changed
                                                                                successfully.</strong><br>
                                                                            For security reasons, please <strong>log in
                                                                                again</strong>.
                                                                            <div class="mt-2">
                                                                                <a href="<?= base_url('logout') ?>"
                                                                                    class="btn btn-sm btn-success">OK</a>
                                                                            </div>
                                                                            <script>
                                                                            setTimeout(() => {
                                                                                window.location.href =
                                                                                    "<?= base_url('logout') ?>"
                                                                            }, 3500);
                                                                            </script>
                                                                        </div>
                                                                        <?php endif; ?>


                                                                        <div id="passwordAlert"
                                                                            class="alert alert-danger alert-dismissible fade d-none"
                                                                            role="alert">
                                                                            <span id="passwordAlertMessage"></span>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="alert"
                                                                                aria-label="Close">X</button>
                                                                        </div>



                                                                        <form onsubmit="return checkpassword()"
                                                                            method="post"
                                                                            action="<?= base_url('Profile/change_password') ?>">
                                                                            <div class="form-group row mb-3">
                                                                                <label
                                                                                    class="col-sm-12 col-md-3 col-form-label">Old
                                                                                    Password*</label>
                                                                                <div class="col-sm-12 col-md-6">
                                                                                    <input class="form-control"
                                                                                        type="password"
                                                                                        placeholder="Old Password"
                                                                                        name="current_password"
                                                                                        id='old'>
                                                                                </div>
                                                                            </div>

                                                                            <div class="form-group row mb-3">
                                                                                <label
                                                                                    class="col-sm-12 col-md-3 col-form-label">New
                                                                                    Password*</label>
                                                                                <div class="col-sm-12 col-md-6">
                                                                                    <input class="form-control"
                                                                                        type="password"
                                                                                        placeholder="New Password"
                                                                                        id='new' name="new_password">
                                                                                </div>
                                                                            </div>

                                                                            <div class="form-group row mb-3">
                                                                                <label
                                                                                    class="col-sm-12 col-md-3 col-form-label">Confirm
                                                                                    Password*</label>
                                                                                <div class="col-sm-12 col-md-6">
                                                                                    <input class="form-control"
                                                                                        type="password"
                                                                                        placeholder="Confirm Password"
                                                                                        id='confirm'
                                                                                        name="confirm_password">
                                                                                </div>
                                                                            </div>

                                                                            <div class="form-group row">
                                                                                <div
                                                                                    class="col-sm-12 col-md-9 offset-md-3">
                                                                                    <button type="submit" onclick= 'return checkpassword()'
                                                                                        class="btn btn-primary me-2 mb-2 btns">Change
                                                                                        Password</button>

                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                        <script>
                                                                        function showPasswordAlert(message, type =
                                                                            'danger') {
                                                                            const alertBox = document.getElementById(
                                                                                'passwordAlert');
                                                                            const alertMessage = document
                                                                                .getElementById(
                                                                                    'passwordAlertMessage');

                                                                            alertBox.classList.remove('d-none',
                                                                                'alert-success',
                                                                                'alert-danger');
                                                                            alertBox.classList.add(`alert-${type}`,
                                                                                'show');
                                                                            alertMessage.textContent = message;

                                                                            // Optional: Auto-hide after 5 seconds
                                                                            setTimeout(() => {
                                                                                alertBox.classList.remove(
                                                                                    'show');
                                                                                alertBox.classList.add(
                                                                                'd-none');
                                                                            }, 1500);
                                                                        }

                                                                        function checkpassword() {
                                                                            const current = document.getElementById(
                                                                                    'old').value
                                                                                .trim();
                                                                            const newPassword = document.getElementById(
                                                                                    'new').value
                                                                                .trim();
                                                                            const confirmPassword = document
                                                                                .getElementById(
                                                                                    'confirm').value.trim();

                                                                            if (!current) {
                                                                                showPasswordAlert(
                                                                                    "Current password is required.");
                                                                                return false;
                                                                            }

                                                                            if (!newPassword) {
                                                                                showPasswordAlert(
                                                                                    "New password is required.");
                                                                                return false;
                                                                            }

                                                                            if (newPassword.length < 8) {
                                                                                showPasswordAlert(
                                                                                    "New Password must be at least 8 characters long."
                                                                                );
                                                                                return false;
                                                                            }

                                                                            if (!/[A-Z]/.test(newPassword)) {
                                                                                showPasswordAlert(
                                                                                    "New Password must contain at least one uppercase letter."
                                                                                );
                                                                                return false;
                                                                            }

                                                                            if (!/[a-z]/.test(newPassword)) {
                                                                                showPasswordAlert(
                                                                                    "New Password must contain at least one lowercase letter."
                                                                                );
                                                                                return false;
                                                                            }

                                                                            if (!/\d/.test(newPassword)) {
                                                                                showPasswordAlert(
                                                                                    "New Password must contain at least one number."
                                                                                );
                                                                                return false;
                                                                            }

                                                                            if (!/[\W_]/.test(newPassword)) {
                                                                                showPasswordAlert(
                                                                                    "New Password must contain at least one special character."
                                                                                );
                                                                                return false;
                                                                            }

                                                                            if (!confirmPassword) {
                                                                                showPasswordAlert(
                                                                                    "Confirm Password is required.");
                                                                                return false;
                                                                            }

                                                                            if (newPassword !== confirmPassword) {
                                                                                showPasswordAlert(
                                                                                    "New passwords do not match.");
                                                                                return false;
                                                                            }

                                                                            // All checks passed
                                                                            return true;
                                                                        }
                                                                        </script>


                                                                    </div> <!-- end card-body -->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane pt-4" id="bank_setting" role="tabpanel">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="card border mb-0">
                                                                    <div class="card-header">
                                                                        <h4 class="card-title mb-0">Bank Details</h4>
                                                                    </div>

                                                                    <div class="card-body">
                                                                        <!-- <h5 class="mt-4">Change Password</h5> -->
                                                                        <?php if ($this->session->flashdata('error')): ?>
                                                                        <script>
                                                                        alert(
                                                                            '<?= $this->session->flashdata('error'); ?>');
                                                                        </script>
                                                                        <?php endif; ?>

                                                                        <?php if ($this->session->flashdata('bank_success')): ?>
                                                                        <div class="alert alert-success alert-dismissible fade show"
                                                                            role="alert" id='bankbox'>
                                                                            Bank details updated successfully.
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="alert"
                                                                                aria-label="Close"><i
                                                                                    class="fa-solid fa-xmark"></i></button>
                                                                            <script>
                                                                            let bankBox = document.getElementById(
                                                                                'bankbox');
                                                                            setTimeout(() => {
                                                                                bankBox.classList.remove(
                                                                                'show');
                                                                                bankBox.classList.add('d-none');
                                                                            }, 2500);
                                                                            </script>
                                                                        </div>
                                                                        <?php endif; ?>
                                                                        <div id="bankAlert"
                                                                            class="alert alert-danger alert-dismissible fade d-none"
                                                                            role="alert">
                                                                            <span id="bankAlertMessage"></span>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="alert"
                                                                                aria-label="Close"><i
                                                                                    class="fa-solid fa-xmark"></i></button>
                                                                        </div>



                                                                        <form onsubmit="return bank_valid()"
                                                                            method="post"
                                                                            action="<?= base_url('Profile/bank') ?>">
                                                                            <div class="form-group row mb-3">
                                                                                <label
                                                                                    class="col-sm-12 col-md-3 col-form-label">Bank
                                                                                    Name*</label>
                                                                                <div class="col-sm-12 col-md-6">
                                                                                    <input class="form-control"
                                                                                        type="text" name="bank"
                                                                                        id="bankName"
                                                                                        value="<?= isset($bank) ? $bank->Bank_Name : '' ?>">

                                                                                </div>
                                                                            </div>

                                                                            <div class="form-group row mb-3">
                                                                                <label
                                                                                    class="col-sm-12 col-md-3 col-form-label">Account
                                                                                    Number*</label>
                                                                                <div class="col-sm-12 col-md-6">
                                                                                    <input class="form-control"
                                                                                        type="text" name="account"
                                                                                        id="bankNumber"
                                                                                        value="<?= isset($bank) ? $bank->Account_Number : '' ?>">

                                                                                </div>
                                                                            </div>

                                                                            <div class="form-group row mb-3">
                                                                                <label
                                                                                    class="col-sm-12 col-md-3 col-form-label">IFSC
                                                                                    Code*</label>
                                                                                <div class="col-sm-12 col-md-6">

                                                                                    <input class="form-control"
                                                                                        type="text" name="ifsc"
                                                                                        id="bankIfsc"
                                                                                        value="<?= isset($bank) ? $bank->IFSC_Code : '' ?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group row mb-3">
                                                                                <label
                                                                                    class="col-sm-12 col-md-3 col-form-label">PF
                                                                                    Number
                                                                                </label>
                                                                                <div class="col-sm-12 col-md-6">

                                                                                    <input class="form-control"
                                                                                        type="text" name="pf" id="pf"
                                                                                        value="<?= isset($bank) ? $bank->PF_Number : '' ?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group row mb-3">
                                                                                <label
                                                                                    class="col-sm-12 col-md-3 col-form-label">UAN
                                                                                    Number
                                                                                </label>
                                                                                <div class="col-sm-12 col-md-6">

                                                                                    <input class="form-control"
                                                                                        type="text" name="uan" id="uan"
                                                                                        value="<?= isset($bank) ? $bank->UAN_Number : '' ?>">
                                                                                </div>
                                                                            </div>

                                                                            <div class="form-group row">
                                                                                <div
                                                                                    class="col-sm-12 col-md-9 offset-md-3">
                                                                                    <button type="submit"
                                                                                        class="btn btn-primary me-2 mb-2 btns">Update</button>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                        <script>
                                                                        function showBankAlert(message, type =
                                                                        'danger') {
                                                                            const alertBox = document.getElementById(
                                                                                'bankAlert');
                                                                            const alertMessage = document
                                                                                .getElementById(
                                                                                    'bankAlertMessage');

                                                                            alertBox.classList.remove('d-none',
                                                                                'alert-success',
                                                                                'alert-danger');
                                                                            alertBox.classList.add('alert-' + type,
                                                                                'show');
                                                                            alertMessage.textContent = message;

                                                                            // Auto-hide after 5 seconds (optional)
                                                                            setTimeout(() => {
                                                                                alertBox.classList.remove(
                                                                                    'show');
                                                                                alertBox.classList.add(
                                                                                'd-none');
                                                                            }, 2500);
                                                                        }

                                                                        function bank_valid() {
                                                                            const bankName = document.getElementById(
                                                                                    'bankName')
                                                                                .value.trim();
                                                                            const bankNumber = document.getElementById(
                                                                                    'bankNumber')
                                                                                .value.trim();
                                                                            const ifsc = document.getElementById(
                                                                                    'bankIfsc').value
                                                                                .trim();
                                                                            const pf = document.getElementById('pf')
                                                                                .value.trim();
                                                                            const uan = document.getElementById('uan')
                                                                                .value.trim();

                                                                            const bankNameRegex = /^[A-Za-z\s.]{3,50}$/;
                                                                            const bankNumberRegex = /^\d{9,18}$/;
                                                                            const ifscRegex = /^[A-Z]{4}0[A-Z0-9]{6}$/;
                                                                            const pfRegex =
                                                                                /^[A-Z]{2}\/\d{3,7}\/\d{3,7}$/;
                                                                            const uanRegex = /^\d{12}$/;

                                                                            if (!bankName) {
                                                                                showBankAlert("Bank Name is required.");
                                                                                return false;
                                                                            } else if (!bankNameRegex.test(bankName)) {
                                                                                showBankAlert(
                                                                                    "Enter a valid Bank Name (letters and spaces only, 3-50 characters)."
                                                                                );
                                                                                return false;
                                                                            }

                                                                            if (!bankNumber) {
                                                                                showBankAlert(
                                                                                    "Bank Account Number is required."
                                                                                    );
                                                                                return false;
                                                                            } else if (!bankNumberRegex.test(
                                                                                bankNumber)) {
                                                                                showBankAlert(
                                                                                    "Enter a valid Account Number (9-18 digits)."
                                                                                );
                                                                                return false;
                                                                            }

                                                                            if (!ifsc) {
                                                                                showBankAlert("IFSC Code is required.");
                                                                                return false;
                                                                            } else if (!ifscRegex.test(ifsc)) {
                                                                                showBankAlert(
                                                                                    "Enter a valid IFSC Code (e.g., SBIN0001234)."
                                                                                );
                                                                                return false;
                                                                            }

                                                                            if (!pf) {
                                                                                showBankAlert("PF Number is required.");
                                                                                return false;
                                                                            }
                                                                            // else if (!pfRegex.test(pf)) {
                                                                            //     showBankAlert("Enter a valid PF Number (e.g., TN/12345/67890).");
                                                                            //     return false;
                                                                            // }

                                                                            if (!uan) {
                                                                                showBankAlert(
                                                                                "UAN Number is required.");
                                                                                return false;
                                                                            } else if (!uanRegex.test(uan)) {
                                                                                showBankAlert(
                                                                                    "Enter a valid UAN Number (exactly 12 digits)."
                                                                                );
                                                                                return false;
                                                                            }

                                                                            return true;
                                                                        }
                                                                        </script>



                                                                    </div> <!-- end card-body -->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                </div> <!-- Tab panes -->
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- container-fluid -->
                        </div>


                    </div>
                </div>
                <!-- /product list -->
            </div>
            <?php $this->load->view('layout/footer');?>
        </div>
    </div>


    <!-- /Main Wrapper -->



    <!-- jQuery -->
    <script src="assets/js/jquery-3.7.1.min.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script>

    <!-- Feather Icon JS -->
    <script src="assets/js/feather.min.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script>

    <!-- Slimscroll JS -->
    <script src="assets/js/jquery.slimscroll.min.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script>

    <!-- Datatable JS -->
    <script src="assets/js/jquery.dataTables.min.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script>
    <script src="assets/js/dataTables.bootstrap5.min.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/bootstrap.bundle.min.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script>

    <!-- Select2 JS -->
    <script src="assets/plugins/select2/js/select2.min.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script>

    <!-- Color Picker JS -->
    <script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js" type="55fdf6a402ac82b3111947a5-text/javascript">
    </script>

    <!-- Custom JS -->
    <script src="assets/js/theme-colorpicker.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script>
    <script src="assets/js/script.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script>

    <script src="<?= ('cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')?>"
        data-cf-settings="55fdf6a402ac82b3111947a5-|49" defer></script>
    <script defer
        src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"rayId":"9638f59f0f51cb4f","version":"2025.7.0","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}'
        crossorigin="anonymous"></script>
</body>


</html>