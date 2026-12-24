@extends('layouts.app')

@section('title', 'Role Model Solutions')
@section('meta_description', 'Transform your credit with Role Model Solutions. Remove collections, late payments, charge-offs & more. Expedited 10–45 day results. Birmingham, AL.')

@push('head')
<meta name="facebook-domain-verification" content="exig1w2equ4ewvd19m176yww8bkc4q" />
{{-- Impact (affiliate/partner tracking). Impact asks for this in the <head> of the main homepage. --}}
<script type="text/javascript">(function(i,m,p,a,c,t){c.ire_o=p;c[p]=c[p]||function(){(c[p].a=c[p].a||[]).push(arguments)};t=a.createElement(m);var z=a.getElementsByTagName(m)[0];t.async=1;t.src=i;z.parentNode.insertBefore(t,z)})('https://utt.impactcdn.com/P-A8480897-4ea6-4287-9dbd-34a9298e70611.js','script','impactStat',document,window);impactStat('transformLinks');impactStat('trackImpression');</script>
@endpush

@section('content')

<!-- ============================================================
     SECTION 1: HERO
     ============================================================ -->
<style>
    /* Hero-specific styles */
    @keyframes floatUp {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-12px); }
    }
    @keyframes floatUpSlow {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-18px) rotate(2deg); }
    }
    @keyframes pulse-ring {
        0% { transform: scale(0.8); opacity: 1; }
        100% { transform: scale(2.2); opacity: 0; }
    }
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-40px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(40px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes countUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes aurora {
        0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.15; }
        33% { transform: translate(30px, -20px) scale(1.1); opacity: 0.25; }
        66% { transform: translate(-20px, 15px) scale(0.95); opacity: 0.18; }
    }
    @keyframes scrollBounce {
        0%, 100% { transform: translateY(0); opacity: 0.6; }
        50% { transform: translateY(6px); opacity: 1; }
    }
    @keyframes rotateSlow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    @keyframes sparkle {
        0%, 100% { opacity: 0; transform: scale(0); }
        50% { opacity: 1; transform: scale(1); }
    }

    .hero-left { animation: slideInLeft 0.9s ease both; }
    .hero-right { animation: slideInRight 0.9s ease 0.2s both; }
    .hero-badge { animation: fadeInDown 0.7s ease both; }
    .score-card { animation: floatUpSlow 6s ease-in-out infinite; }
    .float-card-1 { animation: floatUp 4s ease-in-out infinite; }
    .float-card-2 { animation: floatUp 5s ease-in-out 1s infinite; }
    .float-card-3 { animation: floatUp 4.5s ease-in-out 0.5s infinite; }

    .aurora-orb-1 { animation: aurora 8s ease-in-out infinite; }
    .aurora-orb-2 { animation: aurora 10s ease-in-out 2s infinite; }
    .aurora-orb-3 { animation: aurora 12s ease-in-out 4s infinite; }

    .hero-scroll-dot { animation: scrollBounce 1.6s ease-in-out infinite; }

    .sparkle-1 { animation: sparkle 2s ease-in-out infinite; }
    .sparkle-2 { animation: sparkle 2s ease-in-out 0.7s infinite; }
    .sparkle-3 { animation: sparkle 2s ease-in-out 1.4s infinite; }

    /* Score arc */
    .score-arc {
        stroke-dasharray: 220;
        stroke-dashoffset: 220;
        animation: drawArc 2s ease-out 0.5s forwards;
    }
    @keyframes drawArc {
        to { stroke-dashoffset: 55; }
    }

    /* Glow text */
    .glow-gold {
        text-shadow: 0 0 40px rgba(203,149,21,0.5), 0 0 80px rgba(203,149,21,0.2);
    }

    /* Hero grid line overlay */
    .hero-grid {
        background-image:
            linear-gradient(rgba(203,149,21,0.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(203,149,21,0.04) 1px, transparent 1px);
        background-size: 60px 60px;
    }

    /* Diagonal accent line */
    .hero-line {
        background: linear-gradient(90deg, transparent, #CB9515, transparent);
        height: 1px;
        opacity: 0.3;
    }

    /* Custom play-button overlay for testimonial videos */
    .video-wrap { position: relative; }
    .video-wrap .video-play-btn {
        position: absolute;
        inset: 0;
        margin: auto;
        width: 72px;
        height: 72px;
        border-radius: 9999px;
        border: 2px solid rgba(203,149,21,0.9);
        background: rgba(0,0,0,0.55);
        color: #CB9515;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 6px 24px rgba(0,0,0,0.45), 0 0 0 6px rgba(203,149,21,0.15);
        transition: transform 0.15s ease, background 0.2s ease, opacity 0.2s ease;
        z-index: 2;
        padding: 0;
    }
    .video-wrap .video-play-btn svg {
        width: 32px;
        height: 32px;
        margin-left: 3px;
    }
    .video-wrap .video-play-btn:hover { transform: scale(1.06); background: rgba(0,0,0,0.7); }
    .video-wrap.is-playing .video-play-btn { opacity: 0; pointer-events: none; }
</style>

<section class="relative min-h-screen flex flex-col justify-center overflow-hidden" style="background: #060606;">

    <!-- Grid overlay -->
    <div class="absolute inset-0 hero-grid"></div>

    <!-- Aurora orbs -->
    <div class="aurora-orb-1 absolute" style="top: -10%; left: -10%; width: min(600px, 80vw); height: min(600px, 80vw); border-radius: 50%; background: radial-gradient(circle, rgba(37,95,75,0.5) 0%, transparent 70%); filter: blur(80px);"></div>
    <div class="aurora-orb-2 absolute" style="bottom: -15%; right: -10%; width: min(700px, 90vw); height: min(700px, 90vw); border-radius: 50%; background: radial-gradient(circle, rgba(203,149,21,0.35) 0%, transparent 70%); filter: blur(100px);"></div>
    <div class="aurora-orb-3 absolute" style="top: 40%; left: 30%; width: min(400px, 60vw); height: min(400px, 60vw); border-radius: 50%; background: radial-gradient(circle, rgba(37,95,75,0.25) 0%, transparent 70%); filter: blur(60px);"></div>

    <!-- Sparkle dots -->
    <div class="sparkle-1 absolute w-2 h-2 rounded-full" style="top: 20%; left: 15%; background: #CB9515; box-shadow: 0 0 8px #CB9515;"></div>
    <div class="sparkle-2 absolute w-1.5 h-1.5 rounded-full" style="top: 35%; right: 20%; background: #CB9515; box-shadow: 0 0 6px #CB9515;"></div>
    <div class="sparkle-3 absolute w-1 h-1 rounded-full" style="bottom: 30%; left: 25%; background: #e8b830; box-shadow: 0 0 6px #e8b830;"></div>
    <div class="sparkle-1 absolute w-1.5 h-1.5 rounded-full" style="top: 60%; right: 35%; background: #255F4B; box-shadow: 0 0 6px #255F4B;"></div>

    <!-- Diagonal accent lines -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="hero-line absolute w-full" style="top: 32%;"></div>
        <div class="hero-line absolute w-full" style="top: 68%;"></div>
    </div>

    <!-- Main content -->
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 sm:pt-28 pb-10 sm:pb-12 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-12 xl:gap-20 items-center py-6 lg:min-h-[calc(100vh-14rem)]">

            <!-- ── LEFT COLUMN ── -->
            <div class="hero-left flex flex-col justify-center">

                <!-- Pill badge -->
                <div class="hero-badge inline-flex items-center gap-2 self-start mb-6 sm:mb-8 px-3 sm:px-5 py-2 sm:py-2.5 rounded-full max-w-full" style="background: rgba(203,149,21,0.08); border: 1px solid rgba(203,149,21,0.35); backdrop-filter: blur(8px);">
                    <span class="relative flex h-2 w-2 flex-shrink-0">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" style="background: #CB9515;"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2" style="background: #CB9515;"></span>
                    </span>
                    <span class="text-xs font-bold tracking-wide uppercase leading-none" style="color: #CB9515;">Birmingham's #1 Credit Repair Team</span>
                </div>

                <!-- Headline -->
                <h1 class="font-black leading-[0.95] mb-6" style="font-family: 'Playfair Display', serif; font-size: clamp(3rem, 7vw, 5.5rem);">
                    <span class="block text-white">Transform</span>
                    <span class="block text-white">Your Credit,</span>
                    <span class="block glow-gold" style="background: linear-gradient(135deg, #CB9515 0%, #f0c84a 40%, #CB9515 80%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        Transform
                    </span>
                    <span class="block text-white">Your Life.</span>
                </h1>

                <!-- Subheadline -->
                <p class="text-base sm:text-lg leading-relaxed mb-8" style="color: rgba(255,255,255,0.6); max-width: 460px;">
                    Expert credit repair that removes collections, late payments, charge-offs & more — with results in as little as <strong class="text-white font-semibold">10 days</strong>.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4 mb-8 sm:mb-10">
                    <a href="#start"
                       class="group relative overflow-hidden inline-flex items-center justify-center gap-2.5 px-6 sm:px-7 py-4 rounded-full text-sm font-black tracking-wide text-black"
                       style="background: linear-gradient(135deg, #CB9515, #e8b830); box-shadow: 0 8px 32px rgba(203,149,21,0.45);">
                        <span>Start My Free Review</span>
                        <span class="flex items-center justify-center w-6 h-6 rounded-full bg-black/20 transition-transform duration-300 group-hover:translate-x-1">
                            <svg class="w-3 h-3 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                        </span>
                        <span class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(105deg, transparent 35%, rgba(255,255,255,0.25) 50%, transparent 65%);"></span>
                    </a>
                    <a href="#services"
                       class="inline-flex items-center justify-center gap-2 px-6 sm:px-7 py-4 rounded-full text-sm font-bold tracking-wide transition-all duration-300 hover:bg-white/5"
                       style="border: 1.5px solid rgba(203,149,21,0.45); color: #CB9515;">
                        See Pricing Plans
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                </div>

                <!-- Trust strip -->
                <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
                    @php
                    $trust = [
                        ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'label' => 'FCRA Compliant'],
                        ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => '10–45 Day Results'],
                        ['icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', 'label' => 'All 3 Bureaus'],
                    ];
                    @endphp
                    @foreach($trust as $item)
                    <div class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                        </svg>
                        <span class="text-xs font-medium" style="color: rgba(255,255,255,0.5);">{{ $item['label'] }}</span>
                    </div>
                    @endforeach
                </div>

            </div>

            <!-- ── RIGHT COLUMN ── -->
            <div class="hero-right relative flex items-center justify-center lg:justify-end pb-8 sm:pb-16 lg:pb-0 pt-4 sm:pt-10 lg:pt-0">

                <!-- Rotating ring behind card (hidden on xs to prevent overflow) -->
                <div class="absolute hidden sm:block" style="width: min(420px, 90vw); height: min(420px, 90vw);">
                    <svg viewBox="0 0 420 420" class="w-full h-full opacity-10" style="animation: rotateSlow 30s linear infinite;">
                        <circle cx="210" cy="210" r="200" fill="none" stroke="#CB9515" stroke-width="1" stroke-dasharray="8 16"/>
                    </svg>
                </div>
                <div class="absolute hidden sm:block" style="width: min(340px, 75vw); height: min(340px, 75vw);">
                    <svg viewBox="0 0 340 340" class="w-full h-full opacity-8" style="animation: rotateSlow 20s linear infinite reverse;">
                        <circle cx="170" cy="170" r="160" fill="none" stroke="#255F4B" stroke-width="1" stroke-dasharray="4 12"/>
                    </svg>
                </div>

                <!-- Main score card -->
                <div class="score-card relative z-10 w-full max-w-sm">
                    <div class="rounded-3xl p-7 relative overflow-hidden"
                         style="background: linear-gradient(145deg, rgba(255,255,255,0.07) 0%, rgba(255,255,255,0.02) 100%);
                                border: 1px solid rgba(203,149,21,0.3);
                                backdrop-filter: blur(20px);
                                box-shadow: 0 30px 80px rgba(0,0,0,0.5), 0 0 0 1px rgba(203,149,21,0.1), inset 0 1px 0 rgba(255,255,255,0.1);">

                        <!-- Card header -->
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest mb-0.5" style="color: rgba(255,255,255,0.4);">Credit Score Update</p>
                                <p class="text-sm font-semibold text-white">Your New Score Is Here!</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #CB9515, #e8b830);">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            </div>
                        </div>

                        <!-- Score arc visual -->
                        <div class="flex justify-center mb-5">
                            <div class="relative" style="width: 160px; height: 90px;">
                                <svg viewBox="0 0 160 90" class="w-full h-full">
                                    <!-- Track -->
                                    <path d="M 10 85 A 70 70 0 0 1 150 85" fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="10" stroke-linecap="round"/>
                                    <!-- Progress (green portion) -->
                                    <path d="M 10 85 A 70 70 0 0 1 150 85" fill="none" stroke="url(#scoreGrad)" stroke-width="10" stroke-linecap="round" class="score-arc"/>
                                    <defs>
                                        <linearGradient id="scoreGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                            <stop offset="0%" stop-color="#255F4B"/>
                                            <stop offset="100%" stop-color="#CB9515"/>
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <!-- Score number in center -->
                                <div class="absolute inset-0 flex flex-col items-center justify-end pb-1">
                                    <span class="text-3xl font-black text-white leading-none" style="font-family: 'Playfair Display', serif;" id="heroScore">742</span>
                                    <span class="text-xs font-semibold mt-0.5" style="color: #CB9515;">Excellent</span>
                                </div>
                            </div>
                        </div>

                        <!-- Bureau scores -->
                        <div class="grid grid-cols-3 gap-3 mb-5">
                            @php
                            $bureaus = [
                                ['name' => 'Equifax', 'score' => '738', 'delta' => '+112', 'color' => '#CB9515'],
                                ['name' => 'Experian', 'score' => '742', 'delta' => '+118', 'color' => '#e8b830'],
                                ['name' => 'TransUnion', 'score' => '735', 'delta' => '+107', 'color' => '#CB9515'],
                            ];
                            @endphp
                            @foreach($bureaus as $b)
                            <div class="text-center rounded-xl py-3 px-2" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.07);">
                                <div class="text-lg font-black text-white leading-none mb-0.5" style="font-family: 'Playfair Display', serif;">{{ $b['score'] }}</div>
                                <div class="text-xs font-bold mb-1" style="color: #4ade80;">{{ $b['delta'] }}</div>
                                <div class="text-xs" style="color: rgba(255,255,255,0.4);">{{ $b['name'] }}</div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Items removed bar -->
                        <div class="rounded-xl p-4" style="background: rgba(37,95,75,0.15); border: 1px solid rgba(37,95,75,0.3);">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold text-white">Negative Items Removed</span>
                                <span class="text-xs font-black" style="color: #CB9515;">31 / 31</span>
                            </div>
                            <div class="w-full rounded-full h-2" style="background: rgba(255,255,255,0.08);">
                                <div class="h-2 rounded-full" style="width: 100%; background: linear-gradient(90deg, #255F4B, #CB9515);"></div>
                            </div>
                            <p class="text-xs mt-2" style="color: rgba(255,255,255,0.4);">Collections · Late Pays · Inquiries</p>
                        </div>

                        <!-- Subtle inner glow -->
                        <div class="absolute -bottom-10 -right-10 w-40 h-40 rounded-full opacity-20" style="background: radial-gradient(circle, #CB9515, transparent); filter: blur(30px);"></div>
                    </div>

                    <!-- Floating micro-cards -->
                    <div class="float-card-1 absolute -left-12 top-8 hidden sm:block">
                        <div class="rounded-2xl px-4 py-3 flex items-center gap-3 whitespace-nowrap"
                             style="background: rgba(10,10,10,0.9); border: 1px solid rgba(37,95,75,0.5); backdrop-filter: blur(12px); box-shadow: 0 8px 30px rgba(0,0,0,0.4);">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0" style="background: rgba(37,95,75,0.3);">
                                <svg class="w-4 h-4" style="color: #4ade80;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-white leading-none">Collection Removed</p>
                                <p class="text-xs mt-0.5" style="color: rgba(255,255,255,0.4);">Just updated</p>
                            </div>
                        </div>
                    </div>

                    <div class="float-card-2 absolute -right-10 bottom-16 hidden sm:block">
                        <div class="rounded-2xl px-4 py-3 flex items-center gap-3 whitespace-nowrap"
                             style="background: rgba(10,10,10,0.9); border: 1px solid rgba(203,149,21,0.4); backdrop-filter: blur(12px); box-shadow: 0 8px 30px rgba(0,0,0,0.4);">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.15);">
                                <svg class="w-4 h-4" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold leading-none" style="color: #CB9515;">+168 Points</p>
                                <p class="text-xs mt-0.5" style="color: rgba(255,255,255,0.4);">This round</p>
                            </div>
                        </div>
                    </div>

                    <div class="float-card-3 absolute -left-6 -bottom-6 hidden sm:block">
                        <div class="rounded-2xl px-4 py-2.5 flex items-center gap-2.5 whitespace-nowrap"
                             style="background: linear-gradient(135deg, #CB9515, #e8b830); box-shadow: 0 8px 24px rgba(203,149,21,0.4);">
                            <svg class="w-3.5 h-3.5 text-black" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <p class="text-xs font-black text-black">5-Star Results</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Stats bar at bottom -->
    <div class="relative w-full border-t" style="border-color: rgba(203,149,21,0.12); background: rgba(255,255,255,0.02); backdrop-filter: blur(4px);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 sm:grid-cols-4">
                @php
                $statsBar = [
                    ['val' => '500+', 'label' => 'Points Gained'],
                    ['val' => '10', 'label' => 'Day Min Results'],
                    ['val' => '3', 'label' => 'Bureaus Covered'],
                    ['val' => '6', 'label' => 'Rounds Included'],
                ];
                @endphp
                @foreach($statsBar as $i => $s)
                <div class="py-4 sm:py-5 px-4 sm:px-8 text-center border-r border-b sm:border-b-0 {{ $i >= 2 ? 'border-b-0' : '' }}" style="border-color: rgba(255,255,255,0.06);">
                    <div class="text-2xl sm:text-3xl font-black leading-none mb-1" style="font-family: 'Playfair Display', serif; color: #CB9515;">{{ $s['val'] }}</div>
                    <div class="text-xs uppercase tracking-wide font-medium" style="color: rgba(255,255,255,0.4);">{{ $s['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Scroll indicator -->
    <a href="#learn-more" class="absolute bottom-20 left-1/2 -translate-x-1/2 hidden lg:flex flex-col items-center gap-2 group" style="color: rgba(255,255,255,0.3);">
        <span class="text-xs uppercase tracking-[0.2em] group-hover:text-gold transition-colors" style="font-size: 0.6rem;">Scroll</span>
        <div class="hero-scroll-dot w-5 h-5 rounded-full border flex items-center justify-center" style="border-color: rgba(203,149,21,0.4);">
            <svg class="w-2.5 h-2.5" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
        </div>
    </a>

</section>


<!-- ============================================================
     SECTION 2: WHAT WE DO + PROCESS
     ============================================================ -->
<section id="learn-more" class="py-14 sm:py-20 lg:py-24 bg-dark-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section header -->
        <div class="text-center mb-16 reveal">
            <div class="section-divider"></div>
            <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">How It Works</span>
            <h2 class="text-4xl sm:text-5xl font-black text-white mb-5" style="font-family: 'Playfair Display', serif;">
                Your Journey to Better Credit
            </h2>
            <p class="text-lg max-w-2xl mx-auto" style="color: rgba(255,255,255,0.55);">
                We guide you through the credit process with clarity and intention. You stay supported, informed, and confident at every stage.
            </p>
        </div>

        <!-- Process Steps -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5 sm:gap-6 lg:gap-8 mb-10 sm:mb-14 lg:mb-16">
            @php
            $steps = [
                ['num' => '01', 'title' => 'Review & Analyze', 'desc' => 'We review your credit reports from all three bureaus to identify inaccurate, outdated, or unverifiable items affecting your score.', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                ['num' => '02', 'title' => 'Dispute & Challenge', 'desc' => 'We prepare and submit disputes on your behalf following the Fair Credit Reporting Act and applicable consumer protection laws.', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                ['num' => '03', 'title' => 'Monitor & Update', 'desc' => 'Receive consistent updates after each dispute cycle. Credit bureaus respond within 30–45 days. Access your secure portal anytime.', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ];
            @endphp

            @foreach($steps as $i => $step)
            <div class="card-dark p-6 sm:p-8 rounded-2xl reveal relative overflow-hidden" style="animation-delay: {{ $i * 0.15 }}s;">
                <div class="absolute top-0 right-0 text-8xl font-black opacity-5 leading-none" style="color: #CB9515; font-family: 'Playfair Display', serif;">{{ $step['num'] }}</div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-6" style="background: rgba(37,95,75,0.2); border: 1px solid rgba(37,95,75,0.4);">
                    <svg class="w-7 h-7" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $step['icon'] }}"/></svg>
                </div>
                <div class="text-xs font-bold uppercase tracking-widest mb-3" style="color: #CB9515;">Step {{ $step['num'] }}</div>
                <h3 class="text-xl font-bold text-white mb-3" style="font-family: 'Playfair Display', serif;">{{ $step['title'] }}</h3>
                <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.55);">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>

        <!-- What We Remove -->
        <div class="rounded-2xl sm:rounded-3xl p-5 sm:p-8 lg:p-10 reveal" style="background: rgba(37,95,75,0.08); border: 1px solid rgba(37,95,75,0.3);">
            <div class="text-center mb-6 sm:mb-8">
                <h3 class="text-2xl sm:text-3xl font-black text-white mb-3" style="font-family: 'Playfair Display', serif;">What We Can Remove</h3>
                <p class="text-sm" style="color: rgba(255,255,255,0.5);">We challenge negative items across all three credit bureaus</p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @php
                $items = ['Foreclosures','Student Loans','Late Payments','Bankruptcies','Collections','Judgements','Repossessions','Child Support','Charge-Offs','Medical Bills','Public Records','Hard Inquiries'];
                @endphp
                @foreach($items as $item)
                <div class="flex items-center gap-3 px-4 py-3 rounded-xl" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(203,149,21,0.15);">
                    <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.15);">
                        <svg class="w-3 h-3" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="text-sm font-medium text-white">{{ $item }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     SECTION 3: MEET THE FOUNDER
     ============================================================ -->
<section class="py-16 sm:py-24 relative overflow-hidden" style="background: #0a0a0a;">
    <div class="absolute inset-0 opacity-4" style="background-image: radial-gradient(circle at 1px 1px, #CB9515 1px, transparent 0); background-size: 50px 50px;"></div>
    <div class="absolute top-1/4 right-0 w-80 h-80 rounded-full opacity-10 blur-3xl pointer-events-none" style="background: #CB9515;"></div>
    <div class="absolute bottom-1/4 left-0 w-64 h-64 rounded-full opacity-8 blur-3xl pointer-events-none" style="background: #255F4B;"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">

            <!-- Left: CEO Photos -->
            <div class="relative reveal">
                <div class="relative z-10 rounded-3xl overflow-hidden shadow-2xl" style="border: 2px solid rgba(203,149,21,0.35);">
                    <img src="/images/ceo.png"
                         alt="Role Model Solutions Founder & CEO"
                         class="w-full h-auto object-cover object-top"
                         style="max-height: 560px;"
                         loading="lazy">
                    <div class="absolute bottom-0 left-0 right-0 h-1" style="background: linear-gradient(90deg, transparent, #CB9515, #f0c842, #CB9515, transparent);"></div>
                </div>
                <div class="absolute -bottom-5 -right-4 sm:-right-8 w-32 sm:w-44 z-20 float-card-2 shadow-2xl">
                    <div class="rounded-2xl overflow-hidden" style="border: 2px solid rgba(203,149,21,0.6);">
                        <img src="/images/ceo1.png"
                             alt="Role Model Solutions CEO"
                             class="w-full h-auto object-cover"
                             loading="lazy">
                    </div>
                </div>
                <div class="absolute -top-6 -left-6 w-32 h-32 rounded-full opacity-20 border-2 hidden sm:block" style="border-color: #CB9515;"></div>
            </div>

            <!-- Right: Bio & Quote -->
            <div class="reveal lg:pl-4 pb-8 lg:pb-0">
                <div class="section-divider" style="margin: 0 0 1.5rem 0;"></div>
                <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Meet the Founder</span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mb-6" style="font-family: 'Playfair Display', serif;">
                    Meet BJ McAdory,<br><span class="gold-gradient">Founder & CEO</span>
                </h2>
                <div class="space-y-4 text-base leading-relaxed mb-8" style="color: rgba(255,255,255,0.65);">
                    <p>BJ McAdory is a seasoned financial professional with <strong class="text-white">over 14 years of experience</strong> in the financial industry. His journey began after witnessing family and friends repeatedly face denials due to poor credit — so he took matters into his own hands and successfully rebuilt his own credit profile.</p>
                    <p>What started as helping loved ones quickly evolved into a true passion — and that passion became <strong class="text-white">Role Model Solutions.</strong> Today, BJ is committed to empowering others to shift their credit from negative to positive, guiding them toward better rates, homeownership, vehicle approvals, and financial stability.</p>
                </div>

                <blockquote class="mb-8 pl-5 py-2" style="border-left: 3px solid #CB9515;">
                    <p class="text-base sm:text-lg italic text-white mb-2" style="font-family: 'Playfair Display', serif;">"I believe credit transformation starts with trust and discipline. When structure improves, opportunity follows."</p>
                    <cite class="text-sm not-italic" style="color: #CB9515;">— BJ McAdory, Founder & CEO</cite>
                </blockquote>

                <div class="grid grid-cols-3 gap-3 sm:gap-4">
                    <div class="text-center py-4 px-3 rounded-2xl" style="background: rgba(203,149,21,0.08); border: 1px solid rgba(203,149,21,0.2);">
                        <div class="text-2xl sm:text-3xl font-black mb-1" style="color: #CB9515; font-family: 'Playfair Display', serif;">500+</div>
                        <div class="text-xs" style="color: rgba(255,255,255,0.5);">Clients Helped</div>
                    </div>
                    <div class="text-center py-4 px-3 rounded-2xl" style="background: rgba(203,149,21,0.08); border: 1px solid rgba(203,149,21,0.2);">
                        <div class="text-2xl sm:text-3xl font-black mb-1" style="color: #CB9515; font-family: 'Playfair Display', serif;">45</div>
                        <div class="text-xs" style="color: rgba(255,255,255,0.5);">Day Results</div>
                    </div>
                    <div class="text-center py-4 px-3 rounded-2xl" style="background: rgba(203,149,21,0.08); border: 1px solid rgba(203,149,21,0.2);">
                        <div class="text-2xl sm:text-3xl font-black mb-1" style="color: #CB9515; font-family: 'Playfair Display', serif;">3</div>
                        <div class="text-xs" style="color: rgba(255,255,255,0.5);">Bureaus Covered</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     SECTION 4: LEAD CAPTURE FORM (→ GHL Webhook)
     ============================================================ -->
<section id="start" class="py-14 sm:py-20 lg:py-24 relative overflow-hidden" style="background: linear-gradient(135deg, #0a1a14 0%, #0f2419 50%, #0a1a14 100%);">

    <!-- Background decorations -->
    <div class="absolute top-0 left-0 w-full h-full opacity-5" style="background-image: radial-gradient(ellipse at top left, #CB9515 0%, transparent 50%), radial-gradient(ellipse at bottom right, #255F4B 0%, transparent 50%);"></div>

    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-12 lg:gap-16 items-center">

            <!-- Left: Copy -->
            <div class="reveal">
                <div class="section-divider" style="margin: 0 0 1.5rem 0;"></div>
                <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Free Credit Review</span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mb-5 sm:mb-6" style="font-family: 'Playfair Display', serif;">
                    Ready to Start Your Credit Journey?
                </h2>
                <p class="text-lg mb-8 leading-relaxed" style="color: rgba(255,255,255,0.6);">
                    Take the first step today. Fill out the form and our team will reach out to schedule your free credit review consultation.
                </p>

                <ul class="space-y-4">
                    @php
                    $perks = ['No obligation free consultation','Personalized credit strategy','Fast 10–45 day results','Secure & confidential process'];
                    @endphp
                    @foreach($perks as $perk)
                    <li class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.2); border: 1px solid rgba(203,149,21,0.4);">
                            <svg class="w-3 h-3" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-sm font-medium text-white">{{ $perk }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>

            <!-- Right: Form -->
            <div class="reveal">
                <div class="rounded-3xl p-8 sm:p-10" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(203,149,21,0.25); backdrop-filter: blur(10px);">
                    <h3 class="text-2xl font-bold text-white mb-2" style="font-family: 'Playfair Display', serif;">Start My Credit Review</h3>
                    <p class="text-sm mb-7" style="color: rgba(255,255,255,0.45);">We'll contact you within 24 hours.</p>

                    <div id="form-success" class="hidden rounded-2xl p-6 mb-6 text-center" style="background: rgba(37,95,75,0.2); border: 1px solid rgba(37,95,75,0.5);">
                        <svg class="w-12 h-12 mx-auto mb-3" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-white font-semibold text-lg mb-1">You're on your way!</p>
                        <p class="text-sm" style="color: rgba(255,255,255,0.6);">We'll reach out within 24 hours to schedule your free review.</p>
                    </div>

                    <form id="credit-review-form" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide mb-2" style="color: rgba(255,255,255,0.5);">First Name</label>
                                <input type="text" name="first_name" required placeholder="John" class="form-input w-full px-4 py-3 rounded-xl text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide mb-2" style="color: rgba(255,255,255,0.5);">Last Name</label>
                                <input type="text" name="last_name" required placeholder="Doe" class="form-input w-full px-4 py-3 rounded-xl text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide mb-2" style="color: rgba(255,255,255,0.5);">Email Address</label>
                            <input type="email" name="email" required placeholder="john@example.com" class="form-input w-full px-4 py-3 rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide mb-2" style="color: rgba(255,255,255,0.5);">Phone Number</label>
                            <input type="tel" name="phone" id="phone-lead" required placeholder="(555) 000-0000" maxlength="14" autocomplete="tel" inputmode="numeric" class="form-input w-full px-4 py-3 rounded-xl text-sm">
                            <p class="phone-error hidden mt-1.5 text-xs" style="color:#ef4444;">Enter a valid 10-digit US number: (XXX) XXX-XXXX</p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide mb-2" style="color: rgba(255,255,255,0.5);">Current Credit Score (approx.)</label>
                            <select name="credit_score_range" class="form-input w-full px-4 py-3 rounded-xl text-sm">
                                <option value="" style="background:#1a1a1a;">Select range...</option>
                                <option value="below_500" style="background:#1a1a1a;">Below 500</option>
                                <option value="500_579" style="background:#1a1a1a;">500 – 579</option>
                                <option value="580_669" style="background:#1a1a1a;">580 – 669</option>
                                <option value="670_739" style="background:#1a1a1a;">670 – 739</option>
                                <option value="740_plus" style="background:#1a1a1a;">740+</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide mb-2" style="color: rgba(255,255,255,0.5);">Primary Goal</label>
                            <select name="goal" class="form-input w-full px-4 py-3 rounded-xl text-sm">
                                <option value="" style="background:#1a1a1a;">What's your goal?</option>
                                <option value="buy_home" style="background:#1a1a1a;">Buy a Home</option>
                                <option value="car_loan" style="background:#1a1a1a;">Get a Car Loan</option>
                                <option value="business_funding" style="background:#1a1a1a;">Business Funding</option>
                                <option value="remove_negatives" style="background:#1a1a1a;">Remove Negative Items</option>
                                <option value="raise_score" style="background:#1a1a1a;">Raise My Score</option>
                                <option value="other" style="background:#1a1a1a;">Other</option>
                            </select>
                        </div>

                        <div class="pt-2">
                            <button type="submit" id="submit-btn" class="btn-gold w-full py-4 rounded-xl text-sm font-bold tracking-wide flex items-center justify-center gap-2">
                                <span id="btn-text">Start My Free Review</span>
                                <svg id="btn-arrow" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                <svg id="btn-spinner" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            </button>
                        </div>

                        <p class="text-center text-xs" style="color: rgba(255,255,255,0.3);">
                            By submitting, you agree to be contacted by Role Model Solutions.<br>
                            <a href="/terms" class="underline hover:text-gold transition-colors">Terms & Conditions</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     SECTION 4: SERVICES / PRICING
     ============================================================ -->
<section id="services" class="py-14 sm:py-20 lg:py-24 bg-dark-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16 reveal">
            <div class="section-divider"></div>
            <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Pricing Plans</span>
            <h2 class="text-4xl sm:text-5xl font-black text-white mb-5" style="font-family: 'Playfair Display', serif;">
                Choose Your Path to<br><span class="gold-gradient">Better Credit</span>
            </h2>
            <p class="text-lg max-w-2xl mx-auto" style="color: rgba(255,255,255,0.55);">
                Choose the program that aligns with your current situation and long-term goals.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 lg:gap-8 mb-10 sm:mb-14 lg:mb-16">

            <!-- Skool Community – Most Popular (Position 1) -->
            <div class="skool-card p-6 sm:p-8 rounded-3xl reveal relative" style="animation-delay: 0s;">
                <div class="flex items-center justify-between mb-6">
                    <div class="badge-gold inline-block">Skool Community</div>
                    <div class="badge-gold px-4 py-1 whitespace-nowrap">⭐ Most Popular</div>
                </div>
                <div class="mb-6">
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-black text-white" style="font-family: 'Playfair Display', serif;">Monthly</span>
                    </div>
                    <p class="text-xs mt-2 font-medium" style="color: #CB9515;">Community + DFY Credit Repair</p>
                </div>
                <p class="text-sm mb-3 font-bold text-white">Done-For-You Credit Repair, Every Month</p>
                <p class="text-sm mb-6 leading-relaxed" style="color: rgba(255,255,255,0.65);">
                    Join our exclusive Skool community for monthly access to Done-For-You credit repair, live coaching, and educational resources.
                </p>
                <ul class="space-y-3 mb-8">
                    @php
                    $skoolFeatures = ['Done-For-You credit repair','Live coaching sessions','Credit education resources','Community support','Monthly billing flexibility','Exclusive member benefits'];
                    @endphp
                    @foreach($skoolFeatures as $f)
                    <li class="flex items-center gap-3 text-sm" style="color: rgba(255,255,255,0.8);">
                        <svg class="w-4 h-4 flex-shrink-0" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        {{ $f }}
                    </li>
                    @endforeach
                </ul>
                <a href="https://www.skool.com/the-role-model-wealth-society-1470/about" target="_blank" class="btn-gold w-full py-4 rounded-xl text-sm font-bold tracking-wide text-center block inline-flex items-center justify-center gap-2">
                    Join the Community
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>

            <!-- Gold Package (Position 2) -->
            <div class="pricing-card p-6 sm:p-8 rounded-3xl reveal" style="animation-delay: 0.15s;">
                <div class="badge-forest mb-6 inline-block">Gold Package</div>
                <div class="mb-6">
                    <div class="flex items-baseline gap-2">
                        <span class="text-5xl font-black text-white" style="font-family: 'Playfair Display', serif;">$475</span>
                        <span class="text-sm" style="color: rgba(255,255,255,0.4);">one-time</span>
                    </div>
                    <p class="text-xs mt-2 font-medium" style="color: #CB9515;">+ $29.99/month credit monitoring</p>
                </div>
                <p class="text-sm mb-6 leading-relaxed" style="color: rgba(255,255,255,0.55);">
                    Expedited 10–45 day results. 6 Rounds Included. Valid for 6 months.
                </p>
                <ul class="space-y-3 mb-8">
                    @php
                    $goldFeatures = ['Updates every 30–45 days','24/7 client portal access','Dedicated support team','1 client covered','Remove Collections, Inquiries, Repos','Charge Offs, Late Pays, Bankruptcy','Medical Bills, Child Support'];
                    @endphp
                    @foreach($goldFeatures as $f)
                    <li class="flex items-center gap-3 text-sm" style="color: rgba(255,255,255,0.7);">
                        <svg class="w-4 h-4 flex-shrink-0" style="color: #255F4B;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        {{ $f }}
                    </li>
                    @endforeach
                </ul>
                <p class="text-xs text-center mb-3 italic" style="color: #CB9515;">Ask about our couples pricing if needed</p>
                <a href="https://www.fanbasis.com/agency-checkout/role-model-solutions/k50QX" target="_blank" class="btn-outline-gold w-full py-4 rounded-xl text-sm font-bold tracking-wide text-center block">
                    Get Started – Gold
                </a>
            </div>

            <!-- Platinum Package (Position 3) -->
            <div class="pricing-card featured p-6 sm:p-8 rounded-3xl reveal" style="animation-delay: 0.3s;">
                <div class="badge-gold mb-6 inline-block">Platinum Package</div>
                <div class="mb-6">
                    <div class="flex items-baseline gap-2">
                        <span class="text-5xl font-black text-white" style="font-family: 'Playfair Display', serif;">$1,200</span>
                        <span class="text-sm" style="color: rgba(255,255,255,0.4);">one-time</span>
                    </div>
                    <p class="text-xs mt-2 font-medium" style="color: #CB9515;">+ $29.99/month credit monitoring</p>
                </div>
                <p class="text-sm mb-6 leading-relaxed" style="color: rgba(255,255,255,0.55);">
                    Expedited 10–45 day results. 6 Rounds Included. Valid for 6 months.
                </p>
                <ul class="space-y-3 mb-8">
                    @php
                    $platinumFeatures = ['Everything in Gold Package','Updates every 30–45 days','24/7 client portal access','Dedicated support team','1 client covered','Remove Collections, Inquiries, Repos','Charge Offs, Late Pays, Bankruptcy','Medical Bills, Child Support','Includes 1 Free Trade Line'];
                    @endphp
                    @foreach($platinumFeatures as $f)
                    <li class="flex items-center gap-3 text-sm" style="color: rgba(255,255,255,0.85);">
                        <svg class="w-4 h-4 flex-shrink-0" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        {{ $f }}
                    </li>
                    @endforeach
                </ul>
                <p class="text-xs text-center mb-3 italic" style="color: #CB9515;">Ask about our couples pricing if needed</p>
                <a href="https://www.fanbasis.com/agency-checkout/role-model-solutions/nZ9Ql" target="_blank" class="btn-gold w-full py-4 rounded-xl text-sm font-bold tracking-wide text-center block">
                    Get Started – Platinum
                </a>
            </div>

        </div>

        <!-- Credit Monitoring Note -->
        <div class="rounded-2xl p-6 text-center reveal" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(203,149,21,0.15);">
            <svg class="w-6 h-6 mx-auto mb-3" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-sm" style="color: rgba(255,255,255,0.55);">
                All clients are required to purchase credit monitoring at <strong class="text-white">$29.99/month</strong> through Smart Credit.
                This allows us to pull your updated credit report monthly and send updates. Without it, we cannot access your report or proceed with service.
            </p>
        </div>
    </div>
</section>


<!-- ============================================================
     SECTION 5: TESTIMONIALS
     ============================================================ -->
<section id="testimonials" class="py-14 sm:py-20 lg:py-24 bg-gold-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16 reveal">
            <div class="section-divider"></div>
            <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Real Results</span>
            <h2 class="text-4xl sm:text-5xl font-black text-white mb-5" style="font-family: 'Playfair Display', serif;">
                Client Transformations
            </h2>
            <p class="text-lg max-w-2xl mx-auto" style="color: rgba(255,255,255,0.55);">
                These are real results from real clients. See what's possible when you work with a team that's committed to your success.
            </p>
        </div>

        <!-- Video Testimonials -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4 mb-3 sm:mb-4">
            @php
            $videos = [
                'https://res.cloudinary.com/dirti0apj/video/upload/q_auto/f_auto/v1775324709/WhatsApp_Video_2026-04-04_at_10.20.35_AM_ltlxv8.mp4',
                'https://res.cloudinary.com/dirti0apj/video/upload/q_auto/f_auto/v1775324711/WhatsApp_Video_2026-04-04_at_10.20.34_AM_1_dtvkxv.mp4',
                'https://res.cloudinary.com/dirti0apj/video/upload/q_auto/f_auto/v1775324715/WhatsApp_Video_2026-04-04_at_10.20.34_AM_qzhmze.mp4',
            ];
            @endphp
            @foreach($videos as $i => $src)
            @php
                $poster = str_replace(['/q_auto/f_auto/', '.mp4'], ['/so_auto/', '.jpg'], $src);
            @endphp
            <div class="testimonial-img reveal video-wrap" style="animation-delay: {{ $i * 0.08 }}s;">
                <video
                    src="{{ $src }}"
                    poster="{{ $poster }}"
                    class="w-full h-auto"
                    controls
                    playsinline
                    preload="none"
                    style="display:block;">
                </video>
                <button type="button" class="video-play-btn" aria-label="Play video">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                </button>
            </div>
            @endforeach
        </div>

        <!-- Photo Testimonial Grid -->
        <div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 mb-10 sm:mb-12">
            @for($i = 1; $i <= 8; $i++)
            <div class="testimonial-img reveal" style="animation-delay: {{ ($i - 1) * 0.08 }}s;">
                <img src="/images/{{ $i }}.png"
                     alt="Client {{ $i }} Credit Score Results – Role Model Solutions"
                     class="w-full h-auto"
                     loading="lazy">
            </div>
            @endfor
        </div>

        <!-- CTA -->
        <div class="text-center reveal">
            <p class="text-base sm:text-lg mb-2 font-semibold text-white">Your transformation is next.</p>
            <p class="text-sm mb-7" style="color: rgba(255,255,255,0.5);">Every one of these results started with a single free consultation.</p>
            <a href="/appointments" class="btn-gold px-10 py-4 rounded-full text-sm font-bold tracking-wide inline-flex items-center gap-2">
                Book My Free Consultation
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <p class="mt-5 text-xs" style="color: rgba(255,255,255,0.25);">*Results vary. No removals are guaranteed. Outcomes depend on creditor verification under the FCRA.</p>
        </div>
    </div>
</section>


<!-- ============================================================
     SECTION 6: LIFE AFTER CREDIT – WHAT IT UNLOCKS
     ============================================================ -->
<section class="py-14 sm:py-20 bg-dark-section overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10 sm:mb-14 reveal">
            <div class="section-divider"></div>
            <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Your Future With Better Credit</span>
            <h2 class="text-3xl sm:text-4xl font-black text-white mb-4" style="font-family: 'Playfair Display', serif;">
                Open Doors That Were<br>Once Closed to You
            </h2>
            <p class="text-base max-w-2xl mx-auto" style="color: rgba(255,255,255,0.55);">Better credit is more than a number — it's the key to a life with real options and financial freedom.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6">
            @php
            $goals = [
                [
                    'img' => 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=700&q=80',
                    'label' => 'Buy Your Dream Home',
                    'desc' => 'Qualify for better mortgage rates and finally step into the home you\'ve been working toward.',
                    'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                ],
                [
                    'img' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=700&q=80',
                    'label' => 'Finance Your Vehicle',
                    'desc' => 'Get approved for auto loans with lower interest rates, better terms, and the car you deserve.',
                    'icon' => 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4',
                ],
                [
                    'img' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=700&q=80',
                    'label' => 'Secure Business Funding',
                    'desc' => 'Access the capital to launch or scale your business when your personal credit profile is strong.',
                    'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                ],
            ];
            @endphp
            @foreach($goals as $i => $goal)
            <div class="reveal group rounded-3xl overflow-hidden" style="animation-delay: {{ $i * 0.12 }}s; border: 1px solid rgba(203,149,21,0.15);">
                <div class="relative h-56 sm:h-60 overflow-hidden">
                    <img src="{{ $goal['img'] }}"
                         alt="{{ $goal['label'] }}"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                         loading="lazy">
                    <div class="absolute inset-0" style="background: linear-gradient(to bottom, rgba(0,0,0,0.05) 0%, rgba(0,0,0,0.7) 100%);"></div>
                    <div class="absolute top-4 left-4 w-9 h-9 rounded-xl flex items-center justify-center" style="background: #CB9515;">
                        <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $goal['icon'] }}"/></svg>
                    </div>
                </div>
                <div class="p-5 sm:p-6" style="background: rgba(255,255,255,0.03);">
                    <h3 class="text-lg font-black text-white mb-2" style="font-family: 'Playfair Display', serif;">{{ $goal['label'] }}</h3>
                    <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.55);">{{ $goal['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


<!-- ============================================================
     SECTION 7: FAQ
     ============================================================ -->
<section class="py-14 sm:py-20 lg:py-24 bg-dark-section">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-10 sm:mb-14 reveal">
            <div class="section-divider"></div>
            <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">FAQs</span>
            <h2 class="text-3xl sm:text-4xl font-black text-white mb-4" style="font-family: 'Playfair Display', serif;">Questions We Hear Most</h2>
            <p class="text-base" style="color: rgba(255,255,255,0.5);">Everything you need to know before getting started.</p>
        </div>

        @php
        $faqs = [
            ['q' => 'Do I need a consultation?', 'a' => 'While a consultation isn\'t required to get started, we strongly recommend it. During your free consultation, we review your specific credit situation, explain what can realistically be addressed, and match you with the right package for your goals.'],
            ['q' => 'What items can you remove?', 'a' => 'We can challenge collections, late payments, charge-offs, repossessions, bankruptcies, medical bills, foreclosures, student loans, judgements, child support, public records, and hard inquiries — any negative item that is inaccurate, outdated, or unverifiable under the FCRA.'],
            ['q' => 'How long does the process take?', 'a' => 'Most clients begin seeing results within 10–45 days after their first dispute cycle. Our packages include 6 rounds of disputes valid for 6 months. Credit bureau response times typically fall within 30–45 days per round.'],
            ['q' => 'How do I get started?', 'a' => 'Select a package above, or book a free consultation to discuss your options. Once enrolled, you\'ll set up Smart Credit monitoring ($29.99/month) and we\'ll begin reviewing your reports immediately.'],
            ['q' => 'What is the Skool community?', 'a' => 'Our Skool community offers a monthly subscription that includes Done-For-You credit repair, live coaching, educational resources, and community support — perfect for those who want ongoing guidance and accountability.'],
        ];
        @endphp

        <div class="space-y-3">
            @foreach($faqs as $faq)
            <div class="faq-item card-dark rounded-2xl overflow-hidden">
                <button class="faq-trigger w-full text-left px-6 py-5 flex items-center justify-between gap-4">
                    <span class="text-base font-semibold text-white">{{ $faq['q'] }}</span>
                    <svg class="faq-icon w-5 h-5 flex-shrink-0" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="px-6 pb-5">
                        <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.6);">{{ $faq['a'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


<!-- ============================================================
     SECTION 8: FINAL CTA BANNER
     ============================================================ -->
<section class="py-16 sm:py-20 relative overflow-hidden" style="background: linear-gradient(135deg, #255F4B 0%, #1a4534 50%, #255F4B 100%);">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, #CB9515 1px, transparent 0); background-size: 30px 30px;"></div>
    <div class="relative max-w-4xl mx-auto px-4 text-center reveal">
        <div class="inline-flex items-center gap-2 mb-5 px-4 py-2 rounded-full" style="background: rgba(203,149,21,0.15); border: 1px solid rgba(203,149,21,0.35);">
            <span class="w-2 h-2 rounded-full animate-pulse flex-shrink-0" style="background: #CB9515;"></span>
            <span class="text-xs font-bold uppercase tracking-widest" style="color: #CB9515;">Take the First Step Today</span>
        </div>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mb-5 sm:mb-6" style="font-family: 'Playfair Display', serif;">
            Your Credit Transformation<br><span class="gold-shimmer">Starts Right Now</span>
        </h2>
        <p class="text-base sm:text-lg mb-3" style="color: rgba(255,255,255,0.8);">
            Structure brings opportunity. Discipline builds the future.
        </p>
        <p class="text-sm mb-8 sm:mb-10" style="color: rgba(255,255,255,0.5);">
            Join hundreds of clients who trusted Role Model Solutions to rebuild their credit — and their future.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center">
            <a href="/appointments" class="btn-gold px-8 sm:px-10 py-4 rounded-full font-bold tracking-wide text-sm inline-flex items-center justify-center gap-2">
                Book Free Consultation
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </a>
            <a href="tel:8336633525" class="px-8 sm:px-10 py-4 rounded-full font-bold tracking-wide text-sm inline-flex items-center justify-center gap-2 transition-all hover:bg-white/10" style="border: 1.5px solid rgba(255,255,255,0.35); color: rgba(255,255,255,0.9);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                Call (833) 663-3525
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // ── Shared helper: 3-second submitting animation ──────────────────────────
    function setSubmitting(btn, textEl, arrowEl, spinnerEl) {
        btn.disabled = true;
        textEl.textContent = 'Submitting...';
        arrowEl && arrowEl.classList.add('hidden');
        spinnerEl && spinnerEl.classList.remove('hidden');

        // Animated dot trail
        let dots = 0;
        return setInterval(() => {
            dots = (dots + 1) % 4;
            textEl.textContent = 'Submitting' + '.'.repeat(dots);
        }, 400);
    }

    // ── Credit Review Form (Section 3) → GHL Webhook ──────────────────────────
    document.getElementById('credit-review-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const btn       = document.getElementById('submit-btn');
        const btnText   = document.getElementById('btn-text');
        const btnArrow  = document.getElementById('btn-arrow');
        const btnSpinner = document.getElementById('btn-spinner');

        const dotInterval = setSubmitting(btn, btnText, btnArrow, btnSpinner);

        const data = Object.fromEntries(new FormData(this));

        // Fire the request + enforce 3-second minimum display time
        const [response] = await Promise.allSettled([
            fetch('/contact/lead', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            }),
            new Promise(resolve => setTimeout(resolve, 3000))   // 3-second minimum
        ]);

        clearInterval(dotInterval);

        // Show success regardless of network result
        this.style.display = 'none';
        document.getElementById('form-success').classList.remove('hidden');
    });

    // ── Testimonial video custom play button ──────────────────────────────────
    document.querySelectorAll('.video-wrap').forEach(wrap => {
        const video = wrap.querySelector('video');
        const btn   = wrap.querySelector('.video-play-btn');
        if (!video || !btn) return;

        btn.addEventListener('click', () => {
            wrap.classList.add('is-playing');
            video.play().catch(() => {});
        });
        video.addEventListener('play',  () => wrap.classList.add('is-playing'));
        video.addEventListener('pause', () => wrap.classList.remove('is-playing'));
        video.addEventListener('ended', () => wrap.classList.remove('is-playing'));
    });
</script>
@endpush
