@extends('layouts.app')

@php
    $pageSeo = \App\Models\Setting::getPageSeo('home');
@endphp

@section('title', $pageSeo['title'])

@section('seo')
    <meta name="description" content="{{ $pageSeo['description'] }}">
    <meta name="keywords" content="{{ $pageSeo['keywords'] }}">
    <link rel="canonical" href="{{ $pageSeo['canonical'] }}">
    <meta name="robots" content="{{ $pageSeo['robots'] }}">
    <meta property="og:title" content="{{ $pageSeo['og_title'] }}">
    <meta property="og:description" content="{{ $pageSeo['og_description'] }}">
    <meta property="og:url" content="{{ $pageSeo['canonical'] }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset($pageSeo['og_image']) }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageSeo['og_title'] }}">
    <meta name="twitter:description" content="{{ $pageSeo['og_description'] }}">
@endsection

@section('content')
        <section class="clineva-hero-minimal mt-30 mx-30">
            <div class="tf-container">
                <div class="row align-items-center rg-30">
                    <div class="col-lg-7">
                        <span class="services-cat-badge" style="margin-bottom: 0;">Clineva Research Laboratories</span>
                        <h1 class="hero-title">
                            Clinical Research &amp;
                            <br>Healthcare Solutions
                        </h1>
                        <p class="hero-lead-desc">
                            We at Clineva believe in the power of providing the best solutions of Clinical, Regulatory, Quality assurance, Statistical, Data Management, Medical Writing, Medical Monitoring and Medico-marketing services to all of our clients within the pharmaceutical, healthcare and medical devices industry.
                        </p>
                        <div class="list-btn flex align-items-center flex-wrap">
                            <a href="{{ route('services') }}" class="tf-btn">
                                <span>Explore Services</span>
                                <i class="icon-arrow-right"></i>
                            </a>
                            <a href="{{ route('contact') }}" class="tf-btn hero-btn-outline">
                                <span>Contact Us</span>
                                <i class="icon-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="hero-industries-card">
                            <span class="card-eyebrow">Industries We Serve</span>
                            <div class="hero-industries-list">
                                <div class="hero-industries-item">
                                    <div class="item-icon">
                                        <i class="icon-atom-simple"></i>
                                    </div>
                                    <span class="item-label">Pharmaceutical &amp; Biotechnology</span>
                                </div>
                                <div class="hero-industries-item">
                                    <div class="item-icon">
                                        <i class="icon-stethoscope"></i>
                                    </div>
                                    <span class="item-label">Healthcare Providers &amp; Organizations</span>
                                </div>
                                <div class="hero-industries-item">
                                    <div class="item-icon">
                                        <i class="icon-cutting-edge"></i>
                                    </div>
                                    <span class="item-label">Medical Devices Industry</span>
                                </div>
                            </div>
                            <p class="hero-industries-footer mb-0">
                                Integrated Clinical, Regulatory, Quality Assurance, Statistical, Data Management, Medical Writing, Medical Monitoring &amp; Medico-Marketing solutions.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="main-content">

            <div class="features-list mt-30 mx-30">
                <div class="home-services-grid">
                    <div class="features-item h-100">
                        <svg class="number-features">
                            <defs>
                                <linearGradient id="textGradient1" x1="0%" y1="0%" x2="0%" y2="100%">
                                    <stop offset="0%" stop-color="rgba(12, 23, 26, 0.05)" />
                                    <stop offset="100%" stop-color="rgba(12, 23, 26, 0)" />
                                </linearGradient>
                            </defs>
                            <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="none" stroke="url(#textGradient1)" stroke-width="2">
                                01
                            </text>
                        </svg>
                        <div class="icon">
                            <i class="icon-stethoscope"></i>
                        </div>
                        <h4 class="title">
                            <a href="{{ route('services.details', ['service' => 'clinical-operations']) }}">
                                Clinical Trials Management
                            </a>
                        </h4>
                        <div class="desc">End-to-end clinical operations, site monitoring, medical writing, eTMF management, and global regulatory support.</div>
                        <a href="{{ route('services') }}#clinical-trials" class="tf-btn no-bg">
                            <span>Explore Clinical Trials</span>
                            <i class="icon-arrow-right"></i>
                        </a>
                    </div>
                    <div class="features-item h-100">
                        <svg class="number-features">
                            <defs>
                                <linearGradient id="textGradient2" x1="0%" y1="0%" x2="0%" y2="100%">
                                    <stop offset="0%" stop-color="rgba(12, 23, 26, 0.05)" />
                                    <stop offset="100%" stop-color="rgba(12, 23, 26, 0)" />
                                </linearGradient>
                            </defs>
                            <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="none" stroke="url(#textGradient2)" stroke-width="2">
                                02
                            </text>
                        </svg>
                        <div class="icon">
                            <i class="icon-atom-simple"></i>
                        </div>
                        <h4 class="title">
                            <a href="{{ route('services.details', ['service' => 'cro-selection']) }}">
                                BA / BE Study Services
                            </a>
                        </h4>
                        <div class="desc">Independent CRO selection, medical writing, BA/BE study monitoring, regulatory guidance, and GCP/GLP audits.</div>
                        <a href="{{ route('services') }}#babe-services" class="tf-btn no-bg">
                            <span>Explore BA/BE Services</span>
                            <i class="icon-arrow-right"></i>
                        </a>
                    </div>
                    <div class="features-item h-100">
                        <svg class="number-features">
                            <defs>
                                <linearGradient id="textGradient3" x1="0%" y1="0%" x2="0%" y2="100%">
                                    <stop offset="0%" stop-color="rgba(12, 23, 26, 0.05)" />
                                    <stop offset="100%" stop-color="rgba(12, 23, 26, 0)" />
                                </linearGradient>
                            </defs>
                            <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="none" stroke="url(#textGradient3)" stroke-width="2">
                                03
                            </text>
                        </svg>
                        <div class="icon">
                            <i class="icon-globe"></i>
                        </div>
                        <h4 class="title">
                            <a href="{{ route('services.details', ['service' => 'medical-affairs-medico-marketing']) }}">
                                Medico-Marketing Services
                            </a>
                        </h4>
                        <div class="desc">Scientific communication, advisory boards, CME programs, KOL engagement, and strategic brand launch support.</div>
                        <a href="{{ route('services.details', ['service' => 'medical-affairs-medico-marketing']) }}" class="tf-btn no-bg">
                            <span>Explore Medico-Marketing</span>
                            <i class="icon-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <section class="clineva-commitments-section mx-30 mt-30" id="commitments">
                <div class="tf-container">
                    <div class="row align-items-center rg-30">
                        <div class="col-lg-5">
                            <span class="services-cat-badge" style="margin-bottom: 0;">Our Commitments</span>
                            <h2 class="commitments-title">
                                Committed to Healthcare Partners Through Responsibility, Trust &amp; Innovation
                            </h2>
                            <p class="commitments-desc">
                                We are fully committed to our partners in the healthcare industry and our commitment is revealed through our core values – Responsibility, Trust and Innovation. Our mission, is to provide efficient services of the highest quality, credibility, accessibility and modernized in solving your healthcare problems.
                            </p>
                            <a href="{{ route('about') }}" class="tf-btn">
                                <span>Learn More About Us</span>
                                <i class="icon-arrow-right"></i>
                            </a>
                        </div>
                        <div class="col-lg-7">
                            <div class="commitment-values-stack">
                                <div class="commitment-value-card">
                                    <div class="value-icon">
                                        <i class="icon-safety"></i>
                                    </div>
                                    <div>
                                        <div class="value-head">
                                            <span class="value-num">01</span>
                                            <h4 class="value-name">Responsibility</h4>
                                        </div>
                                        <p class="value-text">Accountable execution across clinical operations, patient safety, regulatory compliance, and quality deliverables.</p>
                                    </div>
                                </div>
                                <div class="commitment-value-card">
                                    <div class="value-icon">
                                        <i class="icon-lock"></i>
                                    </div>
                                    <div>
                                        <div class="value-head">
                                            <span class="value-num">02</span>
                                            <h4 class="value-name">Trust</h4>
                                        </div>
                                        <p class="value-text">Built through credibility, inspection-ready clinical data integrity, and transparent communication with sponsors worldwide.</p>
                                    </div>
                                </div>
                                <div class="commitment-value-card">
                                    <div class="value-icon">
                                        <i class="icon-cutting-edge"></i>
                                    </div>
                                    <div>
                                        <div class="value-head">
                                            <span class="value-num">03</span>
                                            <h4 class="value-name">Innovation</h4>
                                        </div>
                                        <p class="value-text">Modernized research workflows, digital eTMF management, and agile problem-solving tailored to healthcare challenges.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="commitment-pillars-row">
                                <div class="commitment-pillar-pill">
                                    <i class="icon-check"></i>
                                    <span>Highest Quality</span>
                                </div>
                                <div class="commitment-pillar-pill">
                                    <i class="icon-check"></i>
                                    <span>Credibility</span>
                                </div>
                                <div class="commitment-pillar-pill">
                                    <i class="icon-check"></i>
                                    <span>Accessibility</span>
                                </div>
                                <div class="commitment-pillar-pill">
                                    <i class="icon-check"></i>
                                    <span>Modernized</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section-department h-1 tf-spacing-2 mx-30" id="home-services">
                <div class="section-department-inner tf-spacing-2">
                    <div class="tf-container">
                        <div class="heading-section mb-40 text-center">
                            <h6 class="sub-title mb-10 color-title text-anime">
                                Our Core Services
                            </h6>
                            <h2 class="title text-anime">
                                Comprehensive Clinical Research
                                <br>&amp; Healthcare Solutions
                            </h2>
                        </div>

                        <div class="home-services-tabs" role="tablist" aria-label="Service Categories">
                            <button type="button" class="home-service-tab-btn active" data-tab="tab-clinical" role="tab" aria-selected="true">
                                <i class="icon-stethoscope"></i>
                                <span>Clinical Trials</span>
                                <span class="tab-count">{{ count($clinicalServices) }}</span>
                            </button>
                            <button type="button" class="home-service-tab-btn" data-tab="tab-babe" role="tab" aria-selected="false">
                                <i class="icon-atom-simple"></i>
                                <span>BA / BE Services</span>
                                <span class="tab-count">{{ count($babeServices) }}</span>
                            </button>
                            <button type="button" class="home-service-tab-btn" data-tab="tab-medico" role="tab" aria-selected="false">
                                <i class="icon-globe"></i>
                                <span>Medical Affairs &amp; Medico-Marketing</span>
                                <span class="tab-count">{{ count($medicoMarketingServices) }}</span>
                            </button>
                        </div>

                        <div id="tab-clinical" class="home-service-pane active" role="tabpanel">
                            <div class="home-services-grid">
                                @foreach ($clinicalServices as $service)
                                    <div class="clineva-service-card">
                                        <div class="card-top">
                                            <div class="service-icon-box">
                                                <i class="{{ $service['icon'] }}"></i>
                                            </div>
                                            <span class="services-cat-badge" style="margin-bottom: 0;">{{ $service['category_name'] }}</span>
                                        </div>
                                        <h4 class="service-title">
                                            <a href="{{ route('services.details', ['service' => $service['slug']]) }}">
                                                {{ $service['title'] }}
                                            </a>
                                        </h4>
                                        <p class="service-desc">{{ \Illuminate\Support\Str::limit($service['short_desc'], 130) }}</p>
                                        <a href="{{ route('services.details', ['service' => $service['slug']]) }}" class="service-link-btn">
                                            <span>View Service Details</span>
                                            <i class="icon-arrow-right"></i>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div id="tab-babe" class="home-service-pane" role="tabpanel">
                            <div class="home-services-grid">
                                @foreach ($babeServices as $service)
                                    <div class="clineva-service-card">
                                        <div class="card-top">
                                            <div class="service-icon-box">
                                                <i class="{{ $service['icon'] }}"></i>
                                            </div>
                                            <span class="services-cat-badge" style="margin-bottom: 0;">{{ $service['category_name'] }}</span>
                                        </div>
                                        <h4 class="service-title">
                                            <a href="{{ route('services.details', ['service' => $service['slug']]) }}">
                                                {{ $service['title'] }}
                                            </a>
                                        </h4>
                                        <p class="service-desc">{{ \Illuminate\Support\Str::limit($service['short_desc'], 130) }}</p>
                                        <a href="{{ route('services.details', ['service' => $service['slug']]) }}" class="service-link-btn">
                                            <span>View Service Details</span>
                                            <i class="icon-arrow-right"></i>
                                        </a>
                                    </div>
                                @endforeach

                                <div class="clineva-service-card" style="background: linear-gradient(145deg, #0A1C32 0%, #102B4D 100%); border-color: transparent; color: #ffffff;">
                                    <div class="card-top">
                                        <div class="service-icon-box" style="background: rgba(255, 255, 255, 0.14); color: #ffffff;">
                                            <i class="icon-suitcase"></i>
                                        </div>
                                        <span class="services-cat-badge" style="margin-bottom: 0; background: rgba(0, 163, 224, 0.22); color: #7DD3FC;">Sponsor Support</span>
                                    </div>
                                    <h4 class="service-title" style="color: #ffffff;">
                                        <a href="{{ route('contact') }}" style="color: #ffffff;">
                                            Planning a BA / BE Study?
                                        </a>
                                    </h4>
                                    <p class="service-desc" style="color: rgba(255, 255, 255, 0.82);">Partner with Clineva for independent CRO evaluation, protocol writing, regulatory strategy, and compliant study oversight.</p>
                                    <a href="{{ route('contact') }}" class="service-link-btn" style="color: #7DD3FC;">
                                        <span>Request Consultation</span>
                                        <i class="icon-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div id="tab-medico" class="home-service-pane" role="tabpanel">
                            @foreach ($medicoMarketingServices as $service)
                                <div class="medico-spotlight-card">
                                    <div class="row align-items-center rg-30">
                                        <div class="col-lg-8">
                                            <span class="services-cat-badge" style="background: rgba(0, 163, 224, 0.22); color: #7DD3FC;">
                                                {{ $service['category_name'] }}
                                            </span>
                                            <h3 class="mb-15 text-white">{{ $service['title'] }}</h3>
                                            <p class="mb-0" style="color: rgba(255, 255, 255, 0.86); font-size: 16px; line-height: 1.7;">
                                                {{ $service['short_desc'] }}
                                            </p>
                                            @if (!empty($service['deliverables']))
                                                <div class="spotlight-pills">
                                                    @foreach ($service['deliverables'] as $pill)
                                                        <span class="spotlight-pill">{{ $pill }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-lg-4 text-lg-end">
                                            <a href="{{ route('services.details', ['service' => $service['slug']]) }}" class="tf-btn style-white">
                                                <span>Explore Medico-Marketing</span>
                                                <i class="icon-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="text-center mt-50">
                            <a href="{{ route('services') }}" class="tf-btn">
                                <span>View All Services</span>
                                <i class="icon-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <script>
                    (function () {
                        const buttons = document.querySelectorAll('.home-service-tab-btn');
                        const panes = document.querySelectorAll('.home-service-pane');
                        buttons.forEach(function (btn) {
                            btn.addEventListener('click', function () {
                                const targetId = btn.getAttribute('data-tab');
                                buttons.forEach(function (b) {
                                    b.classList.remove('active');
                                    b.setAttribute('aria-selected', 'false');
                                });
                                panes.forEach(function (p) {
                                    p.classList.remove('active');
                                });
                                btn.classList.add('active');
                                btn.setAttribute('aria-selected', 'true');
                                const targetPane = document.getElementById(targetId);
                                if (targetPane) {
                                    targetPane.classList.add('active');
                                }
                            });
                        });
                    })();
                </script>
            </section>

            <section class="section-appointmrent h-1 mx-30" style="margin-bottom: 60px;">
                <style>
                    .section-appointmrent.h-1 .heading-section .tf-container.tf-spacing-3 {
                        margin-bottom: 40px !important;
                    }
                    .section-appointmrent.h-1 .wg-video.style-2 {
                        height: 540px !important;
                        border-radius: 20px;
                        overflow: hidden;
                        background-image: linear-gradient(180deg, rgba(10, 28, 50, 0.48) 0%, rgba(10, 28, 50, 0.72) 100%), url('{{ asset('image/services/cro-selection.jpg') }}') !important;
                        background-size: cover !important;
                        background-position: center !important;
                        align-items: flex-start !important;
                        padding-top: 72px;
                    }
                    .clineva-facility-banner-content {
                        text-align: center;
                        max-width: 720px;
                        padding: 0 24px;
                        color: #FFFFFF;
                    }
                    .clineva-facility-pill {
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        padding: 6px 16px;
                        border-radius: 999px;
                        background: rgba(255, 255, 255, 0.14);
                        backdrop-filter: blur(8px);
                        border: 1px solid rgba(255, 255, 255, 0.25);
                        color: #E0F2FE;
                        font-size: 12.5px;
                        font-weight: 700;
                        letter-spacing: 0.4px;
                        text-transform: uppercase;
                        margin-bottom: 14px;
                    }
                    .clineva-facility-banner-content h3 {
                        color: #FFFFFF;
                        font-size: 30px;
                        font-weight: 700;
                        line-height: 1.25;
                        margin: 0 0 8px;
                    }
                    .clineva-facility-banner-content p {
                        color: rgba(255, 255, 255, 0.88);
                        font-size: 15px;
                        line-height: 1.6;
                        margin: 0;
                    }
                    .home-compact-form-card {
                        max-width: 1040px !important;
                        height: auto !important;
                        margin: -240px auto 0 !important;
                        padding: 30px 36px !important;
                        background: #FFFFFF;
                        border: 1px solid #E2E8F0;
                        border-radius: 20px !important;
                        box-shadow: 0 22px 55px rgba(10, 28, 50, 0.12) !important;
                        position: relative;
                        z-index: 10;
                    }
                    .home-compact-form-card .heading-form {
                        margin-bottom: 20px !important;
                    }
                    .home-compact-form-card .heading-form .title {
                        font-size: 26px !important;
                        margin-bottom: 6px !important;
                        color: #0A1C32;
                    }
                    .home-compact-form-card .heading-form .desc {
                        font-size: 14px !important;
                        color: #64748B;
                        margin: 0;
                    }
                    .home-compact-form-card .clineva-field-label {
                        display: block;
                        font-size: 12.5px;
                        font-weight: 600;
                        color: #1E293B;
                        margin-bottom: 5px;
                    }
                    .home-compact-form-card .clineva-minimal-input,
                    .home-compact-form-card .clineva-minimal-select {
                        width: 100%;
                        height: 44px;
                        padding: 9px 14px;
                        font-size: 14px;
                        border-radius: 10px;
                        border: 1px solid #CBD5E1;
                        background: #F8FAFC;
                        color: #0A1C32;
                        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
                    }
                    .home-compact-form-card .clineva-minimal-textarea {
                        width: 100%;
                        height: 76px;
                        min-height: 76px;
                        padding: 10px 14px;
                        font-size: 14px;
                        border-radius: 10px;
                        border: 1px solid #CBD5E1;
                        background: #F8FAFC;
                        color: #0A1C32;
                        resize: vertical;
                        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
                    }
                    .home-compact-form-card .clineva-minimal-input:focus,
                    .home-compact-form-card .clineva-minimal-select:focus,
                    .home-compact-form-card .clineva-minimal-textarea:focus {
                        background: #FFFFFF;
                        border-color: #0077C8;
                        box-shadow: 0 0 0 3px rgba(0, 119, 200, 0.12);
                        outline: none;
                    }
                    @media (max-width: 991px) {
                        .section-appointmrent.h-1 .wg-video.style-2 {
                            height: 320px !important;
                            padding-top: 38px;
                        }
                        .clineva-facility-banner-content h3 {
                            font-size: 22px;
                        }
                        .clineva-facility-banner-content p {
                            font-size: 13.5px;
                        }
                        .home-compact-form-card {
                            margin: -115px 12px 0 !important;
                            padding: 24px 20px !important;
                        }
                    }
                </style>
                <div class="heading-section">
                    <div class="tf-container tf-spacing-3">
                        <div class="row rg-30 align-items-center">
                            <div class="col-xl-6">
                                <h2 class="title mb-20 text-anime-wave text-anime">
                                    Excellence in Clinical Research
                                    <br>Precision in Every Study
                                </h2>
                                <div class="text wow fadeInUp">We deliver end-to-end Phase I–IV clinical operations, BA/BE studies, bioanalytical PK/PD investigations, and global regulatory intelligence tailored to pharmaceutical and biotech sponsors.
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="list-counter flex justify-content-between">
                                    <div class="counter-item">
                                        <div class="counter">
                                            <div class="number-counter flex fs-65 fw7">
                                                <span class="number odometer color-primary" data-to="35" data-inviewport="yes"> 0 </span>
                                                <span class="color-primary">+</span>
                                            </div>
                                            <p class="title-counter body-2 lh-30">
                                                Experienced, Research-Driven
                                                <br>Experts.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="counter-item">
                                        <div class="counter">
                                            <div class="number-counter flex fs-65 fw7">
                                                <span class="number odometer color-primary" data-to="10" data-inviewport="yes"> 0 </span>
                                                <span class="color-primary">+</span>
                                            </div>
                                            <p class="title-counter body-2 lh-30">
                                                Years Of Experience
                                                <br>in Clinical Research Services
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="wg-video style-2">
                    <div class="clineva-facility-banner-content">
                        <div class="clineva-facility-pill">
                            <i class="icon-safety" style="color: #38BDF8;"></i>
                            <span>ICH-GCP &amp; GLP Accredited Research</span>
                        </div>
                        <h3>Partner With Our Clinical &amp; Bioanalytical Team</h3>
                        <p>From Phase I–IV trial execution to BA/BE monitoring and CDSCO regulatory submissions.</p>
                    </div>
                </div>
                <div class="form-contact-us clineva-contact-form-card home-compact-form-card">
                    <div class="heading-form text-center">
                        <div class="title text-anime">
                            Contact Us.
                        </div>
                        <div class="desc text-anime">
                            Share your project details below and our specialists will get back to you promptly.
                        </div>
                    </div>

                    @if(session('contact_success'))
                        <div class="mb-3 p-3 rounded-3" style="background: rgba(16, 185, 129, 0.1); border: 1px solid #10B981; color: #065F46; font-size: 14px;">
                            <strong>✓ Message Sent!</strong> {{ session('contact_success') }}
                        </div>
                    @endif

                    <form id="homeContactForm" action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="clineva-field-label" for="home_contact_name">Full Name *</label>
                                <input type="text" id="home_contact_name" name="name" class="clineva-minimal-input" placeholder="Your full name" required value="{{ old('name') }}">
                                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="clineva-field-label" for="home_contact_email">Email Address *</label>
                                <input type="email" id="home_contact_email" name="email" class="clineva-minimal-input" placeholder="you@company.com" required value="{{ old('email') }}">
                                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="clineva-field-label" for="home_contact_phone">Phone Number *</label>
                                <input type="tel" id="home_contact_phone" name="phone" class="clineva-minimal-input" placeholder="+91 98704 84499" required value="{{ old('phone') }}">
                                @error('phone') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="clineva-field-label" for="home_contact_company">Company / Organization</label>
                                <input type="text" id="home_contact_company" name="company" class="clineva-minimal-input" placeholder="Pharmaceutical / Biotech / CRO" value="{{ old('company') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="clineva-field-label" for="home_contact_service">Service of Interest</label>
                                <select id="home_contact_service" name="service" class="clineva-minimal-select">
                                    <option value="">Select a service (Optional)</option>
                                    <option value="Clinical Operations" {{ old('service') == 'Clinical Operations' ? 'selected' : '' }}>Clinical Trials — Clinical Operations</option>
                                    <option value="Project Management" {{ old('service') == 'Project Management' ? 'selected' : '' }}>Clinical Trials — Project Management</option>
                                    <option value="Clinical Trial Monitoring" {{ old('service') == 'Clinical Trial Monitoring' ? 'selected' : '' }}>Clinical Trials — Clinical Trial Monitoring</option>
                                    <option value="Medical Monitoring" {{ old('service') == 'Medical Monitoring' ? 'selected' : '' }}>Clinical Trials — Medical Monitoring</option>
                                    <option value="Quality Assurance" {{ old('service') == 'Quality Assurance' ? 'selected' : '' }}>Clinical Trials — Quality Assurance</option>
                                    <option value="Medical Writing" {{ old('service') == 'Medical Writing' ? 'selected' : '' }}>Clinical Trials — Medical Writing</option>
                                    <option value="eTMF Management" {{ old('service') == 'eTMF Management' ? 'selected' : '' }}>Clinical Trials — eTMF Management</option>
                                    <option value="Regulatory Affairs" {{ old('service') == 'Regulatory Affairs' ? 'selected' : '' }}>Clinical Trials — Regulatory Affairs</option>
                                    <option value="Statistical Services" {{ old('service') == 'Statistical Services' ? 'selected' : '' }}>Clinical Trials — Statistical Services</option>
                                    <option value="BA/BE Services" {{ old('service') == 'BA/BE Services' ? 'selected' : '' }}>BA/BE Services (CRO Selection / Monitoring / Audits)</option>
                                    <option value="Medico-Marketing" {{ old('service') == 'Medico-Marketing' ? 'selected' : '' }}>Medical Affairs &amp; Medico-Marketing</option>
                                    <option value="General Inquiry" {{ old('service') == 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="clineva-field-label" for="home_contact_message">Message *</label>
                                <textarea id="home_contact_message" name="message" class="clineva-minimal-textarea" rows="2" placeholder="Write your message or study inquiry..." required>{{ old('message') }}</textarea>
                                @error('message') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-3 pt-1">
                                <span style="font-size: 12.5px; color: #64748B;">
                                    <i class="icon-lock me-1" style="color: #0077C8;"></i> Confidential &amp; NDA-ready &bull; Response within 24 hours
                                </span>
                                <button type="submit" id="homeContactSubmitBtn" class="tf-btn" style="width: auto; min-width: 195px; padding: 13px 28px;">
                                    <span>Send Message</span>
                                    <i class="icon-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <div id="homeContactSuccessAlert" class="mt-3 p-3 rounded-3 d-none" style="background: rgba(16, 185, 129, 0.1); border: 1px solid #10B981; color: #065F46; font-size: 14px;">
                            <i class="icon-check me-2" style="color: #10B981;"></i>
                            <span id="homeContactSuccessMsg">Thank you! Your message has been received. Our team will get back to you shortly.</span>
                        </div>
                    </form>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const form = document.getElementById('homeContactForm');
                        const alertBox = document.getElementById('homeContactSuccessAlert');
                        const submitBtn = document.getElementById('homeContactSubmitBtn');

                        if (form && alertBox && submitBtn) {
                            form.addEventListener('submit', function (e) {
                                e.preventDefault();
                                const originalBtnHtml = submitBtn.innerHTML;
                                submitBtn.disabled = true;
                                submitBtn.innerHTML = '<span>Sending Message...</span>';

                                const formData = new FormData(form);

                                fetch(form.action, {
                                    method: 'POST',
                                    headers: {
                                        'X-Requested-With': 'XMLHttpRequest',
                                        'Accept': 'application/json'
                                    },
                                    body: formData
                                })
                                .then(response => {
                                    if (!response.ok) {
                                        return response.json().then(err => { throw err; });
                                    }
                                    return response.json();
                                })
                                .then(data => {
                                    alertBox.classList.remove('d-none');
                                    if (data.message) {
                                        document.getElementById('homeContactSuccessMsg').textContent = data.message;
                                    }
                                    form.reset();
                                    submitBtn.disabled = false;
                                    submitBtn.innerHTML = originalBtnHtml;
                                    alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                                })
                                .catch(error => {
                                    submitBtn.disabled = false;
                                    submitBtn.innerHTML = originalBtnHtml;
                                    if (error && error.errors) {
                                        const firstErr = Object.values(error.errors)[0][0];
                                        alert(firstErr);
                                    } else if (error && error.message) {
                                        alert(error.message);
                                    } else {
                                        form.submit();
                                    }
                                });
                            });
                        }
                    });
                </script>

            </section>

            <section class="section-team h-1 tf-spacing-2">
                <div class="tf-container">
                    <div class="heading-section mb-70 text-center">
                        <h6 class="sub-title mb-10 text-anime">
                            Meet Our Clinical Research Team
                        </h6>
                        <h2 class="title text-anime">
                            Leading Clinical Research Professionals
                            <br>at Your Service
                        </h2>
                    </div>
                </div>
                <div class="tf-container">
                    <div class="swiper tf-swiper sw-team" data-swiper='{
                        "slidesPerView": 1,
                        "spaceBetween": 10,
                        "pagination": { "el": ".sw-pagination-team", "clickable": true },
                        "breakpoints": {
                            "575": { "slidesPerView": 2, "slidesPerGroup": 2, "spaceBetween": 0},
                            "991": { "slidesPerView": 3, "slidesPerGroup": 1, "spaceBetween": 0},
                            "1150": { "slidesPerView": 4, "slidesPerGroup": 1,"spaceBetween": 0}
                            }
                        }'>
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="team-item hover-img px-mobile-sm">
                                    <div class="top-item">
                                        <h5 class="name-team">
                                            <a href="#">Rafael D. Bratcher</a>
                                        </h5>
                                        <a href="#" class="position">
                                            Neurologist
                                        </a>
                                    </div>
                                    <a href="#" class="image" style="margin-bottom: 0;">
                                        <img src="{{ asset('image/team-item/team-item-1.jpg') }}" data-src="{{ asset('image/team-item/team-item-1.jpg') }}" alt="" class="lazyload">
                                    </a>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="team-item hover-img px-mobile-sm">
                                    <div class="top-item">
                                        <h5 class="name-team">
                                            <a href="#">Santiago K. Wilson</a>
                                        </h5>
                                        <a href="#" class="position">
                                            Senior Dentist
                                        </a>
                                    </div>
                                    <a href="#" class="image" style="margin-bottom: 0;">
                                        <img src="{{ asset('image/team-item/team-item-2.jpg') }}" data-src="{{ asset('image/team-item/team-item-2.jpg') }}" alt="" class="lazyload">
                                    </a>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="team-item hover-img px-mobile-sm">
                                    <div class="top-item">
                                        <h5 class="name-team">
                                            <a href="#">Micheal C. Simmons</a>
                                        </h5>
                                        <a href="#" class="position">
                                            Medicine Specialist
                                        </a>
                                    </div>
                                    <a href="#" class="image" style="margin-bottom: 0;">
                                        <img src="{{ asset('image/team-item/team-item-3.jpg') }}" data-src="{{ asset('image/team-item/team-item-3.jpg') }}" alt="" class="lazyload">
                                    </a>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="team-item hover-img px-mobile-sm">
                                    <div class="top-item">
                                        <h5 class="name-team">
                                            <a href="#">Columbus A. Davis</a>
                                        </h5>
                                        <a href="#" class="position">
                                            Neuro Surgeon
                                        </a>
                                    </div>
                                    <a href="#" class="image" style="margin-bottom: 0;">
                                        <img src="{{ asset('image/team-item/team-item-4.jpg') }}" data-src="{{ asset('image/team-item/team-item-4.jpg') }}" alt="" class="lazyload">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="sw-pagination-team sw-pagination d-xl-none mt-15 justify-content-center"></div>
                </div>
            </section>

            <!-- Client & Sponsor Testimonials (Scrollable Modern Carousel - No Video / No Image) -->
            <section class="section-testimonials h-1">
                <style>
                    .section-testimonials.h-1 {
                        background: #F8FAFC;
                        padding: 88px 0;
                        margin: 0;
                        overflow: hidden;
                        border-top: 1px solid #E2E8F0;
                        border-bottom: 1px solid #E2E8F0;
                    }
                    .testi-header-row {
                        display: flex;
                        align-items: flex-end;
                        justify-content: space-between;
                        gap: 24px;
                        margin-bottom: 40px;
                        flex-wrap: wrap;
                    }
                    .testi-header-copy {
                        flex: 1 1 540px;
                        max-width: 720px;
                    }
                    .testi-nav-group {
                        display: flex;
                        align-items: center;
                        gap: 10px;
                        flex-shrink: 0;
                    }
                    .testi-nav-btn {
                        width: 48px;
                        height: 48px;
                        border-radius: 50%;
                        border: 1.5px solid #CBD5E1 !important;
                        background: #FFFFFF !important;
                        color: #0A1C32 !important;
                        display: inline-flex !important;
                        align-items: center !important;
                        justify-content: center !important;
                        cursor: pointer !important;
                        transition: all 0.25s ease !important;
                        box-shadow: 0 2px 8px rgba(10, 28, 50, 0.06);
                        padding: 0;
                        outline: none;
                        user-select: none;
                        -webkit-user-select: none;
                        position: relative;
                        z-index: 2;
                    }
                    .testi-nav-btn svg {
                        width: 20px;
                        height: 20px;
                        color: #0A1C32 !important;
                        stroke: #0A1C32 !important;
                        transition: stroke 0.2s ease, transform 0.2s ease;
                        display: block;
                    }
                    .testi-nav-btn:hover {
                        background: #0077C8 !important;
                        border-color: #0077C8 !important;
                        box-shadow: 0 6px 18px rgba(0, 119, 200, 0.32) !important;
                        transform: translateY(-2px);
                    }
                    .testi-nav-btn:hover svg {
                        color: #FFFFFF !important;
                        stroke: #FFFFFF !important;
                    }
                    .testi-nav-btn:active {
                        transform: scale(0.95);
                    }
                    .testi-nav-btn.swiper-button-disabled {
                        opacity: 0.35;
                        cursor: not-allowed !important;
                        pointer-events: none;
                        box-shadow: none;
                        transform: none !important;
                    }
                    .sw-testimonials-slider {
                        padding: 8px 4px 14px;
                        margin: -8px -4px 0;
                    }
                    .sw-testimonials-slider .swiper-wrapper {
                        align-items: stretch;
                    }
                    .sw-testimonials-slider .swiper-slide {
                        height: auto;
                        display: flex;
                    }
                    .testi-card {
                        width: 100%;
                        background: #FFFFFF;
                        border: 1px solid #E2E8F0;
                        border-radius: 20px;
                        padding: 32px 28px;
                        display: flex;
                        flex-direction: column;
                        justify-content: space-between;
                        box-shadow: 0 4px 20px rgba(10, 28, 50, 0.04);
                        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
                    }
                    .testi-card:hover {
                        transform: translateY(-4px);
                        box-shadow: 0 12px 28px rgba(10, 28, 50, 0.08);
                        border-color: #CBD5E1;
                    }
                    .sw-pagination-testi {
                        position: static !important;
                        margin-top: 28px !important;
                        display: flex !important;
                        align-items: center;
                        justify-content: center;
                        gap: 8px;
                    }
                    .sw-pagination-testi .swiper-pagination-bullet {
                        width: 10px;
                        height: 10px;
                        background: #94A3B8;
                        opacity: 0.5;
                        transition: all 0.25s ease;
                        margin: 0 !important;
                    }
                    .sw-pagination-testi .swiper-pagination-bullet-active {
                        width: 28px;
                        border-radius: 6px;
                        background: #0077C8 !important;
                        opacity: 1;
                    }
                    @media (max-width: 991px) {
                        .section-testimonials.h-1 {
                            padding: 60px 0;
                        }
                        .testi-header-row {
                            margin-bottom: 30px;
                            gap: 18px;
                        }
                    }
                </style>
                <div class="tf-container">
                    <div class="testi-header-row">
                        <div class="testi-header-copy">
                            <div class="heading-section" style="margin-bottom: 0;">
                                <div class="services-cat-badge" style="display: inline-flex; align-items: center; gap: 8px; padding: 5px 16px; background: rgba(0, 119, 200, 0.08); color: var(--primary); border-radius: 999px; font-size: 13px; font-weight: 700; margin-bottom: 12px;">
                                    <i class="icon-star" style="color: #F59E0B;"></i>
                                    <span>Sponsor &amp; Investigator Endorsements</span>
                                </div>
                                <h2 class="title text-anime" style="margin-bottom: 10px;">
                                    Trusted by Global Clinical Sponsors &amp; Innovators
                                </h2>
                                <p class="desc" style="max-width: 640px; margin: 0; color: #64748B; font-size: 15.5px; line-height: 1.65;">
                                    Real-world industry feedback on Clineva's protocol execution speed, regulatory audit readiness, and bioanalytical PK/PD data integrity.
                                </p>
                            </div>
                        </div>
                        <div class="testi-nav-group">
                            <button type="button" class="testi-nav-btn testi-prev" aria-label="Previous Testimonial">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                                </svg>
                            </button>
                            <button type="button" class="testi-nav-btn testi-next" aria-label="Next Testimonial">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M12 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="swiper tf-swiper sw-testimonials-slider" data-swiper='{
                        "slidesPerView": 1,
                        "spaceBetween": 24,
                        "loop": true,
                        "autoplay": { "delay": 5000, "disableOnInteraction": false },
                        "speed": 750,
                        "navigation": {
                            "nextEl": ".testi-next",
                            "prevEl": ".testi-prev"
                        },
                        "pagination": {
                            "el": ".sw-pagination-testi",
                            "clickable": true
                        },
                        "breakpoints": {
                            "768": { "slidesPerView": 2, "spaceBetween": 24 },
                            "1200": { "slidesPerView": 3, "spaceBetween": 28 }
                        }
                    }'>
                        <div class="swiper-wrapper">
                            <!-- Slide 1 -->
                            <div class="swiper-slide" style="height: auto;">
                                <div class="testi-card">
                                    <div>
                                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                                            <div class="rating flex" style="gap: 3px;">
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                            </div>
                                            <span style="font-size: 11px; font-weight: 700; background: #ECFDF5; color: #059669; padding: 3px 9px; border-radius: 999px;">
                                                Phase II Oncology
                                            </span>
                                        </div>
                                        <h4 style="font-size: 17.5px; font-weight: 700; color: #0A1C32; margin-bottom: 12px; line-height: 1.4;">
                                            &ldquo;Flawless Protocol Execution &amp; High-Speed SDV&rdquo;
                                        </h4>
                                        <p style="font-size: 14px; line-height: 1.7; color: #475569; margin-bottom: 22px;">
                                            Clineva managed our Phase II multi-center clinical trial with exceptional precision. Site initiation was completed 3 weeks ahead of schedule, with real-time SDV and query resolution exceeding global audit benchmarks.
                                        </p>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 14px; padding-top: 18px; border-top: 1px solid #F1F5F9;">
                                        <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #0077C8, #005FA3); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0;">
                                            RV
                                        </div>
                                        <div>
                                            <div style="font-size: 15px; font-weight: 700; color: #0A1C32;">Dr. Rajesh Varma</div>
                                            <div style="font-size: 12px; color: #64748B;">VP, Clinical Operations &bull; Global BioPharma</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Slide 2 -->
                            <div class="swiper-slide" style="height: auto;">
                                <div class="testi-card">
                                    <div>
                                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                                            <div class="rating flex" style="gap: 3px;">
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                            </div>
                                            <span style="font-size: 11px; font-weight: 700; background: #EFF6FF; color: #1D4ED8; padding: 3px 9px; border-radius: 999px;">
                                                CDSCO &amp; GCP Audit
                                            </span>
                                        </div>
                                        <h4 style="font-size: 17.5px; font-weight: 700; color: #0A1C32; margin-bottom: 12px; line-height: 1.4;">
                                            &ldquo;Uncompromising Quality &amp; Regulatory Intelligence&rdquo;
                                        </h4>
                                        <p style="font-size: 14px; line-height: 1.7; color: #475569; margin-bottom: 22px;">
                                            The regulatory intelligence and GCP compliance standards demonstrated by Clineva were exemplary. Their inspection-ready TMF architecture and zero-critical-finding audits gave our executive committee complete confidence.
                                        </p>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 14px; padding-top: 18px; border-top: 1px solid #F1F5F9;">
                                        <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #0EA5E9, #0284C7); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0;">
                                            EM
                                        </div>
                                        <div>
                                            <div style="font-size: 15px; font-weight: 700; color: #0A1C32;">Elena Martinez</div>
                                            <div style="font-size: 12px; color: #64748B;">Head of Regulatory Affairs &bull; European Sponsor</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Slide 3 -->
                            <div class="swiper-slide" style="height: auto;">
                                <div class="testi-card">
                                    <div>
                                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                                            <div class="rating flex" style="gap: 3px;">
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                            </div>
                                            <span style="font-size: 11px; font-weight: 700; background: #FAF5FF; color: #7E22CE; padding: 3px 9px; border-radius: 999px;">
                                                BA/BE &amp; PK Assays
                                            </span>
                                        </div>
                                        <h4 style="font-size: 17.5px; font-weight: 700; color: #0A1C32; margin-bottom: 12px; line-height: 1.4;">
                                            &ldquo;High-Throughput LC-MS/MS Bioanalysis on Schedule&rdquo;
                                        </h4>
                                        <p style="font-size: 14px; line-height: 1.7; color: #475569; margin-bottom: 22px;">
                                            Our complex generic BA/BE program required sensitive bioanalytical assay validation with rapid turnaround. Clineva's method development, sample throughput, and statistical PK reporting were world-class and delivered on time.
                                        </p>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 14px; padding-top: 18px; border-top: 1px solid #F1F5F9;">
                                        <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #6366F1, #4F46E5); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0;">
                                            AK
                                        </div>
                                        <div>
                                            <div style="font-size: 15px; font-weight: 700; color: #0A1C32;">Dr. Arun Kulkarni</div>
                                            <div style="font-size: 12px; color: #64748B;">Director, Clinical Pharmacology &bull; Novasyn Labs</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Slide 4 -->
                            <div class="swiper-slide" style="height: auto;">
                                <div class="testi-card">
                                    <div>
                                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                                            <div class="rating flex" style="gap: 3px;">
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                            </div>
                                            <span style="font-size: 11px; font-weight: 700; background: #FEF3C7; color: #B45309; padding: 3px 9px; border-radius: 999px;">
                                                Phase III Pivotal
                                            </span>
                                        </div>
                                        <h4 style="font-size: 17.5px; font-weight: 700; color: #0A1C32; margin-bottom: 12px; line-height: 1.4;">
                                            &ldquo;Seamless Extension of Our Sponsor Team&rdquo;
                                        </h4>
                                        <p style="font-size: 14px; line-height: 1.7; color: #475569; margin-bottom: 22px;">
                                            From ethical committee submissions through database lock, Clineva's clinical project managers operated as a seamless extension of our team. Protocol compliance and patient safety monitoring were second to none.
                                        </p>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 14px; padding-top: 18px; border-top: 1px solid #F1F5F9;">
                                        <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #10B981, #059669); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0;">
                                            MV
                                        </div>
                                        <div>
                                            <div style="font-size: 15px; font-weight: 700; color: #0A1C32;">Dr. Marcus Vance</div>
                                            <div style="font-size: 12px; color: #64748B;">Chief Medical Officer &bull; Celesta Therapeutics USA</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Slide 5 -->
                            <div class="swiper-slide" style="height: auto;">
                                <div class="testi-card">
                                    <div>
                                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                                            <div class="rating flex" style="gap: 3px;">
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                            </div>
                                            <span style="font-size: 11px; font-weight: 700; background: #FCE7F3; color: #BE185D; padding: 3px 9px; border-radius: 999px;">
                                                Principal Investigator
                                            </span>
                                        </div>
                                        <h4 style="font-size: 17.5px; font-weight: 700; color: #0A1C32; margin-bottom: 12px; line-height: 1.4;">
                                            &ldquo;Benchmark Experience for Clinical Trial Sites&rdquo;
                                        </h4>
                                        <p style="font-size: 14px; line-height: 1.7; color: #475569; margin-bottom: 22px;">
                                            Working alongside Clineva's CRAs has been a benchmark experience. Patient enrollment targets were met ahead of time, ICF documentation was rigorous, and investigational product accountability was maintained impeccably.
                                        </p>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 14px; padding-top: 18px; border-top: 1px solid #F1F5F9;">
                                        <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #EC4899, #DB2777); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0;">
                                            AS
                                        </div>
                                        <div>
                                            <div style="font-size: 15px; font-weight: 700; color: #0A1C32;">Prof. Anita Sen</div>
                                            <div style="font-size: 12px; color: #64748B;">Principal Investigator &bull; Apex Multispecialty Hospital</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Slide 6 -->
                            <div class="swiper-slide" style="height: auto;">
                                <div class="testi-card">
                                    <div>
                                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                                            <div class="rating flex" style="gap: 3px;">
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                                <i class="icon-star" style="color: #F59E0B; font-size: 15px;"></i>
                                            </div>
                                            <span style="font-size: 11px; font-weight: 700; background: #E0E7FF; color: #4338CA; padding: 3px 9px; border-radius: 999px;">
                                                Pharmacovigilance
                                            </span>
                                        </div>
                                        <h4 style="font-size: 17.5px; font-weight: 700; color: #0A1C32; margin-bottom: 12px; line-height: 1.4;">
                                            &ldquo;Robust Safety Reporting &amp; Expedited Filings&rdquo;
                                        </h4>
                                        <p style="font-size: 14px; line-height: 1.7; color: #475569; margin-bottom: 22px;">
                                            Clineva's medical review and safety reporting infrastructure allowed our expedited SUSAR filings to proceed without a single query. Their 24/7 medical monitoring support is thoroughly reliable and CDSCO compliant.
                                        </p>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 14px; padding-top: 18px; border-top: 1px solid #F1F5F9;">
                                        <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #8B5CF6, #6D28D9); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0;">
                                            DH
                                        </div>
                                        <div>
                                            <div style="font-size: 15px; font-weight: 700; color: #0A1C32;">Dr. David Holbrook</div>
                                            <div style="font-size: 12px; color: #64748B;">Senior Director, Pharmacovigilance &bull; Nordic Biotech</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="sw-pagination-testi sw-pagination"></div>
                </div>
            </section>

            @if(isset($latestBlogs) && $latestBlogs->isNotEmpty())
            <!-- Knowledge Hub & Research / Our Blogs (Dynamic from DB - Auto-hides if empty) -->
            <section class="section-blog h-1 tf-spacing-2">
                <div class="tf-container">
                    <div class="heading-section mb-50 text-center">
                        <div class="services-cat-badge" style="display: inline-flex; align-items: center; gap: 8px; padding: 5px 16px; background: #E6F4F6; color: var(--primary); border-radius: 999px; font-size: 13px; font-weight: 700; margin-bottom: 12px;">
                            <i class="icon-file-word"></i>
                            <span>Our Blogs</span>
                        </div>
                        <h2 class="title text-anime">
                            Knowledge Hub &amp; Research Insights
                        </h2>
                        <p class="desc" style="max-width: 650px; margin: 10px auto 0; color: #64748B; font-size: 15.5px;">
                            Authoritative whitepapers, protocol methodologies, CDSCO regulatory advisories, and bioanalytical PK/PD insights from Clineva scientific experts.
                        </p>
                    </div>
                </div>
                <div class="tf-container">
                    <div class="row rg-30">
                        @php
                            $primaryBlog = $latestBlogs->first();
                            $sideBlogs = $latestBlogs->slice(1, 3);
                        @endphp

                        @if($primaryBlog)
                        <div class="{{ $sideBlogs->isNotEmpty() ? 'col-lg-6' : 'col-lg-8 mx-auto' }}">
                            <div class="tf-post-grid style-absolute">
                                <a href="{{ route('blog.details', ['slug' => $primaryBlog->slug]) }}" class="image">
                                    <img src="{{ $primaryBlog->featured_image ?: asset('image/blog/tf-post-absolute-1.jpg') }}" alt="{{ $primaryBlog->title }}">
                                </a>
                                <div class="tf-grid-post-content px-mobile-sm">
                                    <a href="{{ route('blog.details', ['slug' => $primaryBlog->slug]) }}" class="title-post">
                                        {{ $primaryBlog->title }}
                                    </a>
                                    <ul class="post-metas style-2 flex-wrap">
                                        @if($primaryBlog->category_name)
                                            <li class="metas-item"><a href="{{ route('blog', ['category' => $primaryBlog->category]) }}">{{ $primaryBlog->category_name }}</a></li>
                                        @endif
                                        <li class="metas-item"><span>{{ $primaryBlog->published_at ? $primaryBlog->published_at->format('d M Y') : $primaryBlog->created_at->format('d M Y') }}</span></li>
                                        <li class="metas-item"><span>{{ $primaryBlog->read_time ?: '5 min read' }}</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($sideBlogs->isNotEmpty())
                        <div class="col-lg-6">
                            <div class="list-post">
                                @foreach($sideBlogs as $blog)
                                <div class="tf-post-list style-small small-2 hover-img">
                                    <a href="{{ route('blog.details', ['slug' => $blog->slug]) }}" class="image">
                                        <img src="{{ $blog->featured_image ?: asset('image/blog/tf-port-grid-1.jpg') }}" alt="{{ $blog->title }}" class="lazyload">
                                    </a>
                                    <div class="post-content px-mobile-sm">
                                        <h5>
                                            <a href="{{ route('blog.details', ['slug' => $blog->slug]) }}" class="name-post">
                                                {{ $blog->title }}
                                            </a>
                                        </h5>
                                        <ul class="post-metas style-2">
                                            @if($blog->category_name)
                                                <li class="metas-item"><a href="{{ route('blog', ['category' => $blog->category]) }}">{{ $blog->category_name }}</a></li>
                                            @endif
                                            <li class="metas-item"><span>{{ $blog->published_at ? $blog->published_at->format('d M Y') : $blog->created_at->format('d M Y') }}</span></li>
                                            <li class="metas-item"><span>{{ $blog->read_time ?: '5 min read' }}</span></li>
                                        </ul>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="text-center mt-50">
                        <a href="{{ route('blog') }}" class="tf-btn" style="background: var(--primary); color: #fff; padding: 14px 34px; border-radius: 999px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px;">
                            <span>Explore All Clinical Insights &amp; Articles</span>
                            <i class="icon-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </section>
            @endif

            <!-- Dynamic Sponsor Consultation CTA with Location & Map Widget -->
            @include('components.cta-section')
        </div>


@endsection
