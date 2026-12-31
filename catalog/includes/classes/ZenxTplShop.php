<?php
/** @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE */
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }

/**
 * Store rules shared by the three zenX ajax classes. Core's login check
 * skips ajax.php, and core's price functions know about specials, sales,
 * attributes and tax, so both are applied here.
 */
class ZenxTplShop
{
    /** Storefront text: language-file constant when present, else English.
     *  Translators copy catalog/includes/languages/english/extra_definitions/
     *  lang.zenx_template_settings.php into their language folder. */
    public static function text(string $key, string $default): string
    {
        return defined($key) ? (string)constant($key) : $default;
    }

    /**
     * True when this visitor may buy. Core keeps showing prices and
     * selling apart: a showcase/showroom store (or authorization
     * status 3) shows prices but does not sell, which is exactly
     * zen_run_normal() === false. A customer the owner gave status
     * 2 or 3 may not buy either, even when the store itself sells.
     */
    public static function mayBuy(): bool
    {
        $customerState = (int)($_SESSION['customers_authorization'] ?? 0);
        if ($customerState >= 2) return false;
        return !function_exists('zen_run_normal') || zen_run_normal();
    }

    /** True when this visitor may not see prices. (Buying is mayBuy().) */
    public static function pricesHidden(): bool
    {
        $loggedIn = function_exists('zen_is_logged_in') ? zen_is_logged_in() : !empty($_SESSION['customer_id']);
        $approval = defined('CUSTOMERS_APPROVAL') ? (string)CUSTOMERS_APPROVAL : '0';
        $authorization = defined('CUSTOMERS_APPROVAL_AUTHORIZATION') ? (string)CUSTOMERS_APPROVAL_AUTHORIZATION : '0';
        $customerState = (int)($_SESSION['customers_authorization'] ?? 0);

        if (($approval === '1' || $approval === '2') && !$loggedIn) return true;
        if ($approval === '3' && (!defined('TEXT_LOGIN_FOR_PRICE_PRICE_SHOWROOM') || TEXT_LOGIN_FOR_PRICE_PRICE_SHOWROOM !== '')) return true;
        if ($authorization !== '0' && $authorization !== '3' && (!$loggedIn || $customerState > 0)) return true;
        // Status 2 hides prices; status 3 sees prices but may not buy.
        if ($customerState === 2) return true;
        return defined('STORE_STATUS') && (string)STORE_STATUS === '1';
    }

    /** The message shown in place of a price. */
    public static function hiddenMessage(): string
    {
        return self::text('ZENX_TPL_TEXT_LOGIN_FOR_PRICES', 'Please log in to see prices and order.');
    }

    public static function taxRate(int $productsId): float
    {
        $details = zen_get_product_details($productsId);
        return $details->EOF ? 0.0 : (float)zen_get_tax_rate($details->fields['products_tax_class_id']);
    }

    /**
     * [regular, current] price before tax, as the store itself works it
     * out. current is lower than regular for a special or sale.
     */
    public static function prices(int $productsId, bool $isFree = false): array
    {
        if ($isFree) return [0.0, 0.0];
        $regular = (float)zen_get_products_base_price($productsId);
        $special = zen_get_products_special_price($productsId, false);
        $current = $special !== false ? (float)$special : $regular;
        return [$regular, $current];
    }

    /** Formatted the way the store shows prices (tax included when set). */
    public static function money(float $amount, float $taxRate, float $quantity = 1): string
    {
        global $currencies;
        return $currencies->display_price($amount, $taxRate, $quantity);
    }

    /** Same rule as the template's zenx_is_cfp(). */
    public static function isCallForPrice(array $row): bool
    {
        if ((int)($row['product_is_call'] ?? 0) === 1) return true;
        if ((float)($row['products_price'] ?? 0) > 0) return false;
        if ((int)($row['product_is_free'] ?? 0) === 1) return false;
        global $db;
        $result = $db->Execute("SELECT products_attributes_id FROM " . TABLE_PRODUCTS_ATTRIBUTES
            . " WHERE products_id = " . (int)($row['products_id'] ?? 0)
            . " AND (options_values_price <> 0 OR attributes_price_onetime <> 0"
            . " OR attributes_price_factor <> 0 OR attributes_price_factor_onetime <> 0"
            . " OR attributes_price_words <> 0 OR attributes_price_letters <> 0"
            . " OR (attributes_qty_prices IS NOT NULL AND attributes_qty_prices <> '')) LIMIT 1");
        return $result->EOF;
    }
}
