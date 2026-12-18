<!-- Dynamic Clineva CTA & Location Section -->
<style>
    .clineva-cta-block {
        position: relative;
        background: linear-gradient(135deg, #0A1C32 0%, #0E294B 50%, #004F8A 100%);
        border-radius: 20px;
        padding: 50px 48px;
        color: #FFFFFF;
        overflow: hidden;
        margin: 50px 0;
        box-shadow: 0 20px 40px rgba(10, 28, 50, 0.25);
    }
    .clineva-cta-block::before {
        content: "";
        position: absolute;
        top: -100px;
        right: -100px;
        width: 350px;
        height: 350px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.18) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }
    .clineva-cta-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #38BDF8;
        background: rgba(56, 189, 248, 0.15);
        border: 1px solid rgba(56, 189, 248, 0.3);
        padding: 5px 14px;
        border-radius: 999px;
        margin-bottom: 16px;
    }
    .clineva-cta-title {
        font-size: 32px;
        font-weight: 800;
        line-height: 1.25;
        color: #FFFFFF;
        margin-bottom: 14px;
        letter-spacing: -0.3px;
    }
    .clineva-cta-desc {
        font-size: 15.5px;
        line-height: 1.7;
        color: #CBD5E1;
        margin-bottom: 28px;
        max-width: 620px;
    }
    .clineva-map-card {
        width: 100%;
        display: block;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 16px;
        padding: 16px;
        backdrop-filter: blur(10px);
        transition: transform 0.3s ease, border-color 0.3s ease;
    }
    .clineva-map-card:hover {
        border-color: rgba(56, 189, 248, 0.4);
        transform: translateY(-2px);
    }
    .clineva-map-frame {
        width: 100% !important;
        min-width: 100% !important;
        max-width: 100% !important;
        height: 200px !important;
        border: 0 !important;
        border-radius: 10px;
        display: block !important;
    }
    .clineva-cta-actions {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }
    .clineva-btn-primary {
        background: #0077C8;
        color: #FFFFFF !important;
        padding: 13px 26px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.25s ease;
        box-shadow: 0 4px 14px rgba(0, 119, 200, 0.4);
    }
    .clineva-btn-primary:hover {
        background: #005FA3;
        transform: translateY(-2px);
    }
    .clineva-btn-secondary {
        background: rgba(255, 255, 255, 0.12);
        color: #FFFFFF !important;
        border: 1px solid rgba(255, 255, 255, 0.25);
        padding: 13px 24px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.25s ease;
    }
    .clineva-btn-secondary:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: #FFFFFF;
        transform: translateY(-2px);
    }
    @media (max-width: 991px) {
        .clineva-cta-block {
            padding: 28px 20px;
            margin: 30px 0;
        }
        .clineva-cta-title {
            font-size: 24px;
        }
        .clineva-map-frame {
            height: 240px;
        }
    }
    @media (max-width: 767px) {
        .clineva-cta-block {
            padding: 24px 0 0;
            border-radius: 16px;
            margin: 24px 0;
        }
        .clineva-cta-block .col-lg-7 {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
        .clineva-cta-block .col-lg-5 {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .clineva-cta-title {
            font-size: 22px;
        }
        .clineva-map-card {
            padding: 14px 0 0;
            border-radius: 0 0 16px 16px;
            border-left: 0;
            border-right: 0;
            border-bottom: 0;
        }
        .clineva-map-card-head {
            padding: 0 16px;
        }
        .clineva-map-card-addr {
            padding: 10px 16px 14px;
        }
        .clineva-map-frame {
            width: 100% !important;
            height: 260px !important;
            border-radius: 0;
        }
    }
    @media (max-width: 575px) {
        .clineva-btn-primary,
        .clineva-btn-secondary {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="tf-container">
    <div class="clineva-cta-block">
        <div class="row align-items-center g-4">
            
            <!-- Left: Headline, Subtitle & Action Buttons -->
            <div class="col-lg-7">
                <span class="clineva-cta-badge">
                    <i class="icon-location-dot"></i> {{ $siteSettings['cta_location_badge'] ?? 'Vikhroli (East), Mumbai, India' }}
                </span>
                
                <h2 class="clineva-cta-title">
                    {{ $siteSettings['cta_title'] ?? 'Accelerate Your Clinical Studies with Clineva' }}
                </h2>
                
                <p class="clineva-cta-desc">
                    {{ $siteSettings['cta_subtitle'] ?? 'Partner with our GCP-compliant CRO network for Phase I–IV trials, bioanalytical studies, BA/BE testing, and CDSCO regulatory intelligence.' }}
                </p>

                <div class="clineva-cta-actions">
                    <a href="{{ $siteSettings['cta_btn_url'] ?? route('contact') }}" class="clineva-btn-primary">
                        <span>{{ $siteSettings['cta_btn_text'] ?? 'Schedule Sponsor Consultation' }}</span>
                        <i class="icon-arrow-right"></i>
                    </a>
                    
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone'] ?? '+919870484499') }}" class="clineva-btn-secondary">
                        <i class="icon-phone"></i>
                        <span>{{ $siteSettings['cta_secondary_btn_text'] ?? 'Call Our Scientists' }}</span>
                    </a>
                </div>
            </div>

            <!-- Right: Interactive Location & Google Map Widget -->
            <div class="col-lg-5">
                <div class="clineva-map-card">
                    <div class="clineva-map-card-head" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px; margin-bottom: 10px;">
                        <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #38BDF8; letter-spacing: 0.5px;">
                            <i class="icon-map-pin"></i> Research Headquarters
                        </span>
                        <a href="{{ $siteSettings['google_map_directions_url'] ?? 'https://maps.google.com/?q=Shop+No.+10,+Patidar+Complex,+Kannawmar+Nagar+2,+Vikhroli+East,+Mumbai+400083' }}" target="_blank" rel="noopener" style="font-size: 12px; color: #FFFFFF; font-weight: 700; text-decoration: underline;">
                            Get Directions &rarr;
                        </a>
                    </div>
                    
                    <iframe class="clineva-map-frame" 
                            src="{{ $siteSettings['google_map_embed'] ?? 'https://maps.google.com/maps?q=Shop+No.+10,+Patidar+Complex,+Kannawmar+Nagar+2,+Vikhroli+East,+Mumbai+400083&t=&z=15&ie=UTF8&iwloc=&output=embed' }}" 
                            width="100%"
                            height="260"
                            style="width: 100% !important; border: 0; display: block;"
                            allow="fullscreen"
                            allowfullscreen="" 
                            referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                    <div class="clineva-map-card-addr" style="margin-top: 10px; font-size: 12px; color: #CBD5E1; line-height: 1.4;">
                        {{ $siteSettings['contact_address'] ?? 'Shop No.: 10, Patidar Complex, Kannawmar Nagar (2), Vikhroli (East), Mumbai 400083' }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
