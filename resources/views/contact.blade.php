@extends('layouts.app')

@section('content')

<!-- Hero -->
<section class="hero-banner" style="background-image: url('{{ asset('images/31.png') }}');">
    <div class="container text-center" style="font-family: 'Sitka Display', serif;">
        <h1 class="display-4 fw-bold">Connect With Us</h1>
        <p class="lead">
            Reach us easily for appointments and dental inquiries.
        </p>
    </div>
</section>

<!-- Home -->
<section>
    <a href="/home" class="hero-home-btn">Home > Contact Us</a>
</section>

<!-- Appointment Form -->
<section id="appointment" class="py-5">
    <div class="container">
        <h2 class="section-title text-center">
           Schedule Your Appointment
        </h2>
        <p class="text-center mb-4" style="font-family: 'Sitka Display', serif; font-size: 1.25rem; font-weight: 500;">
            Reserve your spot and enjoy our professional services at your convenience.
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
</section>

<!-- Location -->
<section class="location-section py-5">
    <div class="container">
        <div class="row align-items-center g-4">

            <!-- Clinic Image -->
            <div class="col-md-6">
                <div class="location-image">
                    <img src="{{ asset('images/Clinic photo.png') }}" alt="Our Clinic">
                </div>
            </div>

            <!-- Clinic Info -->
            <div class="col-md-6">
                <h2 class="section-title mb-4">Visit Our Clinic</h2>
                <p style="font-family: 'Sitka Display', serif; font-size: 1.25rem; font-weight: 500;">
                    We are located in Bauan, Batangas, and we welcome patients from all over the region. Our clinic is easily accessible and equipped with modern facilities to ensure a comfortable visit. Whether you're coming for a routine checkup or a specialized treatment, our team is here to provide you with exceptional dental care.
                </p>

                <ul class="location-info list-unstyled">
                    <li>
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>Bauan, Batangas</span>
                    </li>
                    <li>
                        <i class="bi bi-telephone-fill"></i>
                        <span>+63 912 345 6789</span>
                    </li>
                    <li>
                        <i class="bi bi-envelope-fill"></i>
                        <span>contrerasdental@gmail.com</span>
                    </li>
                    <li>
                        <i class="bi bi-clock-fill"></i>
                        <span>
                            Mon-Fri: 9:00 AM - 5:00 PM<br>
                            Sat: 10:00 AM - 2:00 PM<br>
                            Sun: Closed
                        </span>
                    </li>
                </ul>

                <!-- <a href="/appointment" class="btn btn-hero mt-4">
                    BOOK AN APPOINTMENT
                </a> -->
            </div>

        </div>
    </div>
</section>



@endsection