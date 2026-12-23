<?php
/**
 * Template Name: Privacy Policy (Travelik Style)
 * Description: Comprehensive GDPR & Sri Lanka Personal Data Protection Act Compliant Privacy Policy for AWELANKA Tours
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<!-- 1. HERO BANNER -->
<section class="relative py-24 md:py-28 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.65) 0%, rgba(8,28,32,0.88) 100%), url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="travelik-badge">LEGAL &amp; COMPLIANCE</span>
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-white uppercase tracking-wide mt-2 leading-none">
            PRIVACY <span class="text-[#09b5e2]">POLICY</span>
        </h1>
        <div class="mt-4 flex items-center justify-center gap-2 text-xs font-display uppercase tracking-widest text-white">
            <i class="fa-solid fa-house text-[#09b5e2]"></i>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#09b5e2]">Home</a>
            <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
            <span>Privacy Policy</span>
        </div>
    </div>
</section>

<!-- 2. POLICY CONTENT ON CRISP WHITE BACKGROUND -->
<section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800 sjt-white-page">
    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

        <!-- Left Policy Navigation Sidebar -->
        <aside class="lg:col-span-4 lg:sticky lg:top-28 bg-[#081c20] text-white rounded-3xl p-6 sm:p-7 shadow-2xl">
            <span class="travelik-badge">LEGAL POLICIES</span>
            <h3 class="font-display text-2xl font-bold text-white uppercase mb-4">OFFICIAL <span class="text-[#09b5e2]">POLICIES</span></h3>
            <nav class="space-y-2 text-xs sm:text-sm">
                <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#09b5e2] text-white font-bold">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-user-shield"></i> Privacy Policy</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
                <a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#102a30] hover:bg-[#09b5e2] text-white transition-colors">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-file-contract text-[#09b5e2]"></i> Terms &amp; Conditions</span>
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

            <div class="mt-6 pt-5 border-t border-white/10 text-xs text-[#7c9ea6] space-y-2">
                <p class="font-display text-white uppercase tracking-wider">Data Protection Officer</p>
                <p><i class="fa-solid fa-envelope text-[#09b5e2] mr-2"></i>awelanka@gmail.com</p>
                <p><i class="fa-solid fa-phone text-[#09b5e2] mr-2"></i>+94 77 309 6354</p>
            </div>
        </aside>

        <!-- Right Detailed Policy Body -->
        <div class="lg:col-span-8 space-y-8">
            <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 sm:p-9 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-slate-200">
                    <div>
                        <span class="travelik-badge">DATA PROTECTION</span>
                        <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase">AWELANKA TOURS PRIVACY COMMITMENT</h2>
                    </div>
                    <span class="text-xs font-semibold text-slate-500 bg-white px-4 py-2 rounded-full border border-slate-200">
                        <i class="fa-regular fa-clock text-[#09b5e2] mr-1"></i> Last Updated: October 2026
                    </span>
                </div>

                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    At <strong>AWELANKA Tours</strong> (<em>&ldquo;Your Journey, Our Passion&rdquo;</em>), operating via <strong>awelanka.com</strong>, we respect your privacy and are committed to safeguarding the personal data of all international and local travellers in strict compliance with the <strong>Sri Lanka Personal Data Protection Act (PDPA) No. 9 of 2022</strong> and the <strong>EU General Data Protection Regulation (GDPR)</strong>.
                </p>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-database text-[#09b5e2]"></i>
                            <span>1. Information We Collect</span>
                        </h3>
                        <ul class="space-y-2 text-sm text-slate-600">
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span><strong>Identity &amp; Contact Data:</strong> Full name, nationality, email address, telephone/WhatsApp number, and emergency contact details submitted via our Tour Inquiry, Custom Tour Builder, or Contact forms.</span></li>
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span><strong>Travel &amp; Itinerary Preferences:</strong> Arrival/departure dates, flight numbers (for Bandaranaike International Airport pickup), group size, hotel tier preferences, vehicle selection, dietary needs, and medical/accessibility requirements.</span></li>
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span><strong>Payment &amp; Billing Records:</strong> Transaction references, invoice amounts, and payment timestamps. <strong>Note:</strong> Raw credit/debit card numbers are processed exclusively on PCI-DSS Level 1 encrypted bank/payment gateway pages and are never stored on our servers.</span></li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-gears text-[#09b5e2]"></i>
                            <span>2. How We Use Your Personal Data</span>
                        </h3>
                        <ul class="space-y-2 text-sm text-slate-600">
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span>Preparing tailored Sri Lanka tour quotations, day-by-day itineraries, and transport calculations.</span></li>
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span>Reserving hotels, boutique resorts, wildlife safari jeeps (Yala, Udawalawe, Minneriya), scenic train seats, and assigning your licensed private chauffeur-guide.</span></li>
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span>Sending automated booking confirmations, official receipts, and 24/7 on-trip WhatsApp concierge updates.</span></li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-share-nodes text-[#09b5e2]"></i>
                            <span>3. Data Sharing with Trusted Travel Partners</span>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            We never sell, rent, or trade your personal information to marketing third parties. We only share strictly necessary booking details (such as guest names and check-in dates) with confirmed Sri Lankan hotels, the Department of Wildlife Conservation (for safari permits), and your assigned AWELANKA Tours chauffeur-guide to fulfill your contracted itinerary.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-lock text-[#09b5e2]"></i>
                            <span>4. Security, Cookies &amp; Your Rights</span>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Our platform enforces HTTPS/TLS encryption, strict WordPress Nonce validation, and role-based CRM access controls. You have the right to request access to, correction of, or permanent deletion of your personal records at any time by emailing <strong>awelanka@gmail.com</strong> or contacting us on WhatsApp at <strong>+94 77 309 6354</strong>.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php get_footer(); ?>