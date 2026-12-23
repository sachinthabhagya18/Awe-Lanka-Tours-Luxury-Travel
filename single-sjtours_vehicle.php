<?php
/**
 * Single Vehicle Template (single-sjtours_vehicle.php)
 * 100% USD ($) Pricing + Optional Custom Quote Support + Travelik White & Dark-Teal Layout
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();
    $vid   = get_the_ID();
    $vname = get_the_title();

    // 100% Optional USD Daily Rate (Zero fake 18000 default)
    $raw_usd = get_post_meta( $vid, '_sjtours_daily_rate_usd', true );
    if ( '' === $raw_usd or false === $raw_usd ) {
        $raw_usd = get_post_meta( $vid, '_sjtours_daily_rate', true );
    }
    $vrate = ( '' !== $raw_usd and is_numeric( $raw_usd ) and floatval( $raw_usd ) > 0 ) ? round( floatval( $raw_usd ) ) : 0;

    $vpax       = intval( get_post_meta( $vid, '_sjtours_max_passengers', true ) );
    $luggage    = get_post_meta( $vid, '_sjtours_luggage_capacity', true );
    $vtype      = get_post_meta( $vid, '_sjtours_vehicle_type', true );
    $ac_status  = get_post_meta( $vid, '_sjtours_ac_status', true );
    $features_r = get_post_meta( $vid, '_sjtours_features', true );

    if ( $vpax <= 0 ) {
        $vpax = 4;
    }
    if ( empty( $luggage ) ) {
        $luggage = '3 Large Suitcases + 2 Cabin Bags';
    }
    if ( empty( $vtype ) ) {
        $vtype = 'Private Tourist Vehicle';
    }
    if ( empty( $ac_status ) ) {
        $ac_status = 'Dual-Zone Climate A/C';
    }

    $features_list = array();
    if ( is_array( $features_r ) ) {
        $features_list = array_filter( array_map( 'trim', $features_r ) );
    } elseif ( is_string( $features_r ) and ! empty( trim( $features_r ) ) ) {
        $features_list = array_filter( array_map( 'trim', explode( "\n", $features_r ) ) );
    }
    if ( empty( $features_list ) ) {
        $features_list = array(
            'English-Speaking SLTDA Approved Tourist Chauffeur',
            'All Vehicle Fuel & Sri Lanka Expressway Tolls Included',
            'Chauffeur Accommodation & Meals Included',
            'Airport Pickup & Departure Transfer Included',
            'Complimentary Bottled Mineral Water Daily',
            'Comprehensive Passenger & Tourist Insurance',
        );
    }

    $vimg = get_the_post_thumbnail_url( $vid, 'full' );
    if ( empty( $vimg ) ) {
        $vimg = get_post_meta( $vid, '_sjtours_featured_image_url', true );
    }
    if ( empty( $vimg ) ) {
        $vimg = 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1400&q=85';
    }
    ?>

    <!-- HERO BANNER -->
    <section class="relative py-20 md:py-24 bg-[#081c20] border-b border-slate-200" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.72) 0%, rgba(8,28,32,0.92) 100%), url('<?php echo esc_url( $vimg ); ?>'); background-size: cover; background-position: center;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="travelik-badge">CHAUFFEUR FLEET &bull; <?php echo esc_html( strtoupper( $vtype ) ); ?></span>
            <h1 class="font-display text-4xl sm:text-6xl font-bold text-white uppercase mt-1"><?php echo esc_html( $vname ); ?></h1>
            <p class="text-sm text-[#09b5e2] font-display uppercase tracking-widest mt-3">
                <?php if ( $vrate > 0 ) : ?>
                    Official Daily Rate: $<?php echo esc_html( number_format( $vrate ) ); ?> USD / Day &bull; Up to <?php echo esc_html( $vpax ); ?> Passengers
                <?php else : ?>
                    Official Rate: Custom Quote &bull; Up to <?php echo esc_html( $vpax ); ?> Passengers
                <?php endif; ?>
            </p>
        </div>
    </section>

    <!-- VEHICLE DETAILS & BOOKING CALCULATOR -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800 sjt-white-page">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <!-- Left Column: Image, Specs & Features -->
            <div class="lg:col-span-7 space-y-6">
                <div class="h-80 sm:h-96 rounded-3xl overflow-hidden border border-slate-200 shadow-lg bg-slate-100 relative">
                    <img src="<?php echo esc_url( $vimg ); ?>" alt="<?php echo esc_attr( $vname ); ?>" class="w-full h-full object-cover" />
                    <div class="absolute bottom-4 left-4 px-4 py-2 rounded-xl bg-[#081c20]/90 text-white font-display text-sm font-bold uppercase tracking-wider border border-white/15 shadow-lg">
                        <?php if ( $vrate > 0 ) : ?>
                            <span class="text-[#09b5e2]">$<?php echo esc_html( number_format( $vrate ) ); ?> USD</span> / Day
                        <?php else : ?>
                            <span class="text-[#09b5e2]">Custom Quote</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="bg-slate-50 rounded-3xl border border-slate-200 p-6 sm:p-8 space-y-6">
                    <div>
                        <span class="travelik-badge">SPECIFICATIONS</span>
                        <h2 class="font-display text-3xl font-bold text-[#081c20] uppercase">VEHICLE DETAILS &amp; INCLUSIONS</h2>
                    </div>

                    <div class="text-sm text-slate-600 leading-relaxed space-y-3">
                        <?php
                        $v_content = get_the_content();
                        if ( ! empty( trim( wp_strip_all_tags( $v_content ) ) ) ) {
                            the_content();
                        } else {
                            echo '<p>Travel across Sri Lanka in comfort and safety aboard our <strong class="text-[#081c20]">' . esc_html( $vname ) . '</strong>. Driven by a courteous, licensed English-speaking chauffeur-guide, this vehicle is ideal for up to ' . esc_html( $vpax ) . ' passengers with ample luggage space.</p>';
                        }
                        ?>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 text-xs">
                        <div class="p-4 rounded-2xl bg-white border border-slate-200 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-[#09b5e2]/15 text-[#09b5e2] flex items-center justify-center text-sm shrink-0">
                                <i class="fa-solid fa-users"></i>
                            </span>
                            <div>
                                <span class="text-slate-400 block uppercase text-[10px] font-bold">Passenger Capacity</span>
                                <strong class="text-[#081c20] text-sm">Up to <?php echo esc_html( $vpax ); ?> Passengers</strong>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-white border border-slate-200 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-[#09b5e2]/15 text-[#09b5e2] flex items-center justify-center text-sm shrink-0">
                                <i class="fa-solid fa-dollar-sign"></i>
                            </span>
                            <div>
                                <span class="text-slate-400 block uppercase text-[10px] font-bold">Chauffeur Daily Rate (USD)</span>
                                <strong class="text-[#081c20] text-sm">
                                    <?php echo $vrate > 0 ? '$' . esc_html( number_format( $vrate ) ) . ' USD / Day' : 'Custom Quote'; ?>
                                </strong>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-white border border-slate-200 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-[#09b5e2]/15 text-[#09b5e2] flex items-center justify-center text-sm shrink-0">
                                <i class="fa-solid fa-suitcase-rolling"></i>
                            </span>
                            <div>
                                <span class="text-slate-400 block uppercase text-[10px] font-bold">Luggage Capacity</span>
                                <strong class="text-[#081c20] text-sm"><?php echo esc_html( $luggage ); ?></strong>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-white border border-slate-200 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-[#09b5e2]/15 text-[#09b5e2] flex items-center justify-center text-sm shrink-0">
                                <i class="fa-solid fa-snowflake"></i>
                            </span>
                            <div>
                                <span class="text-slate-400 block uppercase text-[10px] font-bold">Climate Control</span>
                                <strong class="text-[#081c20] text-sm"><?php echo esc_html( $ac_status ); ?></strong>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-200">
                        <h3 class="font-display text-xl font-bold text-[#081c20] uppercase mb-3">WHAT IS INCLUDED WITH THIS VEHICLE</h3>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs text-slate-700">
                            <?php foreach ( $features_list as $feat ) : ?>
                                <li class="flex items-start gap-2">
                                    <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5 shrink-0"></i>
                                    <span><?php echo esc_html( $feat ); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky USD Booking & Inquiry Form -->
            <aside class="lg:col-span-5 lg:sticky lg:top-28 bg-[#081c20] text-white rounded-3xl p-6 sm:p-8 shadow-2xl border border-[#09b5e2]/40 space-y-4">
                <div class="pb-3 border-b border-white/10">
                    <span class="text-xs font-display uppercase tracking-widest text-[#09b5e2] block">INSTANT CHAUFFEUR QUOTE (USD)</span>
                    <h3 class="font-display text-2xl font-bold uppercase mt-0.5">BOOK <?php echo esc_html( $vname ); ?></h3>
                </div>

                <form id="sjt-veh-single-form" class="space-y-3.5">
                    <input type="hidden" name="action" value="sjtours_send_custom_form" />
                    <input type="hidden" name="form_source" value="Single Vehicle Page (USD)" />
                    <input type="hidden" name="vehicle" value="<?php echo esc_attr( $vname ); ?>" />
                    <input type="hidden" name="tour" value="Chauffeur Vehicle Hire (<?php echo esc_attr( $vname ); ?>)" />
                    <input type="hidden" name="estimated_total" id="sjt-v-est" value="" />
                    <input type="hidden" name="sjt_form_ts" value="<?php echo esc_attr( time() ); ?>" />
                    <div style="position:absolute;left:-9999px;top:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                        <input type="text" name="sjt_hp_website" value="" tabindex="-1" autocomplete="off" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] text-[#7c9ea6] uppercase tracking-wider mb-1">Number of Days</label>
                            <input type="number" name="duration" id="sjt-v-days" min="1" max="45" value="9" class="w-full bg-[#102a30] border border-white/15 rounded-xl px-4 py-2.5 text-sm text-white font-bold" />
                        </div>
                        <div>
                            <label class="block text-[11px] text-[#7c9ea6] uppercase tracking-wider mb-1">Passengers (Pax)</label>
                            <select name="pax" id="sjt-v-pax" class="w-full bg-[#102a30] border border-white/15 rounded-xl px-3 py-2.5 text-xs sm:text-sm text-white font-bold">
                                <?php for ( $p = 1; $p <= max( 1, $vpax ); $p++ ) : ?>
                                    <option value="<?php echo esc_attr( $p ); ?>" <?php selected( $p, min( 2, $vpax ) ); ?>>
                                        <?php echo esc_html( $p . ( 1 === $p ? ' Passenger' : ' Passengers' ) ); ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-[#102a30] border border-[#09b5e2]/40">
                        <div class="flex items-center justify-between text-xs text-[#7c9ea6] mb-1">
                            <span>Estimated Transport Total (USD):</span>
                            <span id="sjt-v-formula" class="text-white font-medium">
                                <?php echo $vrate > 0 ? '$' . esc_html( number_format( $vrate ) ) . ' USD/day &times; 9 Days' : 'Custom Quote'; ?>
                            </span>
                        </div>
                        <span id="sjt-v-total" class="font-display text-3xl font-bold text-[#09b5e2] block">
                            <?php echo $vrate > 0 ? '$' . esc_html( number_format( $vrate * 9 ) ) . ' USD' : 'Custom Quote'; ?>
                        </span>
                        <span class="text-[11px] text-emerald-300 flex items-center gap-1.5 mt-1.5">
                            <i class="fa-solid fa-circle-check"></i> Includes Chauffeur, Fuel &amp; Insurance
                        </span>
                    </div>

                    <div>
                        <label class="block text-[11px] text-[#7c9ea6] uppercase tracking-wider mb-1">Arrival / Pickup Date</label>
                        <input type="date" name="travel_date" class="w-full bg-[#102a30] border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white" />
                    </div>

                    <input type="text" name="name" required placeholder="Your Full Name *" class="w-full bg-[#102a30] border border-white/15 rounded-xl px-4 py-2.5 text-xs sm:text-sm text-white placeholder-[#7c9ea6]" />
                    <input type="email" name="email" required placeholder="Your Email Address *" class="w-full bg-[#102a30] border border-white/15 rounded-xl px-4 py-2.5 text-xs sm:text-sm text-white placeholder-[#7c9ea6]" />
                    <input type="text" name="phone" required placeholder="WhatsApp / Phone Number *" class="w-full bg-[#102a30] border border-white/15 rounded-xl px-4 py-2.5 text-xs sm:text-sm text-white placeholder-[#7c9ea6]" />

                    <textarea name="message" rows="2" placeholder="Pickup location (e.g. CMB Airport), places you wish to visit, or questions..." class="w-full bg-[#102a30] border border-white/15 rounded-xl px-4 py-2 text-xs text-white placeholder-[#7c9ea6]"></textarea>

                    <?php if ( function_exists( 'sjtours_render_antispam_fields' ) ) { sjtours_render_antispam_fields(); } ?>

                    <button type="submit" id="sjt-v-btn" class="travelik-btn-cyan w-full py-3.5 text-sm shadow-lg">
                        <span>REQUEST VEHICLE BOOKING</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                    <div id="sjt-v-resp" class="hidden p-3 rounded-xl text-xs"></div>
                </form>

                <div class="pt-3 border-t border-white/10">
                    <a id="sjt-v-wa-btn" href="https://wa.me/94773096354?text=<?php echo rawurlencode( 'Hello AWELANKA Tours! I would like to book / inquire about ' . $vname . '.' ); ?>" target="_blank" rel="noopener" class="w-full py-3 px-4 rounded-full bg-emerald-600/20 hover:bg-emerald-600 border border-emerald-500/40 text-emerald-300 hover:text-white font-display text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition-colors">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>WHATSAPP ABOUT THIS VEHICLE</span>
                    </a>
                </div>
            </aside>

        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var rate = <?php echo intval( $vrate ); ?>;
        var vName = <?php echo wp_json_encode( $vname ); ?>;
        var daysEl = document.getElementById('sjt-v-days');
        var paxEl = document.getElementById('sjt-v-pax');
        var formulaEl = document.getElementById('sjt-v-formula');
        var totalEl = document.getElementById('sjt-v-total');
        var estInput = document.getElementById('sjt-v-est');
        var waBtn = document.getElementById('sjt-v-wa-btn');
        var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;

        function calcV() {
            var d = parseInt(daysEl ? daysEl.value : 9, 10);
            if (isNaN(d) ? true : (d < 1)) {
                d = 1;
            }
            var pax = paxEl ? paxEl.value : '2';

            if (rate > 0) {
                var tot = d * rate;
                var totStr = '$' + tot.toLocaleString() + ' USD';
                if (formulaEl) {
                    formulaEl.textContent = '$' + rate.toLocaleString() + ' USD/day × ' + d + (d === 1 ? ' Day' : ' Days');
                }
                if (totalEl) {
                    totalEl.textContent = totStr;
                }
                if (estInput) {
                    estInput.value = totStr + ' ($' + rate.toLocaleString() + ' USD/day × ' + d + ' Days, ' + pax + ' Pax)';
                }
                if (waBtn) {
                    var msg = 'Hello AWELANKA Tours! I would like to book ' + vName + ' for ' + d + ' Days (' + pax + ' Pax). Estimated Transport Total: ' + totStr;
                    waBtn.setAttribute('href', 'https://wa.me/94773096354?text=' + encodeURIComponent(msg));
                }
            } else {
                if (formulaEl) {
                    formulaEl.textContent = d + (d === 1 ? ' Day' : ' Days') + ' (' + pax + ' Pax)';
                }
                if (totalEl) {
                    totalEl.textContent = 'Custom Quote';
                }
                if (estInput) {
                    estInput.value = 'Custom Quote (' + d + ' Days, ' + pax + ' Pax)';
                }
                if (waBtn) {
                    var cMsg = 'Hello AWELANKA Tours! I would like to request a custom quote for ' + vName + ' for ' + d + ' Days (' + pax + ' Pax).';
                    waBtn.setAttribute('href', 'https://wa.me/94773096354?text=' + encodeURIComponent(cMsg));
                }
            }
        }

        if (daysEl) daysEl.addEventListener('input', calcV);
        if (paxEl) paxEl.addEventListener('change', calcV);
        calcV();

        var form = document.getElementById('sjt-veh-single-form');
        var btn = document.getElementById('sjt-v-btn');
        var resp = document.getElementById('sjt-v-resp');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                calcV();
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>SENDING REQUEST...</span>';
                var fd = new FormData(form);
                fetch(ajaxUrl, { method: 'POST', body: fd })
                    .then(function(r) { return r.json(); })
                    .then(function(res) {
                        btn.disabled = false;
                        btn.innerHTML = '<span>REQUEST VEHICLE BOOKING</span><i class="fa-solid fa-arrow-right text-xs"></i>';
                        if (resp) {
                            resp.classList.remove('hidden');
                            if (res.success) {
                                resp.className = 'p-3 rounded-xl text-xs bg-emerald-500/20 text-emerald-200 border border-emerald-400/40';
                                resp.textContent = res.data.message;
                                form.reset();
                                calcV();
                            } else {
                                resp.className = 'p-3 rounded-xl text-xs bg-rose-500/20 text-rose-200 border border-rose-400/40';
                                resp.textContent = (res.data && res.data.message) ? res.data.message : 'Error sending request.';
                            }
                        }
                    })
                    .catch(function() {
                        btn.disabled = false;
                        btn.innerHTML = '<span>REQUEST VEHICLE BOOKING</span><i class="fa-solid fa-arrow-right text-xs"></i>';
                    });
            });
        }
    });
    </script>

<?php
endwhile;
get_footer();