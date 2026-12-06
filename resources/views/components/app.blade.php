
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">

    {{-- DataTables CSS --}}
    <link rel="stylesheet"
        href="https://cdn.datatables.net/v/bs5/dt-3.1.6/datatables.min.css">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Custom CSS --}}
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Background Navbar dan Header */
        .header-gradient {
            background: linear-gradient(
                135deg,
                #210F00,
                #3E130A,
                #7A0F1F,
                #A12042,
                #C15B7F
            );
        }

        /* Navbar timbul */
        .navbar-floating {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            margin: 12px 20px 0;
            padding: 8px 16px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.20);
        }

        .navbar-floating .navbar-brand {
            color: #ffffff;
            letter-spacing: 0.5px;
        }

        .navbar-floating .nav-link {
            color: rgba(255, 255, 255, 0.75);
            font-weight: 500;
            margin-left: 12px;
            transition: 0.3s;
        }

        .navbar-floating .nav-link:hover,
        .navbar-floating .nav-link.active {
            color: #ffffff;
        }

        @media (max-width: 991px) {
            .navbar-floating {
                margin: 10px 12px 0;
            }

            .navbar-floating .nav-link {
                margin-left: 0;
            }
        }

        /* ===================================
           DATATABLES DARK THEME
        =================================== */

        .dt-container {
            color: #adb5bd !important;
        }

        /* Label */
        .dt-container label {
            color: #adb5bd !important;
        }

        /* Kolom pencarian dan pilihan jumlah data */
        .dt-container .dt-search input,
        .dt-container .dt-length select {
            background-color: #343a40 !important;
            color: #ffffff !important;
            border: 1px solid #6c757d !important;
            border-radius: 6px;
        }

        .dt-container .dt-search input::placeholder {
            color: #adb5bd !important;
        }

        .dt-container .dt-search input:focus,
        .dt-container .dt-length select:focus {
            background-color: #343a40 !important;
            color: #ffffff !important;
            border-color: #C15B7F !important;
            box-shadow: 0 0 0 0.2rem rgba(193, 91, 127, 0.25) !important;
        }

        /* Informasi jumlah data */
        .dt-container .dt-info {
            color: #adb5bd !important;
        }

       /* ===================================
            PAGINATION DARK THEME
        =================================== */

        /* Semua tombol pagination */
        .dt-container .dt-paging .page-item .page-link {
            background-color: #343a40 !important;
            color: #ffffff !important;
            border: 1px solid #6c757d !important;
            box-shadow: none !important;
        }

        /* Halaman aktif */
        .dt-container .dt-paging .page-item.active .page-link {
            background-color: #6c757d !important;
            color: #ffffff !important;
            border-color: #6c757d !important;
        }

        /* Hover tombol */
        .dt-container .dt-paging .page-item:not(.active):not(.disabled) .page-link {
            color: #ffffff !important;
        }

        .dt-container .dt-paging .page-item:not(.active):not(.disabled) .page-link:hover {
            background-color: #495057 !important;
            color: #ffffff !important;
            border-color: #6c757d !important;
        }

        /* Tombol disabled */
        .dt-container .dt-paging .page-item.disabled .page-link {
            background-color: #343a40 !important;
            color: #ffffff !important;
            border-color: #6c757d !important;
            opacity: 0.7;
        }

        /* Fokus tombol pagination */
        .dt-container .dt-paging .page-link:focus {
            box-shadow: 0 0 0 0.2rem rgba(193, 91, 127, 0.25) !important;
        }

    </style>
</head>

<body class="bg-dark">

    {{-- Navbar dan Header dalam satu background --}}
    <div class="header-gradient text-white">

        {{-- Navbar --}}
        <nav class="navbar navbar-expand-lg navbar-dark navbar-floating">
            <div class="container-fluid">

                <a class="navbar-brand fw-bold" href="#">
                    Task Recording
                </a>

                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNavAltMarkup"
                    aria-controls="navbarNavAltMarkup"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav ms-auto">

                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">Home</a>

                        <a class="nav-link {{ request()->routeIs('taskrecording.*') ? 'active' : '' }}"
                            href="{{ route('taskrecording.index') }}">Task Recording</a>

                        <a class="nav-link {{ request()->routeIs('lecturers.*') ? 'active' : '' }}"
                            href="{{ route('lecturers.index') }}">Lecturers</a>

                        <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                            href="{{ route('courses.index') }}">Courses</a>

                    </div>
                </div>

            </div>
        </nav>

        {{-- Page Title --}}
        <div class="py-5 text-center">
            <h1 class="fw-bold">{{ $title }}</h1>

            <p class="mb-0 mt-2">
                Kelola dan pantau informasi mata kuliah beserta dosen pengampunya.
            </p>
        </div>

    </div>

    {{-- Main App --}}
    <div class="bg-dark">
        <div class="container my-5">
            {{ $slot }}
        </div>
    </div>

    {{-- Bootstrap JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    {{-- DataTables JavaScript --}}
    <script src="https://cdn.datatables.net/v/bs5/dt-3.1.6/datatables.min.js"></script>

    {{-- Inisialisasi DataTables --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const tables = [
                '#taskrecordingsTable',
                '#lecturersTable',
                '#coursesTable'
            ];

            tables.forEach(function (table) {

                const element = document.querySelector(table);

                if (element) {
                    new DataTable(element, {
                        pageLength: 10,
                        lengthMenu: [5, 10, 25, 50],

                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                searchable: false
                            }
                        ],

                        language: {
                            search: 'Cari:',
                            lengthMenu: 'Tampilkan _MENU_ data',
                            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                            infoEmpty: 'Tidak ada data',
                            zeroRecords: 'Data tidak ditemukan',

                            paginate: {
                                first: '«',
                                previous: 'Sebelumnya',
                                next: 'Berikutnya',
                                last: '»'
                            }
                        }
                    });
                }

            });

        });
    </script>

</body>
</html>
