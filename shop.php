<?php
// WooCommerce pages (troli, checkout, terima kasih, akaun): Lensa Rev look, Bahasa Melayu,
// and a short checkout (name, email, phone) since a shoot deposit needs no address.
if (!defined('ABSPATH')) exit;

function lensarev_is_shop_page() {
    return function_exists('is_checkout') && (is_checkout() || is_cart() || is_account_page());
}

function lensarev_is_store_api() {
    return defined('REST_REQUEST') && REST_REQUEST && strpos($_SERVER['REQUEST_URI'] ?? '', '/wc/store') !== false;
}

function lensarev_wc_ms() {
    static $ms = null;
    if ($ms === null) $ms = require __DIR__ . '/wc-ms.php';
    return $ms;
}

// PHP strings (field labels, order received, cart).
add_filter('gettext_woocommerce', function ($translation, $text) {
    if (is_admin() && !lensarev_is_store_api()) return $translation;
    if (!lensarev_is_store_api() && (!did_action('wp') || !lensarev_is_shop_page())) return $translation;
    return lensarev_wc_ms()[$text] ?? $translation;
}, 10, 2);

// Block checkout / cart strings are translated in JavaScript.
add_action('wp_enqueue_scripts', function () {
    if (!lensarev_is_shop_page()) return;
    $data = ['' => ['domain' => 'woocommerce']];
    foreach (lensarev_wc_ms() as $en => $ms) $data[$en] = [$ms];
    $chip = ['' => ['domain' => 'chip-for-woocommerce'], 'Payment method' => ['Pilih bank'], 'Choose a payment method' => ['Pilih bank anda']];
    wp_add_inline_script('wp-i18n',
        'wp.i18n.setLocaleData(' . wp_json_encode($data) . ',"woocommerce");' .
        'wp.i18n.setLocaleData(' . wp_json_encode($chip) . ',"chip-for-woocommerce");', 'after');
    wp_enqueue_style('lensarev-fonts', 'https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,600..900&family=Inter:wght@400;500;600;700&display=swap', [], null);
    wp_register_style('lensarev-shop', false, [], '1');
    wp_enqueue_style('lensarev-shop');
    wp_add_inline_style('lensarev-shop', lensarev_shop_css());
}, 999);

add_filter('body_class', function ($c) {
    if (lensarev_is_shop_page()) $c[] = 'lr-shop';
    return $c;
});

// Amelia's booking line (Appointment Info, Local Time...) in the cart: Malay month names.
add_filter('woocommerce_get_item_data', function ($items) {
    static $mon = ['January' => 'Januari', 'February' => 'Februari', 'March' => 'Mac', 'April' => 'April', 'May' => 'Mei', 'June' => 'Jun',
        'July' => 'Julai', 'August' => 'Ogos', 'September' => 'September', 'October' => 'Oktober', 'November' => 'November', 'December' => 'Disember'];
    foreach ($items as &$it) {
        foreach (['name', 'value', 'display', 'key'] as $k) {
            if (isset($it[$k]) && is_string($it[$k])) $it[$k] = strtr($it[$k], $mon);
        }
    }
    return $items;
}, 99);

// Malaysia: hide street / city / postcode / state. Deposit only needs a name, email and phone.
add_filter('woocommerce_get_country_locale', function ($locale) {
    foreach (['address_1', 'address_2', 'city', 'postcode', 'state', 'company'] as $f) {
        $locale['MY'][$f] = ['required' => false, 'hidden' => true];
    }
    return $locale;
});
add_filter('woocommerce_billing_fields', function ($f) {
    if (is_admin()) return $f;
    foreach (['billing_company', 'billing_address_1', 'billing_address_2', 'billing_city', 'billing_postcode', 'billing_state'] as $k) {
        if (isset($f[$k])) { $f[$k]['required'] = false; $f[$k]['class'][] = 'lr-hidden'; }
    }
    return $f;
});

function lensarev_shop_css() {
    $logo = esc_url(plugin_dir_url(__FILE__) . 'img/logo.png');
    $mark = esc_url(plugin_dir_url(__FILE__) . 'img/logo-mark.png');
    return <<<CSS
body.lr-shop{--lr-bg:#0a0a0b;--lr-panel:#141416;--lr-line:#2c2c31;--lr-ink:#f3f1ed;--lr-text:#d7d5d0;--lr-mute:#a4a4aa;--lr-red:#e3141f;--lr-red2:#ff3b44;
  --wp--preset--color--base:#0a0a0b;--wp--preset--color--contrast:#f3f1ed;--wp--preset--color--primary:#e3141f;
  background:var(--lr-bg)!important;color:var(--lr-text)!important;font-family:Inter,system-ui,sans-serif!important;color-scheme:dark}
.lr-shop .wp-site-blocks,.lr-shop main,.lr-shop header,.lr-shop footer{background:transparent!important;color:inherit}
.lr-shop h1,.lr-shop h2,.lr-shop h3,.lr-shop h4,.lr-shop .wc-block-components-title,.lr-shop .wc-block-components-checkout-step__title,.lr-shop .wp-block-post-title{color:var(--lr-ink)!important;font-family:Archivo,'Arial Black',sans-serif!important;font-stretch:115%;font-weight:800!important;letter-spacing:-.01em}
.lr-shop a{color:var(--lr-red2)}
.lr-shop .wp-block-site-title a,.lr-shop .wp-block-site-title{display:block;width:200px;height:30px;background:url("$logo") left center/contain no-repeat;color:transparent!important;font-size:0!important;text-decoration:none}
.lr-shop .wp-block-woocommerce-mini-cart,.lr-shop .wc-block-mini-cart,.lr-shop .wp-block-woocommerce-cart-link,.lr-shop .wp-block-woocommerce-customer-account{display:none!important}
.lr-shop .wc-block-components-order-summary-item__image img,.lr-shop .wc-block-cart-item__image img{content:url("$mark");object-fit:contain;padding:8px;background:#1b1b1e!important;border-radius:8px}
.lr-shop .wc-block-components-checkout-order-summary__title-text{color:var(--lr-ink)!important;font-family:Archivo,'Arial Black',sans-serif;font-stretch:115%;font-weight:800}
.lr-shop header{border-bottom:1px solid var(--lr-line)}
/* fields */
.lr-shop .wc-block-components-text-input input,.lr-shop .wc-block-components-text-input textarea,.lr-shop .wc-block-components-textarea,
.lr-shop .wc-blocks-components-select__select,.lr-shop .wc-block-components-combobox .components-combobox-control__input,
.lr-shop .wc-block-components-form .wc-block-components-text-input input,.lr-shop input.input-text,.lr-shop select,.lr-shop textarea,
.lr-shop .wc-block-components-totals-coupon__input input{background:var(--lr-panel)!important;border:1px solid #3a3a40!important;color:var(--lr-ink)!important;border-radius:10px!important}
.lr-shop .wc-blocks-components-select__container{background:var(--lr-panel)!important;border-radius:10px}
.lr-shop .wc-blocks-components-select__label,.lr-shop .wc-block-components-text-input label,.lr-shop .wc-block-components-combobox label,.lr-shop label{color:var(--lr-mute)!important}
.lr-shop .wc-block-components-text-input input:focus,.lr-shop select:focus,.lr-shop textarea:focus{border-color:var(--lr-red)!important;box-shadow:0 0 0 1px var(--lr-red)!important;outline:0}
.lr-shop .wc-block-components-validation-error p,.lr-shop .wc-block-components-validation-error{color:var(--lr-red2)!important}
.lr-shop .wc-block-components-address-form__country,.lr-shop .lr-hidden{display:none!important}
.lr-shop .wc-block-components-checkbox__input{background:var(--lr-panel)!important;border-color:#4a4a52!important}
.lr-shop .wc-block-components-checkbox__input:checked{background:var(--lr-red)!important;border-color:var(--lr-red)!important}
.lr-shop .wc-block-components-checkbox__mark{fill:#fff!important}
/* panels */
.lr-shop .wc-block-components-sidebar .wc-block-components-panel,.lr-shop .wp-block-woocommerce-checkout-order-summary-block,
.lr-shop .wc-block-components-radio-control-accordion-option,.lr-shop .wc-block-components-radio-control__option,
.lr-shop .wc-block-cart__totals-title,.lr-shop .wp-block-woocommerce-cart-order-summary-block,.lr-shop .woocommerce-order-overview,
.lr-shop .woocommerce table.shop_table,.lr-shop .wc-block-order-confirmation-summary,.lr-shop .wc-block-order-confirmation-totals table{background:var(--lr-panel)!important;border-color:var(--lr-line)!important;color:var(--lr-text)!important;border-radius:12px}
.lr-shop .wc-block-components-totals-wrapper,.lr-shop .wc-block-components-order-summary,.lr-shop .wc-block-components-panel,.lr-shop table td,.lr-shop table th{border-color:var(--lr-line)!important}
.lr-shop .wc-block-components-radio-control__input{background:var(--lr-bg)!important;border-color:#4a4a52!important}
.lr-shop .wc-block-components-radio-control__input:checked{border-color:var(--lr-red)!important}
.lr-shop .wc-block-components-radio-control__input:checked:before{background:var(--lr-red)!important}
.lr-shop .wc-block-components-radio-control--highlight-checked .wc-block-components-radio-control-accordion-option--checked-option-highlighted,
.lr-shop .wc-block-components-radio-control--highlight-checked label.wc-block-components-radio-control__option--checked-option-highlighted{box-shadow:inset 0 0 0 1.5px var(--lr-red)!important}
.lr-shop .wc-block-components-order-summary-item__quantity{background:var(--lr-red)!important;border-color:var(--lr-red)!important;color:#fff!important;box-shadow:none!important}
.lr-shop .wc-block-components-order-summary-item__image img,.lr-shop .wc-block-components-product-image img{background:#1b1b1e}
.lr-shop .wc-block-components-product-metadata,.lr-shop .wc-block-components-product-details,.lr-shop .wc-item-meta{color:var(--lr-mute)!important;font-size:13px}
.lr-shop .wc-block-components-product-details strong,.lr-shop .wc-item-meta strong{color:var(--lr-text)}
.lr-shop .wc-block-components-totals-footer-item .wc-block-components-totals-item__value,.lr-shop .wc-block-components-totals-footer-item .wc-block-components-totals-item__label{color:var(--lr-ink)!important;font-weight:800}
.lr-shop .wc-block-components-totals-footer-item .wc-block-components-totals-item__value{color:var(--lr-red2)!important}
.lr-shop .wc-block-checkout__terms,.lr-shop .wc-block-components-checkout-step__description,.lr-shop .wc-block-components-checkout-step__heading-content{color:var(--lr-mute)!important}
/* buttons */
.lr-shop .wc-block-components-checkout-place-order-button,.lr-shop .wc-block-cart__submit-button,.lr-shop .wc-block-components-button:not(.is-link):not(.wc-block-components-totals-coupon__button),
.lr-shop .wp-element-button,.lr-shop .button,.lr-shop button.button{background:var(--lr-red)!important;color:#fff!important;border:0!important;border-radius:10px!important;font-weight:700!important;letter-spacing:.01em;min-height:52px}
.lr-shop .wc-block-components-checkout-place-order-button:hover,.lr-shop .wp-element-button:hover,.lr-shop .button:hover{background:#c40f19!important}
.lr-shop .wc-block-components-totals-coupon__button{background:#2a2a2e!important;color:var(--lr-ink)!important;border:0!important;border-radius:10px!important}
.lr-shop .wc-block-components-checkout-return-to-cart-button{color:var(--lr-mute)!important}
.lr-shop .wc-block-components-panel__button,.lr-shop .wc-block-components-panel__button-icon{color:var(--lr-text)!important;fill:currentColor}
.lr-shop .wc-block-components-notice-banner{background:var(--lr-panel)!important;color:var(--lr-ink)!important;border-color:var(--lr-red)!important}
.lr-shop .wc-block-components-notice-banner>svg{fill:var(--lr-red)!important;background:transparent!important}
CSS;
}
