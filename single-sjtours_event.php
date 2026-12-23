<?php

/**
 * Single Event Template (single-sjtours_event.php)
 * Displays Full Event Details, Linked Destination, Gallery, Highlights & Optional USD ($) Calculator
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $event_id      = get_the_ID();
    $event_title   = get_the_title();
    $dest_name     = get_post_meta($event_id, '_sjtours_event_destination', true);
    $raw_price     = get_post_meta($event_id, '_sjtours_event_price_usd', true);
    $price_usd     = ('' !== $raw_price and is_numeric($raw_price) and floatval($raw_price) > 0) ? round(floatval($raw_price)) : 0;
    $price_type    = get_post_meta($event_id, '_sjtours_event_price_type', true);
    if (empty($price_type)) {
        $price_type = 'per_person';
    }

    $duration      = get_post_meta($event_id, '_sjtours_event_duration', true);
    $category      = get_post_meta($event_id, '_sjtours_event_category', true);
    $schedule      = get_post_meta($event_id, '_sjtours_event_schedule', true);
    $meeting_point = get_post_meta($event_id, '_sjtours_event_meeting_point', true);
    $badge         = get_post_meta($event_id, '_sjtours_event_badge', true);
    $notes         = get_post_meta($event_id, '_sjtours_event_notes', true);
    $gallery_ids   = get_post_meta($event_id, '_sjtours_event_gallery_ids', true);

    $highlights = get_post_meta($event_id, '_sjtours_event_highlights', true);
    if (! is_array($highlights)) {
        $highlights = array();
    }

    $inclusions = get_post_meta($event_id, '_sjtours_event_inclusions', true);
    if (! is_array($inclusions)) {
        $inclusions = array();
    }

    $hero_img = get_the_post_thumbnail_url($event_id, 'full');
    if (empty($hero_img)) {
        $hero_img = get_post_meta($event_id, '_sjtours_featured_image_url', true);
    }
    if (empty($hero_img)) {
        $hero_img = 'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=1920&q=85';
    }

    // Find Linked Destination Post URL if it exists
    $dest_link = home_url('/destinations/');
    if (! empty($dest_name)) {
        $dest_post = get_page_by_title($dest_name, OBJECT, 'sjtours_destination');
        if ($dest_post and 'publish' === $dest_post->post_status) {
            $dest_link = get_permalink($dest_post->ID);
        }
    }
?>

    <!-- 1. EVENT HERO BANNER -->
    <section class="relative py-20 md:py-28 bg-[#081c20] overflow-hidden border-b border-slate-200" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.6) 0%, rgba(8,28,32,0.88) 100%), url('<?php echo esc_url($hero_img); ?>'); background-size: cover; background-position: center;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="travelik-badge"><?php echo esc_html(! empty($category) ? $category : 'SRI LANKA EXPERIENCE'); ?></span>
            <h1 class="font-display text-5xl sm:text-6xl font-bold text-white uppercase tracking-wide mt-1 leading-none">
                <?php echo esc_html($event_title); ?>
            </h1>
            <div class="mt-4 inline-flex flex-wrap items-center justify-center gap-4 px-5 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs text-white">
                <?php if (! empty($dest_name)) : ?>
                    <a href="<?php echo esc_url($dest_link); ?>" class="flex items-center gap-1.5 text-[#09b5e2] font-bold hover:underline">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Destination: <?php echo esc_html($dest_name); ?></span>
                    </a>
                    <span>&bull;</span>
                <?php endif; ?>
                <?php if (! empty($duration)) : ?>
                    <span class="flex items-center gap-1.5">
                        <i class="fa-regular fa-clock text-[#09b5e2]"></i>
                        <span><?php echo esc_html($duration); ?></span>
                    </span>
                    <span>&bull;</span>
                <?php endif; ?>
                <a href="<?php echo esc_url(home_url('/events/')); ?>" class="text-white hover:text-[#09b5e2] font-display uppercase tracking-wider flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> All Events
                </a>
            </div>
        </div>
    </section>

    <!-- 2. MAIN CONTENT & BOOKING SIDEBAR -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800 sjt-white-page">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <!-- Left Column (Cols 1-8) -->
            <div class="lg:col-span-8 space-y-10">

                <!-- Featured Event Photo -->
                <div class="h-80 sm:h-96 rounded-3xl overflow-hidden border border-slate-200 shadow-lg">
                    <img src="<?php echo esc_url($hero_img); ?>" alt="<?php echo esc_attr($event_title); ?>" class="w-full h-full object-cover" />
                </div>

                <!-- Quick Meta Strip -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 bg-slate-50 border border-slate-200 rounded-3xl p-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase text-slate-400 block">Destination</span>
                        <a href="<?php echo esc_url($dest_link); ?>" class="font-display text-lg font-bold text-[#09b5e2] uppercase hover:underline">
                            <?php echo esc_html(! empty($dest_name) ? $dest_name : 'Sri Lanka'); ?>
                        </a>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase text-slate-400 block">Duration</span>
                        <span class="font-display text-lg font-bold text-[#081c20] uppercase">
                            <?php echo esc_html(! empty($duration) ? $duration : 'Flexible'); ?>
                        </span>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase text-slate-400 block">Schedule</span>
                        <span class="font-display text-lg font-bold text-[#081c20] uppercase">
                            <?php echo esc_html(! empty($schedule) ? $schedule : 'Daily'); ?>
                        </span>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase text-slate-400 block">Price (USD)</span>
                        <span class="font-display text-lg font-bold text-[#09b5e2] uppercase">
                            <?php
                            if ($price_usd > 0) {
                                echo '$' . esc_html(number_format($price_usd)) . ' USD' . ('flat' === $price_type ? ' (Group)' : ' / Pax');
                            } else {
                                echo 'Custom Quote';
                            }
                            ?>
                        </span>
                    </div>
                </div>

                <!-- Event Overview -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-9 shadow-sm space-y-4">
                    <span class="travelik-badge">EVENT OVERVIEW</span>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase">
                        ABOUT <span class="text-[#09b5e2]"><?php echo esc_html($event_title); ?></span>
                    </h2>
                    <div class="text-sm sm:text-base text-slate-600 leading-relaxed space-y-4">
                        <?php the_content(); ?>
                    </div>
                </div>

                <!-- Highlights & Inclusions -->
                <?php if (! empty($highlights) or ! empty($inclusions)) : ?>
                    <div class="bg-[#081c20] text-white rounded-3xl p-6 sm:p-9 shadow-xl grid grid-cols-1 md:grid-cols-2 gap-8">
                        <?php if (! empty($highlights)) : ?>
                            <div>
                                <h3 class="font-display text-2xl font-bold text-white uppercase mb-4">
                                    EVENT <span class="text-[#09b5e2]">HIGHLIGHTS</span>
                                </h3>
                                <div class="space-y-3">
                                    <?php foreach ($highlights as $hl) : ?>
                                        <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-[#102a30] border border-white/10">
                                            <i class="fa-solid fa-check text-[#09b5e2] mt-1 text-xs"></i>
                                            <span class="text-xs sm:text-sm text-white"><?php echo esc_html($hl); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (! empty($inclusions)) : ?>
                            <div>
                                <h3 class="font-display text-2xl font-bold text-white uppercase mb-4">
                                    WHAT IS <span class="text-[#09b5e2]">INCLUDED</span>
                                </h3>
                                <div class="space-y-3">
                                    <?php foreach ($inclusions as $inc) : ?>
                                        <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-[#102a30] border border-white/10">
                                            <i class="fa-solid fa-circle-check text-emerald-400 mt-1 text-xs"></i>
                                            <span class="text-xs sm:text-sm text-white"><?php echo esc_html($inc); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Event Photo Gallery -->
                <?php
                $g_ids = ! empty($gallery_ids) ? array_filter(array_map('intval', explode(',', $gallery_ids))) : array();
                if (! empty($g_ids)) :
                ?>
                    <div class="space-y-4">
                        <h3 class="font-display text-3xl font-bold text-[#081c20] uppercase">
                            EVENT <span class="text-[#09b5e2]">GALLERY</span>
                        </h3>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            <?php foreach ($g_ids as $att_id) :
                                $img_url = wp_get_attachment_image_url($att_id, 'large');
                                if (! $img_url) {
                                    continue;
                                }
                            ?>
                                <div class="h-48 rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
                                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($event_title); ?>" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (! empty($notes)) : ?>
                    <div class="bg-sky-50 border border-[#09b5e2]/30 rounded-3xl p-6 space-y-2">
                        <h3 class="font-display text-xl font-bold text-[#081c20] uppercase">IMPORTANT INFORMATION &amp; TIPS</h3>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed"><?php echo nl2br(esc_html($notes)); ?></p>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Right Sidebar: Direct Links to Plan My Trip & Tour Packages (No Form) -->
            <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">
                <div class="bg-[#081c20] text-white border border-[#09b5e2]/40 rounded-3xl p-6 sm:p-8 space-y-5 shadow-2xl">
                    <div class="pb-4 border-b border-white/10">
                        <span class="text-[11px] font-display uppercase tracking-widest text-[#09b5e2] block">EXPERIENCE THIS EVENT</span>
                        <h3 class="font-display text-2xl sm:text-3xl font-bold text-white uppercase mt-1 leading-tight">
                            <?php echo esc_html($event_title); ?>
                        </h3>
                    </div>

                    <div class="p-4 rounded-2xl bg-[#102a30] border border-[#09b5e2]/40 space-y-1">
                        <span class="text-[10px] font-display uppercase tracking-widest text-[#09b5e2] block">EVENT RATE (USD)</span>
                        <div class="font-display text-3xl font-bold text-white">
                            <?php
                            if ($price_usd > 0) {
                                echo '$' . esc_html(number_format($price_usd)) . ' USD' . ('flat' === $price_type ? ' (Per Group)' : ' / Person');
                            } else {
                                echo 'Custom Quote';
                            }
                            ?>
                        </div>
                        <?php if (! empty($dest_name)) : ?>
                            <span class="text-xs text-[#9ec2ca] block">Location: <?php echo esc_html($dest_name); ?></span>
                        <?php endif; ?>
                    </div>

                    <p class="text-xs sm:text-sm text-[#9ec2ca] leading-relaxed">
                        Include <strong><?php echo esc_html($event_title); ?></strong> in your custom Sri Lanka itinerary or combine it with one of our signature chauffeur-guided tour packages.
                    </p>

                    <div class="space-y-3 pt-1">
                        <a href="<?php echo esc_url(add_query_arg(array('dest' => $dest_name, 'event_id' => $event_id), home_url('/custom-tour-builder/'))); ?>" class="travelik-btn-cyan w-full py-4 text-xs sm:text-sm flex items-center justify-center gap-2 shadow-xl">
                            <span>ADD TO PLAN MY TRIP</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>

                        <a href="<?php echo esc_url(home_url('/tours/')); ?>" class="w-full py-3.5 px-5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white font-display font-bold text-xs sm:text-sm uppercase tracking-wider flex items-center justify-center gap-2 transition-colors">
                            <span>EXPLORE TOUR PACKAGES</span>
                            <i class="fa-solid fa-route text-xs text-[#09b5e2]"></i>
                        </a>
                    </div>
                </div>
            </aside>

        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var basePriceUsd = <?php echo intval($price_usd); ?>;
            var priceType = <?php echo wp_json_encode($price_type); ?>;
            var paxInput = document.getElementById('sjt-ev-pax');
            var totalEl = document.getElementById('sjt-ev-live-total');
            var subEl = document.getElementById('sjt-ev-live-sub');
            var estInput = document.getElementById('sjt-ev-est-input');

            function recalcEvent() {
                var pax = parseInt(paxInput ? paxInput.value : 2, 10);
                if (isNaN(pax) ? true : (pax < 1)) pax = 1;
                if (basePriceUsd > 0) {
                    if (priceType === 'flat') {
                        totalEl.textContent = '$' + basePriceUsd.toLocaleString() + ' USD';
                        subEl.textContent = 'Flat group rate for ' + pax + (pax === 1 ? ' Person' : ' Persons');
                        if (estInput) estInput.value = '$' + basePriceUsd.toLocaleString() + ' USD (Flat Rate)';
                    } else {
                        var tot = basePriceUsd * pax;
                        totalEl.textContent = '$' + tot.toLocaleString() + ' USD';
                        subEl.textContent = '$' + basePriceUsd.toLocaleString() + ' USD × ' + pax + (pax === 1 ? ' Person' : ' Persons');
                        if (estInput) estInput.value = '$' + tot.toLocaleString() + ' USD ($' + basePriceUsd + ' × ' + pax + ' Pax)';
                    }
                } else {
                    totalEl.textContent = 'Custom Quote';
                    subEl.textContent = 'Tailored USD quote for ' + pax + (pax === 1 ? ' Person' : ' Persons');
                    if (estInput) estInput.value = 'Custom Quote (USD)';
                }
            }
            if (paxInput) paxInput.addEventListener('input', recalcEvent);
            recalcEvent();

            var form = document.getElementById('sjt-single-event-form');
            var btn = document.getElementById('sjt-ev-submit-btn');
            var resp = document.getElementById('sjt-ev-resp');
            var ajaxUrl = <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>;
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    recalcEvent();
                    btn.disabled = true;
                    var fd = new FormData(form);
                    fetch(ajaxUrl, {
                            method: 'POST',
                            body: fd
                        })
                        .then(function(r) {
                            return r.json();
                        })
                        .then(function(res) {
                            btn.disabled = false;
                            if (resp) {
                                resp.classList.remove('hidden');
                                resp.className = res.success ? 'p-3 rounded-xl text-xs bg-emerald-500/20 text-emerald-200 border border-emerald-400/40' : 'p-3 rounded-xl text-xs bg-rose-500/20 text-rose-200';
                                resp.textContent = (res.data && res.data.message) ? res.data.message : 'Submitted.';
                            }
                        });
                });
            }
        });
    </script>

<?php
endwhile;
get_footer();
