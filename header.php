<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-[#081c20] text-white antialiased selection:bg-[#09b5e2] selection:text-white flex flex-col min-h-screen' ); ?>>
<?php wp_body_open(); ?>

<!-- TRAVELIK CIRCULAR LOADING SPINNER (Matches Video 00:36 / 00:42 / 00:56) -->
<div id="sjt-page-loader" aria-hidden="true">
    <div class="travelik-loader-circle">
        <span class="travelik-loader-text">LOADING</span>
    </div>
</div>

<!-- EXACT TRAVELIK HEADER BAR (Larger Logo + Font Awesome 6 Icons) -->
<header id="sjt-main-header" class="sticky top-0 z-50 bg-[#081c20]/95 backdrop-blur-md border-b border-white/10 transition-all duration-300">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8 h-24 md:h-28 grid grid-cols-12 items-center gap-4">

        <!-- LEFT COLUMN (Cols 1-5): Cyan 3-Line Drawer Icon + Condensed Uppercase Navigation -->
        <div class="col-span-6 xl:col-span-5 flex items-center gap-6">
            <button type="button" id="sjt-drawer-open" class="group flex flex-col justify-center gap-1.5 w-10 h-10 focus:outline-none shrink-0" aria-label="Open Menu Drawer">
                <span class="w-7 h-0.5 bg-[#09b5e2] transition-all group-hover:w-8"></span>
                <span class="w-5 h-0.5 bg-white transition-all group-hover:w-8 group-hover:bg-[#09b5e2]"></span>
                <span class="w-7 h-0.5 bg-[#09b5e2] transition-all group-hover:w-8"></span>
            </button>

            <nav class="hidden xl:flex items-center" aria-label="Main Navigation">
                <?php
                if ( has_nav_menu( 'primary' ) ) {
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'sjt-nav-list',
                        'fallback_cb'    => false,
                    ) );
                } else {
                    ?>
                    <ul class="sjt-nav-list">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">ABOUT US</a></li>
                        <li class="menu-item-has-children">
                            <a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>">TOURS</a>
                            <ul class="sub-menu">
                                <li><a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>">TOUR GRID (ALL 13)</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/tours/?duration=short' ) ); ?>">8–10 DAY ESCAPES</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/tours/?duration=medium' ) ); ?>">12–14 DAY JOURNEYS</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/tours/?duration=long' ) ); ?>">16–23 DAY GRAND TOURS</a></li>
                            </ul>
                        </li>
                        <li class="menu-item-has-children">
                            <a href="<?php echo esc_url( home_url( '/destinations/' ) ); ?>">PAGES</a>
                            <ul class="sub-menu">
                                <li><a href="<?php echo esc_url( home_url( '/destinations/' ) ); ?>">DESTINATIONS</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/hotels-activities/' ) ); ?>">HOTELS &amp; ACTIVITIES</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/vehicles/' ) ); ?>">CHAUFFEUR FLEET</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/rent-a-car/' ) ); ?>">RENT A CAR</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>">CUSTOM TOUR BUILDER</a></li>
                            </ul>
                        </li>
                        <li><a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>">PLAN TRIP</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">CONTACT</a></li>
                    </ul>
                    <?php
                }
                ?>
            </nav>
        </div>

        <!-- CENTER COLUMN (Cols 6-7): Larger Centered Brand Logo (From Appearance -> Customize -> Site Identity) -->
        <div class="col-span-6 xl:col-span-2 flex items-center justify-end xl:justify-center">
            <?php sjtours_render_brand_logo( 'header' ); ?>
        </div>

        <!-- RIGHT COLUMN (Cols 8-12): Font Awesome Headset Icon + CALL : +94 77 309 6354 + BOOK NOW Pill Button -->
        <div class="hidden xl:flex xl:col-span-5 items-center justify-end gap-6">
            <a href="tel:+94773096354" class="inline-flex items-center gap-2.5 text-white hover:text-[#09b5e2] transition-colors group">
                <span class="w-9 h-9 rounded-full bg-[#09b5e2]/15 border border-[#09b5e2]/40 flex items-center justify-center text-[#09b5e2] group-hover:bg-[#09b5e2] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-headset text-sm"></i>
                </span>
                <span class="font-display text-sm font-bold tracking-wider uppercase">CALL : +94 77 309 6354</span>
            </a>

            <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="travelik-btn-cyan px-7 py-2.5 text-sm shadow-lg">
                <span>BOOK NOW</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

    </div>
</header>

<!-- TRAVELIK OFFCANVAS CONSULTATION & MOBILE DRAWER -->
<div id="sjt-drawer-backdrop" class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 hidden opacity-0 transition-opacity duration-300"></div>
<aside id="sjt-drawer-panel" class="fixed top-0 left-0 bottom-0 w-full max-w-sm bg-[#061518] text-white z-50 -translate-x-full transition-transform duration-300 ease-out flex flex-col justify-between overflow-y-auto shadow-2xl border-r border-white/10" aria-label="Travelik Navigation Drawer">
    <div class="p-6 sm:p-8">
        <div class="flex items-center justify-between pb-6 border-b border-white/10">
            <?php sjtours_render_brand_logo( 'drawer' ); ?>
            <button type="button" id="sjt-drawer-close" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#09b5e2] text-white flex items-center justify-center transition-colors" aria-label="Close Drawer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="mt-6">
            <p class="font-script text-[#09b5e2] text-base mb-2">Your Journey, Our Passion</p>
            <?php
            if ( has_nav_menu( 'drawer' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'drawer',
                    'container'      => false,
                    'menu_class'     => 'sjt-drawer-nav-list',
                    'fallback_cb'    => false,
                ) );
            } elseif ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'sjt-drawer-nav-list',
                    'fallback_cb'    => false,
                ) );
            } else {
                ?>
                <ul class="sjt-drawer-nav-list">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><span>HOME</span><i class="fa-solid fa-arrow-right text-xs"></i></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><span>ABOUT US</span><i class="fa-solid fa-arrow-right text-xs"></i></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/tours/' ) ); ?>"><span>13 SIGNATURE TOURS</span><i class="fa-solid fa-arrow-right text-xs"></i></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/destinations/' ) ); ?>"><span>DESTINATIONS</span><i class="fa-solid fa-arrow-right text-xs"></i></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/hotels-activities/' ) ); ?>"><span>HOTELS &amp; ACTIVITIES</span><i class="fa-solid fa-arrow-right text-xs"></i></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/vehicles/' ) ); ?>"><span>CHAUFFEUR FLEET (6 VEHICLES)</span><i class="fa-solid fa-arrow-right text-xs"></i></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>"><span>CUSTOM TOUR BUILDER</span><i class="fa-solid fa-arrow-right text-xs"></i></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><span>CONTACT &amp; QUOTE</span><i class="fa-solid fa-arrow-right text-xs"></i></a></li>
                </ul>
                <?php
            }
            ?>
        </div>

        <div class="mt-8 pt-6 border-t border-white/10 space-y-3 text-sm">
            <p class="font-display text-base uppercase tracking-wider text-[#09b5e2]">24/7 Sri Lanka Concierge</p>
            <a href="tel:+94773096354" class="flex items-center gap-2.5 text-white/85 hover:text-[#09b5e2] font-semibold"><i class="fa-solid fa-phone text-[#09b5e2]"></i> +94 77 309 6354</a>
            <a href="tel:+94778883851" class="flex items-center gap-2.5 text-white/85 hover:text-[#09b5e2] font-semibold"><i class="fa-solid fa-mobile-screen-button text-[#09b5e2]"></i> +94 77 888 3851</a>
            <a href="mailto:awelanka@gmail.com" class="flex items-center gap-2.5 text-white/85 hover:text-[#09b5e2]"><i class="fa-solid fa-envelope text-[#09b5e2]"></i> awelanka@gmail.com</a>
        </div>
    </div>

    <div class="p-6 bg-[#081c20] border-t border-white/10">
        <a href="<?php echo esc_url( home_url( '/custom-tour-builder/' ) ); ?>" class="travelik-btn-cyan w-full py-3 text-sm">
            <span>BOOK NOW</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>
</aside>

<main class="flex-grow">