<?php
/**
 * Template Name: Cancellation & Refund Policy (Travelik Style)
 * Description: Transparent Tiered Cancellation & Refund Schedule for AWELANKA Tours
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<!-- 1. HERO BANNER -->
<section class="relative py-24 md:py-28 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.65) 0%, rgba(8,28,32,0.88) 100%), url('https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="travelik-badge">FAIR &amp; TRANSPARENT</span>
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-white uppercase tracking-wide mt-2 leading-none">
            CANCELLATION &amp; <span class="text-[#09b5e2]">REFUND POLICY</span>
        </h1>
        <div class="mt-4 flex items-center justify-center gap-2 text-xs font-display uppercase tracking-widest text-white">
            <i class="fa-solid fa-house text-[#09b5e2]"></i>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#09b5e2]">Home</a>
            <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
            <span>Cancellation &amp; Refund Policy</span>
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
                <a href="<?php echo esc_url( home_url( '/booking-terms/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#102a30] hover:bg-[#09b5e2] text-white transition-colors">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-calendar-check text-[#09b5e2]"></i> Booking Terms</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
                <a href="<?php echo esc_url( home_url( '/cancellation-refund-policy/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#09b5e2] text-white font-bold">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-rotate-left"></i> Cancellation &amp; Refund Policy</span>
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
                    <span class="travelik-badge">PEACE OF MIND</span>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase">CANCELLATION &amp; REFUND SCHEDULE</h2>
                </div>

                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    We understand that international travel plans can change unexpectedly. All cancellation requests must be sent in writing to <strong>awelanka@gmail.com</strong>. Refunds are calculated according to the notice period prior to your scheduled arrival date in Sri Lanka:
                </p>

                <!-- Tiered Schedule Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-[#081c20] text-white rounded-2xl p-5 border border-emerald-500/40">
                        <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-display text-xs uppercase">30+ Days Before Arrival</span>
                        <p class="font-display text-3xl font-bold text-white mt-3">100% REFUND</p>
                        <p class="text-xs text-[#7c9ea6] mt-1">Full refund of your deposit (less any actual bank/card processing charges or non-refundable train/safari permits already issued).</p>
                    </div>
                    <div class="bg-[#081c20] text-white rounded-2xl p-5 border border-[#09b5e2]/40">
                        <span class="px-3 py-1 rounded-full bg-[#09b5e2]/20 text-[#09b5e2] font-display text-xs uppercase">15 – 29 Days Before Arrival</span>
                        <p class="font-display text-3xl font-bold text-white mt-3">75% REFUND</p>
                        <p class="text-xs text-[#7c9ea6] mt-1">75% refund of total tour value, or <strong>100% Free Credit Transfer</strong> to any future travel dates within 18 months.</p>
                    </div>
                    <div class="bg-[#081c20] text-white rounded-2xl p-5 border border-amber-500/40">
                        <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 font-display text-xs uppercase">7 – 14 Days Before Arrival</span>
                        <p class="font-display text-3xl font-bold text-white mt-3">50% REFUND</p>
                        <p class="text-xs text-[#7c9ea6] mt-1">50% refund of total tour value due to committed hotel and chauffeur allocations.</p>
                    </div>
                    <div class="bg-[#081c20] text-white rounded-2xl p-5 border border-rose-500/40">
                        <span class="px-3 py-1 rounded-full bg-rose-500/20 text-rose-300 font-display text-xs uppercase">Less Than 7 Days / No-Show</span>
                        <p class="font-display text-3xl font-bold text-white mt-3">NON-REFUNDABLE</p>
                        <p class="text-xs text-[#7c9ea6] mt-1">We will provide official cancellation invoices to support your travel insurance reimbursement claim.</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-3">
                    <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase flex items-center gap-2.5">
                        <i class="fa-solid fa-money-bill-transfer text-[#09b5e2]"></i>
                        <span>Refund Processing Timeline &amp; Free Date Postponement</span>
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Approved refunds are processed within <strong>7 to 10 business days</strong> back to the original payment method (Credit/Debit Card or Bank Wire). Alternatively, guests may choose to convert 100% of their paid deposit into a transferable <strong>AWELANKA Travel Credit Note</strong> valid for 18 months with zero penalty.
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

<?php get_footer(); ?>