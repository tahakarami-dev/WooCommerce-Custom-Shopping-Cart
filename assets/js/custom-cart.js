jQuery(document).ready(function($) {
    window.alert = function() {};

    // helper: replace container with returned fragment HTML
    function refreshCart(fragments) {
        if (fragments && fragments.custom_cart_html) {
            $('.custom-cart-container').replaceWith(fragments.custom_cart_html);
        }
    }

    // helper: send ajax and handle response without alerts
    function ajaxRequest(data, callbacks) {
        callbacks = callbacks || {};
        $.post(customCartAjax.ajax_url, data)
            .done(function(response) {
                if (response.success && response.data && response.data.fragments) {
                    refreshCart(response.data.fragments);
                    if (typeof callbacks.success === 'function') callbacks.success(response);
                } else {
                    // even on error, try to refresh fragments if present
                    if (response.data && response.data.fragments) {
                        refreshCart(response.data.fragments);
                    }
                    if (typeof callbacks.error === 'function') callbacks.error(response);
                }
            })
            .fail(function() {
                // شبکه یا خطای سرور
                if (typeof callbacks.fail === 'function') callbacks.fail();
            });
    }

    // ---------- Quantity controls ----------
    // کاهش
    $(document).on('click', '.qty-minus', function(e) {
        e.preventDefault();
        var container = $(this).closest('.custom-cart-item');
        var key = container.data('key');
        if (!key) return;
        
        ajaxRequest({
            action: 'update_cart_item_quantity',
            nonce: customCartAjax.nonce,
            cart_item_key: key,
            quantity: parseInt(container.find('.qty-display').text()) - 1
        });
    });

    // افزایش
    $(document).on('click', '.qty-plus', function(e) {
        e.preventDefault();
        var container = $(this).closest('.custom-cart-item');
        var key = container.data('key');
        if (!key) return;
        
        ajaxRequest({
            action: 'update_cart_item_quantity',
            nonce: customCartAjax.nonce,
            cart_item_key: key,
            quantity: parseInt(container.find('.qty-display').text()) + 1
        });
    });

    // ---------- Remove item ----------
    $(document).on('click', '.remove-item', function(e) {
        e.preventDefault();
        var key = $(this).closest('.custom-cart-item').data('key');
        if (!key) return;
        
        ajaxRequest({
            action: 'remove_cart_item',
            nonce: customCartAjax.nonce,
            cart_item_key: key
        });
    });

    // ---------- Coupon apply ----------
    $(document).on('input', '#coupon-code', function() {
        $('#apply-coupon').prop('disabled', $(this).val().trim().length === 0);
    });

    $(document).on('click', '#apply-coupon', function(e) {
        e.preventDefault();
        var code = $('#coupon-code').val().trim();
        if (!code) return;
        
        ajaxRequest({
            action: 'apply_cart_coupon',
            nonce: customCartAjax.nonce,
            coupon_code: code
        }, {
            success: function() {
                $('#coupon-code').val('');
                $('#apply-coupon').prop('disabled', true);
            }
        });
    });

    // ---------- Remove applied coupon ----------
    $(document).on('click', '.remove-coupon', function(e) {
        e.preventDefault();
        var coupon = $(this).data('coupon') || $(this).closest('.applied-coupon').data('coupon');
        if (!coupon) return;
        
        ajaxRequest({
            action: 'remove_cart_coupon',
            nonce: customCartAjax.nonce,
            coupon_code: coupon
        });
    });

    // ---------- Handle form submit enter key for coupon input ----------
    $(document).on('keydown', '#coupon-code', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            if (!$('#apply-coupon').prop('disabled')) {
                $('#apply-coupon').trigger('click');
            }
        }
    });
});