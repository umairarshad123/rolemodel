@extends('layouts.app')

@section('title', 'The Role Model Wealth Society – Private Community')
@section('meta_description', 'Join The Role Model Wealth Society — Done-For-You credit repair, live coaching, business credit education, and faith-based financial wisdom. $99/month.')

@section('content')

<!-- ============================================================
     HERO
     ============================================================ -->
<section class="relative pt-28 sm:pt-36 pb-16 sm:pb-24 overflow-hidden" style="background: #060606;">
    <div class="absolute inset-0 hero-grid opacity-40"></div>
    <div class="absolute top-0 left-0 w-full h-full pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 rounded-full opacity-15 blur-3xl" style="background: radial-gradient(circle, #255F4B, transparent);"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 rounded-full opacity-10 blur-3xl" style="background: radial-gradient(circle, #CB9515, transparent);"></div>
    </div>

    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <!-- Live badge -->
        <div class="inline-flex items-center gap-2 mb-6 px-4 py-2 rounded-full border" style="border-color: rgba(203,149,21,0.35); background: rgba(203,149,21,0.08);">
            <span class="relative flex h-2 w-2 flex-shrink-0">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" style="background: #CB9515;"></span>
                <span class="relative inline-flex rounded-full h-2 w-2" style="background: #CB9515;"></span>
            </span>
            <span class="text-xs font-bold tracking-widest uppercase" style="color: #CB9515;">Private Community · Now Open</span>
        </div>

        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white mb-5 leading-tight" style="font-family: 'Playfair Display', serif;">
            The Role Model<br><span class="gold-gradient">Wealth Society</span>
        </h1>
        <p class="text-base sm:text-xl max-w-2xl mx-auto leading-relaxed mb-8" style="color: rgba(255,255,255,0.65);">
            We repair your credit <em>while</em> we teach you about credit — so you never end up in the same position again.
        </p>

        <!-- Price + CTA -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-10">
            <a href="https://www.skool.com/the-role-model-wealth-society-1470/about" target="_blank" class="btn-gold px-10 py-4 rounded-full font-black text-base tracking-wide inline-flex items-center gap-3">
                Join for $99/month
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
            <a href="/appointments" class="px-10 py-4 rounded-full font-bold text-base tracking-wide inline-flex items-center gap-2 border transition-all hover:bg-white/5" style="border-color: rgba(203,149,21,0.4); color: #CB9515;">
                Book Free Consultation First
            </a>
        </div>

        <!-- Stats strip -->
        <div class="inline-flex flex-wrap justify-center gap-6 sm:gap-10">
            @php
            $heroStats = [
                ['val' => '$99', 'label' => 'Per Month'],
                ['val' => '$7,661+', 'label' => 'Total Value'],
                ['val' => '3-Bureau', 'label' => 'Credit Repair'],
                ['val' => 'Private', 'label' => 'Community'],
            ];
            @endphp
            @foreach($heroStats as $s)
            <div class="text-center">
                <div class="text-2xl sm:text-3xl font-black" style="color: #CB9515; font-family: 'Playfair Display', serif;">{{ $s['val'] }}</div>
                <div class="text-xs uppercase tracking-widest mt-0.5" style="color: rgba(255,255,255,0.4);">{{ $s['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>


<!-- ============================================================
     ABOUT DON – WHO'S BEHIND THIS
     ============================================================ -->
<section class="py-14 sm:py-20 bg-dark-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            <!-- Left: Photo -->
            <div class="relative reveal">
                <div class="rounded-3xl overflow-hidden shadow-2xl" style="border: 2px solid rgba(203,149,21,0.35);">
                    <img src="/images/ceo.png"
                         alt="BJ Mcadory – Role Model Solutions Founder & CEO"
                         class="w-full h-auto object-cover object-top"
                         style="max-height: 520px;"
                         loading="lazy">
                    <div class="absolute bottom-0 left-0 right-0 h-1" style="background: linear-gradient(90deg, transparent, #CB9515, #f0c842, #CB9515, transparent);"></div>
                </div>
                <!-- Floating ceo1 -->
                <div class="absolute -bottom-5 -right-4 sm:-right-8 w-32 sm:w-40 z-20 float-card-2 shadow-2xl">
                    <div class="rounded-2xl overflow-hidden" style="border: 2px solid rgba(203,149,21,0.6);">
                        <img src="/images/ceo1.png" alt="BJ Mcadory – Role Model Solutions CEO" class="w-full h-auto object-cover" loading="lazy">
                    </div>
                </div>
                <!-- Gold ring -->
                <div class="absolute -top-5 -left-5 w-24 h-24 rounded-full border-2 opacity-20 hidden sm:block" style="border-color: #CB9515;"></div>
            </div>

            <!-- Right: Bio -->
            <div class="reveal pb-8 lg:pb-0">
                <div class="section-divider" style="margin: 0 0 1.5rem 0;"></div>
                <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">About the Founder</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white mb-5" style="font-family: 'Playfair Display', serif;">
                    BJ McAdory —<br><span class="gold-gradient">Founder & CEO</span>
                </h2>
                <div class="space-y-4 text-base leading-relaxed mb-7" style="color: rgba(255,255,255,0.65);">
                    <p>BJ McAdory is a seasoned financial professional with <strong class="text-white">over 14 years of experience</strong> in the financial industry. His journey began after watching family and friends get denied repeatedly because of poor credit — so he rebuilt his own credit profile from the ground up.</p>
                    <p>That passion became Role Model Solutions. Today BJ is committed to <strong class="text-white">empowering others to shift their credit from negative to positive</strong> — guiding them toward better rates, homeownership, vehicle approvals, and real financial stability.</p>
                </div>

                <blockquote class="mb-7 pl-5 py-2" style="border-left: 3px solid #CB9515;">
                    <p class="text-base italic text-white" style="font-family: 'Playfair Display', serif;">"I believe credit transformation starts with trust and discipline. When structure improves, opportunity follows."</p>
                    <cite class="text-sm not-italic mt-2 block" style="color: #CB9515;">— BJ McAdory, Founder & CEO</cite>
                </blockquote>

                <!-- Credential badges -->
                <div class="flex flex-wrap gap-3">
                    @php
                    $creds = ['Credit Repair Specialist', 'Business Credit Expert', 'Live Coach', 'Faith-Based Mentor'];
                    @endphp
                    @foreach($creds as $c)
                    <span class="px-3 py-1.5 rounded-full text-xs font-semibold" style="background: rgba(203,149,21,0.1); border: 1px solid rgba(203,149,21,0.25); color: rgba(255,255,255,0.8);">{{ $c }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     WHAT YOU GET – VALUE STACK  (3 × 3 × 3 × 3 + full-width box)
     ============================================================ -->
<section class="py-16 sm:py-24 relative overflow-hidden" style="background: #07070a;">
    <!-- Ambient glows -->
    <div class="absolute top-0 left-1/4 w-[600px] h-[600px] rounded-full pointer-events-none" style="background: radial-gradient(circle, rgba(37,95,75,0.18) 0%, transparent 70%); filter: blur(60px);"></div>
    <div class="absolute bottom-0 right-1/4 w-[500px] h-[500px] rounded-full pointer-events-none" style="background: radial-gradient(circle, rgba(203,149,21,0.12) 0%, transparent 70%); filter: blur(60px);"></div>
    <!-- Subtle grid -->
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: linear-gradient(rgba(203,149,21,0.8) 1px, transparent 1px), linear-gradient(90deg, rgba(203,149,21,0.8) 1px, transparent 1px); background-size: 60px 60px;"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section header -->
        <div class="text-center mb-14 sm:mb-20 reveal">
            <div class="inline-flex items-center gap-2 mb-5 px-5 py-2 rounded-full" style="background: rgba(203,149,21,0.1); border: 1px solid rgba(203,149,21,0.3);">
                <svg class="w-3.5 h-3.5" style="color: #CB9515;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span class="text-xs font-bold uppercase tracking-widest" style="color: #CB9515;">Everything You Get</span>
            </div>
            <h2 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white mb-5 leading-tight" style="font-family: 'Playfair Display', serif;">
                What You Unlock<br><span class="gold-gradient">When You Join</span>
            </h2>
            <p class="text-base sm:text-lg max-w-2xl mx-auto" style="color: rgba(255,255,255,0.5);">Every benefit below is included in your $99/month — <strong class="text-white">no upsells, no hidden fees, no surprises.</strong></p>
        </div>

        @php
        $rows = [
            /* Row 1 */
            [
                ['title' => 'Full Credit Repair (DFY)', 'value' => '$997', 'desc' => 'Done-For-You dispute services across all 3 bureaus — Experian, Equifax, and TransUnion.', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'color' => '#CB9515'],
                ['title' => 'Credit Monitoring & Tracking', 'value' => '$297', 'desc' => '3-Bureau credit report access so we can properly track your progress and results in real time.', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'color' => '#255F4B'],
                ['title' => 'Credit Repair & Building Modules', 'value' => '$1,194', 'desc' => 'Step-by-step education modules covering everything from disputing errors to building a strong profile.', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'color' => '#CB9515'],
            ],
            /* Row 2 */
            [
                ['title' => 'Weekly 30-Min Live Zoom Coaching', 'value' => '$497', 'desc' => 'Direct access to BJ every week for live Q&A, credit strategy sessions, and accountability.', 'icon' => 'M15 10l4.553-2.069A1 1 0 0121 8.82v6.36a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z', 'color' => '#255F4B'],
                ['title' => 'Budget Tracker + Tradeline Resources', 'value' => '$397', 'desc' => 'Tools to manage your money and understand how tradelines impact your credit score.', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', 'color' => '#CB9515'],
                ['title' => '90-Day Funding Readiness Framework', 'value' => '$997', 'desc' => 'A proven roadmap to get your credit profile ready for business and personal funding approvals.', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => '#255F4B'],
            ],
            /* Row 3 */
            [
                ['title' => 'High-Limit Card Approval Strategy', 'value' => '$997', 'desc' => 'Learn exactly how to position your profile to get approved for high-limit credit cards.', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', 'color' => '#CB9515'],
                ['title' => 'Bank Churning (Free Money Training)', 'value' => '$997', 'desc' => 'Learn how to legally leverage bank bonuses and rewards to generate extra income.', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => '#255F4B'],
                ['title' => 'LLC & Business Credit Education', 'value' => '$894', 'desc' => 'Build business credit separate from your personal credit and position your LLC for funding.', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'color' => '#CB9515'],
            ],
            /* Row 4 */
            [
                ['title' => 'Credit Myths Vault + Monthly Prizes', 'value' => '$394', 'desc' => 'Debunk common credit myths and get rewarded for hitting your financial milestones.', 'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z', 'color' => '#255F4B'],
                ['title' => 'Daily Scripture & Financial Wisdom', 'value' => 'Bonus — Free', 'desc' => 'Faith-based encouragement and daily wisdom to keep you grounded, motivated, and aligned as you build your financial future.', 'icon' => null, 'emoji' => '✝️', 'color' => '#4ade80', 'isFaith' => true],
                ['title' => 'Community Accountability & Support', 'value' => 'Included', 'desc' => 'A private members-only space where you stay accountable, ask questions, and grow alongside others on the same journey.', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => '#CB9515'],
            ],
        ];
        $rowIndex = 0;
        @endphp

        {{-- 4 rows of 3 --}}
        @foreach($rows as $rowNum => $row)
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6 {{ $rowNum < count($rows) - 1 ? 'mb-5 sm:mb-6' : 'mb-5 sm:mb-6' }}">
            @foreach($row as $i => $b)
            @php
                $isFaith  = !empty($b['isFaith']);
                $isBonusStyle = $isFaith;
                $delay = (($rowNum * 3 + $i) % 6) * 0.08;
            @endphp
            <div class="group relative rounded-2xl p-6 reveal transition-all duration-300 hover:-translate-y-1"
                 style="animation-delay: {{ $delay }}s;
                        background: {{ $isBonusStyle ? 'rgba(37,95,75,0.1)' : 'rgba(255,255,255,0.03)' }};
                        border: 1px solid {{ $isBonusStyle ? 'rgba(37,95,75,0.35)' : 'rgba(255,255,255,0.07)' }};">

                @if(!$isBonusStyle)
                <!-- Hover glow -->
                <div class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none" style="background: radial-gradient(circle at 30% 30%, rgba(203,149,21,0.07), transparent 60%);"></div>
                <!-- Top accent line -->
                <div class="absolute top-0 left-6 right-6 h-px rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(90deg, transparent, {{ $b['color'] }}, transparent);"></div>
                @else
                <div class="absolute top-0 right-0 w-40 h-40 rounded-full pointer-events-none" style="background: radial-gradient(circle, rgba(37,95,75,0.25), transparent 70%); filter: blur(30px);"></div>
                @endif

                <div class="relative flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0 transition-transform duration-300 group-hover:scale-110"
                         style="background: {{ $isBonusStyle ? 'rgba(37,95,75,0.3)' : 'linear-gradient(135deg, ' . $b['color'] . '22, ' . $b['color'] . '11)' }};
                                border: 1px solid {{ $isBonusStyle ? 'rgba(37,95,75,0.5)' : $b['color'] . '44' }};">
                        @if(!empty($b['emoji']))
                            <span class="text-xl">{{ $b['emoji'] }}</span>
                        @else
                            <svg class="w-5 h-5" style="color: {{ $b['color'] }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $b['icon'] }}"/>
                            </svg>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="inline-block text-xs font-black px-2.5 py-1 rounded-full mb-2"
                             style="{{ $isBonusStyle
                                ? 'background: rgba(37,95,75,0.25); color: #4ade80; border: 1px solid rgba(37,95,75,0.5);'
                                : 'background: rgba(203,149,21,0.12); color: #CB9515; border: 1px solid rgba(203,149,21,0.2);' }}">
                            @if($isBonusStyle) Bonus — Free @else Value: {{ $b['value'] }} @endif
                        </div>
                        <h3 class="text-sm sm:text-base font-black text-white leading-snug mb-1.5">{{ $b['title'] }}</h3>
                        <p class="text-xs sm:text-sm leading-relaxed" style="color: rgba(255,255,255,0.45);">{{ $b['desc'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endforeach

        {{-- ── Total Value — full width ── --}}
        <div class="reveal">
            <div class="relative rounded-3xl overflow-hidden" style="background: linear-gradient(135deg, #1a0f02 0%, #0f1a10 50%, #1a1200 100%); border: 1px solid rgba(203,149,21,0.3);">
                <!-- Background effects -->
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute top-0 left-0 w-full h-px" style="background: linear-gradient(90deg, transparent, #CB9515, transparent);"></div>
                    <div class="absolute bottom-0 left-0 w-full h-px" style="background: linear-gradient(90deg, transparent, rgba(203,149,21,0.3), transparent);"></div>
                    <div class="absolute -top-20 -left-20 w-72 h-72 rounded-full" style="background: radial-gradient(circle, rgba(203,149,21,0.12), transparent 70%); filter: blur(40px);"></div>
                    <div class="absolute -bottom-20 -right-20 w-72 h-72 rounded-full" style="background: radial-gradient(circle, rgba(37,95,75,0.15), transparent 70%); filter: blur(40px);"></div>
                </div>

                <div class="relative px-7 sm:px-10 py-8 sm:py-10">
                    <div class="flex flex-col lg:flex-row items-center gap-8 lg:gap-12">

                        <!-- Left: What's included -->
                        <div class="flex-1 w-full">
                            <div class="inline-flex items-center gap-2 mb-4 px-3 py-1.5 rounded-full" style="background: rgba(203,149,21,0.1); border: 1px solid rgba(203,149,21,0.25);">
                                <svg class="w-3 h-3" style="color: #CB9515;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span class="text-xs font-bold uppercase tracking-widest" style="color: #CB9515;">Total Combined Value</span>
                            </div>
                            <div class="text-5xl sm:text-6xl font-black line-through mb-1" style="color: rgba(203,149,21,0.35); font-family: 'Playfair Display', serif;">$7,661+</div>
                            <p class="text-sm mb-5" style="color: rgba(255,255,255,0.4);">Everything above — 10 benefits + bonus, all in one place</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach(['DFY Credit Repair', 'Live Coaching', 'Education Modules', 'Business Credit', 'Monitoring & Tracking', 'Daily Scripture'] as $item)
                                <span class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-full" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.55);">
                                    <svg class="w-3 h-3 flex-shrink-0" style="color: #CB9515;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    {{ $item }}
                                </span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="hidden lg:block w-px self-stretch" style="background: linear-gradient(180deg, transparent, rgba(203,149,21,0.3), transparent);"></div>
                        <div class="lg:hidden w-full h-px" style="background: linear-gradient(90deg, transparent, rgba(203,149,21,0.3), transparent);"></div>

                        <!-- Right: Price + CTA -->
                        <div class="text-center lg:text-right flex-shrink-0">
                            <p class="text-xs font-bold uppercase tracking-widest mb-3" style="color: #CB9515; letter-spacing: 0.15em;">Your Investment Today</p>
                            <div class="flex items-end justify-center lg:justify-end gap-1 mb-1">
                                <div class="text-7xl sm:text-8xl font-black text-white leading-none" style="font-family: 'Playfair Display', serif;">$99</div>
                                <div class="pb-3 text-2xl font-bold" style="color: rgba(255,255,255,0.35);">/mo</div>
                            </div>
                            <p class="text-xs mb-6" style="color: rgba(255,255,255,0.3);">Cancel anytime &nbsp;·&nbsp; No contracts</p>
                            <a href="https://www.skool.com/the-role-model-wealth-society-1470/about" target="_blank" class="btn-gold px-8 py-3.5 rounded-full font-black text-sm tracking-wide inline-flex items-center gap-2">
                                Join Now
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- ============================================================
     3-STEP FRAMEWORK
     ============================================================ -->
<section class="py-14 sm:py-20 bg-dark-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10 sm:mb-14 reveal">
            <div class="section-divider"></div>
            <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">The Framework</span>
            <h2 class="text-3xl sm:text-4xl font-black text-white mb-4" style="font-family: 'Playfair Display', serif;">
                The 3-Step Credit Framework<br>Lenders Look For
            </h2>
            <p class="text-base max-w-xl mx-auto" style="color: rgba(255,255,255,0.55);">Stop getting denied. Start qualifying for real funding by mastering what actually matters to lenders.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6">
            @php
            $steps = [
                ['num' => '01', 'title' => 'Repair & Clean', 'desc' => 'Remove inaccurate, outdated, and unverifiable negative items from all 3 bureaus through strategic disputes under the FCRA.', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                ['num' => '02', 'title' => 'Build & Strengthen', 'desc' => 'Add positive tradelines, establish payment history, and optimize your credit utilization to build a lender-friendly profile.', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
                ['num' => '03', 'title' => 'Leverage & Fund', 'desc' => 'Use your improved profile to access high-limit cards, business credit, mortgages, and other funding opportunities you deserve.', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
            @endphp
            @foreach($steps as $i => $step)
            <div class="card-dark p-7 sm:p-8 rounded-2xl reveal relative overflow-hidden" style="animation-delay: {{ $i * 0.12 }}s;">
                <div class="absolute top-0 right-0 text-8xl font-black opacity-4 leading-none select-none" style="color: #CB9515; font-family: 'Playfair Display', serif;">{{ $step['num'] }}</div>
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center mb-5" style="background: rgba(37,95,75,0.2); border: 1px solid rgba(37,95,75,0.4);">
                    <svg class="w-6 h-6" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $step['icon'] }}"/></svg>
                </div>
                <div class="text-xs font-bold uppercase tracking-widest mb-2" style="color: #CB9515;">Step {{ $step['num'] }}</div>
                <h3 class="text-xl font-black text-white mb-3" style="font-family: 'Playfair Display', serif;">{{ $step['title'] }}</h3>
                <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.55);">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


<!-- ============================================================
     COMMUNITY SNAPSHOT
     ============================================================ -->
<section class="py-14 sm:py-20 relative overflow-hidden" style="background: linear-gradient(135deg, #0a1a14 0%, #0f2419 50%, #0a1a14 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            <!-- Left: Stats + features -->
            <div class="reveal">
                <div class="section-divider" style="margin: 0 0 1.5rem 0;"></div>
                <span class="text-xs font-semibold uppercase tracking-widest mb-3 block" style="color: #CB9515;">Inside the Community</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white mb-5" style="font-family: 'Playfair Display', serif;">
                    More Than Credit Repair —<br>It's a Full Financial Reset
                </h2>
                <p class="text-base leading-relaxed mb-7" style="color: rgba(255,255,255,0.6);">
                    The Role Model Wealth Society combines professional credit services with real education, community accountability, and faith-based encouragement — everything you need to not just fix your credit, but <strong class="text-white">keep it strong for life.</strong>
                </p>

                <div class="space-y-4">
                    @php
                    $features = [
                        ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Private Members-Only Access', 'desc' => 'A focused, distraction-free space built for people serious about their credit and finances.'],
                        ['icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'title' => 'Weekly Live Zoom Calls', 'desc' => 'Get your questions answered directly in 30-minute live sessions every week.'],
                        ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Done-For-You Included', 'desc' => 'While you learn, we\'re actively working on your credit disputes in the background.'],
                        ['icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'title' => 'Faith & Finance', 'desc' => 'Daily scripture and financial wisdom to keep you grounded and motivated through the process.'],
                    ];
                    @endphp
                    @foreach($features as $f)
                    <div class="flex gap-4">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5" style="background: rgba(203,149,21,0.12); border: 1px solid rgba(203,149,21,0.25);">
                            <svg class="w-4 h-4" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $f['icon'] }}"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-white mb-0.5">{{ $f['title'] }}</h4>
                            <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.5);">{{ $f['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Right: Community card mock -->
            <div class="reveal">
                <div class="rounded-3xl overflow-hidden shadow-2xl" style="border: 1px solid rgba(203,149,21,0.3); background: rgba(255,255,255,0.03);">
                    <!-- Card header -->
                    <div class="p-6 sm:p-8 border-b" style="border-color: rgba(255,255,255,0.07);">
                        <div class="flex items-center gap-4 mb-5">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0" style="background: linear-gradient(135deg, #CB9515, #e8b830);">
                                <span class="text-2xl font-black text-black" style="font-family: 'Playfair Display', serif;">R</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-white" style="font-family: 'Playfair Display', serif;">The Role Model Wealth Society</h3>
                                <p class="text-xs mt-0.5" style="color: rgba(255,255,255,0.45);">Private · Powered by Skool</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 text-center">
                            <div class="rounded-xl py-3" style="background: rgba(255,255,255,0.04);">
                                <div class="text-xl font-black" style="color: #CB9515;">Private</div>
                                <div class="text-xs" style="color: rgba(255,255,255,0.4);">Access</div>
                            </div>
                            <div class="rounded-xl py-3" style="background: rgba(255,255,255,0.04);">
                                <div class="text-xl font-black" style="color: #CB9515;">$99/mo</div>
                                <div class="text-xs" style="color: rgba(255,255,255,0.4);">All Inclusive</div>
                            </div>
                        </div>
                    </div>
                    <!-- Description -->
                    <div class="p-6 sm:p-8 border-b" style="border-color: rgba(255,255,255,0.07);">
                        <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.65);">
                            <strong class="text-white">🚨 WE REPAIR YOUR CREDIT WHILE WE TEACH YOU ABOUT CREDIT!</strong><br><br>
                            Private Do-It-For-You Credit Repair, financial education, and accountability for everyday people — plus faith-based encouragement.
                        </p>
                    </div>
                    <!-- CTA -->
                    <div class="p-6 sm:p-8">
                        <a href="https://www.skool.com/the-role-model-wealth-society-1470/about" target="_blank" class="btn-gold w-full py-4 rounded-2xl font-black text-base tracking-wide text-center block inline-flex items-center justify-center gap-2">
                            Join for $99/month
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                        <p class="text-center text-xs mt-3" style="color: rgba(255,255,255,0.3);">
                            By joining, you agree to our <a href="/terms" class="underline hover:text-gold transition-colors">Terms & Conditions</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     REQUIREMENT NOTE
     ============================================================ -->
<section class="py-10 bg-dark-section">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
        <div class="rounded-2xl p-6 sm:p-7 flex items-start gap-4" style="background: rgba(203,149,21,0.06); border: 1px solid rgba(203,149,21,0.25);">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.15);">
                <svg class="w-5 h-5" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-white mb-1">One Requirement to Get Started</h4>
                <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.6);">
                    A <strong class="text-white">3-Bureau Credit Report is required</strong> to properly track your progress and results. This allows the team to see exactly what's on your report and begin working on your disputes immediately upon joining.
                </p>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     CTA
     ============================================================ -->
<section class="py-16 sm:py-24 relative overflow-hidden" style="background: linear-gradient(135deg, #255F4B 0%, #1a4534 50%, #255F4B 100%);">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, #CB9515 1px, transparent 0); background-size: 30px 30px;"></div>
    <div class="relative max-w-3xl mx-auto px-4 text-center reveal">
        <div class="inline-flex items-center gap-2 mb-5 px-4 py-2 rounded-full" style="background: rgba(203,149,21,0.2); border: 1px solid rgba(203,149,21,0.4);">
            <span class="w-2 h-2 rounded-full animate-pulse" style="background: #CB9515;"></span>
            <span class="text-xs font-bold uppercase tracking-widest" style="color: #CB9515;">Limited Private Community</span>
        </div>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mb-5" style="font-family: 'Playfair Display', serif;">
            Ready to Repair Your Credit<br><span class="gold-shimmer">& Build Your Future?</span>
        </h2>
        <p class="text-base sm:text-lg mb-4" style="color: rgba(255,255,255,0.8);">
            Join the Role Model Wealth Society today and get full Done-For-You credit repair plus everything else — all for $99/month.
        </p>
        <p class="text-sm mb-8" style="color: rgba(255,255,255,0.55);">
            Over $7,661 in value. Cancel anytime.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="https://www.skool.com/the-role-model-wealth-society-1470/about" target="_blank" class="btn-gold px-10 py-4 rounded-full font-black text-base tracking-wide inline-flex items-center justify-center gap-2">
                Join The Wealth Society – $99/mo
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
            <a href="/appointments" class="px-10 py-4 rounded-full font-bold text-base tracking-wide inline-flex items-center justify-center gap-2 transition-all hover:bg-white/10" style="border: 1.5px solid rgba(255,255,255,0.4); color: rgba(255,255,255,0.9);">
                Talk to Our Team First
            </a>
        </div>
    </div>
</section>

@endsection