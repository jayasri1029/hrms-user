<!DOCTYPE html>
<html lang="en">


<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Upload and manage your personal and official documents securely. Easily track, view, and organize your files in one place.">
    <meta name="keywords"
        content="Upload and manage your personal and official documents securely. Easily track, view, and organize your files in one place.">
    <meta name="author" content="BSIT Software Services PVT LTD">
    <meta name="robots" content="index, follow">
    <title>Documents</title>

    <!-- <script src="assets/js/theme-script.js" type="284e1bb6386637fda9641032-text/javascript"></script> -->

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

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">

    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">

    <!-- Datatable CSS -->
    <link rel="stylesheet" href="assets/css/dataTables.bootstrap5.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <!-- Color Picker Css -->
    <link rel="stylesheet" href="assets/plugins/%40simonwep/pickr/themes/nano.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
    .icon-btns:hover {

        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);

    }

    /* .btns:hover {
        background-color: #FE9F43;
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);

    } */

    .red:hover {
        background-color: #cf0a1e;
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);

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
        <?php $this->load->view('layout/sidebar');?>
        <!-- /Two Col Sidebar -->

        <div class="page-wrapper">
            <div class="content">

                <!-- product list -->
                <div class="card">
                    <div class="content">


                        <div class="container-fluid">

                            <div class="py-3 d-flex align-items-sm-center flex-sm-row ">
                                <div class="flex-grow-1">
                                    <h4 class="fs-18 fw-semibold m-0">Upload Documents</h4>
                                </div>



                                <div class="text-end">
                                    <ol class="breadcrumb m-0 py-0">

                                    </ol>
                                </div>
                            </div>
                            <div id="actionAlert" class="alert d-none alert-dismissible fade show" role="alert">
                                <span id="alertMessage"></span>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i
                                        class="fa-solid fa-xmark"></i></button>
                            </div>
                            <!-- Delete Confirmation Modal -->


                            <!-- Add Bootstrap and Font Awesome via CDN in <head> -->


                            <style>
                            .upload-box {
                                text-align: center;
                                padding: 20px;
                                border: 2px dashed #ccc;
                                border-radius: 10px;
                                margin-top: 30px;
                            }

                            .browse-btn {
                                display: inline-block;
                                margin-top: 10px;
                                cursor: pointer;
                                background: #FE9F43;
                                color: white !important;
                                padding: 10px 20px;
                                border-radius: 5px;
                            }

                            #file-name {
                                margin-top: 10px;
                                font-weight: bold;
                            }
                            </style>

                            <div class="container">
                                <div class="row justify-content-center">
                                    <div class="col-12">
                                        <form id="uploadForm" enctype="multipart/form-data">
                                            <div class="upload-box" id="drop-area">
                                                <div class="icon">
                                                    <i class="fas fa-cloud-upload-alt fa-3x"></i>
                                                </div>
                                                <p>Drag and drop file here</p>
                                                <p>- or -</p>
                                                <label class="browse-btn btns" id="browseLabel">
                                                    <i class="fas fa-folder-open me-2"></i>
                                                    <span id="btnText" style='color:white;font-weight:40px;'>Browse
                                                        files</span>
                                                </label>
                                                <input type="file" id="fileInput" name="file[]" style="display: none;"
                                                    accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.txt"
                                                    multiple />

                                                <div id="file-name"></div>
                                                <small>Supported formats: JPG, PNG, PDF, DOCX, XLS, XLSX, TXT
                                                </small><br>
                                                <button type="button" id="saveBtn" class="btn btn-primary mt-2 btns"
                                                    style="display: none;">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>


                            <!-- Documents list -->
                            <div class="container mt-4">
                                <h4 class="mb-3">Documents</h4>
                                <div id="document-list" class="row g-3">
                                    <!-- JS-rendered cards go here -->
                                </div>
                                <nav class="mt-4">
                                    <ul id="pagination" class="pagination justify-content-center"></ul>
                                </nav>
                            </div>

                            <script>
                            const fileInput = document.getElementById('fileInput');
                            const btnText = document.getElementById('btnText');
                            const fileNameDisplay = document.getElementById('file-name');
                            const saveBtn = document.getElementById('saveBtn');
                            const browseLabel = document.getElementById('browseLabel');
                            const dropArea = document.getElementById('drop-area');
                            const documentList = document.getElementById('document-list');
                            const pagination = document.getElementById('pagination');

                            let selectedFiles = [];
                            let documents = [];
                            let currentPage = 1;
                            const itemsPerPage = 9;

                            const iconMap = {
                                pdf: "fa-file-pdf text-danger",
                                docx: "fa-file-word text-primary",
                                doc: "fa-file-word text-primary",
                                xlsx: "fa-file-excel text-success",
                                xls: "fa-file-excel text-success",
                                txt: "fa-file-alt text-info",
                                png: "fa-file-image text-warning",
                                jpg: "fa-file-image text-warning",
                                jpeg: "fa-file-image text-warning",
                                zip: "fa-file-archive text-muted",
                                rar: "fa-file-archive text-muted",
                                default: "fa-file text-secondary"
                            };

                            // Trigger input click
                            browseLabel.addEventListener('click', () => fileInput.click());

                            // File select handler
                            fileInput.addEventListener('change', () => {
                                selectedFiles = Array.from(fileInput.files);
                                if (selectedFiles.length) {
                                    fileNameDisplay.textContent = selectedFiles.map(f => f.name).join(", ");
                                    btnText.textContent = "Files Selected";
                                    saveBtn.style.display = "inline-block";
                                }
                            });

                            // File upload


                            saveBtn.addEventListener('click', () => {
                                if (!selectedFiles.length) return;

                                const formData = new FormData();

                                // Append each selected file
                                selectedFiles.forEach(file => {
                                    formData.append('file[]', file); // array input
                                });

                                fetch("<?= base_url('Document/upload') ?>", {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(async res => {
                                        const contentType = res.headers.get('content-type');
                                        if (!res.ok) throw new Error(`HTTP error ${res.status}`);
                                        if (!contentType || !contentType.includes('application/json')) {
                                            const text = await res.text(); // helpful for debugging
                                            throw new Error("Non-JSON response:\n" + text);
                                        }
                                        return res.json();
                                    })
                                    .then(data => {
                                        console.log(data);
                                        let successCount = 0;
                                        let errorMessages = [];

                                        data.forEach(result => {
                                            if (result.status === 'success') {
                                                successCount++;
                                            } else {
                                                errorMessages.push(
                                                    `${result.file}: ${result.message}`);
                                            }
                                        });

                                        if (successCount > 0) {
                                            fileInput.value = '';
                                            fileNameDisplay.textContent = "Upload successful.";
                                            btnText.textContent = "Browse files";
                                            saveBtn.style.display = "none";
                                            selectedFiles = [];

                                            fetchDocuments();
                                        }

                                        if (errorMessages.length) {
                                            alert("Some files failed to upload:\n" + errorMessages.join(
                                                "\n"));
                                        }
                                    })
                                    .catch(err => {
                                        console.error("Upload error:", err);
                                        alert("An error occurred while uploading files.");
                                    });
                            });





                            // Drag & Drop
                            dropArea.addEventListener('dragover', e => {
                                e.preventDefault();
                                dropArea.classList.add("border-primary");
                            });
                            dropArea.addEventListener('dragleave', e => {
                                e.preventDefault();
                                dropArea.classList.remove("border-primary");
                            });
                            dropArea.addEventListener('drop', e => {
                                e.preventDefault();
                                dropArea.classList.remove("border-primary");
                                if (e.dataTransfer.files.length) {
                                    fileInput.files = e.dataTransfer.files;
                                    fileInput.dispatchEvent(new Event('change'));
                                }
                            });

                            // Fetch and display documents
                            function fetchDocuments() {
                                fetch("<?= base_url('Document/list') ?>")
                                    .then(res => res.json())
                                    .then(data => {
                                        documents = data || [];
                                        currentPage = 1;
                                        renderDocuments();
                                    });
                            }

                            function renderDocuments() {
                                documentList.innerHTML = '';
                                const start = (currentPage - 1) * itemsPerPage;
                                const end = start + itemsPerPage;
                                const items = documents.slice(start, end);

                                items.forEach(doc => {
                                    const col = document.createElement('div');
                                    col.className = "col-md-6 col-lg-4";

                                    const ext = doc.filename.split('.').pop().toLowerCase();
                                    const icon = iconMap[ext] || iconMap.default;

                                    // Shorten file name display
                                    const fileParts = doc.filename.split('.');
                                    const baseName = fileParts.slice(0, -1).join('.') || '';
                                    const shortBase = baseName.length > 10 ? baseName.slice(0, 10) + '...' :
                                        baseName;
                                    const displayName = shortBase + '.' + ext;

                                    col.innerHTML = `
      <div class="card shadow-sm border-0 mb-3">
    <div class="card-body d-flex justify-content-between align-items-start  flex-sm-row">
        <div class="d-flex align-items-start mb-2 mb-sm-0">
            <!-- Document icon -->
            <div class="d-flex flex-column justify-content-between me-3" style="min-height: 100%;">
                <i class="fas ${icon} fs-2 text-primary icon-btns"></i>
            </div>

            <!-- File info and status -->
            <div class="d-flex flex-column justify-content-between">
                <span class="fw-semibold d-block" title="${doc.filename}">${displayName}</span>

                <!-- Status aligned to bottom of icon -->
                <div class="d-flex align-items-center mt-3">
                    <span class="fw-bold me-2">Status:</span>
                    <i class="me-1 ${
                        doc.status === 'Approved' ? 'fas fa-check-circle text-success' :
                        doc.status === 'Pending' ? 'fas fa-hourglass-half text-warning' :
                        doc.status === 'Rejected' ? 'fas fa-times-circle text-danger' :
                        'fas fa-info-circle text-secondary btns'
                    }"></i>
                    <small class="fw-semibold ${
                        doc.status === 'Approved' ? 'text-success' :
                        doc.status === 'Pending' ? 'text-warning' :
                        doc.status === 'Rejected' ? 'text-danger' :
                        'text-muted'
                    }">${doc.status}</small>
                </div>
            </div>
        </div>

        <!-- Action buttons -->
        <div class="mt-2 mt-sm-0 d-flex">
            <a class="btn btn-sm btn-outline-primary me-1 btns" title="Open" target="_blank"
               href="<?= base_url('assets/docs/') ?>${doc.filename}">
                <i class="fas fa-eye"></i>
            </a>
            <button class="btn btn-sm btn-outline-danger red" title="Delete"
                    onclick="confirmDelete('${doc.filename}')">
                <i class="fas fa-trash-alt"></i>
            </button>
        </div>
    </div>
</div>




        `;

                                    documentList.appendChild(col);
                                });

                                renderPagination();

                            }



                            function renderPagination() {
                                const totalPages = Math.ceil(documents.length / itemsPerPage);
                                pagination.innerHTML = '';
                                if (totalPages <= 1) return;

                                for (let i = 1; i <= totalPages; i++) {
                                    const li = document.createElement('li');
                                    li.className = `page-item ${i === currentPage ? 'active' : ''}`;
                                    li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
                                    li.addEventListener('click', e => {
                                        e.preventDefault();
                                        currentPage = i;
                                        renderDocuments();
                                    });
                                    pagination.appendChild(li);
                                }
                            }

                            function showAlert(message, type = 'danger') {
                                const alertDiv = document.getElementById('errorAlert');
                                const messageSpan = document.getElementById('errorMessage');

                                alertDiv.classList.remove('d-none', 'alert-danger', 'alert-success');
                                alertDiv.classList.add(`alert-${type}`);
                                messageSpan.textContent = message;
                            }

                            let fileToDelete = '';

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

                            function confirmDelete(fileName) {
                                fileToDelete = fileName;

                                const deleteModal = new bootstrap.Modal(document.getElementById('delete-modal'));
                                deleteModal.show();
                            }

                            function confirmDeleteLeaveType() {
                                $('#delete-modal').modal('hide');

                                fetch("<?= base_url('Document/delete') ?>", {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json'
                                        },
                                        body: JSON.stringify({
                                            file_name: fileToDelete
                                        })
                                    })
                                    .then(res => res.json())
                                    .then(data => {


                                        if (data.status === 'success') {

                                            showAlert("File deleted successfully.", 'success');
                                            fetchDocuments();
                                        } else {
                                            showAlert("Delete failed: " + data.message, 'danger');
                                        }
                                    })
                                    .catch(err => {
                                        console.error(err);
                                        showAlert("Error occurred while deleting.", 'danger');
                                    });
                            }

                            // On modal delete button click






                            // Initial load
                            fetchDocuments();
                            </script>




                        </div>

                    </div>
                </div>
                <!-- /product list -->

            </div>
            <?php $this->load->view('layout/footer');?>
        </div>
    </div>
    <!-- /Main Wrapper -->

    <!-- Add Testimonial -->
    <div class="modal fade" id="delete-modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="page-wrapper-new p-0">
                    <div class="content p-5 px-3 text-center">
                        <span class="rounded-circle d-inline-flex p-2 bg-danger-transparent mb-2"><i
                                class="ti ti-trash fs-24 text-danger"></i></span>
                        <h4 class="fs-20 text-gray-9 fw-bold mb-2 mt-1">Delete Leave Type</h4>
                        <p class="text-gray-6 mb-0 fs-16">Are you sure you want to delete leave
                            type?</p>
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
    <!-- /delete modal -->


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
    <script src="assets/js/jquery.dataTables.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>
    <script src="assets/js/dataTables.bootstrap5.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>

    <!-- Datetimepicker JS -->
    <script src="assets/js/moment.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js" type="284e1bb6386637fda9641032-text/javascript"></script>

    <!-- Color Picker JS -->
    <script src="assets/plugins/%40simonwep/pickr/pickr.es5.min.js" type="284e1bb6386637fda9641032-text/javascript">
    </script>

    <!-- Custom JS -->
    <script src="assets/js/theme-colorpicker.js" type="284e1bb6386637fda9641032-text/javascript"></script>
    <script src="assets/js/script.js" type="284e1bb6386637fda9641032-text/javascript"></script>


    <script src="<?= base_url('cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')?>"
        data-cf-settings="284e1bb6386637fda9641032-|49" defer></script>
    <script defer
        src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"rayId":"9638f63d2eed17d7","version":"2025.7.0","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}'
        crossorigin="anonymous"></script>
</body>


</html>