</main>

<?php
$context_title = is_front_page() ? 'a bespoke Sri Lanka tour' : get_the_title();
if (empty($context_title)) {
    $context_title = 'a Sri Lanka tour package';
}
$wa_message_primary = 'Hello AWELANKA Tours! I am interested in ' . $context_title . ' and would like to request more details.';
$wa_url_primary     = 'https://wa.me/94773096354?text=' . rawurlencode($wa_message_primary);
?>

<!-- EXACT TRAVELIK DARK MOUNTAIN/OCEAN FOOTER WITH ANIMATED LETTER-BY-LETTER WATERMARK (Matches Video 00:30) -->
<footer class="relative bg-[#061518] text-white pt-20 pb-6 overflow-hidden border-t border-white/10" style="background-image: linear-gradient(180deg, rgba(8,28,32,0.96) 0%, rgba(6,21,24,0.88) 55%, rgba(6,21,24,0.95) 100%), url('https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center bottom;">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- 3-Column Travelik Footer Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start pb-14 border-b border-white/10">

            <!-- Left Column (Cols 1-4): Brand Logo, Description & Font Awesome Social Icons -->
            <div class="lg:col-span-4 space-y-5">
                <div>
                    <?php sjtours_render_brand_logo('footer'); ?>
                </div>
                <p class="text-sm text-[#7c9ea6] leading-relaxed max-w-sm">
                    From golden beaches and misty mountain peaks to ancient wonders and wild safaris—crafted bespoke journeys to help you experience the soul of Sri Lanka.
                </p>
                <div class="space-y-2 text-xs text-white/80">
                    <p class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-[#09b5e2]"></i>
                        <a href="tel:+94773096354" class="hover:text-[#09b5e2]">+94 77 309 6354</a> &bull;
                        <a href="tel:+94778883851" class="hover:text-[#09b5e2]">+94 77 888 3851</a>
                    </p>
                    <p class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-[#09b5e2]"></i>
                        <a href="mailto:awelanka@gmail.com" class="hover:text-[#09b5e2]">awelanka@gmail.com</a> &bull;
                        <a href="https://awelanka.com" class="hover:text-[#09b5e2]">awelanka.com</a>
                    </p>
                </div>

                <?php
                $social_google_url = trim((string) get_option('sjtours_google_review_url', ''));
                $social_ta_url     = trim((string) get_option('sjtours_tripadvisor_url', ''));
                ?>

                <!-- Circular Font Awesome Social Icons -->
                <div class="flex items-center gap-3 pt-2">
                    <a href="<?php echo esc_url($wa_url_primary); ?>" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#09b5e2] text-white flex items-center justify-center text-sm transition-colors" aria-label="WhatsApp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                    <a href="https://www.facebook.com/share/1EEtA5aeAt/?mibextid=wwXIfr" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#09b5e2] text-white flex items-center justify-center text-xs transition-colors" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/awelanka?exln=MWkxdHU0c2R5dmV4aA==&utm_source=ig_contact_invite" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#09b5e2] text-white flex items-center justify-center text-xs transition-colors" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="mailto:awelanka@gmail.com" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#09b5e2] text-white flex items-center justify-center text-xs transition-colors" aria-label="Email">
                        <i class="fa-regular fa-envelope"></i>
                    </a>
                    <?php if (! empty($social_google_url)) : ?>
                        <a href="<?php echo esc_url($social_google_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="AWELANKA Tours on Google Maps" title="Google Maps Reviews" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#09b5e2] text-white flex items-center justify-center transition">
                            <i class="fa-brands fa-google"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (! empty($social_ta_url)) : ?>
                        <a href="<?php echo esc_url($social_ta_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="AWELANKA Tours on TripAdvisor" title="TripAdvisor Reviews" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#00aa6c] text-white flex items-center justify-center transition">
                            <i class="fa-solid fa-compass"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Center Column (Cols 5-8): Newsletter -->
            <div class="lg:col-span-5 text-center px-2">
                <h3 class="font-display text-2xl sm:text-3xl font-bold text-white uppercase leading-tight tracking-wide">
                    SUBSCRIBE OUR NEWSLETTER<br>FOR LATEST ANY UPDATE AND<br>SEASONAL OFFER'S
                </h3>
                <form action="<?php echo esc_url(home_url('/contact/')); ?>" method="get" class="mt-6 flex items-center bg-[#102a30] border border-white/15 rounded-full p-1.5 max-w-md mx-auto shadow-xl">
                    <span class="pl-4 pr-2 text-[#7c9ea6] text-sm"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" name="email" placeholder="Enter Your E-Mail" required class="w-full bg-transparent text-white placeholder-[#7c9ea6] text-xs sm:text-sm focus:outline-none px-2 py-2" />
                    <button type="submit" class="travelik-btn-cyan px-6 py-2.5 text-xs shrink-0">
                        SUBSCRIBE
                    </button>
                </form>
                <p class="text-[11px] text-[#7c9ea6] mt-3">
                    &ldquo;Your Journey, Our Passion&rdquo; &mdash; 13 Verified Tours &bull; 2 Relaxation Days Guaranteed
                </p>
            </div>

            <!-- Right Column (Cols 9-12): QUICK LINKS -->
            <div class="lg:col-span-3 lg:pl-8">
                <h3 class="font-display text-lg font-bold text-white uppercase tracking-wider mb-4">QUICK LINKS</h3>
                <ul class="space-y-2.5 font-display text-xs tracking-wider uppercase text-white/80">
                    <li><a href="<?php echo esc_url(home_url('/about/')); ?>" class="hover:text-[#09b5e2] transition-colors">ABOUT US</a></li>
                    <li><a href="<?php echo esc_url(home_url('/tours/')); ?>" class="hover:text-[#09b5e2] transition-colors">13 TOUR PACKAGES</a></li>
                    <li><a href="<?php echo esc_url(home_url('/destinations/')); ?>" class="hover:text-[#09b5e2] transition-colors">SRI LANKA DESTINATIONS</a></li>
                    <li><a href="<?php echo esc_url(home_url('/hotels-activities/')); ?>" class="hover:text-[#09b5e2] transition-colors">HOTELS &amp; ACTIVITIES</a></li>
                    <li><a href="<?php echo esc_url(home_url('/vehicles/')); ?>" class="hover:text-[#09b5e2] transition-colors">OUR CHAUFFEUR FLEET</a></li>
                    <li><a href="<?php echo esc_url(home_url('/custom-tour-builder/')); ?>" class="hover:text-[#09b5e2] transition-colors">CUSTOM TOUR BUILDER</a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact/')); ?>" class="hover:text-[#09b5e2] transition-colors">CONTACT US</a></li>
                </ul>
            </div>

        </div>


        <!-- Mandatory 8 Legal & Policy Links Row -->
        <div class="py-5 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs text-[#7c9ea6] border-b border-white/10">
            <a href="<?php echo esc_url(home_url('/privacy-policy')); ?>" class="hover:text-[#09b5e2] transition-colors">Privacy Policy</a>
            <span>&bull;</span>
            <a href="<?php echo esc_url(home_url('/terms-and-conditions')); ?>" class="hover:text-[#09b5e2] transition-colors">Terms &amp; Conditions</a>
            <span>&bull;</span>
            <a href="<?php echo esc_url(home_url('/booking-terms')); ?>" class="hover:text-[#09b5e2] transition-colors">Booking Terms</a>
            <span>&bull;</span>
            <a href="<?php echo esc_url(home_url('/cancellation-refund-policy')); ?>" class="hover:text-[#09b5e2] transition-colors">Cancellation &amp; Refund Policy</a>
            <span>&bull;</span>
            <a href="<?php echo esc_url(home_url('/payment-policy')); ?>" class="hover:text-[#09b5e2] transition-colors">Payment Policy</a>
        </div>

        <!-- GIANT TRAVELIK WATERMARK TEXT WITH LETTER-BY-LETTER ANIMATION (Matches Video 00:30!) -->
        <div class="pt-6 pb-2 overflow-hidden">
            <div id="sjt-animated-watermark" class="travelik-footer-watermark" data-word="AWELANKA">
                <span>A</span><span>W</span><span>E</span><span>L</span><span>A</span><span>N</span><span>K</span><span>A</span>
            </div>
        </div>

        <div class="text-center text-[11px] text-[#7c9ea6] pt-2">
            &copy; <?php echo esc_html(gmdate('Y')); ?> AWELANKA Tours. All rights reserved.
        </div>

    </div>
</footer>

<!-- CONTEXTUAL FLOATING WHATSAPP BUTTON -->
<a href="<?php echo esc_url($wa_url_primary); ?>" target="_blank" rel="noopener" class="fixed bottom-6 right-6 z-40 group flex items-center gap-2.5 bg-[#09b5e2] hover:bg-[#009bc4] text-white pl-4 pr-5 py-3 rounded-full shadow-2xl transition-all duration-300 hover:-translate-y-1" aria-label="Chat with AWELANKA Tours on WhatsApp">
    <span class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-base travelik-pulse-ring">
        <i class="fa-brands fa-whatsapp"></i>
    </span>
    <span class="font-display font-bold text-sm tracking-wider uppercase">WhatsApp AWELANKA</span>
</a>

<!-- GLOBAL TRAVELIK ANIMATION, PRELOADER & LETTER ENGINE SCRIPTS -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Hide Circular Page Loader Smoothly
        var loader = document.getElementById('sjt-page-loader');
        if (loader) {
            setTimeout(function() {
                loader.classList.add('is-loaded');
            }, 280);
        }

        // 2. Offcanvas Drawer
        var openBtn = document.getElementById('sjt-drawer-open');
        var closeBtn = document.getElementById('sjt-drawer-close');
        var panel = document.getElementById('sjt-drawer-panel');
        var backdrop = document.getElementById('sjt-drawer-backdrop');

        function openDrawer() {
            if (!panel) return;
            backdrop.classList.remove('hidden');
            setTimeout(function() {
                backdrop.classList.remove('opacity-0');
                panel.classList.remove('-translate-x-full');
            }, 15);
        }

        function closeDrawer() {
            if (!panel) return;
            backdrop.classList.add('opacity-0');
            panel.classList.add('-translate-x-full');
            setTimeout(function() {
                backdrop.classList.add('hidden');
            }, 300);
        }

        if (openBtn) openBtn.addEventListener('click', openDrawer);
        if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
        if (backdrop) backdrop.addEventListener('click', closeDrawer);

        // 3. Scroll-Triggered Reveal Animations
        var revealEls = document.querySelectorAll('.sjt-reveal');
        if ('IntersectionObserver' in window && revealEls.length > 0) {
            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1
            });
            revealEls.forEach(function(el) {
                observer.observe(el);
            });
        } else {
            revealEls.forEach(function(el) {
                el.classList.add('is-visible');
            });
        }

        // 4. Hero Background Slider Crossfade (for [sjtours_hero])
        var bgSlides = document.querySelectorAll('.sjt-hero-bg-slide');
        if (bgSlides.length > 1) {
            var curSlide = 0;
            setInterval(function() {
                bgSlides[curSlide].classList.remove('is-active');
                curSlide = (curSlide + 1) % bgSlides.length;
                bgSlides[curSlide].classList.add('is-active');
            }, 5000);
        }

        // 5. Letter-by-Letter Typewriter Loop on Giant Footer Watermark (Matches Video 00:30!)
        var wm = document.getElementById('sjt-animated-watermark');
        if (wm) {
            var word = wm.getAttribute('data-word') ? wm.getAttribute('data-word') : 'AWELANKA';
            var charIndex = word.length;
            var isDeleting = false;

            setInterval(function() {
                if (!isDeleting) {
                    charIndex++;
                    if (charIndex > word.length + 6) {
                        isDeleting = true;
                    }
                } else {
                    charIndex--;
                    if (charIndex <= 1) {
                        isDeleting = false;
                    }
                }
                var visibleCount = Math.min(Math.max(charIndex, 1), word.length);
                var html = '';
                for (var i = 0; i < visibleCount; i++) {
                    html += '<span>' + word.charAt(i) + '</span>';
                }
                wm.innerHTML = html;
            }, 260);
        }

        // 6. Animate Hero Giant Title Letters on Load (.sjt-animate-letters)
        var letterTargets = document.querySelectorAll('.sjt-animate-letters');
        letterTargets.forEach(function(el) {
            var text = el.textContent.trim();
            if (!text) return;
            el.innerHTML = '';
            for (var j = 0; j < text.length; j++) {
                var sp = document.createElement('span');
                sp.className = 'sjt-letter-char';
                sp.style.animationDelay = (j * 0.055) + 's';
                sp.textContent = text.charAt(j) === ' ' ? '\u00A0' : text.charAt(j);
                el.appendChild(sp);
            }
        });
    });
</script>

<?php wp_footer(); ?>
</body>

</html>