<?php
if (!defined('ABSPATH')) exit;
$cart = WC()->cart->get_cart();
?>
<div class="notices">
    <?php wc_print_notices(); ?>
</div>
<?php if (empty($cart)): ?>
    <div style="text-align:center; padding:20px;">سبد خرید شما خالی است.</div>
    <?php else: ?>

<div class="custom-cart-container">
        <div class="custom-cart-summary">
            <h3>جزئیات قیمت</h3>
            <div class="custom-price-row">
                <span>قیمت محصولات:</span>
                <span><?php echo wc_price(WC()->cart->get_subtotal()); ?></span>
            </div>

            <?php if (WC()->cart->get_discount_total() > 0): ?>
                <div class="custom-price-row">
                    <span>تخفیف:</span>
                    <span>-<?php echo wc_price(WC()->cart->get_discount_total()); ?></span>
                </div>
            <?php endif; ?>

            <div class="custom-price-row">
                <span>هزینه ارسال:</span>
                <span><?php echo wc_price(WC()->cart->get_shipping_total()); ?></span>
            </div>
            <div class="custom-price-total">
                <strong>مبلغ قابل پرداخت</strong>
                <strong><?php echo wc_price(WC()->cart->get_total('edit')); ?></strong>
            </div>
            <a href="<?php echo wc_get_checkout_url(); ?>" class="custom-checkout-button">تایید و ادامه</a>
        </div>

        <div class="custom-cart-items">
            <?php foreach ($cart as $cart_item_key => $cart_item): ?>
                <?php $_product = $cart_item['data']; ?>
                <div class="custom-cart-item" data-key="<?php echo esc_attr($cart_item_key); ?>">
                    <div class="custom-cart-item-image">
                        <?php echo $_product->get_image(); ?>
                    </div>
                    <div class="custom-cart-item-details">
                        <h4><a href="<?php echo $_product->get_permalink(); ?>"><?php echo $_product->get_name(); ?></a></h4>
                        <div class="items">
                            <div class="custom-cart-qty">
                                <button class="qty-minus" type="button" aria-label="کم کردن"><img src="<?php echo CUSTOM_CART_PLUGIN_URL . 'assets/images/negative.png'; ?>" alt="-"></button>

                                <span class="qty-display"><?php echo esc_html($cart_item['quantity']); ?></span>

                                <button class="qty-plus" type="button" aria-label="افزایش"><img src="<?php echo CUSTOM_CART_PLUGIN_URL . 'assets/images/plus.png'; ?>" alt="+"></button>

                                <button class="remove-item" type="button" aria-label="حذف"><img src="<?php echo CUSTOM_CART_PLUGIN_URL . 'assets/images/delete.png'; ?>" alt="delete"></button>
                            </div>

                            <div class="custom-cart-item-actions">
                                <span class="item-price">
                                    <?php echo wc_price($_product->get_price() * $cart_item['quantity']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="custom-cart-coupon">
                <?php
                $applied = WC()->cart->get_applied_coupons();
                if (!empty($applied)):
                ?>
                    <div class="applied-coupons">
                        <h4>کدهای تخفیف اعمال‌شده</h4>
                        <?php foreach ($applied as $coupon): ?>
                            <div class="applied-coupon" data-coupon="<?php echo esc_attr($coupon); ?>">
                                <span class="coupon-code"><?php echo esc_html($coupon); ?></span>
                                <button class="remove-coupon" type="button" data-coupon="<?php echo esc_attr($coupon); ?>">حذف کد</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="coupon-form">
                    <input type="text" placeholder="کد تخفیف" id="coupon-code">
                    <button disabled id="apply-coupon">اعمال کد تخفیف</button>
                </div>
            </div>
        </div>
</div>
<?php endif; ?>
