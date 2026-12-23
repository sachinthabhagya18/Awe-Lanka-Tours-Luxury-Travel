<?php
/**
 * Template Name: Custom Tour Builder (Travelik Style - 100% USD + With Guide / Without Guide + Destination Events + Pax Calculator)
 * Description: Interactive Sri Lanka Custom Tour Builder ("Plan My Trip")
 * - 100% USD ($) Pricing Everywhere (Zero LKR)
 * - With Guide / Without Guide Selector
 * - Per-Person (Pax) Multiplication for Tour Packages: Tour Price Per Person ($) × Pax
 * - Dynamic Destination-Linked Events Selector with Optional USD Price Calculation or "Custom Quote"
 * - Optional Vehicles: Automatically hides Step 2 if no vehicles exist in WP Admin -> Vehicles
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

// Official Global Tour Guide Daily Rate in USD ($) from Dashboard
$raw_guide_usd        = get_option( 'sjtours_guide_daily_rate_usd', 0 );
$guide_daily_rate_usd = ( '' !== $raw_guide_usd and is_numeric( $raw_guide_usd ) and floatval( $raw_guide_usd ) > 0 ) ? round( floatval( $raw_guide_usd ) ) : 0;

// Pre-selected Destination or Event from URL (if clicked from Single Event page)
$preselect_dest     = isset( $_GET['dest'] ) ? sanitize_text_field( wp_unslash( $_GET['dest'] ) ) : '';
$preselect_event_id = isset( $_GET['event_id'] ) ? intval( $_GET['event_id'] ) : 0;

// Query Published Tours (with optional USD per-person pricing)
$tours_q = new WP_Query( array(
    'post_type'      => 'sjtours_tour',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'ASC',
) );
$tours_list = array();
if ( $tours_q->have_posts() ) {
    while ( $tours_q->have_posts() ) {
        $tours_q->the_post();
        $tid     = get_the_ID();
        $dur     = intval( get_post_meta( $tid, '_sjtours_duration', true ) );
        $raw_usd = get_post_meta( $tid, '_sjtours_custom_price_usd', true );
        if ( '' === $raw_usd or false === $raw_usd ) {
            $raw_usd = get_post_meta( $tid, '_sjtours_custom_price_lkr', true );
        }
        $t_price = ( '' !== $raw_usd and is_numeric( $raw_usd ) and floatval( $raw_usd ) > 0 ) ? round( floatval( $raw_usd ) ) : 0;

        $tours_list[] = array(
            'id'       => $tid,
            'title'    => get_the_title(),
            'duration' => $dur > 0 ? $dur : 9,
            'price'    => $t_price,
            'route'    => get_post_meta( $tid, '_sjtours_route', true ),
        );
    }
    wp_reset_postdata();
}

// Query Published Vehicles (100% Optional)
$vehicles_q = new WP_Query( array(
    'post_type'      => 'sjtours_vehicle',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order date',
    'order'          => 'ASC',
) );
$vehicles_list = array();
if ( $vehicles_q->have_posts() ) {
    while ( $vehicles_q->have_posts() ) {
        $vehicles_q->the_post();
        $vid   = get_the_ID();
        $raw_v = get_post_meta( $vid, '_sjtours_daily_rate_usd', true );
        if ( '' === $raw_v or false === $raw_v ) {
            $raw_v = get_post_meta( $vid, '_sjtours_daily_rate', true );
        }
        $vrate = ( '' !== $raw_v and is_numeric( $raw_v ) and floatval( $raw_v ) > 0 ) ? round( floatval( $raw_v ) ) : 0;
        $vpax  = intval( get_post_meta( $vid, '_sjtours_max_passengers', true ) );
        $vimg  = get_the_post_thumbnail_url( $vid, 'medium' );
        if ( empty( $vimg ) ) {
            $vimg = get_post_meta( $vid, '_sjtours_featured_image_url', true );
        }
        $vehicles_list[] = array(
            'id'   => $vid,
            'name' => get_the_title(),
            'rate' => $vrate,
            'pax'  => $vpax > 0 ? $vpax : 4,
            'img'  => ! empty( $vimg ) ? $vimg : 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=600&q=80',
        );
    }
    wp_reset_postdata();
}
$has_vehicles = ! empty( $vehicles_list );

// Query Destinations
$dest_q = new WP_Query( array(
    'post_type'      => 'sjtours_destination',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'title',
    'order'          => 'ASC',
) );
$dest_names = array();
if ( $dest_q->have_posts() ) {
    while ( $dest_q->have_posts() ) {
        $dest_q->the_post();
        $dest_names[] = get_the_title();
    }
    wp_reset_postdata();
}
if ( empty( $dest_names ) ) {
    $dest_names = array( 'Colombo', 'Negombo', 'Sigiriya', 'Dambulla', 'Anuradhapura', 'Polonnaruwa', 'Kandy', 'Nuwara Eliya', 'Ella', 'Yala', 'Udawalawe', 'Galle', 'Mirissa', 'Bentota', 'Jaffna', 'Trincomalee' );
}

// Query Published Events (Linked to Destinations with Optional USD Price)
$events_q = new WP_Query( array(
    'post_type'      => 'sjtours_event',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'title',
    'order'          => 'ASC',
) );
$events_list = array();
if ( $events_q->have_posts() ) {
    while ( $events_q->have_posts() ) {
        $events_q->the_post();
        $ev_id      = get_the_ID();
        $ev_dest    = get_post_meta( $ev_id, '_sjtours_event_destination', true );
        $ev_dur     = get_post_meta( $ev_id, '_sjtours_event_duration', true );
        $raw_ev_usd = get_post_meta( $ev_id, '_sjtours_event_price_usd', true );
        $ev_price   = ( '' !== $raw_ev_usd and is_numeric( $raw_ev_usd ) and floatval( $raw_ev_usd ) > 0 ) ? round( floatval( $raw_ev_usd ) ) : 0;
        $ev_ptype   = get_post_meta( $ev_id, '_sjtours_event_price_type', true );
        if ( empty( $ev_ptype ) ) {
            $ev_ptype = 'per_person';
        }
        $events_list[] = array(
            'id'          => $ev_id,
            'title'       => get_the_title(),
            'destination' => ! empty( $ev_dest ) ? $ev_dest : 'All Island',
            'duration'    => ! empty( $ev_dur ) ? $ev_dur : '',
            'price'       => $ev_price,
            'price_type'  => $ev_ptype,
            'link'        => get_permalink( $ev_id ),
        );
    }
    wp_reset_postdata();
}
$has_events = ! empty( $events_list );
?>

<!-- 1. SCENIC MOUNTAIN BREADCRUMB HERO BANNER -->
<section class="relative py-24 md:py-28 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.6) 0%, rgba(8,28,32,0.85) 100%), url('https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="travelik-badge">BESPOKE TRIP PLANNER (USD $)</span>
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-white uppercase tracking-wide leading-none">
            PLAN MY <span class="text-[#09b5e2]">SRI LANKA TRIP</span>
        </h1>
        <p class="text-sm sm:text-base text-[#7c9ea6] max-w-2xl mx-auto mt-3">
            Select a signature tour package or build your own custom duration, choose With Guide or Without Guide, pick your destinations &amp; events, and get an instant USD ($) estimate.
        </p>
    </div>
</section>

<!-- 2. INTERACTIVE BUILDER SECTION -->
<section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800 sjt-white-page">
    <div class="max-w-7xl mx-auto">

        <form id="sjt-custom-builder-form" class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <input type="hidden" name="action" value="sjtours_send_custom_form" />
            <input type="hidden" name="form_source" value="Plan My Trip - Custom Tour Builder (USD)" />
            <input type="hidden" name="vehicle" id="sjt-cb-vehicle-input" value="Custom / Recommend Best Vehicle" />
            <input type="hidden" name="guide_option" id="sjt-cb-guide-input" value="Without Guide" />
            <input type="hidden" name="estimated_total" id="sjt-cb-total-input" value="" />
            <input type="hidden" name="destinations" id="sjt-cb-dest-input" value="" />
            <input type="hidden" name="selected_events" id="sjt-cb-events-input" value="" />
            <input type="hidden" name="activities" id="sjt-cb-act-input" value="" />
            <input type="hidden" name="sjt_form_ts" value="<?php echo esc_attr( time() ); ?>" />
            <div style="position:absolute;left:-9999px;top:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                <input type="text" name="sjt_hp_website" value="" tabindex="-1" autocomplete="off" />
            </div>

            <!-- LEFT COLUMN (Cols 1-8): Interactive Builder Steps -->
            <div class="lg:col-span-8 space-y-8">

                <!-- STEP 1: Base Tour, Tour Guide Option, Dates, Duration & Travellers (Pax) -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-200">
                        <span class="w-9 h-9 rounded-full bg-[#09b5e2] text-white font-display font-bold text-base flex items-center justify-center">01</span>
                        <div>
                            <h2 class="font-display text-2xl font-bold text-[#081c20] uppercase">SELECT TOUR PACKAGE, GUIDE, DATES &amp; TRAVELLERS</h2>
                            <p class="text-xs text-slate-500">Pick one of our Tour Packages (priced per person in USD $) or plan a 100% custom trip.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block font-display text-xs font-bold uppercase tracking-wider text-[#081c20] mb-1.5">
                                <i class="fa-solid fa-route text-[#09b5e2] mr-1"></i> Select Tour Package (or Custom Tailor-Made Trip)
                            </label>
                            <select name="tour" id="sjt-cb-base-tour" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs sm:text-sm text-[#081c20] font-semibold">
                                <option value="Custom Tailor-Made Sri Lanka Itinerary" data-days="9" data-price="0">
                                    Plan a Fully Custom Tailor-Made Sri Lanka Trip (Custom Quote)
                                </option>
                                <?php foreach ( $tours_list as $t ) : ?>
                                    <option value="<?php echo esc_attr( $t['title'] ); ?>" data-days="<?php echo esc_attr( $t['duration'] ); ?>" data-price="<?php echo esc_attr( $t['price'] ); ?>">
                                        <?php
                                        if ( $t['price'] > 0 ) {
                                            echo esc_html( $t['title'] . ' (' . $t['duration'] . ' Days) — $' . number_format( $t['price'] ) . ' USD / Person' );
                                        } else {
                                            echo esc_html( $t['title'] . ' (' . $t['duration'] . ' Days) — Custom Quote' );
                                        }
                                        ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block font-display text-xs font-bold uppercase tracking-wider text-[#081c20] mb-1.5">
                                <i class="fa-regular fa-clock text-[#09b5e2] mr-1"></i> Total Duration (Days) *
                            </label>
                            <input type="number" name="duration" id="sjt-cb-days" min="1" max="45" value="9" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs sm:text-sm text-[#081c20] font-bold" />
                        </div>

                        <div>
                            <label class="block font-display text-xs font-bold uppercase tracking-wider text-[#09b5e2] mb-1.5">
                                <i class="fa-solid fa-users text-[#09b5e2] mr-1"></i> Number of Travellers (Pax) *
                            </label>
                            <input type="number" name="pax" id="sjt-cb-pax" min="1" max="55" value="2" class="w-full bg-sky-50/70 border-2 border-[#09b5e2]/50 rounded-xl px-4 py-3 text-xs sm:text-sm text-[#081c20] font-bold" />
                        </div>

                        <!-- TOUR GUIDE OPTION (WITH GUIDE / WITHOUT GUIDE) -->
                        <div class="sm:col-span-2 p-4 rounded-2xl bg-amber-50/70 border-2 border-amber-300/80">
                            <label class="block font-display text-xs font-bold uppercase tracking-wider text-[#081c20] mb-2">
                                <i class="fa-solid fa-user-tie text-amber-600 mr-1"></i> Licensed Tour Guide Option (With Guide / Without Guide) *
                            </label>
                            <select id="sjt-cb-guide-select" class="w-full bg-white border border-amber-400 rounded-xl px-4 py-3 text-xs sm:text-sm text-[#081c20] font-bold">
                                <option value="without_guide" data-rate="0">
                                    Without Guide
                                </option>
                                <option value="with_guide" data-rate="<?php echo esc_attr( $guide_daily_rate_usd ); ?>">
                                    <?php
                                    if ( $guide_daily_rate_usd > 0 ) {
                                        echo esc_html( 'With Guide' );
                                    } else {
                                        echo esc_html( 'With Guide (Request Guide in Custom Quote)' );
                                    }
                                    ?>
                                </option>
                            </select>
                            <p id="sjt-cb-guide-helper" class="text-[11px] text-amber-900 mt-1.5 font-medium">
                                <?php if ( $guide_daily_rate_usd > 0 ) : ?>
                                    Selecting <strong>"With Guide"</strong> adds our licensed tour guide for your selected number of days.
                                <?php else : ?>
                                    Choose whether you would like a dedicated tour guide included in your trip quotation.
                                <?php endif; ?>
                            </p>
                        </div>

                        <div>
                            <label class="block font-display text-xs font-bold uppercase tracking-wider text-[#081c20] mb-1.5">
                                <i class="fa-regular fa-calendar-check text-[#09b5e2] mr-1"></i> Arrival Date
                            </label>
                            <input type="date" name="travel_date" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs sm:text-sm text-[#081c20]" />
                        </div>

                        <div>
                            <label class="block font-display text-xs font-bold uppercase tracking-wider text-[#081c20] mb-1.5">
                                <i class="fa-regular fa-calendar-xmark text-[#09b5e2] mr-1"></i> Departure Date
                            </label>
                            <input type="date" name="departure_date" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs sm:text-sm text-[#081c20]" />
                        </div>
                    </div>
                </div>

                <!-- STEP 2: Select Private Chauffeur Vehicle (Automatically Hidden if No Vehicles Exist in WP Admin!) -->
                <?php if ( $has_vehicles ) : ?>
                    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
                        <div class="flex items-center gap-3 pb-4 border-b border-slate-200">
                            <span class="w-9 h-9 rounded-full bg-[#09b5e2] text-white font-display font-bold text-base flex items-center justify-center">02</span>
                            <div>
                                <h2 class="font-display text-2xl font-bold text-[#081c20] uppercase">SELECT PRIVATE CHAUFFEUR VEHICLE (OPTIONAL)</h2>
                                <p class="text-xs text-slate-500">Choose a specific vehicle to calculate transport in USD ($), or let us recommend the best vehicle for your group size.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            <!-- Card 0: Recommend / No Specific Vehicle -->
                            <div class="sjt-cb-veh-card cursor-pointer rounded-2xl border-2 p-4 transition-all border-[#09b5e2] bg-sky-50/50 flex flex-col justify-between"
                                 data-name="Custom / Recommend Best Vehicle"
                                 data-rate="0">
                                <div>
                                    <div class="h-28 rounded-xl mb-3 bg-[#081c20] flex flex-col items-center justify-center text-[#09b5e2] p-3 text-center">
                                        <i class="fa-solid fa-wand-magic-sparkles text-2xl mb-1"></i>
                                        <span class="font-display text-xs uppercase tracking-wider text-white">Flexible / Included</span>
                                    </div>
                                    <h3 class="font-display text-base font-bold text-[#081c20] uppercase leading-tight">Recommend Best Vehicle / Package Default</h3>
                                </div>
                                <div class="mt-2 flex items-center justify-between text-xs pt-2 border-t border-slate-200">
                                    <span class="text-slate-500">Any Group Size</span>
                                    <span class="font-display font-bold text-[#09b5e2]">Custom / Package</span>
                                </div>
                            </div>

                            <?php foreach ( $vehicles_list as $veh ) : ?>
                                <div class="sjt-cb-veh-card cursor-pointer rounded-2xl border-2 p-4 transition-all border-slate-200 bg-white hover:border-[#09b5e2]/50 flex flex-col justify-between"
                                     data-name="<?php echo esc_attr( $veh['name'] ); ?>"
                                     data-rate="<?php echo esc_attr( $veh['rate'] ); ?>">
                                    <div>
                                        <div class="h-28 rounded-xl overflow-hidden mb-3 bg-slate-100">
                                            <img src="<?php echo esc_url( $veh['img'] ); ?>" alt="<?php echo esc_attr( $veh['name'] ); ?>" class="w-full h-full object-cover" loading="lazy" />
                                        </div>
                                        <h3 class="font-display text-base font-bold text-[#081c20] uppercase leading-tight"><?php echo esc_html( $veh['name'] ); ?></h3>
                                    </div>
                                    <div class="mt-2 flex items-center justify-between text-xs pt-2 border-t border-slate-100">
                                        <span class="text-slate-500"><i class="fa-solid fa-user-group text-[#09b5e2] mr-1"></i>Up to <?php echo esc_html( $veh['pax'] ); ?> Pax</span>
                                        <span class="font-display font-bold text-[#09b5e2]">
                                            <?php echo $veh['rate'] > 0 ? '$' . esc_html( number_format( $veh['rate'] ) ) . ' USD/d' : 'Custom Quote'; ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- STEP 3: Select Destinations, Destination Events & Activities -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-200">
                        <span class="w-9 h-9 rounded-full bg-[#09b5e2] text-white font-display font-bold text-base flex items-center justify-center"><?php echo $has_vehicles ? '03' : '02'; ?></span>
                        <div>
                            <h2 class="font-display text-2xl font-bold text-[#081c20] uppercase">SELECT DESTINATIONS, EVENTS &amp; HOTEL TIER</h2>
                            <p class="text-xs text-slate-500">Select the destinations you want to visit to see and add special Events available in those locations.</p>
                        </div>
                    </div>

                    <!-- Destinations Checkboxes -->
                    <div>
                        <label class="block font-display text-sm font-bold uppercase tracking-wider text-[#081c20] mb-3">
                            <i class="fa-solid fa-location-dot text-[#09b5e2] mr-1"></i> Preferred Sri Lanka Destinations
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                            <?php foreach ( $dest_names as $dname ) :
                                $is_pre_dest = ( ! empty( $preselect_dest ) and strtolower( trim( $preselect_dest ) ) === strtolower( trim( $dname ) ) );
                                ?>
                                <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 hover:border-[#09b5e2] cursor-pointer text-xs font-medium text-slate-700 bg-slate-50/60">
                                    <input type="checkbox" class="sjt-cb-dest-chk accent-[#09b5e2]" value="<?php echo esc_attr( $dname ); ?>" <?php checked( $is_pre_dest, true ); ?> />
                                    <span><?php echo esc_html( $dname ); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- NEW: Dynamic Destination-Linked Events Selector (Customizable with Optional USD Calculation) -->
                    <?php if ( $has_events ) : ?>
                        <div class="p-5 rounded-2xl bg-sky-50/60 border-2 border-[#09b5e2]/40 space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <label class="block font-display text-base font-bold uppercase tracking-wider text-[#081c20]">
                                        <i class="fa-regular fa-calendar-check text-[#09b5e2] mr-1"></i> Events &amp; Experiences in Your Selected Destinations (Optional)
                                    </label>
                                    <p id="sjt-cb-events-helper" class="text-xs text-slate-600 mt-0.5">
                                        Select one or more destinations above (e.g. Galle, Kandy) to filter events for those locations, or choose from all available events below.
                                    </p>
                                </div>
                                <button type="button" id="sjt-cb-show-all-events-btn" class="text-xs font-display font-bold uppercase tracking-wider text-[#09b5e2] hover:underline self-start sm:self-auto">
                                    Show All Events
                                </button>
                            </div>

                            <div id="sjt-cb-events-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <?php foreach ( $events_list as $ev ) :
                                    $is_pre_ev = ( $preselect_event_id > 0 and intval( $ev['id'] ) === $preselect_event_id );
                                    ?>
                                    <label class="sjt-cb-event-item flex items-start justify-between gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-[#09b5e2] bg-white cursor-pointer transition"
                                           data-dest="<?php echo esc_attr( strtolower( trim( $ev['destination'] ) ) ); ?>">
                                        <div class="flex items-start gap-2.5">
                                            <input type="checkbox"
                                                   class="sjt-cb-event-chk accent-[#09b5e2] mt-1"
                                                   value="<?php echo esc_attr( $ev['title'] . ' (' . $ev['destination'] . ')' ); ?>"
                                                   data-title="<?php echo esc_attr( $ev['title'] ); ?>"
                                                   data-dest="<?php echo esc_attr( $ev['destination'] ); ?>"
                                                   data-price="<?php echo esc_attr( $ev['price'] ); ?>"
                                                   data-ptype="<?php echo esc_attr( $ev['price_type'] ); ?>"
                                                   <?php checked( $is_pre_ev, true ); ?> />
                                            <div>
                                                <span class="font-display text-sm font-bold uppercase text-[#081c20] block leading-snug">
                                                    <?php echo esc_html( $ev['title'] ); ?>
                                                </span>
                                                <span class="text-[11px] text-slate-500 block mt-0.5">
                                                    <strong class="text-[#09b5e2]"><?php echo esc_html( $ev['destination'] ); ?></strong>
                                                    <?php if ( ! empty( $ev['duration'] ) ) : ?>
                                                        &bull; <?php echo esc_html( $ev['duration'] ); ?>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                        </div>

                                        <span class="px-2.5 py-1 rounded-lg text-[11px] font-display font-bold uppercase tracking-wider shrink-0 <?php echo $ev['price'] > 0 ? 'bg-[#081c20] text-[#09b5e2]' : 'bg-slate-100 text-slate-600'; ?>">
                                            <?php
                                            if ( $ev['price'] > 0 ) {
                                                echo '$' . esc_html( number_format( $ev['price'] ) ) . ( 'flat' === $ev['price_type'] ? ' Group' : ' / Pax' );
                                            } else {
                                                echo 'Custom Quote';
                                            }
                                            ?>
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>

                            <p id="sjt-cb-no-dest-events-msg" class="hidden text-xs text-slate-500 italic">
                                No specific events are listed for the selected destination(s) yet. Click "Show All Events" to browse all experiences.
                            </p>
                        </div>
                    <?php endif; ?>

                    <div>
                        <label class="block font-display text-sm font-bold uppercase tracking-wider text-[#081c20] mb-3">
                            <i class="fa-solid fa-person-hiking text-[#09b5e2] mr-1"></i> Preferred General Activities
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <?php
                            $acts_list = array(
                                'Sigiriya Lion Rock & Pidurangala Climb',
                                'Yala or Udawalawe Private 4x4 Jeep Safari',
                                'Kandy Temple of the Tooth & Cultural Show',
                                'Scenic Highland Train & Nine Arch Bridge',
                                'Nuwara Eliya Tea Factory & Plantation Walk',
                                'Mirissa Whale Watching & Southern Beaches',
                                'Galle Dutch Fort Heritage Walk',
                                'Ayurvedic Spa & Wellness on Relaxation Days',
                            );
                            foreach ( $acts_list as $act ) :
                                ?>
                                <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 hover:border-[#09b5e2] cursor-pointer text-xs font-medium text-slate-700 bg-slate-50/60">
                                    <input type="checkbox" class="sjt-cb-act-chk accent-[#09b5e2]" value="<?php echo esc_attr( $act ); ?>" />
                                    <span><?php echo esc_html( $act ); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div>
                        <label class="block font-display text-sm font-bold uppercase tracking-wider text-[#081c20] mb-2">
                            <i class="fa-solid fa-hotel text-[#09b5e2] mr-1"></i> Accommodation / Hotel Preference
                        </label>
                        <select name="hotel_pref" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs sm:text-sm text-[#081c20] font-medium">
                            <option value="4-Star Superior & Boutique Hotels">4-Star Superior &amp; Boutique Hotels (Recommended)</option>
                            <option value="5-Star Luxury Resorts & Heritage Villas">5-Star Luxury Resorts &amp; Heritage Villas</option>
                            <option value="3-Star Comfort Tourist Hotels">3-Star Comfort Tourist Hotels</option>
                            <option value="Transport Only (We will book our own hotels)">Transport Only (Chauffeur + Vehicle Only)</option>
                        </select>
                    </div>
                </div>

                <!-- STEP 4: Contact Details -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-200">
                        <span class="w-9 h-9 rounded-full bg-[#09b5e2] text-white font-display font-bold text-base flex items-center justify-center"><?php echo $has_vehicles ? '04' : '03'; ?></span>
                        <div>
                            <h2 class="font-display text-2xl font-bold text-[#081c20] uppercase">YOUR CONTACT DETAILS</h2>
                            <p class="text-xs text-slate-500">We will email your Reference ID and customized USD itinerary quotation immediately.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Full Name *</label>
                            <input type="text" name="name" required placeholder="Your Full Name" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs sm:text-sm text-[#081c20]" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Email Address *</label>
                            <input type="email" name="email" required placeholder="you@example.com" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs sm:text-sm text-[#081c20]" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">WhatsApp / Phone *</label>
                            <input type="text" name="phone" required placeholder="+44 / +61 / +1..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs sm:text-sm text-[#081c20]" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Country</label>
                            <input type="text" name="country" placeholder="United Kingdom, Australia, etc." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs sm:text-sm text-[#081c20]" />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Special Itinerary Notes / Modifications</label>
                            <textarea name="message" rows="3" placeholder="Tell us about your ideal pace, flight timings, or special occasions..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs sm:text-sm text-[#081c20]"></textarea>
                        </div>
                    </div>

                    <?php if ( function_exists( 'sjtours_render_antispam_fields' ) ) : ?>
                        <div class="pt-2">
                            <?php sjtours_render_antispam_fields(); ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

            <!-- RIGHT COLUMN (Cols 9-12): STICKY DARK-TEAL LIVE USD QUOTE SUMMARY SIDEBAR -->
            <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">
                <div class="bg-[#081c20] text-white border border-[#09b5e2]/40 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-5">
                    <div class="flex items-center justify-between pb-4 border-b border-white/10">
                        <div>
                            <span class="text-[11px] font-display uppercase tracking-widest text-[#09b5e2] block">LIVE USD ($) CALCULATOR</span>
                            <h3 class="font-display text-2xl font-bold text-white uppercase">YOUR TRIP SUMMARY</h3>
                        </div>
                        <span class="px-3 py-1.5 rounded-xl bg-[#102a30] border border-[#09b5e2]/40 font-display text-xs font-bold text-[#09b5e2] uppercase">
                            USD ($)
                        </span>
                    </div>

                    <div class="space-y-3 text-xs">
                        <div class="flex justify-between py-2 border-b border-white/10">
                            <span class="text-[#7c9ea6]">Selected Plan:</span>
                            <span id="sjt-cb-sum-tour" class="font-bold text-white text-right max-w-[190px] truncate">Custom Sri Lanka Itinerary</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-white/10">
                            <span class="text-[#7c9ea6]">Duration &amp; Travellers:</span>
                            <span id="sjt-cb-sum-days" class="font-bold text-[#09b5e2] text-right">9 Days &bull; 2 Persons</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-white/10">
                            <span class="text-[#7c9ea6]">Tour Package Rate:</span>
                            <span id="sjt-cb-sum-tour-price" class="font-bold text-white text-right">Custom Quote</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-white/10">
                            <span class="text-[#7c9ea6]">Tour Guide Option:</span>
                            <span id="sjt-cb-sum-guide" class="font-bold text-amber-300 text-right">Without Guide</span>
                        </div>
                        <?php if ( $has_events ) : ?>
                            <div class="flex justify-between py-2 border-b border-white/10">
                                <span class="text-[#7c9ea6]">Selected Events:</span>
                                <span id="sjt-cb-sum-events" class="font-bold text-[#09b5e2] text-right max-w-[190px] truncate">None Selected</span>
                            </div>
                        <?php endif; ?>
                        <?php if ( $has_vehicles ) : ?>
                            <div class="flex justify-between py-2 border-b border-white/10">
                                <span class="text-[#7c9ea6]">Chauffeur Vehicle:</span>
                                <span id="sjt-cb-sum-veh" class="font-bold text-white text-right max-w-[180px] truncate">Recommend Best Vehicle</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-white/10">
                                <span class="text-[#7c9ea6]">Vehicle Transport:</span>
                                <span id="sjt-cb-sum-rate" class="font-bold text-white text-right">Included / Custom</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="p-5 rounded-2xl bg-[#102a30] border border-[#09b5e2]/40 space-y-2">
                        <span class="text-[11px] font-display uppercase tracking-widest text-[#09b5e2] block font-bold">
                            ESTIMATED PRICE (USD)
                        </span>
                        <div id="sjt-cb-sum-total" class="font-display text-3xl sm:text-4xl font-bold text-white leading-tight">
                            Custom Quote
                        </div>
                        <p id="sjt-cb-sum-breakdown" class="text-xs text-[#09b5e2] font-medium">
                            Tailor-made itinerary quote based on your selections
                        </p>
                        <div id="sjt-cb-estimate-notice" class="pt-2 border-t border-white/10 text-[11px] text-amber-200 leading-relaxed">
                            <i class="fa-solid fa-circle-info mr-1 text-amber-400"></i>
                            <strong>Note:</strong> This is an <strong>Estimated Price in USD ($)</strong> based on the number of travellers (Pax), selected tour/vehicle, guide option, and selected events. Final itemized confirmation will be sent by our team.
                        </div>
                    </div>

                    <button type="submit" id="sjt-cb-submit-btn" class="travelik-btn-cyan w-full py-4 text-sm shadow-xl">
                        <span>REQUEST OFFICIAL USD QUOTATION</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>

                    <div id="sjt-cb-response" class="hidden p-4 rounded-xl text-xs font-medium"></div>
                </div>
            </aside>

        </form>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var guideDailyRateUsd = <?php echo intval( $guide_daily_rate_usd ); ?>;
    var baseTourSel = document.getElementById('sjt-cb-base-tour');
    var daysInput = document.getElementById('sjt-cb-days');
    var paxInput = document.getElementById('sjt-cb-pax');
    var guideSel = document.getElementById('sjt-cb-guide-select');
    var vehCards = document.querySelectorAll('.sjt-cb-veh-card');

    var sumTour = document.getElementById('sjt-cb-sum-tour');
    var sumDays = document.getElementById('sjt-cb-sum-days');
    var sumTourPrice = document.getElementById('sjt-cb-sum-tour-price');
    var sumGuide = document.getElementById('sjt-cb-sum-guide');
    var sumEvents = document.getElementById('sjt-cb-sum-events');
    var sumVeh = document.getElementById('sjt-cb-sum-veh');
    var sumRate = document.getElementById('sjt-cb-sum-rate');
    var sumTotal = document.getElementById('sjt-cb-sum-total');
    var sumBreakdown = document.getElementById('sjt-cb-sum-breakdown');

    var vehHidden = document.getElementById('sjt-cb-vehicle-input');
    var guideHidden = document.getElementById('sjt-cb-guide-input');
    var totalHidden = document.getElementById('sjt-cb-total-input');
    var destHidden = document.getElementById('sjt-cb-dest-input');
    var eventsHidden = document.getElementById('sjt-cb-events-input');
    var actHidden = document.getElementById('sjt-cb-act-input');

    var showAllEventsBtn = document.getElementById('sjt-cb-show-all-events-btn');
    var noDestEventsMsg = document.getElementById('sjt-cb-no-dest-events-msg');
    var forceShowAllEvents = false;

    var activeVehName = 'Custom / Recommend Best Vehicle';
    var activeVehRateUsd = 0;

    // Filter Events dynamically based on selected Destinations (e.g. selecting Galle shows Galle events)
    function filterEventsBySelectedDestinations() {
        var eventItems = document.querySelectorAll('.sjt-cb-event-item');
        if (!eventItems.length) return;

        var selectedDests = [];
        document.querySelectorAll('.sjt-cb-dest-chk:checked').forEach(function(c) {
            selectedDests.push(c.value.toLowerCase().trim());
        });

        var visibleCount = 0;
        eventItems.forEach(function(item) {
            var evDest = (item.getAttribute('data-dest') ? item.getAttribute('data-dest') : '').toLowerCase().trim();
            var chk = item.querySelector('.sjt-cb-event-chk');
            var isChecked = chk && chk.checked;

            if (forceShowAllEvents ? true : (selectedDests.length === 0 ? true : (selectedDests.indexOf(evDest) !== -1 ? true : (evDest === 'all island' ? true : isChecked)))) {
                item.classList.remove('hidden');
                visibleCount++;
            } else {
                item.classList.add('hidden');
            }
        });

        if (noDestEventsMsg) {
            if (visibleCount === 0 && selectedDests.length > 0) {
                noDestEventsMsg.classList.remove('hidden');
            } else {
                noDestEventsMsg.classList.add('hidden');
            }
        }
    }

    if (showAllEventsBtn) {
        showAllEventsBtn.addEventListener('click', function() {
            forceShowAllEvents = !forceShowAllEvents;
            showAllEventsBtn.textContent = forceShowAllEvents ? 'Filter by Selected Destinations' : 'Show All Events';
            filterEventsBySelectedDestinations();
        });
    }

    function updateBuilderCalc() {
        var days = parseInt(daysInput ? daysInput.value : 9, 10);
        if (isNaN(days) ? true : (days < 1)) {
            days = 9;
        }

        var pax = parseInt(paxInput ? paxInput.value : 2, 10);
        if (isNaN(pax) ? true : (pax < 1)) {
            pax = 1;
        }
        var paxLabel = pax + (pax === 1 ? ' Person' : ' Persons');

        var tourName = 'Custom Tailor-Made Sri Lanka Itinerary';
        var tourPricePerPersonUsd = 0;
        if (baseTourSel && baseTourSel.options.length > 0) {
            var tOpt = baseTourSel.options[baseTourSel.selectedIndex];
            if (tOpt) {
                tourName = tOpt.value;
                var parsedTourPrice = parseFloat(tOpt.getAttribute('data-price'));
                tourPricePerPersonUsd = isNaN(parsedTourPrice) ? 0 : Math.round(parsedTourPrice);
            }
        }

        // Guide calculation
        var isWithGuide = (guideSel && guideSel.value === 'with_guide');
        var guideSubUsd = (isWithGuide && guideDailyRateUsd > 0) ? (guideDailyRateUsd * days) : 0;
        var guideSummaryStr = 'Without Guide';
        if (isWithGuide) {
            if (guideDailyRateUsd > 0) {
                guideSummaryStr = 'With Guide';
            } else {
                guideSummaryStr = 'With Guide (Custom Quote)';
            }
        }

        // Events calculation: Priced events calculate into USD total; unpriced (0/blank) events show Custom Quote
        var eventsSubUsd = 0;
        var selectedEventNames = [];
        var customQuoteEventsCount = 0;

        document.querySelectorAll('.sjt-cb-event-chk:checked').forEach(function(evChk) {
            var evLabel = evChk.value;
            var evPrice = parseFloat(evChk.getAttribute('data-price'));
            var evPtype = evChk.getAttribute('data-ptype') ? evChk.getAttribute('data-ptype') : 'per_person';
            if (isNaN(evPrice) ? false : (evPrice > 0)) {
                var thisEvCost = (evPtype === 'flat') ? Math.round(evPrice) : Math.round(evPrice * pax);
                eventsSubUsd += thisEvCost;
                selectedEventNames.push(evLabel + ' ($' + thisEvCost.toLocaleString() + ' USD)');
            } else {
                customQuoteEventsCount++;
                selectedEventNames.push(evLabel + ' (Custom Quote)');
            }
        });

        var tourSubUsd = tourPricePerPersonUsd > 0 ? (tourPricePerPersonUsd * pax) : 0;
        var vehSubUsd = activeVehRateUsd > 0 ? (activeVehRateUsd * days) : 0;
        var combinedUsd = tourSubUsd + vehSubUsd + guideSubUsd + eventsSubUsd;

        if (sumTour) sumTour.textContent = tourName;
        if (sumDays) sumDays.textContent = days + ' Days • ' + paxLabel;

        if (sumTourPrice) {
            if (tourPricePerPersonUsd > 0) {
                sumTourPrice.textContent = '$' + tourPricePerPersonUsd.toLocaleString() + ' × ' + pax + ' = $' + tourSubUsd.toLocaleString() + ' USD';
            } else {
                sumTourPrice.textContent = 'Custom Quote';
            }
        }

        if (sumGuide) {
            sumGuide.textContent = guideSummaryStr;
        }

        if (sumEvents) {
            if (selectedEventNames.length === 0) {
                sumEvents.textContent = 'None Selected';
            } else if (eventsSubUsd > 0 && customQuoteEventsCount > 0) {
                sumEvents.textContent = '$' + eventsSubUsd.toLocaleString() + ' USD + ' + customQuoteEventsCount + ' Custom';
            } else if (eventsSubUsd > 0) {
                sumEvents.textContent = '$' + eventsSubUsd.toLocaleString() + ' USD (' + selectedEventNames.length + ')';
            } else {
                sumEvents.textContent = selectedEventNames.length + ' Event(s) (Custom Quote)';
            }
        }

        if (sumVeh) sumVeh.textContent = activeVehName;
        if (sumRate) {
            if (activeVehRateUsd > 0) {
                sumRate.textContent = '$' + activeVehRateUsd.toLocaleString() + '/d × ' + days + 'd = $' + vehSubUsd.toLocaleString() + ' USD';
            } else {
                sumRate.textContent = 'Included / Custom';
            }
        }

        var totalDisplayStr = '';
        var breakdownStr = '';
        var breakdownParts = [];

        if (tourSubUsd > 0) {
            breakdownParts.push('Tour ($' + tourPricePerPersonUsd.toLocaleString() + ' × ' + paxLabel + ' = $' + tourSubUsd.toLocaleString() + ')');
        }
        if (vehSubUsd > 0) {
            breakdownParts.push('Vehicle ($' + activeVehRateUsd.toLocaleString() + '/d × ' + days + 'd = $' + vehSubUsd.toLocaleString() + ')');
        }
        if (guideSubUsd > 0) {
            breakdownParts.push('Guide +');
        }
        if (eventsSubUsd > 0) {
            breakdownParts.push('Events ($' + eventsSubUsd.toLocaleString() + ')');
        }

        var customSuffix = customQuoteEventsCount > 0 ? ' + Custom Event Quote' : '';

        if (tourSubUsd > 0) {
            totalDisplayStr = '$' + combinedUsd.toLocaleString() + ' USD' + customSuffix;
            breakdownStr = 'Estimated Total: ' + breakdownParts.join(' + ');
        } else if (combinedUsd > 0) {
            totalDisplayStr = '$' + combinedUsd.toLocaleString() + ' USD + Custom Tour Details';
            breakdownStr = breakdownParts.join(' + ') + ' Custom Tour Package price will be added to your quote';
        } else {
            totalDisplayStr = 'Custom Quote (USD)';
            breakdownStr = 'Full USD ($) estimate for ' + paxLabel + ' (' + days + ' Days, ' + (isWithGuide ? 'With Guide' : 'Without Guide') + ') will be sent by our team';
        }

        if (sumTotal) sumTotal.textContent = totalDisplayStr;
        if (sumBreakdown) sumBreakdown.textContent = breakdownStr;

        if (vehHidden) vehHidden.value = activeVehName;
        if (guideHidden) guideHidden.value = guideSummaryStr;
        if (totalHidden) totalHidden.value = totalDisplayStr + ' [' + breakdownStr + ']';

        var dArr = [];
        document.querySelectorAll('.sjt-cb-dest-chk:checked').forEach(function(c) { dArr.push(c.value); });
        if (destHidden) destHidden.value = dArr.join(', ');

        if (eventsHidden) eventsHidden.value = selectedEventNames.join(', ');

        var aArr = [];
        document.querySelectorAll('.sjt-cb-act-chk:checked').forEach(function(c) { aArr.push(c.value); });
        if (actHidden) actHidden.value = aArr.join(', ');
    }

    if (baseTourSel) {
        baseTourSel.addEventListener('change', function() {
            var opt = baseTourSel.options[baseTourSel.selectedIndex];
            var d = parseInt(opt.getAttribute('data-days'), 10);
            if (d > 0 && daysInput) daysInput.value = d;
            updateBuilderCalc();
        });
    }

    if (daysInput) daysInput.addEventListener('input', updateBuilderCalc);
    if (paxInput) paxInput.addEventListener('input', updateBuilderCalc);
    if (guideSel) guideSel.addEventListener('change', updateBuilderCalc);

    document.querySelectorAll('.sjt-cb-dest-chk').forEach(function(chk) {
        chk.addEventListener('change', function() {
            filterEventsBySelectedDestinations();
            updateBuilderCalc();
        });
    });

    document.querySelectorAll('.sjt-cb-event-chk, .sjt-cb-act-chk').forEach(function(chk) {
        chk.addEventListener('change', updateBuilderCalc);
    });

    vehCards.forEach(function(card) {
        card.addEventListener('click', function() {
            vehCards.forEach(function(c) {
                c.classList.remove('border-[#09b5e2]', 'bg-sky-50/50');
                c.classList.add('border-slate-200', 'bg-white');
            });
            card.classList.remove('border-slate-200', 'bg-white');
            card.classList.add('border-[#09b5e2]', 'bg-sky-50/50');
            activeVehName = card.getAttribute('data-name');
            var r = parseFloat(card.getAttribute('data-rate'));
            activeVehRateUsd = isNaN(r) ? 0 : Math.round(r);
            updateBuilderCalc();
        });
    });

    filterEventsBySelectedDestinations();
    updateBuilderCalc();

    var form = document.getElementById('sjt-custom-builder-form');
    var btn = document.getElementById('sjt-cb-submit-btn');
    var resp = document.getElementById('sjt-cb-response');
    var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            updateBuilderCalc();
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>SUBMITTING...</span>';

            var fd = new FormData(form);
            fetch(ajaxUrl, { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(res) {
                    btn.disabled = false;
                    btn.innerHTML = '<span>REQUEST OFFICIAL USD QUOTATION</span><i class="fa-solid fa-arrow-right text-xs"></i>';
                    if (resp) {
                        resp.classList.remove('hidden', 'bg-emerald-500/20', 'text-emerald-200', 'bg-rose-500/20', 'text-rose-200');
                        if (res.success) {
                            resp.classList.add('bg-emerald-500/20', 'text-emerald-200', 'border', 'border-emerald-400/40');
                            resp.textContent = res.data.message;
                            form.reset();
                            filterEventsBySelectedDestinations();
                            updateBuilderCalc();
                        } else {
                            resp.classList.add('bg-rose-500/20', 'text-rose-200', 'border', 'border-rose-400/40');
                            resp.textContent = (res.data && res.data.message) ? res.data.message : 'Submission error.';
                        }
                    }
                })
                .catch(function() {
                    btn.disabled = false;
                    btn.innerHTML = '<span>REQUEST OFFICIAL USD QUOTATION</span><i class="fa-solid fa-arrow-right text-xs"></i>';
                });
        });
    }
});
</script>

<?php get_footer(); ?>