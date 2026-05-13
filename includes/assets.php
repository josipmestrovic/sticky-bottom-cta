<?php
/**
 * Assets — enqueue the sticky-CTA CSS and JS, and pass runtime config
 * to the script via `wp_localize_script` (window.BHTStickyCTA).
 *
 * Skipped entirely on admin requests and when `bht_sticky_cta_should_render()`
 * returns false (so the asset payload is gated by the same filter as the
 * markup itself).
 *
 * @package BHT\StickyCTA
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_enqueue_scripts', 'bht_sticky_cta_enqueue_assets' );
function bht_sticky_cta_enqueue_assets() {
    if ( is_admin() || ! bht_sticky_cta_should_render() ) {
        return;
    }

    $base_url = get_stylesheet_directory_uri() . '/st-sticky-bottom-cta';
    $base_dir = get_stylesheet_directory()     . '/st-sticky-bottom-cta';

    wp_enqueue_style(
        'bht-sticky-cta',
        $base_url . '/sticky-cta.css',
        array(),
        file_exists( $base_dir . '/sticky-cta.css' ) ? filemtime( $base_dir . '/sticky-cta.css' ) : null
    );

    wp_enqueue_script(
        'bht-sticky-cta',
        $base_url . '/sticky-cta.js',
        array(),
        file_exists( $base_dir . '/sticky-cta.js' ) ? filemtime( $base_dir . '/sticky-cta.js' ) : null,
        true
    );

    $config = bht_sticky_cta_get_config();
    wp_localize_script( 'bht-sticky-cta', 'BHTStickyCTA', array(
        'watchSelector' => $config['watch_selector'],
        'clickTarget'   => $config['click_target'],
    ) );
}
