<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dental Clinic</title>

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top"  style="background: rgba(35, 4, 46, 0.841);">
    <div class="container">
        <a class="navbar-brand" href="/"> CONTRERAS DENTAL CARE SERVICES    
        </a>

        <!-- <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon">
            </span>
        </button> -->

         <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>


        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto" style="font-family: 'Sitka Display', serif; text-transform:uppercase;">
                <li class="nav-item"><a href="/about" class="nav-link">About Us</a></li>
                <li class="nav-item"><a href="/services" class="nav-link">Services</a></li>
                <li class="nav-item"><a href="/pricelist" class="nav-link">Pricelist</a></li>
                <li class="nav-item"><a href="/contact" class="nav-link">Contact Us</a></li>
                <li class="nav-item"><a href="/contact" class="nav-link">BOOK NOW</a></li>
            </ul>
        </div>
    </div>    
</nav>



    <!-- PAGE CONTENT -->
    <main>
        @yield('content')
    </main>

<!-- Appointment Form -->
<!-- <section id="appointment" class="py-5">
    <div class="container">
        <h2 class="section-title text-center">
            Book Your Appointment Now
        </h2>
        <p class="text-center mb-4" style="font-family: 'Sitka Display', serif; font-size: 1.25rem; font-weight: 500;">
            Schedule your dental appointment with us today! Fill out the form below and our team will get back to you as soon as possible.
        </p>

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow">
                    <div class="card-body">

                    @if(session('success'))
                         <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                 @foreach ($errors->all() as $error)
                                     <li>{{ $error }}</li>
                                 @endforeach
                            </ul>
                        </div>
                    @endif

                        <form id="appointmentForm" method="POST" action="{{ route('appointment.store') }}">
                            @csrf

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Full Name <span class="required">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="name" id="name" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Email <span class="required">*</span>
                                    </label>
                                    <input type="email" class="form-control" name="email" id="email" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Phone Number <span class="required">*</span>
                                    </label>
                                    <input type="tel" class="form-control" name="phone" id="phone" required>
                                </div>


                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Appointment Date <span class="required">*</span>
                                    </label>
                                    <input type="date" class="form-control" name="date" id="date" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Service Needed <span class="required">*</span>
                                    </label>

                                    <select class="form-select" name="service" id="service" required>
                                        <option value="">Select a service</option>
                                        <option value="General">General Dentistry</option>
                                        <option value="Whitening">Teeth Whitening</option>
                                        <option value="Ortho">Orthodontics</option>
                                        <option value="Implant">Dental Implants</option>
                                        <option value="Extraction">Tooth Extraction</option>
                                        <option value="X-Ray">Digital Dental X-Ray</option>
                                        <option value="Root Canal">Root Canal Treatment</option>
                                        <option value="Prophylaxis">Oral Prophylaxis</option>
                                        <option value="Fillings">Dental Fillings</option>
                                        <option value="Other">Other/s</option>
                                    </select>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">
                                        Additional Notes, Time Preferences, or Questions
                                    </label>
                                    <textarea class="form-control" rows="3" name="notes" id="notes"></textarea>
                                </div>

                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                SUBMIT APPOINTMENT REQUEST
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section> -->

<section class="cta-section-page">

    <a href="/contact" class="floating-cta">
    BOOK APPOINTMENT
</a>
</section>


<footer class="footer text-center py-3">
        <div class="container">
            <p class="mb-0">
            © 2025 Contreras Dental Care Services. All Rights Reserved.
            </p>
        </div>
</footer>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>