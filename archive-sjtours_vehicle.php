<?php
/**
 * Template Name: Chauffeur Vehicle Fleet (Travelik Style)
 * Description: Travelik Fleet Showcase — Reads Updated Vehicle Prices & Shows "Custom Quote" if Price is Left Blank
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$vehicles_q = new WP_Query( array(
    'post_type'      => 'sjtours_vehicle',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order date',
    'order'          => 'ASC',
) );
?>

<!-- HERO BANNER -->
<section class="relative py-24 md:py-28 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.6) 0%, rgba(8,28,32,0.85) 100%), url('https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="travelik-badge">PRIVATE CHAUFFEUR FLEET</span>
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-white uppercase tracking-wide leading-none">
            SRI LANKA CHAUFFEUR <span class="text-[#09b5e2]">VEHICLES</span>
        </h1>
        <p class="text-sm sm:text-base text-[#7c9ea6] max-w-2xl mx-auto mt-3">
            Air-conditioned tourist vehicles with licensed English-speaking chauffeurs, fuel, and passenger insurance included.
        </p>
    </div>
</section>

<!-- FLEET CARDS ON CRISP WHITE BACKGROUND -->
<section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800 sjt-white-page">
    <div class="max-w-7xl mx-auto">

        <?php if ( $vehicles_q->have_posts() ) : ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                <?php
                while ( $vehicles_q->have_posts() ) :
                    $vehicles_q->the_post();
                    $vid   = get_the_ID();
                    $vname = get_the_title();

                    // Read both meta keys so saving in plugin always updates immediately!
                    $vrate = intval( get_post_meta( $vid, '_sjtours_daily_rate_lkr', true ) );
                    if ( $vrate <= 0 ) {
                        $vrate = intval( get_post_meta( $vid, '_sjtours_daily_rate', true ) );
                    }
                    $vusd = intval( get_post_meta( $vid, '_sjtours_daily_rate_usd', true ) );
                    if ( $vusd <= 0 and $vrate > 0 ) {
                        $vusd = round( $vrate / 300 );
                    }

                    $vpax = intval( get_post_meta( $vid, '_sjtours_passenger_capacity', true ) );
                    if ( $vpax <= 0 ) {
                        $vpax = intval( get_post_meta( $vid, '_sjtours_max_passengers', true ) );
                    }

                    $lug_l   = get_post_meta( $vid, '_sjtours_luggage_large', true );
                    $lug_s   = get_post_meta( $vid, '_sjtours_luggage_small', true );
                    $luggage = get_post_meta( $vid, '_sjtours_luggage_capacity', true );
                    if ( empty( $luggage ) and ( $lug_l !== '' or $lug_s !== '' ) ) {
                        $luggage = intval( $lug_l ) . ' Large + ' . intval( $lug_s ) . ' Small Bags';
                    }

                    $vtype  = get_post_meta( $vid, '_sjtours_vehicle_type', true );
                    $vbadge = get_post_meta( $vid, '_sjtours_vehicle_badge', true );
                    $vac    = get_post_meta( $vid, '_sjtours_ac_type', true );

                    $vimg = get_the_post_thumbnail_url( $vid, 'large' );
                    if ( empty( $vimg ) ) {
                        $vimg = get_post_meta( $vid, '_sjtours_featured_image_url', true );
                    }
                    if ( empty( $vimg ) ) {
                        $vimg = 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=900&q=80';
                    }
                    ?>
                    <article class="travelik-dark-card bg-[#081c20] p-5 flex flex-col justify-between group shadow-xl">
                        <div>
                            <a href="<?php the_permalink(); ?>" class="block h-56 rounded-xl overflow-hidden mb-5 relative bg-[#102a30]">
                                <img src="<?php echo esc_url( $vimg ); ?>" alt="<?php echo esc_attr( $vname ); ?>" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />

                                <?php if ( ! empty( $vbadge ) ) : ?>
                                    <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-[#081c20]/90 text-[#09b5e2] font-display text-[11px] font-bold uppercase tracking-wider border border-[#09b5e2]/40">
                                        <?php echo esc_html( $vbadge ); ?>
                                    </span>
                                <?php endif; ?>

                                <!-- Price Badge: Shows Rate if > 0, OR "Custom Quote" if left blank! -->
                                <div class="absolute bottom-3 left-3 px-4 py-1.5 rounded-lg bg-white/90 text-[#081c20] font-display text-sm font-bold tracking-wide shadow">
                                    <?php if ( $vrate > 0 ) : ?>
                                        $ <?php echo esc_html( number_format( $vrate ) ); ?> / Day <span class="text-[11px] font-sans font-normal text-slate-600">(~$<?php echo esc_html( number_format( $vusd ) ); ?>)</span>
                                    <?php elseif ( $vusd > 0 ) : ?>
                                        USD $<?php echo esc_html( number_format( $vusd ) ); ?> / Day
                                    <?php else : ?>
                                        Custom Quote
                                    <?php endif; ?>
                                </div>
                            </a>

                            <h2 class="font-display text-2xl font-bold text-white uppercase tracking-wide group-hover:text-[#09b5e2] transition-colors">
                                <a href="<?php the_permalink(); ?>"><?php echo esc_html( $vname ); ?></a>
                            </h2>

                            <div class="mt-3 flex flex-wrap gap-2 text-xs text-[#7c9ea6]">
                                <span class="px-3 py-1 rounded-lg bg-[#102a30] text-white"><i class="fa-solid fa-user-group text-[#09b5e2] mr-1.5"></i>Up to <?php echo esc_html( $vpax > 0 ? $vpax : 4 ); ?> Pax</span>
                                <span class="px-3 py-1 rounded-lg bg-[#102a30] text-white"><i class="fa-solid fa-suitcase text-[#09b5e2] mr-1.5"></i><?php echo esc_html( ! empty( $luggage ) ? $luggage : 'Standard Luggage' ); ?></span>
                                <?php if ( ! empty( $vac ) ) : ?>
                                    <span class="px-3 py-1 rounded-lg bg-[#102a30] text-white"><i class="fa-solid fa-snowflake text-[#09b5e2] mr-1.5"></i><?php echo esc_html( $vac ); ?></span>
                                <?php endif; ?>
                            </div>

                            <p class="text-xs text-[#7c9ea6] mt-3 leading-relaxed line-clamp-2">
                                <?php
                                $exc = get_the_excerpt();
                                echo esc_html( ! empty( $exc ) ? $exc : 'Includes professional English-speaking chauffeur, fuel, expressway tolls, and passenger insurance.' );
                                ?>
                            </p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-white/10 flex items-center justify-between relative z-10">
                            <a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-2 font-display text-sm font-bold uppercase tracking-wider text-[#09b5e2] group-hover:text-white transition-colors">
                                <span><?php echo ( $vrate > 0 ) ? 'VIEW DETAILS & BOOK' : 'REQUEST CUSTOM QUOTE'; ?></span>
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </article>
                <?php endwhile;
                wp_reset_postdata(); ?>
            </div>
        <?php else : ?>
            <div class="text-center py-16 bg-slate-50 rounded-3xl border border-slate-200 p-8 max-w-2xl mx-auto">
                <i class="fa-solid fa-car-side text-4xl text-[#09b5e2] mb-3"></i>
                <h2 class="font-display text-3xl font-bold text-[#081c20] uppercase">PRIVATE CHAUFFEUR TRANSPORT ON REQUEST</h2>
                <p class="text-sm text-slate-600 mt-2">
                    We arrange private air-conditioned sedans, vans, and coaches tailored to your group size and Sri Lanka route.
                </p>
                <div class="mt-6">
                    <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="travelik-btn-cyan px-7 py-3.5 text-xs">
                        <span>PLAN MY CUSTOM TRIP</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- ELECTRIC CYAN PRE-FOOTER BANNER -->
<section class="bg-[#09b5e2] py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-white uppercase leading-none">
            BOOK YOUR CHAUFFEUR VEHICLE<br>WITH AWELANKA TOURS
        </h2>
        <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#081c20] hover:bg-[#061518] text-white font-display font-bold text-xs sm:text-sm uppercase tracking-wider shadow-xl">
            <span>OPEN CUSTOM BUILDER</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>
</section>

<?php get_footer(); ?>