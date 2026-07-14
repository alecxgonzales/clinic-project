@extends('layouts.app')

@section('content')

<!-- Hero -->
<section class="hero-banner" style="background-image: url('{{ asset('images/31.png') }}');">
    <div class="container text-center" style="font-family: 'Sitka Display', serif;">
        <h1 class="display-4 fw-bold">About Us</h1>
        <p class="lead">
            Providing trusted, compassionate dental care for every smile.
        </p>
    </div>
</section>

<!-- Home -->
<section>
    <a href="/home" class="hero-home-btn">Home > About Us</a>
    <!-- <span>></span>
    <span>About Us</span> -->
</section>


<!-- Mission & Vision Section -->
<section class="mission-vision-section">
    <div class="container">
        <div class="row g-4">

            <!-- Mission -->
            <div class="col-lg-6">
                <div class="mv-card">
                    <!-- <div class="mv-icon">🎯</div> -->
                    <h3>Our Mission</h3>
                    <p>
                        Deliver quality dental care with compassion,
                        integrity, and excellence.
                    </p>
                </div>
            </div>

            <!-- Vision -->
            <div class="col-lg-6">
                <div class="mv-card">
                    <!-- <div class="mv-icon">👁️</div> -->
                    <h3>Our Vision</h3>
                    <p>
                        Creating healthier smiles and becoming the
                        community's preferred dental clinic.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- Doctor Section -->
<section class="doctor-section">
    <div class="container">
        
        <div class="section-header text-center">
            <h2>Meet Our Doctor</h2>
            <p>
                Dedicated to providing exceptional dental care with expertise,
                compassion, and a commitment to healthy smiles.
            </p>
        </div>

        <div class="doctor-card">

            <div class="doctor-image">
                <img src="/images/dr photo.png" alt="Dr. Contreras">
            </div>

            <div class="doctor-content">
                <span class="doctor-label">Lead Dentist</span>

                <h3>Dr. Catherine Aleth Contreras</h3>

                <p>
                    With years of experience in dentistry, Dr. Contreras
                    is committed to delivering personalized dental care
                    tailored to every patient's needs.
                </p>

                <p>
                    Through continuous learning and the use of modern dental
                    technologies, our clinic strives to provide comfortable,
                    effective, and high-quality treatments for patients of
                    all ages.
                </p>

                <div class="doctor-info">
                    <div>
                        <strong>Experience</strong>
                        <span>25+ Years</span>
                    </div>

                    <div>
                        <strong>Specialty</strong>
                        <span>General & Cosmetic Dentistry</span>
                    </div>

                    <div>
                        <strong>Patients Served</strong>
                        <span>1,000+</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- Tech Carousel -->
<section class="technology-section-carousel">
    <div class="container">

        <div class="section-header text-center">
            <h2>Dental Technologies We Use</h2>
            <p>
                Advanced equipment for accurate diagnosis, safe treatment, and patient comfort.
            </p>
        </div>

        <div id="techCarousel" class="carousel slide" data-bs-ride="carousel">

            <!-- Indicators -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#techCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#techCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#techCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#techCarousel" data-bs-slide-to="3"></button>
            </div>

            <!-- Slides -->
            <div class="carousel-inner">

                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="tech-slide" style="background-image:url('/images/17.png');">
                        <div class="overlay"></div>
                        <div class="slide-content">
                            <h3>Digital Dental X-Ray</h3>
                            <p>Fast, detailed imaging with reduced radiation exposure.</p>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="tech-slide" style="background-image:url('/images/27.png');">
                        <div class="overlay"></div>
                        <div class="slide-content">
                            <h3>Intraoral Camera</h3>
                            <p>Clear visuals for accurate diagnosis and patient understanding.</p>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="carousel-item">
                    <div class="tech-slide" style="background-image:url('/images/29.png');">
                        <div class="overlay"></div>
                        <div class="slide-content">
                            <h3>Teeth Whitening System</h3>
                            <p>Advanced whitening for a brighter, confident smile.</p>
                        </div>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="tech-slide" style="background-image:url('/images/16.png');">
                        <div class="overlay"></div>
                        <div class="slide-content">
                            <h3>Modern Sterilization System</h3>
                            <p>Ensures maximum safety with hospital-grade infection control.</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#techCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#techCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>

        </div>

    </div>
</section>


<!-- FAQ Section -->
<section class="faq-section">
    <div class="faq-section-header">
        <h2>Frequently Asked Questions</h2>
        <p>Quick answers to common questions about our dental care services.</p>
    </div>

    <div class="faq-container">

        <details class="faq-item">
            <summary>Do I need an appointment before visiting?</summary>
            <p>
                Yes, appointments are recommended to ensure timely service and
                minimize waiting times.
            </p>
        </details>

        <details class="faq-item">
            <summary>How often should I have a dental checkup?</summary>
            <p>
                We recommend visiting every six months for routine examinations
                and professional cleaning.
            </p>
        </details>

        <details class="faq-item">
            <summary>Do you accept walk-in patients?</summary>
            <p>
                Walk-ins may be accommodated based on availability, but
                appointments are preferred.
            </p>
        </details>

        <details class="faq-item">
            <summary>What payment methods do you accept?</summary>
            <p>
                We accept cash, credit and debit cards, GCash, bank transfers,
                and selected installment plans.
            </p>
        </details>

        <details class="faq-item">
            <summary>Are your treatment prices fixed?</summary>
            <p>
                Prices shown are estimates and may vary depending on the
                complexity of the treatment.
            </p>
        </details>

        <details class="faq-item">
            <summary>Is teeth whitening safe?</summary>
            <p>
                Yes, professional teeth whitening is generally safe when
                performed by qualified dental professionals.
            </p>
        </details>

        <details class="faq-item">
            <summary>Do braces consultations require payment?</summary>
            <p>
                Consultation fees may apply and will be discussed during
                appointment scheduling.
            </p>
        </details>

        <details class="faq-item">
            <summary>How long does a dental cleaning take?</summary>
            <p>
                A standard cleaning typically takes 30 to 60 minutes,
                depending on your oral health condition.
            </p>
        </details>

        <details class="faq-item">
            <summary>Do you treat children?</summary>
            <p>
                Yes, we provide pediatric dental services for children of all ages.
            </p>
        </details>

        <details class="faq-item">
            <summary>What should I do during a dental emergency?</summary>
            <p>
                Contact our clinic immediately so we can assess your condition
                and provide prompt care.
            </p>
        </details>

    </div>
</section>


@endsection