<?php
/**
 * Configuration — defaults + `bht_sticky_cta_config` filter.
 *
 * Override any value via the filter, e.g.
 *
 *     add_filter( 'bht_sticky_cta_config', function( $cfg ) {
 *         $cfg['email'] = 'hello@example.com';
 *         return $cfg;
 *     } );
 *
 * @package BHT\StickyCTA
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Returns the resolved configuration array for the sticky CTA.
 *
 * Keys:
 * - watch_selector  : CSS selector observed by IntersectionObserver. Bar shows
 *                     while this element is NOT in the viewport.
 * - click_target    : CSS selector clicked when the sticky button is pressed.
 * - title           : Desktop headline.
 * - description     : Desktop sub-line (HTML allowed; sanitized via wp_kses_post).
 * - email           : Email address used both as display text and as the mailto: target.
 * - button_label    : Button text.
 */
function bht_sticky_cta_get_config() {
    $defaults = array(
        'watch_selector' => '#ecom-booking-btn',
        'click_target'   => '#ecom-booking-btn',
        'title'          => 'Ready to book this tour?',
        'description'    => 'Reserve your spot online or email us at <a href="mailto:info@bluehearttravel.com" class="sticky-cta__email-link">info@bluehearttravel.com</a>.',
        'email'          => 'info@bluehearttravel.com',
        'button_label'   => 'Book This Tour',
    );

    return apply_filters( 'bht_sticky_cta_config', $defaults );
}
