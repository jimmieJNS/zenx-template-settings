<?php
/** @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE */
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }
/**
 * Storefront texts for the zenX pop-up cart / Quick View.
 * To translate: copy this file into your language's
 * extra_definitions folder and change the texts; the English
 * wording in the code is only a fallback.
 * Texts with %s are sprintf() patterns: keep the %s (it is filled
 * in with a phone number or coupon code) and write a percent
 * sign as %% so it prints as one %.
 */
$define = [
    'ZENX_TPL_TEXT_LOGIN_FOR_PRICES' => 'Please log in to see prices and order.',
    'ZENX_TPL_TEXT_NOT_SELLING' => 'This store is not taking orders online right now.',
    'ZENX_TPL_TEXT_QUANTITY' => 'Please enter a quantity greater than zero.',
    'ZENX_TPL_TEXT_QUANTITY_TOO_LARGE' => 'Please enter a quantity of 1,000,000 or less.',
    'ZENX_TPL_TEXT_LOWER_PRICE' => 'For an even lower price, add to cart.',
    'ZENX_TPL_TEXT_ADDED_TO_CART' => 'Added to cart',
    'ZENX_TPL_TEXT_REMOVED_FROM_CART' => 'Removed from cart',
    'ZENX_TPL_TEXT_COUPON_APPLIED' => 'Coupon applied',
    'ZENX_TPL_TEXT_COUPON_REMOVED' => 'Coupon removed',
    'ZENX_TPL_TEXT_COUPON_ESTIMATE' => 'Estimated until you log in.',
    'ZENX_TPL_TEXT_POPUP_CART_OFF' => 'Pop-up cart is turned off.',
    'ZENX_TPL_TEXT_QUICKVIEW_OFF' => 'Quick View is turned off.',
    'ZENX_TPL_TEXT_POST_REQUIRED' => 'POST required.',
    'ZENX_TPL_TEXT_SESSION_EXPIRED' => 'Your session expired. Please reload the page and try again.',
    'ZENX_TPL_TEXT_CART_UNAVAILABLE' => 'Cart is unavailable.',
    'ZENX_TPL_TEXT_NO_PRODUCT' => 'No product selected.',
    'ZENX_TPL_TEXT_PRODUCT_UNAVAILABLE' => 'That product is not available.',
    'ZENX_TPL_TEXT_CALL_FOR_PRICE' => 'Call for Price',
    'ZENX_TPL_TEXT_CALL_PHONE' => 'Call %s.',
    'ZENX_TPL_TEXT_CANNOT_ADD_ONLINE' => 'This product cannot be added to the cart online.',
    'ZENX_TPL_TEXT_CHOOSE_OPTIONS_MESSAGE' => 'Please choose your options on the product page.',
    'ZENX_TPL_TEXT_MAX_QUANTITY' => 'Maximum quantity for this product is in your cart.',
    'ZENX_TPL_TEXT_QUANTITY_ADJUSTED' => 'Quantity adjusted to available stock.',
    'ZENX_TPL_TEXT_OUT_OF_STOCK' => 'That product is out of stock.',
    'ZENX_TPL_TEXT_NO_CART_ITEM' => 'No cart item selected.',
    'ZENX_TPL_TEXT_ENTER_COUPON' => 'Please enter a coupon code.',
    'ZENX_TPL_TEXT_CART_EMPTY' => 'Your cart is empty.',
    'ZENX_TPL_TEXT_COUPONS_UNAVAILABLE' => 'Coupons are not available right now.',
    'ZENX_TPL_TEXT_COUPON_INVALID' => 'Coupon code "%s" is not a valid code.',
    'ZENX_TPL_TEXT_PRICED_TOO_LOW' => "Priced so low, we're not able to advertise it. Add to cart for price.",
    'ZENX_TPL_TEXT_RECAPTCHA' => 'Please complete the reCAPTCHA check and try again.',
];
return $define;
