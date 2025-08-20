<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"  content="Handle final settlements including last salary, deductions, gratuity, and other dues for employees exiting the organization.">
    <meta name="keywords"  content="Handle final settlements including last salary, deductions, gratuity, and other dues for employees exiting the organization.">
    <meta name="author" content="BSIT Software Services PVT LTD">
    <meta name="robots" content="index, follow">
    <title>Exit Settlement</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Custom CSS Files -->
    <link rel="stylesheet" href="assets/css/style.css">

	 <link rel="stylesheet" href="assets/css/bootstrap.min.css">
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
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css" rel="stylesheet">

<style>
    .edit-btn {
        transition: background-color 0.3s, transform 0.2s;
    }

    .edit-btn:hover {
        background-color: gray;
        transform: scale(1.05);
        cursor: pointer;
    }
</style>    

</head>

<body>
	<div id="global-loader" >
			<div class="whirly-loader"> </div>
		</div>

    <div class="main-wrapper">
			<?php $this->load->view('layout/header');?>
        <?php $this->load->view('layout/sidebar');?>
        <div class="page-wrapper">
            <div class="content-page">
                          <div class="content">
                <div class='mt-2'><?php if ($this->session->flashdata('succ')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('succ'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                           <script>  setTimeout(() => {
                                                                  window.location.reload();
                                                                }, 1500);</script>
                    <?php elseif ($this->session->flashdata('err')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('err'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                     <script>  setTimeout(() => {
                                                                  window.location.reload();
                                                                }, 1500);</script>
                    <?php endif; ?>
                </div>

                <!-- Start Content-->
                <div class="container-fluid">

                    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                        <div class="flex-grow-1">
                            <!-- <h4 class="fs-18 fw-semibold m-0">Exit Settlements</h4> -->

                        </div>

                    </div>

                    <!-- Advance Formedgfgvf -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                  <h5 class="card-title mb-0 final-settlement-title">Final Settlement</h5>
                                </div>
                                <div class="card-body">
                                    <!-- <div class="mb-3">
                                        <label class="form-label">Employee ID</label>
                                        <input type="text" class="form-control" placeholder="Enter Employee ID">
                                    </div> -->
                                    <?php if ($this->session->flashdata('error')): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?= $this->session->flashdata('error'); ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                     <script>  setTimeout(() => {
                                                                  window.location.reload();
                                                                }, 1500);</script>
                                    <?php endif; ?>
                                    <div id="formAlert"></div>
                                    <form action="<?= base_url('FinalSettlement/submit_settlement') ?>" method="post"
                                        enctype="multipart/form-data" id='final'>
                                        <div class="mb-3">
                                            <label class="form-label">Date of Joining</label>
                                            <input type="date" class="form-control" name="joining_date"
                                                value="<?= $resignation['resignation_date'] ?>" readonly>
                                            <input type="hidden" name="settlement_id" id="settlement_id">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Last Working Day</label>
                                            <input type="date" class="form-control" name="last_working_day"
                                                value="<?= $resignation['last_working_day'] ?>" readonly>
                                        </div>

                                        <!-- Keep other fields as you already have -->
                                        <!-- Example below -->

                                        <div class="mb-3">
                                            <label class="form-label">Salary Payable</label>
                                            <input type="number" class="form-control" name="salary_payable"
                                                id="salary_payable" placeholder="Enter amount" min="0" step="0.01">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Additional Notes</label>
                                            <input type="text" class="form-control" name="settlement_statement"
                                                id="settlement_statement">

                                        </div>


                                        <!-- Add all remaining fields here exactly as in your form -->

                                        <button type="submit" class="btn btn-primary" id="submitBtn">Submit
                                            Settlement</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mt-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="leaveRequestsTable">
                                    <thead>

                                        <tr>
                                            <th>Joining Date</th>
                                            <th>Last Working Day</th>
                                            <th>Salary Payable</th>
                                            <th>Leave Encashment</th>
                                            <th>Deductions</th>
                                            <th>Bonus/Incentives</th>
                                            <th>Gratuity</th>
                                            <th>Net Payable</th>
                                            <th>Remarks</th>
                                            <th>Statement</th>
                                            <th>Status</th>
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
                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                    <script>
                    $(document).ready(function() {
                        $('#final').on('submit', function(e) {
                            let salaryPayable = $('#salary_payable').val().trim();
                            let settlementStatement = $('#settlement_statement').val().trim();
                            let alertBox = $('#formAlert');
                            alertBox.html('');

                            if (salaryPayable === '') {
                                e.preventDefault();
                                alertBox.html(`
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong></strong> Salary Payable is required.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                </div>
            `);
            setTimeout(function () {
    alertBox.find('.alert').alert('close'); // Bootstrap dismiss
}, 2000);
                                return;
                            }

                            if (!/^\d+(\.\d{1,2})?$/.test(salaryPayable)) {
                                e.preventDefault();
                                alertBox.html(`
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong></strong> Salary Payable must be a valid number.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                </div>
            `);
                  setTimeout(function () {
    alertBox.find('.alert').alert('close'); // Bootstrap dismiss
}, 2000);              return;
                            }

                            if (settlementStatement === '') {
                                e.preventDefault();
                                alertBox.html(`
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong></strong> Additional Notes is required.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                </div>
            `);setTimeout(function () {
    alertBox.find('.alert').alert('close'); // Bootstrap dismiss
}, 2000);
                                return;
                            }
                        });
                    });
                    </script>

                    <script>
                    // Load table data
                    function loadRes() {
                        $.ajax({
                            url: '<?= base_url("FinalSettlement/fetch_settle") ?>',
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
                                `<tr><td colspan="6" class="text-center">No Final settlement  requests found.</td></tr>`
                            );
                            return;
                        }

                        leaveData.forEach(row => {
                            const status = row.Status || row.status;
                            const statusBadge = {
                                'Pending': 'bg-warning-subtle text-warning',
                                'Settled': 'bg-success-subtle text-success',
                                'Rejected': 'bg-danger-subtle text-danger'
                            } [status] || '';

                            tbody.append(`
                                         <tr>
                                        <td>${row.joining_date || ''}</td>
                                        <td>${row.last_working_day || ''}</td>
                                        <td>${row.salary_payable || ''}</td>
                                        <td>${row.leave_encashment || 'NULL'}</td>
                                        <td>${row.deductions || 'NULL'}</td>
                                        <td>${row.bonus_incentives || '0'}</td>
                                        <td>${row.gratuity || 'NULL'}</td>
                                        <td>${row.net_payable || 'NULL'}</td>
                                        <td>${row.remarks || 'NULL'}</td>
                                        <td>${row.settlement_statement || ''}</td>
                                        <td><span class="badge ${statusBadge}">${status}</span></td>
                                        <td>
                                            ${status === 'Pending' ? `
                                                <a class="me-2 p-2 bg-white border rounded shadow-sm" title="Edit" onclick='editResignation(${JSON.stringify(row)})'>
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                </a>` : ''}
                                        </td>
                                    </tr>
                                        `);
                        });
                    }

                    function editResignation(row) {
                        $('#submitBtn').text('Update settlement');
                        $('#final').attr('action', '<?= site_url("FinalSettlement/update_settle") ?>');
                        $('#settlement_id').val(row.settlement_id || row.id);
                        $('#salary_payable').val(row.salary_payable);
                        $('#settlement_statement').val(row.settlement_statement);



                        $('html, body').animate({
                            scrollTop: $("#final").offset().top
                        }, 500);
                    }



                    // On page loadd
                    $(document).ready(function() {
                        loadRes();
                    });
                    </script>


                </div>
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
                    <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"></button>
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> --> 

    <!-- FullCalendar -->
   <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const calendarEl = document.getElementById('calendar');

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 650,
                eventContent: function (arg) {
                    const holiday = arg.event;
                    const name = holiday.title.split('\n')[0];

                    return {
                        html: `
                            <div class="fc-holiday-text holiday-animate">
                                <strong>${name}</strong>
                            </div>
                        `
                    };
                },
                eventClick: function (info) {
                    const holiday = info.event;
                    const name = holiday.title.split('\n')[0];
                    const desc = holiday.title.split('\n')[1] || '';
                    const type = holiday.extendedProps.holiday_type || '';
                    const start = new Date(holiday.start).toLocaleDateString();
                    const end = holiday.end ? new Date(holiday.end).toLocaleDateString() : start;

                    document.getElementById('modalHolidayName').textContent = name;
                    document.getElementById('modalHolidayType').textContent = type;
                    document.getElementById('modalHolidayDesc').textContent = desc;
                    document.getElementById('modalHolidayDate').textContent = start === end ? start : `${start} to ${end}`;

                    const modal = new bootstrap.Modal(document.getElementById('holidayModal'));
                    modal.show();
                }
            });

            calendar.render();

            const monthPicker = document.getElementById('monthPicker');
        const yearInput = docu                           # ment.getElementById('yearInput');

            function addOneDay(dateStr) {
                const date = new Date(dateStr);
                date.setDate(date.getDate() + 1);
                return date.toISOString().split('T')[0];
            }

            function fetchHolidays(year, month) {
                fetch(`<?= base_url('Calendar/get_holidays?year=') ?>${year}&month=${month}`)
                    .then(res => res.json())
                    .then(data => {
                        calendar.removeAllEvents();
                        data.forEach(holiday => {
                            calendar.addEvent({
                                title: `${holiday.holiday_name}\n${holiday.holiday_description}`,
                                start: holiday.from_date,
                                end: addOneDay(holiday.to_date),
                                allDay: true,
                                holiday_type: holiday.holiday_type,
                            });
                        });
                    })
                    .catch(console.error);
            }

            document.getElementById('goToDate').addEventListener('click', function () {
                const year = yearInput.value;
                const month = monthPicker.value;
                const date = new Date(year, month, 1);
                calendar.gotoDate(date);
                fetchHolidays(year, month);
            });

            const currentMonth = new Date().getMonth();
            const currentYear = new Date().getFullYear();
            monthPicker.value = currentMonth;
            yearInput.value = currentYear;
            fetchHolidays(currentYear, currentMonth);
        });
    </script>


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
		<script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script>

		<!-- Custom JS -->
		<script src="assets/js/theme-colorpicker.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script>
		<script src="assets/js/script.js" type="55fdf6a402ac82b3111947a5-text/javascript"></script>
	
    <script src="<?= ('cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')?>" data-cf-settings="55fdf6a402ac82b3111947a5-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"9638f59f0f51cb4f","version":"2025.7.0","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}' crossorigin="anonymous"></script>
</body>

</html>
