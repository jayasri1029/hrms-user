<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode">


<head>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Track your daily attendance, view present, absent, leave, and holiday records in a detailed attendance calendar." >
	<meta name="keywords" content="Track your daily attendance, view present, absent, leave, and holiday records in a detailed attendance calendar." >
	<meta name="author" content="BSIT Software Services PVT LTD">
	<meta name="robots" content="index, follow">
	<title>Attendance Summary</title>

	<!-- <script src="assets/js/theme-script.js" type="ac86cc5cc085532002897def-text/javascript"></script>	 -->

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

	<!-- Apple Touch Icon -->
	<link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">

	<!-- Datetimepicker CSyyS -->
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

	<!-- Color Picker Css-->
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


    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js">
    </script>

    <!-- Bootstrap Datepicker CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css"
        rel="stylesheet" />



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
                            <h4 class="fs-18 fw-semibold m-0">Attendance Summary</h4>
                            <!-- <span>Dashboard-Attendance-Attendance Summary</span> -->
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card overflow-hidden">
                                <!-- Card Header -->
                                <div
                                    class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                                    <!-- Legends -->
                                    <div class="d-flex flex-wrap gap-3 mb-2 mb-md-0">
                                        <h6 class="card-title mb-0 tab-button"><i
                                                class="fa-solid fa-check text-success"></i> Present</h6>
                                        <h6 class="card-title mb-0 tab-button"><i
                                                class="fa-solid fa-star-half-stroke text-warning"></i> Half Days</h6>
                                        <h6 class="card-title mb-0 tab-button"><i
                                                class="fa-solid fa-xmark text-danger"></i> Absent</h6>
                                        <h6 class="card-title mb-0 tab-button"><i
                                                class="fa-solid fa-car text-danger"></i> On Leave</h6>
                                        <h6 class="card-title mb-0 tab-button"><i
                                                class="fa-solid fa-calendar text-success"></i> Holiday</h6>
                                        <h6 class="card-title mb-0 tab-button"><i
                                                class="fa-solid fa-ban text-secondary"></i> Not Joined</h6>
                                    </div>

                                    <!-- Year Filter -->
                                    <form method="get" action="<?= base_url('attendancesummary') ?>"
                                        class="d-flex align-items-center gap-2">
                                        <label for="yearOnly" class="mb-0">Select Year:</label>
                                        <input type="text" class="form-control form-control-sm me-3" id="yearOnly"
                                            name="year" value="<?= isset($_GET['year']) ? $_GET['year'] : date('Y') ?>"
                                            readonly style="max-width: 100px;">
                                        <button type="submit" class="btn btn-primary btn-sm me-3">Go</button>
                                    </form>
                                </div>

                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <h5 class="mb-3">Attendance Summary for Year <?= $selected_year ?></h5>
                                        <table class="table table-bordered table-sm text-center align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Month</th>
                                                    <?php for ($d = 1; $d <= 31; $d++): ?>
                                                    <th><?= $d ?></th>
                                                    <?php endfor; ?>
                                                    <th>Total Present / Working Days</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $currentYear = (int) date('Y');
                                                    $today = strtotime(date('Y-m-d'));

                                                    // Use today if no joining date available
                                                    $joiningDate = (!empty($joining_date))
                                                    ? strtotime($joining_date)
                                                    : strtotime(date('Y-m-d'));

                                                    foreach ($attendance_yearly as $index => $month_data): 
                                                                   $monthIndex = $index + 1;
                                                ?>
                                                <tr>
                                                    <td class="fw-bold"><?= $month_data['month'] ?></td>
                                                    <?php for ($day = 1; $day <= 31; $day++): 
                                                            if ($day <= $month_data['days_in_month']) {
                                                                    $currentDateTimestamp = strtotime("$selected_year-$monthIndex-$day");
                                                                    $isFutureDate = $currentDateTimestamp > $today;
                                                                    $isBeforeJoining = $currentDateTimestamp < $joiningDate;

                                                                    $dayData = $month_data['log'][$day] ?? null;
                                                                    $status = $dayData['status'] ?? '';
                                                                    $title = $dayData['name'] ?? '';

                                                                    // ✅ SKIP if BEFORE joining
                                                                    if ($isBeforeJoining) {
                                                                                echo "<td></td>";
                                                                                continue;
                                                                    }

                                                                    // ✅ For future dates (skip unless it's a defined Holiday)
                                                                    if ($isFutureDate && $status !== 'holiday') {
                                                                                  $status = 'default';
                                                                                  $title = '';
                                                                    }

                                                                    // STATUS classes
                                                                    switch (strtolower(trim($status))) {
                                                                            case 'present': $class = 'present'; break;
                                                                            case 'half': $class = 'half-day'; break;
                                                                            case 'absent': $class = 'absent'; break;
                                                                            case 'leave': $class = 'leave'; break;
                                                                            case 'holiday': $class = 'holiday'; break;
                                                                            case 'disabled': $class = 'disabled'; break;
                                                                            case '_': $class = 'no-record'; break;
                                                                            default: $class = 'no-record';
                                                                    }
                                                                    } else {
                                                                        $status = 'disabled';
                                                                        $title = '';
                                                                        $class = 'disabled';
                                                                    }
                                                                    ?>
                                                    <td class="<?= $class ?>" title="<?= htmlspecialchars($title) ?>">
                                                        <?php 
                                                               switch ($status) {
                                                                       case 'present': echo '<i class="fa-solid fa-check text-success"></i>'; break;
                                                                       case 'half': echo '<i class="fa-solid fa-star-half-stroke text-warning"></i>'; break;
                                                                       case 'absent': echo '<i class="fa-solid fa-xmark text-danger"></i>'; break;
                                                                       case 'leave': echo '<i class="fa-solid fa-car text-danger"></i>'; break;
                                                                       case 'holiday': echo '<i class="fa-solid fa-calendar text-success"></i>'; break;
                                                                       case 'no-record': echo '_'; break;
                                                                       case 'default': echo '_'; break;
                                                                }
                                                        ?>
                                                    </td>
                                                    <?php endfor; ?>


                                                    <td>
                                                        <?php 
                                                               $isFutureMonth = ($selected_year > $currentYear) || 
                                                                ($selected_year == $currentYear && $monthIndex > date('n'));
                                                               if (!$isFutureMonth) {
                                                                       echo ($month_data['present_count'] + ($month_data['half_day_count'] * 0.5))
                                                                        . ' / ' . $month_data['working_days'];
                                                                }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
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
	
	<script>
    $(function() {
        $('#daterange').daterangepicker({
            opens: 'left', // or 'left'
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear'
            },
            linkedCalendars: false, // ensures two calendars show
        });

        $('#daterange').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('YYYY-MM-DD') + ' to ' + picker.endDate.format(
                'YYYY-MM-DD'));
        });

        $('#daterange').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });
    });
    </script>
    <script>
    $(function() {
        $('#yearOnly').datepicker({
            format: "yyyy",
            viewMode: "years",
            minViewMode: "years",
            autoclose: true
        });
    });
    </script>
    <script>
    $(function() {
        $('#monthOnly').datepicker({
            format: "MM",
            viewMode: "months",
            minViewMode: "months",
            autoclose: true
        });
    });
    </script>

    <script>
    $(function() {
        $('#yearOnly').datepicker({
            format: "yyyy",
            viewMode: "years",
            minViewMode: "years",
            autoclose: true
        });
    });
    </script>


	
    

    

    
	
</body>


</html>
