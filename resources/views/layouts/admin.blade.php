<head>
    <title>Admin - Dental Clinic</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



    <!-- ADMIN CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-12 col-md-3 col-lg-2 admin-sidebar d-none d-md-block">
            <h5>DASHBOARD</h5>
            <a href="/admin/appointments">Appointments</a>
            <a href="/admin/calendar">Doctor's Calendar</a>
            <a href="/">Visit Website</a>
            <a href="/logout">Logout</a>
        </div>

        <!-- MAIN CONTENT -->
            <div class="col-12 col-md-9 col-lg-10 admin-content">
            @yield('content')
        </div>

    </div>
</div>


