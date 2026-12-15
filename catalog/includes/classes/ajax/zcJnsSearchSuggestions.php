<?php
/**
 * Universal instant search suggestions (encapsulated).
 * Endpoint: ajax.php?act=jnsSearchSuggestions&method=suggest (POST, securityToken)
 * Settings: Tools > zenX Template Settings > Header & Menu.
 */
class zcJnsSearchSuggestions extends base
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

    private function setting(string $key, string $default): string
    {
        return defined($key) ? (string)constant($key) : $default;
    }

    private function loadHelpers(): void
    {
        if (function_exists('jns_is_cfp')) return;
        $candidates = [];
        if (defined('DIR_FS_CATALOG') && defined('DIR_WS_TEMPLATE')) {
            $candidates[] = DIR_FS_CATALOG . DIR_WS_TEMPLATE . 'common/jns_helpers.php';
        }
        if (defined('DIR_FS_CATALOG')) {
            $candidates[] = DIR_FS_CATALOG . 'includes/templates/jns_bootstrap5/common/jns_helpers.php';
        }
        foreach (array_unique($candidates) as $file) {
            if (is_file($file)) { require_once $file; return; }
        }
    }

    private function like(string $term): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], zen_db_input($term));
    }

    public function suggest(): array
    {
        global $db, $currencies;
        if ($this->setting('JNS_TPL_SEARCH_SUGGESTIONS', '1') !== '1') {
            return ['ok' => false, 'error' => 'disabled', 'products' => [], 'categories' => [], 'brands' => []];
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            return ['ok' => false, 'error' => 'method', 'products' => [], 'categories' => [], 'brands' => []];
        }
        $token = (string)($_POST['securityToken'] ?? '');
        $sessionToken = (string)($_SESSION['securityToken'] ?? '');
        if ($token === '' || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
            return ['ok' => false, 'error' => 'token', 'products' => [], 'categories' => [], 'brands' => []];
        }

        $minChars = max(1, min(10, (int)$this->setting('JNS_TPL_SEARCH_SUGGESTIONS_MIN_CHARS', '2')));
        $maxResults = max(1, min(20, (int)$this->setting('JNS_TPL_SEARCH_SUGGESTIONS_MAX_RESULTS', '8')));
        $query = trim((string)preg_replace('/\s+/u', ' ', (string)($_POST['keyword'] ?? '')));
        if (mb_strlen($query) < $minChars) {
            return ['ok' => true, 'query' => $query, 'products' => [], 'categories' => [], 'brands' => []];
        }
        $this->loadHelpers();
        $lang = (int)($_SESSION['languages_id'] ?? 1);
        $terms = array_slice(array_values(array_filter(explode(' ', $query))), 0, 5);
        $whole = $this->like($query);

        // Every term must hit name/model/brand; prefix hits score highest so
        // indexed prefix matches surface first, contains matches fill in.
        $hasBarcode = $this->productColumn('products_barcode');
        $conditions = [];
        $score = [];
        foreach ($terms as $term) {
            $t = $this->like($term);
            $conditions[] = "(pd.products_name LIKE '%$t%' OR p.products_model LIKE '%$t%'"
                . ($hasBarcode ? " OR p.products_barcode LIKE '%$t%'" : '')
                . " OR m.manufacturers_name LIKE '%$t%')";
            $score[] = "(CASE WHEN p.products_model LIKE '$t%' THEN 40 WHEN pd.products_name LIKE '$t%' THEN 30 WHEN m.manufacturers_name LIKE '$t%' THEN 20 WHEN pd.products_name LIKE '% $t%' THEN 10 ELSE 1 END)";
        }
        $scoreSql = implode(' + ', $score)
            . " + (CASE WHEN " . ($hasBarcode ? "p.products_barcode = '$whole'" : '1=0')
            . " THEN 100 WHEN pd.products_name LIKE '$whole%' THEN 25 WHEN p.products_model LIKE '$whole%' THEN 35 ELSE 0 END)";

        $products = [];
        $mapCols = ($this->productColumn('map_enabled') && $this->productColumn('map_price'))
            ? 'p.map_enabled, p.map_price' : '0 AS map_enabled, NULL AS map_price';
        $r = $db->Execute(
            "SELECT p.products_id, p.products_image, p.products_price, p.product_is_call, p.product_is_free,
                    " . $mapCols . ", p.master_categories_id, p.products_model,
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
            $price = (float)$row['products_price'];
            $special = $row['specials_new_products_price'] !== null
                && (float)$row['specials_new_products_price'] > 0
                && (float)$row['specials_new_products_price'] < $price
                ? (float)$row['specials_new_products_price'] : null;
            $isCfp = function_exists('jns_is_cfp') ? jns_is_cfp($row)
                : ((int)$row['product_is_call'] === 1 || ($price <= 0 && (int)$row['product_is_free'] !== 1));
            $isMap = (int)($row['map_enabled'] ?? 0) === 1;
            if ($isMap) {
                $priceText = function_exists('jns_map_message_text') ? jns_map_message_text($row)
                    : "Priced so low, we're not able to advertise it. Add to cart for price.";
            } elseif ($isCfp) {
                $phone = trim($this->setting('JNS_TPL_HEADER_PHONE', ''));
                $priceText = 'Call for Price' . ($phone !== '' ? ' — ' . $phone : '');
            } else {
                $unit = function_exists('jns_unit_label') ? jns_unit_label((int)$row['master_categories_id']) : '';
                $priceText = $currencies->format($special ?? $price) . $unit;
                if ($special !== null) $priceText .= ' (was ' . $currencies->format($price) . ')';
            }
            $products[] = [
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
             WHERE 1=1
               AND m.manufacturers_name LIKE '%$whole%'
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
