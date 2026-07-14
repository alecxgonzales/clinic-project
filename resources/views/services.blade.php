@extends('layouts.app')

@section('content')

<!-- Hero -->
<section class="hero-banner" style="background-image: url('{{ asset('images/31.png') }}');">
    <div class="container text-center" style="font-family: 'Sitka Display', serif;">
        <h1 class="display-4 fw-bold">Services</h1>
        <p class="lead">
            Comprehensive dental treatments tailored to your oral health.
        </p>
    </div>
</section>

<!-- Home -->
<section>
    <a href="/home" class="hero-home-btn">Home > Services</a>
</section>


<section class="section" >
        <div class="section-title">
        <h2>Professional Dental Treatments</h2>
        <!-- <p>We offer a wide range of dental services to meet your oral health needs.</p> -->
    </div>
</section>

<!-- List of Services -->
<section id="services" class="py-5 bg-light">
    <div class="container">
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
                            <img src="{{ asset('images/5.png') }}" alt="Tooth Extraction" class="card-img-fit">
                            <h5 class="mt-3">Tooth Extraction</h5>
                            <p>Safe and painless extraction procedures.</p>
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

             <div class="col-md-4">
                <div class="card service-card bg-image-card text-white h-100">
                    <div class="card-overlay d-flex align-items-center">
                        <div class="card-body text-center">
                            <img src="{{ asset('images/6.png') }}" alt="Oral Prophylaxis" class="card-img-fit">
                            <h5 class="mt-3">Oral Prophylaxis</h5>
                            <p>Professional cleaning to prevent dental problems.</p>
                        </div>
                    </div>
                </div>
            </div>

             <div class="col-md-4">
                <div class="card service-card bg-image-card text-white h-100">
                    <div class="card-overlay d-flex align-items-center">
                        <div class="card-body text-center">
                            <img src="{{ asset('images/14.png') }}" alt="Dental Fillings" class="card-img-fit">
                            <h5 class="mt-3">Dental Fillings</h5>
                            <p>Restorative treatments for cavities and tooth damage.</p>
                        </div>
                    </div>
                </div>
            </div>


<!-- Pricelist Btn -->
    <div><a href="/pricelist" class="btn-pricelist">
    See Pricelist
    </a></div>
</section>

@endsection