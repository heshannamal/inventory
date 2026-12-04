<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Encore Custome</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <!-- Extra details for Live View on GitHub Pages -->

    <script src="https://kit.fontawesome.com/4e5c8d5a83.js" crossorigin="anonymous"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"
        integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"
        integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>


    <!--Datepicker-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>


    {{-- PDf Plugins --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.4/jspdf.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.6.2/css/bootstrap.min.css">

    <!-- Bootstrap JS (Optional, if you need interactive components) -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.6.2/js/bootstrap.min.js"></script>

    <!-- Bootstrap JS (jQuery and Popper.js required for Bootstrap 4) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.6.2/js/bootstrap.min.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery (required by Bootstrap JS) -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <!-- Popper.js (required by Bootstrap JS) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome (IMPORTANT) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        .body_class {
            margin: unset;
            /* background-color: #F9F9F9; */
            background-color: rgba(241, 241, 241, 0.62);
        }

        body {
            font-family: "SF Pro Text", "Myriad Set Pro", "SF Pro Icons", "Apple Legacy Chevron", "Helvetica Neue", "Helvetica", "Arial", sans-serif;
        }

        .ml-auto {
            margin-left: auto;
            /* Push the element to the right */
        }

        .content-div {
            position: relative;
            /* top: -83px; */
            /* height: 600px; */
            height: 100%;
        }

        .component {
            color: var(--bs-gray-800);
            background-color: var(--bs-gray-100);
            border: 1px solid var(--bs-gray-200);
            border-radius: .25rem;
        }

        .component-header {
            color: var(--bs-purple);
        }

        /* =========================================
           POS SweetAlert2 Theme (matches POS UI)
        ========================================= */
        .swal2-container {
            z-index: 200000 !important;
            backdrop-filter: blur(3px);
        }

        .swal2-popup.pos-swal-popup {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #eceef2;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.24);
            padding: 26px 24px 24px;
            width: 420px;
            max-width: calc(100vw - 32px);
            font-family: "SF Pro Text", "Helvetica Neue", "Helvetica", "Arial", sans-serif;
            color: #1e293b;
        }

        .swal2-popup.pos-swal-popup .swal2-icon {
            margin: 4px auto 14px;
            transform: scale(0.86);
        }

        .swal2-popup.pos-swal-popup .swal2-icon.swal2-success {
            border-color: rgba(25, 135, 84, 0.28);
            color: #198754;
        }

        .swal2-popup.pos-swal-popup .swal2-icon.swal2-success [class^="swal2-success-line"] {
            background-color: #198754;
        }

        .swal2-popup.pos-swal-popup .swal2-icon.swal2-success .swal2-success-ring {
            border-color: rgba(25, 135, 84, 0.28);
        }

        .swal2-popup.pos-swal-popup .swal2-icon.swal2-error {
            border-color: rgba(179, 70, 70, 0.32);
            color: #b34646;
        }

        .swal2-popup.pos-swal-popup .swal2-icon.swal2-error [class^="swal2-x-mark-line"] {
            background-color: #b34646;
        }

        .swal2-popup.pos-swal-popup .swal2-icon.swal2-warning {
            border-color: #f59e0b;
            color: #d97706;
        }

        .swal2-popup.pos-swal-popup .swal2-icon.swal2-info {
            border-color: #cbd5e1;
            color: #212529;
        }

        .pos-swal-title {
            font-size: 18px !important;
            font-weight: 700 !important;
            color: #1e293b !important;
            padding: 0 !important;
            margin-bottom: 8px !important;
            line-height: 1.35 !important;
        }

        .pos-swal-text {
            font-size: 14px !important;
            color: #475569 !important;
            line-height: 1.55 !important;
            margin: 0 !important;
            padding: 0 4px !important;
        }

        .pos-swal-actions {
            margin-top: 22px !important;
            gap: 10px !important;
            width: 100%;
            justify-content: center;
        }

        .pos-swal-btn {
            border: none;
            border-radius: 10px;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
            min-width: 110px;
            outline: none;
        }

        .pos-swal-btn:active {
            transform: scale(0.98);
        }

        .pos-swal-btn-dark {
            background-color: #212529;
            color: #ffffff;
        }

        .pos-swal-btn-dark:hover {
            background-color: #111315;
            box-shadow: 0 6px 16px rgba(33, 37, 41, 0.22);
        }

        .pos-swal-btn-success {
            background-color: #198754;
            color: #ffffff;
        }

        .pos-swal-btn-success:hover {
            background-color: #157347;
            box-shadow: 0 6px 16px rgba(25, 135, 84, 0.24);
        }

        .pos-swal-btn-danger {
            background-color: #b34646;
            color: #ffffff;
        }

        .pos-swal-btn-danger:hover {
            background-color: #963636;
            box-shadow: 0 6px 16px rgba(179, 70, 70, 0.24);
        }

        .pos-swal-btn-cancel {
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .pos-swal-btn-cancel:hover {
            background-color: #e2e8f0;
            color: #0f172a;
        }

        .pos-swal-input {
            width: 100% !important;
            margin: 14px 0 0 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 9px !important;
            padding: 10px 12px !important;
            font-size: 14px !important;
            color: #0f172a !important;
            box-shadow: none !important;
            height: auto !important;
        }

        .pos-swal-input:focus {
            border-color: #212529 !important;
            box-shadow: 0 0 0 3px rgba(33, 37, 41, 0.12) !important;
        }

        .pos-swal-validation {
            background: #fef2f2 !important;
            color: #b91c1c !important;
            border: 1px solid #fecaca !important;
            border-radius: 8px !important;
            font-size: 13px !important;
            margin-top: 10px !important;
        }
    </style>

    <script>
        window.PosSwal = Swal.mixin({
            buttonsStyling: false,
            reverseButtons: true,
            backdrop: 'rgba(15, 23, 42, 0.62)',
            customClass: {
                container: 'pos-swal-container',
                popup: 'pos-swal-popup',
                title: 'pos-swal-title',
                htmlContainer: 'pos-swal-text',
                actions: 'pos-swal-actions',
                confirmButton: 'pos-swal-btn pos-swal-btn-dark',
                cancelButton: 'pos-swal-btn pos-swal-btn-cancel',
                input: 'pos-swal-input',
                validationMessage: 'pos-swal-validation'
            }
        });

        window.posAlert = function (icon, title, text, options) {
            const opts = options || {};
            const btnClassMap = {
                success: 'pos-swal-btn pos-swal-btn-success',
                error: 'pos-swal-btn pos-swal-btn-danger',
                warning: 'pos-swal-btn pos-swal-btn-dark',
                info: 'pos-swal-btn pos-swal-btn-dark',
                question: 'pos-swal-btn pos-swal-btn-dark'
            };

            const customClass = Object.assign({
                container: 'pos-swal-container',
                popup: 'pos-swal-popup',
                title: 'pos-swal-title',
                htmlContainer: 'pos-swal-text',
                actions: 'pos-swal-actions',
                confirmButton: btnClassMap[icon] || 'pos-swal-btn pos-swal-btn-dark',
                cancelButton: 'pos-swal-btn pos-swal-btn-cancel',
                input: 'pos-swal-input',
                validationMessage: 'pos-swal-validation'
            }, opts.customClass || {});

            return window.PosSwal.fire(Object.assign({
                icon: icon,
                title: title,
                text: text || '',
                confirmButtonText: 'OK'
            }, opts, { customClass: customClass }));
        };
    </script>
</head>

<body class="body_class" style=" background-size: cover;">

    @include('includes.encore_loading')

    {{-- @include('includes.encore_loading') --}}

    <div id="wrapper">


        @include('layouts.pos.navbar.sidebar')

    </div>

    @auth
        @include('layouts.pos.partials.daily_balance_modals')
    @endauth

    <script src="{{ asset('assets/js/customer_end/pace.min.js') }}"></script>

</body>

@if (session('success'))
    <script type="text/javascript">
        toastr.success('{{ session('success') }}', 'Success!');
    </script>
@endif

@if (session('error'))
    <script type="text/javascript">
        toastr.error('{{ session('error') }}', 'Error!');
    </script>
@endif

@if (session('warning'))
    <script type="text/javascript">
        toastr.warning('{{ session('warning') }}', 'Warning!');
    </script>
@endif

@if (session('info'))
    <script type="text/javascript">
        toastr.info('{{ session('info') }}', 'Info!');
    </script>
@endif

@if ($errors->any())
    @foreach ($errors->all() as $error)
        <script type="text/javascript">
            toastr.error("{{ $error }}");
        </script>
    @endforeach
@endif

</html>
