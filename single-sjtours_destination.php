<?php

/**
 * Single Destination Template (single-sjtours_destination.php v5.5)
 * Displays ALL Destination Sub-Details (Tagline, Region, Stay, Best Time, Distance, Coords, Attractions, Activities, Climate, Dress Code, Food Tips & Gallery)
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $dest_id    = get_the_ID();
    $dest_title = get_the_title();

    $tagline    = get_post_meta($dest_id, '_sjtours_dest_tagline', true);
    $region     = get_post_meta($dest_id, '_sjtours_dest_region', true);
    if (empty($region)) {
        $region = get_post_meta($dest_id, '_sjtours_region', true);
    }
    $stay       = get_post_meta($dest_id, '_sjtours_dest_stay', true);
    $best_time  = get_post_meta($dest_id, '_sjtours_dest_best_time', true);
    if (empty($best_time)) {
        $best_time = get_post_meta($dest_id, '_sjtours_best_time', true);
    }
    $distance   = get_post_meta($dest_id, '_sjtours_dest_distance', true);
    $coords     = get_post_meta($dest_id, '_sjtours_dest_coords', true);

    // Normalize Attractions & Activities safely
    $raw_attractions = get_post_meta($dest_id, '_sjtours_dest_attractions', true);
    $attractions     = class_exists('SJ_Tours_Destination') ? SJ_Tours_Destination::normalize_list_meta($raw_attractions) : (is_array($raw_attractions) ? $raw_attractions : array());

    $raw_activities  = get_post_meta($dest_id, '_sjtours_dest_activities', true);
    if (empty($raw_activities)) {
        $raw_activities = get_post_meta($dest_id, '_sjtours_things_to_do', true);
    }
    $activities      = class_exists('SJ_Tours_Destination') ? SJ_Tours_Destination::normalize_list_meta($raw_activities) : (is_array($raw_activities) ? $raw_activities : array());

    $climate     = get_post_meta($dest_id, '_sjtours_dest_climate', true);
    $dress_code  = get_post_meta($dest_id, '_sjtours_dest_dress_code', true);
    $food_tips   = get_post_meta($dest_id, '_sjtours_dest_food_tips', true);
    $gallery_ids = get_post_meta($dest_id, '_sjtours_dest_gallery_ids', true);

    $hero_img = get_the_post_thumbnail_url($dest_id, 'full');
    if (empty($hero_img)) {
        $hero_img = get_post_meta($dest_id, '_sjtours_featured_image_url', true);
    }
    if (empty($hero_img)) {
        $hero_img = 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=1920&q=85';
    }

    $rel_tours_q = new WP_Query(array(
        'post_type'      => 'sjtours_tour',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
    ));
?>

    <!-- 1. HERO BANNER WITH TAGLINE & QUICK SPECS -->
    <section class="relative py-20 md:py-28 bg-[#081c20] overflow-hidden border-b border-slate-200" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.6) 0%, rgba(8,28,32,0.90) 100%), url('<?php echo esc_url($hero_img); ?>'); background-size: cover; background-position: center;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="travelik-badge"><?php echo esc_html(! empty($region) ? $region : 'SRI LANKA DESTINATION'); ?></span>
            <h1 class="font-display text-5xl sm:text-6xl md:text-7xl font-bold text-white uppercase tracking-wide mt-2 leading-none">
                <?php echo esc_html($dest_title); ?>
            </h1>
            <?php if (! empty($tagline)) : ?>
                <p class="font-script text-[#09b5e2] text-xl sm:text-2xl mt-2"><?php echo esc_html($tagline); ?></p>
            <?php endif; ?>

            <div class="mt-6 inline-flex flex-wrap items-center justify-center gap-4 sm:gap-6 px-6 py-3 rounded-2xl bg-[#081c20]/85 backdrop-blur-md border border-[#09b5e2]/30 text-xs text-white shadow-xl">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-sun text-amber-400"></i>
                    <span>Best Time: <strong class="text-[#09b5e2]"><?php echo esc_html(! empty($best_time) ? $best_time : 'Year-Round'); ?></strong></span>
                </span>
                <?php if (! empty($stay)) : ?>
                    <span class="flex items-center gap-2">
                        <i class="fa-regular fa-clock text-[#09b5e2]"></i>
                        <span>Recommended Stay: <strong class="text-white"><?php echo esc_html($stay); ?></strong></span>
                    </span>
                <?php endif; ?>
                <?php if (! empty($distance)) : ?>
                    <span class="flex items-center gap-2">
                        <i class="fa-solid fa-route text-[#09b5e2]"></i>
                        <span><?php echo esc_html($distance); ?></span>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 2. MAIN CONTENT & SIDEBAR ON CRISP WHITE BACKGROUND -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800 sjt-white-page">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <div class="lg:col-span-8 space-y-10">
                <!-- Featured Photo -->
                <div class="h-80 sm:h-[420px] rounded-3xl overflow-hidden border border-slate-200 shadow-lg relative">
                    <img src="<?php echo esc_url($hero_img); ?>" alt="<?php echo esc_attr($dest_title); ?>" class="w-full h-full object-cover" />
                    <?php if (! empty($coords)) : ?>
                        <span class="absolute bottom-4 right-4 px-4 py-1.5 rounded-full bg-[#081c20]/90 text-white text-xs font-display tracking-wider flex items-center gap-2 border border-[#09b5e2]/40">
                            <i class="fa-solid fa-location-crosshairs text-[#09b5e2]"></i>
                            <span>GPS: <?php echo esc_html($coords); ?></span>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Overview Card -->
                <div class="bg-slate-50 rounded-3xl border border-slate-200 p-6 sm:p-9 shadow-sm space-y-4">
                    <span class="travelik-badge">DESTINATION OVERVIEW</span>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase">
                        DISCOVER <span class="text-[#09b5e2]"><?php echo esc_html($dest_title); ?></span>
                    </h2>
                    <div class="text-sm sm:text-base text-slate-600 leading-relaxed space-y-4">
                        <?php the_content(); ?>
                    </div>
                </div>

                <!-- Top Attractions Card -->
                <?php if (! empty($attractions)) : ?>
                    <div class="bg-[#081c20] text-white rounded-3xl p-6 sm:p-9 shadow-xl">
                        <span class="travelik-badge">MUST-SEE LANDMARKS</span>
                        <h2 class="font-display text-3xl font-bold text-white uppercase mb-6">
                            TOP ATTRACTIONS IN <span class="text-[#09b5e2]"><?php echo esc_html($dest_title); ?></span>
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <?php foreach ($attractions as $att) : ?>
                                <div class="flex items-start gap-3 p-4 rounded-2xl bg-[#102a30] border border-white/10">
                                    <span class="w-8 h-8 rounded-full bg-[#09b5e2]/20 text-[#09b5e2] flex items-center justify-center text-xs shrink-0 mt-0.5">
                                        <i class="fa-solid fa-camera"></i>
                                    </span>
                                    <span class="text-xs sm:text-sm text-white leading-snug"><?php echo esc_html($att); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Things to Do & Local Experiences Card -->
                <?php if (! empty($activities)) : ?>
                    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-9 shadow-sm">
                        <span class="travelik-badge">CURATED EXPERIENCES</span>
                        <h2 class="font-display text-3xl font-bold text-[#081c20] uppercase mb-6">
                            THINGS TO DO &amp; <span class="text-[#09b5e2]">LOCAL EXPERIENCES</span>
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <?php foreach ($activities as $act) : ?>
                                <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                                    <span class="w-8 h-8 rounded-full bg-[#09b5e2] text-white flex items-center justify-center text-xs shrink-0 mt-0.5">
                                        <i class="fa-solid fa-check"></i>
                                    </span>
                                    <span class="text-xs sm:text-sm text-slate-700 font-medium leading-snug"><?php echo esc_html($act); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Travel Tips: Climate, Dress Code & Local Food -->
                <?php if (! empty($climate) or ! empty($dress_code) or ! empty($food_tips)) : ?>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <?php if (! empty($climate)) : ?>
                            <div class="bg-[#081c20] text-white rounded-2xl p-6 border border-white/10 shadow-md">
                                <div class="w-10 h-10 rounded-xl bg-[#09b5e2]/20 text-[#09b5e2] flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-cloud-sun text-lg"></i>
                                </div>
                                <h3 class="font-display text-xl font-bold uppercase text-white mb-2">Climate &amp; Weather</h3>
                                <p class="text-xs text-[#7c9ea6] leading-relaxed"><?php echo esc_html($climate); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if (! empty($dress_code)) : ?>
                            <div class="bg-[#081c20] text-white rounded-2xl p-6 border border-white/10 shadow-md">
                                <div class="w-10 h-10 rounded-xl bg-[#09b5e2]/20 text-[#09b5e2] flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-shirt text-lg"></i>
                                </div>
                                <h3 class="font-display text-xl font-bold uppercase text-white mb-2">Dress Code &amp; Tips</h3>
                                <p class="text-xs text-[#7c9ea6] leading-relaxed"><?php echo esc_html($dress_code); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if (! empty($food_tips)) : ?>
                            <div class="bg-[#081c20] text-white rounded-2xl p-6 border border-white/10 shadow-md">
                                <div class="w-10 h-10 rounded-xl bg-[#09b5e2]/20 text-[#09b5e2] flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-utensils text-lg"></i>
                                </div>
                                <h3 class="font-display text-xl font-bold uppercase text-white mb-2">Local Culinary</h3>
                                <p class="text-xs text-[#7c9ea6] leading-relaxed"><?php echo esc_html($food_tips); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Optional User-Uploaded Photo Gallery -->
                <?php
                if (! empty($gallery_ids)) :
                    $g_ids = array_filter(array_map('intval', explode(',', $gallery_ids)));
                    if (! empty($g_ids)) :
                ?>
                        <div>
                            <span class="travelik-badge">VISUAL GALLERY</span>
                            <h2 class="font-display text-3xl font-bold text-[#081c20] uppercase mb-5">
                                <?php echo esc_html($dest_title); ?> <span class="text-[#09b5e2]">PHOTO GALLERY</span>
                            </h2>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                <?php foreach ($g_ids as $att_id) :
                                    $g_url = wp_get_attachment_image_url($att_id, 'large');
                                    if ($g_url) : ?>
                                        <div class="h-44 sm:h-52 rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
                                            <img src="<?php echo esc_url($g_url); ?>" alt="<?php echo esc_attr($dest_title); ?>" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                                        </div>
                                <?php endif;
                                endforeach; ?>
                            </div>
                        </div>
                <?php
                    endif;
                endif;
                ?>
                <!-- Linked Events & Experiences in this Destination -->
                <?php
                $dest_events_q = new WP_Query(
                    array(
                        'post_type'      => 'sjtours_event',
                        'posts_per_page' => 6,
                        'post_status'    => 'publish',
                        'meta_query'     => array(
                            array(
                                'key'     => '_sjtours_event_destination',
                                'value'   => $dest_title,
                                'compare' => 'LIKE',
                            ),
                        ),
                    )
                );
                if ($dest_events_q->have_posts()) :
                ?>
                    <div>
                        <div class="flex items-center justify-between gap-4 mb-6">
                            <h2 class="font-display text-3xl font-bold text-[#081c20] uppercase">
                                EVENTS &amp; EXPERIENCES IN <span class="text-[#09b5e2]"><?php echo esc_html($dest_title); ?></span>
                            </h2>
                            <a href="<?php echo esc_url(add_query_arg('destination', $dest_title, home_url('/events/'))); ?>" class="text-xs font-display font-bold uppercase tracking-wider text-[#09b5e2] hover:underline">
                                View All &rarr;
                            </a>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <?php
                            while ($dest_events_q->have_posts()) :
                                $dest_events_q->the_post();
                                $ev_id    = get_the_ID();
                                $ev_dur   = get_post_meta($ev_id, '_sjtours_event_duration', true);
                                $raw_ev_p = get_post_meta($ev_id, '_sjtours_event_price_usd', true);
                                $ev_price = ('' !== $raw_ev_p and is_numeric($raw_ev_p) and floatval($raw_ev_p) > 0) ? round(floatval($raw_ev_p)) : 0;
                                $ev_img   = get_the_post_thumbnail_url($ev_id, 'large');
                                if (empty($ev_img)) {
                                    $ev_img = $hero_img;
                                }
                            ?>
                                <a href="<?php the_permalink(); ?>" class="travelik-dark-card bg-[#081c20] p-4 group block shadow-lg">
                                    <div class="h-44 rounded-xl overflow-hidden mb-3 relative">
                                        <img src="<?php echo esc_url($ev_img); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                                        <span class="absolute bottom-2.5 left-2.5 px-3 py-1 rounded-lg bg-white/95 text-[#081c20] font-display text-xs font-bold">
                                            <?php echo $ev_price > 0 ? '$' . esc_html(number_format($ev_price)) . ' USD' : 'Custom Quote'; ?>
                                        </span>
                                    </div>
                                    <h3 class="font-display text-xl font-bold text-white uppercase group-hover:text-[#09b5e2] transition-colors"><?php the_title(); ?></h3>
                                    <div class="mt-2 flex items-center justify-between text-xs text-[#7c9ea6] relative z-10">
                                        <span><i class="fa-regular fa-clock text-[#09b5e2] mr-1"></i><?php echo esc_html(! empty($ev_dur) ? $ev_dur : 'Flexible'); ?></span>
                                        <span class="text-[#09b5e2] font-display uppercase flex items-center gap-1">VIEW EVENT <i class="fa-solid fa-arrow-right text-[10px]"></i></span>
                                    </div>
                                </a>
                            <?php
                            endwhile;
                            wp_reset_postdata();
                            ?>
                        </div>
                    </div>
                <?php endif; ?>
                <!-- Related Tours -->
                <div>
                    <h2 class="font-display text-3xl font-bold text-[#081c20] uppercase mb-6">
                        SIGNATURE TOURS VISITING <span class="text-[#09b5e2]"><?php echo esc_html($dest_title); ?></span>
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <?php
                        if ($rel_tours_q->have_posts()) :
                            while ($rel_tours_q->have_posts()) :
                                $rel_tours_q->the_post();
                                $tid  = get_the_ID();
                                $dur  = intval(get_post_meta($tid, '_sjtours_duration', true));
                                if ($dur <= 0) {
                                    $dur = 9;
                                }
                                $timg = get_the_post_thumbnail_url($tid, 'large');
                                if (empty($timg)) {
                                    $timg = get_post_meta($tid, '_sjtours_featured_image_url', true);
                                }
                        ?>
                                <a href="<?php the_permalink(); ?>" class="travelik-dark-card bg-[#081c20] p-4 group block shadow-lg">
                                    <div class="h-44 rounded-xl overflow-hidden mb-3">
                                        <img src="<?php echo esc_url($timg); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                                    </div>
                                    <h3 class="font-display text-xl font-bold text-white uppercase group-hover:text-[#09b5e2] transition-colors"><?php the_title(); ?></h3>
                                    <div class="mt-2 flex items-center justify-between text-xs text-[#7c9ea6] relative z-10">
                                        <span><i class="fa-regular fa-clock text-[#09b5e2] mr-1"></i><?php echo esc_html($dur); ?> Days (2 Relax Days)</span>
                                        <span class="text-[#09b5e2] font-display uppercase flex items-center gap-1">VIEW TOUR <i class="fa-solid fa-arrow-right text-[10px]"></i></span>
                                    </div>
                                </a>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>
            </div>

            <!-- Right Sticky Sidebar -->
            <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">
                <div class="bg-[#081c20] text-white border border-[#09b5e2]/40 rounded-3xl p-6 sm:p-8 space-y-5 shadow-2xl">
                    <span class="font-script text-[#09b5e2] text-xl block">Quick Travel Facts</span>
                    <h3 class="font-display text-2xl sm:text-3xl font-bold text-white uppercase leading-tight">
                        <?php echo esc_html($dest_title); ?> AT A GLANCE
                    </h3>

                    <div class="space-y-3 text-xs border-y border-white/10 py-4">
                        <div class="flex items-center justify-between">
                            <span class="text-[#7c9ea6]"><i class="fa-solid fa-map-pin text-[#09b5e2] mr-2"></i>Region:</span>
                            <span class="font-semibold text-white"><?php echo esc_html(! empty($region) ? $region : 'Sri Lanka'); ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#7c9ea6]"><i class="fa-regular fa-calendar-check text-[#09b5e2] mr-2"></i>Best Season:</span>
                            <span class="font-semibold text-white"><?php echo esc_html(! empty($best_time) ? $best_time : 'Year-Round'); ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#7c9ea6]"><i class="fa-solid fa-bed text-[#09b5e2] mr-2"></i>Ideal Stay:</span>
                            <span class="font-semibold text-white"><?php echo esc_html(! empty($stay) ? $stay : '1 – 2 Days'); ?></span>
                        </div>
                        <?php if (! empty($distance)) : ?>
                            <div class="flex items-center justify-between">
                                <span class="text-[#7c9ea6]"><i class="fa-solid fa-car text-[#09b5e2] mr-2"></i>Transfer:</span>
                                <span class="font-semibold text-white text-right"><?php echo esc_html($distance); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <p class="text-xs sm:text-sm text-[#7c9ea6] leading-relaxed">
                        Combine <?php echo esc_html($dest_title); ?> with other Sri Lankan highlights in a custom private chauffeur-driven itinerary.
                    </p>
                    <a href="<?php echo esc_url(home_url('/custom-tour-builder/')); ?>" class="travelik-btn-cyan w-full py-3.5 text-xs sm:text-sm">
                        <span>ADD TO CUSTOM TOUR</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    <a href="https://wa.me/94773096354?text=<?php echo rawurlencode('Hello AWELANKA Tours! I would like to plan a Sri Lanka tour visiting ' . $dest_title . '.'); ?>" target="_blank" rel="noopener" class="w-full py-3 px-4 rounded-full bg-emerald-600/20 hover:bg-emerald-600 border border-emerald-500/40 text-emerald-300 hover:text-white font-display text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition-colors">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>WHATSAPP CONCIERGE</span>
                    </a>
                </div>
            </aside>

        </div>
    </section>

<?php
endwhile;
get_footer();
