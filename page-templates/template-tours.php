<?php
/**
 * Template Name: Tours Catalog (Travelik Style)
 * Description: Travelik Tour Grid — Shows Custom Tour Price (or "Custom Quote" when 0/blank) and Hides Vehicle Filter if No Vehicles Exist!
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$filter_location = isset( $_GET['location'] ) ? sanitize_text_field( wp_unslash( $_GET['location'] ) ) : '';
$filter_type     = isset( $_GET['type'] ) ? sanitize_text_field( wp_unslash( $_GET['type'] ) ) : '';
$filter_duration = isset( $_GET['duration'] ) ? sanitize_text_field( wp_unslash( $_GET['duration'] ) ) : '';
$filter_vehicle  = isset( $_GET['vehicle'] ) ? intval( $_GET['vehicle'] ) : 0;

// 1. Query Only Actually Published Vehicles from WP Admin -> Vehicles (No Fake Defaults!)
$vehicles_q = new WP_Query( array(
    'post_type'      => 'sjtours_vehicle',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order date',
    'order'          => 'ASC',
) );

$vehicles_list     = array();
$selected_veh_rate = 0;
$selected_veh_name = '';

if ( $vehicles_q->have_posts() ) {
    while ( $vehicles_q->have_posts() ) {
        $vehicles_q->the_post();
        $vid   = get_the_ID();
        $vname = get_the_title();
        $vrate = intval( get_post_meta( $vid, '_sjtours_daily_rate_lkr', true ) );
        if ( $vrate <= 0 ) {
            $vrate = intval( get_post_meta( $vid, '_sjtours_daily_rate', true ) );
        }
        $vehicles_list[] = array(
            'id'   => $vid,
            'name' => $vname,
            'rate' => $vrate > 0 ? $vrate : 0,
        );
        if ( $filter_vehicle === $vid ) {
            $selected_veh_rate = $vrate > 0 ? $vrate : 0;
            $selected_veh_name = $vname;
        }
    }
    wp_reset_postdata();
}
$has_vehicles = ! empty( $vehicles_list );

// 2. Query All Published Tours
$tours_q = new WP_Query( array(
    'post_type'      => 'sjtours_tour',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'ASC',
) );

$matched_tours = array();
if ( $tours_q->have_posts() ) {
    while ( $tours_q->have_posts() ) {
        $tours_q->the_post();
        $tid      = get_the_ID();
        $title    = get_the_title();
        $duration = intval( get_post_meta( $tid, '_sjtours_duration', true ) );
        if ( $duration <= 0 ) {
            $duration = 9;
        }

        // Read Custom Price (0 if blank!)
        $c_lkr = intval( get_post_meta( $tid, '_sjtours_custom_price_lkr', true ) );
        $c_usd = intval( get_post_meta( $tid, '_sjtours_custom_price_usd', true ) );
        if ( $c_lkr === 1 ) {
            $c_lkr = 0;
        }
        if ( $c_usd === 1 ) {
            $c_usd = 0;
        }
        if ( $c_lkr <= 0 and $c_usd > 0 ) {
            $c_lkr = $c_usd * 300;
        }

        $route      = get_post_meta( $tid, '_sjtours_route', true );
        $best_for   = get_post_meta( $tid, '_sjtours_best_for', true );
        $highlights = get_post_meta( $tid, '_sjtours_highlights', true );
        $timg       = get_the_post_thumbnail_url( $tid, 'large' );
        if ( empty( $timg ) ) {
            $timg = get_post_meta( $tid, '_sjtours_featured_image_url', true );
        }
        if ( empty( $timg ) ) {
            $timg = 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=900&q=80';
        }

        $haystack = strtolower( $title . ' ' . $route . ' ' . $best_for . ' ' . ( is_array( $highlights ) ? implode( ' ', $highlights ) : $highlights ) );

        if ( ! empty( $filter_location ) and stripos( $haystack, strtolower( $filter_location ) ) === false ) {
            continue;
        }

        if ( ! empty( $filter_type ) ) {
            if ( $filter_type === 'wildlife' and stripos( $haystack, 'wildlife' ) === false and stripos( $haystack, 'safari' ) === false and stripos( $haystack, 'yala' ) === false ) {
                continue;
            }
            if ( $filter_type === 'highlands' and stripos( $haystack, 'tea' ) === false and stripos( $haystack, 'ella' ) === false and stripos( $haystack, 'highland' ) === false ) {
                continue;
            }
            if ( $filter_type === 'beach' and stripos( $haystack, 'coast' ) === false and stripos( $haystack, 'beach' ) === false and stripos( $haystack, 'mirissa' ) === false and stripos( $haystack, 'waves' ) === false ) {
                continue;
            }
            if ( $filter_type === 'ancient' and stripos( $haystack, 'ancient' ) === false and stripos( $haystack, 'kingdom' ) === false and stripos( $haystack, 'anuradhapura' ) === false and stripos( $haystack, 'sigiriya' ) === false ) {
                continue;
            }
        }

        if ( ! empty( $filter_duration ) ) {
            if ( $filter_duration === 'short' and ( $duration < 8 or $duration > 10 ) ) {
                continue;
            }
            if ( $filter_duration === 'medium' and ( $duration < 11 or $duration > 14 ) ) {
                continue;
            }
            if ( $filter_duration === 'long' and $duration < 15 ) {
                continue;
            }
        }

        $matched_tours[] = array(
            'id'        => $tid,
            'title'     => $title,
            'link'      => get_permalink( $tid ),
            'duration'  => $duration,
            'price_lkr' => $c_lkr,
            'price_usd' => $c_usd > 0 ? $c_usd : ( $c_lkr > 0 ? round( $c_lkr / 300 ) : 0 ),
            'route'     => ! empty( $route ) ? $route : 'Colombo, Sigiriya, Kandy, Ella, Yala, Galle',
            'best_for'  => ! empty( $best_for ) ? $best_for : 'Couples, Families & Private Travellers',
            'img'       => $timg,
        );
    }
    wp_reset_postdata();
}
?>

<!-- 1. SCENIC MOUNTAIN BREADCRUMB HERO BANNER -->
<section class="relative py-24 md:py-32 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.55) 0%, rgba(8,28,32,0.75) 100%), url('https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-[#081c20] bg-white/85 backdrop-blur-md inline-block px-8 py-2 rounded-2xl uppercase tracking-wide leading-none shadow-lg">
            TOUR PACKAGES
        </h1>
        <div class="mt-4 flex items-center justify-center gap-2 text-xs font-display uppercase tracking-widest text-white">
            <i class="fa-solid fa-house text-[#09b5e2]"></i>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#09b5e2]">Home</a>
            <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
            <span>Tours</span>
        </div>
    </div>
</section>

<!-- 2. OVERLAPPING ELECTRIC CYAN GRADIENT SEARCH BAR (Vehicle Filter Hidden Automatically if No Vehicles Exist!) -->
<section class="relative z-20 -mt-12 px-4 sm:px-6 lg:px-8 bg-transparent">
    <div class="max-w-6xl mx-auto">
        <form action="<?php echo esc_url( home_url( '/tours/' ) ); ?>" method="get" class="bg-gradient-to-r from-[#068db3] via-[#09b5e2] to-[#12c2f0] rounded-2xl p-6 sm:p-8 shadow-2xl grid grid-cols-1 sm:grid-cols-2 <?php echo $has_vehicles ? 'lg:grid-cols-5' : 'lg:grid-cols-4'; ?> gap-5 items-end text-white">

            <div>
                <label class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider text-white mb-2">
                    <i class="fa-solid fa-location-dot"></i> LOCATIONS
                </label>
                <select name="location" class="w-full bg-white/15 border border-white/30 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white">
                    <option value="">Where to Next?</option>
                    <?php
                    $locs = array( 'Sigiriya', 'Kandy', 'Nuwara Eliya', 'Ella', 'Yala', 'Udawalawe', 'Galle', 'Mirissa', 'Anuradhapura', 'Jaffna', 'Trincomalee' );
                    foreach ( $locs as $loc ) :
                        ?>
                        <option value="<?php echo esc_attr( $loc ); ?>" <?php selected( strtolower( $filter_location ), strtolower( $loc ) ); ?>><?php echo esc_html( $loc ); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider text-white mb-2">
                    <i class="fa-solid fa-person-hiking"></i> ACTIVITIES
                </label>
                <select name="type" class="w-full bg-white/15 border border-white/30 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white">
                    <option value="">Select Activities</option>
                    <option value="classic" <?php selected( $filter_type, 'classic' ); ?>>Classic Island Tour</option>
                    <option value="wildlife" <?php selected( $filter_type, 'wildlife' ); ?>>Wildlife &amp; Safari</option>
                    <option value="highlands" <?php selected( $filter_type, 'highlands' ); ?>>Tea Country &amp; Ella</option>
                    <option value="beach" <?php selected( $filter_type, 'beach' ); ?>>South Coast Beaches</option>
                    <option value="ancient" <?php selected( $filter_type, 'ancient' ); ?>>Ancient Kingdoms</option>
                </select>
            </div>

            <div>
                <label class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider text-white mb-2">
                    <i class="fa-regular fa-calendar-days"></i> DURATION
                </label>
                <select name="duration" class="w-full bg-white/15 border border-white/30 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white">
                    <option value="">All Durations (8–23 Days)</option>
                    <option value="short" <?php selected( $filter_duration, 'short' ); ?>>8–10 Days</option>
                    <option value="medium" <?php selected( $filter_duration, 'medium' ); ?>>12–14 Days</option>
                    <option value="long" <?php selected( $filter_duration, 'long' ); ?>>16–23 Days</option>
                </select>
            </div>

            <?php if ( $has_vehicles ) : ?>
                <div>
                    <label class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider text-white mb-2">
                        <i class="fa-solid fa-car-side"></i> VEHICLE (OPTIONAL)
                    </label>
                    <select name="vehicle" id="sjt-catalog-vehicle-select" class="w-full bg-white/15 border border-white/30 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white">
                        <option value="0" data-rate="0" data-name="Tour Package Rate">Any Vehicle / Package Rate</option>
                        <?php foreach ( $vehicles_list as $veh ) : ?>
                            <option value="<?php echo esc_attr( $veh['id'] ); ?>" data-rate="<?php echo esc_attr( $veh['rate'] ); ?>" data-name="<?php echo esc_attr( $veh['name'] ); ?>" <?php selected( $filter_vehicle, $veh['id'] ); ?>>
                                <?php echo esc_html( $veh['name'] . ( $veh['rate'] > 0 ? ' ($ ' . number_format( $veh['rate'] ) . '/d)' : '' ) ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div>
                <button type="submit" class="w-full py-3 px-5 rounded-xl bg-white hover:bg-[#081c20] text-[#081c20] hover:text-white font-display font-bold text-xs sm:text-sm uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg transition-colors">
                    <i class="fa-solid fa-magnifying-glass text-[#09b5e2]"></i>
                    <span>SEARCH NOW</span>
                </button>
            </div>

        </form>
    </div>
</section>

<!-- 3. CRISP WHITE CATALOG SECTION WITH DARK TEAL CARDS -->
<section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800">
    <div class="max-w-7xl mx-auto">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-10 pb-4 border-b border-slate-200">
            <div>
                <span class="font-display text-2xl font-bold uppercase text-[#081c20]">
                    SHOWING <span class="text-[#09b5e2]"><?php echo count( $matched_tours ); ?></span> SIGNATURE SRI LANKA TOURS
                </span>
            </div>
            <div class="flex items-center gap-4">
                <?php if ( ! empty( $filter_location ) or ! empty( $filter_type ) or ! empty( $filter_duration ) or $filter_vehicle > 0 ) : ?>
                    <a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>" class="text-xs font-display uppercase tracking-wider text-rose-600 hover:underline flex items-center gap-1.5">
                        <i class="fa-solid fa-rotate-left"></i> Reset Filters
                    </a>
                <?php endif; ?>
                <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="travelik-btn-cyan px-5 py-2.5 text-xs">
                    <span>PLAN MY CUSTOM TRIP</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>

        <?php if ( ! empty( $matched_tours ) ) : ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                <?php
                foreach ( $matched_tours as $tour ) :
                    $base_lkr  = intval( $tour['price_lkr'] );
                    $veh_lkr   = ( $selected_veh_rate > 0 ) ? ( $tour['duration'] * $selected_veh_rate ) : 0;
                    $final_lkr = $base_lkr + $veh_lkr;
                    $final_usd = $final_lkr > 0 ? round( $final_lkr / 300 ) : 0;
                    ?>
                    <article class="travelik-dark-card bg-[#081c20] p-5 flex flex-col justify-between group shadow-xl sjt-tour-card" data-duration="<?php echo esc_attr( $tour['duration'] ); ?>" data-base-price="<?php echo esc_attr( $base_lkr ); ?>">
                        <div>
                            <a href="<?php echo esc_url( $tour['link'] ); ?>" class="block h-56 rounded-xl overflow-hidden mb-5 relative">
                                <img src="<?php echo esc_url( $tour['img'] ); ?>" alt="<?php echo esc_attr( $tour['title'] ); ?>" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                                <div class="absolute bottom-3 left-3 px-4 py-1.5 rounded-lg bg-white/90 backdrop-blur-md text-[#081c20] font-display text-sm font-bold tracking-wide shadow">
                                    <?php if ( $final_lkr > 0 ) : ?>
                                        <span class="sjt-card-lkr">$<?php echo esc_html( number_format( $final_lkr ) ); ?> USD (Per person)</span>
                                    <?php else : ?>
                                        <span class="sjt-card-lkr">Custom Quote</span>
                                        <span class="text-[11px] font-sans font-normal text-slate-600 sjt-card-usd"></span>
                                    <?php endif; ?>
                                </div>
                            </a>

                            <h2 class="font-display text-2xl font-bold text-white uppercase tracking-wide group-hover:text-[#09b5e2] transition-colors leading-snug">
                                <a href="<?php echo esc_url( $tour['link'] ); ?>"><?php echo esc_html( $tour['title'] ); ?></a>
                            </h2>

                            <p class="text-xs text-[#7c9ea6] mt-2 line-clamp-1 flex items-center gap-1.5">
                                <i class="fa-solid fa-location-dot text-[#09b5e2]"></i>
                                <span><?php echo esc_html( $tour['route'] ); ?></span>
                            </p>

                            <p class="text-xs text-white/75 mt-2 line-clamp-2">
                                <?php echo esc_html( $tour['best_for'] ); ?>
                            </p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-white/10 flex items-center justify-between text-xs relative z-10">
                            <span class="font-display uppercase tracking-wider text-white flex items-center gap-1.5">
                                <i class="fa-regular fa-clock text-[#09b5e2]"></i> <?php echo esc_html( $tour['duration'] ); ?> DAYS (2 RELAX DAYS)
                            </span>
                            <a href="<?php echo esc_url( $tour['link'] ); ?>" class="inline-flex items-center gap-1.5 font-display text-xs font-bold uppercase tracking-wider text-[#09b5e2] hover:text-white transition-colors">
                                <span>VIEW DETAILS</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="text-center py-16 bg-slate-50 rounded-3xl border border-slate-200 p-8">
                <h3 class="font-display text-3xl font-bold text-[#081c20] uppercase">NO MATCHING TOURS FOUND</h3>
                <p class="text-sm text-slate-600 mt-2">Try resetting your search filters or build your own bespoke itinerary.</p>
                <div class="mt-6 flex justify-center gap-4">
                    <a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>" class="travelik-btn-cyan px-6 py-3 text-xs">SHOW ALL TOURS</a>
                    <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="px-6 py-3 rounded-full bg-[#081c20] text-white font-display text-xs uppercase font-bold">PLAN CUSTOM TRIP</a>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>