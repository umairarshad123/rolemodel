@extends('layouts.app')

@section('title', 'About Us – Role Model Solutions | Credit Repair Birmingham AL')
@section('meta_description', 'Meet the founder of Role Model Solutions – trusted credit repair specialists committed to your financial empowerment. Serving Birmingham, AL and nationwide.')

@section('content')

<!-- ============================================================
     HERO
     ============================================================ -->
<section class="relative pt-28 sm:pt-36 pb-0 overflow-hidden" style="background: #0a0a0a;">
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 1px 1px, #CB9515 1px, transparent 0); background-size: 40px 40px;"></div>
    <div class="absolute top-1/3 right-0 w-80 h-80 rounded-full opacity-10 blur-3xl" style="background: #CB9515;"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 rounded-full opacity-8 blur-3xl" style="background: #255F4B;"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 lg:gap-16 items-end">

            <!-- Left: Headline -->
            <div class="pb-12 sm:pb-16 lg:pb-24 pt-4 sm:pt-8">
                <div class="inline-flex items-center gap-2 mb-5 sm:mb-6 px-4 py-2 rounded-full border" style="border-color: rgba(203,149,21,0.3); background: rgba(203,149,21,0.07);">
                    <span class="text-xs font-semibold tracking-widest uppercase" style="color: #CB9515;">Our Story</span>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white mb-5 sm:mb-6 leading-tight" style="font-family: 'Playfair Display', serif;">
                    Built on <span class="gold-gradient">Purpose.</span><br>Driven by <span class="gold-gradient">Results.</span>
                </h1>
                <p class="text-base sm:text-lg leading-relaxed mb-8" style="color: rgba(255,255,255,0.6);">
                    Role Model Solutions was created to guide people through credit improvement with clarity, consistency, and care — one transformation at a time.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="/appointments" class="btn-gold px-7 py-3.5 rounded-full font-bold text-sm tracking-wide inline-flex items-center gap-2">
                        Book Free Consultation
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="tel:8336633525" class="px-7 py-3.5 rounded-full font-bold text-sm tracking-wide inline-flex items-center gap-2 border transition-colors hover:text-gold" style="border-color: rgba(203,149,21,0.4); color: rgba(255,255,255,0.7);">
                        (833) 663-3525
                    </a>
                </div>
            </div>

            <!-- Right: CEO photo rising from bottom -->
            <div class="relative hidden lg:flex items-end justify-center">
                <div class="relative z-10" style="max-width: 420px;">
                    <div class="rounded-t-3xl overflow-hidden shadow-2xl" style="border: 2px solid rgba(203,149,21,0.35); border-bottom: none;">
                        <img src="/images/ceo.png"
                             alt="Role Model Solutions Founder & CEO"
                             class="w-full h-auto object-cover object-top"
                             style="max-height: 500px;">
                        <div class="absolute bottom-0 left-0 right-0 h-20" style="background: linear-gradient(to bottom, transparent, #0a0a0a);"></div>
                    </div>
                    <!-- Floating ceo1 badge -->
                    <div class="absolute -left-12 top-16 w-36 shadow-2xl float-card-2 z-20">
                        <div class="rounded-2xl overflow-hidden" style="border: 2px solid rgba(203,149,21,0.55);">
                            <img src="/images/ceo1.png" alt="Role Model Solutions CEO" class="w-full h-auto object-cover">
                        </div>
                    </div>
                    <!-- Gold ring decoration -->
                    <div class="absolute -top-8 -right-8 w-24 h-24 rounded-full border-2 opacity-25" style="border-color: #CB9515;"></div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     FOUNDER SPOTLIGHT
     ============================================================ -->
<section class="py-16 sm:py-24 bg-dark-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            <!-- Left: Mobile CEO photo (shown only on mobile since hero already shows on desktop) -->
            <div class="relative reveal lg:hidden">
                <div class="rounded-3xl overflow-hidden shadow-2xl" style="border: 2px solid rgba(203,149,21,0.35);">
                    <img src="/images/ceo.png"
                         alt="Role Model Solutions Founder & CEO"
                         class="w-full h-auto object-cover object-top"
                         style="max-height: 420px;"
                         loading="lazy">
                    <div class="absolute bottom-0 left-0 right-0 h-1" style="background: linear-gradient(90deg, transparent, #CB9515, #f0c842, #CB9515, transparent);"></div>
                </div>
                <div class="absolute -bottom-4 -right-3 w-28 z-10 float-card-2">
                    <div class="rounded-xl overflow-hidden shadow-xl" style="border: 2px solid rgba(203,149,21,0.55);">
                        <img src="/images/ceo1.png" alt="Role Model Solutions CEO" class="w-full h-auto">
                    </div>
                </div>
            </div>

            <!-- Desktop: Stats + image column -->
            <div class="relative reveal hidden lg:block">
                <!-- Stats grid -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    @php
                    $founderStats = [
                        ['val' => '500+', 'label' => 'Clients Helped', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                        ['val' => '10–45', 'label' => 'Day Results', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                        ['val' => '3', 'label' => 'Bureaus Covered', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                        ['val' => '100%', 'label' => 'Confidential', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                    ];
                    @endphp
                    @foreach($founderStats as $stat)
                    <div class="card-dark p-5 rounded-2xl text-center">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-3" style="background: rgba(203,149,21,0.12); border: 1px solid rgba(203,149,21,0.25);">
                            <svg class="w-5 h-5" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $stat['icon'] }}"/></svg>
                        </div>
                        <div class="text-2xl font-black mb-1" style="color: #CB9515; font-family: 'Playfair Display', serif;">{{ $stat['val'] }}</div>
                        <div class="text-xs" style="color: rgba(255,255,255,0.5);">{{ $stat['label'] }}</div>
                    </div>
                    @endforeach
                </div>

                <!-- Quote card -->
                <div class="rounded-2xl p-6" style="background: rgba(203,149,21,0.06); border: 1px solid rgba(203,149,21,0.25);">
                    <svg class="w-8 h-8 mb-3 opacity-40" style="color: #CB9515;" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    <p class="text-sm sm:text-base italic leading-relaxed text-white mb-3" style="font-family: 'Playfair Display', serif;">"I believe credit transformation starts with trust and discipline. When structure improves, opportunity follows."</p>
                    <cite class="text-sm not-italic font-semibold" style="color: #CB9515;">— BJ McAdory, Founder & CEO</cite>
                </div>
            </div>

            <!-- Right: Bio text -->
            <div class="reveal">
                <div class="section-divider" style="margin: 0 0 1.5rem 0;"></div>
                <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Meet the Founder</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white mb-5" style="font-family: 'Playfair Display', serif;">
                    BJ McAdory —<br><span class="gold-gradient">Founder & CEO</span>
                </h2>
                <div class="space-y-4 text-base leading-relaxed mb-7" style="color: rgba(255,255,255,0.65);">
                    <p>BJ McAdory is a seasoned financial professional with <strong class="text-white">over 14 years of experience</strong> in the financial industry. His journey began after witnessing family and friends repeatedly face denials due to poor credit. Determined to change that, BJ took matters into his own hands and successfully built and repaired his own credit profile.</p>
                    <p>What started as helping loved ones quickly evolved into a true passion — and that passion became <strong class="text-white">Role Model Solutions.</strong> Today, BJ empowers others to shift their credit from negative to positive, guiding them toward better rates, homeownership, vehicle approvals, and lasting financial stability for themselves and their families.</p>
                </div>

                <!-- Mobile quote -->
                <blockquote class="lg:hidden mb-7 pl-5 py-2" style="border-left: 3px solid #CB9515;">
                    <p class="text-base italic text-white mb-2" style="font-family: 'Playfair Display', serif;">"I believe credit transformation starts with trust and discipline. When structure improves, opportunity follows."</p>
                    <cite class="text-sm not-italic" style="color: #CB9515;">— BJ McAdory, Founder & CEO</cite>
                </blockquote>

                <!-- Mobile stats -->
                <div class="lg:hidden grid grid-cols-2 gap-3 mt-6">
                    @foreach($founderStats as $stat)
                    <div class="card-dark p-4 rounded-2xl flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.12);">
                            <svg class="w-4 h-4" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $stat['icon'] }}"/></svg>
                        </div>
                        <div>
                            <div class="text-lg font-black" style="color: #CB9515;">{{ $stat['val'] }}</div>
                            <div class="text-xs" style="color: rgba(255,255,255,0.5);">{{ $stat['label'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     WHAT IS CREDIT REPAIR
     ============================================================ -->
<section class="py-14 sm:py-20 relative overflow-hidden" style="background: linear-gradient(135deg, #0a1a14 0%, #0f2419 50%, #0a1a14 100%);">
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 1px 1px, #CB9515 1px, transparent 0); background-size: 40px 40px;"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-10 sm:mb-14 reveal">
            <div class="section-divider"></div>
            <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Education</span>
            <h2 class="text-3xl sm:text-4xl font-black text-white mb-4" style="font-family: 'Playfair Display', serif;">
                What Is Credit Repair?
            </h2>
            <p class="text-base max-w-2xl mx-auto" style="color: rgba(255,255,255,0.55);">Understanding the process is the first step toward financial freedom.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
            @php
            $creditFacts = [
                [
                    'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                    'title' => 'What It Is',
                    'body' => 'Credit repair is the process of identifying, challenging, and removing inaccurate, outdated, or unverifiable information from your credit reports — ensuring every item listed is 100% accurate and verifiable under the law.',
                ],
                [
                    'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                    'title' => 'How It Works',
                    'body' => 'Certified specialists review your reports from Experian, Equifax, and TransUnion to detect late payments, charge-offs, collections, and inquiries. Under the FCRA, anything unverified must be corrected or deleted.',
                ],
                [
                    'icon' => 'M13 10V3L4 14h7v7l9-11h-7z',
                    'title' => 'What It Opens',
                    'body' => 'Credit repair opens the door to lower interest rates, higher credit limits, mortgage approvals, vehicle financing, rental approvals, and business funding — restoring financial confidence and control.',
                ],
            ];
            @endphp
            @foreach($creditFacts as $i => $fact)
            <div class="card-dark p-7 rounded-2xl reveal" style="animation-delay: {{ $i * 0.12 }}s; border-color: rgba(37,95,75,0.35); background: rgba(37,95,75,0.06);">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center mb-5" style="background: rgba(203,149,21,0.12); border: 1px solid rgba(203,149,21,0.25);">
                    <svg class="w-6 h-6" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $fact['icon'] }}"/></svg>
                </div>
                <h3 class="text-lg font-black text-white mb-3" style="font-family: 'Playfair Display', serif;">{{ $fact['title'] }}</h3>
                <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.65);">{{ $fact['body'] }}</p>
            </div>
            @endforeach
        </div>

        <!-- Expanded explanation -->
        <div class="max-w-4xl mx-auto reveal">
            <div class="rounded-2xl sm:rounded-3xl p-7 sm:p-10" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(203,149,21,0.18);">
                <p class="text-sm sm:text-base leading-relaxed mb-4" style="color: rgba(255,255,255,0.7);">
                    <strong class="text-white">Credit repair is more than just a service</strong> — it's a strategy for financial empowerment. It gives individuals the chance to rebuild their reputation, protect their financial future, and position themselves for success. The process not only helps raise your credit scores but also opens the door to better opportunities at every stage of life.
                </p>
                <p class="text-sm sm:text-base leading-relaxed" style="color: rgba(255,255,255,0.7);">
                    It's important to understand that credit repair isn't about "erasing" legitimate history. It's about ensuring that every account, inquiry, and remark on your report is accurate. If it isn't — it shouldn't be there.
                </p>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     WHY CHOOSE US
     ============================================================ -->
<section class="py-14 sm:py-20 bg-dark-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-10 sm:mb-14 reveal">
            <div class="section-divider"></div>
            <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Our Advantage</span>
            <h2 class="text-3xl sm:text-4xl font-black text-white mb-4" style="font-family: 'Playfair Display', serif;">
                Why Choose Role Model Solutions?
            </h2>
            <p class="text-base max-w-2xl mx-auto" style="color: rgba(255,255,255,0.55);">We combine proven strategy with genuine care to deliver results that last.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-10 sm:mb-14">
            @php
            $advantages = [
                ['num' => '01', 'title' => 'Proven Strategies', 'desc' => 'Time-tested dispute methods that get results across all three bureaus.', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                ['num' => '02', 'title' => 'Customized Plans', 'desc' => 'Every game plan is tailored to your unique financial situation and goals.', 'icon' => 'M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z'],
                ['num' => '03', 'title' => 'Education First', 'desc' => 'We don\'t just fix credit — we teach you how to maintain it for lasting success.', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                ['num' => '04', 'title' => 'Fast Results', 'desc' => 'Expedited 10–45 day dispute cycles with consistent progress updates.', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
            ];
            @endphp
            @foreach($advantages as $i => $adv)
            <div class="card-dark p-6 sm:p-7 rounded-2xl reveal text-center" style="animation-delay: {{ $i * 0.1 }}s;">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center mx-auto mb-4" style="background: rgba(203,149,21,0.1); border: 1px solid rgba(203,149,21,0.2);">
                    <svg class="w-6 h-6" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $adv['icon'] }}"/></svg>
                </div>
                <div class="text-3xl font-black mb-2 opacity-15" style="color: #CB9515; font-family: 'Playfair Display', serif;">{{ $adv['num'] }}</div>
                <h3 class="text-base font-bold text-white mb-2" style="font-family: 'Playfair Display', serif;">{{ $adv['title'] }}</h3>
                <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.5);">{{ $adv['desc'] }}</p>
            </div>
            @endforeach
        </div>

        <!-- 3 Bureaus -->
        <div class="rounded-2xl sm:rounded-3xl p-7 sm:p-10 reveal" style="background: rgba(203,149,21,0.05); border: 1px solid rgba(203,149,21,0.25);">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 items-center">
                <div>
                    <h3 class="text-2xl sm:text-3xl font-black text-white mb-3" style="font-family: 'Playfair Display', serif;">We Work With All 3 Major Bureaus</h3>
                    <p class="text-sm leading-relaxed mb-5" style="color: rgba(255,255,255,0.55);">Comprehensive coverage across Experian, Equifax, and TransUnion means maximum impact on your credit profile — no gaps, no missed opportunities.</p>
                    <a href="/appointments" class="btn-gold inline-flex items-center gap-2 px-6 py-3 rounded-full font-bold text-sm tracking-wide">
                        Start My Review
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    @foreach(['Equifax', 'Experian', 'TransUnion'] as $bureau)
                    <div class="text-center py-6 px-3 rounded-2xl" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(203,149,21,0.15);">
                        <div class="w-12 h-12 rounded-full mx-auto mb-3 flex items-center justify-center" style="background: rgba(203,149,21,0.15);">
                            <svg class="w-6 h-6" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <p class="text-sm font-bold text-white">{{ $bureau }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     WHAT WE REMOVE
     ============================================================ -->
<section class="py-14 sm:py-20 relative overflow-hidden" style="background: linear-gradient(135deg, #0a1a14 0%, #0f2419 50%, #0a1a14 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10 sm:mb-14 reveal">
            <div class="section-divider"></div>
            <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Negative Items</span>
            <h2 class="text-3xl sm:text-4xl font-black text-white mb-4" style="font-family: 'Playfair Display', serif;">What We Can Remove</h2>
            <p class="text-base max-w-xl mx-auto" style="color: rgba(255,255,255,0.55);">We challenge negative items across all three credit bureaus under the FCRA.</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 reveal">
            @php
            $removals = ['Foreclosures','Student Loans','Late Payments','Bankruptcies','Collections','Judgements','Repossessions','Child Support','Charge-Offs','Medical Bills','Public Records','Hard Inquiries'];
            @endphp
            @foreach($removals as $item)
            <div class="flex items-center gap-3 px-4 py-3.5 rounded-xl" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(203,149,21,0.15);">
                <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.15);">
                    <svg class="w-3 h-3" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <span class="text-sm font-medium text-white">{{ $item }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>


<!-- ============================================================
     CTA
     ============================================================ -->
<section class="py-16 sm:py-20 relative overflow-hidden" style="background: linear-gradient(135deg, #255F4B 0%, #1a4534 50%, #255F4B 100%);">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, #CB9515 1px, transparent 0); background-size: 30px 30px;"></div>
    <div class="relative max-w-3xl mx-auto px-4 text-center reveal">
        <h2 class="text-3xl sm:text-4xl font-black text-white mb-4 sm:mb-5" style="font-family: 'Playfair Display', serif;">
            Ready to Transform Your Credit?
        </h2>
        <p class="text-base sm:text-lg mb-7 sm:mb-8" style="color: rgba(255,255,255,0.75);">
            Schedule your free consultation and let's build your path to financial freedom together.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="/appointments" class="btn-gold px-8 sm:px-10 py-4 rounded-full font-bold tracking-wide text-sm inline-flex items-center justify-center gap-2">
                Book Free Consultation
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="tel:8336633525" class="px-8 sm:px-10 py-4 rounded-full font-bold tracking-wide text-sm inline-flex items-center justify-center gap-2 border transition-colors" style="border-color: rgba(255,255,255,0.3); color: rgba(255,255,255,0.85);">
                Call (833) 663-3525
            </a>
        </div>
    </div>
</section>

@endsection
