<?php
/**
 * Template Name: Booking Terms (Travelik Style)
 * Description: Official Booking Confirmation, Fleet & Itinerary Terms for AWELANKA Tours
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<!-- 1. HERO BANNER -->
<section class="relative py-24 md:py-28 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.65) 0%, rgba(8,28,32,0.88) 100%), url('https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="travelik-badge">RESERVATION RULES</span>
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-white uppercase tracking-wide mt-2 leading-none">
            BOOKING <span class="text-[#09b5e2]">TERMS</span>
        </h1>
        <div class="mt-4 flex items-center justify-center gap-2 text-xs font-display uppercase tracking-widest text-white">
            <i class="fa-solid fa-house text-[#09b5e2]"></i>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#09b5e2]">Home</a>
            <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
            <span>Booking Terms</span>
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
                <a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#102a30] hover:bg-[#09b5e2] text-white transition-colors">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-file-contract text-[#09b5e2]"></i> Terms &amp; Conditions</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
                <a href="<?php echo esc_url( home_url( '/booking-terms/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#09b5e2] text-white font-bold">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-calendar-check"></i> Booking Terms</span>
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
                    <span class="travelik-badge">HOW BOOKINGS WORK</span>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase">RESERVATION &amp; BOOKING TERMS</h2>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-file-signature text-[#09b5e2]"></i>
                            <span>1. Quotation &amp; Reservation Confirmation</span>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            When you submit a request via any Tour Page, Vehicle Page, or our Custom Tour Builder, our system immediately logs your inquiry and dispatches an automated confirmation email. Within 12–24 hours, a dedicated AWELANKA Tours Travel Specialist will send your finalized itemized quotation. A booking is formally locked in once the <strong>30% confirmation deposit</strong> is received and you are issued an official AWELANKA Booking Voucher.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-calculator text-[#09b5e2]"></i>
                            <span>2. Transparent Transport Pricing Formula</span>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed mb-3">
                            All chauffeur-driven transport pricing is calculated transparently with zero hidden surcharges using our formula: <strong>Vehicle Official Daily Rate &times; Tour Duration in Days</strong>.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-bed text-[#09b5e2]"></i>
                            <span>3. Hotel Check-In, Upgrades &amp; Peak Season Supplements</span>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Standard international hotel check-in in Sri Lanka is 2:00 PM and check-out is 12:00 Noon. Early check-in or late check-out is subject to room availability. Peak season supplements (December 20 – January 10, Kandy Esala Perahera in August) are clearly itemized in your quotation prior to deposit payment.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-pen-to-square text-[#09b5e2]"></i>
                            <span>4. Itinerary Amendments &amp; Date Changes</span>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            We gladly accommodate date adjustments or route modifications requested at least 21 days before arrival at zero administrative fee, subject to partner hotel availability.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php get_footer(); ?>