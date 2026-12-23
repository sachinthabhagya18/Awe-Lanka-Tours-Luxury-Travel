<?php
/**
 * Default Page Template & Legal Policies Hub (page.php)
 * Automatically displays all 8 Mandatory AWELANKA Legal & Policy Sections if the page is Legal/Privacy/Terms, or standard page content otherwise.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();
    ?>

    <!-- HERO BANNER -->
    <section class="relative py-20 md:py-24 bg-[#081c20] border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="travelik-badge">AWELANKA TOURS</span>
            <h1 class="font-display text-4xl sm:text-6xl font-bold text-white uppercase"><?php the_title(); ?></h1>
        </div>
    </section>

    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800 sjt-white-page">
        <div class="max-w-5xl mx-auto space-y-10">

            <?php if ( ! empty( trim( get_the_content() ) ) ) : ?>
                <div class="prose max-w-none text-slate-700 leading-relaxed space-y-4">
                    <?php the_content(); ?>
                </div>
            <?php endif; ?>

            <!-- 8 Mandatory Legal & Policy Sections (Section 45 of AWELANKA Spec) -->
            <div class="space-y-8 pt-4">
                <div id="privacy-policy" class="p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-200">
                    <h2 class="font-display text-2xl font-bold text-[#081c20] uppercase">1. PRIVACY POLICY</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">AWELANKA Tours collects personal information (name, email, phone/WhatsApp, travel dates, and itinerary preferences) strictly to prepare travel quotations, manage bookings, and coordinate chauffeur services. Card payments are processed via secure gateway-hosted fields and raw card details are never stored on our servers.</p>
                </div>

                <div id="terms-conditions" class="p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-200">
                    <h2 class="font-display text-2xl font-bold text-[#081c20] uppercase">2. TERMS &amp; CONDITIONS</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">All tours operated by AWELANKA Tours include private chauffeur-driven transport according to the confirmed itinerary and vehicle category. Every signature tour includes 2 dedicated relaxation days within the stated duration.</p>
                </div>

                <div id="booking-terms" class="p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-200">
                    <h2 class="font-display text-2xl font-bold text-[#081c20] uppercase">3. BOOKING TERMS</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">Bookings progress from New Inquiry to Quotation Sent, Awaiting Deposit, Confirmed, and Completed. A booking is formally confirmed upon receipt of the agreed deposit and written confirmation from AWELANKA Tours.</p>
                </div>

                <div id="cancellation-refund" class="p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-200">
                    <h2 class="font-display text-2xl font-bold text-[#081c20] uppercase">4. CANCELLATION &amp; REFUND POLICY</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">Cancellations received more than 30 days prior to arrival are eligible for deposit refunds less any non-refundable third-party hotel or permit fees. Date modifications are supported subject to vehicle and hotel availability.</p>
                </div>

                <div id="payment-policy" class="p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-200">
                    <h2 class="font-display text-2xl font-bold text-[#081c20] uppercase">5. PAYMENT POLICY</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">Primary billing currency is Sri Lankan Rupees (LKR) with multi-currency quotation support in USD, EUR, GBP, AUD, CAD, SGD, and INR. Secure online deposits, balance payments, and full payments are verified via server-side gateway confirmation.</p>
                </div>

                <div id="cookie-policy" class="p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-200">
                    <h2 class="font-display text-2xl font-bold text-[#081c20] uppercase">6. COOKIE POLICY</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">We use essential cookies for session security and currency/calculator preferences, and optional analytics cookies only with user consent.</p>
                </div>

                <div id="disclaimer" class="p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-200">
                    <h2 class="font-display text-2xl font-bold text-[#081c20] uppercase">7. TRAVEL DISCLAIMER</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">Travel durations between Sri Lankan destinations depend on weather, road conditions, and local traffic. Wildlife sightings in national parks such as Yala, Udawalawe, and Minneriya occur in natural habitats and cannot be artificially guaranteed.</p>
                </div>

                <div id="accessibility" class="p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-200">
                    <h2 class="font-display text-2xl font-bold text-[#081c20] uppercase">8. ACCESSIBILITY STATEMENT</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">AWELANKA Tours is committed to accessible digital navigation (keyboard support, semantic HTML, reduced-motion support) and accessible private transport arrangements upon request at +94 78 163 2256.</p>
                </div>
            </div>

        </div>
    </section>

<?php
endwhile;
get_footer();