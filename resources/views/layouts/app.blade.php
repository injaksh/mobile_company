
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Mobile Company')</title>

    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
        rel="stylesheet">

    <!-- Cairo Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --dark: #172554;
            --background: #f4f6f9;
            --text: #263445;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--background);
            color: var(--text);
            direction: rtl;
            text-align: right;
            margin: 0;
        }

        /* Navbar */
        .navbar {
            background: var(--dark);
            padding: 14px 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12);
        }

        .navbar-brand {
            font-size: 22px;
            font-weight: 800;
            color: #fff !important;
        }

        .navbar-nav {
            margin-right: auto !important;
            margin-left: 0 !important;
            gap: 8px;
        }

        .navbar .nav-link {
            color: #dbeafe !important;
            font-weight: 600;
            padding: 9px 16px !important;
            border-radius: 8px;
            transition: 0.3s;
        }

        .navbar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.12);
            color: #fff !important;
        }

        .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.4);
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* Main Content */
        .main-content {
            padding: 35px;
            min-height: calc(100vh - 70px);
        }

        /* Page Title */
        .page-title {
            font-size: 26px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 25px;
        }

        /* Cards */
        .custom-card {
            background: #fff;
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
            padding: 20px;
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            border-radius: 8px;
            font-weight: 600;
            padding: 9px 20px;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        /* Forms */
        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 10px 14px;
            text-align: right;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.12);
        }

        /* Tables */
        .table {
            vertical-align: middle;
            text-align: right;
        }

        .table thead th {
            background-color: #eff4ff;
            color: var(--dark);
            font-weight: 700;
            white-space: nowrap;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                padding: 20px 12px;
            }

            .navbar {
                padding: 12px 15px;
            }

            .navbar-nav {
                padding-top: 15px;
                gap: 3px;
            }

            .page-title {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">

            <a class="navbar-brand" href="/">
                Mobile Company
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="فتح القائمة">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">


                <ul class="navbar-nav me-auto">

                    @auth

                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">الرئيسية</a></li>

                        @if (auth()->user()->role === 'admin')

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('branches.index') }}">
                                    الفروع
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('departments.index') }}">
                                    الأقسام
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('jobs.index') }}">
                                    الوظائف
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('employees.index') }}">
                                    الموظفين
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('users.index') }}">
                                    المستخدمين
                                </a>
                            </li>

                        @endif

                        @if (in_array(auth()->user()->role, ['admin', 'salaryEditor']))

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('salary_months.index') }}">
                                    الرواتب
                                </a>
                            </li>

                        @endif

                        {{-- تسجيل الخروج --}}
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit" class="btn btn-outline-light me-2">
                                    تسجيل الخروج
                                </button>
                            </form>
                        </li>

                    @endauth

                </ul>


            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container-fluid main-content">

        @yield('content')

    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>
</html>
