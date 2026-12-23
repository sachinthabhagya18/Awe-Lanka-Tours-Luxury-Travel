<?php
/**
 * Template Name: Sri Lanka Destinations (Travelik Style)
 * Description: Travelik Destinations Showcase Reading All Seeded Sub-Details
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$dest_q = new WP_Query( array(
    'post_type'      => 'sjtours_destination',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order title',
    'order'          => 'ASC',
) );
?>

<!-- 1. SCENIC MOUNTAIN BREADCRUMB HERO BANNER -->
<section class="relative py-24 md:py-32 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.55) 0%, rgba(8,28,32,0.78) 100%), url('https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-[#081c20] bg-white/85 backdrop-blur-md inline-block px-8 py-2 rounded-2xl uppercase tracking-wide leading-none shadow-lg">
            DESTINATIONS
        </h1>
        <div class="mt-4 flex items-center justify-center gap-2 text-xs font-display uppercase tracking-widest text-white">
            <i class="fa-solid fa-house text-[#09b5e2]"></i>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#09b5e2]">Home</a>
            <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
            <span>Destinations</span>
        </div>
    </div>
</section>

<!-- 2. DESTINATIONS GRID ON CRISP WHITE BACKGROUND -->
<section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800 sjt-white-page">
    <div class="max-w-7xl mx-auto">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 pb-5 border-b border-slate-200">
            <div>
                <span class="travelik-badge">14 ISLAND HUBS</span>
                <h2 class="font-display text-4xl sm:text-5xl font-bold text-[#081c20] uppercase leading-none">
                    ICONIC SRI LANKA <span class="text-[#09b5e2]">DESTINATIONS</span>
                </h2>
            </div>
            <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="travelik-btn-cyan px-6 py-3 text-xs">
                <span>BUILD MULTI-DESTINATION TRIP</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            <?php
            if ( $dest_q->have_posts() ) :
                while ( $dest_q->have_posts() ) :
                    $dest_q->the_post();
                    $did       = get_the_ID();
                    $dtitle    = get_the_title();
                    $tagline   = get_post_meta( $did, '_sjtours_dest_tagline', true );
                    $region    = get_post_meta( $did, '_sjtours_dest_region', true );
                    if ( empty( $region ) ) {
                        $region = get_post_meta( $did, '_sjtours_region', true );
                    }
                    $stay      = get_post_meta( $did, '_sjtours_dest_stay', true );
                    $best_time = get_post_meta( $did, '_sjtours_dest_best_time', true );
                    if ( empty( $best_time ) ) {
                        $best_time = get_post_meta( $did, '_sjtours_best_time', true );
                    }
                    $dimg      = get_the_post_thumbnail_url( $did, 'large' );
                    if ( empty( $dimg ) ) {
                        $dimg = get_post_meta( $did, '_sjtours_featured_image_url', true );
                    }
                    if ( empty( $dimg ) ) {
                        $dimg = 'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=900&q=80';
                    }
                    ?>
                    <article class="travelik-dark-card bg-[#081c20] p-5 flex flex-col justify-between group shadow-xl">
                        <div>
                            <a href="<?php the_permalink(); ?>" class="block h-60 rounded-xl overflow-hidden mb-5 relative">
                                <img src="<?php echo esc_url( $dimg ); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                                <span class="absolute top-3 left-3 px-3.5 py-1 rounded-full bg-[#081c20]/90 text-[#09b5e2] font-display text-xs font-bold uppercase tracking-wider border border-[#09b5e2]/40 flex items-center gap-1.5">
                                    <i class="fa-solid fa-location-dot text-[11px]"></i>
                                    <span><?php echo esc_html( ! empty( $region ) ? $region : 'Sri Lanka Hub' ); ?></span>
                                </span>
                                <?php if ( ! empty( $stay ) ) : ?>
                                    <span class="absolute bottom-3 right-3 px-3 py-1 rounded-full bg-[#09b5e2] text-white font-display text-[11px] font-bold uppercase tracking-wider shadow">
                                        <i class="fa-regular fa-clock mr-1"></i><?php echo esc_html( $stay ); ?>
                                    </span>
                                <?php endif; ?>
                            </a>

                            <h3 class="font-display text-2xl font-bold text-white uppercase tracking-wide group-hover:text-[#09b5e2] transition-colors">
                                <a href="<?php the_permalink(); ?>"><?php echo esc_html( $dtitle ); ?></a>
                            </h3>

                            <?php if ( ! empty( $tagline ) ) : ?>
                                <p class="text-xs font-semibold text-[#09b5e2] mt-1"><?php echo esc_html( $tagline ); ?></p>
                            <?php endif; ?>

                            <p class="text-xs sm:text-sm text-[#7c9ea6] mt-2 line-clamp-3 leading-relaxed">
                                <?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?>
                            </p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-white/10 flex items-center justify-between text-xs relative z-10">
                            <span class="text-[#7c9ea6] flex items-center gap-1.5">
                                <i class="fa-solid fa-sun text-amber-400"></i>
                                <span><?php echo esc_html( ! empty( $best_time ) ? $best_time : 'Year-Round' ); ?></span>
                            </span>
                            <div class="flex items-center gap-3">
                                <a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1.5 font-display text-xs font-bold uppercase tracking-wider text-[#09b5e2] hover:text-white transition-colors">
                                    <span>EXPLORE</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                                <a href="<?php echo esc_url( add_query_arg( 'destination', $dtitle, home_url( '/events/' ) ) ); ?>" class="text-xs font-display font-bold uppercase text-white/80 hover:text-[#09b5e2]">EVENTS</a>
                            </div>
                        </div>
                    </article>
                    <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>

    </div>
</section>

<!-- 3. ELECTRIC CYAN PRE-FOOTER BANNER -->
<section class="bg-[#09b5e2] py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-white uppercase leading-none">
            BOOK YOUR NEXT ESCAPE<br>WITH AWELANKA TOURS
        </h2>
        <a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#081c20] hover:bg-[#061518] text-white font-display font-bold text-xs sm:text-sm uppercase tracking-wider shadow-xl">
            <span>EXPLORE ALL 13 TOURS</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>
</section>

<?php get_footer(); ?>