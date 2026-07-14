@extends('layouts.app')

@section('content')


<style>
:root {
    --primary: #00a6fb;
    --primary-dark: #0086d1;
    --text: #1f2937;
    --text-light: #6b7280;
    --bg: #f8fafc;
    --white: #ffffff;
    --border: #e5e7eb;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    /* font-family: Arial, sans-serif; */
    /* font-family: 'Segoe UI', sans-serif; */
    /* font-family: 'Garet'; */
    background: var(--bg);
    color: var(--text);
    line-height: 1.6;
}

</style>

<!-- Hero -->
<section class="hero-banner" style="background-image: url('{{ asset('images/31.png') }}');">
    <div class="container text-center" style="font-family: 'Sitka Display', serif;">
        <h1 class="display-4 fw-bold">Dental Care Rates</h1>
        <p class="lead">
            Transparent pricing for quality dental care and treatments.</p>
    </div>
</section>

<!-- Home -->
<section>
    <a href="/home" class="hero-home-btn">Home > Pricelist</a>
</section>


<!-- Pricing Section -->
<section class="section">

    <div class="section-title">
        <h2>Treatment Costs & Fees</h2>
        <!-- <p>Affordable, professional, and patient-focused dental care. Transparent pricing for quality dental care and treatments.</p> -->
    </div>

    <div class="pricing-grid">

        <!-- General Dentistry -->
        <div class="pricing-card">
            <h3>General Dentistry</h3>
            <ul class="price-list">
                <li><span>Dental Consultation</span><span class="price">₱500</span></li>
                <li><span>Oral Examination</span><span class="price">₱500</span></li>
                <li><span>Dental Cleaning</span><span class="price">₱1,000</span></li>
                <li><span>Deep Cleaning</span><span class="price">₱3,000</span></li>
                <li><span>Fluoride Treatment</span><span class="price">₱800</span></li>
            </ul>
        </div>

        <!-- Restorative Dentistry -->
        <div class="pricing-card">
            <h3>Restorative Dentistry</h3>
            <ul class="price-list">
                <li><span>Composite Filling</span><span class="price">₱1,000</span></li>
                <li><span>Tooth Extraction</span><span class="price">₱1,500</span></li>
                <li><span>Surgical Extraction</span><span class="price">₱5,000</span></li>
                <li><span>Root Canal Treatment</span><span class="price">₱8,000</span></li>
                <li><span>Dental Crown</span><span class="price">₱10,000</span></li>
            </ul>
        </div>

        <!-- Cosmetic Dentistry -->
        <div class="pricing-card">
            <h3>Cosmetic Dentistry</h3>
            <ul class="price-list">
                <li><span>Teeth Whitening</span><span class="price">₱5,000</span></li>
                <li><span>Dental Veneers</span><span class="price">₱8,000</span></li>
                <li><span>Smile Consultation</span><span class="price">₱1,000</span></li>
            </ul>
        </div>

        <!-- Orthodontics -->
        <div class="pricing-card">
            <h3>Orthodontics</h3>
            <ul class="price-list">
                <li><span>Braces Consultation</span><span class="price">₱500</span></li>
                <li><span>Metal Braces</span><span class="price">₱35,000</span></li>
                <li><span>Ceramic Braces</span><span class="price">₱50,000</span></li>
                <li><span>Retainers</span><span class="price">₱3,000</span></li>
            </ul>
        </div>

        <!-- Prosthodontics -->
        <div class="pricing-card">
            <h3>Prosthodontics</h3>
            <ul class="price-list">
                <li><span>Complete Denture</span><span class="price">₱15,000</span></li>
                <li><span>Partial Denture</span><span class="price">₱8,000</span></li>
                <li><span>Fixed Bridge</span><span class="price">₱12,000</span></li>
            </ul>
        </div>

        <!-- Pediatric Dentistry -->
        <div class="pricing-card">
            <h3>Pediatric Dentistry</h3>
            <ul class="price-list">
                <li><span>Pediatric Consultation</span><span class="price">₱500</span></li>
                <li><span>Children's Cleaning</span><span class="price">₱800</span></li>
                <li><span>Children's Filling</span><span class="price">₱1,000</span></li>
                <li><span>Fluoride Application</span><span class="price">₱700</span></li>
            </ul>
        </div>

    </div>


<!-- Info Cards -->
<div class="info-grid">

    <!-- Notice Card -->
    <section class="payment-method">
        <div class="payment-container">
            <img src="images/notice.png" alt="Payment Method">
        </div>
    </section>

    <!-- Pay Card -->
    <section class="payment-method">
        <div class="payment-container">
            <img src="images/payment.png" alt="Payment Method">
        </div>
    </section>


        <div><a href="/contact" class="btn-pricelist">
    Visit Our Clinic </a></div>

</div>
</section>  

@endsection