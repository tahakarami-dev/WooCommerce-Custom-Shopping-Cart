<?php
/**
 * Plugin Name: سبد خرید سفارشی ووکامرس
 * Description: افزونه اختصاصی سبد خرید فنسکو
 * Version: 1.1.0
 * Author: طاها کرمی 
 */

if (!defined('ABSPATH')) {
    exit;
}

define('CUSTOM_CART_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CUSTOM_CART_PLUGIN_PATH', plugin_dir_path(__FILE__));

// Load CSS and JS
add_action('wp_enqueue_scripts', 'custom_cart_enqueue_scripts');
function custom_cart_enqueue_scripts() {
    wp_enqueue_style('custom-cart-css', CUSTOM_CART_PLUGIN_URL . 'assets/css/custom-cart.css');
    wp_enqueue_script('custom-cart-js', CUSTOM_CART_PLUGIN_URL . 'assets/js/custom-cart.js', ['jquery'], null, true);

    wp_localize_script('custom-cart-js', 'customCartAjax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('custom_cart_nonce')
    ]);
}

// Shortcode to display the custom cart
add_shortcode('custom_wc_cart', 'custom_cart_shortcode');
function custom_cart_shortcode() {
    ob_start();
    wc_get_template('custom-cart-template.php', [], '', CUSTOM_CART_PLUGIN_PATH . 'templates/');
    return ob_get_clean();
}

// Ajax: Update quantity
add_action('wp_ajax_update_cart_item_quantity', 'custom_update_cart_item_quantity');
add_action('wp_ajax_nopriv_update_cart_item_quantity', 'custom_update_cart_item_quantity');
function custom_update_cart_item_quantity() {
    check_ajax_referer('custom_cart_nonce', 'nonce');

    $cart_item_key = isset($_POST['cart_item_key']) ? sanitize_text_field($_POST['cart_item_key']) : '';
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    $quantity = max(1, $quantity);

    if (!$cart_item_key || !WC()->cart->get_cart_item($cart_item_key)) {
        wc_add_notice('محصول پیدا نشد.', 'error');
        wp_send_json_error(['fragments' => custom_get_cart_fragments()]);
    }

    WC()->cart->set_quantity($cart_item_key, $quantity, true);
    WC()->cart->calculate_totals();

    wp_send_json_success(['fragments' => custom_get_cart_fragments()]);
}

// حذف محصول
add_action('wp_ajax_remove_cart_item', 'custom_remove_cart_item');
add_action('wp_ajax_nopriv_remove_cart_item', 'custom_remove_cart_item');
function custom_remove_cart_item() {
    check_ajax_referer('custom_cart_nonce', 'nonce');

    $cart_item_key = isset($_POST['cart_item_key']) ? sanitize_text_field($_POST['cart_item_key']) : '';
    if (!$cart_item_key || !WC()->cart->get_cart_item($cart_item_key)) {
        wp_send_json_success(['fragments' => custom_get_cart_fragments()]);
        return;
    }

    WC()->cart->remove_cart_item($cart_item_key);
    WC()->cart->calculate_totals();
    wp_send_json_success(['fragments' => custom_get_cart_fragments()]);
}
// اعمال کد تخفیف
add_action('wp_ajax_apply_cart_coupon', 'custom_apply_cart_coupon');
add_action('wp_ajax_nopriv_apply_cart_coupon', 'custom_apply_cart_coupon');
function custom_apply_cart_coupon() {
    check_ajax_referer('custom_cart_nonce', 'nonce');

    $coupon_code = isset($_POST['coupon_code']) ? sanitize_text_field($_POST['coupon_code']) : '';

    if (empty($coupon_code)) {
        wp_send_json_error(['message' => 'کد تخفیف را وارد کنید.', 'fragments' => custom_get_cart_fragments()]);
    }

    $applied = WC()->cart->apply_coupon($coupon_code);
    WC()->cart->calculate_totals();

    if ($applied) {
        wc_add_notice('کد تخفیف با موفقیت اعمال شد.', 'success');
        wp_send_json_success(['fragments' => custom_get_cart_fragments()]);
    } else {
        wc_add_notice('کد تخفیف معتبر نیست یا قابل اعمال نیست.', 'error');
        wp_send_json_error(['fragments' => custom_get_cart_fragments()]);
    }
}

// حذف (غیرفعال) کد تخفیف
add_action('wp_ajax_remove_cart_coupon', 'custom_remove_cart_coupon');
add_action('wp_ajax_nopriv_remove_cart_coupon', 'custom_remove_cart_coupon');
function custom_remove_cart_coupon() {
    check_ajax_referer('custom_cart_nonce', 'nonce');

    $coupon_code = isset($_POST['coupon_code']) ? sanitize_text_field($_POST['coupon_code']) : '';

    if (empty($coupon_code)) {
        wp_send_json_error(['message' => 'کد تخفیف نامشخص است.', 'fragments' => custom_get_cart_fragments()]);
    }

    $applied = WC()->cart->get_applied_coupons();
    if (!in_array($coupon_code, $applied)) {
        wc_add_notice('این کد تخفیف اعمال نشده است.', 'error');
        wp_send_json_error(['fragments' => custom_get_cart_fragments()]);
    }

    WC()->cart->remove_coupon($coupon_code);
    WC()->cart->calculate_totals();
    wc_add_notice('کد تخفیف غیرفعال شد.', 'success');

    wp_send_json_success(['fragments' => custom_get_cart_fragments()]);
}

// Return updated cart fragments
function custom_get_cart_fragments() {
    ob_start();
    wc_get_template('custom-cart-template.php', [], '', CUSTOM_CART_PLUGIN_PATH . 'templates/');
    $html = ob_get_clean();

    return [
        'custom_cart_html' => $html
    ];
}
