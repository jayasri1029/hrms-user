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
	<title>Attendance Details</title>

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

	<link rel="stylesheet" href="assets/plugins/icons/feather/feather.css">

</head>

<body>
	<div id="global-loader">
		<div class="whirly-loader"> </div>
	</div>
	<!-- Main Wrapper -->
	<div class="main-wrapper">

		<!-- Header -->
		<?php $this->load->view('layout/header');?>
        <?php $this->load->view('layout/sidebar');?>
		<!-- /Two Col Sidebar -->

		<div class="page-wrapper">
            
			<div class="content">
				<div class="row">
                    <?php if (!empty($attendance)) : ?>
                        <?php
                            $totalWorkedMinutes = 0;
                            $dailyHours = [];
                            $firstInTimes = [];
 
                            foreach ($attendance as $row) {
                                        $date = $row->Date;
                                        $inTime = $row->clockin;
                                        $durationText = $row->total_duration;
 
                                        // Extract hours and minutes from total_duration using regex
                                        preg_match('/(\d+)\s*hrs?/', $durationText, $hrs);
                                        preg_match('/(\d+)\s*min/', $durationText, $mins);
 
                                        $hours = isset($hrs[1]) ? (int)$hrs[1] : 0;
                                        $minutes = isset($mins[1]) ? (int)$mins[1] : 0;
 
                                         $durationInMinutes = ($hours * 60) + $minutes;
 
                                        // Sum total minutes worked
                                          $totalWorkedMinutes += $durationInMinutes;
 
                                        // Daily total minutes
                                        if (!isset($dailyHours[$date])) {
                                              $dailyHours[$date] = 0;
                                        }
                                        $dailyHours[$date] += $durationInMinutes;
 
                                        // Earliest clock-in per date
                                        if (!isset($firstInTimes[$date]) || strtotime($inTime) < strtotime($firstInTimes[$date])) {
                                                $firstInTimes[$date] = $inTime;
                                        }
                                  }
 
                                   $workingDays = count($dailyHours);
                                   $totalOfficeTime = $workingDays * 9 ; // 9 hours/day * 60 minutes
 
                                //    $lateCount = 0;
                                //     foreach ($firstInTimes as $inTime) {
                                //     if (strtotime($inTime) > strtotime('10:15:00')) {
                                //                    $lateCount++;
                                //     }
                                // }
 
                                 $halfDayCount = 0;
                                foreach ($dailyHours as $minutes) {
                                     if ($minutes >= 0 && $minutes < 270) { // 4 hrs 30 mins
                                             $halfDayCount++;
                                     }
                                }
 
                                 // Format total worked time into "X hrs Y min"
                                $totalHours = floor($totalWorkedMinutes / 60);
                                $totalMinutes = $totalWorkedMinutes % 60;
                                $totalWorkedFormatted = "{$totalHours} hr" . ($totalHours != 1 ? "s" : "") . " {$totalMinutes} min";
                    ?>

					
					<!-- <div class="col-xl-3 col-sm-6 col-12 d-flex">
						<div class="dash-count bg-primary">
							<div class="dash-counts">
								<h4 class="mb-1"><?= $workingDays ?></h4>
								<p class="text-white mb-0">Worked days</p>
							</div>
							<div class="dash-imgs">
								<i data-feather="user"></i>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-sm-6 col-12 d-flex">
						<div class="dash-count das1 bg-cyan-900">
							<div class="dash-counts">
								<h4 class="mb-1"><?= number_format($totalOfficeTime, 2) ?> hrs</h4>
								<p class="text-white mb-0">Total Office hours</p>
							</div>
							<div class="dash-imgs">
								<i data-feather="user-check"></i>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-sm-6 col-12 d-flex">
						<div class="dash-count das2 bg-dark">
							<div class="dash-counts">
								<h4 class="mb-1"><?= $totalWorkedFormatted ?></h4>
								<p class="text-white mb-0">Total Worked Time</p>
							</div>
							<div class="dash-imgs">
								<img src="assets/img/icons/file-text-icon-01.svg" class="img-fluid" alt="icon">
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-sm-6 col-12 d-flex">
						<div class="dash-count das3 bg-success">
							<div class="dash-counts">
								<h4 class="mb-1"><?= $halfDayCount ?></h4>
								<p class="text-white mb-0">Half days</p>
							</div>
							<div class="dash-imgs">
								<i data-feather="file"></i>
							</div>
						</div>
					</div>
                    <div class="col-xl-3 col-sm-6 col-12 d-flex">
						<div class="dash-count das3 bg-success">
							<div class="dash-counts">
								<h4 class="mb-1"><?= $lateCount ?></h4>
								<p class="text-white mb-0">Late</p>
							</div>
							<div class="dash-imgs">
								<i data-feather="file"></i>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-sm-6 col-12 d-flex">
						<div class="dash-count das3 bg-info">
							<div class="dash-counts">
								<h4 class="mb-1"><?= $totalworkingdays ?></h4>
								<p class="text-white mb-0">Total Working Days</p>
							</div>
							<div class="dash-imgs">
								<i data-feather="calendar"></i>
							</div>
						</div>
					</div> -->

					<div class="col-xl-4 col-sm-6 col-12 d-flex">
						<div class="dash-count das3 bg-info">
							<div class="dash-counts">
								<h4 class="mb-1"><?= $totalworkingdays ?></h4>
								<p class="text-white mb-0">Total Working Days</p>
							</div>
							<div class="dash-imgs">
								<!-- <i data-feather="calendar"></i> -->
								<i class="fa fa-calendar-days"></i>
							</div>
						</div>
					</div>
					
					<div class="col-xl-4 col-sm-6 col-12 d-flex">
						<div class="dash-count bg-primary">
							<div class="dash-counts">
								<h4 class="mb-1"><?= $workingDays ?></h4>
								<p class="text-white mb-0">Worked days</p>
							</div>
							<div class="dash-imgs">
								<!-- <i data-feather="user"></i> -->
								 <i class="fa fa-calendar"></i>
							</div>
						</div>
					</div>

					<div class="col-xl-4 col-sm-6 col-12 d-flex">
						<div class="dash-count das3 bg-dark">
							<div class="dash-counts">
								<h4 class="mb-1"><?= $halfDayCount ?></h4>
								<p class="text-white mb-0">Half days</p>
							</div>
							<div class="dash-imgs">
								<i class="fa fa-hourglass-half"></i>
							</div>
						</div>
					</div>
					
				</div>

				<div class="row mt-3">
					
					<div class="col-xl-4 col-sm-6 col-12 d-flex">
						<div class="dash-count das1 bg-cyan-900">
							<div class="dash-counts">
								<h4 class="mb-1">

								<?= $totalworkingdays * 9 ?> 
								 hrs</h4>
								<p class="text-white mb-0">Total Office hours</p>
							</div>
							<div class="dash-imgs">
								<i class="fa fa-clock"></i>
							</div>
						</div>
					</div>

					<div class="col-xl-4 col-sm-6 col-12 d-flex">
						<div class="dash-count das2 bg-success">
							<div class="dash-counts">
								<h4 class="mb-1"><?= $totalWorkedFormatted ?></h4>
								<p class="text-white mb-0">Total Worked Time</p>
							</div>
							<div class="dash-imgs">
								<i class="fa fa-clock"></i>
							</div>
						</div>
					</div>

					<div class="col-xl-4 col-sm-6 col-12 d-flex">
						<div class="dash-count das3 bg-danger">
							<div class="dash-counts">
								<!-- <h4 class="mb-1"><?= $lateCount ?></h4> -->
								<h4 class="mb-1"><?= htmlspecialchars($lateCount) ?></h4>
								<p class="text-white mb-0">Late</p>
							</div>
							<div class="dash-imgs">
								<i class="fa fa-bell-slash"></i>
							</div>
						</div>
					</div>

				</div>

                
				<!-- Button trigger modal -->

                
                <div class="card-body p-0">
                    <?php $totalWorkedHours = 0.0; ?>

                                        
                                        <?php else : ?>
                                        <p>No attendance records found.</p>
                                        <?php endif; ?>
						</div>

				<!-- Expired Products -->
				<div class="card">
					<div class="card-header d-flex justify-content-between align-items-center">
						<h4 class="card-title">Report</h4>
						<!-- <div class="view-all-link">
							<a href="expired-products.html" class="fs-13 fw-medium text-decoration-underline">View All</a>
						</div> -->
					</div>
					<div class="card-body p-0">
                        <div class="table-responsive">
                                <table class="table">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>S.No</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Clock In</th>
                                            <th>Clock Out</th>
                                            <th>Production Time</th>
                                            <th>IP Address</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($attendance)): ?>
                                            <?php $sno = 1; foreach (array_slice($attendance, 0, 6) as $row): ?>
                                                <tr>
                                                    <td><?= $sno++ ?></td>
                                                    <td><?= htmlspecialchars((string) $row->Date) ?></td>
                                                    <td>
                                                        <?php
                                                            $status = (string) $row->status;
                                                            $badgeColor = ($status === 'Present') ? 'success' : (($status === 'Absent') ? 'danger' : 'warning');
                                                        ?>
                                                        <span class="badge badge-<?= $badgeColor ?> d-inline-flex align-items-center badge-xs">
                                                            <i class="ti ti-point-filled me-1"></i> <?= htmlspecialchars($status) ?>
                                                        </span>
                                                    </td>
                                                    <td><?= htmlspecialchars((string) $row->clockin) ?></td>
                                                    <td><?= $row->clockout !== null ? htmlspecialchars((string) $row->clockout) : '-' ?></td>
                                                    <td><?= !empty($row->total_duration) ? htmlspecialchars($row->total_duration) : '-' ?></td>
                                                    <td>
                                                        <?= htmlspecialchars((string) ($row->clockin_ip_address !== '' ? $row->clockin_ip_address : '_')) ?><br>
                                                        <?= htmlspecialchars((string) ($row->clockout_ip_address !== '' ? $row->clockout_ip_address : '_')) ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center">No attendance record found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>

								
							</div>
						
					</div>
				</div>
				<!-- /Expired Products -->



			</div>
			
			<?php $this->load->view('layout/footer');?>
			<!-- <div class="copyright-footer d-flex align-items-center justify-content-between border-top bg-white gap-3 flex-wrap">
				<p class="fs-13 text-gray-9 mb-0">2014 - 2025 &copy; DreamsPOS. All Right Reserved</p>
				<p>Designed & Developed By <a href="javascript:void(0);" class="link-primary">Dreams</a></p>
			</div> -->

		</div>

	</div>
	<!-- /Main Wrapper -->

	<!-- jQuery -->
	<script src="assets/js/jquery-3.7.1.min.js" type="ac86cc5cc085532002897def-text/javascript"></script>

	<!-- Bootstrap Core JS -->
	<script src="assets/js/bootstrap.bundle.min.js" type="ac86cc5cc085532002897def-text/javascript"></script>

	<!-- Feather Icon JS -->
	<script src="assets/js/feather.min.js" type="ac86cc5cc085532002897def-text/javascript"></script>

	<!-- Slimscroll JS -->
	<script src="assets/js/jquery.slimscroll.min.js" type="ac86cc5cc085532002897def-text/javascript"></script>

	<!-- Chart JS -->
	<script src="assets/plugins/apexchart/apexcharts.min.js" type="ac86cc5cc085532002897def-text/javascript"></script>
	<script src="assets/plugins/apexchart/chart-data.js" type="ac86cc5cc085532002897def-text/javascript"></script>


	<!-- Color Picker JS -->
	<script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js" type="ac86cc5cc085532002897def-text/javascript"></script>

	<!-- Custom JS -->
	<script src="assets/js/theme-colorpicker.js" type="ac86cc5cc085532002897def-text/javascript"></script>
	<script src="assets/js/script.js" type="ac86cc5cc085532002897def-text/javascript"></script>

	
<script src="<?= base_url('cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js') ?>" data-cf-settings="ac86cc5cc085532002897def-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"9638f5a51de217d7","version":"2025.7.0","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}' crossorigin="anonymous"></script>
</body>


</html>
