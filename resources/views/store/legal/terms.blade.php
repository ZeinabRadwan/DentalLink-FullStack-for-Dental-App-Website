@extends('store.layouts.app')

@section('content')
@php
    $sections = [
        ['id' => 'about', 'n' => '01', 'title' => 'About Dental Link'],
        ['id' => 'website-use', 'n' => '02', 'title' => 'Website Use'],
        ['id' => 'products', 'n' => '03', 'title' => 'Product Information'],
        ['id' => 'pricing', 'n' => '04', 'title' => 'Pricing'],
        ['id' => 'orders', 'n' => '05', 'title' => 'Orders'],
        ['id' => 'availability', 'n' => '06', 'title' => 'Availability'],
        ['id' => 'brands', 'n' => '07', 'title' => 'Official Brands'],
        ['id' => 'ip', 'n' => '08', 'title' => 'Intellectual Property'],
        ['id' => 'links', 'n' => '09', 'title' => 'External Links'],
        ['id' => 'accounts', 'n' => '10', 'title' => 'User Accounts'],
        ['id' => 'reviews', 'n' => '11', 'title' => 'Reviews & User Content'],
        ['id' => 'liability', 'n' => '12', 'title' => 'Limitation of Liability'],
        ['id' => 'privacy', 'n' => '13', 'title' => 'Privacy'],
        ['id' => 'changes', 'n' => '14', 'title' => 'Changes to These Terms'],
        ['id' => 'distributor', 'n' => '15', 'title' => 'Distributor Notes'],
        ['id' => 'contact', 'n' => '16', 'title' => 'Contact Us'],
    ];
@endphp

<div class="dl-policy" data-dl-policy>
    <aside class="dl-policy-brand">
        <div class="dl-policy-brand__bg" style="background-image: url('{{ asset('bg2.png') }}')"></div>
        <div class="dl-policy-brand__veil"></div>
        <div class="dl-policy-brand__inner">
            <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="dl-policy-brand__logo">
            <p class="dl-policy-brand__eyebrow">{{ __('Legal') }}</p>
            <h1 class="dl-policy-brand__title">{{ __('Terms & Conditions') }}</h1>
            <p class="dl-policy-brand__text">Please read these terms carefully before using the Dental Link website.</p>
            <p class="dl-policy-brand__meta">{{ __('Last Updated') }} · {{ __('July 2026') }}</p>

            <nav class="dl-policy-nav" aria-label="{{ __('Table of Contents') }}">
                @foreach ($sections as $section)
                    <a href="#{{ $section['id'] }}" class="dl-policy-nav__link" data-policy-link data-section="{{ $section['id'] }}">
                        <span>{{ $section['n'] }}</span>
                        <span>{{ $section['title'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
    </aside>

    <main class="dl-policy-main">
        <p class="dl-policy-lead">
            Welcome to Dental Link. By accessing or using our website, you agree to comply with these Terms &amp; Conditions. If you do not agree with any part of these terms, please refrain from using our website.
        </p>

        <section id="about" class="dl-policy-sec" data-policy-sec>
            <h2><span>01</span> About Dental Link</h2>
            <p>Dental Link is a professional distributor of dental supplies, equipment, and consumable materials from selected international brands. Our website is intended to provide product information, company details, and communication channels for dental professionals and healthcare organizations.</p>
        </section>

        <section id="website-use" class="dl-policy-sec" data-policy-sec>
            <h2><span>02</span> Website Use</h2>
            <p>You agree to use this website only for lawful purposes and in a manner that does not infringe the rights of others or restrict their use of the website.</p>
            <p>You agree not to:</p>
            <ul>
                <li>Misuse or interfere with the website</li>
                <li>Attempt unauthorized access to any part of the website</li>
                <li>Upload malicious software or harmful content</li>
                <li>Copy or reproduce website content without permission</li>
            </ul>
        </section>

        <section id="products" class="dl-policy-sec" data-policy-sec>
            <h2><span>03</span> Product Information</h2>
            <p>We strive to ensure that all product descriptions, specifications, and images are accurate. However:</p>
            <ul>
                <li>Product images are for illustration purposes only</li>
                <li>Packaging may vary depending on the manufacturer</li>
                <li>Specifications may change without prior notice</li>
                <li>Availability is subject to stock</li>
            </ul>
            <p class="dl-policy-note">Dental Link reserves the right to modify or discontinue products at any time.</p>
        </section>

        <section id="pricing" class="dl-policy-sec" data-policy-sec>
            <h2><span>04</span> Pricing</h2>
            <p>If product prices are displayed:</p>
            <ul>
                <li>Prices may change without prior notice</li>
                <li>Promotional offers are available for limited periods</li>
                <li>Taxes and shipping fees may be applied separately where applicable</li>
            </ul>
            <p class="dl-policy-note">Dental Link reserves the right to correct pricing errors.</p>
        </section>

        <section id="orders" class="dl-policy-sec" data-policy-sec>
            <h2><span>05</span> Orders</h2>
            <p>Submitting an order or inquiry through the website does not guarantee acceptance. Orders are considered confirmed only after review and approval by Dental Link.</p>
            <p>Dental Link reserves the right to refuse or cancel any order due to:</p>
            <ul>
                <li>Product unavailability</li>
                <li>Pricing errors</li>
                <li>Incorrect customer information</li>
                <li>Suspected fraudulent activity</li>
            </ul>
        </section>

        <section id="availability" class="dl-policy-sec" data-policy-sec>
            <h2><span>06</span> Availability</h2>
            <p>Some products may become temporarily unavailable without prior notice. Dental Link cannot guarantee continuous availability of every listed product.</p>
        </section>

        <section id="brands" class="dl-policy-sec" data-policy-sec>
            <h2><span>07</span> Official Brands</h2>
            <p>Dental Link is an official distributor of selected international dental brands. All trademarks, logos, and brand names displayed on this website remain the property of their respective owners. Their appearance does not transfer ownership or intellectual property rights.</p>
        </section>

        <section id="ip" class="dl-policy-sec" data-policy-sec>
            <h2><span>08</span> Intellectual Property</h2>
            <p>Unless otherwise stated, all website content—including design, graphics, images, icons, text, layout, company logo, and marketing materials—is the property of Dental Link and protected by applicable intellectual property laws.</p>
            <p class="dl-policy-note">No content may be copied, modified, republished, or distributed without written permission.</p>
        </section>

        <section id="links" class="dl-policy-sec" data-policy-sec>
            <h2><span>09</span> External Links</h2>
            <p>Our website may contain links to third-party websites. Dental Link is not responsible for the content, availability, or privacy practices of external websites.</p>
        </section>

        <section id="accounts" class="dl-policy-sec" data-policy-sec>
            <h2><span>10</span> User Accounts</h2>
            <p>If you create an account, you are responsible for maintaining the confidentiality of your login credentials, providing accurate information, and all activities performed under your account.</p>
            <p>Dental Link reserves the right to suspend or terminate accounts that violate these Terms.</p>
        </section>

        <section id="reviews" class="dl-policy-sec" data-policy-sec>
            <h2><span>11</span> Reviews &amp; User Content</h2>
            <p>Users may submit reviews or feedback. By submitting content, you agree that the information is accurate, does not violate any law, and does not contain offensive or misleading material.</p>
            <p>Dental Link reserves the right to remove any submitted content without notice.</p>
        </section>

        <section id="liability" class="dl-policy-sec" data-policy-sec>
            <h2><span>12</span> Limitation of Liability</h2>
            <p>Dental Link shall not be liable for any indirect, incidental, or consequential damages arising from website interruptions, product availability, technical errors, or third-party services.</p>
            <p>Our liability shall be limited to the maximum extent permitted by applicable law.</p>
        </section>

        <section id="privacy" class="dl-policy-sec" data-policy-sec>
            <h2><span>13</span> Privacy</h2>
            <p>Your use of this website is also governed by our Privacy Policy. By using this website, you consent to the collection and use of information as described in that policy.</p>
        </section>

        <section id="changes" class="dl-policy-sec" data-policy-sec>
            <h2><span>14</span> Changes to These Terms</h2>
            <p>Dental Link reserves the right to modify these Terms &amp; Conditions at any time. Updated versions will be published on this page with the latest revision date. Continued use of the website constitutes acceptance of the revised Terms.</p>
        </section>

        <section id="distributor" class="dl-policy-sec" data-policy-sec>
            <h2><span>15</span> Distributor Notes</h2>
            <p><strong>Product Availability</strong> — Products displayed represent brands officially distributed by Dental Link. Some products may require direct inquiry for availability or pricing.</p>
            <p><strong>Professional Use</strong> — Products are intended for licensed dental professionals, clinics, hospitals, laboratories, and authorized healthcare providers.</p>
            <p><strong>Images and Specifications</strong> — Images, colors, packaging, and technical specifications may differ slightly from actual products due to manufacturer updates or regional variations.</p>
        </section>

        <section id="contact" class="dl-policy-sec" data-policy-sec>
            <h2><span>16</span> {{ __('Contact Us') }}</h2>
            <p>If you have any questions regarding these Terms &amp; Conditions:</p>
            <div class="dl-policy-contact">
                <p class="dl-policy-contact__name">Dental Link</p>
                <p>امام كلية طب الأسنان – الأزاريطة – الإسكندرية – مصر</p>
                <p><a href="tel:01228806554">01228806554</a> · <a href="https://wa.me/201222674461" target="_blank" rel="noopener noreferrer">WhatsApp 01222674461</a></p>
                <p><a href="https://dentallink.co" target="_blank" rel="noopener noreferrer">dentallink.co</a></p>
                <a class="dl-policy-contact__btn" href="{{ route('support.create') }}">{{ __('Contact Support') }}</a>
            </div>
        </section>
    </main>
</div>
@endsection

@push('styles')
<style>
    .dl-policy {
        --p-red: #A11D1F;
        --p-ink: #1C1C1C;
        --p-muted: #5F6368;
        --p-line: #E6E8EC;
        width: 100%;
        margin: -1.5rem -1rem 0;
        min-height: 70vh;
        display: grid;
        grid-template-columns: 1fr;
        background: #fff;
        color: var(--p-ink);
        font-family: var(--store-font);
    }
    @media (min-width: 640px) {
        .dl-policy { margin-inline: -1.5rem; }
    }
    @media (min-width: 1024px) {
        .dl-policy {
            grid-template-columns: minmax(280px, 34%) 1fr;
            min-height: calc(100vh - 6rem);
            margin-bottom: -1.5rem;
        }
    }

    .dl-policy-brand {
        position: relative;
        overflow: hidden;
        color: #fff;
        min-height: 22rem;
    }
    @media (min-width: 1024px) {
        .dl-policy-brand {
            position: sticky;
            top: 5.75rem;
            height: calc(100vh - 5.75rem);
            min-height: 0;
            align-self: start;
        }
    }
    .dl-policy-brand__bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
    }
    .dl-policy-brand__veil {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(165deg, rgba(20, 8, 9, 0.55) 0%, rgba(161, 29, 31, 0.45) 48%, rgba(20, 8, 9, 0.78) 100%);
    }
    .dl-policy-brand__inner {
        position: relative;
        z-index: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        padding: 2rem 1.35rem 1.5rem;
    }
    @media (min-width: 1024px) {
        .dl-policy-brand__inner {
            padding: 2.25rem 1.75rem 1.75rem;
            overflow: hidden;
        }
    }
    .dl-policy-brand__logo {
        display: block;
        height: 4.75rem;
        width: auto;
        margin-bottom: 1.25rem;
        object-fit: contain;
        filter: drop-shadow(0 10px 24px rgba(0, 0, 0, 0.3));
    }
    @media (min-width: 1024px) {
        .dl-policy-brand__logo { height: 5.5rem; }
    }
    .dl-policy-brand__eyebrow {
        margin: 0 0 0.45rem;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.7);
    }
    .dl-policy-brand__title {
        margin: 0;
        font-family: var(--store-display);
        font-size: clamp(1.85rem, 3vw, 2.4rem);
        font-weight: 700;
        letter-spacing: -0.04em;
        line-height: 1.1;
    }
    .dl-policy-brand__text {
        margin: 0.85rem 0 0;
        font-size: 0.95rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.8);
    }
    .dl-policy-brand__meta {
        margin: 1rem 0 0;
        font-size: 0.78rem;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.65);
    }

    .dl-policy-nav {
        display: none;
    }
    @media (min-width: 1024px) {
        .dl-policy-nav {
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.18);
            overflow-y: auto;
            flex: 1;
            min-height: 0;
            padding-inline-end: 0.35rem;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.25) transparent;
        }
    }
    .dl-policy-nav__link {
        display: grid;
        grid-template-columns: 1.6rem 1fr;
        gap: 0.55rem;
        align-items: baseline;
        padding: 0.4rem 0.55rem;
        border-radius: 0.55rem;
        color: rgba(255, 255, 255, 0.68);
        text-decoration: none;
        font-size: 0.8rem;
        line-height: 1.35;
        transition: background 0.2s ease, color 0.2s ease;
    }
    .dl-policy-nav__link span:first-child {
        font-family: var(--store-display);
        font-weight: 700;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        opacity: 0.75;
    }
    .dl-policy-nav__link:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.1);
    }
    .dl-policy-nav__link.is-active {
        color: #fff;
        background: rgba(255, 255, 255, 0.16);
    }
    .dl-policy-nav__link.is-active span:first-child {
        color: #fff;
        opacity: 1;
    }

    .dl-policy-main {
        padding: 1.75rem 1.25rem 2.5rem;
        background: #FAFBFC;
    }
    @media (min-width: 768px) {
        .dl-policy-main {
            padding: 2.5rem 2.5rem 3.5rem;
        }
    }
    @media (min-width: 1200px) {
        .dl-policy-main {
            padding: 3rem 4rem 4rem;
        }
    }

    .dl-policy-lead {
        margin: 0 0 2rem;
        padding-bottom: 1.75rem;
        border-bottom: 1px solid var(--p-line);
        font-size: 1.08rem;
        line-height: 1.8;
        color: var(--p-muted);
    }

    .dl-policy-sec {
        margin: 0 0 2.25rem;
        padding: 0 0 2.15rem;
        border-bottom: 1px solid var(--p-line);
        scroll-margin-top: 7rem;
    }
    .dl-policy-sec:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .dl-policy-sec h2 {
        display: flex;
        align-items: baseline;
        gap: 0.75rem;
        margin: 0 0 0.9rem;
        font-family: var(--store-display);
        font-size: clamp(1.25rem, 2.2vw, 1.55rem);
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1.3;
        color: var(--p-ink);
    }
    .dl-policy-sec h2 span {
        flex-shrink: 0;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: var(--p-red);
    }
    .dl-policy-sec p {
        margin: 0 0 0.85rem;
        font-size: 1.02rem;
        line-height: 1.8;
        color: var(--p-muted);
    }
    .dl-policy-sec p:last-child { margin-bottom: 0; }
    .dl-policy-sec strong { color: var(--p-ink); }
    .dl-policy-sec ul {
        margin: 0.35rem 0 1rem;
        padding: 0;
        list-style: none;
        display: grid;
        gap: 0.5rem;
    }
    .dl-policy-sec li {
        position: relative;
        padding-inline-start: 1.15rem;
        font-size: 1rem;
        line-height: 1.65;
        color: var(--p-muted);
    }
    .dl-policy-sec li::before {
        content: '';
        position: absolute;
        inset-inline-start: 0;
        top: 0.6rem;
        width: 0.35rem;
        height: 0.35rem;
        border-radius: 9999px;
        background: var(--p-red);
    }
    .dl-policy-note {
        margin-top: 0.85rem !important;
        padding: 0.85rem 1rem;
        border-radius: 0.75rem;
        background: #FDF3F3;
        border-inline-start: 3px solid var(--p-red);
        color: #6B3B3D !important;
        font-size: 0.95rem !important;
    }

    .dl-policy-contact {
        margin-top: 1rem;
        padding: 1.35rem 1.25rem;
        border-radius: 1rem;
        background: #fff;
        border: 1px solid var(--p-line);
        box-shadow: 0 10px 30px rgba(28, 28, 28, 0.04);
    }
    .dl-policy-contact__name {
        margin: 0 0 0.65rem !important;
        font-family: var(--store-display);
        font-size: 1.1rem !important;
        font-weight: 700;
        color: var(--p-red) !important;
    }
    .dl-policy-contact p {
        margin: 0 0 0.45rem !important;
        font-size: 0.95rem !important;
        color: var(--p-ink) !important;
    }
    .dl-policy-contact a {
        color: var(--p-ink);
        font-weight: 600;
        text-decoration: none;
    }
    .dl-policy-contact a:hover { color: var(--p-red); }
    .dl-policy-contact__btn {
        display: inline-flex;
        margin-top: 1rem;
        padding: 0.7rem 1.2rem;
        border-radius: 0.75rem;
        background: linear-gradient(180deg, #B11F23, #891517);
        color: #fff !important;
        font-size: 0.875rem;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 10px 22px rgba(161, 29, 31, 0.28);
    }
    .dl-policy-contact__btn:hover {
        filter: brightness(1.05);
        color: #fff !important;
    }
</style>
@endpush

@push('scripts')
<script>
(function () {
    var root = document.querySelector('[data-dl-policy]');
    if (!root) return;
    var links = Array.prototype.slice.call(root.querySelectorAll('[data-policy-link]'));
    var sections = links.map(function (l) {
        return document.getElementById(l.getAttribute('data-section'));
    }).filter(Boolean);

    function setActive(id) {
        links.forEach(function (link) {
            link.classList.toggle('is-active', link.getAttribute('data-section') === id);
        });
    }

    if (sections.length && 'IntersectionObserver' in window) {
        var spy = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) setActive(entry.target.id);
            });
        }, { rootMargin: '-25% 0px -55% 0px', threshold: 0.01 });
        sections.forEach(function (s) { spy.observe(s); });
    }
    if (links[0]) setActive(links[0].getAttribute('data-section'));
})();
</script>
@endpush
