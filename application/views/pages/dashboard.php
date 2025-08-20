<!DOCTYPE html>
<html lang="en">
    
<head>

		<!-- Meta Tags -->
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="description"  content="Employee Dashboard providing quick access 
    to attendance, payroll, leave status, notifications, and personal records.">
		<meta name="keywords"  content="Employee Dashboard providing quick access 
    to attendance, payroll, leave status, notifications, and personal records.">
		<meta name="author" content="BSIT Software Services PVT LTD">
		<meta name="robots" content="index, follow">
		<title>Dashboard</title>
		
		<!-- <script src="assets/js/theme-script.js" type="dd4f0ce72434fe5df1b87bed-text/javascript"></script> -->

		<!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

		<!-- Apple Touch Icon -->
		<link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">
		
		<!-- Bootstrap CSS -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">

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
		
		<div id="global-loader" >
			<div class="whirly-loader"> </div>
		</div>

		<!-- Main Wrapper -->
        <div class="main-wrapper">
		
			
		<!-- Header -->
		<?php $this->load->view('layout/header');?>
        <?php $this->load->view('layout/sidebar');?>

		<!-- /Header -->
			
		<!-- Sidebar -->
		
		<!-- /Two Col Sidebar -->

			<div class="page-wrapper">
				<div class="content">
					
					<div class="row">
						<div class="col-xl-4 col-lg-12 d-flex">
							<div class="card w-100">
								<div class="card-body">
									<h5 class="mb-3 pb-3 border-bottom d-flex justify-content-between align-items-center fs-18">Attendance
										<span class="text-purple fs-14">
											<?php echo date("d F Y")?>
										</span>
									</h5>
									<div id="statusMessage" class=" mb-3">Loading status...</div>
									<div class="d-flex align-items-center mb-3">
										<div class="me-2">
											<img src="assets/img/icons/time-big.svg" alt="time-img">
										</div>
										<div >
											<!-- <h2>05:45:22</h2>
											<p>Current Time</p> -->
											<h3><?php echo date("h:i A") ?> </h3>
											<p><span>Elapsed Time: </span><span id="timer">00:00:00</span></p>
										</div>
									</div>
									<div class="d-flex align-items-center">
										<button id="clockInBtn" class="btn btn-success  w-100 me-2">Clock In</button>
                                        <button id="clockOutBtn" class="btn btn-danger w-100 me-2">Clock Out</button>

										<!-- <a href="javascript:void(0);" class="btn btn-primary w-100 me-2">Clock Out</a>
										<a href="javascript:void(0);" class="btn btn-secondary me-2 w-100">Break</a> -->
									</div>
									

                                    <div class="mt-3 d-flex justify-content-between">
                                        <p class="mb-1"><strong>Clock In Time:</strong> <span
                                                id="clockInTime">--:--:--</span></p>
                                        <p><strong>Clock Out Time:</strong> <span id="clockOutTime">--:--:--</span></p>
                                    </div>

									
								</div>
								<script>

								let isClockingIn = false;

                                const todayAttendance = <?= json_encode($today_attendance ?? []) ?>;
 
                                document.addEventListener('DOMContentLoaded', () => {
                                    const clockInBtn = document.getElementById('clockInBtn');
                                    const clockOutBtn = document.getElementById('clockOutBtn');
                                    const statusMsg = document.getElementById('statusMessage');
                                    const timerEl = document.getElementById('timer');
                                    const clockInEl = document.getElementById('clockInTime');
                                    const clockOutEl = document.getElementById('clockOutTime');
 
                                    let timerInterval;
 
                                    

									function startBackendTimer() {
										clearInterval(timerInterval);
										timerInterval = setInterval(() => {
											fetch("<?= base_url('Dashboard/get_elapsed_time') ?>")
												.then(res => res.json())
												.then(data => {
													if (data.status && data.elapsed) {
														const { hours, minutes, seconds } = data.elapsed;
														const h = String(hours).padStart(2, '0');
														const m = String(minutes).padStart(2, '0');
														const s = String(seconds).padStart(2, '0');
														timerEl.textContent = `${h}:${m}:${s}`;
													} else {
														clearInterval(timerInterval);
														timerEl.textContent = '00:00:00';
														// Optional reload to reflect new clock-out
														window.location.reload();
													}
												});
										}, 1000);
									}

 
                                    // INITIALIZE UI STATE
                                    if (todayAttendance && todayAttendance.clockin) {
                                        clockInBtn.disabled = true;
                                        clockOutBtn.disabled = false;
                                        clockInEl.textContent = todayAttendance.clockin;
                                        statusMsg.textContent = 'You are Clocked In';
 
                                        if (!todayAttendance.clockout) {
                                            startBackendTimer();
                                        } else {
                                            clockOutBtn.disabled = true;
                                            clockInBtn.disabled = false;
                                            clockOutEl.textContent = todayAttendance.clockout;
                                            timerEl.textContent = '00:00:00';
                                            statusMsg.textContent = 'You are Clocked Out';
                                        }
                                    } else {
                                        clockInBtn.disabled = false;
                                        clockOutBtn.disabled = true;
                                        statusMsg.textContent = 'Please Clock In to Start';
                                    }
 
                                  
 
 
                                    // });
									clockInBtn.addEventListener('click', () => {
									if (isClockingIn) return; // prevent duplicate clicks
									isClockingIn = true;
									clockInBtn.disabled = true;

									const now = new Date();

									fetch('<?= base_url('Dashboard/clock_in') ?>', {
										method: 'POST',
										headers: { 'Content-Type': 'application/json' },
										body: JSON.stringify({ clockInTime: now.toISOString() })
									})
									.then(res => res.json())
									.then(data => {
										isClockingIn = false;

										if (data.status) {
											clockInBtn.disabled = false;
											clockOutBtn.disabled = false;
											clockInEl.textContent = now.toLocaleTimeString();
											statusMsg.textContent = 'You are Clocked In';
											statusMsg.classList.add('text-success');
											startBackendTimer();

											// window.location.reload(); // reload if necessary to fetch updated logs
										} else {
											statusMsg.textContent = data.message || 'Clock-In failed.';
											statusMsg.classList.add('text-danger');
											clockInBtn.disabled = false;
										}
									})
									.catch(() => {
										isClockingIn = false;
										clockInBtn.disabled = false;
										statusMsg.textContent = 'Network error.';
										statusMsg.classList.add('text-danger');
									});
								});

 
                                    // CLOCK OUT
                                    clockOutBtn.addEventListener('click', () => {
                                        const now = new Date();
                                        fetch('<?= base_url('Dashboard/clock_out') ?>', {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json'
                                                },
                                                body: JSON.stringify({
                                                    clockOutTime: now.toISOString()
                                                })
                                            })
                                            .then(res => res.json())
                                            .then(data => {
                                                if (data.status) {
                                                    clockOutBtn.disabled = true;
                                                    clockInBtn.disabled = false;
                                                    statusMsg.textContent = 'You are Clocked Out';
                                                   
                                                    statusMsg.classList.add('text-danger');
                                                    statusMsg.classList.remove('text-success');
                                                    clockOutEl.textContent = now.toLocaleTimeString();
                                                    clearInterval(timerInterval);
                                                    timerEl.textContent = '00:00:00';
                                                    window.location.reload();
                                                } else {
                                                    alert(data.message || 'Clock-Out failed.');
                                                }
                                            });
                                    });
                                });
                        </script>



							</div>
						</div>
						<div class="col-xl-8 col-lg-12 d-flex">
							<div class="card w-100">
								<div class="card-body">
									<h5 class="border-bottom pb-3 mb-3">Days Overview This Month</h5>
									<div class="row gy-3">
										<div class="col-lg-2 col-md-3 col-sm-4 text-center">
											<div>
												<span class="d-flex align-items-center justify-content-center avatar avatar-xl bg-primary-transparent fw-bold fs-20 mb-2 mx-auto">
													<?= isset($summary['working_days']) ? $summary['working_days'] : 0 ?>
												</span>
												<p class="fs-14">Total Working <br> Days</p>
											</div>
										</div>
										<div class="col-lg-2 col-md-3 col-sm-4 text-center">
											<div>
												<span class="d-flex align-items-center justify-content-center avatar avatar-xl bg-danger-transparent fw-bold fs-20 mb-2 mx-auto"><?= isset($summary['absent_days']) ? $summary['absent_days'] : 0 ?></span>
												<p class="fs-14">Absent <br>Days</p>
											</div>
										</div>
										<div class="col-lg-2 col-md-3 col-sm-4 text-center">
											<div>
												<span class="d-flex align-items-center justify-content-center avatar avatar-xl bg-purple-transparent text-purple fw-bold fs-20 mb-2 mx-auto">
													<?= isset($summary['present_days']) ? $summary['present_days'] : 0 ?>
												</span>
												<p class="fs-14">Present <br>Days</p>
											</div>
										</div>
										<div class="col-lg-2 col-md-3 col-sm-4 text-center">
											<div>
												<span class="d-flex align-items-center justify-content-center avatar avatar-xl bg-warning-transparent fw-bold fs-20 mb-2 mx-auto">
													<?= isset($summary['half_days']) ? $summary['half_days'] : 0 ?>
												</span>
												<p class="fs-14">Half<br> Days</p>
											</div>
										</div>
										<div class="col-lg-2 col-md-3 col-sm-4 text-center">
											<div>
												<span class="d-flex align-items-center justify-content-center avatar avatar-xl bg-cyan-transparent text-cyan fw-bold fs-20 mb-2 mx-auto">
													<?= isset($summary['late_instances']) ? $summary['late_instances'] : 0 ?>
												</span>
												<p class="fs-14">Late <br>Days</p>
											</div>
										</div>
										<div class="col-lg-2 col-md-3 col-sm-4 text-center">
											<div>
												<span class="d-flex align-items-center justify-content-center avatar avatar-xl bg-success-transparent text-success fw-bold fs-20 mb-2 mx-auto">
													<?= isset($total_leave_days) ? $total_leave_days : 0 ?>  
												</span>
												<p class="fs-14">Leaves <br> Taken</p>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
<h5 class="border-bottom pb-3 mb-3">Weekly Attendance Overview</h5>
<canvas id="weeklyHoursChart" height="100"></canvas>
<canvas id="weeklyStatusChart" height="100" class="mt-4"></canvas>
					</div>
					<!-- /product list -->
					<div class="card">
						<div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
							
							<h3>Latest Attendance Records</h3>
						</div>
						
						<div class="card-body p-0">
							
							<div class="table-responsive">
								<table class="table">
									<thead class="thead-light">
										<tr>
											<th>Date</th>
											<th>Status</th>
											<th>Clock In</th>
											<th>Clock Out</th>
											<th>Production Time</th>
										</tr>
									</thead>
									<tbody>
										<?php if (!empty($latest_attendance)): ?>
											<?php foreach ($latest_attendance as $record): ?>
												<tr>
													<td><?= $record['date'] ?></td>
													<td>
														<?php
															$status = $record['status'];
															$badgeColor = ($status === 'Present') ? 'success' : (($status === 'Absent') ? 'danger' : 'warning');
														?>
														<span class="badge badge-<?= $badgeColor ?> d-inline-flex align-items-center badge-xs">
															<i class="ti ti-point-filled me-1"></i> <?= $status ?>
														</span>
													</td>
													<td><?= $record['clockin'] ?></td>
													<td><?= $record['clockout'] ?></td>
													<td><?= $record['total_duration'] ?></td>
												</tr>
											<?php endforeach; ?>
										<?php else: ?>
											<tr>
												<td colspan="5" class="text-center">No attendance record found.</td>
											</tr>
										<?php endif; ?>
									</tbody>
								</table>
								<div class="mt-3 mb-3">
									<center>
										<a href="attendance">
											<button class="btn btn-primary">View Details</button>
										</a>
									</center>
								</div>
							</div>



						</div>
					</div>
					<!-- /product list overview -->

				</div>
				  <?php $this->load->view('layout/footer');?>
			</div>
        </div>
		<!-- /Main Wrapper -->
		<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const weeklyHoursLabels = <?= json_encode(array_column($weekly_hours ?? [], 'date')) ?>;
    const weeklyHoursData = <?= json_encode(array_column($weekly_hours ?? [], 'hours_worked')) ?>;

    const statusLabels = <?= json_encode(array_column($weekly_status ?? [], 'status')) ?>;
    const statusData = <?= json_encode(array_column($weekly_status ?? [], 'count')) ?>;

    new Chart(document.getElementById('weeklyHoursChart'), {
        type: 'bar',
        data: {
            labels: weeklyHoursLabels,
            datasets: [{
                label: 'Hours Worked',
                data: weeklyHoursData,
                backgroundColor: 'rgba(54, 162, 235, 0.6)'
            }]
        }
    });

    new Chart(document.getElementById('weeklyStatusChart'), {
        type: 'pie',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusData,
                backgroundColor: ['#28a745', '#dc3545', '#ffc107']
            }]
        }
    });
</script>

		<!-- jQuery -->
        <script src="assets/js/jquery-3.7.1.min.js" type="dd4f0ce72434fe5df1b87bed-text/javascript"></script>
		
		<!-- Bootstrap Core JSfefef -->
        <script src="assets/js/bootstrap.bundle.min.js" type="dd4f0ce72434fe5df1b87bed-text/javascript"></script>

        <!-- Feather Icon JS -->
		<script src="assets/js/feather.min.js" type="dd4f0ce72434fe5df1b87bed-text/javascript"></script>

		<!-- Slimscroll JS -->
		<script src="assets/js/jquery.slimscroll.min.js" type="dd4f0ce72434fe5df1b87bed-text/javascript"></script>

		<!-- Datatable JS -->
		<script src="assets/js/jquery.dataTables.min.js" type="dd4f0ce72434fe5df1b87bed-text/javascript"></script>
		<script src="assets/js/dataTables.bootstrap5.min.js" type="dd4f0ce72434fe5df1b87bed-text/javascript"></script>

		<!-- Color Picker JS -->
		<script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js" type="dd4f0ce72434fe5df1b87bed-text/javascript"></script>

		<!-- Custom JS -->
		<script src="assets/js/theme-colorpicker.js" type="dd4f0ce72434fe5df1b87bed-text/javascript"></script>
		<script src="assets/js/script.js" type="dd4f0ce72434fe5df1b87bed-text/javascript"></script>
		
    <script src="<?= base_url('cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')?>" data-cf-settings="dd4f0ce72434fe5df1b87bed-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"9638f61549d517d7","version":"2025.7.0","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}' crossorigin="anonymous"></script>
</body>

</html>