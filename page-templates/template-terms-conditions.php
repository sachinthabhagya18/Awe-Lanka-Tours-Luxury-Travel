<?php
/**
 * Template Name: Terms & Conditions (Travelik Style)
 * Description: Official General Terms & Conditions for AWELANKA Tours
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<!-- 1. HERO BANNER -->
<section class="relative py-24 md:py-28 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.65) 0%, rgba(8,28,32,0.88) 100%), url('https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="travelik-badge">LEGAL &amp; COMPLIANCE</span>
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-white uppercase tracking-wide mt-2 leading-none">
            TERMS &amp; <span class="text-[#09b5e2]">CONDITIONS</span>
        </h1>
        <div class="mt-4 flex items-center justify-center gap-2 text-xs font-display uppercase tracking-widest text-white">
            <i class="fa-solid fa-house text-[#09b5e2]"></i>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#09b5e2]">Home</a>
            <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
            <span>Terms &amp; Conditions</span>
        </div>
    </div>
</section>

<!-- 2. CONTENT ON CRISP WHITE BACKGROUND -->
<section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800 sjt-white-page">
    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

        <!-- Left Policy Navigation Sidebar -->
        <aside class="lg:col-span-4 lg:sticky lg:top-28 bg-[#081c20] text-white rounded-3xl p-6 sm:p-7 shadow-2xl">
            <span class="travelik-badge">LEGAL POLICIES</span>
            <h3 class="font-display text-2xl font-bold text-white uppercase mb-4">OFFICIAL <span class="text-[#09b5e2]">POLICIES</span></h3>
            <nav class="space-y-2 text-xs sm:text-sm">
                <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#102a30] hover:bg-[#09b5e2] text-white transition-colors">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-user-shield text-[#09b5e2]"></i> Privacy Policy</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
                <a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#09b5e2] text-white font-bold">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-file-contract"></i> Terms &amp; Conditions</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
                <a href="<?php echo esc_url( home_url( '/booking-terms/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#102a30] hover:bg-[#09b5e2] text-white transition-colors">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-calendar-check text-[#09b5e2]"></i> Booking Terms</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
                <a href="<?php echo esc_url( home_url( '/cancellation-refund-policy/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#102a30] hover:bg-[#09b5e2] text-white transition-colors">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-rotate-left text-[#09b5e2]"></i> Cancellation &amp; Refund Policy</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
                <a href="<?php echo esc_url( home_url( '/payment-policy/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#102a30] hover:bg-[#09b5e2] text-white transition-colors">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-credit-card text-[#09b5e2]"></i> Payment Policy</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </nav>
        </aside>

        <!-- Right Detailed Policy Body -->
        <div class="lg:col-span-8 space-y-8">
            <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 sm:p-9 space-y-6">
                <div>
                    <span class="travelik-badge">USER AGREEMENT</span>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase">GENERAL TERMS &amp; CONDITIONS OF SERVICE</h2>
                </div>

                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Welcome to <strong>AWELANKA Tours</strong> (<strong>awelanka.com</strong>). By accessing our website, using our Custom Tour Builder, or booking a tour package or chauffeur-driven vehicle with us, you agree to be bound by the following Terms &amp; Conditions governed by the laws of the Democratic Socialist Republic of Sri Lanka.
                </p>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-globe text-[#09b5e2]"></i>
                            <span>1. Scope of Destination Management Services</span>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            AWELANKA Tours provides private chauffeur-driven holiday packages, bespoke island itineraries, airport transfers, hotel reservations, and wildlife excursion coordination across Sri Lanka. Every signature multi-day tour package includes <strong>exactly two (2) dedicated Relaxation Days</strong> within the advertised duration to ensure unhurried, restorative travel.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-passport text-[#09b5e2]"></i>
                            <span>2. Passports, Visas (ETA) &amp; Travel Insurance</span>
                        </h3>
                        <ul class="space-y-2 text-sm text-slate-600">
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span>All international guests must hold a passport valid for at least <strong>6 months</strong> beyond their arrival date in Sri Lanka and obtain an official Sri Lanka Electronic Travel Authorization (ETA) / Tourist Visa prior to boarding.</span></li>
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span>Comprehensive personal travel and medical insurance (covering flight delays, medical emergencies, baggage loss, and adventure activities) is strongly recommended for all travellers.</span></li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-car-side text-[#09b5e2]"></i>
                            <span>3. Official Chauffeur Fleet &amp; Transport Standards</span>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            All transport is provided strictly via our 6 standardized vehicle categories: <strong>Toyota Axio / Corolla Sedan</strong> ($ 8,000/day), <strong>7-Seater Nissan Caravan</strong> ($ 6,000/day), <strong>10–15-Seater Toyota Hiace</strong> ($ 8,000/day), <strong>23–33-Seater AC Bus</strong> ($ 9,000/day), <strong>55-Seater AC Bus</strong> ($ 8,000/day), and <strong>Tuk-Tuk</strong> ($ 7,000/day). Rates include fuel, chauffeur accommodation, expressway tolls, and parking for the agreed route.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-scale-balanced text-[#09b5e2]"></i>
                            <span>4. Force Majeure &amp; Governing Law</span>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Where extreme weather, natural events, wildlife park closures, or railway schedule changes occur beyond our control, AWELANKA Tours will proactively arrange safe, equivalent alternative routes or activities in consultation with you. Any disputes shall be subject to the exclusive jurisdiction of the courts of Sri Lanka.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php get_footer(); ?>