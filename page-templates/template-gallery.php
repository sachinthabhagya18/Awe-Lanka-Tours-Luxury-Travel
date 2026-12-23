<?php
/**
 * Template Name: Main Photo Gallery (Travelik Style - Main Gallery Plugin Only)
 * Description: Displays ONLY Photos Added via WP Admin -> Main Gallery (Zero Default Images & Zero Tour/Destination/Vehicle Images!)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

// 1. Fetch ONLY Photos Saved in WP Admin -> Main Gallery (sjtours_main_gallery_items)
$raw_saved = get_option( 'sjtours_main_gallery_items', array() );
if ( ! is_array( $raw_saved ) ) {
    $raw_saved = array();
}

$gallery_items = array();
$had_defaults  = false;

foreach ( $raw_saved as $item ) {
    $u = isset( $item['url'] ) ? trim( (string) $item['url'] ) : '';
    if ( ! empty( $u ) ) {
        if ( strpos( $u, 'images.unsplash.com' ) !== false ) {
            $had_defaults = true;
        } else {
            $gallery_items[] = array(
                'url'      => $u,
                'title'    => ! empty( $item['title'] ) ? $item['title'] : 'Sri Lanka Travel Moment',
                'category' => ! empty( $item['category'] ) ? $item['category'] : 'Cultural Heritage',
                'location' => ! empty( $item['location'] ) ? $item['location'] : 'Sri Lanka',
            );
        }
    }
}

// Permanently remove any old default Unsplash items from the database so WP Admin -> Main Gallery only has your photos!
if ( $had_defaults ) {
    update_option( 'sjtours_main_gallery_items', $gallery_items );
}

$categories = array(
    'all'                  => 'All Photos',
    'Cultural Heritage'    => 'Cultural Heritage',
    'Misty Highlands'      => 'Misty Highlands',
    'Wildlife Safaris'     => 'Wildlife Safaris',
    'Golden Beaches'       => 'Golden Beaches',
    'Happy Guests & Fleet' => 'Happy Guests & Fleet',
);

// Hero Banner Background: Uses your first uploaded Main Gallery photo (or sleek dark-teal gradient if empty)
$hero_bg_style = 'background: radial-gradient(circle at top right, #102a30 0%, #081c20 70%, #061518 100%);';
if ( ! empty( $gallery_items[0]['url'] ) ) {
    $hero_bg_style = "background-image: linear-gradient(180deg, rgba(8,28,32,0.65) 0%, rgba(8,28,32,0.90) 100%), url('" . esc_url( $gallery_items[0]['url'] ) . "'); background-size: cover; background-position: center;";
}
?>

<!-- 1. TRAVELIK HERO BANNER -->
<section class="relative py-24 md:py-32 bg-[#081c20] overflow-hidden" style="<?php echo $hero_bg_style; ?>">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="travelik-badge">AWELANKA VISUAL STORIES</span><br>
        <h1 class="font-display text-5xl sm:text-6xl font-bold text-[#081c20] bg-white/90 backdrop-blur-md inline-block px-8 py-2.5 rounded-2xl uppercase tracking-wide leading-none shadow-lg mt-2">
            PHOTO GALLERY
        </h1>
        <div class="mt-4 flex items-center justify-center gap-2 text-xs font-display uppercase tracking-widest text-white">
            <i class="fa-solid fa-house text-[#09b5e2]"></i>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#09b5e2]">Home</a>
            <i class="fa-solid fa-arrow-right text-[10px] text-[#09b5e2]"></i>
            <span>Photo Gallery</span>
        </div>
    </div>
</section>

<!-- 2. FILTERABLE GALLERY SECTION ON CRISP WHITE BACKGROUND -->
<section class="py-16 px-4 sm:px-6 lg:px-8 bg-white text-slate-800 sjt-white-page">
    <div class="max-w-7xl mx-auto">

        <!-- Header & Category Filter Pills -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10 pb-6 border-b border-slate-200">
            <div>
                <span class="travelik-badge">CAPTURED IN SRI LANKA</span>
                <h2 class="font-display text-4xl sm:text-5xl font-bold text-[#081c20] uppercase leading-none">
                    OUR TRAVEL <span class="text-[#09b5e2]">GALLERY</span>
                </h2>
            </div>

            <?php if ( ! empty( $gallery_items ) ) : ?>
                <div class="flex flex-wrap items-center gap-2" id="sjt-gallery-filters">
                    <?php foreach ( $categories as $cat_key => $cat_label ) : ?>
                        <button type="button" data-filter="<?php echo esc_attr( $cat_key ); ?>" class="sjt-gal-filter-btn px-4 py-2.5 rounded-full font-display text-xs font-bold uppercase tracking-wider transition-all cursor-pointer <?php echo ( $cat_key === 'all' ) ? 'bg-[#09b5e2] text-white shadow-lg' : 'bg-[#081c20] text-white hover:bg-[#09b5e2]'; ?>">
                            <?php echo esc_html( $cat_label ); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Admin Quick Upload Bar (Only visible to logged-in Administrator) -->
        <?php if ( current_user_can( 'manage_options' ) ) : ?>
            <div class="mb-8 p-4 rounded-2xl bg-sky-50 border border-sky-200 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-700">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-camera-retro text-[#09b5e2] text-base"></i>
                    <span><strong>Main Gallery Manager:</strong> Displaying <strong><?php echo count( $gallery_items ); ?></strong> photo(s) added from <em>WP Admin &rarr; Main Gallery</em>.</span>
                </span>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=sjtours-main-gallery' ) ); ?>" class="px-5 py-2.5 rounded-full bg-[#081c20] hover:bg-[#09b5e2] text-white font-display uppercase tracking-wider font-bold transition-colors">
                    <i class="fa-solid fa-cloud-arrow-up mr-1.5"></i> Add / Manage Photos in Main Gallery
                </a>
            </div>
        <?php endif; ?>

        <?php if ( ! empty( $gallery_items ) ) : ?>
            <!-- Main Gallery Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7" id="sjt-gallery-grid">
                <?php foreach ( $gallery_items as $idx => $item ) :
                    $img_url = $item['url'];
                    $title   = $item['title'];
                    $cat     = $item['category'];
                    $loc     = $item['location'];
                    ?>
                    <figure class="travelik-dark-card bg-[#081c20] p-4 group cursor-pointer shadow-xl sjt-gallery-card transition-all duration-300"
                            data-category="<?php echo esc_attr( $cat ); ?>"
                            data-index="<?php echo esc_attr( $idx ); ?>"
                            data-src="<?php echo esc_url( $img_url ); ?>"
                            data-title="<?php echo esc_attr( $title ); ?>"
                            data-location="<?php echo esc_attr( $loc ); ?>">
                        <div class="h-64 sm:h-72 rounded-xl overflow-hidden relative bg-[#102a30]">
                            <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="w-full h-full object-cover sjt-card-zoom" loading="lazy" />
                            <div class="absolute inset-0 bg-gradient-to-t from-[#081c20]/90 via-transparent to-transparent opacity-80 group-hover:opacity-95 transition-opacity"></div>

                            <!-- Top Left Category Badge -->
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#081c20]/90 text-[#09b5e2] font-display text-[11px] font-bold uppercase tracking-wider border border-[#09b5e2]/40">
                                <?php echo esc_html( $cat ); ?>
                            </span>

                            <!-- Top Right Zoom Icon -->
                            <span class="absolute top-3 right-3 w-9 h-9 rounded-full bg-[#09b5e2] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg">
                                <i class="fa-solid fa-expand text-xs"></i>
                            </span>

                            <!-- Bottom Caption Overlay -->
                            <figcaption class="absolute bottom-3 left-4 right-4 text-white">
                                <p class="text-[11px] text-[#09b5e2] font-display uppercase tracking-wider flex items-center gap-1.5">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <span><?php echo esc_html( $loc ); ?></span>
                                </p>
                                <h3 class="font-display text-xl font-bold text-white uppercase tracking-wide leading-snug mt-0.5">
                                    <?php echo esc_html( $title ); ?>
                                </h3>
                            </figcaption>
                        </div>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <!-- Clean Empty State When No Photos Are Added in WP Admin -> Main Gallery Yet -->
            <div class="text-center py-20 px-6 rounded-3xl bg-[#081c20] text-white border border-[#09b5e2]/30 shadow-2xl max-w-2xl mx-auto">
                <div class="w-16 h-16 rounded-2xl bg-[#09b5e2]/20 border border-[#09b5e2]/40 text-[#09b5e2] flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fa-solid fa-images"></i>
                </div>
                <h3 class="font-display text-3xl font-bold uppercase tracking-wide">NO GALLERY PHOTOS ADDED YET</h3>
                <p class="text-xs sm:text-sm text-[#7c9ea6] max-w-md mx-auto mt-2 leading-relaxed">
                    Go to <strong>WP Admin &rarr; 📸 Main Gallery</strong> and upload your photos to display them here.
                </p>
                <?php if ( current_user_can( 'manage_options' ) ) : ?>
                    <div class="mt-6">
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=sjtours-main-gallery' ) ); ?>" class="travelik-btn-cyan px-7 py-3.5 text-xs">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <span>UPLOAD PHOTOS IN MAIN GALLERY</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- 3. FULLSCREEN LIGHTBOX MODAL -->
<div id="sjt-lightbox-modal" class="fixed inset-0 z-[9999] bg-[#061518]/95 backdrop-blur-md hidden items-center justify-center p-4 sm:p-8">
    <button type="button" id="sjt-lightbox-close" class="absolute top-6 right-6 w-12 h-12 rounded-full bg-white/10 hover:bg-[#09b5e2] text-white flex items-center justify-center text-lg transition-colors cursor-pointer" aria-label="Close Lightbox">
        <i class="fa-solid fa-xmark"></i>
    </button>

    <button type="button" id="sjt-lightbox-prev" class="absolute left-4 sm:left-8 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-[#09b5e2] text-white flex items-center justify-center transition-colors cursor-pointer" aria-label="Previous Photo">
        <i class="fa-solid fa-chevron-left"></i>
    </button>

    <div class="max-w-5xl w-full text-center space-y-4">
        <div class="rounded-2xl overflow-hidden border border-white/15 shadow-2xl bg-[#081c20] max-h-[78vh] flex items-center justify-center">
            <img id="sjt-lightbox-img" src="" alt="" class="max-h-[75vh] w-auto object-contain mx-auto" />
        </div>
        <div class="text-white">
            <p id="sjt-lightbox-loc" class="text-xs font-display uppercase tracking-widest text-[#09b5e2]"></p>
            <h3 id="sjt-lightbox-title" class="font-display text-2xl sm:text-3xl font-bold uppercase tracking-wide mt-1"></h3>
            <span id="sjt-lightbox-counter" class="text-[11px] text-[#7c9ea6] font-display tracking-widest block mt-1"></span>
        </div>
    </div>

    <button type="button" id="sjt-lightbox-next" class="absolute right-4 sm:right-8 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-[#09b5e2] text-white flex items-center justify-center transition-colors cursor-pointer" aria-label="Next Photo">
        <i class="fa-solid fa-chevron-right"></i>
    </button>
</div>

<!-- 4. ELECTRIC CYAN PRE-FOOTER BANNER -->
<section class="bg-[#09b5e2] py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-white uppercase leading-none">
            READY TO CREATE YOUR OWN<br>SRI LANKA MEMORIES?
        </h2>
        <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#081c20] hover:bg-[#061518] text-white font-display font-bold text-xs sm:text-sm uppercase tracking-wider shadow-xl">
            <span>PLAN MY CUSTOM TRIP</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var filterBtns = document.querySelectorAll('.sjt-gal-filter-btn');
    var allCards = Array.from(document.querySelectorAll('.sjt-gallery-card'));
    var visibleCards = allCards.slice();
    var modal = document.getElementById('sjt-lightbox-modal');
    var modalImg = document.getElementById('sjt-lightbox-img');
    var modalTitle = document.getElementById('sjt-lightbox-title');
    var modalLoc = document.getElementById('sjt-lightbox-loc');
    var modalCounter = document.getElementById('sjt-lightbox-counter');
    var currentIdx = 0;

    filterBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            var filter = btn.getAttribute('data-filter');
            filterBtns.forEach(function(b) {
                b.classList.remove('bg-[#09b5e2]', 'shadow-lg');
                b.classList.add('bg-[#081c20]');
            });
            btn.classList.remove('bg-[#081c20]');
            btn.classList.add('bg-[#09b5e2]', 'shadow-lg');

            visibleCards = [];
            allCards.forEach(function(card) {
                var cat = card.getAttribute('data-category');
                if (filter === 'all' ? true : cat === filter) {
                    card.style.display = '';
                    visibleCards.push(card);
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    function openLightbox(idx) {
        if (visibleCards.length === 0) return;
        if (idx < 0) idx = visibleCards.length - 1;
        if (idx >= visibleCards.length) idx = 0;
        currentIdx = idx;
        var card = visibleCards[currentIdx];
        modalImg.src = card.getAttribute('data-src');
        modalTitle.textContent = card.getAttribute('data-title');
        modalLoc.textContent = card.getAttribute('data-location');
        if (modalCounter) {
            modalCounter.textContent = (currentIdx + 1) + ' / ' + visibleCards.length;
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    allCards.forEach(function(card) {
        card.addEventListener('click', function() {
            var vIdx = visibleCards.indexOf(card);
            openLightbox(vIdx !== -1 ? vIdx : 0);
        });
    });

    var closeBtn = document.getElementById('sjt-lightbox-close');
    var prevBtn = document.getElementById('sjt-lightbox-prev');
    var nextBtn = document.getElementById('sjt-lightbox-next');

    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });
    }
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            openLightbox(currentIdx - 1);
        });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            openLightbox(currentIdx + 1);
        });
    }

    document.addEventListener('keydown', function(e) {
        if (modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        } else if (e.key === 'ArrowLeft') {
            openLightbox(currentIdx - 1);
        } else if (e.key === 'ArrowRight') {
            openLightbox(currentIdx + 1);
        }
    });
});
</script>

<?php get_footer(); ?>