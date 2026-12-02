@extends('layouts.app')

@section('title', 'Terms & Conditions – Role Model Solutions')
@section('meta_description', 'Terms of Service and Privacy Policy for Role Model Solutions SMS Program and credit repair services. Birmingham, AL.')

@section('content')

<!-- Hero -->
<section class="relative pt-28 sm:pt-36 pb-12 sm:pb-16 overflow-hidden" style="background: #0a0a0a;">
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 1px 1px, #CB9515 1px, transparent 0); background-size: 40px 40px;"></div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 mb-5 sm:mb-6 px-4 py-2 rounded-full border" style="border-color: rgba(203,149,21,0.3); background: rgba(203,149,21,0.07);">
            <span class="text-xs font-semibold tracking-widest uppercase" style="color: #CB9515;">Legal</span>
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mb-3 sm:mb-4" style="font-family: 'Playfair Display', serif;">
            Terms & Conditions
        </h1>
        <p class="text-base sm:text-lg" style="color: rgba(255,255,255,0.5);">Effective Date: January 22, 2026</p>
    </div>
</section>

<!-- Content -->
<section class="py-10 sm:py-16 bg-dark-section">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Quick Nav -->
        <div class="rounded-2xl p-6 mb-10" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(203,149,21,0.2);">
            <h3 class="text-sm font-bold text-white mb-4 uppercase tracking-widest">Contents</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                @php
                $sections = [
                    ['anchor' => 'sms-program', 'title' => 'SMS Program Terms'],
                    ['anchor' => 'opt-in', 'title' => 'Opt-In Consent'],
                    ['anchor' => 'opt-out', 'title' => 'Opt-Out Instructions'],
                    ['anchor' => 'help', 'title' => 'Help & Support'],
                    ['anchor' => 'credit-repair-disclosure', 'title' => 'Credit Repair Disclosure'],
                    ['anchor' => 'privacy', 'title' => 'Privacy Policy'],
                ];
                @endphp
                @foreach($sections as $sec)
                <a href="#{{ $sec['anchor'] }}" class="flex items-center gap-2 text-sm hover:text-gold transition-colors py-1" style="color: rgba(255,255,255,0.55);">
                    <svg class="w-3 h-3 flex-shrink-0" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    {{ $sec['title'] }}
                </a>
                @endforeach
            </div>
        </div>

        <!-- Terms Content -->
        <div class="space-y-10">

            <!-- SMS Program -->
            <div id="sms-program" class="reveal">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.15);">
                        <span class="text-xs font-black" style="color: #CB9515;">1</span>
                    </div>
                    <h2 class="text-2xl font-black text-white" style="font-family: 'Playfair Display', serif;">
                        Terms of Service – SMS Program
                    </h2>
                </div>
                <div class="rounded-2xl p-7" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">
                    <div class="mb-4">
                        <h3 class="text-base font-bold text-white mb-2">Program Name and Description</h3>
                        <p class="text-sm font-semibold mb-1" style="color: #CB9515;">Program Name: Role Model Solutions SMS Program</p>
                        <p class="text-sm mb-3 leading-relaxed" style="color: rgba(255,255,255,0.65);">
                            The Role Model Solutions SMS Program provides users with text messages that may include, but are not limited to:
                        </p>
                        <ul class="space-y-2">
                            @php
                            $smsItems = ['Service-related updates','Appointment reminders','Program notifications','Educational content','Marketing and promotional messages','Customer support communications'];
                            @endphp
                            @foreach($smsItems as $item)
                            <li class="flex items-center gap-3 text-sm" style="color: rgba(255,255,255,0.65);">
                                <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background: #CB9515;"></div>
                                {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                        <p class="text-sm mt-4" style="color: rgba(255,255,255,0.55);">Message frequency may vary depending on your interaction with Role Model Solutions.</p>
                    </div>
                </div>
            </div>

            <!-- Opt-In -->
            <div id="opt-in" class="reveal">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.15);">
                        <span class="text-xs font-black" style="color: #CB9515;">2</span>
                    </div>
                    <h2 class="text-2xl font-black text-white" style="font-family: 'Playfair Display', serif;">Opt-In Consent</h2>
                </div>
                <div class="rounded-2xl p-7" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">
                    <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.65);">
                        By providing your mobile phone number and opting in, you expressly consent to receive SMS messages from Role Model Solutions. <strong class="text-white">Consent to receive SMS messages is not a condition of purchasing any goods or services.</strong>
                    </p>
                </div>
            </div>

            <!-- Opt-Out -->
            <div id="opt-out" class="reveal">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.15);">
                        <span class="text-xs font-black" style="color: #CB9515;">3</span>
                    </div>
                    <h2 class="text-2xl font-black text-white" style="font-family: 'Playfair Display', serif;">Opt-Out Instructions</h2>
                </div>
                <div class="rounded-2xl p-7" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">
                    <p class="text-sm leading-relaxed mb-4" style="color: rgba(255,255,255,0.65);">
                        You can cancel the SMS service at any time. Simply text <strong class="text-white px-2 py-0.5 rounded" style="background: rgba(203,149,21,0.15); color: #CB9515;">"STOP"</strong> to the shortcode or phone number from which you are receiving messages.
                    </p>
                    <p class="text-sm leading-relaxed mb-5" style="color: rgba(255,255,255,0.65);">
                        Upon sending "STOP," we will send you a confirmation message confirming your unsubscribe status. After confirmation, you will no longer receive SMS messages from us.
                    </p>
                    <div class="rounded-xl p-4" style="background: rgba(37,95,75,0.12); border: 1px solid rgba(37,95,75,0.3);">
                        <h4 class="text-sm font-bold text-white mb-2">Rejoining Instructions</h4>
                        <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.55);">
                            If you previously opted out and wish to rejoin the Role Model Solutions SMS Program, you may do so by signing up again through our website or other opt-in methods. Once re-enrolled, SMS communications will resume.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Help -->
            <div id="help" class="reveal">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.15);">
                        <span class="text-xs font-black" style="color: #CB9515;">4</span>
                    </div>
                    <h2 class="text-2xl font-black text-white" style="font-family: 'Playfair Display', serif;">Help Instructions</h2>
                </div>
                <div class="rounded-2xl p-7" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">
                    <p class="text-sm leading-relaxed mb-5" style="color: rgba(255,255,255,0.65);">
                        If you experience issues with the messaging program, reply with the keyword <strong class="text-white px-2 py-0.5 rounded" style="background: rgba(203,149,21,0.15); color: #CB9515;">"HELP"</strong> for assistance.
                    </p>
                    <p class="text-sm font-semibold mb-3 text-white">You may also contact us directly at:</p>
                    <div class="space-y-2">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:info@rolemodelsolutions.com" class="text-sm hover:text-gold transition-colors" style="color: rgba(255,255,255,0.65);">info@rolemodelsolutions.com</a>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4" style="color: #CB9515;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:8336633525" class="text-sm hover:text-gold transition-colors" style="color: rgba(255,255,255,0.65);">(833) 663-3525</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Credit Repair Disclosure -->
            <div id="credit-repair-disclosure" class="reveal">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.15);">
                        <span class="text-xs font-black" style="color: #CB9515;">5</span>
                    </div>
                    <h2 class="text-2xl font-black text-white" style="font-family: 'Playfair Display', serif;">Credit Repair Disclosure</h2>
                </div>
                <div class="rounded-2xl p-7" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">
                    <p class="text-sm leading-relaxed" style="color: rgba(255,255,255,0.65);">
                        Role Model Solutions provides credit dispute services to assist clients in challenging inaccurate, incomplete, or unverifiable information on their credit reports. <strong class="text-white">Results vary and no specific outcome or credit score increase is guaranteed.</strong> Consumers may dispute credit report information on their own at no cost. All services comply with the Credit Repair Organizations Act (CROA) and the Fair Credit Reporting Act (FCRA).
                    </p>
                </div>
            </div>

            <!-- Privacy Policy -->
            <div id="privacy" class="reveal">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background: rgba(203,149,21,0.15);">
                        <span class="text-xs font-black" style="color: #CB9515;">6</span>
                    </div>
                    <h2 class="text-2xl font-black text-white" style="font-family: 'Playfair Display', serif;">Privacy Policy</h2>
                </div>
                <div class="rounded-2xl p-7" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">
                    <div class="space-y-5 text-sm leading-relaxed" style="color: rgba(255,255,255,0.65);">
                        <p style="color: rgba(255,255,255,0.45);">Privacy Policy last updated: December 2, 2026</p>
                        <div>
                            <h4 class="text-base font-bold text-white mb-2">Information We Collect</h4>
                            <p>We collect information you provide directly to us, such as your name, email address, phone number, and credit-related information necessary to provide our services.</p>
                        </div>
                        <div>
                            <h4 class="text-base font-bold text-white mb-2">How We Use Your Information</h4>
                            <p>Your information is used to provide credit repair services, communicate service updates, process transactions, and comply with legal obligations. We do not sell your personal information to third parties.</p>
                        </div>
                        <div>
                            <h4 class="text-base font-bold text-white mb-2">Data Security</h4>
                            <p>We implement industry-standard security measures to protect your personal and financial information. All data transmission is encrypted using SSL/TLS protocols.</p>
                        </div>
                        <div>
                            <h4 class="text-base font-bold text-white mb-2">Cookies and Advertising Measurement</h4>
                            <p class="mb-3">We use cookies to run this website. With your permission, we also use cookies and the Meta Pixel to measure and improve our advertising on Facebook and Instagram. If you accept, information about your activity is shared with Meta Platforms, Inc., both from your browser and from our server. This includes pages and pricing you view, buttons, links and videos you use, how far you scroll, forms you start or submit, appointments you book, and purchases or subscriptions, including the amount paid.</p>
                            <p class="mb-3">Along with this activity, Meta may receive your IP address, browser and device details, the address of the page, and Meta cookie or ad click identifiers. We do not send Meta your name, email address, phone number, form answers, credit score, credit report information or payment card details.</p>
                            <p>We also keep our own record of how visitors reach us (such as the campaign or referring website) and of form submissions, appointments and payments. The IP address, browser details and Meta identifiers we store to connect a later appointment or payment to your visit are deleted after about {{ (int) config('meta.retention_days', 90) }} days without a new form submission.</p>
                        </div>
                        <div>
                            <h4 class="text-base font-bold text-white mb-2">Your Choices</h4>
                            <p>Nothing is shared with Meta through this website unless you select Accept on the cookie notice. You can change your choice at any time using the Cookie Preferences link at the bottom of the page. We treat a Global Privacy Control signal from your browser as a decline. Appointments and payments follow the choice that applied when you last submitted a form on this website, so contact us if you want to withdraw that permission. Meta handles the information it receives under its own <a href="https://www.facebook.com/privacy/policy/" target="_blank" rel="noopener" class="hover:text-gold transition-colors" style="color: #CB9515;">Privacy Policy</a>.</p>
                        </div>
                        <div>
                            <h4 class="text-base font-bold text-white mb-2">Contact for Privacy Concerns</h4>
                            <p>For privacy-related questions, contact us at <a href="mailto:info@rolemodelsolutions.com" class="hover:text-gold transition-colors" style="color: #CB9515;">info@rolemodelsolutions.com</a> or call <a href="tel:8336633525" class="hover:text-gold transition-colors" style="color: #CB9515;">(833) 663-3525</a>.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Footer note -->
        <div class="mt-12 pt-8 border-t reveal" style="border-color: rgba(255,255,255,0.08);">
            <p class="text-xs text-center" style="color: rgba(255,255,255,0.3);">
                &copy; {{ date('Y') }} Role Model Solutions. All Rights Reserved.<br>
                201 Beacon Parkway W. Suite 320, Birmingham, AL 35209
            </p>
        </div>

    </div>
</section>

@endsection
