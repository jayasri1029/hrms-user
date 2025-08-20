<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Access the complete list of official holidays, including national, regional, and company-specific leaves in the holiday calendar.">
    <meta name="keywords"
        content="Access the complete list of official holidays, including national, regional, and company-specific leaves in the holiday calendar.">
    <meta name="author" content="BSIT Software Services PVT LTD">
    <meta name="robots" content="index, follow">
    <title>Calendar</title>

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
    <!-- <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css" rel="stylesheet"> -->

    <style>
    .fc .fc-day-today {
        background-color: #FE9F43 !important;
        border: 2px solid #00bcd4 !important;
    }

    /* Weekend Styling */
    .fc .fc-day-sun {
        background-color: #ffe0e0;
    }

    .fc .fc-day-mon {
        background-color: #d6e4ff;
    }

    .fc .fc-day-tue {
        background-color: #d8fbd8;
    }

    .fc .fc-day-wed {
        background-color: #f9e4ff;
    }

    .fc .fc-day-thu {
        background-color: #e1ffe4;
    }

    .fc .fc-day-fri {
        background-color: #e0f0ff;
    }

    .fc .fc-day-sat {
        background-color: #fff5d1;
    }

    .fc-theme-standard td,
    .fc-theme-standard th {
        border: 5px solid #eaeaea;
    }

    .year-picker-container {
        position: relative;
    }

    .year-picker-popup {
        position: absolute;
        top: 100%;
        left: 0;
        background: white;
        border: 1px solid #ccc;
        z-index: 999;
        display: none;
        padding: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .year-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 8px;
        margin-top: 10px;
    }

    .year-item {
        padding: 6px 8px;
        text-align: center;
        cursor: pointer;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .year-item:hover {
        background-color: #f0f0f0;
    }

    .year-selected {
        background-color: #0d6efd;
        color: white;
    }

    .decade-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .decade-nav button {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 18px;
    }

    .fc-daygrid-event {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        border-radius: 10px !important;
        display: block !important;
        height: 100% !important;
        background: linear-gradient(135deg, #854b00ff, #ff5100ff) !important;
        color: #ffffff !important;
        font-weight: 500;
        white-space: normal !important;
        overflow-wrap: break-word;
        text-align: left;
        line-height: 1.4;
        animation: fadeSlideIn 0.5s ease-in-out;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .fc-daygrid-event:hover {
        background: linear-gradient(135deg, #003060, #0056b3) !important;
        transform: scale(1.02);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .fc-holiday-text {
        padding: 6px 10px;
        font-size: 14px;
        color: #ffffff !important;
    }

    .fc-holiday-text * {
        color: #ffffff !important;
    }

    .fc-daygrid-day-events {
        display: flex;
        flex-direction: column;
        justify-content: stretch;
        height: 100%;
    }

    @keyframes fadeSlideIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>
    <style>
    /* Ensure calendar takes full width */
    .app-calendar {
        width: 100%;
        overflow-x: auto;
    }

    /* Responsive height for calendar */
    #calendar {
        width: 100%;
        min-height: 500px;
    }

    @media (max-width: 768px) {
        #calendar {
            min-height: 400px;
        }
    }

    



    /* Current date (today) styling */
    .fc .fc-day-today {
        background-color:#FE9F43 !important;
        border: 2px solid #00bcd4 !important;
        font-weight: bold;
    }

    /* Make sure the day number is clearly visible */
    .fc .fc-day-today .fc-daygrid-day-number {
        color: white !important;
        text-shadow: 0 0 3px #000000;
    }

    /* ✅ Prevent separate scrollbars */
    .fc-scroller-harness,
    .fc-view-harness,
    .fc-scroller,
    .fc-daygrid-body,
    .fc-daygrid-body-natural {
        max-height: none !important;
        overflow: visible !important;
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
                    <div class="container-fluid">
                        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                            <div class="flex-grow-1">
                                <h4 class="fs-18 fw-semibold m-0">Calendar</h4>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="row m-3">
                                        <div class="col-md-3">
                                            <label for="monthPicker" class="form-label">Select Month</label>
                                            <select id="monthPicker" class="form-select">
                                                <option value="0">January</option>
                                                <option value="1">February</option>
                                                <option value="2">March</option>
                                                <option value="3">April</option>
                                                <option value="4">May</option>
                                                <option value="5">June</option>
                                                <option value="6">July</option>
                                                <option value="7">August</option>
                                                <option value="8">September</option>
                                                <option value="9">October</option>
                                                <option value="10">November</option>
                                                <option value="11">December</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="yearInput" class="form-label">Select Year</label>
                                            <input type="text" id="yearInput" class="form-control" value="2024">
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button id="goToDate" class="btn btn-primary w-100 mt-1">Go</button>
                                        </div>
                                    </div>
                                    <div class="card-body app-calendar">
                                        <div id="calendar"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->

    <!-- FullCalendar -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 'auto',
            contentHeight: 'auto', // <-- FIXED here
            eventContent: function(arg) {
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
            eventClick: function(info) {
                const holiday = info.event;
                const name = holiday.title.split('\n')[0];
                const desc = holiday.title.split('\n')[1] || '';
                const type = holiday.extendedProps.holiday_type || '';
                const start = new Date(holiday.start).toLocaleDateString();
                const end = holiday.end ? new Date(holiday.end).toLocaleDateString() : start;

                document.getElementById('modalHolidayName').textContent = name;
                document.getElementById('modalHolidayType').textContent = type;
                document.getElementById('modalHolidayDesc').textContent = desc;
                document.getElementById('modalHolidayDate').textContent = start === end ? start :
                    `${start} to ${end}`;

                const modal = new bootstrap.Modal(document.getElementById('holidayModal'));
                modal.show();
            }
        });

        calendar.render();


        // Extra safety on full window load
        window.addEventListener('load', function() {
            calendar.updateSize();
        });
        setTimeout(() => {
            calendar.updateSize();
        }, 200);

        // Resize listener
        window.addEventListener('resize', function() {
            calendar.updateSize();
        });

        // Optional: if using tabs/sidebar toggle
        $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function() {
            calendar.updateSize();
        });
        let lastWidth = window.innerWidth;
        window.addEventListener('resize', () => {
            const currentWidth = window.innerWidth;
            if (currentWidth > 768 && lastWidth <= 768) {
                setTimeout(() => {
                    calendar.updateSize();
                }, 200);
            }
            lastWidth = currentWidth;
        });

        const monthPicker = document.getElementById('monthPicker');
        const yearInput = document.getElementById('yearInput');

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

        document.getElementById('goToDate').addEventListener('click', function() {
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