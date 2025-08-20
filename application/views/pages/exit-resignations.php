<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Manage employee resignations including submission, review, approval, and final settlement processes within the HR portal.">
    <meta name="keywords"
        content="Manage employee resignations including submission, review, approval, and final settlement processes within the HR portal.">
    <meta name="author" content="BSIT Software Services PVT LTD">
    <meta name="robots" content="index, follow">
    <title>Exit Resignations</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Custom CSS Files -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- <link rel="stylesheet" href="assets/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="assets/plugins/summernote/summernote-bs4.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">
    <link rel="stylesheet" href="assets/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">
    <link rel="stylesheet" href="assets/plugins/@simonwep/pickr/themes/nano.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- FullCalendar CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css" rel="stylesheet"> -->

    <style>
    .edit-btn {
        transition: background-color 0.3s, transform 0.2s;
    }

    .edit-btn:hover {
        background-color: #f0f0f0;
        transform: scale(1.05);
        cursor: pointer;
    }
    </style>


</head>

<body>
    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>

    <div class="main-wrapper">
        <?php $this->load->view('layout/header');?>
        <?php $this->load->view('layout/sidebar');?>
        <div class="page-wrapper">
            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">
                        <!-- Resignation Form -->
                        <div class="container mt-5">
                            <?php if ($this->session->flashdata('succ')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('succ'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i
                                        class="fa-solid fa-xmark"></i></button>
                            </div>

                            <?php elseif ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('error'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i
                                        class="fa-solid fa-xmark"></i></button>
                            </div>
                            <?php endif; ?>
                            <?php if ($this->session->flashdata('err')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('err'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i
                                        class="fa-solid fa-xmark"></i></button>
                            </div>
                            <?php endif; ?>

                            <div class="card p-4">
                                <h2 class="mb-4">Resignation Form</h2>

                                <form method="post" onsubmit="return validateForm();" id="resignationForm">
                                    <div id="formAlert" class="alert d-none" role="alert"></div>
                                    <div class="form-group">
                                        <label>Employee ID</label>
                                        <input type="text" name="employee_id" class="form-control"
                                            value="<?= $employee->Employee_ID ?>" readonly>
                                        <input type="hidden" name="resignation_id" id="resignation_id">
                                    </div>
                                    <br>

                                    <div class="form-group">
                                        <label>Employee Name</label>
                                        <input type="text" class="form-control" value="<?= $employee->Full_name ?>"
                                            readonly>
                                    </div>
                                    <br>

                                    <div class="form-group">
                                        <label>Designation</label>
                                        <input type="text" class="form-control"
                                            value="<?= isset($employee->Role_Name) ? $employee->Role_Name : 'N/A' ?>"
                                            readonly>
                                    </div>
                                    <br>

                                    <div class="form-group">
                                        <label>Resignation Date</label>
                                        <input type="date" name="resignation_date" id="resignation_date"
                                            class="form-control" min="<?= date('Y-m-d'); ?>">
                                    </div>
                                    <br>

                                    <div class="form-group">
                                        <label>Last Working Day</label>
                                        <input type="date" id="last_working_day" class="form-control"
                                            name="last_working_day" readonly>
                                    </div>
                                    <br>

                                    <div class="form-group">
                                        <label>Reason for Resignation</label>
                                        <select class="form-control" name="reason" id="reason">
                                            <option disabled selected>Select reason...</option>
                                            <option value="career_growth">Career Growth</option>
                                            <option value="personal_reasons">Personal Reasons</option>
                                            <option value="health_issues">Health Issues</option>
                                            <option value="relocation">Relocation</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <br>

                                    <div class="form-group">
                                        <label>Additional Notes</label>
                                        <textarea class="form-control" name="notes" id="notes"
                                            placeholder="Add any additional comments or notes..."></textarea>
                                    </div>
                                    <br>

                                    <button type="submit" class="btn btn-primary" id="submitBtn">Submit
                                        Resignation</button>

                                </form>
                            </div>
                        </div>


                        <!-- Resignation Requests Tablesxd -->
                        <div class="card mt-4">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table" id="leaveRequestsTable">
                                        <thead>
                                            <tr>
                                                <th>Resignation Date</th>
                                                <th>Last Working Date</th>
                                                <th>Resignation Reason</th>
                                                <th>Additional Notes</th>
                                                <th>Status</th>
                                                <th>Reason</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <!-- Dynamic rows injected -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- jQuery -->
                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                    <script>
                    function showFormAlert(message, type = 'danger') {
                        $('#formAlert')
                            .removeClass(
                                'd-none alert-danger alert-success alert-warning alert-info alert-dismissible fade show'
                                )
                            .addClass('alert alert-' + type + ' alert-dismissible fade show')
                            .html(`
                          <strong></strong> ${message}
                           <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                        `);

                        $('html, body').animate({
                            scrollTop: $("#formAlert").offset().top - 100
                        }, 300);
                        setTimeout(() => {
                            $('#formAlert').removeClass('show');
                            $('#formAlert').addClass('d-none')
                        }, 2500)
                    }


                    function validateForm() {
                        const resDateValue = $('#resignation_date').val();
                        const reason = $('#reason').val();
                        const notes = $('#notes').val().trim();

                        if (!resDateValue) {
                            showFormAlert('Resignation date is required.');
                            return false;
                        }

                        const selectedDate = new Date(resDateValue);
                        const today = new Date();
                        today.setHours(0, 0, 0, 0);

                        // Uncomment if you want to prevent past dates:
                        // if (selectedDate < today) {
                        //     showFormAlert('Ã¢Ââ€” Resignation date cannot be a past date.');
                        //     return false;
                        // }

                        if (!reason || reason === "Select reason...") {
                            showFormAlert(' Please select a reason for resignation.');
                            return false;
                        }

                        if (notes === "") {
                            showFormAlert(' Please enter additional notes.');
                            return false;
                        }

                        $('#formAlert').addClass('d-none'); // Hide if validation passes
                        return true;
                    }


                    $('#resignation_date').on('change', function() {
                        let resDate = new Date(this.value);
                        resDate.setDate(resDate.getDate() + 60);
                        let dd = String(resDate.getDate()).padStart(2, '0');
                        let mm = String(resDate.getMonth() + 1).padStart(2, '0');
                        let yyyy = resDate.getFullYear();
                        $('#last_working_day').val(yyyy + '-' + mm + '-' + dd);
                    });

                    // Dynamic form action on submit
                    $('#resignationForm').on('submit', function() {
                        const resignationId = $('#resignation_id').val();
                        if (resignationId) {
                            this.action = '<?= site_url("Resignation/update_resignation") ?>';
                        } else {
                            this.action = '<?= site_url("Welcome/submit_resignation") ?>';
                        }
                    });

                    // Load table data
                    function loadRes() {
                        $.ajax({
                            url: '<?= base_url("Resignation/fetch_resigination") ?>',
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                console.log(data);
                                leaveData = data;
                                renderTable();
                            }
                        });
                    }

                    function renderTable() {
                        const tbody = $('#leaveRequestsTable tbody');
                        tbody.empty();

                        if (leaveData.length === 0) {
                            tbody.append(
                                `<tr><td colspan="7" class="text-center">No Resignation requests found.</td></tr>`);
                            return;
                        }

                        leaveData.forEach(row => {
                            const status = row.status || row.Status;
                            const remarks = row.remarks || 'No Data';
                            const statusBadge = {
                                'Pending': 'bg-warning-subtle text-warning',
                                'Settled': 'bg-success-subtle text-success',
                                'Approved': 'bg-primary-subtle text-primary',
                                'Rejected': 'bg-danger-subtle text-danger'
                            } [status] || '';

                            tbody.append(`
            <tr>
                <td>${row.resignation_date}</td>
                <td>${row.last_working_day}</td>
                <td style="word-break: break-word; overflow-wrap: anywhere;">${row.resignation_reason}</td>
                <td style="word-break: break-word; overflow-wrap: anywhere;">${row.Additional_Notes}</td>
                <td><span class="badge ${statusBadge}">${status}</span></td>
                <td style="word-break: break-word; overflow-wrap: anywhere;">${remarks}</td>
              <td>
  ${status === 'Pending' ? `
    <a class="edit-btn me-2 p-2 bg-white border rounded shadow-sm" title="Edit" onclick='editResignation(${JSON.stringify(row)})'>
       <i class="fa-solid fa-pen-to-square"></i>
    </a>` : ''}
</td>


            </tr>
        `);
                        });
                    }


                    function editResignation(row) {
                        $('#resignation_id').val(row.resignation_id || row.id);
                        $('#resignation_date').val(row.resignation_date);
                        $('#last_working_day').val(row.last_working_day);

                        const reasonMap = {
                            "Career Growth": "career_growth",
                            "Personal Reasons": "personal_reasons",
                            "Health Issues": "health_issues",
                            "Relocation": "relocation",
                            "Other": "other"
                        };
                        const reasonVal = reasonMap[row.resignation_reason] || row.resignation_reason;
                        $('#reason').val(reasonVal).change();

                        $('#notes').val(row.Additional_Notes);

                        // Adjust min date logic
                        const todayStr = new Date().toISOString().split('T')[0];
                        const existingDate = row.resignation_date;
                        const minDate = (existingDate < todayStr) ? existingDate : todayStr;
                        $('#resignation_date').attr('min', minDate);

                        $('#submitBtn').text('Update Resignation');
                        $('#resignationForm').attr('action', '<?= site_url("Resignation/update_resignation") ?>');

                        $('html, body').animate({
                            scrollTop: $("#resignationForm").offset().top
                        }, 500);
                    }


                    // On page load
                    $(document).ready(function() {
                        loadRes();
                    });
                    </script>

                </div>
                <!-- Footer -->
                <?php $this->load->view('layout/footer');?>
            </div>
        </div>
    </div>

    <!-- Holiday Modal -->
    <div class="modal fade" id="holidayModal" tabindex="-1" aria-labelledby="holidayModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="holidayModalLabel">Holiday Details</h5>
                    <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Name:</strong> <span id="modalHolidayName"></span></p>
                    <p><strong>Type:</strong> <span id="modalHolidayType"></span></p>
                    <p><strong>Description:</strong> <span id="modalHolidayDesc"></span></p>
                    <p><strong>Date:</strong> <span id="modalHolidayDate"></span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery & Bootstrap -->
    <!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> --> -->

    <!-- FullCalendar -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>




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