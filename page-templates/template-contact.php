<?php
/**
 * Template Name: Contact Us (Travelik Style)
 * Description: Exact Travelik Contact Us Page (Matches Video 01:01 - 01:05 contact.html 100%)
 * - Scenic Mountain Breadcrumb Hero Banner
 * - Overlapping Electric Cyan 3-Column Contact Card (OFFICE ADDRESS / MAKE A CALL / 24/7 SUPPORTS)
 * - Dark Teal Section with Google Map on Left & Crisp White Rounded "CONTACT WITH US" Form Card on Right
 * - Native AJAX Submission to CRM & HTML Email Engine
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

// Query Tours & Vehicles dynamically for optional selection
$tours_q = new WP_Query( array(
    'post_type'      => 'sjtours_tour',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'ASC',
) );

$vehicles_q = new WP_Query( array(
    'post_type'      => 'sjtours_vehicle',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order date',
    'order'          => 'ASC',
) );
?>

<!-- 1. SCENIC MOUNTAIN BREADCRUMB HERO BANNER (Matches Video 01:01) -->
<section class="relative py-24 md:py-32 bg-[#081c20] overflow-hidden" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.55) 0%, rgba(8,28,32,0.75) 100%), url('https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=1920&q=85'); background-size: cover; background-position: center;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-[#081c20] bg-white/85 backdrop-blur-md inline-block px-8 py-2 rounded-2xl uppercase tracking-wide leading-none shadow-lg">
            CONTACT
        </h1>
        <div class="mt-4 flex items-center justify-center gap-2 text-xs font-display uppercase tracking-widest text-white">
            <i class="fa-solid fa-house text-[#09b5e2]"></i>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#09b5e2]">Home</a>
            <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
            <span>Contact</span>
        </div>
    </div>
</section>

<!-- 2. WHITE STRIP WITH ELECTRIC CYAN 3-COLUMN CONTACT INFO BOX (Matches Video 01:02 100%!) -->
<section class="py-14 px-4 sm:px-6 lg:px-8 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="bg-gradient-to-r from-[#0693ba] via-[#09b5e2] to-[#12c2f0] rounded-3xl p-8 sm:p-12 shadow-2xl grid grid-cols-1 md:grid-cols-3 gap-8 text-center text-white relative overflow-hidden">

            <!-- Col 1: OFFICE ADDRESS -->
            <div class="flex flex-col items-center space-y-3 md:border-r border-white/25 md:pr-6">
                <span class="w-14 h-14 rounded-full border-2 border-white/70 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-location-dot"></i>
                </span>
                <h2 class="font-display text-2xl font-bold uppercase tracking-wide">OFFICE ADDRESS</h2>
                <p class="text-xs sm:text-sm text-white/95 leading-relaxed">
                    Colombo &amp; Islandwide Operations<br>Sri Lanka (awelanka.com)
                </p>
            </div>

            <!-- Col 2: MAKE A CALL -->
            <div class="flex flex-col items-center space-y-3 md:border-r border-white/25 md:px-6">
                <span class="w-14 h-14 rounded-full border-2 border-white/70 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-phone-volume"></i>
                </span>
                <h2 class="font-display text-2xl font-bold uppercase tracking-wide">MAKE A CALL</h2>
                <p class="text-xs sm:text-sm text-white/95 leading-relaxed">
                    <a href="tel:+94773096354" class="hover:underline block font-semibold">+94 77 309 6354 (WhatsApp)</a>
                    <a href="tel:+94778883851" class="hover:underline block font-semibold">+94 77 888 3851 (Hotline)</a>
                </p>
            </div>

            <!-- Col 3: 24/7 SUPPORTS -->
            <div class="flex flex-col items-center space-y-3 md:pl-6">
                <span class="w-14 h-14 rounded-full border-2 border-white/70 flex items-center justify-center text-xl">
                    <i class="fa-regular fa-envelope"></i>
                </span>
                <h2 class="font-display text-2xl font-bold uppercase tracking-wide">24/7 SUPPORTS</h2>
                <p class="text-xs sm:text-sm text-white/95 leading-relaxed">
                    <a href="mailto:awelanka@gmail.com" class="hover:underline block">awelanka@gmail.com</a>
                    <a href="https://wa.me/94773096354" target="_blank" rel="noopener" class="hover:underline block">WhatsApp Live Desk</a>
                </p>
            </div>

        </div>
    </div>
</section>

<!-- 3. DARK TEAL SECTION WITH MAP ON LEFT & CRISP WHITE ROUNDED "CONTACT WITH US" CARD ON RIGHT (Matches Video 01:03 - 01:04 100%!) -->
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-[#081c20]">
    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

        <!-- Left Column (Cols 1-6): Interactive Sri Lanka Map Embed -->
        <div class="lg:col-span-6 h-[460px] sm:h-[540px] rounded-2xl overflow-hidden border border-white/15 shadow-2xl">
            <iframe
                title="AWELANKA Tours Sri Lanka Map"
                src="https://www.openstreetmap.org/export/embed.html?bbox=79.5%2C5.8%2C82.0%2C9.9&amp;layer=mapnik"
                class="w-full h-full border-0"
                loading="lazy">
            </iframe>
        </div>

        <!-- Right Column (Cols 7-12): Crisp White Rounded "CONTACT WITH US" Form Card (Matches Video 01:04!) -->
        <div class="lg:col-span-6 bg-white text-slate-800 rounded-[28px] p-7 sm:p-10 shadow-2xl sjt-white-page">
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#081c20] uppercase text-center mb-6">
                CONTACT WITH US
            </h2>

            <form id="sjt-contact-page-form" class="space-y-4">
                <input type="hidden" name="action" value="sjtours_send_custom_form" />
                <input type="hidden" name="form_source" value="Contact Us Page" />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" name="name" required placeholder="Your Name *" class="w-full bg-white border border-slate-200 rounded-full px-5 py-3 text-xs sm:text-sm text-slate-800 placeholder-slate-400" />
                    <input type="text" name="phone" required placeholder="Phone / WhatsApp No. *" class="w-full bg-white border border-slate-200 rounded-full px-5 py-3 text-xs sm:text-sm text-slate-800 placeholder-slate-400" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="email" name="email" required placeholder="Enter E-Mail *" value="<?php echo isset( $_GET['email'] ) ? esc_attr( sanitize_email( wp_unslash( $_GET['email'] ) ) ) : ''; ?>" class="w-full bg-white border border-slate-200 rounded-full px-5 py-3 text-xs sm:text-sm text-slate-800 placeholder-slate-400" />
                    <input type="text" name="country" placeholder="Your Country" class="w-full bg-white border border-slate-200 rounded-full px-5 py-3 text-xs sm:text-sm text-slate-800 placeholder-slate-400" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <select name="tour" class="w-full bg-white border border-slate-200 rounded-full px-5 py-3 text-xs sm:text-sm text-slate-700">
                        <option value="General Inquiry / Custom Quote">Select Tour Package (Optional)</option>
                        <?php
                        if ( $tours_q->have_posts() ) :
                            while ( $tours_q->have_posts() ) :
                                $tours_q->the_post();
                                ?>
                                <option value="<?php the_title_attribute(); ?>"><?php the_title(); ?></option>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </select>

                    <select name="vehicle" class="w-full bg-white border border-slate-200 rounded-full px-5 py-3 text-xs sm:text-sm text-slate-700">
                        <option value="Not Specified">Select Vehicle (Optional)</option>
                        <?php
                        if ( $vehicles_q->have_posts() ) :
                            while ( $vehicles_q->have_posts() ) :
                                $vehicles_q->the_post();
                                $vrate = intval( get_post_meta( get_the_ID(), '_sjtours_daily_rate', true ) );
                                ?>
                                <option value="<?php the_title_attribute(); ?>"><?php echo esc_html( get_the_title() . ' ($ ' . number_format( $vrate ) . '/d)' ); ?></option>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </select>
                </div>

                <div>
                    <textarea name="message" rows="4" required placeholder="Write Message, Travel Dates, Number of Travellers &amp; Special Requests..." class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-3.5 text-xs sm:text-sm text-slate-800 placeholder-slate-400"></textarea>
                </div>

                <div>
                    <button type="submit" id="sjt-contact-submit-btn" class="travelik-btn-cyan px-8 py-3.5 text-xs sm:text-sm">
                        <span>SEND MESSAGE</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </div>

                <div id="sjt-contact-response" class="hidden p-4 rounded-2xl text-xs font-medium"></div>
            </form>
        </div>

    </div>
</section>

<!-- 4. ELECTRIC CYAN PRE-FOOTER BANNER (Matches Video 01:05!) -->
<section class="bg-[#09b5e2] py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-white uppercase leading-none">
            BOOK YOUR NEXT ESCAPE<br>WITH AWELANKA TOURS
        </h2>
        <a href="https://wa.me/94773096354" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#081c20] hover:bg-[#061518] text-white font-display font-bold text-xs sm:text-sm uppercase tracking-wider shadow-xl">
            <i class="fa-brands fa-whatsapp text-sm text-[#09b5e2]"></i>
            <span>WHATSAPP +94 77 309 6354</span>
        </a>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('sjt-contact-page-form');
    var btn = document.getElementById('sjt-contact-submit-btn');
    var resp = document.getElementById('sjt-contact-response');
    var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>SENDING...</span>';

            var fd = new FormData(form);
            fetch(ajaxUrl, { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(res) {
                    btn.disabled = false;
                    btn.innerHTML = '<span>SEND MESSAGE</span><i class="fa-solid fa-arrow-right text-xs"></i>';
                    if (resp) {
                        resp.classList.remove('hidden', 'bg-emerald-50', 'text-emerald-800', 'bg-rose-50', 'text-rose-800');
                        if (res.success) {
                            resp.classList.add('bg-emerald-50', 'text-emerald-800', 'border', 'border-emerald-300');
                            resp.textContent = res.data.message;
                            form.reset();
                        } else {
                            resp.classList.add('bg-rose-50', 'text-rose-800', 'border', 'border-rose-300');
                            resp.textContent = (res.data && res.data.message) ? res.data.message : 'Error sending message.';
                        }
                    }
                })
                .catch(function() {
                    btn.disabled = false;
                    btn.innerHTML = '<span>SEND MESSAGE</span><i class="fa-solid fa-arrow-right text-xs"></i>';
                });
        });
    }
});
</script>

<?php get_footer(); ?>