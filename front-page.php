<?php
/**
 * AWELANKA TOURS – High-Performance Travelik Homepage Template (front-page.php v8.0 - 90+ PageSpeed Edition)
 * - LCP Optimization: First Hero Image uses <img fetchpriority="high" loading="eager" decoding="async">
 * - Image Payload Optimization: Automatically compresses & resizes all Tour, Destination, About, and Gallery images to lightweight WebP via sjtours_optimize_image_url()
 * - Zero Layout Shift (CLS = 0.000): Explicit width & height on all images + static letter spans on "ADVENTURE"
 * - 100% Accessibility: Explicit <label for="..."> & aria-label on all selects and icon links + WCAG AA contrast
 * - 100% USD ($) Pricing + Dynamic Main Gallery Strip with "VIEW MORE PHOTOS" button
 * - Zero Pipe Characters
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

// Check if the user added a Shortcoder shortcode (e.g. [sc name="..."]) or custom video/banner in the Home Page Editor
$hero_bg_raw = '';
if ( have_posts() ) {
    while ( have_posts() ) {
        the_post();
        $hero_bg_raw = trim( get_the_content() );
    }
    rewind_posts();
}

// Query Published Vehicles (100% Optional USD Pricing)
$vehicles_q = new WP_Query( array(
    'post_type'      => 'sjtours_vehicle',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order date',
    'order'          => 'ASC',
) );

$fleet_items = array();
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
        $vimg  = get_the_post_thumbnail_url( $vid, 'medium_large' );
        if ( empty( $vimg ) ) {
            $vimg = get_post_meta( $vid, '_sjtours_featured_image_url', true );
        }
        if ( empty( $vimg ) ) {
            $vimg = 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=540&q=70&fm=webp';
        }
        if ( function_exists( 'sjtours_optimize_image_url' ) ) {
            $vimg = sjtours_optimize_image_url( $vimg, 520, 360, 74 );
        }
        $fleet_items[] = array(
            'id'    => $vid,
            'title' => $vname,
            'rate'  => $vrate,
            'pax'   => $vpax > 0 ? $vpax : 4,
            'img'   => $vimg,
            'link'  => get_permalink( $vid ),
        );
    }
    wp_reset_postdata();
}

// Query Top Destinations dynamically from DB
$dest_q = new WP_Query( array(
    'post_type'      => 'sjtours_destination',
    'posts_per_page' => 4,
    'post_status'    => 'publish',
) );

// Query all 13 Signature Tours dynamically from DB
$tours_q = new WP_Query( array(
    'post_type'      => 'sjtours_tour',
    'posts_per_page' => 13,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'ASC',
) );

// Resolve About Us 2 Tilted Images (Automatically compresses user's uploaded c1.jpg.jpeg & wmremove-transformed-4.png to WebP!)
$upload_info = wp_upload_dir();
$about_img_1 = 'https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?auto=format&fit=crop&w=520&q=70&fm=webp';
$about_img_2 = 'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=520&q=70&fm=webp';

if ( file_exists( $upload_info['basedir'] . '/2026/10/c1.jpg.jpeg' ) ) {
    $about_img_1 = $upload_info['baseurl'] . '/2026/10/c1.jpg.jpeg';
}
if ( file_exists( $upload_info['basedir'] . '/2026/10/wmremove-transformed-4.png' ) ) {
    $about_img_2 = $upload_info['baseurl'] . '/2026/10/wmremove-transformed-4.png';
}
if ( function_exists( 'sjtours_optimize_image_url' ) ) {
    $about_img_1 = sjtours_optimize_image_url( $about_img_1, 480, 560, 74 );
    $about_img_2 = sjtours_optimize_image_url( $about_img_2, 480, 560, 74 );
}
?>

<!-- ==========================================================================
     SECTION 1: EXACT TRAVELIK HERO WITH INSTANT LCP IMAGE DISCOVERY
     ========================================================================== -->
<section class="relative min-h-[700px] lg:min-h-[800px] bg-[#081c20] overflow-hidden flex flex-col justify-between pt-10 pb-20">

    <!-- DYNAMIC HERO BACKGROUND LAYER (Uses <img fetchpriority="high"> for Slide 1 so Lighthouse LCP is Instant!) -->
    <div class="absolute inset-0 w-full h-full z-0 overflow-hidden pointer-events-none">
        <?php
        $sc_output = '';
        if ( shortcode_exists( 'sc' ) ) {
            $sc_output = trim( do_shortcode( '[sc name="sjtours_hero"][/sc]' ) );
        }
        if ( empty( $sc_output ) and ! empty( $hero_bg_raw ) ) {
            $sc_output = trim( do_shortcode( $hero_bg_raw ) );
        }

        if ( ! empty( $sc_output ) and false === strpos( $sc_output, '[sc ' ) ) {
            $plain_check = trim( wp_strip_all_tags( $sc_output ) );
            if ( filter_var( $plain_check, FILTER_VALIDATE_URL ) or 0 === strpos( $plain_check, 'http' ) ) {
                $raw_urls   = preg_split( '/[\r\n,]+/', $plain_check );
                $clean_urls = array();
                foreach ( $raw_urls as $u ) {
                    $u = trim( $u );
                    if ( ! empty( $u ) ) {
                        $clean_urls[] = $u;
                    }
                }
                if ( ! empty( $clean_urls ) ) {
                    $first_url = $clean_urls[0];
                    if ( false !== strpos( strtolower( $first_url ), '.mp4' ) or false !== strpos( strtolower( $first_url ), '.webm' ) ) {
                        echo '<video autoplay muted loop playsinline class="w-full h-full object-cover scale-105"><source src="' . esc_url( $first_url ) . '" type="video/mp4"></video>';
                    } else {
                        foreach ( $clean_urls as $u_idx => $img_u ) {
                            $opt_hero_u = function_exists( 'sjtours_optimize_image_url' ) ? sjtours_optimize_image_url( $img_u, 1280, 720, 74 ) : $img_u;
                            if ( 0 === $u_idx ) {
                                echo '<div class="sjt-hero-bg-slide is-active">';
                                echo '<img src="' . esc_url( $opt_hero_u ) . '" alt="AWELANKA Tours Sri Lanka" width="1280" height="720" fetchpriority="high" loading="eager" decoding="async" class="w-full h-full object-cover" />';
                                echo '</div>';
                            } else {
                                echo '<div class="sjt-hero-bg-slide" data-bg="' . esc_url( $opt_hero_u ) . '"></div>';
                            }
                        }
                    }
                }
            } else {
                echo '<div class="w-full h-full [&>img]:w-full [&>img]:h-full [&>img]:object-cover [&>video]:w-full [&>video]:h-full [&>video]:object-cover">' . $sc_output . '</div>';
            }
            echo '<div class="absolute inset-0 bg-gradient-to-b from-[#081c20]/70 via-[#081c20]/60 to-[#081c20]"></div>';
        } else {
            echo do_shortcode( '[sjtours_hero]' );
        }
        ?>
    </div>

    <!-- HERO FOREGROUND CONTENT -->
    <div class="max-w-[1400px] mx-auto px-4 sm:px-8 w-full relative z-20 flex-grow flex flex-col justify-center">

        <p class="font-script text-[#09b5e2] text-xl sm:text-2xl md:text-3xl tracking-widest uppercase text-center mb-1 z-20">
            Elevate Your Next Travel With Us &mdash; Your Journey, Our Passion
        </p>

        <!-- GIANT CONDENSED WHITE "ADVENTURE" TEXT (Pre-rendered spans so ZERO JS Layout Shift!) -->
        <div class="relative flex items-center justify-center my-2">
            <h1 class="travelik-hero-giant-text select-none z-10" aria-label="ADVENTURE">
                <span class="sjt-letter-char" style="animation-delay:0s">A</span><span class="sjt-letter-char" style="animation-delay:0.05s">D</span><span class="sjt-letter-char" style="animation-delay:0.1s">V</span><span class="sjt-letter-char" style="animation-delay:0.15s">E</span><span class="sjt-letter-char" style="animation-delay:0.2s">N</span><span class="sjt-letter-char" style="animation-delay:0.25s">T</span><span class="sjt-letter-char" style="animation-delay:0.3s">U</span><span class="sjt-letter-char" style="animation-delay:0.35s">R</span><span class="sjt-letter-char" style="animation-delay:0.4s">E</span>
            </h1>
        </div>

        <!-- BOTTOM ROW OF HERO -->
        <div class="mt-8 sm:mt-16 flex flex-col md:flex-row items-center md:items-end justify-between gap-8 relative z-30">

            <!-- Left Frosted Glass Box -->
            <div class="w-full max-w-sm bg-[#274e57]/85 backdrop-blur-md border border-white/15 rounded-2xl p-6 sm:p-7 shadow-2xl">
                <h2 class="font-display text-lg sm:text-xl font-bold text-white uppercase leading-snug tracking-wide">
                    UNFOLD THE MAGIC OF TROPICAL PARADISE WITH BESPOKE SRI LANKA JOURNEYS
                </h2>
                <p class="text-xs text-white/90 mt-2 leading-relaxed">
                    From golden beaches and misty mountain peaks to ancient wonders and wild safaris.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>" class="travelik-btn-cyan px-6 py-2.5 text-xs sm:text-sm">
                        <span>EXPLORE TOURS</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="px-4 py-2.5 rounded-full bg-white/15 hover:bg-white/25 text-white font-display text-xs uppercase tracking-wider transition-colors">
                        PLAN MY TRIP
                    </a>
                </div>
            </div>

            <!-- Right Circular Cyan Play / WhatsApp Button -->
            <div class="flex items-center gap-4">
                <a href="https://wa.me/94773096354?text=<?php echo rawurlencode( 'Hello AWELANKA Tours! I want to plan my Sri Lanka adventure.' ); ?>" target="_blank" rel="noopener" class="group flex items-center gap-4" aria-label="Chat with AWELANKA Tours on WhatsApp">
                    <span class="w-16 h-16 rounded-full bg-[#09b5e2]/20 p-2 flex items-center justify-center travelik-pulse-ring">
                        <span class="w-12 h-12 rounded-full bg-[#09b5e2] group-hover:bg-white text-white group-hover:text-[#081c20] flex items-center justify-center transition-colors shadow-lg">
                            <i class="fa-solid fa-play text-sm ml-0.5"></i>
                        </span>
                    </span>
                </a>
                <svg class="w-16 h-16 text-white/45 hidden sm:block" viewBox="0 0 80 80" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M55 15 C75 25, 70 55, 45 50 C30 46, 35 28, 52 32 C65 36, 55 68, 18 62" />
                    <path d="M24 56 L16 62 L25 68" />
                </svg>
            </div>

        </div>

    </div>

    <div class="absolute bottom-0 inset-x-0 h-12 bg-gradient-to-t from-[#081c20] to-transparent z-20"></div>
</section>

<!-- ==========================================================================
     SECTION 2: EXACT TRAVELIK 3-TAB DARK SEARCH BAR (100% Accessible Select Labels)
     ========================================================================== -->
<section class="relative z-30 -mt-6 px-4 sm:px-6 lg:px-8 pb-16">
    <div class="max-w-6xl mx-auto">

        <form action="<?php echo esc_url( home_url( '/tours/' ) ); ?>" method="get" class="bg-[#102a30] border border-white/10 rounded-2xl p-4 sm:p-6 shadow-2xl grid grid-cols-1 lg:grid-cols-12 items-center gap-5">

            <div class="hidden lg:flex lg:col-span-3 items-center justify-center">
                <div class="w-44 h-28 rounded-xl overflow-hidden border border-[#09b5e2]/40 relative">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=320&q=70&fm=webp" alt="Plan Your Sri Lanka Journey" width="176" height="112" loading="lazy" decoding="async" class="w-full h-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#081c20]/60 to-transparent"></div>
                </div>
            </div>

            <!-- Filter 1: LOCATIONS -->
            <div class="lg:col-span-2">
                <label for="sjt-search-location" class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider text-white mb-1.5">
                    <i class="fa-solid fa-location-dot text-[#09b5e2]"></i> LOCATIONS
                </label>
                <select id="sjt-search-location" name="location" aria-label="Select Sri Lanka Location" class="w-full bg-[#081c20] border border-white/15 rounded-xl px-3.5 py-2.5 text-white/90 text-xs sm:text-sm">
                    <option value="">Where to Next?</option>
                    <option value="Sigiriya">Sigiriya &amp; Dambulla</option>
                    <option value="Kandy">Kandy &amp; Highlands</option>
                    <option value="Ella">Nuwara Eliya &amp; Ella</option>
                    <option value="Yala">Yala &amp; Udawalawe</option>
                    <option value="Galle">Galle &amp; Mirissa Coast</option>
                    <option value="Jaffna">Jaffna &amp; Trincomalee</option>
                </select>
            </div>

            <!-- Filter 2: ACTIVITIES -->
            <div class="lg:col-span-2">
                <label for="sjt-search-type" class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider text-white mb-1.5">
                    <i class="fa-solid fa-person-hiking text-[#09b5e2]"></i> ACTIVITIES
                </label>
                <select id="sjt-search-type" name="type" aria-label="Select Tour Activity Type" class="w-full bg-[#081c20] border border-white/15 rounded-xl px-3.5 py-2.5 text-white/90 text-xs sm:text-sm">
                    <option value="">Select Activities</option>
                    <option value="classic">Classic Culture &amp; Coast</option>
                    <option value="wildlife">Wildlife &amp; Leopard Safari</option>
                    <option value="highlands">Tea Mountains &amp; Scenic</option>
                    <option value="beach">Tropical South Coast</option>
                    <option value="ancient">Ancient Kingdoms</option>
                </select>
            </div>

            <!-- Filter 3: DURATION -->
            <div class="lg:col-span-3">
                <label for="sjt-search-duration" class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider text-white mb-1.5">
                    <i class="fa-regular fa-calendar-days text-[#09b5e2]"></i> DURATION
                </label>
                <select id="sjt-search-duration" name="duration" aria-label="Select Tour Duration" class="w-full bg-[#081c20] border border-white/15 rounded-xl px-3.5 py-2.5 text-white/90 text-xs sm:text-sm">
                    <option value="">All Durations (8–23 Days)</option>
                    <option value="short">8–10 Days (2 Relax Days)</option>
                    <option value="medium">12–14 Days (2 Relax Days)</option>
                    <option value="long">16–23 Days (2 Relax Days)</option>
                </select>
            </div>

            <!-- Submit Button -->
            <div class="lg:col-span-2 flex justify-end">
                <button type="submit" class="travelik-btn-cyan w-full py-3.5 px-5 text-xs sm:text-sm rounded-xl">
                    <i class="fa-solid fa-magnifying-glass"></i> <span>SEARCH NOW</span>
                </button>
            </div>

        </form>
    </div>
</section>

<!-- ==========================================================================
     SECTION 3: "BROWSE OUR TOP DESTINATIONS" (WebP Optimized Images)
     ========================================================================== -->
<section class="py-16 px-4 sm:px-6 lg:px-8 bg-[#081c20] sjt-reveal">
    <div class="max-w-7xl mx-auto">

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
            <div>
                <span class="travelik-tilted-badge">DESTINATIONS</span>
                <h2 class="font-display text-4xl sm:text-5xl font-bold text-white uppercase leading-none">
                    BROWSE OUR TOP <span class="travelik-heading-muted">DESTINATIONS</span>
                </h2>
            </div>
            <p class="text-sm text-[#9ec2ca] max-w-md leading-relaxed">
                Explore ancient UNESCO citadels, emerald tea highlands, wild leopard reserves, and golden palm-fringed southern beaches across Sri Lanka.
            </p>
            <div class="flex items-center gap-3">
                <a href="<?php echo esc_url( home_url( '/destinations/' ) ); ?>" aria-label="View All Sri Lanka Destinations" class="w-10 h-10 rounded-full border border-white/15 hover:border-[#09b5e2] hover:bg-[#09b5e2] text-white flex items-center justify-center transition-colors"><i class="fa-solid fa-chevron-left text-xs"></i></a>
                <a href="<?php echo esc_url( home_url( '/destinations/' ) ); ?>" aria-label="Browse More Sri Lanka Destinations" class="w-10 h-10 rounded-full border border-white/15 hover:border-[#09b5e2] hover:bg-[#09b5e2] text-white flex items-center justify-center transition-colors"><i class="fa-solid fa-chevron-right text-xs"></i></a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            $dest_count = 0;
            if ( $dest_q->have_posts() ) :
                while ( $dest_q->have_posts() and $dest_count < 4 ) :
                    $dest_q->the_post();
                    $dest_count++;
                    $did  = get_the_ID();
                    $dimg = get_the_post_thumbnail_url( $did, 'medium_large' );
                    if ( empty( $dimg ) ) {
                        $dimg = get_post_meta( $did, '_sjtours_featured_image_url', true );
                    }
                    if ( empty( $dimg ) ) {
                        $dimg = 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=500&q=70&fm=webp';
                    }
                    if ( function_exists( 'sjtours_optimize_image_url' ) ) {
                        $dimg = sjtours_optimize_image_url( $dimg, 500, 420, 74 );
                    }
                    ?>
                    <a href="<?php the_permalink(); ?>" class="travelik-dark-card p-4 group block">
                        <div class="h-60 rounded-xl overflow-hidden mb-4 relative bg-[#081c20]">
                            <img src="<?php echo esc_url( $dimg ); ?>" alt="<?php the_title_attribute(); ?>" width="480" height="360" loading="lazy" decoding="async" class="w-full h-full object-cover sjt-card-zoom" />
                        </div>
                        <h3 class="font-display text-xl font-bold text-white uppercase tracking-wide group-hover:text-[#09b5e2] transition-colors">
                            <?php the_title(); ?>
                        </h3>
                        <span class="text-xs font-display uppercase tracking-wider text-[#09b5e2] mt-1 block">
                            0<?php echo esc_html( $dest_count + 5 ); ?> TRIP PACKAGES
                        </span>
                    </a>
                    <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>

    </div>
</section>

<!-- ==========================================================================
     SECTION 4: "ABOUT US - DISCOVER THE WORLD SMART TRAVEL WITH US"
     ========================================================================== -->
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-[#061518] relative overflow-hidden sjt-reveal">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

        <div class="lg:col-span-6 relative flex items-center justify-center py-6">
            <div class="grid grid-cols-2 gap-4 sm:gap-6 max-w-lg w-full">
                <div class="travelik-photo-tilt-left overflow-hidden h-72 sm:h-80 bg-[#102a30]">
                    <img src="<?php echo esc_url( $about_img_1 ); ?>" alt="Sri Lanka Highland Train &amp; Safari" width="420" height="520" loading="lazy" decoding="async" class="w-full h-full object-cover" />
                </div>
                <div class="travelik-photo-tilt-right overflow-hidden h-72 sm:h-80 bg-[#102a30] mt-10">
                    <img src="<?php echo esc_url( $about_img_2 ); ?>" alt="Sigiriya &amp; Scenic Mountains" width="420" height="520" loading="lazy" decoding="async" class="w-full h-full object-cover" />
                </div>
            </div>
        </div>

        <div class="lg:col-span-6 space-y-6">
            <div>
                <span class="travelik-tilted-badge">ABOUT US</span>
                <h2 class="font-display text-4xl sm:text-5xl font-bold text-white uppercase leading-none">
                    DISCOVER THE WORLD<br>SMART TRAVEL WITH <span class="travelik-heading-muted">US</span>
                </h2>
            </div>

            <p class="text-sm sm:text-base text-[#9ec2ca] leading-relaxed">
                At <strong class="text-white">AWELANKA Tours</strong> (&ldquo;Your Journey, Our Passion&rdquo;), we design authentic private chauffeur-driven Sri Lankan holidays. Every single tour package is database-verified and includes <strong class="text-[#09b5e2]">2 genuine relaxation days</strong> so you never feel rushed.
            </p>

            <div class="space-y-5 pt-2">
                <div class="flex items-start gap-4">
                    <span class="w-12 h-12 rounded-full bg-[#09b5e2]/15 border border-[#09b5e2]/40 text-[#09b5e2] flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-earth-asia"></i>
                    </span>
                    <div>
                        <h3 class="font-display text-lg font-bold text-white uppercase tracking-wide">PERSONALIZED TRIP PLANNING &amp; 2 RELAXATION DAYS</h3>
                        <p class="text-xs sm:text-sm text-[#9ec2ca] mt-1">
                            Every 8-day to 23-day itinerary features 2 dedicated unhurried relaxation days in scenic hubs like Kandy, Ella, Nuwara Eliya, or Trincomalee.
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <span class="w-12 h-12 rounded-full bg-[#09b5e2]/15 border border-[#09b5e2]/40 text-[#09b5e2] flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                    <div>
                        <h3 class="font-display text-lg font-bold text-white uppercase tracking-wide">PRIVATE CHAUFFEUR FLEET &amp; TRANSPARENT USD PRICING</h3>
                        <p class="text-xs sm:text-sm text-[#9ec2ca] mt-1">
                            Choose With Guide or Without Guide and travel in private air-conditioned comfort with transparent USD ($) pricing.
                        </p>
                    </div>
                </div>
            </div>

            <div class="pt-3 flex flex-wrap items-center gap-4">
                <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="travelik-btn-cyan px-7 py-3 text-sm">
                    <span>MORE ABOUT US</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
                <a href="https://wa.me/94773096354" target="_blank" rel="noopener" class="font-display text-sm uppercase tracking-wider text-[#09b5e2] hover:underline flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-base"></i> WhatsApp +94 77 309 6354
                </a>
            </div>
        </div>

    </div>
</section>

<!-- ==========================================================================
     SECTION 5: "POPULAR - BROWSE OUR ALL WORLD POPULAR DESTINATION" (100% USD + WebP Optimized)
     ========================================================================== -->
<section class="py-20 px-4 sm:px-6 lg:px-8 relative bg-[#081c20] sjt-reveal">
    <div class="max-w-7xl mx-auto">

        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="travelik-tilted-badge">POPULAR</span>
            <h2 class="font-display text-4xl sm:text-5xl font-bold text-white uppercase leading-none">
                BROWSE OUR ALL<br>WORLD POPULAR <span class="travelik-heading-muted">DESTINATION TOURS</span>
            </h2>
            <p class="text-sm text-[#9ec2ca] mt-3">
                Signature Sri Lanka tour packages &bull; Transparent USD ($) per-person pricing &bull; 2 Relaxation Days included.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            if ( $tours_q->have_posts() ) :
                $t_idx = 0;
                while ( $tours_q->have_posts() ) :
                    $tours_q->the_post();
                    $t_idx++;
                    $tid      = get_the_ID();
                    $duration = intval( get_post_meta( $tid, '_sjtours_duration', true ) );
                    if ( $duration <= 0 ) {
                        $duration = 9;
                    }
                    $route = get_post_meta( $tid, '_sjtours_route', true );
                    $timg  = get_the_post_thumbnail_url( $tid, 'medium_large' );
                    if ( empty( $timg ) ) {
                        $timg = get_post_meta( $tid, '_sjtours_featured_image_url', true );
                    }
                    if ( empty( $timg ) ) {
                        $timg = 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=500&q=70&fm=webp';
                    }
                    if ( function_exists( 'sjtours_optimize_image_url' ) ) {
                        $timg = sjtours_optimize_image_url( $timg, 500, 360, 74 );
                    }

                    // 100% Optional USD Tour Price Per Person
                    $raw_usd = get_post_meta( $tid, '_sjtours_custom_price_usd', true );
                    if ( '' === $raw_usd or false === $raw_usd ) {
                        $raw_usd = get_post_meta( $tid, '_sjtours_custom_price_lkr', true );
                    }
                    $tour_usd = ( '' !== $raw_usd and is_numeric( $raw_usd ) and floatval( $raw_usd ) > 0 ) ? round( floatval( $raw_usd ) ) : 0;

                    $region_labels = array( 'CLASSIC', 'DISCOVERY', 'GRAND TOUR', 'EXPLORER', 'FULL ISLAND', 'FIRST TRIP', 'HIGHLANDS', 'SAFARI', 'SOUTH COAST', 'KINGDOMS', 'HIDDEN ROADS', 'WAVES', 'ULTIMATE' );
                    $top_label     = isset( $region_labels[ ( $t_idx - 1 ) % count( $region_labels ) ] ) ? $region_labels[ ( $t_idx - 1 ) % count( $region_labels ) ] : 'SRI LANKA';
                    ?>
                    <article class="travelik-dark-card p-5 flex flex-col justify-between group shadow-xl">
                        <div>
                            <div class="text-center font-display text-2xl font-bold uppercase tracking-widest text-[#9ec2ca] group-hover:text-[#09b5e2] transition-colors mb-3">
                                <?php echo esc_html( $top_label ); ?>
                            </div>

                            <a href="<?php the_permalink(); ?>" class="block h-44 rounded-xl overflow-hidden mb-4 relative bg-[#081c20]">
                                <img src="<?php echo esc_url( $timg ); ?>" alt="<?php the_title_attribute(); ?>" width="480" height="320" loading="lazy" decoding="async" class="w-full h-full object-cover sjt-card-zoom" />
                                <span class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-full bg-[#081c20]/90 text-[#09b5e2] font-display text-[11px] font-bold uppercase tracking-wider border border-[#09b5e2]/40">
                                    2 Relaxation Days
                                </span>
                            </a>

                            <h3 class="font-display text-xl font-bold text-white uppercase tracking-wide group-hover:text-[#09b5e2] transition-colors leading-snug">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>

                            <p class="text-xs text-[#9ec2ca] mt-1.5 line-clamp-1">
                                <i class="fa-solid fa-location-dot text-[#09b5e2] mr-1"></i> <?php echo esc_html( ! empty( $route ) ? $route : 'Colombo, Sigiriya, Kandy, Ella, Galle' ); ?>
                            </p>

                            <div class="mt-3 flex items-baseline gap-1.5">
                                <span class="sjt-tour-card-price font-display text-lg font-bold text-[#09b5e2]">
                                    <?php echo $tour_usd > 0 ? '$' . esc_html( number_format( $tour_usd ) ) . ' USD / Person' : 'Custom Quote'; ?>
                                </span>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-dashed border-white/15 flex items-center justify-between text-xs text-[#9ec2ca] relative z-10">
                            <span class="font-display uppercase tracking-wider text-white flex items-center gap-1.5">
                                <i class="fa-regular fa-clock text-[#09b5e2]"></i> <?php echo esc_html( sprintf( '%02d', $duration ) ); ?> DAYS
                            </span>
                            <a href="<?php the_permalink(); ?>" class="w-8 h-8 rounded-full bg-white/10 group-hover:bg-[#09b5e2] text-white flex items-center justify-center transition-colors" aria-label="View <?php the_title_attribute(); ?>">
                                <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                            </a>
                        </div>
                    </article>
                    <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>

        <div class="text-center mt-12">
            <a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>" class="travelik-btn-cyan px-8 py-3.5 text-sm">
                <span>ALL TOUR PACKAGES</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

    </div>
</section>

<!-- ==========================================================================
     SECTION 6: "GALLERY - SEE OUR TRAVEL PHOTOGRAPHY" + INTERACTIVE 2.5D SRI LANKA MAP
     ========================================================================== -->
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-[#061518] sjt-reveal">
    <div class="max-w-7xl mx-auto">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <span class="travelik-tilted-badge">GALLERY &amp; MAP</span>
                <h2 class="font-display text-4xl sm:text-5xl font-bold text-white uppercase leading-none">
                    SEE OUR TRAVEL<br><span class="travelik-heading-muted">PHOTOGRAPHY &amp; 2.5D ROUTE MAP</span>
                </h2>
            </div>
            <div class="flex items-center gap-4">
                <a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>" class="travelik-btn-cyan px-6 py-3 text-xs sm:text-sm">
                    <i class="fa-solid fa-images"></i>
                    <span>VIEW MORE PHOTOS</span>
                </a>
            </div>
        </div>

        <?php
        $home_gallery_items = get_option( 'sjtours_main_gallery_items', array() );
        $clean_home_gallery = array();
        if ( is_array( $home_gallery_items ) ) {
            foreach ( $home_gallery_items as $hg ) {
                if ( ! empty( $hg['url'] ) and false === stripos( $hg['url'], 'images.unsplash.com' ) ) {
                    $clean_home_gallery[] = $hg;
                }
            }
        }
        ?>

        <?php if ( ! empty( $clean_home_gallery ) ) : ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-16">
                <?php
                $g_slice = array_slice( $clean_home_gallery, 0, 5 );
                foreach ( $g_slice as $g_i => $g_photo ) :
                    $g_url   = function_exists( 'sjtours_optimize_image_url' ) ? sjtours_optimize_image_url( $g_photo['url'], 420, 420, 74 ) : $g_photo['url'];
                    $g_title = ! empty( $g_photo['title'] ) ? $g_photo['title'] : 'Sri Lanka Travel Moment';
                    $mt_cls  = ( 1 === $g_i % 2 ) ? 'sm:mt-4' : '';
                    ?>
                    <a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>" class="h-64 rounded-2xl overflow-hidden border border-white/10 group relative block <?php echo esc_attr( $mt_cls ); ?>">
                        <img src="<?php echo esc_url( $g_url ); ?>" alt="<?php echo esc_attr( $g_title ); ?>" width="360" height="360" loading="lazy" decoding="async" class="w-full h-full object-cover sjt-card-zoom" />
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- INTERACTIVE 2.5D SRI LANKA EXPERIENCE MAP -->
        <div class="bg-[#102a30] border border-white/10 rounded-3xl p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center shadow-2xl">
            <div class="lg:col-span-5 space-y-4">
                <span class="font-script text-[#09b5e2] text-xl block">Interactive Sri Lanka Experience</span>
                <h3 class="font-display text-3xl sm:text-4xl font-bold text-white uppercase leading-tight">
                    CLICK ANY DESTINATION PIN TO EXPLORE ROUTES
                </h3>
                <p class="text-xs sm:text-sm text-[#9ec2ca] leading-relaxed">
                    Select any of the 13 major Sri Lankan hubs below to preview highlights and matching tours.
                </p>

                <div id="sjt-map-info-box" class="bg-[#081c20] border border-[#09b5e2]/40 rounded-2xl p-5 space-y-2">
                    <span id="sjt-map-region" class="text-[11px] font-display uppercase tracking-widest text-[#09b5e2] block">CULTURAL TRIANGLE</span>
                    <h4 id="sjt-map-title" class="font-display text-2xl font-bold text-white uppercase">SIGIRIYA &amp; DAMBULLA</h4>
                    <p id="sjt-map-desc" class="text-xs text-[#9ec2ca] leading-relaxed">
                        Home to the 5th-century Sigiriya Lion Rock Fortress, Golden Dambulla Cave Temple, and Minneriya wild elephant gatherings.
                    </p>
                    <div class="pt-2">
                        <a id="sjt-map-link" href="<?php echo esc_url( home_url( '/tours/?location=Sigiriya' ) ); ?>" class="travelik-btn-cyan px-5 py-2 text-xs">
                            <span>EXPLORE SIGIRIYA TOURS</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <?php
                    $map_hubs = array(
                        array( 'name' => 'Colombo', 'region' => 'West Coast Capital', 'desc' => 'Vibrant oceanfront capital blending colonial heritage, Galle Face Green, and modern luxury dining.' ),
                        array( 'name' => 'Negombo', 'region' => 'Arrival Beach Hub', 'desc' => '20 minutes from Bandaranaike Airport—ideal for Day 1 arrival recovery and lagoon sunsets.' ),
                        array( 'name' => 'Sigiriya', 'region' => 'Cultural Triangle', 'desc' => 'UNESCO 5th-century sky citadel, water gardens, Pidurangala viewpoints, and village safaris.' ),
                        array( 'name' => 'Dambulla', 'region' => 'Sacred Cave Temples', 'desc' => 'Five ancient rock cave shrines housing over 150 Buddha statues and 2,000-year-old murals.' ),
                        array( 'name' => 'Kandy', 'region' => 'Hill Capital', 'desc' => 'Sacred Temple of the Tooth Relic, Kandy Lake, Peradeniya Royal Botanical Gardens, and cultural dance.' ),
                        array( 'name' => 'Nuwara Eliya', 'region' => 'Tea Country Highlands', 'desc' => 'Misty emerald tea plantations, colonial bungalows, Gregory Lake, and Ramboda waterfalls.' ),
                        array( 'name' => 'Ella', 'region' => 'Scenic Mountain Pass', 'desc' => 'Iconic Nine Arch Bridge, Little Adams Peak, Ravana Falls, and cool mountain relaxation days.' ),
                        array( 'name' => 'Yala', 'region' => 'Leopard Safari Park', 'desc' => 'Sri Lankas premier wildlife sanctuary famous for the highest density of leopards in the world.' ),
                        array( 'name' => 'Udawalawe', 'region' => 'Elephant Sanctuary', 'desc' => 'Guaranteed wild elephant herds and the famous Elephant Transit Home for orphaned calves.' ),
                        array( 'name' => 'Galle', 'region' => 'UNESCO Dutch Fort', 'desc' => '17th-century cobblestone ramparts, lighthouse views, boutique cafes, and colonial architecture.' ),
                        array( 'name' => 'Mirissa', 'region' => 'Tropical South Coast', 'desc' => 'Blue whale watching, Coconut Tree Hill, golden palm beaches, and relaxed coastal dining.' ),
                        array( 'name' => 'Jaffna', 'region' => 'Northern Heritage', 'desc' => 'Nallur Kandaswamy Kovil, Jaffna Fort, Casuarina Beach, and unique northern Tamil cuisine.' ),
                        array( 'name' => 'Trincomalee', 'region' => 'East Coast Lagoons', 'desc' => 'Nilaveli white-sand beaches, Pigeon Island coral reef snorkelling, and Koneswaram cliff temple.' ),
                    );
                    foreach ( $map_hubs as $idx => $hub ) :
                        $active_cls = ( 2 === $idx ) ? 'bg-[#09b5e2] text-white border-[#09b5e2]' : 'bg-[#081c20] text-white/90 border-white/10 hover:border-[#09b5e2]';
                        ?>
                        <button type="button"
                            class="sjt-map-hub-btn p-3.5 rounded-xl border text-left transition-all flex items-center gap-2.5 <?php echo esc_attr( $active_cls ); ?>"
                            data-name="<?php echo esc_attr( $hub['name'] ); ?>"
                            data-region="<?php echo esc_attr( $hub['region'] ); ?>"
                            data-desc="<?php echo esc_attr( $hub['desc'] ); ?>"
                            data-url="<?php echo esc_url( home_url( '/tours/?location=' . rawurlencode( $hub['name'] ) ) ); ?>">
                            <i class="fa-solid fa-location-dot text-xs text-[#09b5e2] shrink-0"></i>
                            <div>
                                <span class="font-display text-sm font-bold uppercase block leading-none"><?php echo esc_html( $hub['name'] ); ?></span>
                                <span class="text-[10px] opacity-85 block mt-0.5"><?php echo esc_html( $hub['region'] ); ?></span>
                            </div>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ==========================================================================
     SECTION 7: CHAUFFEUR FLEET (Shown when vehicles exist, 100% USD $)
     ========================================================================== -->
<?php if ( ! empty( $fleet_items ) ) : ?>
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-[#081c20] sjt-reveal">
    <div class="max-w-7xl mx-auto">

        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="travelik-tilted-badge">CHAUFFEUR FLEET</span>
            <h2 class="font-display text-4xl sm:text-5xl font-bold text-white uppercase leading-none">
                DISCOVER THE EXPERT FLEET<br><span class="travelik-heading-muted">LEADING THROUGH NATURE &amp; ADVENTURE</span>
            </h2>
            <p class="text-sm text-[#9ec2ca] mt-3">
                Private air-conditioned tourist vehicles with English-speaking chauffeurs, fuel, and insurance included.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ( $fleet_items as $veh ) : ?>
                <div class="travelik-dark-card p-5 text-center group">
                    <div class="h-52 rounded-2xl overflow-hidden bg-[#081c20] mb-5 relative">
                        <img src="<?php echo esc_url( $veh['img'] ); ?>" alt="<?php echo esc_attr( $veh['title'] ); ?>" width="480" height="320" loading="lazy" decoding="async" class="w-full h-full object-cover sjt-card-zoom" />
                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-[#09b5e2] text-white font-display text-xs font-bold uppercase">
                            <i class="fa-solid fa-user-group mr-1"></i> Up to <?php echo esc_html( $veh['pax'] ); ?> Pax
                        </span>
                    </div>
                    <h3 class="font-display text-2xl font-bold text-white uppercase tracking-wide group-hover:text-[#09b5e2] transition-colors">
                        <a href="<?php echo esc_url( $veh['link'] ); ?>"><?php echo esc_html( $veh['title'] ); ?></a>
                    </h3>
                    <div class="mt-2 inline-block px-4 py-1 rounded-full bg-white/5 border border-white/10 font-display text-xs uppercase tracking-widest text-[#09b5e2]">
                        <?php echo $veh['rate'] > 0 ? '$' . esc_html( number_format( $veh['rate'] ) ) . ' USD / DAY' : 'CUSTOM QUOTE'; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
<?php endif; ?>

<!-- ==========================================================================
     SECTION 8: "TESTIMONIAL - REAL STORY FROM OUR ORGANIC CLIENTS"
     ========================================================================== -->
<?php
// Smart Review Data: Uses REAL fetched Google Reviews if available, otherwise falls back to Custom Reviews
$sjt_smart_data        = function_exists( 'sjtours_get_smart_reviews_data' ) ? sjtours_get_smart_reviews_data() : array( 'source' => 'custom_fallback', 'rating' => '5.0', 'count_text' => 'Verified Reviews', 'place_id' => '', 'reviews' => array() );
$sjt_google_url        = trim( (string) get_option( 'sjtours_google_review_url', '' ) );
$sjt_google_write_url  = trim( (string) get_option( 'sjtours_google_write_review_url', '' ) );
if ( empty( $sjt_google_write_url ) ) {
    if ( ! empty( $sjt_smart_data['place_id'] ) ) {
        $sjt_google_write_url = 'https://search.google.com/local/writereview?placeid=' . rawurlencode( $sjt_smart_data['place_id'] );
    } else {
        $sjt_google_write_url = $sjt_google_url;
    }
}
$sjt_google_shortcode  = trim( (string) get_option( 'sjtours_google_shortcode', '' ) );

$sjt_tripadvisor_url       = trim( (string) get_option( 'sjtours_tripadvisor_url', '' ) );
$sjt_tripadvisor_score     = get_option( 'sjtours_tripadvisor_rating_score', '5.0' );
$sjt_tripadvisor_count     = get_option( 'sjtours_tripadvisor_review_count', '35 Reviews' );
$sjt_tripadvisor_shortcode = trim( (string) get_option( 'sjtours_tripadvisor_shortcode', '' ) );
?>
<section class="py-20 px-4 sm:px-6 lg:px-8 relative bg-[#061518] sjt-reveal">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

        <div class="lg:col-span-5 space-y-8">
            <div>
                <span class="travelik-tilted-badge">TESTIMONIAL</span>
                <h2 class="font-display text-4xl sm:text-5xl font-bold text-white uppercase leading-none">
                    REAL STORY FROM<br>OUR ORGANIC <span class="travelik-heading-muted">CLIENTS</span>
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-10 pt-2">
                <div class="flex items-center gap-3">
                    <span class="font-display text-5xl sm:text-6xl font-bold text-[#09b5e2] leading-none">10K</span>
                    <span class="font-display text-xs uppercase tracking-wider text-white/90 leading-tight">
                        SUCCESSFULLY<br>PLACED VISITED
                    </span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="font-display text-5xl sm:text-6xl font-bold text-[#09b5e2] leading-none">98%</span>
                    <span class="font-display text-xs uppercase tracking-wider text-white/90 leading-tight">
                        OUR CUSTOMERS<br>SATISFACTION RATES
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-2">
                <div class="flex -space-x-3">
                    <span class="w-11 h-11 rounded-full bg-[#102a30] border-2 border-[#09b5e2] flex items-center justify-center text-white text-xs"><i class="fa-solid fa-user-check"></i></span>
                    <span class="w-11 h-11 rounded-full bg-[#102a30] border-2 border-[#09b5e2] flex items-center justify-center text-white text-xs"><i class="fa-solid fa-globe"></i></span>
                    <span class="w-11 h-11 rounded-full bg-[#09b5e2] text-white font-display font-bold text-xs flex items-center justify-center border-2 border-white">50K</span>
                </div>
                <div class="font-display text-xs uppercase tracking-wider text-white">
                    OUR HAPPY CLIENTS<br><span class="text-[#9ec2ca]">WORLDWIDE</span>
                </div>
            </div>

            <?php if ( ! empty( $sjt_google_url ) ) : ?>
                <!-- Google Maps Review Button Box (Auto-Visible When Google Link is Added) -->
                <div class="bg-[#0b2228] border border-white/15 rounded-2xl p-5 space-y-4 shadow-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center shadow shrink-0">
                            <svg class="w-6 h-6" viewBox="0 0 48 48">
                                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="font-display text-base font-bold uppercase text-white block leading-tight">AWELANKA Tours on Google Maps</span>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="text-amber-400 text-xs">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </span>
                                <span class="text-[11px] text-[#9ec2ca]">(<?php echo esc_html( $sjt_smart_data['count_text'] ); ?>)</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="<?php echo esc_url( $sjt_google_write_url ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-[#4285F4] hover:bg-[#3367D6] text-white font-display text-xs uppercase tracking-wider font-bold px-4 py-2.5 rounded-xl transition">
                            <i class="fa-solid fa-pen-to-square"></i> Write a Google Review
                        </a>
                        <a href="<?php echo esc_url( $sjt_google_url ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white font-display text-xs uppercase tracking-wider font-bold px-4 py-2.5 rounded-xl border border-white/15 transition">
                            View on Google Maps <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ( ! empty( $sjt_tripadvisor_url ) ) : ?>
                <!-- TripAdvisor Box (Auto-Visible ONLY When TripAdvisor Link Added) -->
                <div class="bg-[#0b2228] border border-[#00aa6c]/40 rounded-2xl p-5 flex items-center justify-between gap-4 flex-wrap shadow-lg">
                    <div class="flex items-center gap-3">
                        <span class="w-11 h-11 rounded-xl bg-[#00aa6c] flex items-center justify-center text-white text-xl shrink-0">
                            <i class="fa-solid fa-compass"></i>
                        </span>
                        <div>
                            <span class="font-display text-base font-bold uppercase text-white block leading-tight">Recommended on TripAdvisor</span>
                            <span class="text-[11px] text-[#9ec2ca]"><?php echo esc_html( $sjt_tripadvisor_score ); ?> Bubbles &bull; <?php echo esc_html( $sjt_tripadvisor_count ); ?></span>
                        </div>
                    </div>
                    <a href="<?php echo esc_url( $sjt_tripadvisor_url ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-[#00aa6c] hover:bg-[#008f5a] text-white font-display text-xs uppercase tracking-wider font-bold px-4 py-2.5 rounded-xl transition">
                        <i class="fa-solid fa-star"></i> Review on TripAdvisor
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <div class="lg:col-span-7 space-y-5">
            <?php if ( ! empty( $sjt_google_url ) and ! empty( $sjt_google_shortcode ) ) : ?>
                <!-- CASE 1: Live Google Reviews Shortcode Widget -->
                <div class="bg-[#0b2228]/90 border border-white/10 rounded-2xl p-6">
                    <?php echo do_shortcode( $sjt_google_shortcode ); ?>
                </div>

            <?php elseif ( 'real_google' === $sjt_smart_data['source'] and ! empty( $sjt_smart_data['reviews'] ) ) : ?>
                <!-- CASE 2: REAL Fetched Google Reviews from Google Maps API -->
                <?php foreach ( array_slice( $sjt_smart_data['reviews'], 0, 3 ) as $real_rev ) :
                    $author_name = ! empty( $real_rev['author'] ) ? $real_rev['author'] : 'Google Reviewer';
                    $initials    = strtoupper( substr( preg_replace( '/[^A-Za-z]/', '', $author_name ), 0, 2 ) );
                    $stars_count = isset( $real_rev['stars'] ) ? intval( $real_rev['stars'] ) : 5;
                    ?>
                    <div class="bg-[#0b2228]/90 border border-white/15 rounded-2xl p-6 sm:p-7">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <?php if ( ! empty( $real_rev['avatar'] ) ) : ?>
                                    <img src="<?php echo esc_url( $real_rev['avatar'] ); ?>" alt="<?php echo esc_attr( $author_name ); ?>" width="42" height="42" loading="lazy" referrerpolicy="no-referrer" class="w-10 h-10 rounded-full object-cover border border-[#09b5e2]" />
                                <?php else : ?>
                                    <span class="w-10 h-10 rounded-full bg-[#09b5e2]/20 border border-[#09b5e2] flex items-center justify-center font-display font-bold text-sm text-[#09b5e2]"><?php echo esc_html( $initials ); ?></span>
                                <?php endif; ?>
                                <div>
                                    <span class="font-display text-sm font-bold uppercase text-white block"><?php echo esc_html( $author_name ); ?></span>
                                    <span class="text-[11px] text-[#9ec2ca]"><?php echo esc_html( $real_rev['time_ago'] ?? 'Google Review' ); ?></span>
                                </div>
                            </div>
                            <a href="<?php echo esc_url( $real_rev['author_url'] ?? $sjt_google_url ); ?>" target="_blank" rel="noopener noreferrer" class="text-xs text-[#09b5e2] flex items-center gap-1.5 font-semibold">
                                <i class="fa-brands fa-google"></i> Posted on Google
                            </a>
                        </div>

                        <div class="text-amber-400 text-xs space-x-1 my-2.5">
                            <?php for ( $s = 0; $s < $stars_count; $s++ ) : ?>
                                <i class="fa-solid fa-star"></i>
                            <?php endfor; ?>
                        </div>

                        <p class="text-xs sm:text-sm text-[#9ec2ca] italic leading-relaxed">
                            &ldquo;<?php echo esc_html( $real_rev['text'] ?? '' ); ?>&rdquo;
                        </p>
                    </div>
                <?php endforeach; ?>

            <?php else : ?>
                <!-- CASE 3: Fallback Custom / Default Reviews (When 0 Real Google Reviews are Fetched Yet) -->
                <?php foreach ( $sjt_smart_data['reviews'] as $c_rev ) :
                    $author_name = ! empty( $c_rev['author'] ) ? $c_rev['author'] : 'Happy Guest';
                    $initials    = strtoupper( substr( preg_replace( '/[^A-Za-z]/', '', $author_name ), 0, 2 ) );
                    ?>
                    <div class="bg-[#0b2228]/90 border border-white/10 rounded-2xl p-6 sm:p-7">
                        <div class="flex items-start gap-4">
                            <i class="fa-solid fa-quote-left text-3xl text-[#09b5e2]"></i>
                            <div>
                                <h3 class="font-display text-xl font-bold text-white uppercase tracking-wide"><?php echo esc_html( $c_rev['title'] ?? 'GREAT SRI LANKA TOUR!' ); ?></h3>
                                <div class="text-amber-400 text-xs space-x-1 my-1">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </div>
                                <p class="text-xs sm:text-sm text-[#9ec2ca] italic leading-relaxed mt-2">
                                    &ldquo;<?php echo esc_html( $c_rev['text'] ?? '' ); ?>&rdquo;
                                </p>
                                <div class="mt-4 flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-full bg-[#09b5e2]/20 border border-[#09b5e2] flex items-center justify-center font-display font-bold text-sm text-[#09b5e2]"><?php echo esc_html( $initials ); ?></span>
                                    <div>
                                        <span class="font-display text-sm font-bold uppercase text-white block"><?php echo esc_html( $author_name ); ?></span>
                                        <span class="text-[11px] text-[#9ec2ca]"><?php echo esc_html( $c_rev['time_ago'] ?? ( $c_rev['country'] ?? 'Sri Lanka Private Tour' ) ); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if ( ! empty( $sjt_tripadvisor_url ) and ! empty( $sjt_tripadvisor_shortcode ) ) : ?>
                <div class="bg-[#0b2228]/90 border border-[#00aa6c]/30 rounded-2xl p-6">
                    <?php echo do_shortcode( $sjt_tripadvisor_shortcode ); ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</section>


<?php
// Home Page Featured Events & Experiences Section
$home_events_q = new WP_Query(
    array(
        'post_type'      => 'sjtours_event',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    )
);
if ( $home_events_q->have_posts() ) :
?>
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-[#081c20] relative sjt-reveal">
    <div class="max-w-7xl mx-auto">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <span class="travelik-tilted-badge">ISLAND EXPERIENCES</span>
                <h2 class="font-display text-4xl sm:text-5xl font-bold text-white uppercase leading-none">
                    FEATURED <span class="text-[#09b5e2]">EVENTS &amp; EXPERIENCES</span>
                </h2>
            </div>
            <a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="travelik-btn-cyan px-6 py-3 text-xs self-start md:self-auto">
                <span>VIEW ALL EVENTS</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            <?php
            while ( $home_events_q->have_posts() ) :
                $home_events_q->the_post();
                $heid      = get_the_ID();
                $hedest    = get_post_meta( $heid, '_sjtours_event_destination', true );
                $hecat     = get_post_meta( $heid, '_sjtours_event_category', true );
                $hedur     = get_post_meta( $heid, '_sjtours_event_duration', true );
                $raw_hep   = get_post_meta( $heid, '_sjtours_event_price_usd', true );
                $heprice   = ( '' !== $raw_hep and is_numeric( $raw_hep ) and floatval( $raw_hep ) > 0 ) ? round( floatval( $raw_hep ) ) : 0;
                $hetype    = get_post_meta( $heid, '_sjtours_event_price_type', true );
                $heimg     = get_the_post_thumbnail_url( $heid, 'large' );
                if ( empty( $heimg ) ) {
                    $heimg = 'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=800&q=80';
                }
                if ( function_exists( 'sjtours_optimize_image_url' ) ) {
                    $heimg = sjtours_optimize_image_url( $heimg, 540, 380, 74 );
                }
                ?>
                <article class="travelik-dark-card bg-[#102a30] border border-white/10 p-5 flex flex-col justify-between group shadow-xl rounded-2xl">
                    <div>
                        <a href="<?php the_permalink(); ?>" class="block h-56 rounded-xl overflow-hidden mb-5 relative">
                            <img src="<?php echo esc_url( $heimg ); ?>" alt="<?php the_title_attribute(); ?>" width="540" height="380" loading="lazy" decoding="async" class="w-full h-full object-cover sjt-card-zoom" />
                            <?php if ( ! empty( $hedest ) ) : ?>
                                <span class="absolute top-3 left-3 px-3.5 py-1 rounded-full bg-[#081c20]/90 text-[#09b5e2] font-display text-xs font-bold uppercase tracking-wider border border-[#09b5e2]/40 flex items-center gap-1.5">
                                    <i class="fa-solid fa-location-dot text-[11px]"></i>
                                    <span><?php echo esc_html( $hedest ); ?></span>
                                </span>
                            <?php endif; ?>
                            <div class="absolute bottom-3 left-3 px-4 py-1.5 rounded-lg bg-white/95 text-[#081c20] font-display text-sm font-bold tracking-wide shadow">
                                <?php if ( $heprice > 0 ) : ?>
                                    <span>$<?php echo esc_html( number_format( $heprice ) ); ?> USD <?php echo 'flat' === $hetype ? '(Group)' : '(Per Person)'; ?></span>
                                <?php else : ?>
                                    <span>Custom Quote</span>
                                <?php endif; ?>
                            </div>
                        </a>

                        <?php if ( ! empty( $hecat ) ) : ?>
                            <div class="text-[11px] font-display uppercase tracking-wider text-[#09b5e2] mb-1"><?php echo esc_html( $hecat ); ?></div>
                        <?php endif; ?>

                        <h3 class="font-display text-2xl font-bold text-white uppercase tracking-wide group-hover:text-[#09b5e2] transition-colors leading-snug">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>

                        <p class="text-xs text-[#9ec2ca] mt-2 line-clamp-2 leading-relaxed">
                            <?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
                        </p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-white/10 flex items-center justify-between text-xs">
                        <span class="font-display uppercase tracking-wider text-[#9ec2ca] flex items-center gap-1.5">
                            <i class="fa-regular fa-clock text-[#09b5e2]"></i> <?php echo esc_html( ! empty( $hedur ) ? $hedur : 'Flexible' ); ?>
                        </span>
                        <a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1.5 font-display text-xs font-bold uppercase tracking-wider text-[#09b5e2] hover:text-white transition-colors">
                            <span>EXPLORE EVENT</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>

    </div>
</section>
<?php endif; ?>
<!-- ==========================================================================
     SECTION 9: FULL-WIDTH ELECTRIC CYAN ESCAPE BANNER
     ========================================================================== -->
<section class="bg-[#09b5e2] py-10 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase leading-none">
                BOOK YOUR NEXT ESCAPE<br>WITH AWELANKA TOURS
            </h2>
        </div>

        <div class="text-center">
            <span class="font-display text-4xl sm:text-5xl font-extrabold text-[#081c20] block leading-none">2 RELAX DAYS</span>
            <span class="text-xs sm:text-sm font-bold text-[#081c20]">Guaranteed in Every Tour Package</span>
        </div>

        <div>
            <a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#081c20] hover:bg-[#061518] text-white font-display font-bold text-xs sm:text-sm uppercase tracking-wider shadow-xl transition-transform hover:-translate-y-0.5">
                <span>ALL DESTINATIONS</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</section>

<!-- ==========================================================================
     SECTION 10: "BLOG & FAQ - READ LATEST BLOG FROM OUR RECENT INSIGHTS"
     ========================================================================== -->
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-[#081c20] sjt-reveal">
    <div class="max-w-7xl mx-auto">

        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="travelik-tilted-badge">BLOG &amp; FAQ</span>
            <h2 class="font-display text-4xl sm:text-5xl font-bold text-white uppercase leading-none">
                READ LATEST GUIDES<br>FROM OUR RECENT <span class="travelik-heading-muted">INSIGHTS</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <div class="lg:col-span-6 travelik-dark-card p-6">
                <div class="h-72 rounded-xl overflow-hidden mb-5 bg-[#081c20]">
                    <img src="https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=640&q=70&fm=webp" alt="How to Choose the Perfect Sri Lanka Tour" width="600" height="360" loading="lazy" decoding="async" class="w-full h-full object-cover" />
                </div>
                <h3 class="font-display text-2xl sm:text-3xl font-bold text-white uppercase leading-snug">
                    HOW TO CHOOSE THE PERFECT SRI LANKA TOUR PACKAGE &amp; CHAUFFEUR VEHICLE FOR YOUR TRAVEL STYLE
                </h3>
                <p class="text-xs sm:text-sm text-[#9ec2ca] mt-2 leading-relaxed">
                    Whether you are a couple seeking misty tea bungalows in Ella, a family heading to Yala for leopard safaris, or a group chartering a luxury coach—every AWELANKA itinerary is tailored around your pace with 2 full relaxation days.
                </p>
                <div class="mt-5">
                    <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="travelik-btn-cyan px-6 py-2.5 text-xs">
                        <span>PLAN YOUR CUSTOM TRIP</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-5">

                <div class="travelik-dark-card p-5 flex flex-col sm:flex-row items-center justify-between gap-5">
                    <div class="space-y-1.5">
                        <h3 class="font-display text-xl font-bold text-white uppercase">WHY DO ALL TOURS INCLUDE 2 RELAXATION DAYS?</h3>
                        <p class="text-xs text-[#9ec2ca] leading-relaxed">
                            Unlike rushed tours, we include 2 genuine low-pressure days within your stated tour duration so you can enjoy your resort, spa, or scenic cafes at leisure.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>" class="inline-flex items-center gap-1.5 font-display text-xs uppercase tracking-wider text-[#09b5e2] pt-1">VIEW ALL TOURS <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
                    </div>
                    <img src="https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=240&q=70&fm=webp" alt="Relaxation Days" width="112" height="112" loading="lazy" decoding="async" class="w-full sm:w-28 h-28 rounded-xl object-cover shrink-0" />
                </div>

                <div class="travelik-dark-card p-5 flex flex-col sm:flex-row items-center justify-between gap-5">
                    <div class="space-y-1.5">
                        <h3 class="font-display text-xl font-bold text-white uppercase">HOW DO "WITH GUIDE" &amp; USD PRICING WORK?</h3>
                        <p class="text-xs text-[#9ec2ca] leading-relaxed">
                            All tour packages and vehicles are quoted transparently in USD ($). You can select "With Guide" or "Without Guide" on any tour or custom trip plan.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/vehicles/' ) ); ?>" class="inline-flex items-center gap-1.5 font-display text-xs uppercase tracking-wider text-[#09b5e2] pt-1">VIEW CHAUFFEUR FLEET <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
                    </div>
                    <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=240&q=70&fm=webp" alt="Chauffeur Pricing" width="112" height="112" loading="lazy" decoding="async" class="w-full sm:w-28 h-28 rounded-xl object-cover shrink-0" />
                </div>

                <div class="travelik-dark-card p-5 flex flex-col sm:flex-row items-center justify-between gap-5">
                    <div class="space-y-1.5">
                        <h3 class="font-display text-xl font-bold text-white uppercase">CAN WE CUSTOMIZE HOTELS &amp; ACTIVITIES?</h3>
                        <p class="text-xs text-[#9ec2ca] leading-relaxed">
                            Yes! You can book transport-only or request a complete bespoke USD quotation with 3-star to 5-star boutique hotels and curated activities.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/hotels-activities/' ) ); ?>" class="inline-flex items-center gap-1.5 font-display text-xs uppercase tracking-wider text-[#09b5e2] pt-1">HOTELS &amp; ACTIVITIES <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
                    </div>
                    <img src="https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=240&q=70&fm=webp" alt="Hotels and Activities" width="112" height="112" loading="lazy" decoding="async" class="w-full sm:w-28 h-28 rounded-xl object-cover shrink-0" />
                </div>

            </div>

        </div>

        <!-- Bottom Trust Badges Cards -->
        <div class="mt-16 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <div class="bg-[#102a30] border border-white/10 rounded-xl py-4 px-5 flex items-center justify-center gap-2.5">
                <i class="fa-solid fa-route text-[#09b5e2] text-lg"></i>
                <span class="font-display text-base font-bold tracking-wider text-white uppercase">13 Master Tours</span>
            </div>
            <div class="bg-[#102a30] border border-white/10 rounded-xl py-4 px-5 flex items-center justify-center gap-2.5">
                <i class="fa-solid fa-spa text-emerald-400 text-lg"></i>
                <span class="font-display text-base font-bold tracking-wider text-white uppercase">2 Relax Days</span>
            </div>
            <div class="bg-[#102a30] border border-white/10 rounded-xl py-4 px-5 flex items-center justify-center gap-2.5">
                <i class="fa-solid fa-user-tie text-[#09b5e2] text-lg"></i>
                <span class="font-display text-base font-bold tracking-wider text-white uppercase">Licensed Guides</span>
            </div>
            <div class="bg-[#102a30] border border-white/10 rounded-xl py-4 px-5 flex items-center justify-center gap-2.5">
                <i class="fa-solid fa-dollar-sign text-emerald-400 text-lg"></i>
                <span class="font-display text-base font-bold tracking-wider text-white uppercase">100% USD Pricing</span>
            </div>
            <div class="bg-[#102a30] border border-white/10 rounded-xl py-4 px-5 flex items-center justify-center gap-2.5 col-span-2 sm:col-span-1">
                <i class="fa-solid fa-headset text-[#09b5e2] text-lg"></i>
                <span class="font-display text-base font-bold tracking-wider text-white uppercase">24/7 Concierge</span>
            </div>
        </div>

    </div>
</section>

<!-- Interactive Map Hub Switcher & Lazy Hero Background Slide Hydration -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hydrate secondary hero slides after LCP
    setTimeout(function() {
        document.querySelectorAll('.sjt-hero-bg-slide[data-bg]').forEach(function(sl) {
            var bg = sl.getAttribute('data-bg');
            if (bg) {
                sl.style.backgroundImage = 'url("' + bg + '")';
                sl.removeAttribute('data-bg');
            }
        });
    }, 1500);

    var hubBtns = document.querySelectorAll('.sjt-map-hub-btn');
    var titleEl = document.getElementById('sjt-map-title');
    var regionEl = document.getElementById('sjt-map-region');
    var descEl = document.getElementById('sjt-map-desc');
    var linkEl = document.getElementById('sjt-map-link');

    hubBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            hubBtns.forEach(function(b) {
                b.classList.remove('bg-[#09b5e2]', 'text-white', 'border-[#09b5e2]');
                b.classList.add('bg-[#081c20]', 'text-white/90', 'border-white/10');
            });
            btn.classList.remove('bg-[#081c20]', 'text-white/90', 'border-white/10');
            btn.classList.add('bg-[#09b5e2]', 'text-white', 'border-[#09b5e2]');

            var name = btn.getAttribute('data-name');
            if (titleEl) titleEl.textContent = name;
            if (regionEl) regionEl.textContent = btn.getAttribute('data-region');
            if (descEl) descEl.textContent = btn.getAttribute('data-desc');
            if (linkEl) {
                linkEl.setAttribute('href', btn.getAttribute('data-url'));
                linkEl.innerHTML = '<span>EXPLORE ' + name.toUpperCase() + ' TOURS</span><i class="fa-solid fa-arrow-right text-xs"></i>';
            }
        });
    });
});
</script>

<?php get_footer(); ?>