<?php
/**
 * Template Name: Payment Policy (Travelik Style)
 * Description: Official Deposit, Balance, Multi-Currency & Secure Gateway Policy for AWELANKA Tours
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<!-- 1. HERO BANNER -->
<section class="relative py-24 md:py-28 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.65) 0%, rgba(8,28,32,0.88) 100%), url('https://images.unsplash.com/photo-1527631746610-bca00a040d60?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="travelik-badge">SECURE TRANSACTIONS</span>
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-white uppercase tracking-wide mt-2 leading-none">
            PAYMENT <span class="text-[#09b5e2]">POLICY</span>
        </h1>
        <div class="mt-4 flex items-center justify-center gap-2 text-xs font-display uppercase tracking-widest text-white">
            <i class="fa-solid fa-house text-[#09b5e2]"></i>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#09b5e2]">Home</a>
            <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
            <span>Payment Policy</span>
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
                <a href="<?php echo esc_url( home_url( '/cancellation-refund-policy/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#102a30] hover:bg-[#09b5e2] text-white transition-colors">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-rotate-left text-[#09b5e2]"></i> Cancellation &amp; Refund Policy</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
                <a href="<?php echo esc_url( home_url( '/payment-policy/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl bg-[#09b5e2] text-white font-bold">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-credit-card"></i> Payment Policy</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </nav>
        </aside>

        <!-- Right Detailed Policy Body -->
        <div class="lg:col-span-8 space-y-8">
            <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 sm:p-9 space-y-6">
                <div>
                    <span class="travelik-badge">PAYMENT SCHEDULE</span>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase">OFFICIAL PAYMENT &amp; CURRENCY POLICY</h2>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-hand-holding-dollar text-[#09b5e2]"></i>
                            <span>1. Deposit &amp; Balance Settlement Structure</span>
                        </h3>
                        <ul class="space-y-2 text-sm text-slate-600">
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span><strong>30% Confirmation Deposit:</strong> Required upon approving your customized quotation to lock in your private chauffeur vehicle, hotels, and safari reservations.</span></li>
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span><strong>70% Balance Payment:</strong> Can be settled either <strong>14 days prior to arrival</strong> via online payment link/bank transfer, or <strong>upon arrival at Bandaranaike International Airport (CMB)</strong> directly in LKR, USD, EUR, or GBP prior to tour commencement.</span></li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-credit-card text-[#09b5e2]"></i>
                            <span>2. Accepted Payment Methods</span>
                        </h3>
                        <ul class="space-y-2 text-sm text-slate-600">
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span><strong>Online Credit &amp; Debit Cards:</strong> Visa, Mastercard, and American Express processed via Central Bank of Sri Lanka approved IPG / PayHere 3D-Secure payment links.</span></li>
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span><strong>International Bank Wire Transfer (SWIFT):</strong> Direct corporate settlement to our Sri Lankan commercial bank account.</span></li>
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#09b5e2] mt-1"></i><span><strong>Cash on Arrival:</strong> Accepted for balance transport payments upon airport pickup (official stamped receipt issued immediately).</span></li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-3 flex items-center gap-2.5">
                            <i class="fa-solid fa-coins text-[#09b5e2]"></i>
                            <span>3. Official Base Currency (LKR) &amp; Multi-Currency Conversions</span>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            All vehicle daily rates are anchored in <strong>Sri Lankan Rupees (LKR)</strong> as the single source of truth. Quotations issued in USD, EUR, GBP, AUD, CAD, SGD, or INR use the prevailing Central Bank of Sri Lanka exchange rate on the date of quotation issuance.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php get_footer(); ?>