<?php
/**
 * JNS product Quick View (encapsulated).
 *
 * Endpoint (core ajax front controller):
 *   ajax.php?act=jnsQuickview&method=product  (POST, securityToken)
 * Toggle: Tools > zenX Template Settings > Product Page > Product Quick View
 *         (JNS_TPL_QUICKVIEW, default on).
 *
 * Returns everything the modal needs, including the same calculator mode,
 * coverage, per-product override, waste and overage settings used on the
 * full product page, so flooring/thinset/grout/patch quantities are
 * calculated inside Quick View before Add to Cart.
 */
class zcJnsQuickview extends base
{

    private function productColumn(string $column): bool
    {
        global $db;
        static $cache = [];
        if (!isset($cache[$column])) {
            $cache[$column] = !$db->Execute("SHOW COLUMNS FROM " . TABLE_PRODUCTS . " LIKE '" . $column . "'")->EOF;
        }
        return $cache[$column];
    }

    private function enabled(): bool
    {
        return !defined('JNS_TPL_QUICKVIEW') || (string)JNS_TPL_QUICKVIEW === '1';
    }

    private function guard(): ?array
    {
        if (!$this->enabled()) {
            return ['ok' => false, 'error' => 'disabled', 'message' => 'Quick View is turned off.'];
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            return ['ok' => false, 'error' => 'method', 'message' => 'POST required.'];
        }
        $token = (string)($_POST['securityToken'] ?? '');
        $sessionToken = (string)($_SESSION['securityToken'] ?? '');
        if ($token === '' || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
            return ['ok' => false, 'error' => 'token', 'message' => 'Your session expired. Please reload the page and try again.'];
        }
        return null;
    }

    private function loadHelpers(): void
    {
        if (function_exists('jns_calculator_mode')) {
            return;
        }
        $candidates = [];
        if (defined('DIR_FS_CATALOG') && defined('DIR_WS_TEMPLATE')) {
            $candidates[] = DIR_FS_CATALOG . DIR_WS_TEMPLATE . 'common/jns_helpers.php';
        }
        if (defined('DIR_FS_CATALOG')) {
            $candidates[] = DIR_FS_CATALOG . 'includes/templates/jns_bootstrap5/common/jns_helpers.php';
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
        if (!function_exists('jns_swatches_allowed')
            || !jns_swatches_allowed((int)$row['master_categories_id'], (string)$row['products_name'])) {
            return [];
        }
        $pid = (int)$row['products_id'];
        $master = (int)$row['master_categories_id'];
        $ids = [];
        if ($db->Execute("SHOW TABLES LIKE '" . (defined('DB_PREFIX') ? DB_PREFIX : '') . "products_xsell'")->RecordCount() > 0) {
            $r = $db->Execute(
                "SELECT xsell_id FROM " . (defined('DB_PREFIX') ? DB_PREFIX : '') . "products_xsell WHERE products_id = " . $pid .
                " ORDER BY sort_order, xsell_id LIMIT 60"
            );
            while (!$r->EOF) {
                $ids[] = (int)$r->fields['xsell_id'];
                $r->MoveNext();
            }
        }
        $rows = [];
        if ($ids && function_exists('jns_product_rows')) {
            foreach (jns_product_rows($ids) as $candidate) {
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
            if (count($ids) > 1 && count($ids) <= 60 && function_exists('jns_product_rows')) {
                $rows = jns_product_rows($ids);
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
        $this->loadHelpers();
        $pid = (int)($_POST['products_id'] ?? 0);
        if ($pid <= 0) {
            return ['ok' => false, 'error' => 'product', 'message' => 'No product selected.'];
        }
        $mapCols = ($this->productColumn('map_enabled') && $this->productColumn('map_price'))
            ? 'p.map_enabled, p.map_price' : '0 AS map_enabled, NULL AS map_price';
        $shippingCol = $this->productColumn('Shipping') ? 'p.Shipping' : "'' AS Shipping";
        $r = $db->Execute(
            "SELECT p.products_id, p.products_status, p.products_image, p.products_price,
                    p.product_is_call, p.product_is_free, " . $mapCols . ", p.products_quantity,
                    p.master_categories_id, p.manufacturers_id, p.products_model,
                    p.products_quantity_order_min, p.products_quantity_order_units, " . $shippingCol . ",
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
            return ['ok' => false, 'error' => 'product', 'message' => 'That product is not available.'];
        }
        $row = $r->fields;
        $price = (float)$row['products_price'];
        $special = $row['specials_new_products_price'] !== null
            && (float)$row['specials_new_products_price'] > 0
            && (float)$row['specials_new_products_price'] < $price
            ? (float)$row['specials_new_products_price'] : null;
        $isCfp = function_exists('jns_is_cfp')
            ? jns_is_cfp($row)
            : ((int)$row['product_is_call'] === 1 || ($price <= 0 && (int)$row['product_is_free'] !== 1));
        $isMap = (int)($row['map_enabled'] ?? 0) === 1;
        $mapMessage = $isMap
            ? ((float)($row['map_price'] ?? 0) > 0
                ? '$' . round((float)$row['map_price'], 2) . ' For an even lower price, add to cart.'
                : "Priced so low, we're not able to advertise it. Add to cart for price.")
            : '';
        $hidePrice = $isMap || $isCfp;
        $unit = function_exists('jns_unit_label') ? jns_unit_label((int)$row['master_categories_id']) : '';

        $stockText = 'Special Order';
        $stockClass = 'text-bg-light text-dark border';
        if (strcasecmp(trim((string)($row['Shipping'] ?? '')), 'Stock') === 0) {
            $stockText = 'In Stock';
            $stockClass = 'text-bg-success';
        }

        $images = [];
        if (function_exists('jns_gallery_images')) {
            foreach (jns_gallery_images($row['products_image'] ?? '') as $image) {
                $images[] = DIR_WS_IMAGES . $image;
            }
        } elseif (!empty($row['products_image'])) {
            $images[] = DIR_WS_IMAGES . $row['products_image'];
        }

        $min = (float)($row['products_quantity_order_min'] ?? 1);
        if ($min <= 0) {
            $min = 1;
        }
        $calcMode = function_exists('jns_calculator_mode') ? (int)jns_calculator_mode($row) : 0;
        $coverage = function_exists('jns_calculator_coverage') ? (float)jns_calculator_coverage($row) : 1;
        $calcPrice = function_exists('zen_get_products_actual_price')
            ? (float)zen_get_products_actual_price($pid)
            : ($special ?? $price);
        $waste = function_exists('jns_tpl_setting')
            ? max(0, min(50, (int)jns_tpl_setting('JNS_TPL_CALCULATOR_WASTE', '0'))) : 0;
        $overage = function_exists('jns_tpl_setting')
            ? max(0, min(25, (int)jns_tpl_setting('JNS_TPL_COVERAGE_OVERAGE', '10'))) : 10;
        $override = $calcMode >= 3 && $calcMode <= 5 && function_exists('jns_calculator_override')
            ? jns_calculator_override($pid) : null;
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
                'calculator_url' => $calcMode > 0 ? $url . '#jnsCalcHeading' : '',
                'is_cfp' => $isCfp,
                'is_map' => $isMap,
                'map_message' => $mapMessage,
                'price' => $isMap ? $mapMessage : ($isCfp ? 'Call for Price' . (defined('JNS_TPL_HEADER_PHONE') && JNS_TPL_HEADER_PHONE !== '' ? ' — ' . JNS_TPL_HEADER_PHONE : '') : $currencies->format($special ?? $price)),
                'regular_price' => $special !== null && !$hidePrice ? $currencies->format($price) : '',
                'sale_price' => $special !== null && !$hidePrice ? $currencies->format($special) : '',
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
                'allow_add' => $allowAdd && !$isCfp && !$requiresAttributes,
                'swatches' => $this->swatches($row),
                'calculator' => [
                    'mode' => $calcMode,
                    'coverage' => $coverage,
                    'price' => $hidePrice ? 0 : $calcPrice,
                    'price_formatted' => $hidePrice ? ($isMap ? $mapMessage : 'Call for Price' . (defined('JNS_TPL_HEADER_PHONE') && JNS_TPL_HEADER_PHONE !== '' ? ' — ' . JNS_TPL_HEADER_PHONE : '')) : $currencies->format($calcPrice),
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
