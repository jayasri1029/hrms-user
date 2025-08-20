<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Apply for leave quickly and easily. Submit your leave requests, track approval status, and manage your time off in one place.">
    <meta name="keywords"
        content="Apply for leave quickly and easily. Submit your leave requests, track approval status, and manage your time off in one place.">
    <meta name="author" content="Bsit">
    <meta name="robots" content="index, follow">
    <title>Leave Requests</title>

    <!-- <script src="assets/js/theme-script.js" type="39431346c469a83a74091afb-text/javascript"></script> -->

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

    <!-- Summernote CSS -->
    <link rel="stylesheet" href="assets/plugins/summernote/summernote-bs4.min.css">

    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">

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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>




</head>

<body>

    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <?php $this->load->view('layout/header'); ?>
        <?php $this->load->view('layout/sidebar'); ?>


        <div class="page-wrapper">
            <div class="content">
                <!-- Start Content-->
                <div class="container-fluid">
                    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                        <!-- Page Header (optional) -->
                        <!-- <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Resignations</h4>
            </div> -->
                    </div>

                    <!-- Tab Contents -->
                    <div class="tab-content" id="myTabContent">
                        <div class="row">
                            <div class="col-12">
                                <div class="card mb-4">
                                    <div class="table-responsive">
                                        <div class="card-header" id="ram">
                                            <h5 class="card-title mb-0" >Leave Request</h5>
                                        </div>

                                        <div class="card-body">
                                            <!-- Alert Box -->
                                            <div id="formAlert"
                                                class="alert alert-danger alert-dismissible fade d-none align-items-center justify-content-between d-flex"
                                                role="alert" style="padding-right: 2.5rem;">
                                                <div id="formAlertMessage" class="d-flex align-items-center"></div>
                                                <i class="fa fa-times cursor-pointer" onclick="closeFormAlert()"
                                                    style="font-size: 1.2rem;"></i>
                                            </div>


                                            <!-- Leave Form -->
                                            <form id="leaveForm" onsubmit="return validateLeaveForm()">
                                                <div class="mb-3">
                                                    <label class="form-label">Leave Type</label>
                                                    <select class="form-select form-control" id="leaveType"
                                                        name="leave_type">
                                                        <option value="">Select Leave Type</option>
                                                        <?php foreach ($leave_types as $type): ?>
                                                            <option value="<?= $type->leave_name ?>">
                                                                <?= $type->leave_name ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Start Date</label>
                                                    <input type="date" id="startDate" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">End Date</label>
                                                    <input type="date" id="endDate" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Total Days</label>
                                                    <input type="number" id="totalDays" class="form-control" min="0"
                                                        readonly>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Reason</label>
                                                    <textarea class="form-control" id="reason" rows="5"></textarea>
                                                </div>

                                                <button type="submit" class='btn btn-primary'
                                                    style="vertical-align:middle"  >
                                                    <span>Apply Leave</span>
                                                </button>
                                            </form>

                                            <!-- Input Click Focus Script -->
                                            <script>
                                                const start = document.getElementById('startDate');
                                                start.addEventListener('click', () => start.focus());

                                                const end = document.getElementById('endDate');
                                                end.addEventListener('click', () => end.focus());
                                            </script>

                                            <!-- Date Calculation Script -->
                                            <script>
                                                const startDateInput = document.getElementById('startDate');
                                                const endDateInput = document.getElementById('endDate');
                                                const totalDaysInput = document.getElementById('totalDays');

                                                function calculateTotalDays() {
                                                    const startDate = new Date(startDateInput.value);
                                                    const endDate = new Date(endDateInput.value);

                                                    if (startDate && endDate && endDate >= startDate) {
                                                        const diffTime = endDate - startDate;
                                                        const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24)) + 1;
                                                        totalDaysInput.value = diffDays;
                                                    } else {
                                                        totalDaysInput.value = '';
                                                    }
                                                }

                                                startDateInput.addEventListener('change', calculateTotalDays);
                                                endDateInput.addEventListener('change', calculateTotalDays);
                                            </script>

                                            <!-- Min Date Script -->
                                            <script>
                                                window.onload = function () {
                                                    const today = new Date().toISOString().split('T')[0];
                                                    document.getElementById('startDate').setAttribute('min', today);
                                                    document.getElementById('endDate').setAttribute('min', today);
                                                };
                                            </script>

                                            <!-- Form Validation and Submission -->
                                            <script>
                                                function showFormAlert(message, type = 'danger') {
                                                    const alertBox = document.getElementById('formAlert');
                                                    const alertMessage = document.getElementById('formAlertMessage');

                                                    // Reset classes
                                                    alertBox.classList.remove('d-none', 'alert-success', 'alert-danger', 'alert-warning', 'alert-info');
                                                    alertBox.classList.add('alert-' + type, 'show');

                                                    alertMessage.textContent = message;

                                                    $('html, body').animate({
                                                        scrollTop: $("#formAlert").offset().top - 100
                                                    }, 500);
                                                     setTimeout(() => {
                                                                   alertBox.classList.remove('show');
                                                                 alertBox.classList.add('d-none')
                                                                }, 2500)
                                                }


                                                function closeFormAlert() {
                                                    const alertBox = document.getElementById('formAlert');
                                                    alertBox.classList.remove('show');
                                                    alertBox.classList.add('d-none');
                                                }

                                                function validateLeaveForm() {
                                                    const leaveType = document.getElementById('leaveType').value.trim();
                                                    const startDate = document.getElementById('startDate').value;
                                                    const endDate = document.getElementById('endDate').value;
                                                    const totalDays = document.getElementById('totalDays').value;
                                                    const reason = document.getElementById('reason').value.trim();

                                                    if (leaveType === '') {
                                                        showFormAlert("Please select a leave type.");
                                                        return false;
                                                    }

                                                    if (!startDate) {
                                                        showFormAlert("Please select a start date.");
                                                        return false;
                                                    }

                                                    if (!endDate) {
                                                        showFormAlert("Please select an end date.");
                                                        return false;
                                                    }

                                                    if (new Date(endDate) < new Date(startDate)) {
                                                        showFormAlert("End date cannot be before start date.");
                                                        return false;
                                                    }

                                                    if (reason.length < 5) {
                                                        showFormAlert("Please provide a valid reason (at least 5 characters).");
                                                        return false;
                                                    }

                                                    const formData = {
                                                        leave_type: leaveType,
                                                        start_date: startDate,
                                                        end_date: endDate,
                                                        total_days: totalDays,
                                                        reason: reason
                                                    };

                                                    $.ajax({
                                                        url: '<?= base_url("Leave/apply_leave") ?>',
                                                        type: 'POST',
                                                        data: formData,
                                                        success: function (res) {
                                                            $('#leaveForm')[0].reset();
                                                            window.location.href = 'leave';
                                                        },
                                                        error: function () {
                                                            showFormAlert("Something went wrong. Try again.");
                                                        }
                                                    });

                                                    return false;
                                                }
                                            </script>



                                        </div> <!-- card-body -->
                                    </div> <!-- table-responsive -->
                                </div> <!-- card -->
                            </div> <!-- col-12 -->
                        </div> <!-- row -->
                    </div> <!-- tab-content -->
                </div> <!-- container-fluid -->
            </div> <!-- content -->

            <?php $this->load->view('layout/footer'); ?>

        </div>
    </div>
    <!-- /Main Wrapper -->

    <!-- Add Leave -->




    <!-- jQuery -->
    <script src="assets/js/jquery-3.7.1.min.js" type="39431346c469a83a74091afb-text/javascript"></script>

    <!-- Feather Icon JS -->
    <script src="assets/js/feather.min.js" type="39431346c469a83a74091afb-text/javascript"></script>

    <!-- Slimscroll JS -->
    <script src="assets/js/jquery.slimscroll.min.js" type="39431346c469a83a74091afb-text/javascript"></script>

    <!-- Datatable JS -->
    <script src="assets/js/jquery.dataTables.min.js" type="39431346c469a83a74091afb-text/javascript"></script>
    <script src="assets/js/dataTables.bootstrap5.min.js" type="39431346c469a83a74091afb-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/bootstrap.bundle.min.js" type="39431346c469a83a74091afb-text/javascript"></script>

    <!-- Summernote JS -->
    <script src="assets/plugins/summernote/summernote-bs4.min.js"
        type="39431346c469a83a74091afb-text/javascript"></script>

    <!-- Datetimepicker JS -->
    <script src="assets/js/moment.min.js" type="39431346c469a83a74091afb-text/javascript"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js" type="39431346c469a83a74091afb-text/javascript"></script>

    <!-- Select2 JS -->
    <script src="assets/plugins/select2/js/select2.min.js" type="39431346c469a83a74091afb-text/javascript"></script>

    <!-- Color Picker JS -->
    <script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js"
        type="39431346c469a83a74091afb-text/javascript"></script>

    <!-- Custom JS -->
    <script src="assets/js/theme-colorpicker.js" type="39431346c469a83a74091afb-text/javascript"></script>
    <script src="assets/js/script.js" type="39431346c469a83a74091afb-text/javascript"></script>


    <script src="<?= base_url('cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js') ?>"
        data-cf-settings="39431346c469a83a74091afb-|49" defer></script>
    <script defer
        src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"rayId":"9638f61a6e7a17d7","version":"2025.7.0","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}'
        crossorigin="anonymous"></script>

</body>


</html>