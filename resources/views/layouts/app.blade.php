<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Role Model Solutions – Credit Repair Experts')</title>
    <meta name="description" content="@yield('meta_description', 'Role Model Solutions provides professional credit repair services. Remove collections, late payments, charge-offs & more. Serving Birmingham, AL.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: '#CB9515',
                        'gold-light': '#e8b830',
                        'gold-dark': '#a87a10',
                        forest: '#255F4B',
                        'forest-dark': '#1a4534',
                        'forest-light': '#2e7a5e',
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --gold: #CB9515;
            --gold-light: #e8b830;
            --forest: #255F4B;
            --forest-dark: #1a4534;
            --black: #0a0a0a;
        }

        *, *::before, *::after { box-sizing: border-box; }
        * { scroll-behavior: smooth; }

        html { overflow-x: hidden; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--black);
            color: #fff;
            overflow-x: hidden;
            width: 100%;
        }

        .gold-gradient {
            background: linear-gradient(135deg, #CB9515 0%, #e8b830 50%, #CB9515 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .gold-border { border-color: var(--gold); }

        .btn-gold {
            background: linear-gradient(135deg, #CB9515, #e8b830);
            color: #000;
            font-weight: 700;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-gold::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.15);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .btn-gold:hover::after { opacity: 1; }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(203,149,21,0.4); }

        .btn-forest {
            background: var(--forest);
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
        }
        .btn-forest:hover { background: var(--forest-dark); transform: translateY(-2px); box-shadow: 0 8px 30px rgba(37,95,75,0.4); }

        .btn-outline-gold {
            border: 2px solid var(--gold);
            color: var(--gold);
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-outline-gold:hover { background: var(--gold); color: #000; transform: translateY(-2px); }

        .section-divider {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #CB9515, #e8b830);
            margin: 0 auto 1.5rem;
        }

        /* Nav */
        #navbar {
            transition: all 0.3s ease;
        }
        #navbar.scrolled {
            background: rgba(10,10,10,0.98) !important;
            backdrop-filter: blur(20px);
            box-shadow: 0 2px 30px rgba(203,149,21,0.15);
        }

        .nav-link {
            position: relative;
            color: rgba(255,255,255,0.85);
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            transition: color 0.3s;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--gold);
            transition: width 0.3s;
        }
        .nav-link:hover { color: var(--gold); }
        .nav-link:hover::after { width: 100%; }
        .nav-link.active { color: var(--gold); }
        .nav-link.active::after { width: 100%; }

        /* Mobile menu */
        #mobile-menu {
            background: rgba(10,10,10,0.98);
            backdrop-filter: blur(20px);
        }

        /* Prevent horizontal overflow from absolute/fixed elements */
        section, .section-wrap { max-width: 100vw; overflow-x: hidden; }

        /* Better touch targets on mobile */
        @media (max-width: 640px) {
            .btn-gold, .btn-outline-gold, .btn-forest {
                min-height: 48px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .form-input { font-size: 16px !important; } /* Prevent iOS zoom */
        }

        /* Cards */
        .card-dark {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(203,149,21,0.15);
            transition: all 0.3s ease;
        }
        .card-dark:hover {
            border-color: rgba(203,149,21,0.5);
            background: rgba(203,149,21,0.05);
            transform: translateY(-4px);
        }

        /* Pricing */
        .pricing-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(203,149,21,0.2);
            transition: all 0.4s ease;
        }
        .pricing-card:hover, .pricing-card.featured {
            border-color: var(--gold);
            background: rgba(203,149,21,0.07);
        }
        .pricing-card.featured {
            box-shadow: 0 0 60px rgba(203,149,21,0.2);
        }

        /* Testimonial images */
        .testimonial-img {
            border-radius: 12px;
            border: 1px solid rgba(203,149,21,0.2);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .testimonial-img:hover {
            border-color: var(--gold);
            transform: scale(1.02);
            box-shadow: 0 10px 40px rgba(203,149,21,0.2);
        }

        /* Form styles */
        .form-input {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(203,149,21,0.3);
            color: #fff;
            transition: all 0.3s;
        }
        .form-input:focus {
            background: rgba(255,255,255,0.08);
            border-color: var(--gold);
            outline: none;
            box-shadow: 0 0 0 3px rgba(203,149,21,0.1);
        }
        .form-input::placeholder { color: rgba(255,255,255,0.35); }

        /* Section backgrounds */
        .bg-dark-section { background: #0f0f0f; }
        .bg-forest-section { background: linear-gradient(135deg, #0f1f1a 0%, #1a3028 100%); }
        .bg-gold-section { background: linear-gradient(135deg, #1a1200 0%, #2a1e00 100%); }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeInUp 0.8s ease forwards; }

        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }
        .gold-shimmer {
            background: linear-gradient(90deg, #CB9515 0%, #e8b830 25%, #fff8e6 50%, #e8b830 75%, #CB9515 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 4s linear infinite;
        }

        /* Scroll indicator */
        .scroll-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #CB9515, #e8b830);
            z-index: 9999;
            transition: width 0.1s;
        }

        /* FAQ */
        .faq-item .faq-answer { max-height: 0; overflow: hidden; transition: max-height 0.4s ease; }
        .faq-item.open .faq-answer { max-height: 500px; }
        .faq-item .faq-icon { transition: transform 0.3s; }
        .faq-item.open .faq-icon { transform: rotate(45deg); }

        /* Stats */
        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            background: linear-gradient(135deg, #CB9515, #e8b830);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Checkmark list */
        .check-list li::before {
            content: '✓';
            color: var(--gold);
            font-weight: 700;
            margin-right: 0.5rem;
        }

        /* Skool section */
        .skool-card {
            background: linear-gradient(135deg, #1a3028 0%, #255F4B 50%, #1a3028 100%);
            border: 1px solid rgba(203,149,21,0.4);
            position: relative;
            overflow: hidden;
        }
        .skool-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(203,149,21,0.05) 50%, transparent 70%);
            animation: shimmer 3s linear infinite;
            background-size: 200% 100%;
        }

        /* Tag badge */
        .badge-gold {
            background: linear-gradient(135deg, #CB9515, #e8b830);
            color: #000;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
        }

        .badge-forest {
            background: var(--forest);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
        }

        /* Logo text */
        .logo-text {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            letter-spacing: -0.01em;
        }
    </style>

    @stack('styles')

    @include('partials.tracking')

    @stack('head')
</head>
<body class="antialiased">

    <!-- Scroll Progress Bar -->
    <div class="scroll-bar" id="scrollBar"></div>

    <!-- Navigation -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 py-4" style="background: rgba(10,10,10,0.95); backdrop-filter: blur(20px);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">

                <!-- Logo -->
                <a href="/">
                    <img src="/images/rolemodel-logo.webp" alt="Role Model Solutions" class="h-10 w-auto">
                </a>

                <!-- Desktop Nav -->
                <div class="hidden lg:flex items-center gap-8">
                    <a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
                    <a href="/about" class="nav-link {{ request()->is('about') ? 'active' : '' }}">About</a>
                    <a href="/#services" class="nav-link">Pricing</a>
                    <a href="/community" class="nav-link {{ request()->is('community') ? 'active' : '' }}">Community</a>
                    <a href="/appointments" class="nav-link {{ request()->is('appointments') ? 'active' : '' }}">Book Now</a>
                </div>

                <!-- CTA Buttons -->
                <div class="hidden lg:flex items-center gap-4">
                    <a href="tel:8336633525" class="text-sm font-medium transition-colors hover:text-gold" style="color: rgba(255,255,255,0.6);">
                        (833) 663-3525
                    </a>
                    <a href="/community" class="btn-gold px-5 py-2.5 rounded-full text-sm font-bold tracking-wide">Join Community</a>
                </div>

                <!-- Hamburger -->
                <button id="menu-btn" class="lg:hidden text-white p-2">
                    <svg id="hamburger-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden mt-4 pb-6 px-4 border-t border-white/10">
            <div class="flex flex-col gap-4 pt-4">
                <a href="/" class="nav-link py-2">Home</a>
                <a href="/about" class="nav-link py-2">About</a>
                <a href="/#services" class="nav-link py-2">Pricing</a>
                <a href="/community" class="nav-link py-2">Community</a>
                <a href="/appointments" class="nav-link py-2">Book Now</a>
                <a href="/terms" class="nav-link py-2">Terms & Conditions</a>
                <div class="pt-2 border-t border-white/10">
                    <a href="tel:8336633525" class="flex items-center gap-2 py-2 text-sm" style="color: rgba(255,255,255,0.6);">
                        <svg class="w-4 h-4" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        (833) 663-3525
                    </a>
                    <a href="/community" class="btn-gold px-6 py-3 rounded-full text-sm font-bold tracking-wide text-center block mt-3">Join Community</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="relative pt-16 sm:pt-20 pb-8 border-t" style="background: #060606; border-color: rgba(203,149,21,0.15);">
        <!-- Top accent line -->
        <div class="absolute top-0 left-0 right-0 h-px" style="background: linear-gradient(90deg, transparent, #CB9515, #e8b830, #CB9515, transparent);"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">

                <!-- Brand -->
                <div class="lg:col-span-2">
                    <a href="/" class="inline-block mb-5">
                        <img src="/images/rolemodel-logo.webp" alt="Role Model Solutions" class="h-12 w-auto">
                    </a>
                    <p class="text-sm leading-relaxed mb-5" style="color: rgba(255,255,255,0.5); max-width: 340px;">
                        Empowering individuals and families to take control of their financial future through expert credit repair, education, and proven strategies.
                    </p>
                    <!-- Trust badges -->
                    <div class="flex flex-wrap gap-3 mb-5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold" style="background: rgba(203,149,21,0.1); border: 1px solid rgba(203,149,21,0.2); color: rgba(255,255,255,0.7);">
                            <svg class="w-3 h-3" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            FCRA Compliant
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold" style="background: rgba(203,149,21,0.1); border: 1px solid rgba(203,149,21,0.2); color: rgba(255,255,255,0.7);">
                            <svg class="w-3 h-3" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            SSL Secured
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold" style="background: rgba(203,149,21,0.1); border: 1px solid rgba(203,149,21,0.2); color: rgba(255,255,255,0.7);">
                            <svg class="w-3 h-3" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            CROA Compliant
                        </span>
                    </div>
                    <p class="text-xs italic" style="color: rgba(255,255,255,0.3);">
                        *Results vary. No removals are guaranteed. Outcomes depend on creditor verification.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest mb-5" style="color: #CB9515;">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="/" class="text-sm hover:text-gold transition-colors flex items-center gap-2 group" style="color: rgba(255,255,255,0.55);"><svg class="w-3 h-3 opacity-0 group-hover:opacity-100 transition-opacity" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>Home</a></li>
                        <li><a href="/about" class="text-sm hover:text-gold transition-colors flex items-center gap-2 group" style="color: rgba(255,255,255,0.55);"><svg class="w-3 h-3 opacity-0 group-hover:opacity-100 transition-opacity" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>About Us</a></li>
                        <li><a href="/#services" class="text-sm hover:text-gold transition-colors flex items-center gap-2 group" style="color: rgba(255,255,255,0.55);"><svg class="w-3 h-3 opacity-0 group-hover:opacity-100 transition-opacity" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>Services & Pricing</a></li>
                        <li><a href="/community" class="text-sm hover:text-gold transition-colors flex items-center gap-2 group" style="color: rgba(255,255,255,0.55);"><svg class="w-3 h-3 opacity-0 group-hover:opacity-100 transition-opacity" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>Community</a></li>
                        <li><a href="/appointments" class="text-sm hover:text-gold transition-colors flex items-center gap-2 group" style="color: rgba(255,255,255,0.55);"><svg class="w-3 h-3 opacity-0 group-hover:opacity-100 transition-opacity" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>Book Appointment</a></li>
                        <li><a href="/terms" class="text-sm hover:text-gold transition-colors flex items-center gap-2 group" style="color: rgba(255,255,255,0.55);"><svg class="w-3 h-3 opacity-0 group-hover:opacity-100 transition-opacity" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>Terms & Conditions</a></li>
                        <li><a href="/terms#privacy" class="text-sm hover:text-gold transition-colors flex items-center gap-2 group" style="color: rgba(255,255,255,0.55);"><svg class="w-3 h-3 opacity-0 group-hover:opacity-100 transition-opacity" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest mb-5" style="color: #CB9515;">Get In Touch</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5" style="background: rgba(203,149,21,0.1);">
                                <svg class="w-4 h-4" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <span class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.55);">201 Beacon Parkway W.<br>Suite 320, Birmingham, AL 35209</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.1);">
                                <svg class="w-4 h-4" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <a href="mailto:info@rolemodelsolutions.com" class="text-sm hover:text-gold transition-colors break-all" style="color: rgba(255,255,255,0.55);">info@rolemodelsolutions.com</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.1);">
                                <svg class="w-4 h-4" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <a href="tel:8336633525" class="text-sm hover:text-gold transition-colors font-semibold" style="color: rgba(255,255,255,0.55);">(833) 663-3525</a>
                        </li>
                    </ul>
                    <!-- CTA -->
                    <a href="/appointments" class="btn-gold mt-6 w-full py-3 rounded-xl text-sm font-bold tracking-wide text-center block">
                        Book Free Consultation
                    </a>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="pt-6 border-t flex flex-col sm:flex-row items-center justify-between gap-4" style="border-color: rgba(255,255,255,0.08);">
                <p class="text-xs" style="color: rgba(255,255,255,0.3);">
                    &copy; {{ date('Y') }} Role Model Solutions. All Rights Reserved. Birmingham, AL.
                </p>
                <div class="flex gap-5">
                    <a href="/terms" class="text-xs hover:text-gold transition-colors" style="color: rgba(255,255,255,0.3);">Terms & Conditions</a>
                    <a href="/terms#privacy" class="text-xs hover:text-gold transition-colors" style="color: rgba(255,255,255,0.3);">Privacy Policy</a>
                    <a href="/terms#sms-program" class="text-xs hover:text-gold transition-colors" style="color: rgba(255,255,255,0.3);">SMS Policy</a>
                    @if(app(\App\Services\Tracking\MetaTracker::class)->browserActive())
                    <a href="#" onclick="return window.rmsCookiePreferences()" class="text-xs hover:text-gold transition-colors" style="color: rgba(255,255,255,0.3);">Cookie Preferences</a>
                    @endif
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Scroll bar
        window.addEventListener('scroll', () => {
            const scrollTop = document.documentElement.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const progress = (scrollTop / scrollHeight) * 100;
            document.getElementById('scrollBar').style.width = progress + '%';

            // Navbar
            const navbar = document.getElementById('navbar');
            if (scrollTop > 50) navbar.classList.add('scrolled');
            else navbar.classList.remove('scrolled');
        });

        // Mobile menu
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');

        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            hamburgerIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });

        // Close mobile menu when any link inside it is clicked
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                hamburgerIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            });
        });

        // FAQ
        document.querySelectorAll('.faq-item').forEach(item => {
            item.querySelector('.faq-trigger')?.addEventListener('click', () => {
                item.classList.toggle('open');
            });
        });

        // Intersection observer for animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.7s ease';
            observer.observe(el);
        });
    </script>

    <!-- US Phone Formatter & Validator (applied to all tel inputs) -->
    <script>
        (function () {
            // Format raw digits → (XXX) XXX-XXXX
            function formatUS(raw) {
                const d = raw.replace(/\D/g, '').slice(0, 10);
                if (d.length < 4)  return d;
                if (d.length < 7)  return '(' + d.slice(0,3) + ') ' + d.slice(3);
                return '(' + d.slice(0,3) + ') ' + d.slice(3,6) + '-' + d.slice(6);
            }

            // Attach to every tel input on the page (including ones added later)
            function attachPhone(input) {
                if (input._usPhoneAttached) return;
                input._usPhoneAttached = true;

                input.addEventListener('input', function () {
                    const pos  = this.selectionStart;
                    const prev = this.value;
                    const fmt  = formatUS(prev);
                    this.value = fmt;
                    // Try to keep cursor in a sensible position
                    const delta = fmt.length - prev.length;
                    this.setSelectionRange(pos + delta, pos + delta);
                    validatePhone(this);
                });

                input.addEventListener('keydown', function (e) {
                    // Allow only: digits, backspace, delete, arrows, tab, home/end
                    if (!e.key.match(/^[0-9]$/) && !['Backspace','Delete','ArrowLeft','ArrowRight','Tab','Home','End'].includes(e.key)) {
                        e.preventDefault();
                    }
                });

                input.addEventListener('blur', function () { validatePhone(this); });
                input.addEventListener('paste', function (e) {
                    e.preventDefault();
                    const pasted = (e.clipboardData || window.clipboardData).getData('text');
                    this.value = formatUS(pasted);
                    validatePhone(this);
                });
            }

            function validatePhone(input) {
                const digits = input.value.replace(/\D/g, '');
                const error  = input.parentElement.querySelector('.phone-error');

                if (digits.length === 0 && !input.required) {
                    input.style.borderColor = '';
                    if (error) error.classList.add('hidden');
                    return true;
                }

                if (digits.length !== 10) {
                    input.style.borderColor = '#ef4444';
                    if (error) error.classList.remove('hidden');
                    return false;
                } else {
                    input.style.borderColor = '#CB9515';
                    if (error) error.classList.add('hidden');
                    return true;
                }
            }

            // Block form submit if phone is invalid
            function attachFormValidation(form) {
                if (!form || form._usPhoneFormAttached) return;
                form._usPhoneFormAttached = true;
                form.addEventListener('submit', function (e) {
                    let valid = true;
                    this.querySelectorAll('input[type="tel"]').forEach(input => {
                        if (!validatePhone(input)) {
                            valid = false;
                            input.focus();
                        }
                    });
                    if (!valid) e.stopImmediatePropagation();
                }, true); // capture phase — runs before page-level submit handlers
            }

            // Run once DOM is ready, then watch for dynamic forms
            function init() {
                document.querySelectorAll('input[type="tel"]').forEach(attachPhone);
                document.querySelectorAll('form').forEach(attachFormValidation);
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
        })();
    </script>

    {{-- 5-step credit quiz gate (all pages except the legal pages the consent text links to) --}}
    @unless(request()->is('terms') || request()->is('privacy') || request()->is('privacy-policy'))
        @include('partials.credit-popup')
    @endunless

    @stack('scripts')
</body>
</html>
