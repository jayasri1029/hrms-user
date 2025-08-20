<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode">


<head>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Track your daily attendance, view present, absent, leave, and holiday records in a detailed attendance calendar.">
	<meta name="keywords" content="Track your daily attendance, view present, absent, leave, and holiday records in a detailed attendance calendar.">
	<meta name="author" content="BSIT Software Services PVT LTD">
	<meta name="robots" content="index, follow">
	<title>Attendance</title>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/feather.min.js" type="5ac712e9c89354462b87a3d9-text/javascript"></script>
	<!-- <script src="assets/js/theme-script.js" type="ac86cc5cc085532002897def-text/javascript"></script>	 -->

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

	<!-- Apple Touch Icon -->
	<link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">

	<!-- Datetimepicker CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">

	<!-- animation CSS -->
	<link rel="stylesheet" href="assets/css/animate.css">

	<!-- Select2 CSS -->
	<link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">

	<!-- Tabler Icon CSS -->
	<link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

	<!-- Color Picker Css -->
	<link rel="stylesheet" href="assets/plugins/%40simonwep/pickr/themes/nano.min.css">

	<!-- Main CSS -->
	<link rel="stylesheet" href="assets/css/style.css">

	<!-- jQuery -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<!-- Moment.js -->
	<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>

	<!-- Daterangepicker CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

	<!-- Daterangepicker JS -->
	<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <link rel="stylesheet" href="assets/plugins/icons/feather/feather.css">

    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
		<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

		<!-- Color Picker Css -->
	<link rel="stylesheet" href="assets/plugins/%40simonwep/pickr/themes/nano.min.css">


	

	<style>
		.tab-button {
			cursor: pointer;
			padding: 6px 12px;
			margin-right: 10px;
			border: none;
			border-bottom: 3px solid transparent;
			color: white;
			font-size: 1rem;
			user-select: none;
			transition: border-color 0.3s, background-color 0.3s, color 0.3s;
			border-radius: 4px 4px 0 0;
			position: relative;
			/* Needed for z-index to work */
			z-index: 1;
		}

		/* On hover: raise tab visually */
		.tab-button:hover {
			z-index: 10;
		}


		/* === Base Backgrounds === */
		.tab-button[data-tab="all"] {
			background-color: #007bff;
		}

		.tab-button[data-tab="leave"] {
			background-color: #ffc107;
			color: black;
			/* better contrast for yellow */
		}

		.tab-button[data-tab="present"] {
			background-color: #28a745;
		}

		.tab-button[data-tab="halfday"] {
			background-color: #fd7e14;
		}

		/* === Hover States (darker shades) === */
		.tab-button[data-tab="all"]:hover {
			background-color: #0056b3;
		}

		.tab-button[data-tab="leave"]:hover {
			background-color: #e0a800;
			color: black;
		}

		.tab-button[data-tab="present"]:hover {
			background-color: #1e7e34;
		}

		.tab-button[data-tab="halfday"]:hover {
			background-color: #e36b00;
		}

		/* === Active States with border-bottom highlight === */
		.tab-button.active-tab {
			border-color: #004085;
			font-weight: 600;
		}

		.tab-button.leave-tab-active {
			border-color: #d39e00;
			font-weight: 600;
		}

		.tab-button.present-tab-active {
			border-color: #1c7430;
			font-weight: 600;
		}

		.tab-button.halfday-tab-active {
			border-color: #c66a00;
			font-weight: 600;
		}

		@keyframes bounce {

			0%,
			20%,
			50%,
			80%,
			100% {
				transform: translateY(0);
			}

			40% {
				transform: translateY(-10px);
			}

			60% {
				transform: translateY(-5px);
			}
		}

		.tab-button.bounce {
			animation: bounce 0.6s;
		}


		#daterange {
			padding: 10px 12px;
			border: 1px solid #ccc;
			border-radius: 8px;
			box-shadow: 0 2px 6px lightgray;
			/* Default shadow */
			font-size: 16px;
			outline: none;
			transition: box-shadow 0.3s ease, border-color 0.3s ease, background-color 0.3s ease;
		}

		/* #daterange:focus {
			border-color: #007BFF;
			box-shadow: 0 2px 10px orangered;
		} */

		#daterange:hover {
			box-shadow: 0 4px 14px orange;
			/* Darker blue shadow on hover */
			cursor: pointer;
			background-color: #f0f8ff;
			/* Subtle blue tint on hover */
		}

    </style>

</head>

<body>
	<div id="global-loader">
		<div class="whirly-loader"> </div>
	</div>
	<!-- Main Wrapper -->
	<div class="main-wrapper">

		<!-- Header -->
		<?php $this->load->view('layout/header');?>

		<!-- Sidebar -->
        <?php $this->load->view('layout/sidebar');?>

		<div class="page-wrapper">
            <div class="content-page">
            
            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->

        </div>


			<div class="content">

                <!-- Start Content-->
                <div class="container-fluid">
                    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                        <div class="flex-grow-1">
                            <h4 class="fs-18 fw-semibold m-0">Attendance </h4>
                            <!-- <span>Dashboard-Attendance-Attendance</span> -->
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-xl-12">
                            <div class="card overflow-hidden">

                                <div class="card-header">
                                    <div class="container-fluid">
                                        <div class="row align-items-center gy-2">

                                            <!-- Tabs Section: Left Column (6 cols) -->
                                            <div class="col-12 col-md-9">
                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    <h5 class="card-title mb-0 tab-button btn me-2" style="color:white;"
                                                        data-tab="all">All</h5>
                                                    <h5 class="card-title mb-0 tab-button btn me-2" style="color:white;"
                                                        data-tab="leave">Leave</h5>
                                                    <h5 class="card-title mb-0 tab-button btn me-2" style="color:white;"
                                                        data-tab="present">Present</h5>
                                                    <h5 class="card-title mb-0 tab-button btn" style="color:white;"
                                                        data-tab="halfday">Half Days</h5>
                                                </div>
                                            </div>

                                            <!-- Date Range Section: Right Column (6 cols) -->
                                            <div class="col-12 col-md-3">
                                                <form id="filterForm" method="GET" action=""
                                                    class="d-flex flex-wrap gap-2 justify-content-md-end">
                                                    <input type="text" id="daterange" name="daterange"
                                                        class="form-control" placeholder="Select date range"
                                                        autocomplete="off" />
                                                    <input type="hidden" id="start_date" name="start_date"
                                                        value="<?php echo isset($_GET['start_date']) ? $_GET['start_date'] : ''; ?>">
                                                    <input type="hidden" id="end_date" name="end_date"
                                                        value="<?php echo isset($_GET['end_date']) ? $_GET['end_date'] : ''; ?>">
                                                </form>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="card-body mt-0">
                                    <div class="table-responsive table-card mt-0 attendance-section" id="all">

                                        <table
                                            class="table table-borderless table-centered align-middle table-nowrap mb-0 table-hover ">
                                            <thead class="text-muted table-light">
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Date</th>
                                                    <th>Shift</th>
                                                    <th>Clock In</th>
                                                    <th>Clock Out</th>

                                                    <th>Total Hours</th>
                                                    <th>Status</th>
                                                    <th>Is Late</th>
                                                    <th>Ip Address</th>
                                                </tr>
                                            </thead>
                                            <tbody class="paginated-rows">
                                                <?php foreach ($attendance as $record): ?>
                                                <tr>
                                                    <td><?= $record['s_no'] ?></td>
                                                    <td><?= $record['date'] ?></td>
                                                    <td><?= $record['shift'] ?></td>
                                                    <td><?= $record['clockin'] ?></td>
                                                    <td><?= $record['clockout'] ?></td>

                                                    <td><?= $record['total_duration'] ?></td>
                                                    <td>
                                                        <?php
                                                                $status = $record['status'];
                                                                if ($status == 'Present') {
                                                                        $badgeClass = 'badge bg-success';  // green
                                                                } elseif ($status == 'Leave') {
                                                                        $badgeClass = 'badge bg-warning ';  // yellow warning with dark text
                                                                } else {
                                                                        $badgeClass = 'badge bg-danger'; // orange (custom color or use bg-warning as fallback)
                                                                }
                                                        ?>
                                                        <span class="<?= $badgeClass ?>">
                                                            <i class="ti ti-point-filled me-1"></i><?= htmlspecialchars($status) ?>
                                                        </span>
                                                        
                                                    </td>
                                                    <td>
                                                        <!-- <?= $record['islate'] ?> -->

                                                        <?php
                                                                $late = $record['islate'];
                                                                if ($late == 'Yes') {
                                                                        $badgeClass = 'badge bg-danger'; 
                                                                } elseif ($late == 'Leave') {
                                                                        $badgeClass = 'badge bg-warning text-dark';  // yellow warning with dark text
                                                                } else {
                                                                        $badgeClass = 'badge bg-primary'; // orange (custom color or use bg-warning as fallback)
                                                                }
                                                        ?>
                                                        <span
                                                            class="<?= $badgeClass ?>"><?= htmlspecialchars($late) ?></span>
                                                    </td>
                                                    <td>
                                                        <?= $record['clockin_ip_address'] ?><br>
                                                        <?= $record['clockout_ip_address'] ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>

                                            </tbody>
                                        </table>

                                        <center>
                                            <div class="pagination-controls mt-3"></div>
                                        </center>
                                    </div>



                                    <div class="table-responsive table-card mt-0 attendance-section d-none" id="leave">

                                        <table
                                            class="table table-borderless table-centered align-middle table-nowrap mb-4 table-hover">
                                            <thead class="text-muted table-light">
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Applied On</th>
                                                    <th>Leave Type</th>
                                                    <th>Start Date</th>
                                                    <th>End Date</th>
                                                    <th>Total Days</th>
                                                    <th>Status</th>
                                                    <th>Reason</th>

                                                </tr>
                                            </thead>
                                            <tbody class="paginated-rows">
                                                <?php if (!empty($leave_records)): ?>
                                                <?php $count = 1; ?>
                                                <?php foreach ($leave_records as $leave): ?>
                                                <tr>
                                                    <td><?= $count++ ?></td>
                                                    <td><?= date('d-m-Y', strtotime($leave['applied_on'])) ?></td>
                                                    <td><?= htmlspecialchars($leave['leave_type']) ?></td>
                                                    <td><?= date('d-m-Y', strtotime($leave['start_date'])) ?></td>
                                                    <td><?= date('d-m-Y', strtotime($leave['end_date'])) ?></td>
                                                    <td><?= intval($leave['total_days']) ?></td>
                                                    <td>
                                                        <span
                                                            class="badge <?= ($leave['status'] === 'Approved') ? 'bg-primary' : 'bg-danger' ?>">
                                                            <?= htmlspecialchars($leave['status']) ?>
                                                        </span>
                                                    </td>
                                                    <td><?= htmlspecialchars($leave['reason']) ?></td>

                                                </tr>
                                                <?php endforeach; ?>
                                                <?php else: ?>
                                                <tr>
                                                    <td colspan="8" class="text-center">No leave records found.</td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>

                                        <center>
                                            <div class="pagination-controls mt-3"></div>
                                        </center>
                                    </div>

                                    <div class="table-responsive table-card mt-0 attendance-section d-none"
                                        id="present">
                                        <table
                                            class="table  table-borderless table-centered align-middle table-nowrap table-striped mb-4 table-hover">
                                            <thead class="text-muted table-light">
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Date</th>
                                                    <th>Shift</th>
                                                    <th>Clock In</th>
                                                    <th>Clock Out</th>
                                                    <th>Total Hours</th>
                                                    <th>Status</th>
                                                    <th>Is Late</th>
                                                    <th>IP Address</th>
                                                </tr>
                                            </thead>
                                            <tbody class="paginated-rows">
                                                <?php 
                                                    $present_count = 1;
                                                    $has_present = false;

                                                    foreach ($attendance as $record): 
                                                        if (strtolower($record['status']) === 'present'):
                                                                $has_present = true;
                                                ?>
                                                <tr>
                                                    <td><?= $present_count++ ?></td>
                                                    <td><?= date('d-m-Y', strtotime($record['date'])) ?></td>
                                                    <td><?= $record['shift'] ?></td>
                                                    <td><?= $record['clockin'] ?></td>
                                                    <td><?= $record['clockout'] ?></td>
                                                    <td><?= $record['total_duration'] ?></td>
                                                    <td><span
                                                            class="badge bg-success"><?= ucfirst($record['status']) ?></span>
                                                    </td>
                                                    <!-- <td><?= $record['islate'] ?></td> -->
                                                    <td>
                                                        <!-- <?= $record['islate'] ?> -->

                                                        <?php
                                                                $late = $record['islate'];
                                                                if ($late == 'Yes') {
                                                                        $badgeClass = 'badge bg-danger'; 
                                                                } elseif ($late == 'Leave') {
                                                                        $badgeClass = 'badge bg-warning';  // yellow warning with dark text
                                                                } else {
                                                                        $badgeClass = 'badge bg-primary'; // orange (custom color or use bg-warning as fallback)
                                                                }
                                                        ?>
                                                        <span
                                                            class="<?= $badgeClass ?>"><?= htmlspecialchars($late) ?></span>
                                                    </td>
                                                    <td>
                                                        <?= $record['clockin_ip_address'] ?><br>
                                                        <?= $record['clockout_ip_address'] ?>
                                                    </td>

                                                </tr>
                                                <?php 
                                                      endif;
                                                    endforeach; 

                                                 if (!$has_present): ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">No present records found.</td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                        <center>
                                            <div class="pagination-controls mt-3"></div>
                                        </center>
                                    </div>

                                    <div class="table-responsive table-card mt-0 attendance-section d-none"
                                        id="halfday">
                                        <h5>Half-Day Attendance (< 4.5 hours)</h5>

                                                <?php
                                             function parse_duration_string($duration_str) {
                                            $hours = 0;
                                            $minutes = 0;

                                            if (preg_match('/(\d+)\s*hrs?/', $duration_str, $matches)) {
                                                      $hours = intval($matches[1]);
                                            }

                                            if (preg_match('/(\d+)\s*min/', $duration_str, $matches)) {
                                                         $minutes = intval($matches[1]);
                                            }

                                            return $hours + ($minutes / 60);
                                            }
                                        ?>

                                                <table
                                                    class="table table-borderless table-centered align-middle table-nowrap mb-4 table-hover">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Date</th>
                                                            <th>Shift</th>
                                                            <th>Clock In</th>
                                                            <th>Clock Out</th>
                                                            <th>Total Hours</th>
                                                            <th>Status</th>
                                                            <th>Is Late</th>
                                                            <th>IP Address</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="paginated-rows">
                                                        <?php 
                                                     $half_day_count = 1;
                                                    $displayed = 0;
                                                    foreach ($attendance as $record): 
                                                            if ($displayed >= 5) break;

                                                            $decimal_duration = parse_duration_string($record['total_duration']);

                                                           if ($decimal_duration <= 4.5 && strtolower($record['status']) == 'present'): ?>
                                                        <tr>
                                                            <td><?= $half_day_count++ ?></td>
                                                            <td><?= date('d-m-Y', strtotime($record['date'])) ?></td>
                                                            <td><?= $record['shift'] ?></td>
                                                            <td><?= $record['clockin'] ?></td>
                                                            <td><?= $record['clockout'] ?></td>
                                                            <td><?= $record['total_duration'] ?></td>
                                                            <td><span
                                                                    class="badge bg-success"><?= ucfirst($record['status']) ?></span>
                                                            </td>
                                                            <td>
                                                                <!-- <?= $record['islate'] ?> -->

                                                                <?php
                                                                $late = $record['islate'];
                                                                if ($late == 'Yes') {
                                                                        $badgeClass = 'badge bg-danger'; 
                                                                } elseif ($late == 'Leave') {
                                                                        $badgeClass = 'badge bg-warning ';  // yellow warning with dark text
                                                                } else {
                                                                        $badgeClass = 'badge bg-primary'; // orange (custom color or use bg-warning as fallback)
                                                                }
                                                        ?>
                                                                <span
                                                                    class="<?= $badgeClass ?>"><?= htmlspecialchars($late) ?></span>
                                                            </td>
                                                            <td>
                                                                <?= $record['clockin_ip_address'] ?><br>
                                                                <?= $record['clockout_ip_address'] ?>
                                                            </td>
                                                        </tr>
                                                        <?php 
                                                      $displayed++;
                                                      endif;
                                                      endforeach; 

                                                      if ($half_day_count === 1): ?>
                                                        <tr>
                                                            <td colspan="7" class="text-center">No half-day records
                                                                found.</td>
                                                        </tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>

                                                <div>
                                                    <div class="pagination-controls mt-3"></div>
                                                </div>

                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div> <!-- container-fluid -->
            </div>
            
			  <?php $this->load->view('layout/footer');?>
			
		
		</div>

	</div>
	<!-- /Main Wrapper -->

	<!-- jQuery -->
		<!-- jQuery -->
        <script src="assets/js/jquery-3.7.1.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>

		<!-- Bootstrap Core JS -->
        <script src="assets/js/bootstrap.bundle.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>

        <!-- Feather Icon JS -->
		<script src="assets/js/feather.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>

		<!-- Slimscroll JS -->
		<script src="assets/js/jquery.slimscroll.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>

		<!-- Select2 JS -->
		<script src="assets/plugins/select2/js/select2.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>

		<!-- Datatable JS -->
		
		<script src="assets/js/jquery.slimscroll.min.js" type="ac86cc5cc085532002897def-text/javascript"></script>

		<!-- Datetimepicker JS -->
		<script src="assets/js/moment.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>
		<script src="assets/js/bootstrap-datetimepicker.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>

		<!-- Color Picker JS -->
		<script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>

		<!-- Custom JS -->
		<script src="assets/js/theme-colorpicker.js" type="284e1bb6386637fda9641032-text/javascript"></script>
		<script src="assets/js/script.js" type="284e1bb6386637fda9641032-text/javascript"></script>

	
    <script src="<?= base_url('cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')?>" data-cf-settings="284e1bb6386637fda9641032-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"9638f63d2eed17d7","version":"2025.7.0","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}' crossorigin="anonymous"></script>
	
	


	<script>
    function showSection(id) {
        // Hide all sections (assuming sections have IDs: all, leave, present, halfday)
        document.querySelectorAll('.attendance-section').forEach(section => {
            section.classList.add('d-none');
        });

        // Show selected section
        document.getElementById(id).classList.remove('d-none');

        // Remove all active classes from tab buttons
        document.querySelectorAll('.tab-button').forEach(tab => {
            tab.classList.remove('active-tab', 'present-tab-active', 'halfday-tab-active');
        });

        // Add active class based on the selected tab
        const activeTab = document.querySelector(`.tab-button[data-tab="${id}"]`);
        if (id === 'present') {
            activeTab.classList.add('present-tab-active');
        } else if (id === 'halfday') {
            activeTab.classList.add('halfday-tab-active');
        } else {
            activeTab.classList.add('active-tab');
        }
    }
    // Show 'all' section by default on page load
    document.addEventListener('DOMContentLoaded', () => {
        showSection('all');
    });
    </script>
    <script>
    const ROWS_PER_PAGE = 6;

    function paginateSection(sectionId) {
        const section = document.querySelector(`#${sectionId}`);
        const rows = section.querySelectorAll(".paginated-rows tr");
        const paginationContainer = section.querySelector(".pagination-controls");
        paginationContainer.innerHTML = "";
        paginationContainer.style.display = "flex";
        paginationContainer.style.justifyContent = "flex-end";

        const totalPages = Math.ceil(rows.length / ROWS_PER_PAGE);
        

        let currentPage = 1;

       function showPage(page) {
    const start = (page - 1) * ROWS_PER_PAGE;
    const end = start + ROWS_PER_PAGE;

    rows.forEach((row, index) => {
        row.style.display = index >= start && index < end ? "" : "none";
    });

    paginationContainer.innerHTML = "";

    // Previous button
    const prev = document.createElement("button");
    prev.className = "btn btn-sm btn-light me-1";
    const prevIcon = document.createElement("i");
    prevIcon.className = "fa fa-chevron-left";
    prev.appendChild(prevIcon);
    prev.disabled = page === 1;
    prev.onclick = () => showPage(page - 1);
    paginationContainer.appendChild(prev);

    // Current page button
    const btn = document.createElement("button");
    btn.className = `btn btn-sm me-1 btn-primary`;
    btn.innerText = page;
    // btn.disabled = true; // Disabled to indicate it's the current page
    paginationContainer.appendChild(btn);

    // Next button
    const next = document.createElement("button");
    next.className = "btn btn-sm btn-light";
    const nextIcon = document.createElement("i");
    nextIcon.className = "fa fa-chevron-right";
    next.appendChild(nextIcon);
    next.disabled = page === totalPages;
    next.onclick = () => showPage(page + 1);
    paginationContainer.appendChild(next);

    currentPage = page;
}


        // Only paginate if needed
        if (rows.length > ROWS_PER_PAGE) {
            showPage(1);
        }
    }

    // Show correct section and initialize its pagination
    function showSection(sectionId) {
        document.querySelectorAll(".attendance-section").forEach(sec => sec.classList.add("d-none"));
        const target = document.getElementById(sectionId);
        if (target) {
            target.classList.remove("d-none");
            paginateSection(sectionId);
        }
    }

    // On initial load, show 'all' section and paginate it
    document.addEventListener("DOMContentLoaded", () => {
        showSection('all'); // default visible tab
    });
    </script>

    

    <script>
    $(function() {
        const today = new Date();
        const firstLoginDate = new Date("<?= $first_login_date ?? date('Y-m-d') ?>");

        $('#daterange').daterangepicker({
            opens: 'left',
            showDropdowns: true,
            autoUpdateInput: false,
            minDate: firstLoginDate,
            maxDate: today,
            locale: {
                cancelLabel: 'Clear'
            },
            linkedCalendars: false
        });

        $('#daterange').on('apply.daterangepicker', function(ev, picker) {
            const startDate = picker.startDate.format('YYYY-MM-DD');
            const endDate = picker.endDate.format('YYYY-MM-DD');
            $(this).val(startDate + ' to ' + endDate);
            $('#start_date').val(startDate);
            $('#end_date').val(endDate);
            $('#filterForm').submit();
        });

        $('#daterange').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
            $('#start_date').val('');
            $('#end_date').val('');
            $('#filterForm').submit();
        });
    });
    </script>

    <script>
    document.querySelectorAll('.tab-button').forEach(button => {
        button.addEventListener('click', () => {
            // Bounce effect
            button.classList.remove('bounce');
            void button.offsetWidth; // Force reflow
            button.classList.add('bounce');

            // Call your section switcher
            const tab = button.getAttribute('data-tab');
            showSection(tab); // Assumes this function exists
        });
    });
    </script>

	
</body>


</html>
