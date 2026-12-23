<?php
/**
 * Template Name: Sri Lanka Events & Experiences (Travelik Style)
 * Description: Dedicated Events & Experiences Catalog Linked to Destinations with Optional USD ($) Pricing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$filter_dest = isset( $_GET['destination'] ) ? sanitize_text_field( wp_unslash( $_GET['destination'] ) ) : '';
$filter_cat  = isset( $_GET['category'] ) ? sanitize_text_field( wp_unslash( $_GET['category'] ) ) : '';

// Query Destinations for Filter Dropdown
$dest_q = new WP_Query(
    array(
        'post_type'      => 'sjtours_destination',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'title',
        'order'          => 'ASC',
    )
);
$dest_options = array();
if ( $dest_q->have_posts() ) {
    while ( $dest_q->have_posts() ) {
        $dest_q->the_post();
        $dest_options[] = get_the_title();
    }
    wp_reset_postdata();
}
if ( empty( $dest_options ) ) {
    $dest_options = array( 'Colombo', 'Negombo', 'Sigiriya', 'Dambulla', 'Anuradhapura', 'Polonnaruwa', 'Kandy', 'Nuwara Eliya', 'Ella', 'Yala', 'Udawalawe', 'Galle', 'Mirissa', 'Bentota', 'Jaffna', 'Trincomalee' );
}

// Query All Published Events
$events_q = new WP_Query(
    array(
        'post_type'      => 'sjtours_event',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    )
);

$matched_events = array();
if ( $events_q->have_posts() ) {
    while ( $events_q->have_posts() ) {
        $events_q->the_post();
        $eid        = get_the_ID();
        $etitle     = get_the_title();
        $edest      = get_post_meta( $eid, '_sjtours_event_destination', true );
        $ecat       = get_post_meta( $eid, '_sjtours_event_category', true );
        $edur       = get_post_meta( $eid, '_sjtours_event_duration', true );
        $esched     = get_post_meta( $eid, '_sjtours_event_schedule', true );
        $ebadge     = get_post_meta( $eid, '_sjtours_event_badge', true );
        $raw_price  = get_post_meta( $eid, '_sjtours_event_price_usd', true );
        $eprice     = ( '' !== $raw_price and is_numeric( $raw_price ) and floatval( $raw_price ) > 0 ) ? round( floatval( $raw_price ) ) : 0;
        $etype      = get_post_meta( $eid, '_sjtours_event_price_type', true );

        if ( ! empty( $filter_dest ) and strtolower( trim( $edest ) ) !== strtolower( trim( $filter_dest ) ) and 'All Island' !== $edest ) {
            continue;
        }
        if ( ! empty( $filter_cat ) and strtolower( trim( $ecat ) ) !== strtolower( trim( $filter_cat ) ) ) {
            continue;
        }

        $eimg = get_the_post_thumbnail_url( $eid, 'large' );
        if ( empty( $eimg ) ) {
            $eimg = 'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=900&q=80';
        }

        $matched_events[] = array(
            'id'          => $eid,
            'title'       => $etitle,
            'link'        => get_permalink( $eid ),
            'destination' => ! empty( $edest ) ? $edest : 'Sri Lanka',
            'category'    => ! empty( $ecat ) ? $ecat : 'Cultural & Heritage',
            'duration'    => ! empty( $edur ) ? $edur : 'Flexible Duration',
            'schedule'    => ! empty( $esched ) ? $esched : 'Available Daily',
            'badge'       => $ebadge,
            'price_usd'   => $eprice,
            'price_type'  => ! empty( $etype ) ? $etype : 'per_person',
            'excerpt'     => wp_trim_words( get_the_excerpt(), 22 ),
            'img'         => $eimg,
        );
    }
    wp_reset_postdata();
}
?>

<!-- 1. HERO BANNER -->
<section class="relative py-24 md:py-32 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.55) 0%, rgba(8,28,32,0.8) 100%), url('https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-[#081c20] bg-white/85 backdrop-blur-md inline-block px-8 py-2 rounded-2xl uppercase tracking-wide leading-none shadow-lg">
            EVENTS &amp; EXPERIENCES
        </h1>
        <div class="mt-4 flex items-center justify-center gap-2 text-xs font-display uppercase tracking-widest text-white">
            <i class="fa-solid fa-house text-[#09b5e2]"></i>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#09b5e2]">Home</a>
            <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
            <span>Events</span>
        </div>
    </div>
</section>

<!-- 2. OVERLAPPING CYAN FILTER BAR (Filter by Destination & Category) -->
<section class="relative z-20 -mt-12 px-4 sm:px-6 lg:px-8 bg-transparent">
    <div class="max-w-5xl mx-auto">
        <form action="<?php echo esc_url( home_url( '/events/' ) ); ?>" method="get" class="bg-gradient-to-r from-[#068db3] via-[#09b5e2] to-[#12c2f0] rounded-2xl p-6 sm:p-8 shadow-2xl grid grid-cols-1 sm:grid-cols-3 gap-5 items-end text-white">

            <div>
                <label class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider text-white mb-2">
                    <i class="fa-solid fa-location-dot"></i> DESTINATION
                </label>
                <select name="destination" class="w-full bg-white/15 border border-white/30 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white">
                    <option value="" class="text-slate-900 text-white">All Destinations</option>
                    <?php foreach ( $dest_options as $d_opt ) : ?>
                        <option value="<?php echo esc_attr( $d_opt ); ?>" class=" text-white" <?php selected( strtolower( $filter_dest ), strtolower( $d_opt ) ); ?>>
                            <?php echo esc_html( $d_opt ); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider text-white mb-2">
                    <i class="fa-solid fa-compass"></i> EVENT CATEGORY
                </label>
                <select name="category" class="w-full bg-white/15 border border-white/30 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white">
                    <option value="" class="text-slate-900 text-white">All Categories</option>
                    <?php
                    $cats = array(
                        'Cultural & Heritage',
                        'Wildlife & Safari',
                        'Water Sports & Coastal',
                        'Culinary & Village',
                        'Adventure & Scenic',
                        'Festival & Seasonal',
                    );
                    foreach ( $cats as $c ) :
                        ?>
                        <option value="<?php echo esc_attr( $c ); ?>" class=" text-white" <?php selected( strtolower( $filter_cat ), strtolower( $c ) ); ?>>
                            <?php echo esc_html( $c ); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <button type="submit" class="w-full py-3 px-5 rounded-xl bg-white hover:bg-[#081c20] text-[#081c20] hover:text-white font-display font-bold text-xs sm:text-sm uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg transition-colors">
                    <i class="fa-solid fa-magnifying-glass text-[#09b5e2]"></i>
                    <span>FILTER EVENTS</span>
                </button>
            </div>

        </form>
    </div>
</section>

<!-- 3. EVENTS GRID ON CRISP WHITE BACKGROUND -->
<section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800 sjt-white-page">
    <div class="max-w-7xl mx-auto">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-10 pb-4 border-b border-slate-200">
            <div>
                <span class="font-display text-2xl font-bold uppercase text-[#081c20]">
                    SHOWING <span class="text-[#09b5e2]"><?php echo count( $matched_events ); ?></span> SRI LANKA EVENTS &amp; EXPERIENCES
                    <?php if ( ! empty( $filter_dest ) ) : ?>
                        IN <span class="text-[#09b5e2]"><?php echo esc_html( strtoupper( $filter_dest ) ); ?></span>
                    <?php endif; ?>
                </span>
            </div>
            <div class="flex items-center gap-4">
                <?php if ( ! empty( $filter_dest ) or ! empty( $filter_cat ) ) : ?>
                    <a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="text-xs font-display uppercase tracking-wider text-rose-600 hover:underline flex items-center gap-1.5">
                        <i class="fa-solid fa-rotate-left"></i> Reset Filters
                    </a>
                <?php endif; ?>
                <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="travelik-btn-cyan px-5 py-2.5 text-xs">
                    <span>ADD EVENTS TO MY TRIP</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>

        <?php if ( ! empty( $matched_events ) ) : ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                <?php foreach ( $matched_events as $ev ) : ?>
                    <article class="travelik-dark-card bg-[#081c20] p-5 flex flex-col justify-between group shadow-xl">
                        <div>
                            <a href="<?php echo esc_url( $ev['link'] ); ?>" class="block h-56 rounded-xl overflow-hidden mb-5 relative">
                                <img src="<?php echo esc_url( $ev['img'] ); ?>" alt="<?php echo esc_attr( $ev['title'] ); ?>" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />

                                <!-- Linked Destination Tag -->
                                <span class="absolute top-3 left-3 px-3.5 py-1 rounded-full bg-[#081c20]/90 text-[#09b5e2] font-display text-xs font-bold uppercase tracking-wider border border-[#09b5e2]/40 flex items-center gap-1.5">
                                    <i class="fa-solid fa-location-dot text-[11px]"></i>
                                    <span><?php echo esc_html( $ev['destination'] ); ?></span>
                                </span>

                                <?php if ( ! empty( $ev['badge'] ) ) : ?>
                                    <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-[#09b5e2] text-white font-display text-[11px] font-bold uppercase tracking-wider shadow">
                                        <?php echo esc_html( $ev['badge'] ); ?>
                                    </span>
                                <?php endif; ?>

                                <!-- Price or Custom Quote Badge -->
                                <div class="absolute bottom-3 left-3 px-4 py-1.5 rounded-lg bg-white/95 backdrop-blur-md text-[#081c20] font-display text-sm font-bold tracking-wide shadow">
                                    <?php if ( $ev['price_usd'] > 0 ) : ?>
                                        <span>$<?php echo esc_html( number_format( $ev['price_usd'] ) ); ?> USD <?php echo 'flat' === $ev['price_type'] ? '(Per Group)' : '(Per Person)'; ?></span>
                                    <?php else : ?>
                                        <span>Custom Quote</span>
                                    <?php endif; ?>
                                </div>
                            </a>

                            <div class="text-[11px] font-display uppercase tracking-wider text-[#09b5e2] mb-1">
                                <?php echo esc_html( $ev['category'] ); ?>
                            </div>

                            <h2 class="font-display text-2xl font-bold text-white uppercase tracking-wide group-hover:text-[#09b5e2] transition-colors leading-snug">
                                <a href="<?php echo esc_url( $ev['link'] ); ?>"><?php echo esc_html( $ev['title'] ); ?></a>
                            </h2>

                            <p class="text-xs text-white/75 mt-2 line-clamp-2 leading-relaxed">
                                <?php echo esc_html( $ev['excerpt'] ); ?>
                            </p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-white/10 flex items-center justify-between text-xs relative z-10">
                            <span class="font-display uppercase tracking-wider text-[#7c9ea6] flex items-center gap-1.5">
                                <i class="fa-regular fa-clock text-[#09b5e2]"></i> <?php echo esc_html( $ev['duration'] ); ?>
                            </span>
                            <a href="<?php echo esc_url( $ev['link'] ); ?>" class="inline-flex items-center gap-1.5 font-display text-xs font-bold uppercase tracking-wider text-[#09b5e2] hover:text-white transition-colors">
                                <span>VIEW EVENT</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="text-center py-16 bg-slate-50 rounded-3xl border border-slate-200 p-8">
                <h3 class="font-display text-3xl font-bold text-[#081c20] uppercase">NO EVENTS FOUND</h3>
                <p class="text-sm text-slate-600 mt-2">Add events from your WordPress Dashboard under Events &rarr; Add New Event, or reset your search filters.</p>
                <div class="mt-6 flex justify-center gap-4">
                    <a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="travelik-btn-cyan px-6 py-3 text-xs">SHOW ALL EVENTS</a>
                    <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="px-6 py-3 rounded-full bg-[#081c20] text-white font-display text-xs uppercase font-bold">PLAN CUSTOM TRIP</a>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>