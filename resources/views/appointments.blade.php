@extends('layouts.app')

@section('title', 'Book an Appointment – Role Model Solutions | Free Credit Consultation')
@section('meta_description', 'Schedule your free credit repair consultation with Role Model Solutions. Book online or call (833) 663-3525. Birmingham, AL.')

@section('content')

<!-- Hero -->
<section class="relative pt-28 sm:pt-36 pb-12 sm:pb-16 overflow-hidden" style="background: #0a0a0a;">
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 1px 1px, #CB9515 1px, transparent 0); background-size: 40px 40px;"></div>
    <div class="absolute top-1/3 left-0 w-64 sm:w-80 h-64 sm:h-80 rounded-full opacity-8 blur-3xl" style="background: radial-gradient(circle, #CB9515, transparent);"></div>

    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 mb-5 sm:mb-6 px-3 sm:px-4 py-2 rounded-full border" style="border-color: rgba(203,149,21,0.3); background: rgba(203,149,21,0.07);">
            <div class="w-2 h-2 rounded-full animate-pulse flex-shrink-0" style="background: #CB9515;"></div>
            <span class="text-xs font-semibold tracking-widest uppercase" style="color: #CB9515;">No Obligation · 100% Free</span>
        </div>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white mb-5 sm:mb-6" style="font-family: 'Playfair Display', serif;">
            Book Your <span class="gold-gradient">Free</span><br>Credit Consultation
        </h1>
        <p class="text-base sm:text-xl max-w-2xl mx-auto leading-relaxed mb-8" style="color: rgba(255,255,255,0.6);">
            Thirty minutes with our team can change your financial future. Select a time below and we'll build your personalized credit strategy together.
        </p>
        <div class="flex flex-wrap justify-center gap-6">
            @php
            $heroTrust = [
                ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'FCRA Compliant'],
                ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => '10–45 Day Results'],
                ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'label' => '500+ Clients Helped'],
            ];
            @endphp
            @foreach($heroTrust as $t)
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $t['icon'] }}"/></svg>
                <span class="text-sm font-medium" style="color: rgba(255,255,255,0.6);">{{ $t['label'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Quick Info -->
<section class="py-8 sm:py-12 bg-dark-section border-b border-gold/10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-6">
            @php
            $infoCards = [
                ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => '30-Minute Session', 'desc' => 'A focused, no-fluff review of your credit situation and goals'],
                ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Zero Obligation', 'desc' => 'Completely free with no pressure to enroll or commit'],
                ['icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'title' => 'Personalized Strategy', 'desc' => 'Walk away with a clear, actionable credit improvement plan'],
            ];
            @endphp
            @foreach($infoCards as $card)
            <div class="flex items-center gap-4 p-5 rounded-2xl" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(203,149,21,0.12);">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.12);">
                    <svg class="w-5 h-5" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $card['icon'] }}"/></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-white">{{ $card['title'] }}</p>
                    <p class="text-xs mt-0.5" style="color: rgba(255,255,255,0.45);">{{ $card['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Why Book – Visual Section -->
<section class="py-14 sm:py-20 relative overflow-hidden" style="background: linear-gradient(135deg, #0a1a14 0%, #0f2419 50%, #0a1a14 100%);">
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 1px 1px, #CB9515 1px, transparent 0); background-size: 40px 40px;"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            <!-- Left: Image collage -->
            <div class="reveal relative">
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-2xl overflow-hidden row-span-2" style="border: 1px solid rgba(203,149,21,0.25);">
                        <img src="/images/ceo.png"
                             alt="Role Model Solutions CEO Consultation"
                             class="w-full h-full object-cover object-top"
                             style="min-height: 300px;"
                             loading="lazy">
                    </div>
                    <div class="rounded-2xl overflow-hidden" style="border: 1px solid rgba(203,149,21,0.2);">
                        <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=500&q=80"
                             alt="Credit Consultation Session"
                             class="w-full h-full object-cover"
                             style="min-height: 140px;"
                             loading="lazy">
                    </div>
                    <div class="rounded-2xl overflow-hidden" style="border: 1px solid rgba(203,149,21,0.2);">
                        <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=500&q=80"
                             alt="Financial Planning Meeting"
                             class="w-full h-full object-cover"
                             style="min-height: 140px;"
                             loading="lazy">
                    </div>
                </div>
                <!-- Floating badge -->
                <div class="absolute -bottom-4 left-4 sm:left-8 z-10 px-4 py-3 rounded-2xl shadow-xl float-card-1" style="background: rgba(10,26,20,0.95); border: 1px solid rgba(203,149,21,0.5);">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.2);">
                            <svg class="w-4 h-4" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-black text-white">Free Consultation</p>
                            <p class="text-xs" style="color: rgba(255,255,255,0.5);">No obligation · 30 minutes</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Copy -->
            <div class="reveal pt-8 lg:pt-0">
                <div class="section-divider" style="margin: 0 0 1.5rem 0;"></div>
                <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Your First Step</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white mb-5" style="font-family: 'Playfair Display', serif;">
                    What to Expect<br>from Your Session
                </h2>
                <div class="space-y-4 mb-8">
                    @php
                    $expects = [
                        ['title' => 'Credit Report Review', 'desc' => 'We\'ll walk through your reports from all 3 bureaus and identify exactly what\'s holding your score back.'],
                        ['title' => 'Custom Action Plan', 'desc' => 'You\'ll leave with a clear, personalized strategy tailored to your goals — whether that\'s buying a home, a car, or building business credit.'],
                        ['title' => 'Honest Timeline', 'desc' => 'No fluff. We tell you exactly what\'s realistic, how long it takes, and what results look like for your situation.'],
                    ];
                    @endphp
                    @foreach($expects as $i => $item)
                    <div class="flex gap-4">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5" style="background: rgba(203,149,21,0.15); border: 1px solid rgba(203,149,21,0.3);">
                            <span class="text-xs font-black" style="color: #CB9515;">{{ $i + 1 }}</span>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-white mb-1">{{ $item['title'] }}</h4>
                            <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.55);">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                <a href="#booking" class="btn-gold inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-bold text-sm tracking-wide">
                    Book My Free Session
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Booking Widget -->
<section id="booking" class="py-12 sm:py-20 bg-dark-section">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 sm:mb-10 reveal">
            <div class="section-divider"></div>
            <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Schedule Online</span>
            <h2 class="text-3xl font-black text-white mb-3" style="font-family: 'Playfair Display', serif;">Choose Your Appointment Time</h2>
            <p class="text-sm" style="color: rgba(255,255,255,0.5);">All times display in your local timezone. Instant confirmation sent to your email.</p>
        </div>

        <!-- GHL Booking Widget -->
        <div class="reveal rounded-2xl sm:rounded-3xl overflow-hidden p-0.5 sm:p-1" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(203,149,21,0.25);">
            <div class="rounded-xl sm:rounded-2xl overflow-hidden bg-white" style="min-height: 600px;">
                <iframe
                    src="https://api.leadconnectorhq.com/widget/booking/wkArzIZSWT7z9ivLTCCT"
                    style="width: 100%; min-height: 600px; border: none; overflow: hidden; display: block;"
                    scrolling="no"
                    id="wkArzIZSWT7z9ivLTCCT_1775306411719"
                    title="Book an Appointment with Role Model Solutions">
                </iframe>
            </div>
        </div>

        <script src="https://api.leadconnectorhq.com/js/form_embed.js" type="text/javascript"></script>
    </div>
</section>

<!-- Alternative Contact -->
<section class="py-14 sm:py-20" style="background: linear-gradient(135deg, #0a1a14 0%, #0f2419 50%, #0a1a14 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10 sm:mb-12 reveal">
            <div class="section-divider"></div>
            <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Other Ways to Connect</span>
            <h2 class="text-2xl sm:text-3xl font-black text-white mb-3" style="font-family: 'Playfair Display', serif;">Prefer to Reach Out Directly?</h2>
            <p class="text-sm" style="color: rgba(255,255,255,0.5);">Our team is ready to help you take the next step — on your terms.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 mb-10 sm:mb-14">
            <a href="tel:8336633525" class="card-dark p-6 sm:p-8 rounded-2xl sm:rounded-3xl text-center group cursor-pointer reveal">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl flex items-center justify-center mx-auto mb-4 sm:mb-5 transition-all group-hover:scale-110" style="background: rgba(203,149,21,0.15); border: 1px solid rgba(203,149,21,0.3);">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <h3 class="text-base sm:text-lg font-bold text-white mb-1 sm:mb-2" style="font-family: 'Playfair Display', serif;">Call Us</h3>
                <p class="text-xs sm:text-sm mb-2 sm:mb-3" style="color: rgba(255,255,255,0.5);">Speak directly with our team</p>
                <p class="font-bold text-sm sm:text-base" style="color: #CB9515;">(833) 663-3525</p>
            </a>

            <a href="mailto:info@rolemodelsolutions.com" class="card-dark p-6 sm:p-8 rounded-2xl sm:rounded-3xl text-center group cursor-pointer reveal" style="animation-delay: 0.15s;">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl flex items-center justify-center mx-auto mb-4 sm:mb-5 transition-all group-hover:scale-110" style="background: rgba(203,149,21,0.15); border: 1px solid rgba(203,149,21,0.3);">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-base sm:text-lg font-bold text-white mb-1 sm:mb-2" style="font-family: 'Playfair Display', serif;">Email Us</h3>
                <p class="text-xs sm:text-sm mb-2 sm:mb-3" style="color: rgba(255,255,255,0.5);">We respond within 24 hours</p>
                <p class="text-xs sm:text-sm font-bold break-all" style="color: #CB9515;">info@rolemodelsolutions.com</p>
            </a>

            <div class="card-dark p-6 sm:p-8 rounded-2xl sm:rounded-3xl text-center reveal" style="animation-delay: 0.3s;">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl flex items-center justify-center mx-auto mb-4 sm:mb-5" style="background: rgba(203,149,21,0.15); border: 1px solid rgba(203,149,21,0.3);">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-base sm:text-lg font-bold text-white mb-1 sm:mb-2" style="font-family: 'Playfair Display', serif;">Visit Us</h3>
                <p class="text-xs sm:text-sm mb-2 sm:mb-3" style="color: rgba(255,255,255,0.5);">Birmingham, Alabama office</p>
                <p class="text-xs sm:text-sm font-bold" style="color: #CB9515;">201 Beacon Pkwy W. Suite 320<br>Birmingham, AL 35209</p>
            </div>
        </div>

    </div>
</section>

@endsection
