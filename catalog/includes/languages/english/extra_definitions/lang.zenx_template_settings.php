<?php
/** @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE */
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }
/**
 * Storefront texts for the zenX pop-up cart / Quick View.
 * To translate: copy this file into your language's
 * extra_definitions folder and change the texts; the English
 * wording in the code is only a fallback.
 */
$define = [
    'ZENX_TPL_TEXT_LOGIN_FOR_PRICES' => 'Please log in to see prices and order.',
    'ZENX_TPL_TEXT_NOT_SELLING' => 'This store is not taking orders online right now.',
    'ZENX_TPL_TEXT_QUANTITY' => 'Please enter a quantity greater than zero.',
    'ZENX_TPL_TEXT_ADDED_TO_CART' => 'Added to cart',
    'ZENX_TPL_TEXT_REMOVED_FROM_CART' => 'Removed from cart',
    'ZENX_TPL_TEXT_COUPON_APPLIED' => 'Coupon applied',
    'ZENX_TPL_TEXT_COUPON_REMOVED' => 'Coupon removed',
    'ZENX_TPL_TEXT_COUPON_ESTIMATE' => 'Estimated until you log in.',
];
return $define;
