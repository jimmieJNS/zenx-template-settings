<?php
/** @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE */
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }
require_once __DIR__ . '/../ZenxTplShop.php';
/**
 * zenX Ajax pop-up cart (encapsulated).
 *
 * Modern replacement for "Mobile Ajax Add To Cart Popup" v1.1 (2019, Zen Cart
 * 1.5.6, knuckle_101, GPL): same idea — add from listing/home/product without a
 * page reload and show a pop-up — rebuilt for Zen Cart 2.2.2 / PHP 8.3 /
 * Bootstrap 5. Fixes vs the original: session securityToken (CSRF) required,
 * no eval() of responses, no bundled ancient jQuery, no root endpoint file,
 * no core-file overrides, decimal quantities preserved (flooring), Call for
 * Price and attribute-required products are never silently added.
 *
 * Endpoint (core ajax front controller):
 *   ajax.php?act=zenxCart&method=add|remove|state   (POST, X-Requested-With)
 * Toggle: Tools > zenX Template Settings > Pop-up cart
 *         (ZENX_TPL_POPUP_CART). When off, every method refuses.
 */
class zcZenxCart extends base
{
    /** The only methods a browser may call (checked by Zen Cart 2.2.3+). */
    public const ALLOWED_METHODS = ['state', 'add', 'remove', 'applyCoupon', 'removeCoupon', 'saveComments', 'getActiveCoupons'];
    private function optCol(string $column, string $alias, string $default): string
    {
        global $db;
        static $cache = [];
        if (!isset($cache[$column])) {
            $r = $db->Execute("SHOW COLUMNS FROM " . TABLE_PRODUCTS . " LIKE '" . zen_db_input($column) . "'");
            $cache[$column] = !$r->EOF;
        }
        return $cache[$column] ? 'p.' . $column : $default . ' AS ' . $alias;
    }
    private function xsellTable(): string
    {
        return (defined('DB_PREFIX') ? (string)DB_PREFIX : '') . 'products_xsell';
    }

    /** Set by itemShipping(): a shipping plugin is installed but the
     *  owner has named no free-shipping tags, so the bar must hide. */
    private bool $freeShippingBarHidden = false;
    /** Set by itemShipping(): a shipping plugin decides free shipping
     *  only strictly over its threshold, so exactly-at does not qualify. */
    private bool $freeShippingStrictlyOver = false;

    /** Maximum order-instructions length (characters). */
    const COMMENTS_MAX_LENGTH = 2000;

    private function enabled(): bool
    {
        if (defined('ZENX_TPL_POPUP_CART')) return (string)ZENX_TPL_POPUP_CART === '1';
        // Dual-read legacy JNS_TPL_ key on pre-rename stores.
        return defined('JNS_TPL_POPUP_CART') && (string)JNS_TPL_POPUP_CART === '1';
    }

    /** Call-us phone: ZENX_TPL_CALL_US_PHONE when set, otherwise the
     * Store phone, otherwise the My Store telephone (same chain as the
     * template's zenx_call_us_phone()). */
    private function callUsPhone(): string
    {
        foreach (['ZENX_TPL_CALL_US_PHONE', 'JNS_TPL_CALL_US_PHONE',
                  'ZENX_TPL_HEADER_PHONE', 'JNS_TPL_HEADER_PHONE',
                  'STORE_TELEPHONE_CUSTSERVICE', 'STORE_TELEPHONE'] as $key) {
            if (defined($key) && trim((string)constant($key)) !== '') {
                return trim((string)constant($key));
            }
        }
        return '';
    }
    private function guard(): ?array
    {
        if (!$this->enabled()) {
            return ['ok' => false, 'error' => 'disabled', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_POPUP_CART_OFF', 'Pop-up cart is turned off.')];
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            return ['ok' => false, 'error' => 'method', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_POST_REQUIRED', 'POST required.')];
        }
        $token = is_string($_POST['securityToken'] ?? null) ? $_POST['securityToken'] : '';
        $sessionToken = (string)($_SESSION['securityToken'] ?? '');
        if ($token === '' || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
            return ['ok' => false, 'error' => 'token', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_SESSION_EXPIRED', 'Your session expired. Please reload the page and try again.')];
        }
        if (ZenxTplShop::pricesHidden()) {
            return ['ok' => false, 'error' => 'login', 'message' => ZenxTplShop::hiddenMessage()];
        }
        if (!isset($_SESSION['cart']) || !is_object($_SESSION['cart'])) {
            return ['ok' => false, 'error' => 'cart', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_CART_UNAVAILABLE', 'Cart is unavailable.')];
        }
        return null;
    }

    private function productUrl(int $pid): string
    {
        return html_entity_decode(zen_href_link(zen_get_info_page($pid), 'products_id=' . $pid), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Per-product shipping facts for cart lines, shared by the
     * free-shipping bar and the per-item labels in the pop-up. One query
     * for the cart's product ids; eligibility is the same rule as
     * freeShipping(): the owner names the product "Shipping" field
     * values (tags) that count in ZENX_TPL_FREE_SHIPPING_TAGS
     * (case-insensitive; status 3 never counts; always-free status 1
     * always counts). No shipping-plugin rule number is assumed:
     * rule 1 in zenX Shipping / Advanced Shipper is just the first
     * rule the owner added, not a free-shipping rule.
     * Availability follows the listing filters (Dec 10 2026): In Stock =
     * Shipping 'Stock' with quantity on hand; everything else ships from
     * the vendor — the store can drop-ship it, so it is never labelled
     * "Out of Stock" in the cart.
     * Returns [products_id => ['free_eligible'=>bool, 'always_free'=>bool,
     * 'availability'=>'in_stock'|'vendor']].
     */
    private function itemShipping(array $products): array
    {
        global $db;
        $eligibleValues = [];
        $tagsSetting = defined('ZENX_TPL_FREE_SHIPPING_TAGS') ? (string)ZENX_TPL_FREE_SHIPPING_TAGS
            : (defined('JNS_TPL_FREE_SHIPPING_TAGS') ? (string)JNS_TPL_FREE_SHIPPING_TAGS : '');
        foreach (explode(',', $tagsSetting) as $tag) {
            $tag = strtolower(trim($tag));
            if ($tag !== '') $eligibleValues[$tag] = true;
        }
        // With a shipping plugin installed (zenX Shipping or Advanced
        // Shipper) and no tags named, nothing can be promised free:
        // the bar hides instead of guessing. Without a shipping
        // plugin and no tags named, every line counts, as before.
        $prefix = defined('DB_PREFIX') ? (string)DB_PREFIX : '';
        $hasShippingPlugin = false;
        foreach (['zenx_shipping_tag_methods', 'advshipper_method_custom_product_field_values'] as $table) {
            $name = $prefix . $table;
            if ($db->Execute("SHOW TABLES LIKE '" . str_replace('_', '\\_', $name) . "'")->RecordCount() > 0) {
                $hasShippingPlugin = true;
                break;
            }
        }
        $restrictToTags = $eligibleValues !== [] || $hasShippingPlugin;
        $this->freeShippingBarHidden = $hasShippingPlugin && $eligibleValues === [];
        $this->freeShippingStrictlyOver = $hasShippingPlugin;
        $ids = [];
        foreach ($products as $p) {
            $ids[(int)zen_get_prid($p['id'])] = true;
        }
        $out = [];
        if ($ids) {
            $r = $db->Execute(
                "SELECT p.products_id, p.products_quantity, p.product_is_always_free_shipping, " . $this->optCol('Shipping', 'Shipping', "''") . ", " . $this->optCol('ships_from_vendor', 'ships_from_vendor', '0') . " FROM " . TABLE_PRODUCTS .
                " p WHERE p.products_id IN (" . implode(',', array_keys($ids)) . ")"
            );
            while (!$r->EOF) {
                $row = $r->fields;
                $alwaysFree = (int)($row['product_is_always_free_shipping'] ?? 0);
                // Status 3 = never free shipping: excluded even when its
                // Shipping value is one of the owner's free-shipping tags.
                // Status 1 = always free: ships free on its own (the
                // always_free label), with no threshold math — it does
                // not count toward the free-shipping bar for the rest of the
                // cart, matching zenX Shipping's quote.
                $eligible = $alwaysFree !== 3 && $alwaysFree !== 1
                    && (!$restrictToTags || isset($eligibleValues[strtolower(trim((string)($row['Shipping'] ?? '')))]));
                // Stores without the custom Shipping column go by quantity alone.
                $hasShippingColumn = strpos($this->optCol('Shipping', 'Shipping', "''"), 'p.') === 0;
                $stockValue = defined('ZENX_TPL_STOCK_VALUE') ? trim((string)ZENX_TPL_STOCK_VALUE) : 'Stock';
                $inStock = (!$hasShippingColumn || $stockValue === '' || strcasecmp(trim((string)($row['Shipping'] ?? '')), $stockValue) === 0)
                    && (float)($row['products_quantity'] ?? 0) > 0;
                $out[(int)$row['products_id']] = [
                    'free_eligible' => $eligible,
                    'always_free' => $alwaysFree === 1,
                    'availability' => $inStock ? 'in_stock' : 'vendor',
                ];
                $r->MoveNext();
            }
        }
        return $out;
    }

    /**
     * Free-shipping progress toward the Free shipping amount setting.
     * A cart line counts toward the threshold when its product
     * Shipping field is one of the owner's free-shipping tags
     * (ZENX_TPL_FREE_SHIPPING_TAGS), or the product is
     * always-free-shipping. With a shipping plugin installed and no
     * tags named the bar hides (show_bar false, threshold shown as
     * zero) rather than promising free shipping it cannot verify.
     */
    private function freeShipping(array $products, ?array $ship = null): array
    {
        global $db, $currencies;
        $threshold = defined('ZENX_TPL_FREE_SHIPPING_THRESHOLD') ? (float)ZENX_TPL_FREE_SHIPPING_THRESHOLD
            : (defined('JNS_TPL_FREE_SHIPPING_THRESHOLD') ? (float)JNS_TPL_FREE_SHIPPING_THRESHOLD : 0.0);
        $ship = $ship ?? $this->itemShipping($products);
        $eligible = 0.0;
        $hasIneligible = false;
        $hasAlwaysFree = false;
        $hasPaidLine = false;
        foreach ($products as $p) {
            $prid = (int)zen_get_prid($p['id']);
            if (!empty($ship[$prid]['always_free'])) {
                // Ships free by itself; no bar math, and not an
                // ineligible line holding the rest back.
                $hasAlwaysFree = true;
                continue;
            }
            $hasPaidLine = true;
            $isEligible = (bool)($ship[$prid]['free_eligible'] ?? false);
            $line = $this->lineTotal($p);
            if ($isEligible) {
                $eligible += $line;
            } else {
                $hasIneligible = true;
            }
        }
        // Always-free-only cart is fully qualified at $0 shipping.
        $allAlwaysFree = $hasAlwaysFree && !$hasPaidLine;
        $remaining = $allAlwaysFree ? 0.0 : max(0.0, $threshold - $eligible);
        $showBar = $threshold > 0 && !$this->freeShippingBarHidden;
        $qualified = $showBar && ($allAlwaysFree
            || ($this->freeShippingStrictlyOver ? $eligible > $threshold : $eligible >= $threshold));
        if ($showBar && !$qualified) {
            // Never "You're $0.00 away": exactly at the amount with a
            // shipping plugin (strictly over), or prices with more
            // decimals than are shown, still need a little more.
            // Show at least the smallest unit of the currency.
            $decimals = 2;
            $code = $_SESSION['currency'] ?? '';
            if (isset($currencies->currencies[$code]['decimal_places'])) {
                $decimals = max(0, (int)$currencies->currencies[$code]['decimal_places']);
            }
            $remaining = max($remaining, pow(10, -$decimals));
        }
        return [
            'show_bar' => $showBar,
            'threshold' => $currencies->format($showBar ? $threshold : 0.0),
            'eligible_total' => $currencies->format($eligible),
            'remaining' => $currencies->format($remaining),
            'percent' => !$showBar ? 0 : ($allAlwaysFree ? 100
                : (int)min(100, round($eligible / $threshold * 100))),
            // Shipping plugins grant free shipping only strictly over
            // their threshold; exactly at it is not yet qualified.
            'qualified' => $qualified,
            'has_eligible' => $allAlwaysFree || $eligible > 0,
            'has_ineligible' => $hasIneligible,
            'has_always_free' => $hasAlwaysFree,
        ];
    }

    /** A cart line as the store shows it: tax when set, one-time charges included.
     *  No rounding here: rounding to the shopper's currency decimals
     *  before conversion broke zero-decimal currencies (yen lines came
     *  out in whole dollars). $currencies->format() rounds for display. */
    private function lineTotal(array $p): float
    {
        $rate = (float)zen_get_tax_rate($p['tax_class_id'] ?? 0);
        return zen_add_tax((float)$p['final_price'], $rate) * (float)$p['quantity']
            + zen_add_tax((float)($p['onetime_charges'] ?? 0), $rate);
    }

    /** Current cart contents, formatted for the pop-up. */
    private function cartState(array $extra = []): array
    {
        global $currencies;
        $cs = $this->couponState();
        $items = [];
        $products = $_SESSION['cart']->get_products();
        if (!is_array($products)) {
            $products = [];
        }
        // Per-item shipping facts (free-shipping eligibility + In Stock /
        // Ships from Vendor), computed once and shared with the bar.
        $ship = $this->itemShipping($products);
        if (is_array($products)) {
            foreach ($products as $p) {
                $prid = (int)zen_get_prid($p['id']);
                $qty = (float)$p['quantity'];
                $unit = (float)$p['final_price'];
                $rate = (float)zen_get_tax_rate($p['tax_class_id'] ?? 0);
                $items[] = [
                    'uprid' => (string)$p['id'],
                    'products_id' => $prid,
                    'name' => (string)$p['name'],
                    'model' => (string)($p['model'] ?? ''),
                    'image' => !empty($p['image']) ? DIR_WS_IMAGES . $p['image'] : '',
                    'url' => $this->productUrl($prid),
                    'qty' => $qty,
                    'qty_display' => rtrim(rtrim(number_format($qty, 2, '.', ''), '0'), '.'),
                    'unit_price' => ZenxTplShop::money($unit, $rate),
                    'line_total' => $currencies->format($this->lineTotal($p)),
                    'free_eligible' => (bool)($ship[$prid]['free_eligible'] ?? false),
                    'always_free' => (bool)($ship[$prid]['always_free'] ?? false),
                    'availability' => (string)($ship[$prid]['availability'] ?? 'vendor'),
                ];
            }
        }
        return array_merge([
            'ok' => true,
            'may_buy' => ZenxTplShop::mayBuy(),
            'count' => (int)$_SESSION['cart']->count_contents(),
            'subtotal' => $currencies->format($_SESSION['cart']->show_total()),
            'items' => $items,
            'free_shipping' => $this->freeShipping($products, $ship),
            'cart_url' => html_entity_decode(zen_href_link(FILENAME_SHOPPING_CART), ENT_QUOTES, 'UTF-8'),
            'checkout_url' => html_entity_decode(zen_href_link((defined('ZENX_OPC_ENABLED') && in_array(strtolower(trim((string)ZENX_OPC_ENABLED)), ['true','1','yes','on'], true) && defined('FILENAME_ZENX_CHECKOUT')) ? FILENAME_ZENX_CHECKOUT : FILENAME_CHECKOUT_SHIPPING, '', 'SSL'), ENT_QUOTES, 'UTF-8'),
            'coupon' => $cs['coupon'],
            'comments' => isset($_SESSION['comments']) ? (string)$_SESSION['comments'] : '',
            'active_coupons' => self::activeCoupons(),
        ], $extra);
    }

    /** Available Accessories / frequently-bought-together for the pop-up. */
    private function accessories(int $pid, int $masterCat): array
    {
        global $db, $currencies;
        $out = [];
        if ($db->Execute("SHOW TABLES LIKE '" . $this->xsellTable() . "'")->RecordCount() === 0) {
            return $out;
        }
        $r = $db->Execute(
            "SELECT p.products_id, p.products_image, p.products_price, p.product_is_call,
                    p.product_is_free, " . $this->optCol('map_enabled', 'map_enabled', '0') . ", " . $this->optCol('map_price', 'map_price', '0') . ", p.master_categories_id, p.products_quantity_order_min,
                    pd.products_name, s.specials_new_products_price
             FROM " . $this->xsellTable() . " x
             JOIN " . TABLE_PRODUCTS . " p ON p.products_id = x.xsell_id AND p.products_status = 1
             JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd
               ON pd.products_id = p.products_id AND pd.language_id = " . (int)$_SESSION['languages_id'] . "
             LEFT JOIN " . TABLE_SPECIALS . " s ON s.products_id = p.products_id AND s.status = 1
             WHERE x.products_id = " . (int)$pid . "
             ORDER BY x.sort_order, x.xsell_id LIMIT 24"
        );
        $inCart = [];
        foreach ((array)$_SESSION['cart']->get_products() as $p) {
            $inCart[(int)zen_get_prid($p['id'])] = true;
        }
        while (!$r->EOF && count($out) < 4) {
            $row = $r->fields;
            $id = (int)$row['products_id'];
            $r->MoveNext();
            // Sister colors live in the same master category; accessories do not.
            // Accessories already in the cart are not offered again.
            if ($id === $pid || isset($inCart[$id]) || (int)$row['master_categories_id'] === $masterCat) {
                continue;
            }
            [, $price] = ZenxTplShop::prices($id, (int)$row['product_is_free'] === 1);
            $isCfp = ZenxTplShop::isCallForPrice($row);
            if ($isCfp || zen_requires_attribute_selection($id)) {
                continue;
            }
            $min = (float)($row['products_quantity_order_min'] ?? 1);
            $out[] = [
                'products_id' => $id,
                'name' => (string)$row['products_name'],
                'image' => !empty($row['products_image']) ? DIR_WS_IMAGES . $row['products_image'] : '',
                'url' => $this->productUrl($id),
                'price' => (int)($row['map_enabled'] ?? 0) === 1
                    ? ((float)($row['map_price'] ?? 0) > 0
                        ? $currencies->format((float)$row['map_price']) . ' ' . ZenxTplShop::text('ZENX_TPL_TEXT_LOWER_PRICE', 'For an even lower price, add to cart.')
                        : ZenxTplShop::text('ZENX_TPL_TEXT_PRICED_TOO_LOW', 'Priced so low, we\'re not able to advertise it. Add to cart for price.'))
                    : ZenxTplShop::money($price, ZenxTplShop::taxRate($id)),
                'qty' => $min > 1 ? $min : 1,
            ];
        }
        return $out;
    }

    /**
     * Accessories for the current cart: anchored on the last product added
     * (kept in session), so state/remove/reopen responses keep the
     * "You may also need" panel instead of dropping it.
     */
    private function accessoriesForCart(): array
    {
        global $db;
        $anchor = (int)(($_SESSION['zenx_cart_anchor_pid'] ?? $_SESSION['jns_cart_anchor_pid'] ?? 0));
        $candidates = [];
        if ($anchor > 0) {
            $candidates[] = $anchor;
        }
        foreach ((array)$_SESSION['cart']->get_products() as $p) {
            $candidates[] = (int)zen_get_prid($p['id']);
        }
        foreach (array_unique($candidates) as $pid) {
            $r = $db->Execute(
                "SELECT master_categories_id FROM " . TABLE_PRODUCTS .
                " WHERE products_id = " . (int)$pid . " LIMIT 1"
            );
            if ($r->EOF) {
                continue;
            }
            $acc = $this->accessories($pid, (int)$r->fields['master_categories_id']);
            if ($acc) {
                return $acc;
            }
        }
        return [];
    }

    public function state(): array
    {
        if ($err = $this->guard()) {
            return $err;
        }
        return $this->cartState(['accessories' => $this->accessoriesForCart()]);
    }

    public function add(): array
    {
        global $db;
        if ($err = $this->guard()) {
            return $err;
        }
        // Showcase/showroom stores show prices but do not sell, and a
        // customer with authorization status 2/3 may not buy: core's
        // zen_run_normal() plus the customer's own status decides.
        if (!ZenxTplShop::mayBuy()) {
            return ['ok' => false, 'error' => 'not_selling',
                'message' => ZenxTplShop::text('ZENX_TPL_TEXT_NOT_SELLING', 'This store is not taking orders online right now.')];
        }
        $pid = is_scalar($_POST['products_id'] ?? null) ? (int)$_POST['products_id'] : 0;
        if ($pid <= 0) {
            return ['ok' => false, 'error' => 'product', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_NO_PRODUCT', 'No product selected.')];
        }
        $r = $db->Execute(
            "SELECT p.products_id, p.products_status, p.products_price, p.product_is_call,
                    p.product_is_free, p.master_categories_id, pd.products_name
             FROM " . TABLE_PRODUCTS . " p
             JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd
               ON pd.products_id = p.products_id AND pd.language_id = " . (int)$_SESSION['languages_id'] . "
             WHERE p.products_id = " . $pid . " LIMIT 1"
        );
        if ($r->EOF || (int)$r->fields['products_status'] !== 1) {
            return ['ok' => false, 'error' => 'product', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_PRODUCT_UNAVAILABLE', 'That product is not available.')];
        }
        $row = $r->fields;
        if (ZenxTplShop::isCallForPrice($row)) {
            return ['ok' => false, 'error' => 'call_for_price',
                'message' => ZenxTplShop::text('ZENX_TPL_TEXT_CALL_FOR_PRICE', 'Call for Price') . ($this->callUsPhone() !== '' ? ' — ' . $this->callUsPhone() : ''),
                'product_url' => $this->productUrl($pid)];
        }
        if (zen_get_products_allow_add_to_cart($pid) !== 'Y') {
            return ['ok' => false, 'error' => 'not_addable',
                'message' => ZenxTplShop::text('ZENX_TPL_TEXT_CANNOT_ADD_ONLINE', 'This product cannot be added to the cart online.') . ($this->callUsPhone() !== '' ? ' ' . sprintf(ZenxTplShop::text('ZENX_TPL_TEXT_CALL_PHONE', 'Call %s.'), $this->callUsPhone()) : ''),
                'product_url' => $this->productUrl($pid)];
        }
        // File-upload attributes need the normal product form, never Ajax.
        if (!empty($_FILES) || (int)($_POST['number_of_uploads'] ?? 0) > 0) {
            return ['ok' => false, 'error' => 'needs_options',
                'message' => ZenxTplShop::text('ZENX_TPL_TEXT_CHOOSE_OPTIONS_MESSAGE', 'Please choose your options on the product page.'),
                'product_url' => $this->productUrl($pid)];
        }
        $attributes = [];
        if (isset($_POST['id']) && is_array($_POST['id'])) {
            foreach ($_POST['id'] as $option => $value) {
                // A text option sent as a list stops core's cart with a
                // TypeError; refuse it here instead of logging an error.
                if (is_array($value) && defined('TEXT_PREFIX') && strpos((string)$option, TEXT_PREFIX) === 0) {
                    return ['ok' => false, 'error' => 'needs_options',
                        'message' => ZenxTplShop::text('ZENX_TPL_TEXT_CHOOSE_OPTIONS_MESSAGE', 'Please choose your options on the product page.'),
                        'product_url' => $this->productUrl($pid)];
                }
                if (is_array($value)) {
                    $clean = [];
                    foreach ($value as $v) {
                        if (is_scalar($v)) {
                            $clean[] = (string)$v;
                        }
                    }
                    $attributes[$option] = $clean;
                } elseif (is_scalar($value)) {
                    $attributes[$option] = (string)$value;
                }
            }
        }
        if (zen_requires_attribute_selection($pid) && $attributes === []) {
            return ['ok' => false, 'error' => 'needs_options',
                'message' => ZenxTplShop::text('ZENX_TPL_TEXT_CHOOSE_OPTIONS_MESSAGE', 'Please choose your options on the product page.'),
                'product_url' => $this->productUrl($pid)];
        }
        foreach ($attributes as $option => $value) {
            $values = is_array($value) ? $value : [$value];
            foreach ($values as $v) {
                if (zen_get_attributes_valid($pid, (string)$option, $v) === false) {
                    return ['ok' => false, 'error' => 'needs_options',
                        'message' => ZenxTplShop::text('ZENX_TPL_TEXT_CHOOSE_OPTIONS_MESSAGE', 'Please choose your options on the product page.'),
                        'product_url' => $this->productUrl($pid)];
                }
                if (strpos((string)$option, TEXT_PREFIX) !== 0) {
                    $check = zen_get_attribute_details($pid, (int)$option, (int)$v);
                    if ($check->EOF) {
                        return ['ok' => false, 'error' => 'needs_options',
                            'message' => ZenxTplShop::text('ZENX_TPL_TEXT_CHOOSE_OPTIONS_MESSAGE', 'Please choose your options on the product page.'),
                            'product_url' => $this->productUrl($pid)];
                    }
                }
            }
        }
        $qtyRaw = $_POST['cart_quantity'] ?? 1;
        // Cap the quantity: 1e400 becomes infinite and 1e39 overflows
        // the database column, both ending in MySQL errors in the log.
        if (!is_scalar($qtyRaw) || !is_numeric($qtyRaw)
            || !is_finite((float)$qtyRaw) || (float)$qtyRaw <= 0 || (float)$qtyRaw > 1000000) {
            $tooLarge = is_scalar($qtyRaw) && is_numeric($qtyRaw)
                && (!is_finite((float)$qtyRaw) || (float)$qtyRaw > 1000000);
            return ['ok' => false, 'error' => 'quantity',
                'message' => $tooLarge
                    ? ZenxTplShop::text('ZENX_TPL_TEXT_QUANTITY_TOO_LARGE', 'Please enter a quantity of 1,000,000 or less.')
                    : ZenxTplShop::text('ZENX_TPL_TEXT_QUANTITY', 'Please enter a quantity greater than zero.')];
        }
        $qty = $_SESSION['cart']->adjust_quantity((float)$qtyRaw, $pid, 'shopping_cart');
        $max = (float)zen_get_products_quantity_order_max($pid);
        $inCartMixed = (float)$_SESSION['cart']->in_cart_mixed($pid);
        $notice = '';
        if ($max > 0 && ($inCartMixed + $qty) > $max) {
            $qty = $max - $inCartMixed;
            $notice = ZenxTplShop::text('ZENX_TPL_TEXT_MAX_QUANTITY', 'Maximum quantity for this product is in your cart.');
            if ($qty <= 0) {
                return $this->cartState(['ok' => false, 'error' => 'maximum', 'message' => $notice,
                    'added' => ['products_id' => $pid, 'name' => (string)$row['products_name']]]);
            }
        }
        if (defined('STOCK_ALLOW_CHECKOUT') && STOCK_ALLOW_CHECKOUT === 'false') {
            $stock = (float)zen_get_products_stock($pid);
            if (($inCartMixed + $qty) > $stock) {
                $qty = $stock - $inCartMixed;
                $notice = ZenxTplShop::text('ZENX_TPL_TEXT_QUANTITY_ADJUSTED', 'Quantity adjusted to available stock.');
                if ($qty <= 0) {
                    return ['ok' => false, 'error' => 'stock',
                        'message' => ZenxTplShop::text('ZENX_TPL_TEXT_OUT_OF_STOCK', 'That product is out of stock.') . ($this->callUsPhone() !== '' ? ' ' . sprintf(ZenxTplShop::text('ZENX_TPL_TEXT_CALL_PHONE', 'Call %s.'), $this->callUsPhone()) : '')];
                }
            }
        }
        $uprid = zen_get_uprid($pid, $attributes);
        $existing = (float)$_SESSION['cart']->get_quantity($uprid);
        $_SESSION['cart']->add_cart($pid, $existing + $qty, $attributes, false);

        // Anchor the accessories panel on this product — unless it was itself
        // added from the panel, in which case keep the original anchor so
        // the remaining accessories (moldings, barriers) stay on offer.
        $anchor = (int)(($_SESSION['zenx_cart_anchor_pid'] ?? $_SESSION['jns_cart_anchor_pid'] ?? 0));
        $keepAnchor = false;
        if ($anchor > 0 && $anchor !== $pid
            && $db->Execute("SHOW TABLES LIKE '" . $this->xsellTable() . "'")->RecordCount() > 0) {
            $keepAnchor = $db->Execute(
                "SELECT 1 FROM " . $this->xsellTable() . " WHERE products_id = " . $anchor .
                " AND xsell_id = " . $pid . " LIMIT 1"
            )->RecordCount() > 0;
        }
        if (!$keepAnchor) {
            $_SESSION['zenx_cart_anchor_pid'] = $pid;
        }

        return $this->cartState([
            'message' => ZenxTplShop::text('ZENX_TPL_TEXT_ADDED_TO_CART', 'Added to cart'),
            'notice' => $notice,
            'added' => [
                'products_id' => $pid,
                'name' => (string)$row['products_name'],
                'qty' => $qty,
                'url' => $this->productUrl($pid),
            ],
            'accessories' => $this->accessoriesForCart(),
        ]);
    }

    public function remove(): array
    {
        if ($err = $this->guard()) {
            return $err;
        }
        $uprid = is_string($_POST['uprid'] ?? null) ? $_POST['uprid'] : '';
        // Uprid is an int or int:hash — never pass arbitrary strings to the cart.
        if (!preg_match('/^\d+(:[a-f0-9]+)?$/', $uprid)) {
            return ['ok' => false, 'error' => 'product', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_NO_CART_ITEM', 'No cart item selected.')];
        }
        $_SESSION['cart']->remove($uprid);
        return $this->cartState([
            'message' => ZenxTplShop::text('ZENX_TPL_TEXT_REMOVED_FROM_CART', 'Removed from cart'),
            'accessories' => $this->accessoriesForCart(),
        ]);
    }

    /* ---------- Discount coupon + order instructions ----------
     * Ported from the old test-site cart drawer (zenx-template
     * zcZenxCart, Dec 6 2026), adapted to this class: responses use
     * the zenX ['ok' => ...] shape and every method goes through
     * guard() (POST + securityToken + pop-up enabled).
     *
     * COUPONS use Zen Cart's own ot_coupon module, nothing parallel:
     * applying a code calls ot_coupon::performValidations() (the same
     * validation checkout uses) and stores the coupon id in
     * $_SESSION['cc_id'] — the exact session key ot_coupon reads.
     * The discount is computed by ot_coupon::calculate_deductions()
     * against a real order built from the session cart, so the amount
     * the pop-up shows is the amount checkout will apply.
     * INSTRUCTIONS save into $_SESSION['comments'], the exact session
     * key checkout pre-fills and the order class carries into
     * orders_status_history.comments. */

    /**
     * Apply a coupon code from the pop-up. POST: code.
     * Typing REMOVE removes the applied coupon (same command the
     * checkout page uses).
     */
    public function applyCoupon(): array
    {
        if ($err = $this->guard()) {
            return $err;
        }
        $code = is_string($_POST['code'] ?? null) ? trim($_POST['code']) : '';
        if ($code === '') {
            return ['ok' => false, 'error' => 'coupon', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_ENTER_COUPON', 'Please enter a coupon code.')];
        }
        if (strtoupper($code) === 'REMOVE') {
            return $this->removeCoupon();
        }
        if (empty($_SESSION['cart']) || !is_object($_SESSION['cart']) || (float)$_SESSION['cart']->total <= 0) {
            return ['ok' => false, 'error' => 'coupon', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_CART_EMPTY', 'Your cart is empty.')];
        }
        $coupon = $this->couponModule();
        if ($coupon === null) {
            return ['ok' => false, 'error' => 'coupon', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_COUPONS_UNAVAILABLE', 'Coupons are not available right now.')];
        }
        // Core compares the coupon's minimum purchase with the order
        // in $GLOBALS['order']; at checkout there is one, here there
        // is not, so build it first (as computeCouponDiscount() does).
        // Without it a minimum is skipped and, on Zen Cart 2.0.x,
        // every coupon logs PHP warnings from ot_coupon.
        if (!class_exists('order')) {
            require_once DIR_WS_CLASSES . 'order.php';
        }
        try {
            $GLOBALS['order'] = new order();
        } catch (Throwable $e) {
            // A customer with no address at all makes core's order
            // class stop with a TypeError; refuse the coupon with a
            // handled message instead of a fatal (as
            // computeCouponDiscount() already does).
            return ['ok' => false, 'error' => 'coupon', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_COUPONS_UNAVAILABLE', 'Coupons are not available right now.')];
        }
        $coupon_id = $coupon->performValidations($code);
        $errors = $coupon->getValidationErrors();
        if (!empty($errors)) {
            // Validation messages carry HTML (a help-popup link); strip
            // it for the inline pop-up message.
            return ['ok' => false, 'error' => 'coupon', 'message' => strip_tags((string)reset($errors))];
        }
        if (empty($coupon_id)) {
            return ['ok' => false, 'error' => 'coupon', 'message' => sprintf(ZenxTplShop::text('ZENX_TPL_TEXT_COUPON_INVALID', 'Coupon code "%s" is not a valid code.'), $code)];
        }
        // Valid: store it exactly the way checkout does.
        $_SESSION['cc_id'] = (int)$coupon_id;
        return $this->cartState(['message' => ZenxTplShop::text('ZENX_TPL_TEXT_COUPON_APPLIED', 'Coupon applied')]);
    }

    /** Remove the applied coupon from the session. */
    public function removeCoupon(): array
    {
        if ($err = $this->guard()) {
            return $err;
        }
        unset($_SESSION['cc_id']);
        return $this->cartState(['message' => ZenxTplShop::text('ZENX_TPL_TEXT_COUPON_REMOVED', 'Coupon removed')]);
    }

    /**
     * Save the order instructions into the session.
     * POST: comments. Returns the full cart state so the pop-up can
     * re-render without a second round trip.
     */
    public function saveComments(): array
    {
        if ($err = $this->guard()) {
            return $err;
        }
        $text = is_string($_POST['comments'] ?? null) ? $_POST['comments'] : '';
        $text = trim(strip_tags($text));
        if (mb_strlen($text) > self::COMMENTS_MAX_LENGTH) {
            $text = mb_substr($text, 0, self::COMMENTS_MAX_LENGTH);
        }
        $_SESSION['comments'] = $text;
        return $this->cartState(['saved' => true]);
    }

    /** List currently-active, unexpired coupons (for the pop-up dropdown). */
    public function getActiveCoupons(): array
    {
        if ($err = $this->guard()) {
            return $err;
        }
        return ['ok' => true, 'coupons' => self::activeCoupons()];
    }

    /**
     * The coupons the pop-up dropdown may list: active, in date,
     * not a gift-voucher type. Each row: code, name, description,
     * type (P = percent, F = fixed amount), amount.
     */
    private static function activeCoupons(): array
    {
        global $db;
        $coupons = [];
        // Only the codes the store owner chose to publish are ever listed.
        $listed = defined('ZENX_TPL_CART_COUPON_CODES') ? (string)ZENX_TPL_CART_COUPON_CODES : '';
        $listed = array_filter(array_map('strtoupper', array_map('trim', explode(',', $listed))), 'strlen');
        if (!isset($db) || !$listed) {
            return $coupons;
        }
        $lang = isset($_SESSION['languages_id']) ? (int)$_SESSION['languages_id'] : 1;
        $q = $db->Execute(
            "SELECT c.coupon_code, c.coupon_type, c.coupon_amount, cd.coupon_name, cd.coupon_description " .
            "FROM " . TABLE_COUPONS . " c " .
            "LEFT JOIN " . TABLE_COUPONS_DESCRIPTION . " cd ON cd.coupon_id = c.coupon_id AND cd.language_id = " . $lang . " " .
            "WHERE c.coupon_active = 'Y' AND c.coupon_start_date <= NOW() AND c.coupon_expire_date >= NOW() AND c.coupon_type != 'G' " .
            "ORDER BY c.coupon_code"
        );
        $welcome = strtoupper(trim(defined('ZENX_TPL_WELCOME_COUPON_CODE') ? (string)ZENX_TPL_WELCOME_COUPON_CODE : ''));
        while (!$q->EOF) {
            // zenX ZenxWelcomeCoupon: don't advertise the welcome code to shoppers
            // who can't use it (not a new newsletter subscriber). The
            // apply-time gate in ot_coupon::performValidations() is what
            // enforces it; this only keeps the dropdown honest.
            $code = strtoupper((string)($q->fields['coupon_code'] ?? ''));
            if (!in_array($code, $listed, true)
                || ($code === $welcome && class_exists('ZenxWelcomeCouponManager', false) && !self::welcome5Eligible())) {
                $q->MoveNext();
                continue;
            }
            $coupons[] = [
                'code' => $q->fields['coupon_code'],
                'name' => $q->fields['coupon_name'] !== null ? $q->fields['coupon_name'] : '',
                'description' => $q->fields['coupon_description'] !== null ? strip_tags($q->fields['coupon_description']) : '',
                'type' => $q->fields['coupon_type'],
                'amount' => (float)$q->fields['coupon_amount'],
            ];
            $q->MoveNext();
        }
        return $coupons;
    }

    /**
     * zenX ZenxWelcomeCoupon: may this shopper use the welcome coupon? Asks the
     * ot_coupon module (the rule lives there, in
     * ot_coupon::zenxIsWelcome5Eligible()). Cached per request. Fail-open
     * (true) if the module can't be loaded — an ineligible apply is
     * still rejected with the real message by performValidations().
     */
    private static function welcome5Eligible(): bool
    {
        static $eligible = null;
        if ($eligible !== null) {
            return $eligible;
        }
        $eligible = true;
        try {
            if (class_exists('ZenxWelcomeCouponManager', false)
                && method_exists('ZenxWelcomeCouponManager', 'isEligible')
                && ZenxWelcomeCouponManager::enabled()
            ) {
                // zenX Welcome Coupon v1.1.0+: rule lives in the plugin.
                $eligible = ZenxWelcomeCouponManager::isEligible();
                return $eligible;
            }
            if (!class_exists('ot_coupon', false)) {
                // Load the module's language constants first, the same
                // way couponModule()/ensureCouponLanguage() do, or the
                // constructor bails out with an empty code.
                if (!defined('MODULE_ORDER_TOTAL_COUPON_TITLE')) {
                    $lang = isset($_SESSION['language']) ? (string)$_SESSION['language'] : 'english';
                    $langFile = DIR_WS_LANGUAGES . $lang . '/modules/order_total/lang.ot_coupon.php';
                    if (is_file($langFile)) {
                        $defs = include $langFile;
                        if (is_array($defs)) {
                            foreach ($defs as $key => $value) {
                                if (!defined($key)) {
                                    define($key, $value);
                                }
                            }
                        }
                    }
                }
                $file = DIR_WS_MODULES . 'order_total/ot_coupon.php';
                if (is_file($file)) {
                    require_once $file;
                }
            }
            if (class_exists('ot_coupon', false)) {
                $coupon = new ot_coupon();
                if (!empty($coupon->code) && method_exists($coupon, 'zenxIsWelcome5Eligible')) {
                    $eligible = (bool)$coupon->zenxIsWelcome5Eligible();
                } elseif (!empty($coupon->code) && method_exists($coupon, 'jnsIsWelcome5Eligible')) {
                    // Legacy pre-rename core patch method name.
                    $eligible = (bool)$coupon->jnsIsWelcome5Eligible();
                }
            }
        } catch (Throwable $e) {
            $eligible = true;
        }
        return $eligible;
    }

    /**
     * The currently-applied coupon (from $_SESSION['cc_id']) plus the
     * discount ot_coupon computes for it, and the cart subtotal.
     * Returns: ['coupon' => null|{code,name,description,discount,
     * discount_formatted,subtotal,subtotal_formatted,total,
     * total_formatted}, 'subtotal' => float, 'subtotal_formatted' => string]
     * When no coupon is applied, coupon is null and total == subtotal.
     */
    private function couponState(): array
    {
        global $db, $currencies;
        // Plain fallback if $currencies is ever unavailable (the pop-up
        // must never fatal on a formatting object).
        $fmt = function ($n) {
            $c = $GLOBALS['currencies'] ?? null;
            return (isset($c) && is_object($c) && method_exists($c, 'format'))
                ? $c->format($n) : '$' . number_format((float)$n, 2);
        };
        // Sum from the live cart contents (final_price x quantity per
        // line) — NEVER from $_SESSION['cart']->total: that value is
        // only as fresh as the last calculate() call, and in the AJAX
        // context it stayed stale (Dec 6 2026: the drawer showed
        // subtotal $167.15 but the coupon total was frozen at $70.80,
        // the value from an earlier cart). Summing get_products() is
        // always current.
        if (isset($_SESSION['cart']) && is_object($_SESSION['cart']) && method_exists($_SESSION['cart'], 'calculate')) {
            $_SESSION['cart']->calculate();
        }
        $subtotal = 0.0;
        if (isset($_SESSION['cart']) && is_object($_SESSION['cart']) && method_exists($_SESSION['cart'], 'get_products')) {
            $products = $_SESSION['cart']->get_products();
            if (is_array($products)) {
                foreach ($products as $p) {
                    $subtotal += $this->lineTotal($p);
                }
            }
        }
        $state = [
            'coupon' => null,
            'subtotal' => $subtotal,
            'subtotal_formatted' => $fmt($subtotal),
        ];
        if (empty($_SESSION['cc_id'])) {
            return $state;
        }
        $cc_id = (int)$_SESSION['cc_id'];
        $q = $db->Execute(
            "SELECT c.coupon_code, c.coupon_type, c.coupon_amount, cd.coupon_name, cd.coupon_description " .
            "FROM " . TABLE_COUPONS . " c " .
            "LEFT JOIN " . TABLE_COUPONS_DESCRIPTION . " cd ON cd.coupon_id = c.coupon_id AND cd.language_id = " . (isset($_SESSION['languages_id']) ? (int)$_SESSION['languages_id'] : 1) . " " .
            "WHERE c.coupon_id = " . $cc_id . " LIMIT 1"
        );
        if ($q->EOF || empty($q->fields['coupon_code'])) {
            // Stale session id (coupon deleted since) — clear it.
            unset($_SESSION['cc_id']);
            return $state;
        }
        $discount = $this->computeCouponDiscount();
        $estimateNote = '';
        // A visitor has no tax address yet, so a percent coupon comes back
        // worked out before tax: bring it in line with the prices shown,
        // and say it is an estimate until they log in.
        if (defined('DISPLAY_PRICE_WITH_TAX') && DISPLAY_PRICE_WITH_TAX === 'true' && empty($_SESSION['customer_id'])
            && in_array($q->fields['coupon_type'], ['P', 'E'], true)) {
            $estimateNote = ZenxTplShop::text('ZENX_TPL_TEXT_COUPON_ESTIMATE', 'Estimated until you log in.');
            $beforeTax = 0.0;
            foreach ($_SESSION['cart']->get_products() as $p) {
                $beforeTax += (float)$p['final_price'] * (float)$p['quantity'] + (float)($p['onetime_charges'] ?? 0);
            }
            if ($beforeTax > 0) $discount = round($discount * $subtotal / $beforeTax, 2);
        }
        $discount = max(0.0, min($discount, $subtotal));
        $total = max(0.0, $subtotal - $discount);
        $state['coupon'] = [
            'code' => $q->fields['coupon_code'],
            'name' => $q->fields['coupon_name'] !== null ? $q->fields['coupon_name'] : '',
            'description' => $q->fields['coupon_description'] !== null ? strip_tags($q->fields['coupon_description']) : '',
            'discount' => $discount,
            'discount_formatted' => $fmt($discount),
            'subtotal' => $subtotal,
            'subtotal_formatted' => $fmt($subtotal),
            'total' => $total,
            'total_formatted' => $fmt($total),
            'estimate_note' => $estimateNote,
        ];
        return $state;
    }

    /**
     * Instantiate ot_coupon with its language constants available.
     * Returns the module, or null when it cannot be loaded.
     */
    private function couponModule(): ?object
    {
        $this->ensureCouponLanguage();
        $file = DIR_WS_MODULES . 'order_total/ot_coupon.php';
        if (!file_exists($file)) {
            return null;
        }
        require_once $file;
        if (!class_exists('ot_coupon')) {
            return null;
        }
        $coupon = new ot_coupon();
        if (empty($coupon->code)) {
            return null;
        }
        return $coupon;
    }

    /**
     * The ot_coupon language constants (MODULE_ORDER_TOTAL_COUPON_*)
     * live in the module's lang file, which checkout loads through
     * the order-total class. The AJAX front controller does not, so
     * load them here when they are missing.
     */
    private function ensureCouponLanguage(): void
    {
        if (defined('MODULE_ORDER_TOTAL_COUPON_TITLE') && defined('MODULE_ORDER_TOTAL_COUPON_SORT_ORDER')) {
            return;
        }
        $lang = isset($_SESSION['language']) ? (string)$_SESSION['language'] : 'english';
        $file = DIR_WS_LANGUAGES . $lang . '/modules/order_total/lang.ot_coupon.php';
        if (!file_exists($file)) {
            return;
        }
        $defs = include $file;
        if (is_array($defs)) {
            foreach ($defs as $key => $value) {
                if (!defined($key)) {
                    define($key, $value);
                }
            }
        }
    }

    /**
     * The discount ot_coupon itself computes for the coupon in
     * $_SESSION['cc_id'], against a real order built from the
     * session cart. No parallel calculation: this is the same
     * calculate_deductions() checkout runs, with the same product
     * restrictions, percent/fixed/free-shipping types and minimums.
     * Shipping and tax are not chosen yet in the pop-up, so the
     * order total here is the cart product total — exactly the basis
     * the pop-up shows. Returns 0 when no coupon is applied.
     */
    private function computeCouponDiscount(): float
    {
        global $order;
        if (empty($_SESSION['cc_id'])) {
            return 0.0;
        }
        try {
            $coupon = $this->couponModule();
            if ($coupon === null) {
                return 0.0;
            }
            if (!class_exists('order')) {
                require_once DIR_WS_CLASSES . 'order.php';
            }
            // Build the order from the session cart (guest-safe: the
            // order class defaults missing customer/shipping data).
            $order = new order();
            $GLOBALS['order'] = $order;
            $deductions = $coupon->calculate_deductions();
            return (float)($deductions['total'] ?? 0);
        } catch (Throwable $e) {
            // Never break the pop-up (or checkout) on a discount
            // calculation failure: the coupon stays applied in the
            // session and checkout computes it there.
            return 0.0;
        }
    }
}
