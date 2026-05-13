# BHT Sticky Bottom CTA

Floating bottom bar that nudges visitors toward the reservation popup.
Self-contained Divi child-theme module — drop the folder in, require the
bootstrap from `functions.php`, and you have:

- A pill-shaped CTA bar fixed to the bottom of the viewport
- Visibility driven by `IntersectionObserver`: the bar appears only after
  the user has scrolled past the watched element (default
  `#ecom-booking-btn`) **and** it is no longer in the viewport. While the
  element is still below the fold (user hasn't reached it yet), the bar
  stays hidden.
- The CTA button doesn't navigate — it forwards a click to a target
  selector (default `#ecom-booking-btn`), so it opens the same reservation
  popup as the inline booking button
- Mobile layout collapses to a stack with a tappable email link
- All copy + selectors override-able via a single filter

---

## Activation

Add this single line to your child theme's `functions.php`:

```php
require_once get_stylesheet_directory() . '/st-sticky-bottom-cta/sticky-cta.php';
```

No DB, no admin UI, no AJAX, no options.

---

## File structure

```
st-sticky-bottom-cta/
├── README.md                ← you are here
├── sticky-cta.php           ← thin bootstrap, requires every includes/*.php
├── sticky-cta.css           ← bar styles (BEM, scoped under .sticky-cta)
├── sticky-cta.js            ← IntersectionObserver + click-forwarding
└── includes/
    ├── config.php           ← bht_sticky_cta_get_config() + filter
    ├── assets.php           ← wp_enqueue + wp_localize_script(BHTStickyCTA)
    └── render.php           ← should_render() gate + wp_footer hook + markup
```

---

## Configuration

Single filter — `bht_sticky_cta_config` — receives the defaults array.
Override any subset of keys:

```php
add_filter( 'bht_sticky_cta_config', function ( $cfg ) {
    $cfg['title']        = 'Last chance — limited spots!';
    $cfg['button_label'] = 'RESERVE NOW';
    $cfg['email']        = 'hello@example.com';
    return $cfg;
} );
```

| Key | Purpose |
| --- | --- |
| `watch_selector` | CSS selector watched by IntersectionObserver. Bar shows only after the user has scrolled past this element AND it is not in the viewport. Default `#ecom-booking-btn`. |
| `click_target` | CSS selector that receives the synthetic click when the sticky button is pressed. Default `#ecom-booking-btn`. |
| `title` | Bar headline (esc_html). |
| `description` | Sub-line. HTML allowed (sanitised via `wp_kses_post`). |
| `email` | Email address — used as both display text and the `mailto:` target (desktop description + mobile email block). |
| `button_label` | Button text (esc_html). |

### Suppress the bar entirely

```php
add_filter( 'bht_sticky_cta_should_render', '__return_false' );
```

This kill-switch is consulted by both the markup hook **and** the asset
enqueue, so the CSS/JS payload is skipped too.

To restrict to specific contexts (e.g. only single tour pages):

```php
add_filter( 'bht_sticky_cta_should_render', function ( $should ) {
    return $should && is_singular( 'catholic-tour' );
} );
```

---

## Public surface

| Surface | Where | Notes |
| --- | --- | --- |
| Filter `bht_sticky_cta_config` | `includes/config.php` | Override any default config key. |
| Filter `bht_sticky_cta_should_render` | `includes/render.php` | Kill-switch / context restriction. |
| JS global `BHTStickyCTA` | `includes/assets.php` (localised) | `{ watchSelector, clickTarget }`. |
| HTML id `#sticky-bottom-cta` | `includes/render.php` | The bar root element. |
| Data attribute `[data-sticky-cta-trigger]` | `includes/render.php` | The button JS attaches to. |
| Constants `BHT_STICKY_CTA_DIR` / `BHT_STICKY_CTA_VERSION` | `sticky-cta.php` | Module paths / version (parity with sibling modules). |

### Public PHP functions

| Function | File | Purpose |
| --- | --- | --- |
| `bht_sticky_cta_get_config()` | `includes/config.php` | Returns the resolved config array (filter-applied). |
| `bht_sticky_cta_should_render()` | `includes/render.php` | Kill-switch evaluator (filter-applied). |
| `bht_sticky_cta_enqueue_assets()` | `includes/assets.php` | Hooked to `wp_enqueue_scripts`. |
| `bht_sticky_cta_render()` | `includes/render.php` | Hooked to `wp_footer`. |

---

## How to extend

| Want to… | Edit |
| --- | --- |
| Change copy / email / button label | Use the `bht_sticky_cta_config` filter from your `functions.php`. |
| Restrict where the bar shows | Use the `bht_sticky_cta_should_render` filter. |
| Change the bar markup | `includes/render.php` — the markup is inline in `bht_sticky_cta_render()`. |
| Tune visibility logic / the observer threshold | `sticky-cta.js`. |
| Restyle the bar | `sticky-cta.css` (BEM under `.sticky-cta`). Mobile breakpoint: 950px. |
