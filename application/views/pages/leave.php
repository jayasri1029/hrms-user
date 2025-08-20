<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Apply for leave quickly and easily. Submit your leave requests, track approval status." />
    <meta name="keywords"
        content="Apply for leave quickly and easily. Submit your leave requests, track approval status.">
    <meta name="author" content="Bsit">
    <meta name="robots" content="index, follow">
    <title>Leaves</title>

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

    <style>
    .jack:hover {

        transform: translateY(-5px);

        outline: none;

    }

    .tab-button {
        cursor: pointer;
        padding: 4px 8px;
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

    .tab-button[data-tab="pending"] {
        background-color: #ffc107;
        color: black;
        /* better contrast for yellow */
    }

    .tab-button[data-tab="present"] {
        background-color: #28a745;
    }

    .tab-button[data-tab="rejected"] {
        background-color: #fd7e14;
    }

    /* === Hover States (darker shades) === */
    .tab-button[data-tab="all"]:hover {
        background-color: #0056b3;
    }

    .tab-button[data-tab="pending"]:hover {
        background-color: #e0a800;
        color: black;
    }

    .tab-button[data-tab="present"]:hover {
        background-color: #1e7e34;
    }

    .tab-button[data-tab="rejected"]:hover {
        background-color: #e36b00;
    }

    /* === Active States with border-bottom highlight === */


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

    /* .ver:hover {
    transform: scale(1.05);
    background-color: #e0f0ff; /
    color: #000;
    z-index: 1;
    position: relative;
} */

    input[type='date']:focus {
        border: 2px solid #108dff !important;

        outline: none !important;

    }
    </style>
    <style>
    .form-select:focus {
        border: 2px solid #108dff !important;



        outline: none !important;
    }

    .button {
        display: inline-block;
        border-radius: 4px;
        /* background-color: #f4511e; */
        border: none;
        color: #FFFFFF;
        text-align: center;
        /* font-size: 28px; */
        /* padding: 10px; */
        /* width: 200px; */
        transition: all 0.5s;
        cursor: pointer;
        margin: 5px;
    }

    .button span {
        cursor: pointer;
        display: inline-block;
        position: relative;
        transition: 0.5s;
    }

    .button span:after {
        content: '\00bb';
        position: absolute;
        opacity: 0;
        top: 0;
        right: -20px;
        transition: 0.5s;
    }

    .button:hover span {
        padding-right: 15px;
    }

    .button:hover span:after {
        opacity: 1;
        right: 0;
    }

    .tab-button.active {
        border-color: #e60c0cff !important;


        color: white;
    }


    .tab-button[data-tab="all"].active {
        background-color: #0056b3;
    }

    .tab-button[data-tab="pending"].active {
        background-color: #e0a800;
        color: black;
    }

    .tab-button[data-tab="present"].active {
        background-color: #1e7e34;
    }

    .tab-button[data-tab="rejected"].active {
        background-color: #e36b00;
    }
    </style>
<style>
    

#pagination .page-item {
    margin: 0 4px;
}

#pagination .page-link {
    border: none;
    border-radius: 40px; /* Rounded pills */
    padding: 1px 8px;
    background-color: #f0f0f0;
    color: #333;
   
    transition: all 0.2s ease-in-out;
}

#pagination .page-link:hover {
    background-color: #fe9f43;
    color: white;
    text-decoration: none;
}

#pagination .page-item.active .page-link {
    background-color: #fe9f43;
    color: white;
   
    box-shadow: 0 0 6px rgba(0, 0, 0, 0.15);
}

</style>

</head>

<body>

    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <?php $this->load->view('layout/header');?>
        <?php $this->load->view('layout/sidebar');?>


        <div class="page-wrapper">
            <div class="content">
                <div class="page-header">
                    <div class="add-item d-flex">
                        <div class="page-title">
                            <h4>Leaves</h4>
                            <h6>Manage your Leaves</h6>
                        </div>
                    </div>

                    <!-- <div class="page-btn">
							<a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-leave">Apply Leave</a>
						</div> -->
                </div>
                <!-- /product list -->
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">


                        <!-- Leave Status Tabs -->
                        <ul class="nav nav-pills flex-wrap" id="leaveTabs">
                            <li class="nav-item me-2 mb-2">
                                <button class="btn  tab-button w-100 active" style="color:white;" data-status="all"
                                    data-tab="all">All</button>
                            </li>
                            <li class="nav-item me-2 mb-2">
                                <button class="btn  tab-button w-100" style="color:white;" data-status="Pending"
                                    data-tab="pending">Pending</button>
                            </li>
                            <li class="nav-item me-2 mb-2">
                                <button class="btn tab-button w-100" style="color:white;" data-status="Approved"
                                    data-tab="present">Approved</button>
                            </li>
                            <li class="nav-item me-2 mb-2">
                                <button class="btn tab-button w-100" style="color:white;" data-status="Rejected"
                                    data-tab="rejected">Rejected</button>
                            </li>
                        </ul>
                        <div class="search-set" style='display:none'>
                            <div class="search-input">
                                <span class="btn-searchset"><i class="ti ti-search fs-14 feather-search"></i></span>
                            </div>
                        </div>

                        <!-- Date Filter -->
                        <div class="d-flex flex-wrap align-items-end gap-1">
                            <!-- Year Dropdown -->
                            <div class="form-group me-2">
                                <select id="yearFilter" class="form-select">
                                    <option value="">Select Year</option>

                                </select>

                            </div>

                            <!-- Month Dropdown -->

                            <div class="form-group me-2">
                                <select id="monthFilter" class="form-select">
                                    <option value="">Select Month</option>
                                    <option value="01">January</option>
                                    <option value="02">February</option>
                                    <option value="03">March</option>
                                    <option value="04">April</option>
                                    <option value="05">May</option>
                                    <option value="06">June</option>
                                    <option value="07">July</option>
                                    <option value="08">August</option>
                                    <option value="09">September</option>
                                    <option value="10">October</option>
                                    <option value="11">November</option>
                                    <option value="12">December</option>
                                </select>
                            </div>

                            <!-- Filter Button -->

                            <div class="form-group">
                                <button class="btn btn-primary button" id="filterBtn"
                                    style="vertical-align:middle"><span>Filter</span></button>
                            </div>
                            <div class="form-group">

                                <button class="btn btn-secondary button" id="resetBtn"
                                    style="vertical-align:middle"><span>Reset</span></button>
                            </div>
                        </div>

                        <script>
                        const start = document.getElementById('startDateFilter');
                        start.addEventListener('click', () => {
                            start.focus();
                        });
                        const end = document.getElementById('endDateFilter');
                        end.addEventListener('click', () => {
                            end.focus();
                        })
                        </script>

                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table " id="leaveRequestsTable">
                                <thead class="thead-light">
                                    <tr>

                                        <th>Name</th>
                                        <th>From Date</th>
                                        <th>To Date</th>
                                        <th>Days</th>

                                        <th>Status</th>
                                         <th>Type of leave</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>


                        </div>
                         <nav class="m-4">
                            <ul id="pagination" class="pagination justify-content-end"></ul>
                        </nav>
                    </div>
                </div>
                <!-- /product list -->
            </div>
            <?php $this->load->view('layout/footer');?>

        </div>
    </div>
    <!-- /Main Wrapper -->

    <!-- Add Leave -->
    <div class="modal fade" id="add-leave">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Apply Leave</h4>
                    </div>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div id="formAlert" class="alert alert-dismissible fade d-none" role="alert">
                    <span id="formAlertMessage"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <form id="leaveForm" onsubmit="return validateLeaveForm()">
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Leave Type <span class="text-danger">*</span></label>

                                    <select class="select " id="leaveType" name="leave_type">
                                        <option value="">Select Leave Type</option>
                                        <?php foreach ($leave_types as $type): ?>
                                        <option value="<?= $type->leave_name ?>">
                                            <?= $type->leave_name ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">From <span class="text-danger"> *</span></label>
                                            <div class="input-addon-right position-relative">
                                                <input type="date" class="form-control " placeholder="dd/mm/yyyy"
                                                    id='startDate'>
                                                <!-- <span class="cus-icon"><i data-feather="calendar" class="feather-clock"></i></span> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">To <span class="text-danger"> *</span></label>
                                            <div class="input-addon-right position-relative">
                                                <input type="date" class="form-control" placeholder="dd/mm/yyyy"
                                                    id='endDate'>
                                                <!-- <span class="cus-icon"><i data-feather="calendar" class="feather-clock"> datetimepicker</i></span> -->
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="bg-light rounded p-3 pb-0">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label class="form-label">No of Days</label>
                                                <input type="text" class="form-control bg-light " id="totalDays"
                                                    readonly>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="summer-description-box mb-0">
                                    <label class="form-label">Reason</label>
                                    <div id="summernote2"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- view modal -->

    <div class="modal fade" id="leaveDetailsModal" tabindex="-1" aria-labelledby="leaveDetailsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded-3">
                <div class="modal-header">
                    <h5 class="modal-title" id="leaveDetailsModalLabel">Leave Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Leave Type:</strong> <span id="modalLeaveType"></span></p>
                    <p><strong>Start Date:</strong> <span id="modalStartDate"></span></p>
                    <p><strong>End Date:</strong> <span id="modalEndDate"></span></p>
                      <p><strong>Type of Leave:</strong> <span id="modalType"></span></p>
                    <p><strong>Reason:</strong></p>
                    <p id="modalReason" class="border p-2 rounded bg-light"></p>
                    <p><strong>Reject/Approve Reason:</strong></p>
                    <p id="modalRejectReason" class="border p-2 rounded bg-light"></p>
                    <p>Approved/Rejected: <strong><span id="modalStatus"></span></strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="delete-modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="page-wrapper-new p-0">
                    <div class="content p-5 px-3 text-center">
                        <span class="rounded-circle d-inline-flex p-2 bg-danger-transparent mb-2"><i
                                class="ti ti-trash fs-24 text-danger"></i></span>
                        <h4 class="fs-20 text-gray-9 fw-bold mb-2 mt-1">Delete Leave Type</h4>
                        <p class="text-gray-6 mb-0 fs-16">Are you sure you want to delete leave type?</p>
                        <input type='hidden' id='deleteid' />
                        <div class="modal-footer-btn mt-3 d-flex justify-content-center">
                            <button type="button" class="btn me-2 btn-secondary fs-13 fw-medium p-2 px-3 shadow-none"
                                data-bs-dismiss="modal">Cancel</button>

                            <button type="button" class="btn btn-submit fs-13 fw-medium p-2 px-3"
                                onclick="confirmDeleteLeaveType()">Yes Delete</button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script>
    function showFormAlert(message, type = 'danger') {
        const alertBox = document.getElementById('formAlert');
        const alertMessage = document.getElementById(
            'formAlertMessage');

        alertBox.classList.remove('d-none', 'alert-success',
            'alert-danger');
        alertBox.classList.add('alert-' + type, 'show');
        alertMessage.textContent = message;


    }

    function validateLeaveForm() {
        // Sync Summernote content
        document.getElementById('reason').value = $('#summernote2').summernote('code');

        const leaveType = document.getElementById('leaveType').value.trim();
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        const totalDays = document.getElementById('totalDays').value;
        const reason = document.getElementById('reason').value.trim();

        // Validate Leave Type
        if (leaveType === '') {
            showFormAlert("Please select a leave type.");
            return false;
        }

        // Validate Dates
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

        // Validate Reason
        if (reason.replace(/<[^>]*>/g, '').length < 5) {
            showFormAlert("Please provide a valid reason (at least 5 characters).");
            return false;
        }



        return false; // prevent form default submission
    }
    </script>
    <!-- /Add Leave -->
    <script>
    let leaveData = [];
    let currentPage = 1;
    const itemsPerPage = 10;

    // Load from backend
    function loadLeaves() {
        $.ajax({
            url: '<?= base_url("Leave/fetch_leaves") ?>',
            type: 'GET',
            dataType: 'json',
            success: function(data) {

                leaveData = data;
                const selectedYear = $('#yearFilter').val();
                const selectedMonth = $('#monthFilter').val();
                let s = 'all';

                renderTable(s, selectedYear, selectedMonth);
                renderPagination();
            }
        });
    }


    function renderTable(status = 'all', selectedYear = '', selectedMonth = '') {
        

        const tbody = $('#leaveRequestsTable tbody');
        tbody.empty();

        let filtered = (status === 'all') ? leaveData : leaveData.filter(l => l.Status === status);
          
        // Filter by selected year and month
        if (selectedYear || selectedMonth) {
            filtered = filtered.filter(l => {
                const leaveDate = new Date(l.Start_Date);
                const leaveYear = leaveDate.getFullYear().toString();
                const leaveMonth = String(leaveDate.getMonth() + 1).padStart(2, '0');
                return (!selectedYear || leaveYear === selectedYear) &&
                    (!selectedMonth || leaveMonth === selectedMonth);
            });
        }


         const start = (currentPage - 1) * itemsPerPage;
        const end = start + itemsPerPage;
        const pageData = filtered.slice(start, end);

        if (filtered.length === 0) {
            tbody.append(
                `<tr><td></td><td></td><td></td><td class="text-center">No leave requests found.</td><td></td><td></td><td></td></tr>`
                );
        }

        pageData.forEach(row => {
            const statusBadge = {
                'Pending': 'bg-warning-subtle text-warning',
                'Approved': 'bg-success-subtle text-success',
                'Rejected': 'bg-danger-subtle text-danger',
                'Cancelled': 'bg-danger-subtle text-danger'
            } [row.Status] || '';

            const cancelButton = row.Status === 'Pending' ? `
            <a class="btn btn-sm bg-danger-subtle jack" title="Cancel" onclick='cancelLeave(${row.Leave_ID})'>
             
				<i class="fa-solid fa-circle-xmark"  style='color:#f73643'></i>
            </a>` : '';
           let pendingCell = '';
if (row.Status === 'Pending') {
    pendingCell = `<td> <a class='btn btn-sm bg-warning-subtle text-warning' >Pending</a></td>`;
}else if (row.Status === 'Rejected') {
    pendingCell = `<td> <a class='btn btn-sm bg-success-subtle text-success' >Rejected</a></td>`;
}else{
     pendingCell = `<td><a class='btn btn-sm bg-success-subtle text-success' >${row.approve_status}</a></td>`;
}
            tbody.append(`
            <tr>
                <td>${row.Leave_Type}</td>
                <td>${row.Start_Date}</td>
                <td>${row.End_Date}</td>
				<td>${row.Total_Days}</td>
                <td><span class="badge ${statusBadge}">${row.Status}</span></td>
                ${pendingCell}
                
                <td>
                    <a class="btn btn-sm bg-info-subtle me-1 jack" title="View" onclick='viewLeave(${JSON.stringify(row)})'>
                      
						<i class="fa-solid fa-eye" style="color:#66d6f8ff"></i>
                    </a>
                    ${cancelButton}
                </td>
            </tr>
        `);
        });
      renderPagination(filtered);

    }
 function renderPagination(filteredData) {
        const totalPages = Math.ceil(filteredData.length / itemsPerPage);
        const pagination = $('#pagination');
        pagination.empty();

        if (totalPages === 0) return;

        // Show "Previous" button if not on first page
        if (currentPage > 1) {
            pagination.append(`
            <li class="page-item">
                <a class="page-link" href="#" data-page="${currentPage - 1}"><i class="fa-solid fa-angles-left fs-12"></i></a>
            </li>
        `);
        }

        let startPage = Math.max(1, currentPage - 1);
        let endPage = Math.min(totalPages, startPage + 2);

        // Adjust startPage if we are at the end
        if (endPage - startPage < 2) {
            startPage = Math.max(1, endPage - 2);
        }

        for (let i = startPage; i <= endPage; i++) {
            pagination.append(`
            <li class="page-item ${i === currentPage ? 'active' : ''}">
                <a class="page-link" href="#" data-page="${i}">${i}</a>
            </li>
        `);
        }

        // Show "Next" button if not on last page
        if (currentPage < totalPages) {
            pagination.append(`
            <li class="page-item">
                <a class="page-link " href="#" data-page="${currentPage + 1}"><i class="fa-solid fa-angles-right fs-12"></i></a>
            </li>
        `);
        }

    }
$(document).on('click', '.page-link', function (e) {
    e.preventDefault();

    const selectedPage = parseInt($(this).data('page'));
    if (isNaN(selectedPage)) return;

    currentPage = selectedPage;

    const status = $('#leaveTabs .tab-button.active').data('status') || 'all';
    const selectedYear = $('#yearFilter').val();
    const selectedMonth = $('#monthFilter').val();

    renderTable(status, selectedYear, selectedMonth);
});






    $('#leaveTabs button').on('click', function() {
        $('#leaveTabs button').removeClass('active');
        $(this).addClass('active');
         currentPage = 1;
        const selectedYear = $('#yearFilter').val();
        const selectedMonth = $('#monthFilter').val();
        renderTable($(this).data('status'), selectedYear, selectedMonth);
    });


    function viewLeave(row) {
        document.getElementById('modalLeaveType').textContent = row.Leave_Type;
        document.getElementById('modalStartDate').textContent = row.Start_Date;
        document.getElementById('modalEndDate').textContent = row.End_Date;
        document.getElementById('modalStatus').textContent = row.Status;
        if(row.Status === 'Pending'){
             document.getElementById('modalType').textContent = 'Pending';
              document.getElementById('modalRejectReason').textContent = 'Your Leave is Pending';
        }else if(row.Status === 'Rejected'){
             document.getElementById('modalType').textContent = 'Your Leave is Rejected';
              const rejectreason = row.rejection_reason && row.rejection_reason.trim() !== '' ? row
            .rejection_reason : 'No Reason Found';
        document.getElementById('modalRejectReason').textContent = rejectreason;
        }else{
             const type = row.approve_status && row.approve_status.trim() !== '' ? row.approve_status : 'Pending';
         document.getElementById('modalType').textContent = type;
          document.getElementById('modalRejectReason').textContent = 'Your Leave is Approved';

        }
        
        
        // Check if Reason is empty or null
        const reason = row.Reason && row.Reason.trim() !== '' ? row.Reason : 'No Reason Found';
        document.getElementById('modalReason').textContent = reason;
       

        const modal = new bootstrap.Modal(document.getElementById('leaveDetailsModal'));
        modal.show();
    }





    function showAlert(message, type = 'danger') {
        const alertDiv = document.getElementById('errorAlert');
        const messageSpan = document.getElementById('errorMessage');

        alertDiv.classList.remove('d-none', 'alert-danger', 'alert-success');
        alertDiv.classList.add(`alert-${type}`);
        messageSpan.textContent = message;
    }



    function showAlert(message, type = 'success') {
        const alertBox = document.getElementById('actionAlert');
        const alertMessage = document.getElementById('alertMessage');

        alertBox.className = `alert alert-${type} alert-dismissible fade show`;
        alertMessage.textContent = message;
        alertBox.classList.remove('d-none');

        // Auto-hide after 4 seconds
        setTimeout(() => {
            alertBox.classList.add('d-none');
        }, 4000);
    }



    // On modal delete button click
    $('#filterBtn').on('click', function() {
        currentPage = 1;
        const status = $('#leaveTabs .active').data('status');
        const selectedYear = $('#yearFilter').val();
        const selectedMonth = $('#monthFilter').val();
        renderTable(status, selectedYear, selectedMonth);
    });
    $('#resetBtn').on('click', function() {
        window.location.href = 'leave';
        // no filter
    });


    // Load on page ready
    $(document).ready(function() {
        loadLeaves();
    });
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    let deleteLeaveId = null;

    function cancelLeave(id) {
        const deleteId = document.getElementById('deleteid');
        deleteId.value = id;
        deleteLeaveId = id;
        const deleteModal = new bootstrap.Modal(document.getElementById('delete-modal'));
        deleteModal.show();
    }

    function confirmDeleteLeaveType() {

        console.log(deleteLeaveId);

        $.ajax({
            url: "<?= base_url('Leave/update_leave_status') ?>",
            method: "POST",
            contentType: "application/json",
            dataType: "json",
            data: JSON.stringify({
                leave_id: deleteLeaveId,

            }),
            success: function(response) {
                if (response.success) {
                    window.location.reload();

                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert(error);
            }
        });

    }
    </script>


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
    <script src="assets/plugins/summernote/summernote-bs4.min.js" type="39431346c469a83a74091afb-text/javascript">
    </script>

    <!-- Datetimepicker JS -->
    <script src="assets/js/moment.min.js" type="39431346c469a83a74091afb-text/javascript"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js" type="39431346c469a83a74091afb-text/javascript"></script>

    <!-- Select2 JS -->
    <script src="assets/plugins/select2/js/select2.min.js" type="39431346c469a83a74091afb-text/javascript"></script>

    <!-- Color Picker JS -->
    <script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js" type="39431346c469a83a74091afb-text/javascript">
    </script>

    <!-- Custom JS -->
    <script src="assets/js/theme-colorpicker.js" type="39431346c469a83a74091afb-text/javascript"></script>
    <script src="assets/js/script.js" type="39431346c469a83a74091afb-text/javascript"></script>


    <script src="<?= base_url('cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')?>"
        data-cf-settings="39431346c469a83a74091afb-|49" defer></script>
    <script defer
        src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"rayId":"9638f61a6e7a17d7","version":"2025.7.0","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}'
        crossorigin="anonymous"></script>
    <script>
    document.querySelectorAll('.tab-button').forEach(button => {
        button.addEventListener('click', () => {
            // Remove 'active' from all buttons
            document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));

            // Add 'active' to clicked button
            button.classList.add('active');

            // Bounce effect
            button.classList.remove('bounce');
            void button.offsetWidth; // Force reflow
            button.classList.add('bounce');

        });
    });


    $(document).ready(function() {
        const now = new Date();
        const currentYear = now.getFullYear();
        const currentMonth = String(now.getMonth() + 1).padStart(2, '0');
        const $yearFilter = $('#yearFilter');
        const startYear = currentYear - 5;
        const endYear = currentYear + 1;

        // Populate year dropdown (descending)
        for (let year = endYear; year >= startYear; year--) {
            $yearFilter.append(`<option value="${year}">${year}</option>`);
        }

        // Set default values
        $yearFilter.val(currentYear);
        $('#monthFilter').val(currentMonth);
    });
    </script>
</body>


</html>