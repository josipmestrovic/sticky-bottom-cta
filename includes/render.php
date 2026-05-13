<?php
/**
 * Render — the should-render gate and the `wp_footer` hook that prints
 * the sticky CTA markup.
 *
 * The `bht_sticky_cta_should_render` filter is the canonical kill-switch:
 * both this file and includes/assets.php consult it. Add `__return_false`
 * on it to suppress the bar (and its CSS/JS) on a given request.
 *
 * @package BHT\StickyCTA
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Whether the sticky CTA should be rendered for the current request.
 * Filterable so you can later restrict to specific post types / templates.
 */
function bht_sticky_cta_should_render() {
    $should = ! is_admin();
    return (bool) apply_filters( 'bht_sticky_cta_should_render', $should );
}

add_action( 'wp_footer', 'bht_sticky_cta_render' );
function bht_sticky_cta_render() {
    if ( ! bht_sticky_cta_should_render() ) {
        return;
    }

    $config = bht_sticky_cta_get_config();
    if ( ! is_array( $config ) ) {
        return;
    }
    ?>
    <div id="sticky-bottom-cta" class="sticky-cta sticky-cta--hidden" role="complementary" aria-label="<?php echo esc_attr( $config['title'] ); ?>">
        <div class="sticky-cta__container">

            <div class="sticky-cta__text-wrapper">
                <h3 class="sticky-cta__title"><?php echo esc_html( $config['title'] ); ?></h3>
                <p class="sticky-cta__description"><?php echo wp_kses_post( $config['description'] ); ?></p>
            </div>

            <div class="sticky-cta__action-wrapper">
                <?php
                echo bht_cta(
                    $config['button_label'],
                    array(
                        'class' => 'bht-cta--auto sticky-cta__button',
                        'attrs' => array( 'data-sticky-cta-trigger' => '' ),
                    )
                );
                ?>

                <div class="sticky-cta__email-mobile">
                    <svg class="sticky-cta__email-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <rect x="3" y="5" width="18" height="14" rx="2" ry="2"></rect>
                        <polyline points="3,7 12,13 21,7"></polyline>
                    </svg>
                    <a href="mailto:<?php echo esc_attr( $config['email'] ); ?>" class="sticky-cta__email-address">
                        <?php echo esc_html( $config['email'] ); ?>
                    </a>
                </div>
            </div>

        </div>
    </div>
    <?php
}
