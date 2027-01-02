<?php
/** @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE */
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }
require_once __DIR__ . '/../ZenxTplShop.php';
/**
 * zenX product Quick View (encapsulated).
 *
 * Endpoint (core ajax front controller):
 *   ajax.php?act=zenxQuickview&method=product  (POST, securityToken)
 * Toggle: Tools > zenX Template Settings > Product Page > Product Quick View
 *         (ZENX_TPL_QUICKVIEW, default on).
 *
 * Returns everything the modal needs, including the same calculator mode,
 * coverage, per-product override, waste and overage settings used on the
 * full product page, so flooring/thinset/grout/patch quantities are
 * calculated inside Quick View before Add to Cart.
 */
class zcZenxQuickview extends base
{
    public const ALLOWED_METHODS = ['product'];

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

    private function enabled(): bool
    {
        if (defined('ZENX_TPL_QUICKVIEW')) return (string)ZENX_TPL_QUICKVIEW === '1';
        if (defined('JNS_TPL_QUICKVIEW')) return (string)JNS_TPL_QUICKVIEW === '1'; // legacy dual-read
        return true;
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
            return ['ok' => false, 'error' => 'disabled', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_QUICKVIEW_OFF', 'Quick View is turned off.')];
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            return ['ok' => false, 'error' => 'method', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_POST_REQUIRED', 'POST required.')];
        }
        $token = is_string($_POST['securityToken'] ?? null) ? $_POST['securityToken'] : '';
        $sessionToken = (string)($_SESSION['securityToken'] ?? '');
        if ($token === '' || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
            return ['ok' => false, 'error' => 'token', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_SESSION_EXPIRED', 'Your session expired. Please reload the page and try again.')];
        }
        return null;
    }

    private function loadHelpers(): void
    {
        if (function_exists('zenx_calculator_mode')) {
            return;
        }
        $candidates = [];
        if (defined('DIR_FS_CATALOG') && defined('DIR_WS_TEMPLATE')) {
            $candidates[] = DIR_FS_CATALOG . DIR_WS_TEMPLATE . 'common/zenx_helpers.php';
            $candidates[] = DIR_FS_CATALOG . DIR_WS_TEMPLATE . 'common/jns_helpers.php'; // legacy filename
        }
        if (defined('DIR_FS_CATALOG')) {
            $candidates[] = DIR_FS_CATALOG . 'includes/templates/zenx_bootstrap5/common/zenx_helpers.php';
            $candidates[] = DIR_FS_CATALOG . 'includes/templates/zenx_bootstrap5/common/zenx_helpers.php';
            $candidates[] = DIR_FS_CATALOG . 'includes/templates/jns_bootstrap5/common/jns_helpers.php'; // legacy // legacy
        }
        foreach (array_unique($candidates) as $file) {
            if (is_file($file)) {
                require_once $file;
                return;
            }
        }
    }

    private function productUrl(int $pid): string
    {
        return html_entity_decode(
            zen_href_link(zen_get_info_page($pid), 'products_id=' . $pid),
            ENT_QUOTES,
            'UTF-8'
        );
    }

    private function shortDescription(string $html): string
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8');
        $text = trim((string)preg_replace('/\s+/u', ' ', $text));
        if (mb_strlen($text) > 420) {
            $text = rtrim(mb_substr($text, 0, 417)) . '…';
        }
        return $text;
    }

    /** Collection Colors: same-master xsell sisters, else same collection. */
    private function swatches(array $row): array
    {
        global $db;
        if (!function_exists('zenx_swatches_allowed')
            || !zenx_swatches_allowed((int)$row['master_categories_id'], (string)$row['products_name'])) {
            return [];
        }
        $pid = (int)$row['products_id'];
        $master = (int)$row['master_categories_id'];
        $ids = [];
        if ($db->Execute("SHOW TABLES LIKE '" . $this->xsellTable() . "'")->RecordCount() > 0) {
            $r = $db->Execute(
                "SELECT xsell_id FROM " . $this->xsellTable() . " WHERE products_id = " . $pid .
                " ORDER BY sort_order, xsell_id LIMIT 60"
            );
            while (!$r->EOF) {
                $ids[] = (int)$r->fields['xsell_id'];
                $r->MoveNext();
            }
        }
        $rows = [];
        if ($ids && function_exists('zenx_product_rows')) {
            foreach (zenx_product_rows($ids) as $candidate) {
                if ((int)$candidate['master_categories_id'] === $master) {
                    $rows[] = $candidate;
                }
            }
            if ($rows) {
                array_unshift($rows, $row);
            }
        }
        if (!$rows) {
            $r = $db->Execute(
                "SELECT products_id FROM " . TABLE_PRODUCTS .
                " WHERE products_status = 1 AND master_categories_id = " . $master .
                " ORDER BY products_id LIMIT 61"
            );
            $ids = [];
            while (!$r->EOF) {
                $ids[] = (int)$r->fields['products_id'];
                $r->MoveNext();
            }
            if (count($ids) > 1 && count($ids) <= 60 && function_exists('zenx_product_rows')) {
                $rows = zenx_product_rows($ids);
            }
        }
        $out = [];
        foreach ($rows as $swatch) {
            $out[] = [
                'products_id' => (int)$swatch['products_id'],
                'name' => (string)$swatch['products_name'],
                'image' => !empty($swatch['products_image']) ? DIR_WS_IMAGES . $swatch['products_image'] : '',
                'url' => $this->productUrl((int)$swatch['products_id']),
                'current' => (int)$swatch['products_id'] === $pid,
            ];
        }
        return count($out) > 1 ? $out : [];
    }

    public function product(): array
    {
        global $db, $currencies;
        if ($err = $this->guard()) {
            return $err;
        }
        // A store that requires a login to browse shows visitors nothing.
        if (ZenxTplShop::pricesHidden() && defined('CUSTOMERS_APPROVAL') && (string)CUSTOMERS_APPROVAL === '1') {
            return ['ok' => false, 'error' => 'login', 'message' => ZenxTplShop::hiddenMessage()];
        }
        $this->loadHelpers();
        $pid = (int)($_POST['products_id'] ?? 0);
        if ($pid <= 0) {
            return ['ok' => false, 'error' => 'product', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_NO_PRODUCT', 'No product selected.')];
        }
        $r = $db->Execute(
            "SELECT p.products_id, p.products_status, p.products_image, p.products_price,
                    p.product_is_call, p.product_is_free, " . $this->optCol('map_enabled', 'map_enabled', '0') . ", " . $this->optCol('map_price', 'map_price', '0') . ", p.products_quantity,
                    p.master_categories_id, p.manufacturers_id, p.products_model,
                    p.products_quantity_order_min, p.products_quantity_order_units, " . $this->optCol('Shipping', 'Shipping', "''") . ", " . $this->optCol('ships_from_vendor', 'ships_from_vendor', '0') . ",
                    pd.products_name, pd.products_description,
                    m.manufacturers_name, s.specials_new_products_price
             FROM " . TABLE_PRODUCTS . " p
             JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd
               ON pd.products_id = p.products_id AND pd.language_id = " . (int)$_SESSION['languages_id'] . "
             LEFT JOIN " . TABLE_MANUFACTURERS . " m ON m.manufacturers_id = p.manufacturers_id
             LEFT JOIN " . TABLE_SPECIALS . " s ON s.products_id = p.products_id AND s.status = 1
             WHERE p.products_id = " . $pid . " LIMIT 1"
        );
        if ($r->EOF || (int)$r->fields['products_status'] !== 1) {
            return ['ok' => false, 'error' => 'product', 'message' => ZenxTplShop::text('ZENX_TPL_TEXT_PRODUCT_UNAVAILABLE', 'That product is not available.')];
        }
        $row = $r->fields;
        $isCfp = function_exists('zenx_is_cfp') ? zenx_is_cfp($row) : ZenxTplShop::isCallForPrice($row);
        [$price, $now] = ZenxTplShop::prices($pid, (int)$row['product_is_free'] === 1);
        $special = $now < $price ? $now : null;
        $taxRate = ZenxTplShop::taxRate($pid);
        $hidden = ZenxTplShop::pricesHidden();
        $isMap = (int)($row['map_enabled'] ?? 0) === 1;
        $mapMessage = $isMap && !$hidden
            ? ((float)($row['map_price'] ?? 0) > 0
                ? $currencies->format((float)$row['map_price']) . ' ' . ZenxTplShop::text('ZENX_TPL_TEXT_LOWER_PRICE', 'For an even lower price, add to cart.')
                : ZenxTplShop::text('ZENX_TPL_TEXT_PRICED_TOO_LOW', 'Priced so low, we\'re not able to advertise it. Add to cart for price.'))
            : '';
        $hidePrice = $hidden || $isMap || $isCfp;
        $unit = function_exists('zenx_unit_label') ? zenx_unit_label((int)$row['master_categories_id']) : '';

        // Same badge (text + class) as product cards, so the three editable
        // badge labels and the stock rules stay in one place.
        $stockBadge = function_exists('zenx_stock_badge') ? zenx_stock_badge($row) : '';
        $stockText = trim(html_entity_decode(strip_tags($stockBadge), ENT_QUOTES, 'UTF-8'));
        $stockClass = 'text-bg-light text-dark border';
        if (preg_match('/class="badge ([^"]+)"/', $stockBadge, $stockMatch)) {
            $stockClass = $stockMatch[1];
        }
        if ($stockText === '') {
            $stockText = (float)($row['products_quantity'] ?? 0) > 0
                ? (function_exists('zenx_label') ? zenx_label('ZENX_TPL_LABEL_IN_STOCK', 'In Stock') : 'In Stock')
                : (function_exists('zenx_label') ? zenx_label('ZENX_TPL_LABEL_SPECIAL_ORDER', 'Special Order') : 'Special Order');
            $stockClass = (float)($row['products_quantity'] ?? 0) > 0
                ? 'text-bg-success' : 'text-bg-light text-dark border';
        }

        $images = [];
        if (function_exists('zenx_gallery_images')) {
            foreach (zenx_gallery_images($row['products_image'] ?? '') as $image) {
                $images[] = DIR_WS_IMAGES . $image;
            }
        } elseif (!empty($row['products_image'])) {
            $images[] = DIR_WS_IMAGES . $row['products_image'];
        }

        $min = (float)($row['products_quantity_order_min'] ?? 1);
        if ($min <= 0) {
            $min = 1;
        }
        $calcMode = function_exists('zenx_calculator_mode') ? (int)zenx_calculator_mode($row) : 0;
        $coverage = function_exists('zenx_calculator_coverage') ? (float)zenx_calculator_coverage($row) : 1;
        $calcPrice = (float)zen_add_tax($now, $taxRate);
        $waste = function_exists('zenx_tpl_setting')
            ? max(0, min(50, (int)zenx_tpl_setting('ZENX_TPL_CALCULATOR_WASTE', '0'))) : 0;
        $overage = function_exists('zenx_tpl_setting')
            ? max(0, min(25, (int)zenx_tpl_setting('ZENX_TPL_COVERAGE_OVERAGE', '10'))) : 10;
        $override = $calcMode >= 3 && $calcMode <= 5 && function_exists('zenx_calculator_override')
            ? zenx_calculator_override($pid) : null;
        $qtyStep = $calcMode === 2 && $coverage > 1
            ? rtrim(rtrim(number_format($coverage, 2, '.', ''), '0'), '.') : 'any';
        $hasAttributes = function_exists('zen_has_product_attributes_values')
            ? (bool)zen_has_product_attributes_values($pid) : false;
        $requiresAttributes = function_exists('zen_requires_attribute_selection')
            ? (bool)zen_requires_attribute_selection($pid) : $hasAttributes;
        $hasAttributes = $hasAttributes || $requiresAttributes;
        $allowAdd = function_exists('zen_get_products_allow_add_to_cart')
            ? zen_get_products_allow_add_to_cart($pid) === 'Y' : true;
        $url = $this->productUrl($pid);
        $callText = ZenxTplShop::text('ZENX_TPL_TEXT_CALL_FOR_PRICE', 'Call for Price') . ($this->callUsPhone() !== '' ? ' — ' . $this->callUsPhone() : '');
        if ($hidden) {
            $priceText = ZenxTplShop::hiddenMessage();
        } elseif ($isMap) {
            $priceText = $mapMessage;
        } else {
            $priceText = $isCfp ? $callText : ZenxTplShop::money($now, $taxRate);
        }

        return [
            'ok' => true,
            'product' => [
                'products_id' => $pid,
                'name' => (string)$row['products_name'],
                'brand' => (string)($row['manufacturers_name'] ?? ''),
                'model' => (string)($row['products_model'] ?? ''),
                'description' => $this->shortDescription((string)($row['products_description'] ?? '')),
                'images' => $images,
                'url' => $url,
                'calculator_url' => $calcMode > 0 ? $url . '#zenxCalcHeading' : '',
                'is_cfp' => $isCfp,
                'is_map' => $isMap,
                'map_message' => $mapMessage,
                'price' => $priceText,
                'regular_price' => $special !== null && !$hidePrice ? ZenxTplShop::money($price, $taxRate) : '',
                'sale_price' => $special !== null && !$hidePrice ? ZenxTplShop::money($special, $taxRate) : '',
                'save_percent' => $special !== null && $price > 0 && !$hidePrice
                    ? (int)round((1 - $special / $price) * 100) : 0,
                'unit' => $unit,
                'stock_text' => $stockText,
                'stock_class' => $stockClass,
                'quantity' => (float)$row['products_quantity'],
                'min_qty' => $min,
                'qty_step' => $qtyStep,
                'has_attributes' => $hasAttributes,
                'requires_attributes' => $requiresAttributes,
                // Showcase/showroom stores show the price but do not sell:
                // mayBuy() is core's zen_run_normal() plus customer status.
                'allow_add' => $allowAdd && !$hidden && !$isCfp && !$requiresAttributes && ZenxTplShop::mayBuy(),
                'swatches' => $this->swatches($row),
                'calculator' => [
                    'mode' => $calcMode,
                    'coverage' => $coverage,
                    'price' => $hidePrice ? 0 : $calcPrice,
                    'price_formatted' => $hidePrice ? $priceText : $currencies->format($calcPrice),
                    'min' => $min,
                    'is_cfp' => $isCfp,
                    'is_map' => $isMap,
                    'map_message' => $mapMessage,
                    'waste' => $waste,
                    'overage' => $overage,
                    'override' => $override,
                ],
            ],
        ];
    }
}
