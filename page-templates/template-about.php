<?php
/**
 * Template Name: About Us (Travelik Style)
 * Description: Exact Travelik About Us Page (Matches Video 00:36 - 00:40 about.html 100%)
 * - Scenic Mountain Breadcrumb Hero Banner
 * - Dark Teal "DISCOVER THE WORLD SMART TRAVEL WITH US" Section with Cyan Geometric Circle & Traveler
 * - Arch-Top "BROWSE POPULAR DESTINATIONS" 4-Card Showcase
 * - Electric Cyan "BOOK YOUR NEXT ESCAPE WITH AWELANKA" Banner
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$dest_q = new WP_Query( array(
    'post_type'      => 'sjtours_destination',
    'posts_per_page' => 4,
    'post_status'    => 'publish',
) );
?>

<!-- 1. SCENIC MOUNTAIN BREADCRUMB HERO BANNER (Matches Video 00:36) -->
<section class="relative py-24 md:py-32 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.55) 0%, rgba(8,28,32,0.75) 100%), url('https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-[#081c20] bg-white/85 backdrop-blur-md inline-block px-8 py-2 rounded-2xl uppercase tracking-wide leading-none shadow-lg">
            ABOUT US
        </h1>
        <div class="mt-4 flex items-center justify-center gap-2 text-xs font-display uppercase tracking-widest text-white">
            <i class="fa-solid fa-house text-[#09b5e2]"></i>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#09b5e2]">Home</a>
            <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
            <span>About Us</span>
        </div>
    </div>
</section>

<!-- 2. "DISCOVER THE WORLD SMART TRAVEL WITH US" WITH CYAN CIRCLE (Matches Video 00:37 100%!) -->
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-[#081c20] relative overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

        <!-- Left Column: Cyan Geometric Ring + Traveler Portrait (Matches Video 00:37) -->
        <div class="lg:col-span-5 flex items-center justify-center relative">
            <div class="relative w-72 h-72 sm:w-80 sm:h-80 rounded-full border-[14px] border-[#09b5e2] flex items-center justify-center shadow-[0_0_50px_rgba(9,181,226,0.25)]">
                <div class="absolute -inset-4 rounded-full border border-dashed border-[#09b5e2]/50 animate-spin" style="animation-duration: 28s;"></div>
                <div class="w-60 h-60 sm:w-64 sm:h-64 rounded-full overflow-hidden bg-[#102a30] border-4 border-[#081c20]">
                    <img src="https://images.unsplash.com/photo-1527631746610-bca00a040d60?auto=format&fit=crop&w=800&q=85" alt="AWELANKA Tours Sri Lanka" class="w-full h-full object-cover" />
                </div>
            </div>
        </div>

        <!-- Right Column: Two-Tone Heading + Features + Founder Block -->
        <div class="lg:col-span-7 space-y-6">
            <div>
                <span class="travelik-badge">ABOUT US</span>
                <h2 class="font-display text-4xl sm:text-5xl font-bold text-white uppercase leading-none">
                    DISCOVER THE <span class="travelik-heading-muted">WORLD</span><br>
                    SMART <span class="text-[#09b5e2]">TRAVEL</span> WITH <span class="travelik-heading-muted">US</span>
                </h2>
            </div>

            <p class="text-sm sm:text-base text-[#7c9ea6] leading-relaxed">
                <strong class="text-white">AWELANKA Tours</strong> (&ldquo;Your Journey, Our Passion&rdquo;) is a dedicated Sri Lankan Destination Management Company and private chauffeur operator. We craft unhurried, authentic island journeys for international couples, families, solo travellers, and private groups.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div class="p-4 rounded-2xl bg-[#102a30] border border-white/10 flex items-start gap-3.5">
                    <span class="w-11 h-11 rounded-full bg-[#09b5e2]/15 border border-[#09b5e2]/40 text-[#09b5e2] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-award text-lg"></i>
                    </span>
                    <div>
                        <h3 class="font-display text-lg font-bold text-white uppercase">13 VERIFIED TOURS &amp; 2 RELAX DAYS</h3>
                        <p class="text-xs text-[#7c9ea6] mt-1">Every tour includes 2 genuine relaxation days built into the schedule.</p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-[#102a30] border border-white/10 flex items-start gap-3.5">
                    <span class="w-11 h-11 rounded-full bg-[#09b5e2]/15 border border-[#09b5e2]/40 text-[#09b5e2] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-shield-halved text-lg"></i>
                    </span>
                    <div>
                        <h3 class="font-display text-lg font-bold text-white uppercase">SAFETY &amp; PRIVATE CHAUFFEURS</h3>
                        <p class="text-xs text-[#7c9ea6] mt-1">6 official air-conditioned vehicles with transparent daily rates.</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex flex-wrap items-center gap-6">
                <a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>" class="travelik-btn-cyan px-7 py-3 text-sm">
                    <span>EXPLORE 13 TOURS</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
                <div class="flex items-center gap-3">
                    <span class="w-11 h-11 rounded-full bg-[#09b5e2]/20 border border-[#09b5e2] flex items-center justify-center font-display font-bold text-sm text-[#09b5e2]">AW</span>
                    <div>
                        <span class="font-display text-base font-bold text-white uppercase block leading-none">AWELANKA CONCIERGE</span>
                        <span class="text-xs text-[#7c9ea6]">Your Journey, Our Passion</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- 3. ARCH-TOP "BROWSE POPULAR DESTINATIONS" 4-CARD SECTION (Matches Video 00:38 100%!) -->
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-[#061518] border-t border-white/10">
    <div class="max-w-7xl mx-auto">

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
            <div>
                <span class="travelik-badge">DESTINATION</span>
                <h2 class="font-display text-4xl sm:text-5xl font-bold text-white uppercase leading-none">
                    BROWSE <span class="text-[#09b5e2]">POPULAR</span><br>DESTINATIONS
                </h2>
            </div>
            <p class="text-sm text-[#7c9ea6] max-w-md leading-relaxed">
                From the ancient rock citadel of Sigiriya and sacred Kandy to misty Ella peaks and golden southern beaches.
            </p>
            <a href="<?php echo esc_url( home_url( '/destinations/' ) ); ?>" class="travelik-btn-cyan px-6 py-2.5 text-xs">
                <span>ALL DESTINATIONS</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <!-- 4 Arch-Top Cards (rounded-t-full like Video 00:38!) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
            <?php
            if ( $dest_q->have_posts() ) :
                while ( $dest_q->have_posts() ) :
                    $dest_q->the_post();
                    $did    = get_the_ID();
                    $region = get_post_meta( $did, '_sjtours_region', true );
                    $dimg   = get_the_post_thumbnail_url( $did, 'large' );
                    if ( empty( $dimg ) ) {
                        $dimg = get_post_meta( $did, '_sjtours_featured_image_url', true );
                    }
                    if ( empty( $dimg ) ) {
                        $dimg = 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=800&q=80';
                    }
                    ?>
                    <a href="<?php the_permalink(); ?>" class="group text-center block">
                        <div class="h-80 rounded-t-full rounded-b-2xl overflow-hidden border-2 border-white/15 group-hover:border-[#09b5e2] transition-all bg-[#102a30] mb-4">
                            <img src="<?php echo esc_url( $dimg ); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                        </div>
                        <h3 class="font-display text-2xl font-bold text-white uppercase group-hover:text-[#09b5e2] transition-colors"><?php the_title(); ?></h3>
                        <span class="text-xs text-[#09b5e2] uppercase font-display tracking-widest block mt-0.5"><?php echo esc_html( ! empty( $region ) ? $region : 'Sri Lanka' ); ?></span>
                    </a>
                    <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>

    </div>
</section>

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

<!-- 4. ELECTRIC CYAN PRE-FOOTER BANNER (Matches Video 00:39!) -->
<section class="bg-[#09b5e2] py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-white uppercase leading-none">
            BOOK YOUR NEXT ESCAPE<br>WITH AWELANKA TOURS
        </h2>
        <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#081c20] hover:bg-[#061518] text-white font-display font-bold text-xs sm:text-sm uppercase tracking-wider shadow-xl">
            <span>PLAN MY TRIP</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>
</section>

<?php get_footer(); ?>