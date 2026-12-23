<?php
/**
 * Template Name: Hotels & Activities (Travelik Style)
 * Description: Curated Sri Lanka Accommodation Categories & Optional Activities (Section 4 & 40 of AWELANKA Spec)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<!-- HERO BANNER -->
<section class="relative py-24 md:py-28 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.6) 0%, rgba(8,28,32,0.85) 100%), url('https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="travelik-badge">STAYS &amp; EXPERIENCES</span>
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-white uppercase tracking-wide leading-none">
            HOTELS &amp; <span class="text-[#09b5e2]">ACTIVITIES</span>
        </h1>
        <p class="text-sm sm:text-base text-[#7c9ea6] max-w-2xl mx-auto mt-3">
            Select your preferred accommodation tier and authentic Sri Lankan experiences to include in your bespoke AWELANKA quotation.
        </p>
    </div>
</section>

<!-- ACCOMMODATION TIERS & ACTIVITIES ON CRISP WHITE BACKGROUND -->
<section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800">
    <div class="max-w-7xl mx-auto space-y-16">

        <!-- Accommodation Categories -->
        <div>
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="travelik-badge">ACCOMMODATION OPTIONS</span>
                <h2 class="font-display text-4xl font-bold text-[#081c20] uppercase">CURATED SRI LANKA <span class="text-[#09b5e2]">HOTEL TIERS</span></h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-2">We arrange accommodation separately from transport according to your exact comfort preference and budget.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                <div class="travelik-dark-card bg-[#081c20] text-white p-6 flex flex-col justify-between">
                    <div>
                        <div class="h-52 rounded-xl overflow-hidden mb-4">
                            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80" alt="5-Star Luxury &amp; Boutique" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                        </div>
                        <span class="text-xs font-display uppercase tracking-widest text-[#09b5e2]">TIER 01 &bull; LUXURY &amp; HERITAGE</span>
                        <h3 class="font-display text-2xl font-bold uppercase mt-1">5-STAR RESORTS &amp; BOUTIQUE VILLAS</h3>
                        <p class="text-xs text-[#7c9ea6] mt-2 leading-relaxed">Iconic colonial tea bungalows, private pool villas in Sigiriya, and oceanfront luxury resorts in Galle, Mirissa, and Tangalle.</p>
                    </div>
                    <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="mt-5 inline-flex items-center gap-2 font-display text-xs uppercase tracking-wider text-[#09b5e2]">INCLUDE IN QUOTE <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="travelik-dark-card bg-[#081c20] text-white p-6 flex flex-col justify-between">
                    <div>
                        <div class="h-52 rounded-xl overflow-hidden mb-4">
                            <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=800&q=80" alt="4-Star Superior Hotels" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                        </div>
                        <span class="text-xs font-display uppercase tracking-widest text-[#09b5e2]">TIER 02 &bull; MOST POPULAR</span>
                        <h3 class="font-display text-2xl font-bold uppercase mt-1">4-STAR SUPERIOR &amp; ECO RETREATS</h3>
                        <p class="text-xs text-[#7c9ea6] mt-2 leading-relaxed">Handpicked 4-star hotels with mountain views in Kandy and Ella, safari lodges near Yala, and beachfront stays on the south coast.</p>
                    </div>
                    <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="mt-5 inline-flex items-center gap-2 font-display text-xs uppercase tracking-wider text-[#09b5e2]">INCLUDE IN QUOTE <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="travelik-dark-card bg-[#081c20] text-white p-6 flex flex-col justify-between">
                    <div>
                        <div class="h-52 rounded-xl overflow-hidden mb-4">
                            <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=800&q=80" alt="3-Star Comfort Hotels" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                        </div>
                        <span class="text-xs font-display uppercase tracking-widest text-[#09b5e2]">TIER 03 &bull; GREAT VALUE</span>
                        <h3 class="font-display text-2xl font-bold uppercase mt-1">3-STAR COMFORT &amp; GUESTHOUSES</h3>
                        <p class="text-xs text-[#7c9ea6] mt-2 leading-relaxed">Clean, air-conditioned, tourist-board approved 3-star hotels and warm family-run guesthouses with authentic Sri Lankan breakfast.</p>
                    </div>
                    <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="mt-5 inline-flex items-center gap-2 font-display text-xs uppercase tracking-wider text-[#09b5e2]">INCLUDE IN QUOTE <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <!-- Curated Activities -->
        <div>
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="travelik-badge">OPTIONAL EXPERIENCES</span>
                <h2 class="font-display text-4xl font-bold text-[#081c20] uppercase">SIGNATURE SRI LANKA <span class="text-[#09b5e2]">ACTIVITIES</span></h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php
                $activities = array(
                    array( 'title' => 'Yala & Udawalawe Jeep Safaris', 'loc' => 'Yala / Udawalawe', 'dur' => 'Half Day (4 Hours)', 'icon' => 'fa-paw' ),
                    array( 'title' => 'Sigiriya Rock & Dambulla Caves', 'loc' => 'Cultural Triangle', 'dur' => 'Half Day', 'icon' => 'fa-mountain-sun' ),
                    array( 'title' => 'Kandy to Ella Scenic Highland Train', 'loc' => 'Nuwara Eliya / Ella', 'dur' => '3–4 Hours', 'icon' => 'fa-train' ),
                    array( 'title' => 'Mirissa Whale Watching Cruise', 'loc' => 'Mirissa South Coast', 'dur' => 'Morning (4 Hours)', 'icon' => 'fa-water' ),
                    array( 'title' => 'Ceylon Tea Factory & Tasting', 'loc' => 'Nuwara Eliya / Haputale', 'dur' => '2 Hours', 'icon' => 'fa-mug-hot' ),
                    array( 'title' => 'Galle Dutch Fort Guided Walk', 'loc' => 'Galle Fort', 'dur' => '2–3 Hours', 'icon' => 'fa-fort-awesome' ),
                    array( 'title' => 'Anuradhapura & Polonnaruwa Cycling', 'loc' => 'Ancient Kingdoms', 'dur' => 'Half Day', 'icon' => 'fa-bicycle' ),
                    array( 'title' => 'Ayurvedic Spa & Wellness Retreat', 'loc' => 'Relaxation Days', 'dur' => '2 Hours', 'icon' => 'fa-spa' ),
                );
                foreach ( $activities as $act ) :
                    ?>
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-[#09b5e2] transition-all">
                        <span class="w-11 h-11 rounded-xl bg-[#081c20] text-[#09b5e2] flex items-center justify-center text-lg mb-4">
                            <i class="fa-solid <?php echo esc_attr( $act['icon'] ); ?>"></i>
                        </span>
                        <h3 class="font-display text-xl font-bold text-[#081c20] uppercase"><?php echo esc_html( $act['title'] ); ?></h3>
                        <p class="text-xs text-slate-500 mt-2"><i class="fa-solid fa-location-dot text-[#09b5e2] mr-1"></i> <?php echo esc_html( $act['loc'] ); ?></p>
                        <p class="text-xs text-slate-500 mt-1"><i class="fa-regular fa-clock text-[#09b5e2] mr-1"></i> <?php echo esc_html( $act['dur'] ); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>

<?php get_footer(); ?>