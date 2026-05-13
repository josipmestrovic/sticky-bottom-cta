<?php
/**
 * Plugin Name: BHT Sticky Bottom CTA
 * Description: Floating bottom call-to-action bar that opens the
 *              reservation popup. Visibility is driven on the client
 *              by IntersectionObserver — bar appears only while the
 *              watch element (default #ecom-booking-btn) is OUT of
 *              the viewport.
 * Author:      Blue Heart Travel
 * Version:     1.0.0
 *
 * This is a Divi child-theme module — not a plugin. To activate it, add the
 * following line to your child theme's `functions.php`:
 *
 *     require_once get_stylesheet_directory() . '/st-sticky-bottom-cta/sticky-cta.php';
 *
 * File structure:
 *   st-sticky-bottom-cta/
 *   ├── sticky-cta.php        ← this bootstrap (loads the modules below)
 *   ├── sticky-cta.css        ← bar styles (BEM, scoped under .sticky-cta)
 *   ├── sticky-cta.js         ← IntersectionObserver + click-forwarding
 *   ├── README.md             ← full documentation
 *   └── includes/
 *       ├── config.php        ← bht_sticky_cta_get_config() + filter
 *       ├── assets.php        ← wp_enqueue + wp_localize_script(BHTStickyCTA)
 *       └── render.php        ← should_render() gate + wp_footer hook + markup
 *
 * @package BHT\StickyCTA
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* -------------------------------------------------------------------------
 * Module constants
 * ---------------------------------------------------------------------- */

if ( ! defined( 'BHT_STICKY_CTA_DIR' ) ) {
    define( 'BHT_STICKY_CTA_DIR', __DIR__ );
}
if ( ! defined( 'BHT_STICKY_CTA_VERSION' ) ) {
    define( 'BHT_STICKY_CTA_VERSION', '1.0.0' );
}

/*
 * Module loader.
 *
 * Order matters:
 *   1. config.php  — defines bht_sticky_cta_get_config() used by both
 *                    assets.php (for the localize payload) and render.php.
 *   2. assets.php  — calls bht_sticky_cta_should_render() (defined in
 *                    render.php below), but the call happens inside a
 *                    `wp_enqueue_scripts` callback that fires long after
 *                    require_once order, so this is safe.
 *   3. render.php  — defines should_render() + the wp_footer hook.
 */
require_once BHT_STICKY_CTA_DIR . '/includes/config.php';
require_once BHT_STICKY_CTA_DIR . '/includes/assets.php';
require_once BHT_STICKY_CTA_DIR . '/includes/render.php';
