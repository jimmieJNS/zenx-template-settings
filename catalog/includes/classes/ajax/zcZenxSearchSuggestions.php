<?php
/** @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE */
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }
require_once __DIR__ . '/../ZenxTplShop.php';
/**
 * Universal instant search suggestions (encapsulated).
 * Endpoint: ajax.php?act=zenxSearchSuggestions&method=suggest (POST, securityToken)
 * Settings: Tools > zenX Template Settings > Header & Menu.
 */
class zcZenxSearchSuggestions extends base
{
    public const ALLOWED_METHODS = ['suggest'];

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

    private function setting(string $key, string $default): string
    {
        if (defined($key)) return (string)constant($key);
        if (strpos($key, 'ZENX_') === 0) {
            $legacy = 'JNS_' . substr($key, 5);
            if (defined($legacy)) return (string)constant($legacy);
        }
        return $default;
    }

    private function loadHelpers(): void
    {
        if (function_exists('zenx_is_cfp')) return;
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
            if (is_file($file)) { require_once $file; return; }
        }
    }

    private function like(string $term): string
    {
        // Wildcards first, zen_db_input() last: the other order undid the quote escaping.
        return zen_db_input(str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term));
    }

    public function suggest(): array
    {
        global $db, $currencies;
        if ($this->setting('ZENX_TPL_SEARCH_SUGGESTIONS', '1') !== '1') {
            return ['ok' => false, 'error' => 'disabled', 'products' => [], 'categories' => [], 'brands' => []];
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            return ['ok' => false, 'error' => 'method', 'products' => [], 'categories' => [], 'brands' => []];
        }
        $token = is_string($_POST['securityToken'] ?? null) ? $_POST['securityToken'] : '';
        $sessionToken = (string)($_SESSION['securityToken'] ?? '');
        if ($token === '' || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
            return ['ok' => false, 'error' => 'token', 'products' => [], 'categories' => [], 'brands' => []];
        }

        $minChars = max(1, min(10, (int)$this->setting('ZENX_TPL_SEARCH_SUGGESTIONS_MIN_CHARS', '2')));
        $maxResults = max(1, min(20, (int)$this->setting('ZENX_TPL_SEARCH_SUGGESTIONS_MAX_RESULTS', '8')));
        $query = trim((string)preg_replace('/\s+/u', ' ', is_string($_POST['keyword'] ?? null) ? $_POST['keyword'] : ''));
        if (mb_strlen($query) < $minChars) {
            return ['ok' => true, 'query' => $query, 'products' => [], 'categories' => [], 'brands' => []];
        }
        $hidden = ZenxTplShop::pricesHidden();
        if ($hidden && defined('CUSTOMERS_APPROVAL') && (string)CUSTOMERS_APPROVAL === '1') {
            return ['ok' => true, 'query' => $query, 'products' => [], 'categories' => [], 'brands' => []];
        }
        $this->loadHelpers();
        $lang = (int)($_SESSION['languages_id'] ?? 1);
        // 'strlen' keeps the word "0"; plain array_filter() drops it and
        // a search for "0 0" left an empty AND condition (MySQL error).
        $terms = array_slice(array_values(array_filter(explode(' ', $query), 'strlen')), 0, 5);
        if (!$terms) {
            return ['ok' => true, 'query' => $query, 'products' => [], 'categories' => [], 'brands' => []];
        }
        $whole = $this->like($query);

        // Every term must hit name/model/brand; prefix hits score highest so
        // indexed prefix matches surface first, contains matches fill in.
        $barcodeCheck = $db->Execute("SHOW COLUMNS FROM " . TABLE_PRODUCTS . " LIKE 'products_barcode'");
        $hasBarcode = !$barcodeCheck->EOF;
        $attrBarcodeCheck = $db->Execute("SHOW COLUMNS FROM " . TABLE_PRODUCTS_ATTRIBUTES . " LIKE 'products_attributes_barcode'");
        $hasAttrBarcode = !$attrBarcodeCheck->EOF;
        $conditions = [];
        $score = [];
        foreach ($terms as $term) {
            $t = $this->like($term);
            $attrCondition = $hasAttrBarcode
                ? " OR EXISTS (SELECT 1 FROM " . TABLE_PRODUCTS_ATTRIBUTES . " pa WHERE pa.products_id = p.products_id AND pa.products_attributes_barcode LIKE '%$t%')"
                : '';
            $conditions[] = "(pd.products_name LIKE '%$t%' OR p.products_model LIKE '%$t%'" . ($hasBarcode ? " OR p.products_barcode LIKE '%$t%'" : '') . " OR m.manufacturers_name LIKE '%$t%'" . $attrCondition . ")";
            $score[] = "(CASE WHEN p.products_model LIKE '$t%' THEN 40 WHEN pd.products_name LIKE '$t%' THEN 30 WHEN m.manufacturers_name LIKE '$t%' THEN 20 WHEN pd.products_name LIKE '% $t%' THEN 10 ELSE 1 END)";
        }
        $attrExact = $hasAttrBarcode
            ? "EXISTS (SELECT 1 FROM " . TABLE_PRODUCTS_ATTRIBUTES . " pa WHERE pa.products_id = p.products_id AND pa.products_attributes_barcode = '$whole')"
            : '0';
        $scoreSql = implode(' + ', $score)
            . " + (CASE WHEN " . ($hasBarcode ? "p.products_barcode = '$whole' OR " : '') . "$attrExact THEN 100 WHEN pd.products_name LIKE '$whole%' THEN 25 WHEN p.products_model LIKE '$whole%' THEN 35 ELSE 0 END)";

        $products = [];
        $r = $db->Execute(
            "SELECT p.products_id, p.products_image, p.products_price, p.product_is_call, p.product_is_free,
                    " . $this->optCol('map_enabled', 'map_enabled', '0') . ", " . $this->optCol('map_price', 'map_price', '0') . ", p.master_categories_id, p.products_model,
                    p.products_quantity, " . $this->optCol('Shipping', 'Shipping', "''") . ", " . $this->optCol('ships_from_vendor', 'ships_from_vendor', '0') . ",
                    pd.products_name, m.manufacturers_name, s.specials_new_products_price,
                    ($scoreSql) AS relevance
             FROM " . TABLE_PRODUCTS . " p
             JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd
               ON pd.products_id = p.products_id AND pd.language_id = $lang
             LEFT JOIN " . TABLE_MANUFACTURERS . " m ON m.manufacturers_id = p.manufacturers_id
             LEFT JOIN " . TABLE_SPECIALS . " s ON s.products_id = p.products_id AND s.status = 1
             WHERE p.products_status = 1
               
               AND EXISTS (SELECT 1 FROM " . TABLE_PRODUCTS_TO_CATEGORIES . " p2c
                           JOIN " . TABLE_CATEGORIES . " c ON c.categories_id = p2c.categories_id
                           WHERE p2c.products_id = p.products_id AND c.categories_status = 1)
               AND " . implode(' AND ', $conditions) . "
             ORDER BY relevance DESC, pd.products_name ASC
             LIMIT $maxResults"
        );
        while (!$r->EOF) {
            $row = $r->fields;
            $pid = (int)$row['products_id'];
            $isCfp = function_exists('zenx_is_cfp') ? zenx_is_cfp($row) : ZenxTplShop::isCallForPrice($row);
            [$price, $now] = ZenxTplShop::prices($pid, (int)$row['product_is_free'] === 1);
            $special = $now < $price ? $now : null;
            $taxRate = ZenxTplShop::taxRate($pid);
            $isMap = (int)($row['map_enabled'] ?? 0) === 1;
            if ($hidden) {
                $priceText = '';
            } elseif ($isMap) {
                $priceText = function_exists('zenx_map_message_text') ? zenx_map_message_text($row)
                    : ZenxTplShop::text('ZENX_TPL_TEXT_PRICED_TOO_LOW', 'Priced so low, we\'re not able to advertise it. Add to cart for price.');
            } elseif ($isCfp) {
                $phone = trim($this->setting('ZENX_TPL_CALL_US_PHONE', ''))
                    ?: trim($this->setting('ZENX_TPL_HEADER_PHONE', ''))
                    ?: (defined('STORE_TELEPHONE_CUSTSERVICE') ? trim((string)STORE_TELEPHONE_CUSTSERVICE) : '')
                    ?: (defined('STORE_TELEPHONE') ? trim((string)STORE_TELEPHONE) : '');
                $priceText = ZenxTplShop::text('ZENX_TPL_TEXT_CALL_FOR_PRICE', 'Call for Price') . ($phone !== '' ? ' — ' . $phone : '');
            } else {
                $unit = function_exists('zenx_unit_label') ? zenx_unit_label((int)$row['master_categories_id']) : '';
                $priceText = ZenxTplShop::money($now, $taxRate) . $unit;
                if ($special !== null) $priceText .= ' (was ' . ZenxTplShop::money($price, $taxRate) . ')';
            }
            $stockText = function_exists('zenx_stock_badge')
                ? trim(strip_tags(zenx_stock_badge($row)))
                : ((float)($row['products_quantity'] ?? 0) > 0
                    ? (trim($this->setting('ZENX_TPL_LABEL_IN_STOCK', 'In Stock')) ?: 'In Stock')
                    : (trim($this->setting('ZENX_TPL_LABEL_SHIPS_FROM_VENDOR', 'Ships from Vendor')) ?: 'Ships from Vendor'));
            $products[] = [
                'stock' => $stockText,
                'stock_class' => $stockText === (trim($this->setting('ZENX_TPL_LABEL_IN_STOCK', 'In Stock')) ?: 'In Stock') ? 'in' : 'out',
                'id' => $pid,
                'name' => (string)$row['products_name'],
                'brand' => (string)($row['manufacturers_name'] ?? ''),
                'model' => (string)($row['products_model'] ?? ''),
                'image' => !empty($row['products_image']) ? DIR_WS_IMAGES . $row['products_image'] : '',
                'price' => $priceText,
                'url' => html_entity_decode(zen_href_link(zen_get_info_page($pid), 'products_id=' . $pid), ENT_QUOTES, 'UTF-8'),
            ];
            $r->MoveNext();
        }

        $brands = [];
        $r = $db->Execute(
            "SELECT m.manufacturers_id, m.manufacturers_name, m.manufacturers_image
             FROM " . TABLE_MANUFACTURERS . " m
             WHERE 1=1 AND m.manufacturers_name LIKE '%$whole%'
               AND EXISTS (SELECT 1 FROM " . TABLE_PRODUCTS . " p
                           JOIN " . TABLE_PRODUCTS_TO_CATEGORIES . " p2c ON p2c.products_id = p.products_id
                           JOIN " . TABLE_CATEGORIES . " c ON c.categories_id = p2c.categories_id
                           WHERE p.manufacturers_id = m.manufacturers_id
                             AND p.products_status = 1 AND c.categories_status = 1)
             ORDER BY (m.manufacturers_name LIKE '$whole%') DESC, m.manufacturers_name ASC
             LIMIT 4"
        );
        while (!$r->EOF) {
            $mid = (int)$r->fields['manufacturers_id'];
            $brands[] = [
                'id' => $mid,
                'name' => (string)$r->fields['manufacturers_name'],
                'image' => !empty($r->fields['manufacturers_image']) ? DIR_WS_IMAGES . $r->fields['manufacturers_image'] : '',
                'url' => html_entity_decode(zen_href_link(FILENAME_DEFAULT, 'manufacturers_id=' . $mid), ENT_QUOTES, 'UTF-8'),
            ];
            $r->MoveNext();
        }

        return [
            'ok' => true,
            'query' => $query,
            'products' => $products,
            'brands' => $brands,
            'view_all_url' => html_entity_decode(
                zen_href_link(FILENAME_ADVANCED_SEARCH_RESULT, 'keyword=' . urlencode($query)),
                ENT_QUOTES, 'UTF-8'
            ),
        ];
    }
}
