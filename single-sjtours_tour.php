<?php
/**
 * Single Tour Detail Template (single-sjtours_tour.php v7.0 - 100% USD + With Guide / Without Guide + Per-Person Pax Calculator)
 * - 100% USD ($) Pricing (Zero LKR)
 * - With Guide / Without Guide Selector: Adds (Guide Daily Rate $ × Tour Duration Days) when "With Guide" is selected
 * - Per-Person (Pax) Multiplication: Tour Price Per Person ($) × Travellers (Pax)
 * - Optional Tour Price & Optional Vehicles (Displays "Custom Quote" when price is blank/0; hides vehicle dropdown if no vehicles exist)
 * - Fixed Itinerary Day Image ($day['day_image']), Hotel ($day['hotel_stay']), Meals ($day['meal_plan']), & Relaxation Day ($day['is_relaxation_day'])
 * - Fixed Tour Photo Gallery (_sjtours_gallery_ids from WP Media Library)
 * - Working Collapsible Day-by-Day Itinerary Accordion + Expand/Collapse All button
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();
    $tour_id    = get_the_ID();
    $tour_title = get_the_title();
    $duration   = intval( get_post_meta( $tour_id, '_sjtours_duration', true ) );
    if ( $duration <= 0 ) {
        $duration = 9;
    }

    // 100% Optional Tour Price Per Person in USD ($)
    $raw_tour_usd = get_post_meta( $tour_id, '_sjtours_custom_price_usd', true );
    if ( '' === $raw_tour_usd or false === $raw_tour_usd ) {
        $raw_tour_usd = get_post_meta( $tour_id, '_sjtours_custom_price_lkr', true );
    }
    $tour_price_usd = ( '' !== $raw_tour_usd and is_numeric( $raw_tour_usd ) and floatval( $raw_tour_usd ) > 0 ) ? round( floatval( $raw_tour_usd ) ) : 0;

    // Official Global Tour Guide Daily Rate in USD ($) from Dashboard
    $raw_guide_usd        = get_option( 'sjtours_guide_daily_rate_usd', 0 );
    $guide_daily_rate_usd = ( '' !== $raw_guide_usd and is_numeric( $raw_guide_usd ) and floatval( $raw_guide_usd ) > 0 ) ? round( floatval( $raw_guide_usd ) ) : 0;
    $guide_total_for_tour = $guide_daily_rate_usd * $duration;

    $route      = get_post_meta( $tour_id, '_sjtours_route', true );
    $best_for   = get_post_meta( $tour_id, '_sjtours_best_for', true );
    $start_end  = get_post_meta( $tour_id, '_sjtours_start_end', true );
    $fitness    = get_post_meta( $tour_id, '_sjtours_fitness_level', true );
    $highlights = get_post_meta( $tour_id, '_sjtours_highlights', true );
    $itinerary  = get_post_meta( $tour_id, '_sjtours_itinerary', true );
    $included   = get_post_meta( $tour_id, '_sjtours_included', true );
    $excluded   = get_post_meta( $tour_id, '_sjtours_excluded', true );
    $raw_faqs   = get_post_meta( $tour_id, '_sjtours_faqs', true );

    // Hero Image (Featured Image or Custom Meta URL)
    $hero_img = get_the_post_thumbnail_url( $tour_id, 'full' );
    if ( empty( $hero_img ) ) {
        $hero_img = get_post_meta( $tour_id, '_sjtours_featured_image_url', true );
    }
    if ( empty( $hero_img ) ) {
        $hero_img = 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=1920&q=85';
    }

    if ( empty( $route ) ) {
        $route = 'Colombo / Negombo → Sigiriya → Kandy → Nuwara Eliya → Ella → Yala → Galle / South Coast → Colombo';
    }
    if ( empty( $best_for ) ) {
        $best_for = 'First-time visitors, couples, families & private chauffeur travellers';
    }
    if ( empty( $start_end ) ) {
        $start_end = 'Colombo / Bandaranaike Airport (CMB)';
    }
    if ( empty( $fitness ) ) {
        $fitness = 'Easy to Moderate (2 Relaxation Days)';
    }

    // Normalize Highlights
    if ( ! is_array( $highlights ) ) {
        $highlights = ! empty( $highlights ) ? array_filter( array_map( 'trim', explode( "\n", $highlights ) ) ) : array(
            'Sigiriya Lion Rock Fortress & Ancient Gardens',
            'Dambulla Golden Cave Temple (UNESCO)',
            'Temple of the Sacred Tooth Relic in Kandy',
            'Scenic Highland Tea Plantations & Waterfalls',
            'Nine Arch Bridge & Little Adams Peak in Ella',
            'Private Jeep Safari in Yala / Udawalawe National Park',
            '17th-Century Galle Dutch Fort & Southern Beaches',
            '2 Full Unhurried Relaxation Days Included',
        );
    }

    // Normalize Included
    if ( ! is_array( $included ) ) {
        $included = ! empty( $included ) ? array_filter( array_map( 'trim', explode( "\n", $included ) ) ) : array(
            'Private air-conditioned chauffeur-driven vehicle for all ' . $duration . ' days',
            'Dedicated English-speaking tourist chauffeur-guide',
            'Airport pickup on Day 1 and departure transfer on Day ' . $duration,
            'All vehicle fuel, expressway tolls, parking fees & chauffeur accommodation',
            '2 genuine unhurried Relaxation Days built into the itinerary',
            'Complimentary bottled mineral water daily inside the vehicle',
            '24/7 AWELANKA Tours operations & WhatsApp concierge support',
        );
    }

    // Normalize Excluded
    if ( ! is_array( $excluded ) ) {
        $excluded = ! empty( $excluded ) ? array_filter( array_map( 'trim', explode( "\n", $excluded ) ) ) : array(
            'International airfare & Sri Lanka Electronic Travel Authorization (ETA Visa)',
            'Hotel accommodation & meals (can be added to your custom quotation upon request)',
            'Attraction entrance tickets & national park safari jeep fees (quoted transparently)',
            'Personal expenses, tips & optional leisure activities on Relaxation Days',
        );
    }

    // Safely Normalize FAQs
    $normalized_faqs = array();
    if ( is_array( $raw_faqs ) and ! empty( $raw_faqs ) ) {
        foreach ( $raw_faqs as $f_item ) {
            if ( is_array( $f_item ) ) {
                $fq = '';
                $fa = '';
                if ( isset( $f_item['question'] ) and ! empty( $f_item['question'] ) ) {
                    $fq = $f_item['question'];
                } elseif ( isset( $f_item['q'] ) and ! empty( $f_item['q'] ) ) {
                    $fq = $f_item['q'];
                } elseif ( isset( $f_item['title'] ) and ! empty( $f_item['title'] ) ) {
                    $fq = $f_item['title'];
                }

                if ( isset( $f_item['answer'] ) and ! empty( $f_item['answer'] ) ) {
                    $fa = $f_item['answer'];
                } elseif ( isset( $f_item['a'] ) and ! empty( $f_item['a'] ) ) {
                    $fa = $f_item['a'];
                } elseif ( isset( $f_item['desc'] ) and ! empty( $f_item['desc'] ) ) {
                    $fa = $f_item['desc'];
                }

                if ( ! empty( $fq ) and ! empty( $fa ) ) {
                    $normalized_faqs[] = array( 'q' => $fq, 'a' => $fa );
                }
            }
        }
    }

    if ( empty( $normalized_faqs ) ) {
        $normalized_faqs = array(
            array(
                'q' => 'Are the 2 Relaxation Days included inside the ' . $duration . '-day duration?',
                'a' => 'Yes! Your ' . $duration . '-day itinerary contains ' . $duration . ' sequential days, two of which are dedicated Relaxation Days with no mandatory touring so you can rest and enjoy your resort at leisure.',
            ),
            array(
                'q' => 'How do "With Guide" and "Without Guide" options work?',
                'a' => 'You can choose "Without Guide" or upgrade to "With Guide" for a dedicated licensed national/chauffeur tour guide throughout your ' . $duration . '-day journey. Selecting "With Guide" automatically calculates the guide fee for all ' . $duration . ' days in USD ($).',
            ),
            array(
                'q' => 'Can AWELANKA Tours customize hotels, vehicles, and entrance tickets for our group?',
                'a' => 'Absolutely. Select your preferred hotel tier (3-Star, 4-Star, 5-Star, or Boutique) and any special requests in the quote form, and our team will send a complete itemized USD quotation.',
            ),
        );
    }

    // Query Published Vehicles from DB (100% Optional - Never forces 18000)
    $vehicles_q = new WP_Query( array(
        'post_type'      => 'sjtours_vehicle',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order date',
        'order'          => 'ASC',
    ) );
    $fleet_options = array();
    if ( $vehicles_q->have_posts() ) {
        while ( $vehicles_q->have_posts() ) {
            $vehicles_q->the_post();
            $vid   = get_the_ID();
            $vname = get_the_title();
            $raw_v = get_post_meta( $vid, '_sjtours_daily_rate_usd', true );
            if ( '' === $raw_v or false === $raw_v ) {
                $raw_v = get_post_meta( $vid, '_sjtours_daily_rate', true );
            }
            $vrate = ( '' !== $raw_v and is_numeric( $raw_v ) and floatval( $raw_v ) > 0 ) ? round( floatval( $raw_v ) ) : 0;
            $vpax  = intval( get_post_meta( $vid, '_sjtours_max_passengers', true ) );
            $fleet_options[] = array(
                'id'   => $vid,
                'name' => $vname,
                'rate' => $vrate,
                'pax'  => $vpax > 0 ? $vpax : 4,
            );
        }
        wp_reset_postdata();
    }

    // Build Tour Photo Gallery from WP Media Library IDs (_sjtours_gallery_ids) + Day Images + Fallback
    $day_fallback_photos = array(
        'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
    );

    $gallery_urls    = array();
    $gallery_ids_str = get_post_meta( $tour_id, '_sjtours_gallery_ids', true );
    if ( ! empty( $gallery_ids_str ) and is_string( $gallery_ids_str ) ) {
        $g_ids = array_filter( array_map( 'intval', explode( ',', $gallery_ids_str ) ) );
        foreach ( $g_ids as $att_id ) {
            $att_url = wp_get_attachment_image_url( $att_id, 'large' );
            if ( ! empty( $att_url ) ) {
                $gallery_urls[] = $att_url;
            }
        }
    }

    if ( empty( $gallery_urls ) ) {
        $saved_g_urls = get_post_meta( $tour_id, '_sjtours_gallery_urls', true );
        if ( is_array( $saved_g_urls ) and ! empty( $saved_g_urls ) ) {
            $gallery_urls = array_values( array_filter( $saved_g_urls ) );
        }
    }

    if ( empty( $gallery_urls ) and is_array( $itinerary ) ) {
        foreach ( $itinerary as $d_item ) {
            if ( ! empty( $d_item['day_image'] ) ) {
                $gallery_urls[] = $d_item['day_image'];
            } elseif ( ! empty( $d_item['image'] ) ) {
                $gallery_urls[] = $d_item['image'];
            }
        }
    }

    if ( empty( $gallery_urls ) ) {
        $gallery_urls = $day_fallback_photos;
    }

    $banner_slider_urls = array_values( array_unique( array_merge( array( $hero_img ), $gallery_urls ) ) );
    ?>

    <!-- ==========================================================================
         1. TRAVELIK SCENIC BREADCRUMB HERO BANNER
         ========================================================================== -->
    <section class="relative py-20 md:py-28 bg-[#081c20] overflow-hidden border-b border-slate-200" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.68) 0%, rgba(8,28,32,0.88) 100%), url('<?php echo esc_url( $hero_img ); ?>'); background-size: cover; background-position: center;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="travelik-tilted-badge">VERIFIED ITINERARY &bull; 2 RELAXATION DAYS</span>
            <h1 class="font-display text-4xl sm:text-6xl md:text-7xl font-bold text-white uppercase tracking-wide mt-1 leading-none">
                <?php echo esc_html( $tour_title ); ?>
            </h1>
            <div class="mt-4 inline-flex flex-wrap items-center justify-center gap-2.5 px-5 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs font-display uppercase tracking-widest text-white">
                <i class="fa-solid fa-house text-[#09b5e2]"></i>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#09b5e2]">Home</a>
                <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
                <a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>" class="hover:text-[#09b5e2]">Tours</a>
                <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
                <span class="text-[#09b5e2]"><?php echo esc_html( $tour_title ); ?></span>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         2. WHITE BACKGROUND TOUR DETAILS LAYOUT
         ========================================================================== -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800 sjt-white-page">
        <div class="max-w-7xl mx-auto">

            <!-- Top Featured Banner Image Slider -->
            <div class="relative h-[340px] sm:h-[440px] md:h-[500px] rounded-3xl overflow-hidden shadow-xl mb-10 border border-slate-200 group">
                <img id="sjt-top-banner-img" src="<?php echo esc_url( $hero_img ); ?>" alt="<?php echo esc_attr( $tour_title ); ?>" class="w-full h-full object-cover transition-all duration-700" />
                <div class="absolute inset-0 bg-gradient-to-t from-[#081c20]/85 via-transparent to-transparent"></div>

                <!-- Route & Quick Badges Overlay at Bottom of Featured Banner -->
                <div class="absolute bottom-6 left-6 right-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="space-y-2 max-w-3xl">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3.5 py-1 rounded-full bg-[#09b5e2] text-white font-display text-xs font-bold uppercase tracking-wider">
                                <i class="fa-regular fa-clock mr-1"></i> <?php echo esc_html( $duration ); ?> Days Total
                            </span>
                            <span class="px-3.5 py-1 rounded-full bg-emerald-500 text-white font-display text-xs font-bold uppercase tracking-wider">
                                <i class="fa-solid fa-spa mr-1"></i> 2 Relaxation Days Included
                            </span>
                            <span class="px-3.5 py-1 rounded-full bg-[#081c20]/90 text-white font-display text-xs font-bold uppercase tracking-wider border border-white/20">
                                <?php if ( $tour_price_usd > 0 ) : ?>
                                    <i class="fa-solid fa-tag mr-1 text-[#09b5e2]"></i> $<?php echo esc_html( number_format( $tour_price_usd ) ); ?> USD / Person
                                <?php else : ?>
                                    <i class="fa-solid fa-tag mr-1 text-[#09b5e2]"></i> Custom Quote (USD)
                                <?php endif; ?>
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-white/95 font-medium">
                            <i class="fa-solid fa-route text-[#09b5e2] mr-1.5"></i> <strong>Route:</strong> <?php echo esc_html( $route ); ?>
                        </p>
                    </div>

                    <!-- < > Banner Image Switcher Buttons -->
                    <div class="flex items-center gap-2.5 shrink-0">
                        <button type="button" id="sjt-banner-prev" class="w-11 h-11 rounded-full bg-[#081c20]/85 hover:bg-[#09b5e2] text-white flex items-center justify-center transition-colors border border-white/20" aria-label="Previous Image">
                            <i class="fa-solid fa-chevron-left text-xs"></i>
                        </button>
                        <button type="button" id="sjt-banner-next" class="w-11 h-11 rounded-full bg-[#081c20]/85 hover:bg-[#09b5e2] text-white flex items-center justify-center transition-colors border border-white/20" aria-label="Next Image">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- 2-Column Content + Sticky Booking Sidebar -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

                <!-- LEFT COLUMN (Cols 1-8) -->
                <div class="lg:col-span-8 space-y-12">

                    <!-- 2.1 OVERVIEW & DESTINATIONS FEATURES -->
                    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-9 shadow-sm space-y-6">
                        <div>
                            <span class="travelik-badge">OVERVIEW</span>
                            <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase leading-none">
                                OVERVIEW &amp; <span class="text-[#09b5e2]">TOP DESTINATIONS</span>
                            </h2>
                        </div>

                        <div class="text-sm sm:text-base text-slate-600 leading-relaxed space-y-4">
                            <?php
                            $content = get_the_content();
                            if ( ! empty( trim( wp_strip_all_tags( $content ) ) ) ) {
                                the_content();
                            } else {
                                echo '<p>Experience the magic of Sri Lanka on our signature <strong class="text-[#081c20]">' . esc_html( $tour_title ) . '</strong> (' . esc_html( $duration ) . ' Days). Crafted specifically for ' . esc_html( strtolower( $best_for ) ) . ', this private chauffeur-driven journey connects ' . esc_html( $route ) . ' at a comfortable, unhurried pace.</p>';
                                echo '<p>Every AWELANKA Tours itinerary includes <strong class="text-[#09b5e2]">2 full Relaxation Days</strong> within your ' . esc_html( $duration ) . '-day schedule—giving you genuine free time to enjoy your resort pool, Ayurvedic spa, or scenic mountain and beach surroundings without mandatory sightseeing.</p>';
                            }
                            ?>
                        </div>

                        <div class="pt-6 border-t border-slate-200">
                            <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-4">DESTINATIONS FEATURES</h3>
                            <ul class="space-y-3 text-sm text-slate-700">
                                <li class="flex items-center gap-3">
                                    <i class="fa-regular fa-circle-check text-[#09b5e2] text-base"></i>
                                    <span>Explaining historical, cultural, and natural significance of every Sri Lankan heritage site</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <i class="fa-regular fa-circle-check text-[#09b5e2] text-base"></i>
                                    <span>Assisting with logistics like hotel check-ins, private air-conditioned transport, and dining</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <i class="fa-regular fa-circle-check text-[#09b5e2] text-base"></i>
                                    <span>Offering safety tips, wildlife safari timing, and local temple etiquette guidance</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <i class="fa-regular fa-circle-check text-[#09b5e2] text-base"></i>
                                    <span>Customizing itineraries and relaxation day experiences around traveler interests</span>
                                </li>
                            </ul>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
                            <div class="h-60 rounded-2xl overflow-hidden shadow-md group">
                                <img src="<?php echo esc_url( $gallery_urls[0] ); ?>" alt="Sri Lanka Scenic View" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                            </div>
                            <div class="h-60 rounded-2xl overflow-hidden shadow-md group">
                                <img src="<?php echo esc_url( isset( $gallery_urls[1] ) ? $gallery_urls[1] : $hero_img ); ?>" alt="Sri Lanka Adventure" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                            </div>
                        </div>
                    </div>

                    <!-- 2.2 SIGNATURE TOUR HIGHLIGHTS -->
                    <div class="bg-[#081c20] text-white rounded-3xl p-6 sm:p-9 shadow-xl">
                        <span class="travelik-badge">HIGHLIGHTS</span>
                        <h2 class="font-display text-3xl sm:text-4xl font-bold text-white uppercase mb-6">
                            SIGNATURE TOUR <span class="text-[#09b5e2]">HIGHLIGHTS</span>
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <?php foreach ( $highlights as $hl ) : ?>
                                <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-[#102a30] border border-white/10 hover:border-[#09b5e2]/50 transition-colors">
                                    <span class="w-8 h-8 rounded-full bg-[#09b5e2]/20 text-[#09b5e2] flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-star"></i>
                                    </span>
                                    <span class="text-xs sm:text-sm font-medium text-white"><?php echo esc_html( $hl ); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 2.3 COLLAPSIBLE DAY-BY-DAY ITINERARY ACCORDION -->
                    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-9 shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 pb-4 border-b border-slate-200">
                            <div>
                                <span class="travelik-badge">ITINERARY ENGINE</span>
                                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase leading-none">
                                    DAY-BY-DAY <span class="text-[#09b5e2]">ITINERARY (<?php echo esc_html( $duration ); ?> DAYS)</span>
                                </h2>
                                <p class="text-xs text-slate-500 mt-1.5">
                                    Click any day below to expand or collapse full route details, sightseeing, and relaxation day options.
                                </p>
                            </div>
                            <button type="button" id="sjt-toggle-all-days" data-expanded="false" class="travelik-btn-cyan px-5 py-2.5 text-xs shrink-0">
                                <i class="fa-solid fa-up-down"></i>
                                <span>EXPAND ALL DAYS</span>
                            </button>
                        </div>

                        <div class="space-y-3.5" id="sjt-itinerary-accordion">
                            <?php
                            if ( is_array( $itinerary ) and ! empty( $itinerary ) ) :
                                foreach ( $itinerary as $d_idx => $day ) :
                                    $day_num   = isset( $day['day'] ) ? intval( $day['day'] ) : ( $d_idx + 1 );
                                    $day_title = ! empty( $day['title'] ) ? $day['title'] : 'Day ' . $day_num . ' Exploration';
                                    $day_loc   = ! empty( $day['location'] ) ? $day['location'] : 'Sri Lanka';
                                    $day_route = ! empty( $day['route'] ) ? $day['route'] : $day_loc;
                                    $day_desc  = ! empty( $day['description'] ) ? $day['description'] : '';
                                    $is_relax  = ! empty( $day['is_relaxation_day'] ) or ! empty( $day['is_relaxation'] ) or stripos( $day_title, 'RELAXATION' ) !== false;
                                    $day_acts  = ! empty( $day['activities'] ) ? $day['activities'] : ( ! empty( $day['sightseeing'] ) ? $day['sightseeing'] : '' );
                                    $day_opt   = ! empty( $day['optional_activities'] ) ? $day['optional_activities'] : ( ! empty( $day['optional'] ) ? $day['optional'] : '' );
                                    $day_hotel = ! empty( $day['hotel_stay'] ) ? $day['hotel_stay'] : ( ! empty( $day['accommodation'] ) ? $day['accommodation'] : 'Selected Hotel / Resort in ' . $day_loc );
                                    $day_meals = ! empty( $day['meal_plan'] ) ? $day['meal_plan'] : ( ! empty( $day['meals'] ) ? $day['meals'] : 'Breakfast Included (B/B or H/B Options)' );

                                    $day_img = '';
                                    if ( ! empty( $day['day_image'] ) ) {
                                        $day_img = $day['day_image'];
                                    } elseif ( ! empty( $day['image'] ) ) {
                                        $day_img = $day['image'];
                                    } else {
                                        $day_img = $day_fallback_photos[ $d_idx % count( $day_fallback_photos ) ];
                                    }

                                    $is_open = ( 0 === $d_idx );
                                    ?>
                                    <div class="sjt-day-item rounded-2xl border <?php echo $is_relax ? 'border-emerald-500/60 bg-emerald-50/40' : 'border-slate-200 bg-slate-50/60'; ?> overflow-hidden transition-all">
                                        <button type="button" class="sjt-day-trigger w-full p-4 sm:p-5 text-left flex items-center justify-between gap-4 hover:bg-slate-100/80 transition-colors focus:outline-none cursor-pointer" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
                                            <div class="flex items-center gap-3 flex-wrap">
                                                <span class="px-3.5 py-1.5 rounded-xl font-display text-sm font-bold uppercase tracking-wider <?php echo $is_relax ? 'bg-emerald-600 text-white' : 'bg-[#081c20] text-white'; ?>">
                                                    DAY <?php echo esc_html( sprintf( '%02d', $day_num ) ); ?>
                                                </span>
                                                <?php if ( $is_relax ) : ?>
                                                    <span class="px-3 py-1 rounded-full bg-emerald-100 border border-emerald-500 text-emerald-800 font-display text-xs font-bold uppercase tracking-wider flex items-center gap-1.5">
                                                        <i class="fa-solid fa-spa text-emerald-600"></i> RELAXATION DAY
                                                    </span>
                                                <?php endif; ?>
                                                <h3 class="font-display text-lg sm:text-xl font-bold text-[#081c20] uppercase tracking-wide">
                                                    <?php echo esc_html( $day_title ); ?>
                                                </h3>
                                            </div>
                                            <div class="flex items-center gap-3 shrink-0">
                                                <span class="hidden sm:inline-flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                                                    <i class="fa-solid fa-location-dot text-[#09b5e2]"></i> <?php echo esc_html( $day_loc ); ?>
                                                </span>
                                                <span class="sjt-day-icon w-8 h-8 rounded-full bg-[#081c20] text-[#09b5e2] flex items-center justify-center text-xs transition-transform duration-300 <?php echo $is_open ? 'rotate-180' : ''; ?>">
                                                    <i class="fa-solid fa-chevron-down"></i>
                                                </span>
                                            </div>
                                        </button>

                                        <div class="sjt-day-content <?php echo $is_open ? '' : 'hidden'; ?> px-4 sm:px-6 pb-6 pt-3 border-t border-slate-200 bg-white">
                                            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start mt-2">
                                                <div class="md:col-span-4">
                                                    <div class="h-44 rounded-xl overflow-hidden border border-slate-200 shadow-sm bg-slate-100">
                                                        <img src="<?php echo esc_url( $day_img ); ?>" alt="<?php echo esc_attr( $day_title ); ?>" class="w-full h-full object-cover" loading="lazy" />
                                                    </div>
                                                </div>
                                                <div class="md:col-span-8 space-y-3">
                                                    <div class="flex flex-wrap gap-2 text-xs">
                                                        <span class="px-3 py-1 rounded-lg bg-slate-100 text-[#081c20] font-semibold">
                                                            <i class="fa-solid fa-location-dot text-[#09b5e2] mr-1"></i> Location: <?php echo esc_html( $day_loc ); ?>
                                                        </span>
                                                        <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700">
                                                            <i class="fa-solid fa-route text-[#09b5e2] mr-1"></i> Route: <?php echo esc_html( $day_route ); ?>
                                                        </span>
                                                    </div>

                                                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                                        <?php echo esc_html( $day_desc ); ?>
                                                    </p>

                                                    <?php if ( $is_relax ) : ?>
                                                        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 space-y-1">
                                                            <strong class="block uppercase font-display tracking-wider text-emerald-700">
                                                                <i class="fa-solid fa-spa mr-1"></i> Genuine Unhurried Relaxation Day
                                                            </strong>
                                                            <p>Free time at your hotel/resort &bull; No mandatory scheduled touring &bull; Optional spa, pool, or gentle local exploration at your own pace.</p>
                                                        </div>
                                                    <?php endif; ?>

                                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1 text-xs">
                                                        <?php if ( ! empty( $day_acts ) ) : ?>
                                                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                                                <strong class="text-[#081c20] uppercase font-display tracking-wider block mb-1">
                                                                    <i class="fa-solid fa-circle-check text-[#09b5e2] mr-1"></i> Highlights &amp; Activities
                                                                </strong>
                                                                <span class="text-slate-600"><?php echo esc_html( is_array( $day_acts ) ? implode( ', ', $day_acts ) : $day_acts ); ?></span>
                                                            </div>
                                                        <?php endif; ?>
                                                        <?php if ( ! empty( $day_opt ) ) : ?>
                                                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                                                <strong class="text-[#081c20] uppercase font-display tracking-wider block mb-1">
                                                                    <i class="fa-solid fa-wand-magic-sparkles text-amber-500 mr-1"></i> Optional Experiences
                                                                </strong>
                                                                <span class="text-slate-600"><?php echo esc_html( is_array( $day_opt ) ? implode( ', ', $day_opt ) : $day_opt ); ?></span>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="flex flex-wrap items-center gap-4 pt-2 text-[11px] text-slate-500">
                                                        <span><i class="fa-solid fa-hotel text-[#09b5e2] mr-1"></i> <strong class="text-[#081c20]">Stay:</strong> <?php echo esc_html( $day_hotel ); ?></span>
                                                        <span><i class="fa-solid fa-utensils text-[#09b5e2] mr-1"></i> <strong class="text-[#081c20]">Meals:</strong> <?php echo esc_html( $day_meals ); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                endforeach;
                            endif;
                            ?>
                        </div>
                    </div>

                    <!-- 2.4 INCLUDED & EXCLUDED SIDE-BY-SIDE -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm border-t-4 border-t-emerald-500">
                            <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-4 flex items-center gap-2">
                                <i class="fa-solid fa-circle-check text-emerald-500"></i> WHAT IS INCLUDED
                            </h3>
                            <ul class="space-y-3 text-xs sm:text-sm text-slate-700">
                                <?php foreach ( $included as $inc ) : ?>
                                    <li class="flex items-start gap-2.5">
                                        <i class="fa-solid fa-check text-emerald-500 mt-1 shrink-0"></i>
                                        <span><?php echo esc_html( $inc ); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm border-t-4 border-t-rose-500">
                            <h3 class="font-display text-2xl font-bold text-[#081c20] uppercase mb-4 flex items-center gap-2">
                                <i class="fa-solid fa-circle-info text-rose-500"></i> WHAT IS EXCLUDED / OPTIONAL
                            </h3>
                            <ul class="space-y-3 text-xs sm:text-sm text-slate-600">
                                <?php foreach ( $excluded as $exc ) : ?>
                                    <li class="flex items-start gap-2.5">
                                        <i class="fa-solid fa-minus text-rose-400 mt-1 shrink-0"></i>
                                        <span><?php echo esc_html( $exc ); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <!-- 2.5 FREQUENTLY ASKED QUESTIONS -->
                    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-9 shadow-sm">
                        <span class="travelik-badge">FAQ</span>
                        <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase mb-6">
                            FREQUENTLY ASKED <span class="text-[#09b5e2]">QUESTIONS</span>
                        </h2>
                        <div class="space-y-4">
                            <?php foreach ( $normalized_faqs as $faq_item ) : ?>
                                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                                    <h4 class="font-display text-lg font-bold text-[#081c20] uppercase tracking-wide flex items-center gap-2.5">
                                        <i class="fa-solid fa-circle-question text-[#09b5e2]"></i>
                                        <span><?php echo esc_html( $faq_item['q'] ); ?></span>
                                    </h4>
                                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed pl-7">
                                        <?php echo esc_html( $faq_item['a'] ); ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 2.6 PHOTO GALLERY GRID -->
                    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-9 shadow-sm">
                        <span class="travelik-badge">GALLERY</span>
                        <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase mb-6">
                            TOUR PHOTO <span class="text-[#09b5e2]">GALLERY</span>
                        </h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            <?php foreach ( $gallery_urls as $gurl ) : ?>
                                <div class="h-44 sm:h-52 rounded-2xl overflow-hidden border border-slate-200 group shadow-sm">
                                    <img src="<?php echo esc_url( $gurl ); ?>" alt="<?php echo esc_attr( $tour_title ); ?> Gallery" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN (Cols 9-12): STICKY USD ($) BOOKING SIDEBAR + WITH GUIDE / WITHOUT GUIDE + PAX CALCULATOR -->
                <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-7">

                    <!-- Tour Booking Widget (100% USD $) -->
                    <div class="bg-[#081c20] text-white border border-[#09b5e2]/40 rounded-3xl p-6 sm:p-7 shadow-2xl">
                        <div class="pb-4 border-b border-white/10 flex items-center justify-between gap-2">
                            <div>
                                <span class="text-[11px] font-display uppercase tracking-widest text-[#09b5e2] block">OFFICIAL USD ($) PRICING</span>
                                <h3 class="font-display text-2xl font-bold text-white uppercase">TOUR BOOKING &amp; QUOTE</h3>
                            </div>
                            <span class="px-3 py-1.5 rounded-xl bg-[#102a30] border border-[#09b5e2]/40 font-display text-xs font-bold text-[#09b5e2] uppercase">
                                USD ($)
                            </span>
                        </div>

                        <div class="mt-5 space-y-4">

                            <!-- 1. TOUR GUIDE OPTION: WITH GUIDE / WITHOUT GUIDE -->
                            <div>
                                <label class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider text-white mb-2">
                                    <i class="fa-solid fa-user-tie text-[#09b5e2]"></i> TOUR GUIDE OPTION (<?php echo esc_html( $duration ); ?> DAYS) *
                                </label>
                                <select id="sjt-tour-guide-select" class="w-full bg-[#102a30] border border-[#09b5e2]/50 rounded-xl px-4 py-3 text-xs sm:text-sm text-white font-bold">
                                    <option value="without_guide" data-rate="0">
                                        Without Guide
                                    </option>
                                    <option value="with_guide" data-rate="<?php echo esc_attr( $guide_daily_rate_usd ); ?>">
                                        <?php
                                        if ( $guide_daily_rate_usd > 0 ) {
                                            echo esc_html( 'With Guide' );
                                        } else {
                                            echo esc_html( 'With Guide (Included / Custom Quote)' );
                                        }
                                        ?>
                                    </option>
                                </select>
                            </div>

                            <!-- 2. Optional Vehicle Select (Automatically hidden if no vehicles are added in WP Admin) -->
                            <?php if ( ! empty( $fleet_options ) ) : ?>
                                <div>
                                    <label class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider text-white mb-2">
                                        <i class="fa-solid fa-car-side text-[#09b5e2]"></i> PRIVATE VEHICLE OPTION (<?php echo esc_html( $duration ); ?> DAYS)
                                    </label>
                                    <select id="sjt-tour-vehicle-select" class="w-full bg-[#102a30] border border-white/20 rounded-xl px-4 py-3 text-xs sm:text-sm text-white font-medium">
                                        <option value="Included / Standard Package Transport" data-rate="0" data-pax="4">
                                            Standard Package Transport / Recommend Best Vehicle
                                        </option>
                                        <?php foreach ( $fleet_options as $veh ) : ?>
                                            <option value="<?php echo esc_attr( $veh['name'] ); ?>" data-rate="<?php echo esc_attr( $veh['rate'] ); ?>" data-pax="<?php echo esc_attr( $veh['pax'] ); ?>">
                                                <?php
                                                if ( $veh['rate'] > 0 ) {
                                                    echo esc_html( $veh['name'] . ' (Up to ' . $veh['pax'] . ' Pax) - $' . number_format( $veh['rate'] ) . ' USD/day' );
                                                } else {
                                                    echo esc_html( $veh['name'] . ' (Up to ' . $veh['pax'] . ' Pax) - Custom Quote' );
                                                }
                                                ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>

                            <!-- Live Estimated USD Price Box (Multiplies by Travellers Pax + Adds Guide Rate × Days!) -->
                            <div class="p-4 rounded-2xl bg-[#102a30] border border-[#09b5e2]/40 space-y-2">
                                <div class="flex items-center justify-between text-xs text-[#7c9ea6]">
                                    <span>Tour Breakdown:</span>
                                    <span id="sjt-calc-formula" class="text-white font-medium text-right">
                                        <?php
                                        if ( $tour_price_usd > 0 ) {
                                            echo '$' . esc_html( number_format( $tour_price_usd ) ) . ' USD &times; 1 Persons';
                                        } else {
                                            echo 'Custom Quote (' . esc_html( $duration ) . ' Days)';
                                        }
                                        ?>
                                    </span>
                                </div>

                                <div class="flex items-center justify-between text-xs text-[#7c9ea6] pt-1 border-t border-white/10">
                                    <span>Tour Guide:</span>
                                    <span id="sjt-calc-guide-line" class="text-amber-300 font-semibold text-right">
                                        Without Guide
                                    </span>
                                </div>

                                <div class="pt-2 border-t border-white/10 flex items-baseline justify-between gap-2">
                                    <span class="font-display text-sm uppercase tracking-wider text-white">ESTIMATED PRICE (USD):</span>
                                    <span id="sjt-calc-total-display" class="font-display text-2xl sm:text-3xl font-bold text-[#09b5e2]">
                                        <?php
                                        if ( $tour_price_usd > 0 ) {
                                            echo '$' . esc_html( number_format( $tour_price_usd * 2 ) ) . ' USD';
                                        } else {
                                            echo 'Custom Quote';
                                        }
                                        ?>
                                    </span>
                                </div>
                                <span id="sjt-calc-note" class="text-[11px] text-emerald-300 flex items-center gap-1.5">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <?php
                                    if ( $tour_price_usd > 0 ) {
                                        echo 'Base Rate: $' . esc_html( number_format( $tour_price_usd ) ) . ' USD/person &bull; Updates with Pax &amp; Guide';
                                    } else {
                                        echo 'Includes 2 Relaxation Days &bull; Updates with Guide Selection';
                                    }
                                    ?>
                                </span>
                            </div>

                            <!-- Native AJAX Booking Form -->
                            <form id="sjt-single-tour-form" class="space-y-3.5 pt-1">
                                <input type="hidden" name="action" value="sjtours_send_custom_form" />
                                <input type="hidden" name="form_source" value="Single Tour Booking Page (USD)" />
                                <input type="hidden" name="tour" value="<?php echo esc_attr( $tour_title ); ?>" />
                                <input type="hidden" name="duration" id="sjt-form-duration" value="<?php echo esc_attr( $duration ); ?>" />
                                <input type="hidden" name="vehicle" id="sjt-form-vehicle" value="Standard Package Transport" />
                                <input type="hidden" name="guide_option" id="sjt-form-guide" value="Without Guide" />
                                <input type="hidden" name="estimated_total" id="sjt-form-est-total" value="" />
                                <input type="hidden" name="sjt_form_ts" value="<?php echo esc_attr( time() ); ?>" />
                                <div style="position:absolute;left:-9999px;top:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                                    <input type="text" name="sjt_hp_website" value="" tabindex="-1" autocomplete="off" />
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] uppercase tracking-wider text-[#09b5e2] font-bold mb-1">Travellers (Pax) *</label>
                                        <select name="pax" id="sjt-tour-pax-select" class="w-full bg-[#102a30] border border-[#09b5e2]/50 rounded-xl px-3 py-2.5 text-xs sm:text-sm text-white font-bold">
                                            <?php for ( $p = 1; $p <= 30; $p++ ) : ?>
                                                <option value="<?php echo esc_attr( $p ); ?>" <?php selected( $p, 1 ); ?>><?php echo esc_html( $p . ( 1 === $p ? ' Person' : ' Persons' ) ); ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] uppercase tracking-wider text-[#7c9ea6] mb-1">Arrival Date</label>
                                        <input type="date" name="travel_date" class="w-full bg-[#102a30] border border-white/15 rounded-xl px-3 py-2.5 text-xs text-white" />
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[11px] uppercase tracking-wider text-[#7c9ea6] mb-1">Full Name *</label>
                                    <input type="text" name="name" required placeholder="Your Full Name" class="w-full bg-[#102a30] border border-white/15 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder-[#7c9ea6]" />
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] uppercase tracking-wider text-[#7c9ea6] mb-1">Email Address *</label>
                                        <input type="email" name="email" required placeholder="you@example.com" class="w-full bg-[#102a30] border border-white/15 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder-[#7c9ea6]" />
                                    </div>
                                    <div>
                                        <label class="block text-[11px] uppercase tracking-wider text-[#7c9ea6] mb-1">WhatsApp / Phone *</label>
                                        <input type="text" name="phone" required placeholder="+44 / +61 / +1..." class="w-full bg-[#102a30] border border-white/15 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder-[#7c9ea6]" />
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[11px] uppercase tracking-wider text-[#7c9ea6] mb-1">Hotel Preference</label>
                                    <select name="hotel_pref" class="w-full bg-[#102a30] border border-white/15 rounded-xl px-3.5 py-2.5 text-xs text-white">
                                        <option value="Include 4-Star Boutique Hotels in Quote">Include 4-Star / Boutique Hotels in Quote</option>
                                        <option value="Include 5-Star Luxury Resorts in Quote">Include 5-Star Luxury Resorts in Quote</option>
                                        <option value="Include 3-Star Comfort Hotels in Quote">Include 3-Star Comfort Hotels in Quote</option>
                                        <option value="Transport Only (Chauffeur + Vehicle)">Transport Only (Chauffeur + Vehicle)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] uppercase tracking-wider text-[#7c9ea6] mb-1">Special Requests / Activities</label>
                                    <textarea name="message" rows="2" placeholder="Any special requirements, child seats, or activity preferences..." class="w-full bg-[#102a30] border border-white/15 rounded-xl px-3.5 py-2 text-xs text-white placeholder-[#7c9ea6]"></textarea>
                                </div>

                                <?php if ( function_exists( 'sjtours_render_antispam_fields' ) ) { sjtours_render_antispam_fields(); } ?>

                                <button type="submit" id="sjt-tour-submit-btn" class="travelik-btn-cyan w-full py-3.5 text-sm shadow-lg">
                                    <span>BOOK NOW / REQUEST QUOTE</span>
                                    <i class="fa-solid fa-arrow-right text-xs"></i>
                                </button>

                                <div id="sjt-tour-form-response" class="hidden p-3.5 rounded-xl text-xs font-medium"></div>
                            </form>

                            <div class="pt-3 border-t border-white/10">
                                <a id="sjt-tour-wa-btn" href="https://wa.me/94778883851?text=<?php echo rawurlencode( 'Hello AWELANKA Tours! I would like to request a USD quote for ' . $tour_title . ' (' . $duration . ' Days).' ); ?>" target="_blank" rel="noopener" class="w-full py-3 px-4 rounded-full bg-emerald-600/20 hover:bg-emerald-600 border border-emerald-500/40 text-emerald-300 hover:text-white font-display text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition-colors">
                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                    <span>WHATSAPP ABOUT THIS TOUR</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Travelik Bottom-Right Promo Poster Card -->
                    <div class="relative rounded-3xl overflow-hidden bg-gradient-to-b from-[#09b5e2] to-[#081c20] p-7 text-white shadow-xl min-h-[340px] flex flex-col justify-between">
                        <img src="https://images.unsplash.com/photo-1527631746610-bca00a040d60?auto=format&fit=crop&w=700&q=80" alt="Explore Sri Lanka" class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-45" />
                        <div class="relative z-10">
                            <span class="font-script text-white text-xl block">Need Some Help?</span>
                            <p class="text-xs text-white/90 mt-1">Call or WhatsApp our 24/7 Sri Lanka travel desk:</p>
                            <a href="tel:+94778883851" class="font-display text-xl font-bold text-white block mt-2"><i class="fa-solid fa-phone mr-1.5"></i> +94 77 888 3851</a>
                        </div>
                        <div class="relative z-10 pt-16">
                            <span class="text-xs uppercase tracking-widest text-[#09b5e2] font-bold block">Explore The Island</span>
                            <h4 class="font-display text-3xl font-bold text-white uppercase leading-none mt-1">TAILOR-MADE SRI LANKA</h4>
                            <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="mt-4 travelik-btn-cyan px-6 py-2.5 text-xs">
                                <span>CUSTOM TOUR BUILDER</span>
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>

                </aside>

            </div>

        </div>
    </section>

    <!-- ELECTRIC CYAN PRE-FOOTER BANNER -->
    <section class="bg-[#09b5e2] py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-white uppercase leading-none">
                BOOK YOUR NEXT ESCAPE<br>WITH AWELANKA TOURS
            </h2>
            <a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#081c20] hover:bg-[#061518] text-white font-display font-bold text-xs sm:text-sm uppercase tracking-wider shadow-xl">
                <span>ALL TOUR PACKAGES</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>
    </section>

    <!-- Top Banner Slider, Accordion, USD Per-Person + Guide Calculator & Native AJAX Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var duration = <?php echo intval( $duration ); ?>;
        var tourPricePerPersonUsd = <?php echo intval( $tour_price_usd ); ?>;
        var guideDailyRateUsd = <?php echo intval( $guide_daily_rate_usd ); ?>;
        var tourTitle = <?php echo wp_json_encode( $tour_title ); ?>;
        var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
        var galleryList = <?php echo wp_json_encode( array_values( $banner_slider_urls ) ); ?>;

        // 0. Top Banner Image Slider (< > Buttons)
        var topBannerImg = document.getElementById('sjt-top-banner-img');
        var prevBtn = document.getElementById('sjt-banner-prev');
        var nextBtn = document.getElementById('sjt-banner-next');
        var curBannerIdx = 0;

        if (topBannerImg && galleryList && galleryList.length > 1) {
            if (prevBtn) {
                prevBtn.addEventListener('click', function() {
                    curBannerIdx = (curBannerIdx - 1 + galleryList.length) % galleryList.length;
                    topBannerImg.src = galleryList[curBannerIdx];
                });
            }
            if (nextBtn) {
                nextBtn.addEventListener('click', function() {
                    curBannerIdx = (curBannerIdx + 1) % galleryList.length;
                    topBannerImg.src = galleryList[curBannerIdx];
                });
            }
        }

        // 1. Collapsible Day-by-Day Itinerary Accordion + Expand/Collapse All
        var triggers = document.querySelectorAll('.sjt-day-trigger');
        var toggleAllBtn = document.getElementById('sjt-toggle-all-days');

        triggers.forEach(function(btn) {
            btn.addEventListener('click', function() {
                var item = btn.closest('.sjt-day-item');
                if (!item) return;
                var content = item.querySelector('.sjt-day-content');
                var icon = item.querySelector('.sjt-day-icon');
                if (!content) return;
                var isOpen = !content.classList.contains('hidden');
                if (isOpen) {
                    content.classList.add('hidden');
                    if (icon) icon.classList.remove('rotate-180');
                    btn.setAttribute('aria-expanded', 'false');
                } else {
                    content.classList.remove('hidden');
                    if (icon) icon.classList.add('rotate-180');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });
        });

        if (toggleAllBtn) {
            toggleAllBtn.addEventListener('click', function() {
                var exp = toggleAllBtn.getAttribute('data-expanded') === 'true';
                var nextState = !exp;
                toggleAllBtn.setAttribute('data-expanded', nextState ? 'true' : 'false');
                toggleAllBtn.innerHTML = nextState
                    ? '<i class="fa-solid fa-up-down"></i><span>COLLAPSE ALL DAYS</span>'
                    : '<i class="fa-solid fa-up-down"></i><span>EXPAND ALL DAYS</span>';
                document.querySelectorAll('.sjt-day-item').forEach(function(item) {
                    var content = item.querySelector('.sjt-day-content');
                    var icon = item.querySelector('.sjt-day-icon');
                    var trig = item.querySelector('.sjt-day-trigger');
                    if (!content) return;
                    if (nextState) {
                        content.classList.remove('hidden');
                        if (icon) icon.classList.add('rotate-180');
                        if (trig) trig.setAttribute('aria-expanded', 'true');
                    } else {
                        content.classList.add('hidden');
                        if (icon) icon.classList.remove('rotate-180');
                        if (trig) trig.setAttribute('aria-expanded', 'false');
                    }
                });
            });
        }

        // 2. Dynamic USD ($) Per-Person (Pax) + With Guide / Without Guide + Optional Vehicle Calculator
        var guideSelect = document.getElementById('sjt-tour-guide-select');
        var vehSelect = document.getElementById('sjt-tour-vehicle-select');
        var paxSelect = document.getElementById('sjt-tour-pax-select');
        var formulaEl = document.getElementById('sjt-calc-formula');
        var guideLineEl = document.getElementById('sjt-calc-guide-line');
        var totalEl = document.getElementById('sjt-calc-total-display');
        var formVehInput = document.getElementById('sjt-form-vehicle');
        var formGuideInput = document.getElementById('sjt-form-guide');
        var formTotalInput = document.getElementById('sjt-form-est-total');
        var waBtn = document.getElementById('sjt-tour-wa-btn');

        function recalcTourPrice() {
            var pax = paxSelect ? parseInt(paxSelect.value, 10) : 2;
            if (isNaN(pax) ? true : (pax < 1)) {
                pax = 1;
            }
            var paxLabel = pax + (pax === 1 ? ' Person' : ' Persons');

            // Guide selection
            var isWithGuide = (guideSelect && guideSelect.value === 'with_guide');
            var guideSubUsd = (isWithGuide && guideDailyRateUsd > 0) ? (guideDailyRateUsd * duration) : 0;
            var guideStatusText = 'Without Guide';
            if (isWithGuide) {
                if (guideDailyRateUsd > 0) {
                    guideStatusText = 'With Guide';
                } else {
                    guideStatusText = 'With Guide (Custom Quote)';
                }
            }

            if (guideLineEl) {
                if (isWithGuide) {
                    guideLineEl.textContent = guideDailyRateUsd > 0
                        ? ('With Guide')
                        : 'With Guide (Requested)';
                } else {
                    guideLineEl.textContent = 'Without Guide';
                }
            }

            // Optional Vehicle selection
            var vName = 'Standard Package Transport';
            var vRateUsd = 0;
            if (vehSelect && vehSelect.options.length > 0) {
                var vOpt = vehSelect.options[vehSelect.selectedIndex];
                if (vOpt) {
                    vName = vOpt.value;
                    var parsedRate = parseFloat(vOpt.getAttribute('data-rate'));
                    vRateUsd = isNaN(parsedRate) ? 0 : Math.round(parsedRate);
                }
            }

            var tourSubUsd = tourPricePerPersonUsd > 0 ? (tourPricePerPersonUsd * pax) : 0;
            var vehSubUsd = vRateUsd > 0 ? (vRateUsd * duration) : 0;
            var combinedUsd = tourSubUsd + vehSubUsd + guideSubUsd;

            var parts = [];
            if (tourSubUsd > 0) {
                parts.push('$' + tourPricePerPersonUsd.toLocaleString() + ' × ' + paxLabel);
            }
            if (vehSubUsd > 0) {
                parts.push('Vehicle $' + vehSubUsd.toLocaleString());
            }
            if (guideSubUsd > 0) {
                parts.push('Guide');
            }

            var formulaStr = parts.length > 0 ? parts.join(' + ') : (duration + ' Days • ' + paxLabel);
            var displayStr = '';

            if (tourSubUsd > 0) {
                displayStr = '$' + combinedUsd.toLocaleString() + ' USD';
            } else if (combinedUsd > 0) {
                displayStr = '$' + combinedUsd.toLocaleString() + ' USD + Custom Tour Quote';
            } else {
                displayStr = 'Custom Quote';
            }

            if (formulaEl) {
                formulaEl.textContent = formulaStr;
            }
            if (totalEl) {
                totalEl.textContent = displayStr;
            }
            if (formVehInput) {
                formVehInput.value = vName;
            }
            if (formGuideInput) {
                formGuideInput.value = guideStatusText;
            }
            if (formTotalInput) {
                formTotalInput.value = displayStr + ' [' + formulaStr + ', ' + guideStatusText + ']';
            }

            if (waBtn) {
                var msg = 'Hello AWELANKA Tours! I would like to book / request a quote for ' + tourTitle + ' (' + duration + ' Days, ' + paxLabel + ', ' + (isWithGuide ? 'With Guide' : 'Without Guide') + ') with ' + vName + ' (Estimated Price: ' + displayStr + ').';
                waBtn.setAttribute('href', 'https://wa.me/94778883851?text=' + encodeURIComponent(msg));
            }
        }

        if (guideSelect) guideSelect.addEventListener('change', recalcTourPrice);
        if (vehSelect) vehSelect.addEventListener('change', recalcTourPrice);
        if (paxSelect) paxSelect.addEventListener('change', recalcTourPrice);
        recalcTourPrice();

        // 3. Native AJAX Form Submit
        var form = document.getElementById('sjt-single-tour-form');
        var submitBtn = document.getElementById('sjt-tour-submit-btn');
        var respBox = document.getElementById('sjt-tour-form-response');

        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                recalcTourPrice();
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>SENDING INQUIRY...</span>';

                var fd = new FormData(form);
                fetch(ajaxUrl, {
                    method: 'POST',
                    body: fd
                })
                .then(function(r) { return r.json(); })
                .then(function(res) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<span>BOOK NOW / REQUEST QUOTE</span><i class="fa-solid fa-arrow-right text-xs"></i>';
                    if (respBox) {
                        respBox.classList.remove('hidden', 'bg-rose-500/20', 'text-rose-200', 'bg-emerald-500/20', 'text-emerald-200');
                        if (res.success) {
                            respBox.classList.add('bg-emerald-500/20', 'text-emerald-200', 'border', 'border-emerald-400/40');
                            respBox.textContent = res.data.message;
                            form.reset();
                            recalcTourPrice();
                        } else {
                            respBox.classList.add('bg-rose-500/20', 'text-rose-200', 'border', 'border-rose-400/40');
                            respBox.textContent = (res.data && res.data.message) ? res.data.message : 'Could not send inquiry. Please try again.';
                        }
                    }
                })
                .catch(function() {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<span>BOOK NOW / REQUEST QUOTE</span><i class="fa-solid fa-arrow-right text-xs"></i>';
                });
            });
        }
    });
    </script>

<?php
endwhile;
get_footer();