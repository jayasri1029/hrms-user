<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Comprehensive payroll management theme with support for salaries and reports.">
    <meta name="keywords" content="Comprehensive payroll management theme with support for salaries and reports.">
    <meta name="author" content="BSIT Software Services PVT LTD">
    <meta name="robots" content="index, follow">
    <title>Payroll</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/img/favicon.png" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

    <!-- CSS Libraries -->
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

    <style>
    .year-item {
        padding: 5px 10px;
        cursor: pointer;
        border-radius: 4px;
        text-align: center;
        border: 1px solid #ccc;
    }

    .year-selected {
        background-color: #0d6efd;
        color: white;
        font-weight: bold;
    }

    .year-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        /* Three equal-width columns */
        gap: 10px;
    }

    .year-grid>div {
        width: 100%;
    }
    </style>


</head>

<body>

    <div id="global-loader">
        <div class="whirly-loader"></div>
    </div>
    <div class="main-wrapper">

        <!-- Header -->
        <?php $this->load->view('layout/header');?>
        <?php $this->load->view('layout/sidebar');?>

        <!-- Main Wrapper -->
        <div class="page-wrapper">
            <div class="content">
                <div class="page-header">
                    <div class="add-item d-flex">
                        <div class="page-title">
                            <h4>Employee Salary</h4>
                            <h6>Manage your employee salaries</h6>
                        </div>
                    </div>
                    <ul class="table-top-head">
                        <!-- <li>
                            <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img
                                    src="assets/img/icons/pdf.svg" alt="img"></a>
                        </li>
                        <li>
                            <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img
                                    src="assets/img/icons/excel.svg" alt="img"></a>
                        </li>
                        <li>
                            <a data-bs-toggle="tooltip" data-bs-placement="top" title="Print"><i data-feather="printer"
                                    class="feather-rotate-ccw"></i></a>
                        </li>
                        <li>
                            <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i
                                    class="ti ti-refresh"></i></a>
                        </li>
                        <li>
                            <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                                    class="ti ti-chevron-up"></i></a>
                        </li> -->
                    </ul>
                    <!-- <div class="page-btn">
                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-department"><i
                                class="ti ti-circle-plus me-1"></i>Add Payroll</a>
                    </div> -->
                </div>

                <!-- Salary Table -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between flex-wrap align-items-center">
                        <h3>Payroll</h3>
                        <div>
                            <div class="search-set">
                                <div class="search-input">
                                    <span class="btn-searchset"><i class="ti ti-search fs-14 feather-search"></i></span>
                                </div>
                            </div>
                        </div> <!-- Placeholder to keep space on the left -->

                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table datatable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Basic Salary</th>
                                        <th>HRA</th>
                                        <th>Travelling</th>
                                        <th>Medical</th>
                                        <th>Other</th>
                                        <th>PF</th>
                                        <th>ESI</th>
                                        <th>Deductions</th>
                                        <th>Net Pay</th>
                                        <th>Pay Period</th>
                                        <th>Payment Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($payrolls)): ?>
                                    <?php foreach ($payrolls as $row): ?>
                                    <tr>
                                        <td>₹ <?= number_format($row->Basic_Salary, 2) ?></td>
                                        <td>₹ <?= number_format($row->HRA, 2) ?></td>
                                        <td>₹ <?= number_format($row->Travelling_Allowance, 2) ?></td>
                                        <td>₹ <?= number_format($row->Medical_Allowance, 2) ?></td>
                                        <td>₹ <?= number_format($row->Other_Allowances, 2) ?></td>
                                        <td>₹ <?= number_format($row->PF, 2) ?></td>
                                        <td>₹ <?= number_format($row->ESI, 2) ?></td>
                                        <td>₹ <?= number_format($row->Deductions, 2) ?></td>
                                        <td>₹ <?= number_format($row->Net_Pay, 2) ?></td>
                                        <td><?= htmlspecialchars($row->Pay_Period) ?></td>
                                        <td><?= date('d M Y', strtotime($row->Payment_Date)) ?></td>
                                        <td>
                                            <!-- <a href="#" class="view-payroll" data-basic="<?= $row->Basic_Salary ?>"
                                                data-hra="<?= $row->HRA ?>"
                                                data-travel="<?= $row->Travelling_Allowance ?>"
                                                data-medical="<?= $row->Medical_Allowance ?>"
                                                data-other="<?= $row->Other_Allowances ?>" data-pf="<?= $row->PF ?>"
                                                data-esi="<?= $row->ESI ?>" data-deductions="<?= $row->Deductions ?>"
                                                data-net="<?= $row->Net_Pay ?>" data-period="<?= $row->Pay_Period ?>"
                                                data-date="<?= date('d M Y', strtotime($row->Payment_Date)) ?>">
                                                <i class="fas fa-eye me-2"></i>
                                            </a> -->
                                            <a href="<?= base_url('Welcome/payroll_pdf/' . $row->Payslip_ID) ?>"><i
                                                    class="fas fa-download"></i></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                  
                                    
                                    <?php endif; ?>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>


                <!-- Payroll Detail Modal -->
                <div class="modal fade" id="payrollDetailModal" tabindex="-1" aria-labelledby="payrollDetailModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="payrollDetailModalLabel">Payroll Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tbody id="modalPayrollDetails">
                                        <!-- Dynamic content goes here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <!-- Footer -->
                 <?php $this->load->view('layout/footer');?>
            </div>
        </div>
    
    <!-- Scripts -->
    <!-- <script src="assets/js/jquery-3.7.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.dataTables.min.js"></script>
    <script src="assets/js/dataTables.bootstrap5.min.js"></script>
    <script src="assets/js/feather.min.js"></script>
    <script src="assets/js/script.js"></script> -->


    <script>
    $(document).ready(function() {
        $('.view-payroll').on('click', function(e) {
            e.preventDefault();

            const payrollData = {
                'Basic Salary': $(this).data('basic'),
                'HRA': $(this).data('hra'),
                'Travelling Allowance': $(this).data('travel'),
                'Medical Allowance': $(this).data('medical'),
                'Other Allowances': $(this).data('other'),
                'PF': $(this).data('pf'),
                'ESI': $(this).data('esi'),
                'Deductions': $(this).data('deductions'),
                'Net Pay': $(this).data('net'),
                'Pay Period': $(this).data('period'),
                'Payment Date': $(this).data('date')
            };

            let modalBody = '';
            for (const [key, value] of Object.entries(payrollData)) {
                const isDateField = (key === 'Pay Period' || key === 'Payment Date');
                const displayValue = isDateField
                    ? value
                    : `₹ ${parseFloat(value).toFixed(2)}`;
                modalBody += `<tr><th>${key}</th><td>${displayValue}</td></tr>`;
            }

            $('#modalPayrollDetails').html(modalBody);
            const modal = new bootstrap.Modal(document.getElementById('payrollDetailModal'));
            modal.show();
        });
    });
</script>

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
		<script src="assets/js/jquery.dataTables.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>
		<script src="assets/js/dataTables.bootstrap5.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>
		
		<!-- Datetimepicker JS -->
		<script src="assets/js/moment.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>
		<script src="assets/js/bootstrap-datetimepicker.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>

		<!-- Color Picker JS -->
		<script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>

		<!-- Custom JS -->
		<script src="assets/js/theme-colorpicker.js" type="284e1bb6386637fda9641032-text/javascript"></script>
		<script src="assets/js/script.js" type="284e1bb6386637fda9641032-text/javascript"></script>

	
    <script src="<?= base_url('cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')?>" data-cf-settings="284e1bb6386637fda9641032-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"9638f63d2eed17d7","version":"2025.7.0","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}' crossorigin="anonymous"></script>

</body>

</html>