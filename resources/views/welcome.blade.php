<!-- <!DOCTYPE html>
<html lang="en"> -->
@extends('layouts.app')

@section('content')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contreras Dental Care Services</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>


<!-- Hero -->
<section class="hero" style="background-image: url('{{ asset('images/hero.jpg') }}');">
    <div class="container text-center" style="font-family: 'Sitka Display', serif;">
        <h1 class="display-4 fw-bold">Your Smile, Our Priority</h1>
        <p class="lead">
            Professional Dental Care for the Whole Family
        </p>
        <a href="/contact" class="btn btn-outline-light btn-lg mt-3 btn-hero-outline"> BOOK AN APPOINTMENT </a>
    </div>
</section>

<!-- About -->
<section id="about" class="py-5">
    <div class="container">
        <h2 class="section-title text-center">Who We Are</h2>

        <div class="row align-items-center">
            <div class="col-md-6">

                 <img
                    src="{{ asset('images/13.png') }}"
                    class="img-fluid rounded"
                    alt="Dental Clinic">
            </div>

            <div class="col-md-6" style="font-family: 'Sitka Display', serif; font-size: 1.25rem; font-weight: 500; text-align: center;">
                <p>
                    Contreras Dental Care Services provides high-quality dental services
                    using modern technology and experienced dental professionals.
                    Our mission is to help every patient achieve excellent oral health
                    through preventive, restorative, and cosmetic dentistry.
                </p>

                <p>
                    We focus on patient comfort, safety, and personalized treatment
                    plans for children, adults, and seniors.
                </p>
            </div>
        </div>


    </div>
</section>


<!-- Services -->
<section id="services" class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center">Our Services</h2>
        <p class="text-center mb-4" style="font-family: 'Sitka Display', serif; font-size: 1.25rem; font-weight: 500;">
            We offer a wide range of dental services to meet your oral health needs.
        </p>
        <div class="row g-4">

             <div class="col-md-4">
                <div class="card service-card bg-image-card text-white h-100">
                    <div class="card-overlay d-flex align-items-center">
                        <div class="card-body text-center">
                            <img src="{{ asset('images/1.png') }}" alt="General Dentistry" class="card-img-fit">
                            <h5 class="mt-3">General Dentistry</h5>
                            <p>Routine checkups, cleaning, and preventive care.</p>
                        </div>
                    </div>
                </div>
            </div>

             <div class="col-md-4">
                <div class="card service-card bg-image-card text-white h-100">
                    <div class="card-overlay d-flex align-items-center">
                        <div class="card-body text-center">
                            <img src="{{ asset('images/12.png') }}" alt="Teeth Whitening" class="card-img-fit">
                            <h5 class="mt-3">Teeth Whitening</h5>
                            <p>Professional whitening for a brighter smile.</p>
                        </div>
                    </div>
                </div>
            </div>

             <div class="col-md-4">
                <div class="card service-card bg-image-card text-white h-100">
                    <div class="card-overlay d-flex align-items-center">
                        <div class="card-body text-center">
                            <img src="{{ asset('images/2.png') }}" alt="Orthodontics" class="card-img-fit">
                            <h5 class="mt-3">Orthodontics</h5>
                            <p>Braces and aligners for teeth correction.</p>
                        </div>
                    </div>
                </div>
            </div>

             <div class="col-md-4">
                <div class="card service-card bg-image-card text-white h-100">
                    <div class="card-overlay d-flex align-items-center">
                        <div class="card-body text-center">
                            <img src="{{ asset('images/3.png') }}" alt="Dental Implants" class="card-img-fit">
                            <h5 class="mt-3">Dental Implants</h5>
                            <p>Permanent solutions for missing teeth.</p>
                        </div>
                    </div>
                </div>
            </div>

             <div class="col-md-4">
                <div class="card service-card bg-image-card text-white h-100">
                    <div class="card-overlay d-flex align-items-center">
                        <div class="card-body text-center">
                            <img src="{{ asset('images/4.png') }}" alt="Digital Dental X-Ray" class="card-img-fit">
                            <h5 class="mt-3">Digital Dental X-Ray</h5>
                            <p>Advanced imaging for accurate diagnosis and treatment planning.</p>
                        </div>
                    </div>
                </div>
            </div>

             <div class="col-md-4">
                <div class="card service-card bg-image-card text-white h-100">
                    <div class="card-overlay d-flex align-items-center">
                        <div class="card-body text-center">
                            <img src="{{ asset('images/9.png') }}" alt="Root Canal Treatment" class="card-img-fit">
                            <h5 class="mt-3">Root Canal Treatment</h5>
                            <p>Comprehensive root canal therapy for infected teeth.</p>
                        </div>
                    </div>
                </div>
            </div>
           
            <div><a href="/services" class="btn-pricelist"> Learn More </a></div>
        </div>
    </div>
</section>


<!-- NEW LOCATION -->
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

                <a href="/contact" class="btn btn-hero mt-4">
                    BOOK AN APPOINTMENT
                </a>
            </div>

        </div>
    </div>
</section>

<!-- Reviews -->
<section id="reviews" class="py-5 bg-light">
    <div class="container">

        <h2 class="section-title text-center">What Our Patients Say</h2>
        <p class="text-center mb-4" style="font-family: 'Sitka Display', serif; font-size: 1.25rem; font-weight: 500;">
            We value our patients' feedback and strive to provide the best dental care experience.
        </p>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card review-card h-100">
                    <div class="card-body">
                        ⭐⭐⭐⭐⭐
                        <p class="mt-2">
                            Excellent service and friendly staff.
                            Highly recommended!
                        </p>
                        <strong>- Maria Santos</strong>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card review-card h-100">
                    <div class="card-body">
                        ⭐⭐⭐⭐⭐
                        <p class="mt-2">
                            Professional dentists and modern equipment.
                        </p>
                        <strong>- John Cruz</strong>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card review-card h-100">
                    <div class="card-body">
                        ⭐⭐⭐⭐⭐
                        <p class="mt-2">
                            Very clean clinic and smooth appointment process.
                        </p>
                        <strong>- Anne Reyes</strong>
                    </div>
                </div>
            </div>

             <div><a href="/about" class="btn-pricelist">
                Frequently Asked Questions </a>
            </div>

        </div>
    </div>
</section>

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


<!-- Contact -->
<section id="contact" class="py-5 bg-light">
    <div class="container">

        <h2 class="section-title text-center">Contact Us</h2>
        <p class="text-center mb-4" style="font-family: 'Sitka Display', serif; font-size: 1.25rem; font-weight: 500;">
            Have questions or need more information? Get in touch with us through any of the following contact details. Our friendly staff is ready to assist you with your dental care needs.
        </p>

        <div class="row text-center">

            <div class="col-md-4">
                <i class="bi bi-telephone-fill" style="color: rgba(35, 4, 46, 0.841); font-size: 2rem;"></i>
                <h5 class="mt-2">Phone</h5>
                <p>+63 912 345 6789</p>
            </div>

            <div class="col-md-4">
                <i class="bi bi-envelope-fill" style="color: rgba(35, 4, 46, 0.841); font-size: 2rem;"></i>
                <h5 class="mt-2">Email</h5>
                <p>contrerasdental@gmail.com</p>
            </div>

            <div class="col-md-4">
                <i class="bi bi-geo-alt-fill" style="color: rgba(35, 4, 46, 0.841); font-size: 2rem;"></i>
                <h5 class="mt-2">Address</h5>
                <p>Bauan, Batangas</p>
            </div>

        </div>

    </div>
</section>



<!-- Success Modal -->
<!-- <div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    Appointment Submitted
                </h5>
                <button class="btn-close btn-close-white"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Your appointment request has been successfully submitted.
                Our clinic will contact you shortly.
            </div>

        </div>
    </div>
</div> -->


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- <script src="script.js"></script> -->
<link rel="script" href="{{ asset('js/script.js') }}">



</body>
@endsection
<!-- </html> -->
