<?php
/** @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE */
/** Template Settings admin page. Template settings, stored in the database. */
if (!is_file('includes/application_top.php')) { die('Illegal Access'); }
require 'includes/application_top.php';
require_once __DIR__ . '/includes/zenx_tpl_defs.php';

global $db, $messageStack;
$defs = zenx_tpl_setting_defs();
$fonts = zenx_tpl_font_choices();
$tabs = [
    'general' => ['General', 'Site layout, page loader, and live preview. Wide stretches full width; Boxed centers the site in a 1200px container. Page loader: Off, Default spinner, or Custom image/logo/text; it fades out when the page is ready and always disappears by the maximum time. Save Settings saves every tab together.', [
        'ZENX_TPL_LAYOUT_MODE', 'ZENX_TPL_PAGE_LOADER_MODE', 'ZENX_TPL_PAGE_LOADER_TEXT',
        'ZENX_TPL_PAGE_LOADER_IMAGE', 'ZENX_TPL_PAGE_LOADER_USE_LOGO',
        'ZENX_TPL_PAGE_LOADER_COLOR', 'ZENX_TPL_PAGE_LOADER_BG', 'ZENX_TPL_PAGE_LOADER_TIMEOUT']],
    'styles' => ['Styles', 'zenX style variants for any retail or service business. Classic is the current look and the default for every choice, so nothing changes until you pick another style. Each choice has a visual preview thumbnail — click a thumbnail to select it, then Save Settings to apply it; you do not have to save and reload just to see what a style looks like. Header, homepage, and footer styles change those areas; category tile and category label styles can be combined; product badge style changes Sale and Call for Price labels on product images; product card / listing style changes cards, with List applying to category listing pages; breadcrumb style (Simple, Pill, Chevron, or Slash) changes the Home / Category / Product trail at the top of inner pages, with its own link, current-page, background, and separator colors, text size, separator character, and optional home icon below it — the preview inside the Breadcrumb style section updates as you change them, and the SEO BreadcrumbList structured data is not affected. Each style below is in its own section — open one to see its previews.', [
        'ZENX_TPL_HEADER_STYLE', 'ZENX_TPL_HOME_LAYOUT', 'ZENX_TPL_FOOTER_STYLE',
        'ZENX_TPL_CATEGORY_TILE_STYLE', 'ZENX_TPL_CATEGORY_LABEL_STYLE',
        'ZENX_TPL_PRODUCT_BADGE_STYLE', 'ZENX_TPL_LISTING_STYLE',
        'ZENX_TPL_BREADCRUMB_STYLE', 'ZENX_TPL_BREADCRUMB_COLOR_LINK',
        'ZENX_TPL_BREADCRUMB_COLOR_TEXT', 'ZENX_TPL_BREADCRUMB_COLOR_BG',
        'ZENX_TPL_BREADCRUMB_COLOR_SEPARATOR', 'ZENX_TPL_BREADCRUMB_SIZE',
        'ZENX_TPL_BREADCRUMB_SEPARATOR', 'ZENX_TPL_BREADCRUMB_HOME_ICON']],
    'logo' => ['Logo & Favicon', 'Upload your own logo and favicon, and control where and how large the logo appears.', [
        'ZENX_TPL_LOGO_ALT', 'ZENX_TPL_LOGO_WIDTH', 'ZENX_TPL_LOGO_HEIGHT',
        'ZENX_TPL_LOGO_ON_HEADER', 'ZENX_TPL_LOGO_ON_FOOTER']],
    'header' => ['Header & Menu', 'Store phone, optional call-us phone, hours, address, header colors, rotating search placeholder text, instant search suggestions (products with pictures and prices, plus categories and brands, as the shopper types), mega menu, promo banner, and which main categories show in the menu. Untick a category to hide it from the menu (the category page itself stays live). Mega menu banner: set position to Side or Bottom for a sale/feature banner, Off to hide it; per-category overrides are below the banner fields.', [
        'ZENX_TPL_HEADER_PHONE_ENABLED', 'ZENX_TPL_HEADER_PHONE', 'ZENX_TPL_CALL_US_PHONE', 'ZENX_TPL_HEADER_HOURS_ENABLED', 'ZENX_TPL_HEADER_HOURS',
        'ZENX_TPL_HEADER_ADDRESS_ENABLED', 'ZENX_TPL_HEADER_ADDRESS', 'ZENX_TPL_HEADER_TEXT_PHONE', 'ZENX_TPL_LABEL_VISIT_HEADING', 'ZENX_TPL_SERVICE_AREA_TEXT', 'ZENX_TPL_COLOR_HEADER_BG', 'ZENX_TPL_COLOR_HEADER_TEXT',
        'ZENX_TPL_STICKY_HEADER',
        'ZENX_TPL_SEARCH_PLACEHOLDER_ROTATE', 'ZENX_TPL_SEARCH_PLACEHOLDER_PHRASES',
        'ZENX_TPL_SEARCH_PLACEHOLDER_SPEED',
        'ZENX_TPL_SEARCH_SUGGESTIONS', 'ZENX_TPL_SEARCH_SUGGESTIONS_MIN_CHARS',
        'ZENX_TPL_SEARCH_SUGGESTIONS_MAX_RESULTS',
        'ZENX_TPL_MEGA_MENU', 'ZENX_TPL_MEGA_MENU_STYLE', 'ZENX_TPL_MEGA_MENU_PICTURES', 'ZENX_TPL_MEGA_MENU_COUNTS',
        'ZENX_TPL_MEGA_MENU_COLUMNS', 'ZENX_TPL_NAV_HIDDEN_CATEGORIES',
        'ZENX_TPL_MEGA_BANNER_POSITION', 'ZENX_TPL_MEGA_BANNER_TITLE', 'ZENX_TPL_MEGA_BANNER_TEXT',
        'ZENX_TPL_MEGA_BANNER_LINK', 'ZENX_TPL_MEGA_BANNER_IMAGE', 'ZENX_TPL_MEGA_BANNER_OVERRIDES']],
    'footer' => ['Footer', 'Footer colors. The footer message is editable in Tools > Define Pages Editor as define_zenx_footer_message.php; use {phone} for the linked call-us phone, or leave it blank to hide it. Newsletter and map placement have their own tabs.', [
        'ZENX_TPL_COLOR_FOOTER_BG', 'ZENX_TPL_COLOR_FOOTER_TEXT']],
    'colors' => ['Colors', 'Main template, mega menu bar, Add to Cart button, link, and sale colors. Mega menu bar background and text change the category menu bar under the header; pick a text color that contrasts with the background. The Accent color is the orange/gold used for product-card brand names , the highlighted part of the text logo in the header, Call for Price text, and accent bars. Change Accent color below to change all of those together. Header and footer colors are also on their own tabs.', [
        'ZENX_TPL_COLOR_PRIMARY', 'ZENX_TPL_COLOR_ACCENT', 'ZENX_TPL_COLOR_MEGA_MENU_BG', 'ZENX_TPL_COLOR_MEGA_MENU_TEXT', 'ZENX_TPL_COLOR_BUTTON_BG', 'ZENX_TPL_COLOR_BUTTON_TEXT',
        'ZENX_TPL_COLOR_LINK', 'ZENX_TPL_COLOR_SALE_BADGE']],
    'fonts' => ['Fonts', 'Heading and body fonts, plus the base text size.', [
        'ZENX_TPL_FONT_HEADING', 'ZENX_TPL_FONT_BODY', 'ZENX_TPL_FONT_SIZE_BASE']],
    'product-images' => ['Product Images', 'Choose one product image style — Zen Cart Default, Lightbox, Slider + Lightbox, Slider + Hover Zoom + Lightbox, or Elevate Zoom Classic Vertical/Horizontal. Additional-picture thumbnails can sit below the main picture or in a vertical strip on its left or right where the style uses them; Elevate Zoom Classic Vertical uses left thumbnails and Classic Horizontal uses bottom thumbnails. On phones, side thumbnails always move below in a horizontal strip. Listing hover image swap stays separate.', [
        'ZENX_TPL_IMG_STYLE', 'ZENX_TPL_IMG_THUMB_POSITION', 'ZENX_TPL_IMG_HOVER_SWAP']],
    'product-page' => ['Product Page', 'Product information tabs (Description, Reviews, Product Resources, Specifications), Quick View, and calculators. The product page sale countdown shows in the buy box only when that product\'s own special price ends within the window below. Quick View adds a button to product cards opening a modal with gallery, price, stock, color options, the same optional quantity/coverage calculators, quantity, and Add to Cart; attribute products go to the full page to choose options. The three stock badge labels (in stock, ships from vendor, special order) are editable below and are used on product cards, the product page, availability filters, Quick View, and search suggestions; blank keeps the default wording. Tabs style: Bottom full-width tabs under the product (default), Accordion underneath the pricing/Add to Cart area, or Vertical tabs down the left side. Previous / Next product links: Top only, Bottom only, or Both (default). Optional calculators: quantity/coverage modes for products sold by area, box, or coverage. Auto follows each category calculator mode; the Area-only mode shows area calculators only; None turns every calculator off. The optional visualizer loads only for the categories you configure below. The help message under Add to Cart is editable in Tools > Define Pages Editor as define_zenx_product_help.php; use {phone} for the linked call-us phone, or leave it blank to hide it.', [
        'ZENX_TPL_PRODUCT_TABS_STYLE', 'ZENX_TPL_PREV_NEXT_POSITION', 'ZENX_TPL_QUICKVIEW', 'ZENX_TPL_SHORT_DESCRIPTION', 'ZENX_TPL_PRODUCT_COUNTDOWN_ENABLED', 'ZENX_TPL_PRODUCT_COUNTDOWN_HEADING', 'ZENX_TPL_PRODUCT_COUNTDOWN_WINDOW_DAYS', 'ZENX_TPL_LABEL_COLOR_OPTIONS', 'ZENX_TPL_LABEL_CALCULATOR', 'ZENX_TPL_LABEL_IN_STOCK', 'ZENX_TPL_LABEL_SHIPS_FROM_VENDOR', 'ZENX_TPL_LABEL_SPECIAL_ORDER', 'ZENX_TPL_ROOMVO_ENABLED', 'ZENX_TPL_ROOMVO_POSITION', 'ZENX_TPL_ROOMVO_LOCALE', 'ZENX_TPL_CALCULATOR_MODE', 'ZENX_TPL_CALCULATOR_WASTE', 'ZENX_TPL_COVERAGE_OVERAGE', 'ZENX_TPL_UNDERLAYMENT_ROLL_SQFT', 'ZENX_TPL_CALC_TILE_LENGTH', 'ZENX_TPL_CALC_TILE_WIDTH', 'ZENX_TPL_CALC_TILE_THICKNESS']],
    'cart-checkout' => ['Cart & Checkout', 'Pop-up cart behavior. Free shipping bar: set the amount, and name the product Shipping field values (tags) that count toward it — with a shipping plugin installed the bar stays hidden until you name them, so it never promises free shipping on items that do not ship free. Plus the shipping estimator note ("Shipping look too high?") shown under the estimator: turn it off, or replace its wording. Custom wording is plain text (HTML shows as text, not markup); {phone} inserts the linked call-us number and {contact} a linked "contact us". Blank wording uses the default note. One-Page Checkout has its own settings page.', [
        'ZENX_TPL_POPUP_CART', 'ZENX_TPL_CART_COUPON_CODES', 'ZENX_TPL_FREE_SHIPPING_THRESHOLD', 'ZENX_TPL_FREE_SHIPPING_TAGS', 'ZENX_TPL_FREE_SHIPPING_BANNER_TEXT', 'ZENX_TPL_FREE_SHIPPING_BANNER_NOTE', 'ZENX_TPL_SHIPPING_NOTE_ENABLED', 'ZENX_TPL_SHIPPING_NOTE_TEXT']],
    'store-rules' => ['Store Rules', 'Tells the template how your store is organized: which categories are priced by area, which items sell by the square foot, which are accessories, and what your Shipping field says (most stores have no Shipping field and can leave those alone). Blank means the rule is off; fill in your own category names, words and IDs to turn a rule on. Separate several with commas.', [
        'ZENX_TPL_NO_FREE_SHIP_CATEGORIES', 'ZENX_TPL_FLOORING_CATEGORY', 'ZENX_TPL_ROOMVO_CATEGORIES', 'ZENX_TPL_CARPET_WORDS', 'ZENX_TPL_SHEET_WORDS', 'ZENX_TPL_PLANK_WORDS', 'ZENX_TPL_PER_ROLL_WORDS', 'ZENX_TPL_ACCESSORY_CATEGORY_WORDS', 'ZENX_TPL_ACCESSORY_PRODUCT_WORDS', 'ZENX_TPL_PARTS_CATEGORY', 'ZENX_TPL_PARTS_LABEL', 'ZENX_TPL_CONTACT_EZPAGE', 'ZENX_TPL_WELCOME_COUPON_CODE',
        'ZENX_TPL_STOCK_VALUE', 'ZENX_TPL_DROPSHIP_VALUES', 'ZENX_TPL_LABEL_IN_STORE', 'ZENX_TPL_SWATCH_EXCLUDE_CATEGORY_IDS', 'ZENX_TPL_PER_SQFT_CATEGORY_IDS', 'ZENX_TPL_AREA_MODE1_CATEGORY_IDS', 'ZENX_TPL_AREA_MODE6_CATEGORY_IDS', 'ZENX_TPL_VISUALIZER_CATEGORY_IDS', 'ZENX_TPL_SEARCH_PRICE_RANGES']],
    'banner' => ['Banner', 'The announcement banner across the top of the store, plus the second top utility banner underneath it: welcome messages on the left (one per line, optionally rotating) and Resources / Customer Services dropdowns on the right. Resources links come from EZ-Pages marked for the header (Tools > EZ-Pages), so Our Services, Visualizer, FAQ, Assembly Videos, and similar pages appear automatically; Customer Services links are Shipping & Returns, Privacy, Conditions, Contact Us, Order Status, and Returns. Extra links for either dropdown can be added below as Label | URL, one per line. Phone, hours, and account links can also be shown in the utility banner.', [
        'ZENX_TPL_BANNER_ENABLED', 'ZENX_TPL_BANNER_TEXT',
        'ZENX_TPL_UTILITY_ENABLED', 'ZENX_TPL_UTILITY_POSITION', 'ZENX_TPL_UTILITY_MESSAGES',
        'ZENX_TPL_UTILITY_ROTATE', 'ZENX_TPL_UTILITY_BUTTON_LINKS', 'ZENX_TPL_UTILITY_RESOURCES_ENABLED', 'ZENX_TPL_UTILITY_RESOURCES_LABEL',
        'ZENX_TPL_UTILITY_RESOURCES_LINKS', 'ZENX_TPL_UTILITY_CUSTOMER_ENABLED', 'ZENX_TPL_UTILITY_CUSTOMER_LABEL',
        'ZENX_TPL_UTILITY_CUSTOMER_LINKS', 'ZENX_TPL_UTILITY_SHOW_PHONE', 'ZENX_TPL_UTILITY_SHOW_HOURS',
        'ZENX_TPL_UTILITY_SHOW_ACCOUNT', 'ZENX_TPL_UTILITY_BG', 'ZENX_TPL_UTILITY_TEXT']],
    'homepage' => ['Homepage', 'The big hero at the top of the homepage. Static banner keeps the current banner exactly as it is. Slideshow swaps it for rotating slides — edit each slide headline, text, button, link, picture, and order below, then Save Settings. Uploaded slide pictures work best wide (about 1600 x 700 px), PNG, JPG, SVG, or WebP, 2 MB or smaller. A slide with no picture uses the navy banner background. Untick Show to hide a slide without deleting it; blank rows are ignored, and clearing every row restores the default slides. If every slide is hidden, the homepage falls back to the static banner.', [
        'ZENX_TPL_HOME_HERO_MODE', 'ZENX_TPL_HOME_HERO_AUTOPLAY', 'ZENX_TPL_HOME_HERO_INTERVAL',
        'ZENX_TPL_HOME_HERO_ARROWS', 'ZENX_TPL_HOME_HERO_DOTS', 'ZENX_TPL_HOME_HERO_SLIDES']],
    'homepage-carousels' => ['Homepage Carousels', 'Grid or carousel for each homepage section: Featured Products, Specials, New Arrivals, Best Sellers, Recently Viewed, and Shop by Category. Grid is the current look and the default for every section, so nothing changes until you switch a section to Carousel. Carousels swipe on phones, show arrows and dots, and can auto-play — auto-play pauses on hover, keyboard focus, or touch, and never runs for shoppers who prefer reduced motion. Best Sellers is a new section, off by default; it ranks active products by units ordered and hides itself when there is no order history. Testimonials is also off by default: turn it on and add one testimonial per line as Quote | Name | Detail (detail is optional, for example a town or service) to show them as a one-at-a-time slider or a grid.', [
        'ZENX_TPL_HOME_FEATURED_LAYOUT', 'ZENX_TPL_HOME_SPECIALS_LAYOUT',
        'ZENX_TPL_HOME_NEW_LAYOUT',
        'ZENX_TPL_HOME_BESTSELLERS_ENABLED', 'ZENX_TPL_HOME_BESTSELLERS_LAYOUT',
        'ZENX_TPL_HOME_BESTSELLERS_LIMIT',
        'ZENX_TPL_HOME_RECENT_LAYOUT', 'ZENX_TPL_HOME_CATEGORY_LAYOUT',
        'ZENX_TPL_CAROUSEL_AUTOPLAY', 'ZENX_TPL_CAROUSEL_INTERVAL',
        'ZENX_TPL_CAROUSEL_ARROWS', 'ZENX_TPL_CAROUSEL_DOTS',
        'ZENX_TPL_CAROUSEL_PAUSE_HOVER',
]],
    'brands' => ['Brands', 'Brands page sections use the Featured checkbox on each manufacturer (Catalog > Manufacturers). Featured Manufacturers show first, then Other Brands. The manufacturer website link uses the URL saved on each manufacturer (Catalog > Manufacturers > Edit) and opens through the store redirect, so clicks are counted like the stock manufacturer sidebox; brands with no URL saved simply show no link. Hide manufacturer IDs takes a comma list (for example 12,34) and hides those brands from the Brands page and the homepage scroller. The homepage logo scroller sits at the bottom of the homepage; logos link to each brand page, arrows scroll manually, and auto-scroll pauses on hover, touch, or keyboard focus.', [
        'ZENX_TPL_BRANDS_FEATURED_SECTION', 'ZENX_TPL_BRANDS_OTHER_SECTION', 'ZENX_TPL_BRANDS_COUNTS',
        'ZENX_TPL_BRANDS_URL', 'ZENX_TPL_BRANDS_URL_LABEL', 'ZENX_TPL_BRANDS_LOGOS',
        'ZENX_TPL_BRANDS_NAMES', 'ZENX_TPL_BRANDS_TOTAL', 'ZENX_TPL_BRANDS_SEARCH',
        'ZENX_TPL_BRANDS_EMPTY', 'ZENX_TPL_BRANDS_COLUMNS', 'ZENX_TPL_BRANDS_SORT',
        'ZENX_TPL_BRANDS_FEATURED_HEADING', 'ZENX_TPL_BRANDS_OTHER_HEADING', 'ZENX_TPL_BRANDS_HIDDEN',
        'ZENX_TPL_HOME_BRANDS_ENABLED', 'ZENX_TPL_HOME_BRANDS_SOURCE', 'ZENX_TPL_HOME_BRANDS_AUTOSCROLL',
        'ZENX_TPL_HOME_BRANDS_SPEED', 'ZENX_TPL_HOME_BRANDS_LIMIT']],
    'google-analytics' => ['Google Analytics', 'Google Analytics 4 (GA4) for the storefront. Nothing loads until this is turned on AND a Measurement ID is saved, so a test store sends no data by default. Get the ID in Google Analytics under Admin > Data collection and modification > Data streams > your web stream > Measurement ID (it looks like G-XXXXXXXXXX). The ID is masked after saving: leave the field blank to keep it, or type a new one to replace it. Page views are sent automatically; the toggles below control the ecommerce events. Purchase fires once on checkout success for a just-completed order (refreshing that page does not re-send it).', [
        'ZENX_TPL_GA4_ENABLED', 'ZENX_TPL_GA4_MEASUREMENT_ID',
        'ZENX_TPL_GA4_EVENT_VIEW_ITEM', 'ZENX_TPL_GA4_EVENT_ADD_TO_CART',
        'ZENX_TPL_GA4_EVENT_BEGIN_CHECKOUT', 'ZENX_TPL_GA4_EVENT_PURCHASE',
        'ZENX_TPL_GA4_EVENT_SEARCH']],
    'catalog-downloads' => ['Catalog Downloads', 'Customer-facing catalog PDFs on their own Download Our Catalog page, linked only from the top Resources dropdown (no footer link). The homepage section is off by default and can be turned on below. Pick the main categories to offer; each category PDF includes subcategories, pictures, model numbers, and prices as of the generated date. Large categories split into parts (products per part below) so no single file is huge. PDFs generate on first download and are then cached; Refresh Catalog PDFs clears the cache, updates the prices-as-of date to today, and rebuilds the category counts. Refresh weekly and after any large price change.', [
        'ZENX_TPL_CATALOG_DOWNLOADS_ENABLED', 'ZENX_TPL_CATALOG_HOMEPAGE_ENABLED',
        'ZENX_TPL_CATALOG_HEADING', 'ZENX_TPL_CATALOG_TEXT',
        'ZENX_TPL_CATALOG_CATEGORIES', 'ZENX_TPL_CATALOG_CHUNK_SIZE',
        'ZENX_TPL_CATALOG_SHOW_PICTURES', 'ZENX_TPL_CATALOG_SHOW_PRICES', 'ZENX_TPL_CATALOG_SHOW_MODEL',
        'ZENX_TPL_CATALOG_GENERATED']],
    'homepage-polish' => ['Homepage Polish', 'Back-to-top button (bottom-right, above any chat button), homepage Recently Viewed (products the shopper opened, remembered for the number of days below in a cookie, with a Clear button), cookie notice (remembered for the number of days below after Got it), sale countdown, and category showcase tiles linking to real categories (heading and tiles are configurable for any business). The countdown only appears when something is really ending: an active special or coupon expiring within the window below, or a manual end date you set here — long-running offers never trigger it. Clear the manual end to go back to automatic.', [
        'ZENX_TPL_BACK_TO_TOP_ENABLED', 'ZENX_TPL_BACK_TO_TOP_THRESHOLD',
        'ZENX_TPL_RECENTLY_VIEWED_ENABLED', 'ZENX_TPL_RECENTLY_VIEWED_LIMIT', 'ZENX_TPL_RECENTLY_VIEWED_DAYS',
        'ZENX_TPL_COOKIE_NOTICE_ENABLED', 'ZENX_TPL_COOKIE_NOTICE_TEXT', 'ZENX_TPL_COOKIE_NOTICE_DAYS',
        'ZENX_TPL_COUNTDOWN_ENABLED', 'ZENX_TPL_COUNTDOWN_HEADING',
        'ZENX_TPL_COUNTDOWN_WINDOW_DAYS', 'ZENX_TPL_COUNTDOWN_MANUAL_END',
        'ZENX_TPL_SHOP_ROOM_ENABLED', 'ZENX_TPL_SHOP_ROOM_HEADING', 'ZENX_TPL_SHOP_ROOM_TILES']],
    'newsletter' => ['Newsletter', 'Footer newsletter signup form and the homepage newsletter pop-up. Both use the same newsletter signup list. The pop-up shows once on the homepage after the delay below, or sooner on exit intent when enabled; closing it is remembered for the number of days below, and subscribers are not shown it again.', [
        'ZENX_TPL_NEWSLETTER_ENABLED', 'ZENX_TPL_NEWSLETTER_POPUP_ENABLED',
        'ZENX_TPL_NEWSLETTER_POPUP_DELAY', 'ZENX_TPL_NEWSLETTER_POPUP_EXIT_INTENT',
        'ZENX_TPL_NEWSLETTER_POPUP_HEADLINE', 'ZENX_TPL_NEWSLETTER_POPUP_TEXT',
        'ZENX_TPL_NEWSLETTER_POPUP_BUTTON', 'ZENX_TPL_NEWSLETTER_POPUP_CLOSE_DAYS']],
    'google-map' => ['Google Map', 'Store map embed and where it appears.', [
        'ZENX_TPL_MAP_ENABLED', 'ZENX_TPL_MAP_EMBED_URL', 'ZENX_TPL_MAP_HEIGHT', 'ZENX_TPL_MAP_ON_CONTACT',
        'ZENX_TPL_MAP_ON_FOOTER', 'ZENX_TPL_MAP_ON_HOMEPAGE', 'ZENX_TPL_MAP_TITLE', 'ZENX_TPL_MAPS_API_KEY']],
    'recaptcha' => ['reCAPTCHA', 'Google reCAPTCHA keys and where the widget appears.', [
        'ZENX_TPL_RECAPTCHA_ENABLED', 'ZENX_TPL_RECAPTCHA_SITE_KEY', 'ZENX_TPL_RECAPTCHA_SECRET_KEY',
        'ZENX_TPL_RECAPTCHA_CREATE_ACCOUNT', 'ZENX_TPL_RECAPTCHA_CONTACT']],
];
$requestedTab = $_POST['active_tab'] ?? $_GET['tab'] ?? 'general';
if (!is_string($requestedTab)) $requestedTab = 'general';
$activeTab = isset($tabs[$requestedTab]) ? $requestedTab : 'general';

/** Removes real tags only: strip_tags() also cuts text such as "<3 days". */
function zenx_strip_tags($s) { return preg_replace('/<!--.*?-->|<\/?[A-Za-z][^<>]*>/s', '', (string)$s) ?? (string)$s; }
/** JSON for a setting; keeps the saved value if the text cannot be encoded. */
function zenx_json($data, $saved) { $json = json_encode($data); return $json === false ? $saved : $json; }
function zenx_admin_e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function zenx_current($key, $default) {
    if (defined($key)) return constant($key);
    // Dual-read: pre-rename stores keep legacy JNS_TPL_ configuration
    // keys (settings preserved); fresh installs use ZENX_TPL_.
    if (strpos((string)$key, 'ZENX_') === 0) {
        $legacy = 'JNS_' . substr((string)$key, 5);
        if (defined($legacy)) return constant($legacy);
    }
    return $default;
}

/** Miniature wireframe preview for a style choice (pure CSS, no images). */
function zenx_style_preview($kind, $value) {
    $kind = preg_replace('/[^a-z0-9-]/', '', (string)$kind);
    $value = preg_replace('/[^a-z0-9-]/', '', (string)$value);
    return '<span class="zenx-style-preview" data-kind="' . $kind . '" data-value="' . $value . '" aria-hidden="true">'
        . '<span class="pv-top"><i class="pv-logo"></i><i class="pv-search"></i><i class="pv-actions"></i></span>'
        . '<span class="pv-nav"><i></i><i></i><i></i><i></i></span>'
        . '<span class="pv-hero"><i></i><i></i></span>'
        . '<span class="pv-main"><i class="pv-tile"></i><i class="pv-tile"></i><i class="pv-tile"></i></span>'
        . '<span class="pv-label">Category</span><span class="pv-badge">SALE</span>'
        . '<span class="pv-crumbs"><b>Home</b><em>›</em><b>Category</b><em>›</em><span>Product</span></span>'
        . '<span class="pv-stars">★★★★★</span><span class="pv-lines"><i></i><i></i><i></i></span>'
        . '<span class="pv-foot"><i></i><i></i><i></i></span></span>';
}
/**
 * Plain-text settings are stored unencoded; escaping happens only when a
 * value is rendered. Zen Cart's AdminRequestSanitizer htmlspecialchars()-
 * encodes POST values, so saving the posted value verbatim turned "&"
 * into "&amp;", then "&amp;amp;", and so on with every save. Decode
 * repeatedly on save (and before display) so legacy multiply-encoded
 * values normalize back to plain text and stay stable across saves.
 */
function zenx_admin_decode_entities($s) {
    $s = is_scalar($s) ? (string)$s : '';
    for ($pass = 0; $pass < 10; $pass++) {
        $decoded = html_entity_decode($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        if ($decoded === $s) break;
        $s = $decoded;
    }
    return $s;
}

/**
 * Category-sized field groups (menu checklist, catalog checklist,
 * per-category banner overrides, hero slides) are packed by the
 * page script into one JSON field each before submit, so a store
 * with many main categories stays under PHP's max_input_vars
 * limit (1,000 by default) instead of silently losing the fields
 * past it. Without the script the plain fields are used as before.
 */
function zenx_packed_list($jsonField, $fallback) {
    $json = $_POST[$jsonField] ?? null;
    if (is_string($json) && trim($json) !== '') {
        // Decode the JSON as sent: HTML codes typed inside a text
        // field (such as &quot;) are data, not JSON syntax, and
        // decoding entities in the whole JSON text first turned
        // them into bare quotes that made the JSON unreadable and
        // wiped every slide/banner on save. Each text is decoded
        // on its own afterward. Core's filter leaves these fields
        // alone (see init_zenx_template_settings.php).
        $decoded = json_decode($json, true);
        if (is_array($decoded)) return array_map('intval', $decoded);
    }
    return array_map('intval', (array)$fallback);
}
function zenx_packed_rows($jsonField, $fallback) {
    $json = $_POST[$jsonField] ?? null;
    if (is_string($json) && trim($json) !== '') {
        $decoded = json_decode($json, true);
        if (is_array($decoded)) return $decoded;
    }
    return (array)$fallback;
}
/**
 * True when a packed JSON field was sent filled but cannot be
 * read as a JSON array. The save stops on this (before any
 * upload or delete) instead of treating the group as empty,
 * which would wipe the stored slides/banners and their pictures.
 */
function zenx_packed_json_unreadable($jsonField) {
    $json = $_POST[$jsonField] ?? null;
    if (!is_string($json) || trim($json) === '') return false;
    return !is_array(json_decode($json, true));
}
function zenx_logo_dir() {
    $zenx = DIR_FS_CATALOG . 'includes/templates/zenx_bootstrap5/images/';
    if (is_dir($zenx)) return $zenx;
    // Legacy template folder fallback (pre-rename installs).
    return DIR_FS_CATALOG . 'includes/templates/jns_bootstrap5/images/';
}
function zenx_logo_current_file() {
    $file = basename((string)zenx_current('ZENX_TPL_LOGO_FILE', ''));
    return preg_match('/^zenx-logo-[A-Za-z0-9_-]+\.(png|jpe?g|svg|webp)$/i', $file) ? $file : '';
}
function zenx_logo_url($file) {
    $tpl = is_dir(DIR_FS_CATALOG . 'includes/templates/zenx_bootstrap5/images/')
        ? 'zenx_bootstrap5' : 'jns_bootstrap5';
    return rtrim(HTTP_SERVER, '/') . DIR_WS_CATALOG . 'includes/templates/' . $tpl . '/images/' . rawurlencode($file);
}
function zenx_logo_dimensions($path, $ext) {
    if ($ext === 'svg') {
        $svg = (string)@file_get_contents($path);
        if (preg_match('/\bviewBox\s*=\s*["\']\s*[-0-9.]+\s+[-0-9.]+\s+([0-9.]+)\s+([0-9.]+)/i', $svg, $m)) return [(int)round((float)$m[1]), (int)round((float)$m[2])];
        if (preg_match('/<svg[^>]*\bwidth\s*=\s*["\']([0-9.]+)(?:px)?["\'][^>]*\bheight\s*=\s*["\']([0-9.]+)(?:px)?["\']/i', $svg, $m)) return [(int)round((float)$m[1]), (int)round((float)$m[2])];
        return [0, 0];
    }
    $info = @getimagesize($path);
    return $info ? [(int)$info[0], (int)$info[1]] : [0, 0];
}
/**
 * Allowlist check for uploaded SVG pictures. A blocklist of tag
 * names can be passed (a script tag with a namespace prefix, for
 * example), so instead the file is parsed as XML and every element
 * and attribute must be on the allowed list. Only same-document
 * fragment links and embedded raster images are allowed as hrefs;
 * DOCTYPE/ENTITY (XXE), processing instructions, event handlers,
 * external references and CSS imports are refused. The picture
 * sits in a public folder, so anything not plainly a drawing is
 * rejected even though only an admin can upload.
 */
function zenx_svg_is_clean($svg) {
    $svg = (string)$svg;
    if ($svg === '' || strlen($svg) > 2 * 1024 * 1024) return false;
    // UTF-8 only: a UTF-16 file slips past the single-byte tests
    // below, and its DOCTYPE can add an event handler the DOM
    // check never sees. Then take off a byte-order mark, a plain
    // XML declaration and a plain DOCTYPE (what Illustrator,
    // Inkscape and Canva write) before the strict tests. The
    // patterns are narrow on purpose: another encoding, a
    // DOCTYPE anywhere but the start, or one with declarations
    // of its own in [ ] is still refused, so this check never
    // reads a different document from the one a browser reads.
    if (strpos($svg, "\0") !== false || !preg_match('//u', $svg)) return false;
    $svg = (string)preg_replace('/^\xEF\xBB\xBF/', '', $svg);
    $svg = (string)preg_replace('/^\s*<\?xml\s+version\s*=\s*(["\'])1\.[01]\1(?:\s+encoding\s*=\s*(["\'])utf-8\2)?(?:\s+standalone\s*=\s*(["\'])(?:yes|no)\3)?\s*\?>/i', '', $svg);
    $svg = (string)preg_replace('/^((?>\s+|<!--.*?-->)*+)<!DOCTYPE\s+svg(?:\s+PUBLIC\s+"[^"<>]*"\s+"[^"<>]*")?\s*>/s', '$1', $svg);
    $svg = trim($svg);
    if ($svg === '') return false;
    if (preg_match('/<!DOCTYPE|<!ENTITY|<\?/i', $svg)) return false;
    $tags = array_flip(['svg','g','defs','title','desc','metadata','path','rect','circle',
        'ellipse','line','polyline','polygon','text','tspan','textpath','use','symbol',
        'marker','pattern','clippath','mask','lineargradient','radialgradient','stop',
        'filter','feblend','fecolormatrix','fecomponenttransfer','fecomposite',
        'feconvolvematrix','fediffuselighting','fedisplacementmap','fedistantlight',
        'feflood','fefunca','fefuncb','fefuncg','fefuncr','fegaussianblur','feimage',
        'femerge','femergenode','femorphology','feoffset','fepointlight','fespecularlighting',
        'fespotlight','fetile','feturbulence','image','style','a','switch','view']);
    $attrs = array_flip(['id','class','style','transform','opacity','fill','fill-opacity',
        'fill-rule','stroke','stroke-width','stroke-opacity','stroke-linecap',
        'stroke-linejoin','stroke-miterlimit','stroke-dasharray','stroke-dashoffset',
        'clip-rule','clip-path','mask','filter','color','visibility','display',
        'font-family','font-size','font-weight','font-style','letter-spacing',
        'text-anchor','text-decoration','dominant-baseline','alignment-baseline',
        'x','y','x1','y1','x2','y2','cx','cy','r','rx','ry','width','height','d',
        'points','viewbox','preserveaspectratio','version','xmlns','role','aria-label',
        'aria-hidden','focusable','gradientunits','gradienttransform','spreadmethod',
        'offset','stop-color','stop-opacity','patternunits','patterntransform',
        'patterncontentunits','clippathunits','maskunits','maskcontentunits',
        'markerunits','markerwidth','markerheight','refx','refy','orient',
        'pathlength','startoffset','side','method','spacing','rotate','textlength',
        'lengthadjust','dx','dy','basefrequency','numoctaves','seed','stitchtiles',
        'type','values','in','in2','result','mode','operator','k1','k2','k3','k4',
        'stddeviation','edgemode','kernelmatrix','kernelunitlength','order','divisor',
        'bias','targetx','targety','surfacescale','diffuseconstant','specularconstant',
        'specularexponent','limitingconeangle','azimuth','elevation','scale',
        'xchannelselector','ychannelselector','href','xlink:href','target','rel',
        'color-interpolation','color-interpolation-filters','shape-rendering',
        'text-rendering','image-rendering','overflow','cursor','pointer-events',
        // Ordinary drawing-program output (Illustrator, Inkscape,
        // Figma, Canva): gradient focal point, filter region and
        // flood/lighting values, text layout, blend modes.
        'fx','fy','fr','xml:space','xml:lang','enable-background','zoomandpan',
        'filterunits','primitiveunits','flood-color','flood-opacity',
        'lighting-color','vector-effect','paint-order','mix-blend-mode',
        'isolation','baseprofile','font-stretch','font-variant','word-spacing',
        'baseline-shift']);
    $editorNs = '#^(http://www\.inkscape\.org/|http://sodipodi\.|http://ns\.adobe\.com/|http://www\.w3\.org/1999/02/22-rdf-syntax-ns|http://purl\.org/dc/|http://creativecommons\.org/ns|http://web\.resource\.org/cc/|http://www\.bohemiancoding\.com/sketch/|http://www\.serif\.com/)#';
    // Style test for <style> blocks and attribute values alike.
    // References inside the same file (a gradient fill such as
    // fill:url(#a)) are taken out first; any other url(, a CSS
    // escape (backslash), image-set or @import can pull a picture
    // or style from another site and is refused.
    $cssOk = function ($css) {
        $css = preg_replace('/url\s*\(\s*(["\']?)#[A-Za-z_][\w.:-]*\1\s*\)/i', 'none', (string)$css);
        return !preg_match('/@import|url\s*\(|expression\s*\(|javascript\s*:|behavior\s*:|image-set|\\\\/i', (string)$css);
    };
    $attrOk = function ($tag, $name, $value, $ns = null) use ($attrs, $cssOk, $editorNs) {
        // Editor-note attributes (inkscape:, sodipodi:, RDF and
        // friends) are inert in a browser; skip them. Everything
        // else goes through the normal list.
        if ($ns !== null && preg_match($editorNs, (string)$ns)) return true;
        $name = strtolower($name);
        if (strpos($name, 'xmlns:') === 0 || $name === 'xmlns') return true;
        // data- names (Illustrator's data-name) only with no colon
        // in them: data-x:href can be a real link.
        if (!isset($attrs[$name]) && !preg_match('/^data-[a-z0-9_.-]+$/D', $name)) return false;
        $value = trim((string)$value);
        if ($name === 'href' || $name === 'xlink:href') {
            $isFragment = strpos($value, '#') === 0;
            $isRaster = $tag === 'image'
                && preg_match('#^data:image/(png|jpeg|gif|webp);base64,[A-Za-z0-9+/=\s]+$#', $value);
            if (!$isFragment && !$isRaster) return false;
        } elseif (!$cssOk($value)) {
            // Every attribute except href, not only style: a fill,
            // clip-path or filter can carry url(...) too.
            return false;
        }
        return !preg_match('/javascript\s*:|data\s*:\s*text\/html/i', $value);
    };
    if (!class_exists('DOMDocument')) {
        // No DOM extension on this host: same allowlist, checked with
        // a strict tag/attribute tokenizer instead of an XML parser.
        $work = preg_replace('/<!--.*?-->/s', '', $svg);
        if ($work === null || strpos($work, '<!--') !== false) return false;
        if (preg_match_all('/<style\b[^>]*>(.*?)<\/style\s*>/is', $work, $styles)) {
            foreach ($styles[1] as $css) if (!$cssOk($css)) return false;
        }
        $tagPattern = '/<(\/?)([A-Za-z_][A-Za-z0-9_.:-]*)((?:\s+[A-Za-z_][A-Za-z0-9_.:-]*(?:\s*=\s*(?:"[^"]*"|\'[^\']*\'))?)*)\s*\/?>/';
        if (!preg_match_all($tagPattern, $work, $found, PREG_SET_ORDER)) return false;
        $rest = preg_replace($tagPattern, '', $work);
        if ($rest === null || strpos($rest, '<') !== false) return false;
        $first = true;
        foreach ($found as $match) {
            $local = strtolower(substr(strrchr(':' . $match[2], ':'), 1));
            if ($first && ($match[1] === '/' || $local !== 'svg')) return false;
            $first = false;
            if (!isset($tags[$local])) return false;
            if ($match[1] === '/') continue;
            if (preg_match_all('/([A-Za-z_][A-Za-z0-9_.:-]*)(?:\s*=\s*(?:"([^"]*)"|\'([^\']*)\'))?/', $match[3], $attrMatches, PREG_SET_ORDER)) {
                foreach ($attrMatches as $attr) {
                    $value = ($attr[2] ?? '') !== '' ? $attr[2] : ($attr[3] ?? '');
                    if (!$attrOk($local, $attr[1], html_entity_decode($value, ENT_QUOTES, 'UTF-8'))) return false;
                }
            }
        }
        return !$first;
    }
    $prev = libxml_use_internal_errors(true);
    $doc = new DOMDocument();
    $ok = $doc->loadXML($svg, LIBXML_NONET);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    if (!$ok || !$doc->documentElement) return false;
    if (strtolower($doc->documentElement->localName) !== 'svg') return false;
    $walk = function ($node) use (&$walk, $tags, $attrOk, $cssOk, $editorNs) {
        foreach ($node->childNodes as $child) {
            if ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_TEXT_NODE
                || $child->nodeType === XML_CDATA_SECTION_NODE) {
                continue;
            }
            if ($child->nodeType !== XML_ELEMENT_NODE) return false;
            // Editor-note elements (Inkscape, Sodipodi, Adobe, RDF,
            // Dublin Core, Creative Commons, Sketch, Serif) are
            // ignored by browsers, but a script inside one still
            // runs, so check everything inside them instead of
            // skipping them whole.
            if (preg_match($editorNs, (string)$child->namespaceURI)) {
                if (!$walk($child)) return false;
                continue;
            }
            if ($child->namespaceURI !== null && $child->namespaceURI !== 'http://www.w3.org/2000/svg') return false;
            $tag = strtolower($child->localName);
            if (!isset($tags[$tag])) return false;
            if ($tag === 'style' && !$cssOk($child->textContent)) return false;
            if ($child->attributes) {
                foreach ($child->attributes as $attr) {
                    if (!$attrOk($tag, $attr->nodeName, $attr->nodeValue, $attr->namespaceURI)) return false;
                }
            }
            if (!$walk($child)) return false;
        }
        return true;
    };
    $root = $doc->documentElement;
    if ($root->namespaceURI !== null && $root->namespaceURI !== 'http://www.w3.org/2000/svg') return false;
    if ($root->attributes) {
        foreach ($root->attributes as $attr) {
            if (!$attrOk('svg', $attr->nodeName, $attr->nodeValue, $attr->namespaceURI)) return false;
        }
    }
    return $walk($root);
}
/** Validate and store an uploaded logo. Returns [filename, error]. */
function zenx_logo_handle_upload($field = 'zenx_logo_upload', $prefix = 'zenx-logo-', $allowGif = false) {
    if (empty($_FILES[$field]) || !is_array($_FILES[$field])) return ['', 'Choose a logo file first.'];
    $f = $_FILES[$field];
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['', ($f['error'] ?? 0) === UPLOAD_ERR_NO_FILE ? 'Choose a logo file first.' : 'The logo upload failed (error ' . (int)$f['error'] . '). Try a smaller file.'];
    }
    if (!is_uploaded_file($f['tmp_name'] ?? '')) return ['', 'The logo upload could not be verified.'];
    $size = (int)($f['size'] ?? 0);
    if ($size <= 0 || $size > 2 * 1024 * 1024) return ['', 'Logo must be 2 MB or smaller.'];
    $ext = strtolower(pathinfo((string)($f['name'] ?? ''), PATHINFO_EXTENSION));
    if ($ext === 'jpeg') $ext = 'jpg';
    $allowedExt = $allowGif ? ['png', 'jpg', 'gif', 'svg', 'webp'] : ['png', 'jpg', 'svg', 'webp'];
    if (!in_array($ext, $allowedExt, true)) return ['', 'Image must be a PNG, JPG, ' . ($allowGif ? 'GIF, ' : '') . 'SVG, or WebP file.'];
    $mime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) { $mime = (string)finfo_file($finfo, $f['tmp_name']); }
    }
    if ($ext === 'svg') {
        $svg = (string)@file_get_contents($f['tmp_name']);
        if (!in_array($mime, ['image/svg+xml', 'text/xml', 'application/xml', 'text/plain'], true)
            || !zenx_svg_is_clean($svg)) {
            return ['', 'That SVG was rejected. Use a clean SVG logo with no scripts or embedded HTML.'];
        }
    } else {
        $info = @getimagesize($f['tmp_name']);
        $expected = ['png' => IMAGETYPE_PNG, 'jpg' => IMAGETYPE_JPEG, 'gif' => IMAGETYPE_GIF, 'webp' => defined('IMAGETYPE_WEBP') ? IMAGETYPE_WEBP : -1];
        $expectedMime = ['png' => 'image/png', 'jpg' => 'image/jpeg', 'gif' => 'image/gif', 'webp' => 'image/webp'];
        if (!$info || (int)$info[2] !== $expected[$ext] || ($mime !== '' && $mime !== $expectedMime[$ext])) {
            return ['', 'That file does not match its ' . strtoupper($ext) . ' extension. Upload a real PNG, JPG, or WebP image.'];
        }
    }
    [$w, $h] = zenx_logo_dimensions($f['tmp_name'], $ext);
    if ($w > 0 && ($w < 50 || $w > 4000)) return ['', 'Logo width must be between 50 and 4000 pixels (this file is ' . $w . ' px wide).'];
    if ($h > 0 && ($h < 20 || $h > 4000)) return ['', 'Logo height must be between 20 and 4000 pixels (this file is ' . $h . ' px tall).'];
    $dir = zenx_logo_dir();
    if (!is_dir($dir) || !is_writable($dir)) return ['', 'The template images folder is not writable, so the logo could not be saved.'];
    try { $rand = bin2hex(random_bytes(4)); } catch (Exception $e) { $rand = substr(md5(uniqid('', true)), 0, 8); }
    $filename = $prefix . date('Ymd-His') . '-' . $rand . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $dir . $filename)) return ['', 'The logo could not be saved. Please try again.'];
    @chmod($dir . $filename, 0644);
    return [$filename, ''];
}
function zenx_logo_delete($file) {
    $file = basename((string)$file);
    if (($file !== '' && preg_match('/^zenx-(logo|mega-banner|loader|home-slide)-[A-Za-z0-9_-]+\.(png|jpe?g|gif|svg|webp)$/i', $file)) || preg_match('/^zenx-favicon-[A-Za-z0-9_-]+\.(ico|png|svg)$/i', $file)) {
        @unlink(zenx_logo_dir() . $file);
    }
}
function zenx_favicon_current_file() {
    $file = basename((string)zenx_current('ZENX_TPL_FAVICON_FILE', ''));
    return preg_match('/^zenx-favicon-[A-Za-z0-9_-]+\.(ico|png|svg)$/i', $file) ? $file : '';
}
/** Sizes contained in an ICO file, e.g. ['16x16','32x32']; [] if invalid. */
function zenx_favicon_ico_sizes($path) {
    $data = (string)@file_get_contents($path, false, null, 0, 65536);
    if (strlen($data) < 6) return [];
    $head = unpack('vreserved/vtype/vcount', substr($data, 0, 6));
    if (!$head || $head['reserved'] !== 0 || !in_array($head['type'], [1, 2], true)
        || $head['count'] < 1 || $head['count'] > 64 || strlen($data) < 6 + ($head['count'] * 16)) return [];
    $sizes = [];
    for ($i = 0; $i < $head['count']; $i++) {
        $entry = unpack('Cwidth/Cheight/Ccolors/Creserved/vplanes/vbits/Vbytes/Voffset', substr($data, 6 + ($i * 16), 16));
        if (!$entry || $entry['reserved'] !== 0 || $entry['bytes'] <= 0) return [];
        $w = $entry['width'] === 0 ? 256 : $entry['width'];
        $h = $entry['height'] === 0 ? 256 : $entry['height'];
        $sizes[] = $w . 'x' . $h;
    }
    return array_values(array_unique($sizes));
}
function zenx_favicon_dimensions($path, $ext) {
    if ($ext === 'ico') {
        $sizes = zenx_favicon_ico_sizes($path);
        if (!$sizes) return [0, 0];
        [$w, $h] = array_map('intval', explode('x', $sizes[0]));
        return [$w, $h];
    }
    return zenx_logo_dimensions($path, $ext);
}
/** Validate and store an uploaded favicon. Returns [filename, error]. */
function zenx_favicon_handle_upload() {
    $field = 'zenx_favicon_upload';
    if (empty($_FILES[$field]) || !is_array($_FILES[$field])) return ['', 'Choose a favicon file first.'];
    $f = $_FILES[$field];
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['', ($f['error'] ?? 0) === UPLOAD_ERR_NO_FILE ? 'Choose a favicon file first.' : 'The favicon upload failed (error ' . (int)$f['error'] . '). Try a smaller file.'];
    }
    if (!is_uploaded_file($f['tmp_name'] ?? '')) return ['', 'The favicon upload could not be verified.'];
    $size = (int)($f['size'] ?? 0);
    if ($size <= 0 || $size > 1024 * 1024) return ['', 'Favicon must be 1 MB or smaller.'];
    $ext = strtolower(pathinfo((string)($f['name'] ?? ''), PATHINFO_EXTENSION));
    if (!in_array($ext, ['ico', 'png', 'svg'], true)) return ['', 'Favicon must be an ICO, PNG, or SVG file.'];
    $mime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) { $mime = (string)finfo_file($finfo, $f['tmp_name']); }
    }
    if ($ext === 'ico') {
        if (!zenx_favicon_ico_sizes($f['tmp_name'])
            || !in_array($mime, ['image/x-icon', 'image/vnd.microsoft.icon', 'image/ico', 'application/octet-stream', ''], true)) {
            return ['', 'That file is not a valid ICO favicon.'];
        }
    } elseif ($ext === 'png') {
        $info = @getimagesize($f['tmp_name']);
        if (!$info || (int)$info[2] !== IMAGETYPE_PNG || ($mime !== '' && $mime !== 'image/png')) {
            return ['', 'That file does not match its PNG extension. Upload a real PNG image.'];
        }
        [$w, $h] = [(int)$info[0], (int)$info[1]];
        if ($w !== $h || $w < 16 || $w > 512) {
            return ['', 'PNG favicon must be square, between 16x16 and 512x512 pixels (this file is ' . $w . 'x' . $h . '). 512x512 works best.'];
        }
    } else {
        $svg = (string)@file_get_contents($f['tmp_name']);
        if (!in_array($mime, ['image/svg+xml', 'text/xml', 'application/xml', 'text/plain'], true)
            || !zenx_svg_is_clean($svg)) {
            return ['', 'That SVG was rejected. Use a clean SVG favicon with no scripts or embedded HTML.'];
        }
        [$w, $h] = zenx_logo_dimensions($f['tmp_name'], 'svg');
        if ($w > 0 && $h > 0 && $w !== $h) return ['', 'SVG favicon should be square (this file is ' . $w . 'x' . $h . ').'];
    }
    $dir = zenx_logo_dir();
    if (!is_dir($dir) || !is_writable($dir)) return ['', 'The template images folder is not writable, so the favicon could not be saved.'];
    try { $rand = bin2hex(random_bytes(4)); } catch (Exception $e) { $rand = substr(md5(uniqid('', true)), 0, 8); }
    $filename = 'zenx-favicon-' . date('Ymd-His') . '-' . $rand . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $dir . $filename)) return ['', 'The favicon could not be saved. Please try again.'];
    @chmod($dir . $filename, 0644);
    return [$filename, ''];
}
function zenx_mega_banner_current_file() {
    $file = basename((string)zenx_current('ZENX_TPL_MEGA_BANNER_IMAGE', ''));
    return preg_match('/^zenx-mega-banner-[A-Za-z0-9_-]+\.(png|jpe?g|svg|webp)$/i', $file) ? $file : '';
}
function zenx_page_loader_current_file() {
    $file = basename((string)zenx_current('ZENX_TPL_PAGE_LOADER_IMAGE', ''));
    return preg_match('/^zenx-loader-[A-Za-z0-9_-]+\.(png|jpe?g|gif|svg|webp)$/i', $file) ? $file : '';
}
/** Homepage hero slides for the admin editor (defaults until saved). */
function zenx_home_hero_current_slides(): array {
    $slides = json_decode((string)zenx_current('ZENX_TPL_HOME_HERO_SLIDES', ''), true);
    if (!is_array($slides) || !$slides) $slides = zenx_tpl_home_hero_default_slides();
    $clean = [];
    foreach (array_slice($slides, 0, 8) as $i => $slide) {
        if (!is_array($slide)) continue;
        $clean[] = [
            'enabled' => !empty($slide['enabled']) ? 1 : 0,
            'sort' => max(1, min(999, (int)($slide['sort'] ?? (($i + 1) * 10)))),
            'headline' => zenx_admin_decode_entities($slide['headline'] ?? ''),
            'text' => zenx_admin_decode_entities($slide['text'] ?? ''),
            'button' => zenx_admin_decode_entities($slide['button'] ?? ''),
            'link' => zenx_admin_decode_entities($slide['link'] ?? ''),
            'image' => (string)($slide['image'] ?? ''),
            'alt' => zenx_admin_decode_entities($slide['alt'] ?? ''),
            '_index' => $i,
        ];
    }
    usort($clean, function ($a, $b) {
        return ($a['sort'] <=> $b['sort']) ?: ($a['_index'] <=> $b['_index']);
    });
    foreach ($clean as &$slide) unset($slide['_index']);
    return $clean ?: zenx_tpl_home_hero_default_slides();
}
/** Admin preview URL for a slide image (category picture or upload). */
function zenx_home_hero_slide_image_url($image): string {
    global $db;
    $image = trim((string)$image);
    if (preg_match('/^category:(\d+)$/', $image, $m)) {
        $r = $db->Execute("SELECT categories_image FROM " . TABLE_CATEGORIES
            . " WHERE categories_id = " . (int)$m[1] . " LIMIT 1");
        if (!$r->EOF && !empty($r->fields['categories_image'])
            && is_file(DIR_FS_CATALOG . DIR_WS_IMAGES . $r->fields['categories_image'])) {
            return rtrim(HTTP_SERVER, '/') . DIR_WS_CATALOG . DIR_WS_IMAGES . $r->fields['categories_image'];
        }
        return '';
    }
    $file = basename($image);
    if (preg_match('/^zenx-home-slide-[A-Za-z0-9_-]+\.(png|jpe?g|svg|webp)$/i', $file)
        && is_file(zenx_logo_dir() . $file)) {
        return zenx_logo_url($file);
    }
    return '';
}
/** Uploaded slide image filenames in a slides array. */
function zenx_home_hero_uploaded_images(array $slides): array {
    $files = [];
    foreach ($slides as $slide) {
        $file = basename((string)($slide['image'] ?? ''));
        if (preg_match('/^zenx-home-slide-[A-Za-z0-9_-]+\.(png|jpe?g|svg|webp)$/i', $file)) {
            $files[] = $file;
        }
    }
    return array_values(array_unique($files));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['securityToken']) || !is_string($_POST['securityToken']) || !hash_equals((string)($_SESSION['securityToken'] ?? ''), (string)$_POST['securityToken'])) {
        $messageStack->add_session('Security token mismatch — settings were not saved. Please try again.', 'error');
        zen_redirect(zen_href_link(FILENAME_ZENX_TEMPLATE_SETTINGS, 'tab=' . $activeTab));
    }
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : 'save';
    // A packed group that arrived filled but unreadable stops the
    // whole save here, before any upload or picture delete, so the
    // stored slides/banners and their pictures are kept as they
    // are instead of being saved as empty.
    if ($action !== 'reset') {
        foreach (['zenx_home_slides_json' => 'Homepage slides',
                  'zenx_mega_banner_override_json' => 'Category banners',
                  'zenx_nav_visible_json' => 'Main menu categories',
                  'zenx_catalog_categories_json' => 'Catalog download categories'] as $packedField => $packedLabel) {
            if (zenx_packed_json_unreadable($packedField)) {
                $messageStack->add_session($packedLabel . ' could not be read, so nothing was saved and your stored settings and pictures were kept. Please reload this page and try again.', 'error');
                zen_redirect(zen_href_link(FILENAME_ZENX_TEMPLATE_SETTINGS, 'tab=' . $activeTab));
            }
        }
    }
    $errors = [];
    $values = [];
    $oldLogoFile = zenx_logo_current_file();
    $newLogoFile = null;
    if ($action === 'upload_logo') {
        [$uploadedLogo, $uploadError] = zenx_logo_handle_upload();
        if ($uploadError !== '') $errors[] = $uploadError; else $newLogoFile = $uploadedLogo;
    }
    $oldFaviconFile = zenx_favicon_current_file();
    $newFaviconFile = null;
    if ($action === 'upload_favicon') {
        [$uploadedFavicon, $faviconError] = zenx_favicon_handle_upload();
        if ($faviconError !== '') $errors[] = $faviconError; else $newFaviconFile = $uploadedFavicon;
    }
    $oldBannerFile = zenx_mega_banner_current_file();
    $newBannerFile = null;
    if ($action !== 'reset' && !empty($_FILES['zenx_mega_banner_upload']['name'])) {
        [$uploadedBanner, $bannerError] = zenx_logo_handle_upload('zenx_mega_banner_upload', 'zenx-mega-banner-');
        if ($bannerError !== '') $errors[] = 'Mega menu banner image: ' . $bannerError; else $newBannerFile = $uploadedBanner;
    }
    $oldLoaderFile = zenx_page_loader_current_file();
    $newLoaderFile = null;
    if ($action !== 'reset' && !empty($_FILES['zenx_page_loader_upload']['name'])) {
        [$uploadedLoader, $loaderError] = zenx_logo_handle_upload('zenx_page_loader_upload', 'zenx-loader-', true);
        if ($loaderError !== '') $errors[] = 'Page loader custom image: ' . $loaderError; else $newLoaderFile = $uploadedLoader;
    }
    if ($action === 'reset') {
        $resetOverrides = json_decode((string)zenx_current('ZENX_TPL_MEGA_BANNER_OVERRIDES', ''), true);
        if (is_array($resetOverrides)) {
            foreach ($resetOverrides as $resetOv) {
                if (!empty($resetOv['image'])) zenx_logo_delete($resetOv['image']);
            }
        }
    }
    $oldHomeSlideImages = zenx_home_hero_uploaded_images(zenx_home_hero_current_slides());
    $homeSlideUploads = [];
    if ($action === 'reset') {
        foreach ($oldHomeSlideImages as $oldSlideImage) zenx_logo_delete($oldSlideImage);
    } else {
        for ($slideIndex = 0; $slideIndex < 8; $slideIndex++) {
            $field = 'zenx_home_slide_upload_' . $slideIndex;
            if (!empty($_FILES[$field]['name'])) {
                [$uploadedSlide, $slideError] = zenx_logo_handle_upload($field, 'zenx-home-slide-');
                if ($slideError !== '') $errors[] = 'Homepage slide ' . ($slideIndex + 1) . ' image: ' . $slideError;
                else $homeSlideUploads[$slideIndex] = $uploadedSlide;
            }
        }
    }
    $bannerOverrideUploads = [];
    if ($action !== 'reset') {
        foreach (zenx_tpl_nav_items() as [$navLabel, $navId]) {
            $field = 'zenx_mega_banner_upload_' . $navId;
            if (!empty($_FILES[$field]['name'])) {
                [$uploadedOv, $ovError] = zenx_logo_handle_upload($field, 'zenx-mega-banner-');
                if ($ovError !== '') $errors[] = 'Mega menu banner image for ' . $navLabel . ': ' . $ovError;
                else $bannerOverrideUploads[(string)$navId] = $uploadedOv;
            }
        }
    }
    foreach ($defs as $key => [$title, $default, $type]) {
        if ($action === 'reset') {
            // Reset keeps secrets unless explicitly cleared below.
            $values[$key] = ($type === 'secret' || $type === 'ga4id') ? zenx_current($key, '') : $default;
            continue;
        }
        // Missing field (older cached form / partial save) keeps current
        // value. Toggles render a *_present marker, so an unchecked box
        // (marker present, value absent) still saves 0, while a form that
        // never contained the toggle cannot silently turn it off.
        $raw = $_POST[$key] ?? (($type === 'toggle' && isset($_POST[$key . '_present']))
            ? '0' : zenx_current($key, $default));
        $raw = is_string($raw) ? trim($raw) : '';
        switch ($type) {
            case 'toggle':
                $values[$key] = ($raw === '1') ? '1' : '0';
                break;
            case 'color':
                if (!preg_match('/^#[0-9a-fA-F]{6}$/', $raw)) { $errors[] = $title . ' must be a hex color like #1f6fb2.'; $raw = $default; }
                $values[$key] = strtolower($raw);
                break;
            case 'logofile':
                $values[$key] = $newLogoFile !== null ? $newLogoFile
                    : (($action === 'remove_logo' || $action === 'reset') ? '' : $oldLogoFile);
                break;
            case 'faviconfile':
                $values[$key] = $newFaviconFile !== null ? $newFaviconFile
                    : (($action === 'remove_favicon' || $action === 'reset') ? '' : $oldFaviconFile);
                break;
            case 'int':
                $n = (int)$raw;
                $ranges = ['ZENX_TPL_MAP_HEIGHT' => [150, 900], 'ZENX_TPL_LOGO_WIDTH' => [50, 800],
                    'ZENX_TPL_LOGO_HEIGHT' => [0, 400], 'ZENX_TPL_FONT_SIZE_BASE' => [12, 22],
                    'ZENX_TPL_CALCULATOR_WASTE' => [0, 50], 'ZENX_TPL_COVERAGE_OVERAGE' => [0, 25],
                    'ZENX_TPL_MEGA_MENU_COLUMNS' => [2, 5],
                    'ZENX_TPL_BRANDS_COLUMNS' => [2, 6],
                    'ZENX_TPL_HOME_BRANDS_SPEED' => [5, 120],
                    'ZENX_TPL_HOME_BRANDS_LIMIT' => [4, 200],
                    'ZENX_TPL_GREVIEWS_MIN_RATING' => [1, 5],
                    'ZENX_TPL_GREVIEWS_LIMIT' => [1, 20],
                    'ZENX_TPL_GREVIEWS_SPEED' => [5, 120],
                    'ZENX_TPL_GREVIEWS_DELIVERY_DAYS' => [0, 60],
                    'ZENX_TPL_PAGE_LOADER_TIMEOUT' => [1, 10],
                    'ZENX_TPL_HOME_HERO_INTERVAL' => [3, 15],
                    'ZENX_TPL_NEWSLETTER_POPUP_DELAY' => [0, 120],
                    'ZENX_TPL_NEWSLETTER_POPUP_CLOSE_DAYS' => [1, 365],
                    'ZENX_TPL_BACK_TO_TOP_THRESHOLD' => [100, 3000],
                    'ZENX_TPL_RECENTLY_VIEWED_LIMIT' => [2, 12], 'ZENX_TPL_RECENTLY_VIEWED_DAYS' => [1, 365],
                    'ZENX_TPL_COOKIE_NOTICE_DAYS' => [1, 730], 'ZENX_TPL_UNDERLAYMENT_ROLL_SQFT' => [1, 10000],
                    'ZENX_TPL_COUNTDOWN_WINDOW_DAYS' => [1, 365], 'ZENX_TPL_PRODUCT_COUNTDOWN_WINDOW_DAYS' => [1, 365],
                    'ZENX_TPL_HOME_BESTSELLERS_LIMIT' => [4, 24],
                    'ZENX_TPL_SEARCH_PLACEHOLDER_SPEED' => [30, 300],
                    'ZENX_TPL_SEARCH_SUGGESTIONS_MIN_CHARS' => [1, 10],
                    'ZENX_TPL_SEARCH_SUGGESTIONS_MAX_RESULTS' => [1, 20],
                    'ZENX_TPL_CAROUSEL_INTERVAL' => [3, 15],
                    'ZENX_TPL_BREADCRUMB_SIZE' => [11, 20]];
                // No font-size fallback: an int setting without an explicit
                // range above accepts any non-negative value instead of
                // wrongly inheriting the 12-22 base-font-size range.
                [$min, $max] = $ranges[$key] ?? [0, PHP_INT_MAX];
                if ($n < $min || $n > $max) { $errors[] = $title . " must be between $min and $max."; $n = (int)$default; }
                $values[$key] = (string)$n;
                break;
            case 'layout':
                $values[$key] = ($raw === 'boxed') ? 'boxed' : 'wide';
                break;
            case 'headerstyle':
            case 'homelayout':
            case 'footerstyle':
            case 'categorytilestyle':
            case 'categorylabelstyle':
            case 'productbadgestyle':
            case 'listingstyle':
            case 'breadcrumbstyle':
                $styleChoices = zenx_tpl_style_choices()[$type] ?? [];
                $values[$key] = isset($styleChoices[$raw]) ? $raw : array_key_first($styleChoices);
                break;
            case 'breadcrumbseparator':
                $values[$key] = in_array($raw, ['auto', 'chevron', 'slash', 'arrow', 'dot', 'pipe', 'none'], true) ? $raw : 'auto';
                break;
            case 'pageloader':
                $values[$key] = in_array($raw, ['off', 'default', 'custom'], true) ? $raw : 'default';
                break;
            case 'loaderfile':
                $values[$key] = $newLoaderFile !== null ? $newLoaderFile
                    : (!empty($_POST['zenx_page_loader_remove']) || $action === 'reset' ? '' : $oldLoaderFile);
                break;
            case 'calculator':
                $values[$key] = in_array($raw, ['auto', 'flooring', 'none'], true) ? $raw : 'auto';
                break;
            case 'producttabs':
                $values[$key] = in_array($raw, ['bottom', 'accordion', 'vertical'], true) ? $raw : 'bottom';
                break;
            case 'prevnextposition':
                $values[$key] = in_array($raw, ['top', 'bottom', 'both'], true) ? $raw : 'both';
                break;
            case 'thumbposition':
                $values[$key] = in_array($raw, ['bottom', 'left', 'right'], true) ? $raw : 'bottom';
                break;
            case 'imagestyle':
                $values[$key] = in_array($raw, ['zen-default', 'lightbox', 'slider-lightbox',
                    'slider-zoom-lightbox', 'elevate-vertical', 'elevate-horizontal'], true)
                    ? $raw : 'slider-zoom-lightbox';
                break;
            case 'megastyle':
                $values[$key] = in_array($raw, ['full', 'dropdown', 'vertical', 'simple'], true) ? $raw : 'full';
                break;
            case 'megabannerpos':
                $values[$key] = in_array($raw, ['off', 'side', 'bottom'], true) ? $raw : 'off';
                break;
            case 'brandssource':
                $values[$key] = in_array($raw, ['featured', 'all'], true) ? $raw : 'featured';
                break;
            case 'brandssort':
                $values[$key] = in_array($raw, ['featured', 'name', 'products'], true) ? $raw : 'featured';
                break;
            case 'badgeposition':
                $values[$key] = in_array($raw, ['bottom-left', 'bottom-right'], true) ? $raw : 'bottom-left';
                break;
            case 'roomvoposition':
                $values[$key] = in_array($raw, ['middle-left', 'middle-right', 'bottom-left', 'bottom-right'], true) ? $raw : 'middle-left';
                break;
            case 'utilityposition':
                $values[$key] = in_array($raw, ['below-banner', 'above-banner', 'below-nav'], true) ? $raw : 'below-banner';
                break;
            case 'heromode':
                $values[$key] = ($raw === 'slideshow') ? 'slideshow' : 'static';
                break;
            case 'greviewsstyle':
                $values[$key] = in_array($raw, ['scroller', 'grid', 'list', 'cards', 'badge', 'carousel'], true) ? $raw : 'scroller';
                break;
            case 'sectionlayout':
                $values[$key] = ($raw === 'carousel') ? 'carousel' : 'grid';
                break;
            case 'testimoniallayout':
                $values[$key] = ($raw === 'grid') ? 'grid' : 'slider';
                break;
            case 'testimonials':
                $lines = [];
                foreach (preg_split('/\r\n|\r|\n/', zenx_admin_decode_entities($raw)) as $line) {
                    $line = trim(zenx_strip_tags($line));
                    if ($line !== '') $lines[] = mb_substr($line, 0, 600);
                    if (count($lines) >= 24) break;
                }
                $values[$key] = implode("\n", $lines);
                break;
            case 'heroslides':
                if (!isset($_POST['zenx_home_slides_present'])) {
                    // Partial save: keep slides, but still normalize any
                    // legacy entity encoding inside the stored JSON.
                    $keptSlides = json_decode((string)zenx_current($key, $default), true);
                    if (is_array($keptSlides)) {
                        foreach ($keptSlides as &$keptSlide) {
                            if (!is_array($keptSlide)) continue;
                            foreach (['headline', 'text', 'button', 'link', 'alt'] as $textField) {
                                if (isset($keptSlide[$textField])) {
                                    $keptSlide[$textField] = zenx_admin_decode_entities($keptSlide[$textField]);
                                }
                            }
                        }
                        unset($keptSlide);
                        $values[$key] = zenx_json($keptSlides, zenx_current($key, $default));
                    } else {
                        $values[$key] = zenx_current($key, $default);
                    }
                    break;
                }
                $postedSlides = zenx_packed_rows('zenx_home_slides_json', $_POST['zenx_home_slides'] ?? []);
                $cleanSlides = [];
                for ($slideIndex = 0; $slideIndex < 8; $slideIndex++) {
                    $row = is_array($postedSlides[$slideIndex] ?? null) ? $postedSlides[$slideIndex] : [];
                    $image = isset($homeSlideUploads[$slideIndex]) ? $homeSlideUploads[$slideIndex]
                        : (!empty($row['remove_image']) ? '' : trim(zenx_admin_decode_entities($row['image'] ?? '')));
                    if (!preg_match('/^(?:category:\d+|zenx-home-slide-[A-Za-z0-9_-]+\.(?:png|jpe?g|svg|webp))$/i', $image)) {
                        $image = '';
                    }
                    $link = mb_substr(trim(zenx_admin_decode_entities($row['link'] ?? '')), 0, 500);
                    if ($link !== '' && !preg_match('~^(?:https?://|/|\#|tel:|mailto:)~i', $link)) $link = '';
                    $entry = [
                        'enabled' => !empty($row['enabled']) ? 1 : 0,
                        'sort' => max(1, min(999, (int)($row['sort'] ?? (($slideIndex + 1) * 10)))),
                        'headline' => mb_substr(zenx_strip_tags(trim(zenx_admin_decode_entities($row['headline'] ?? ''))), 0, 160),
                        'text' => mb_substr(zenx_strip_tags(trim(zenx_admin_decode_entities($row['text'] ?? ''))), 0, 500),
                        'button' => mb_substr(zenx_strip_tags(trim(zenx_admin_decode_entities($row['button'] ?? ''))), 0, 60),
                        'link' => $link,
                        'image' => $image,
                        'alt' => mb_substr(zenx_strip_tags(trim(zenx_admin_decode_entities($row['alt'] ?? ''))), 0, 160),
                        '_index' => $slideIndex,
                    ];
                    if ($entry['headline'] !== '' || $entry['text'] !== '' || $entry['image'] !== ''
                        || $entry['button'] !== '' || $entry['link'] !== '') {
                        $cleanSlides[] = $entry;
                    }
                }
                usort($cleanSlides, function ($a, $b) {
                    return ($a['sort'] <=> $b['sort']) ?: ($a['_index'] <=> $b['_index']);
                });
                foreach ($cleanSlides as &$cleanSlide) unset($cleanSlide['_index']);
                unset($cleanSlide);
                // Clearing every row restores the default slides.
                $values[$key] = $cleanSlides ? zenx_json($cleanSlides, zenx_current($key, $default)) : '';
                break;
            case 'textarea':
                $values[$key] = mb_substr(zenx_strip_tags(zenx_admin_decode_entities($raw)), 0, 1000);
                break;
            case 'bannerfile':
                $values[$key] = $newBannerFile !== null ? $newBannerFile
                    : (!empty($_POST['zenx_mega_banner_remove']) || $action === 'reset' ? '' : $oldBannerFile);
                break;
            case 'catalogcategories':
                if (!isset($_POST['zenx_catalog_categories_present'])) {
                    $values[$key] = zenx_current($key, $default);
                    break;
                }
                $picked = zenx_packed_list('zenx_catalog_categories_json', $_POST['zenx_catalog_categories'] ?? []);
                $allowed = [];
                foreach (zenx_tpl_nav_items() as [$navLabel, $navId, $navStatus]) {
                    if ((int)$navId > 0) $allowed[] = (int)$navId;
                }
                $picked = array_values(array_intersect($allowed, $picked));
                if (!$picked) {
                    // A store that never picked any can still save its other settings.
                    if (trim((string)zenx_current($key, $default)) !== '') {
                        $errors[] = 'Pick at least one catalog download category.';
                    }
                    $values[$key] = zenx_current($key, $default);
                } else {
                    $values[$key] = implode(',', $picked);
                }
                break;
            case 'catalogchunk':
                $values[$key] = in_array($raw, ['100', '250', '500'], true) ? $raw : '250';
                break;
            case 'cataloggenerated':
                $values[$key] = ($action === 'refresh_catalog') ? date('Y-m-d')
                    : (preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw) ? $raw : zenx_current($key, $default));
                break;
            case 'navcategories':
                if (!isset($_POST['zenx_nav_visible_present'])) {
                    $values[$key] = zenx_current($key, $default);
                    break;
                }
                $visible = zenx_packed_list('zenx_nav_visible_json', $_POST['zenx_nav_visible'] ?? []);
                $allIds = array_map(function ($i) { return (int)$i[1]; }, zenx_tpl_nav_items());
                $visible = array_values(array_intersect($allIds, $visible));
                if (!$visible) {
                    $errors[] = 'At least one main menu category must stay visible.';
                    $values[$key] = zenx_current($key, $default);
                } else {
                    $values[$key] = implode(',', array_values(array_diff($allIds, $visible)));
                }
                break;
            case 'megabanneroverrides':
                if ($action === 'reset') { $values[$key] = ''; break; }
                if (!isset($_POST['zenx_mega_banner_overrides_present'])) {
                    $keptOverrides = json_decode((string)zenx_current($key, $default), true);
                    if (is_array($keptOverrides)) {
                        foreach ($keptOverrides as &$keptOverride) {
                            if (!is_array($keptOverride)) continue;
                            foreach (['title', 'text', 'link'] as $textField) {
                                if (isset($keptOverride[$textField])) {
                                    $keptOverride[$textField] = zenx_admin_decode_entities($keptOverride[$textField]);
                                }
                            }
                        }
                        unset($keptOverride);
                        $values[$key] = $keptOverrides ? zenx_json($keptOverrides, zenx_current($key, $default)) : '';
                    } else {
                        $values[$key] = zenx_current($key, $default);
                    }
                    break;
                }
                $existing = json_decode((string)zenx_current($key, ''), true);
                if (!is_array($existing)) $existing = [];
                $posted = zenx_packed_rows('zenx_mega_banner_override_json', $_POST['zenx_mega_banner_override'] ?? []);
                $clean = [];
                foreach (zenx_tpl_nav_items() as [$navLabel, $navId]) {
                    $id = (string)$navId;
                    $row = is_array($posted[$id] ?? null) ? $posted[$id] : [];
                    $posRaw = $row['position'] ?? 'inherit';
                    $pos = in_array($posRaw, ['inherit', 'off', 'side', 'bottom'], true) ? $posRaw : 'inherit';
                    $prodModeRaw = $row['products'] ?? 'none';
                    $prodMode = in_array($prodModeRaw, ['none','featured','bestsellers','specials','custom'], true) ? $prodModeRaw : 'none';
                    $entry = ['position' => $pos,
                        'products' => $prodMode,
                        'products_count' => max(2, min(4, (int)($row['products_count'] ?? 3))),
                        'products_title' => mb_substr(zenx_strip_tags(trim(zenx_admin_decode_entities($row['products_title'] ?? ''))), 0, 100),
                        'products_models' => mb_substr(trim(zenx_admin_decode_entities($row['products_models'] ?? '')), 0, 500),
                        'title' => mb_substr(zenx_strip_tags(trim(zenx_admin_decode_entities($row['title'] ?? ''))), 0, 200),
                        'text' => mb_substr(zenx_strip_tags(trim(zenx_admin_decode_entities($row['text'] ?? ''))), 0, 500),
                        'link' => mb_substr(trim(zenx_admin_decode_entities($row['link'] ?? '')), 0, 500),
                        'image' => isset($bannerOverrideUploads[$id]) ? $bannerOverrideUploads[$id]
                            : (!empty($row['remove_image']) ? '' : (string)($existing[$id]['image'] ?? ''))];
                    if ($entry['link'] !== '' && !preg_match('~^(?:https?://|/|\#)~i', $entry['link'])) $entry['link'] = '';
                    if (!preg_match('/^zenx-mega-banner-[A-Za-z0-9_-]+\.(png|jpe?g|svg|webp)$/i', $entry['image'])) $entry['image'] = '';
                    if ($pos !== 'inherit' || $entry['title'] !== '' || $entry['text'] !== ''
                        || $entry['link'] !== '' || $entry['image'] !== '' || $prodMode !== 'none') {
                        $clean[$id] = $entry;
                    }
                    $oldOvImage = (string)($existing[$id]['image'] ?? '');
                    if ($oldOvImage !== '' && $oldOvImage !== $entry['image']) zenx_logo_delete($oldOvImage);
                }
                $values[$key] = $clean ? zenx_json($clean, zenx_current($key, $default)) : '';
                break;
            case 'font':
                if (!isset($fonts[$raw])) { $errors[] = $title . ' is not an allowed font.'; $raw = 'system'; }
                $values[$key] = $raw;
                break;
            case 'ga4id':
                // Blank = keep existing; a typed value replaces it. Never echoed back.
                if ($raw === '') { $values[$key] = zenx_current($key, ''); break; }
                $ga4id = strtoupper($raw);
                if (!preg_match('/^G-[A-Z0-9]{4,20}$/', $ga4id)) {
                    $errors[] = $title . ' must look like G-XXXXXXXXXX (from GA4 Admin > Data streams). The saved ID was kept.';
                    $values[$key] = zenx_current($key, '');
                } else {
                    $values[$key] = $ga4id;
                }
                break;
            case 'secret':
                // Blank = keep existing; a typed value replaces it. Never echoed back.
                $values[$key] = ($raw === '') ? zenx_current($key, '') : mb_substr($raw, 0, 255);
                break;
            case 'mapurl':
                $raw = zenx_admin_decode_entities($raw);
                if ($raw === '') { $values[$key] = ''; break; }
                $clean = zenx_tpl_clean_map_url($raw);
                if ($clean === '') {
                    $errors[] = 'Google Map embed must be a https://www.google.com/maps/embed... or https://maps.google.com/maps?...&output=embed URL (or an iframe containing one). Nothing else is stored.';
                    $clean = zenx_current($key, $default);
                }
                $values[$key] = $clean;
                break;
            case 'phone':
                // Blank = fall back (call-us: Store phone, then the My
                // Store telephone). Invalid input keeps the saved value.
                $cleanPhone = zenx_tpl_clean_phone(zenx_admin_decode_entities($raw));
                if ($cleanPhone === null) {
                    $errors[] = $title . ' must be a phone number using digits and + ( ) - . spaces only (7-15 digits, no letters or extension), or blank. The saved value was kept.';
                    $values[$key] = zenx_current($key, $default);
                } else {
                    $values[$key] = $cleanPhone;
                }
                break;
            case 'money':
                if (!is_numeric($raw) || (float)$raw < 0 || (float)$raw > 1000000) {
                    $errors[] = $title . ' must be a number from 0 to 1000000. The saved value was kept.';
                    $values[$key] = zenx_current($key, $default);
                } else {
                    $values[$key] = (string)round((float)$raw, 2);
                }
                break;
            default: // text
                $values[$key] = mb_substr(zenx_strip_tags(zenx_admin_decode_entities($raw)), 0, 500);
        }
    }
    if (($values['ZENX_TPL_HOME_HERO_MODE'] ?? 'static') === 'slideshow') {
        $savedSlides = json_decode((string)($values['ZENX_TPL_HOME_HERO_SLIDES'] ?? ''), true);
        if (!is_array($savedSlides) || !$savedSlides) $savedSlides = zenx_tpl_home_hero_default_slides();
        $anyEnabledSlide = false;
        foreach ($savedSlides as $savedSlide) {
            if (!empty($savedSlide['enabled'])) { $anyEnabledSlide = true; break; }
        }
        if (!$anyEnabledSlide) {
            $values['ZENX_TPL_HOME_HERO_MODE'] = 'static';
            $errors[] = 'Homepage hero: every slide is hidden, so the homepage stays on the static banner. Tick Show on at least one slide to use the slideshow.';
        }
    }
    if ($action === 'reset' && !empty($_POST['clear_secrets'])) {
        $values['ZENX_TPL_RECAPTCHA_SECRET_KEY'] = '';
        $values['ZENX_TPL_MAPS_API_KEY'] = '';
        $values['ZENX_TPL_GA4_MEASUREMENT_ID'] = '';
    }
    // reCAPTCHA test button: verify keys pair against Google with a dummy token.
    // A well-formed secret returns success=false with invalid-input-response;
    // a bad secret returns invalid-input-secret. Secret is never displayed.
    if ($action === 'test_recaptcha') {
        $secret = $values['ZENX_TPL_RECAPTCHA_SECRET_KEY'] ?? '';
        if ($secret === '') {
            $messageStack->add_session('reCAPTCHA test: no secret key saved yet — paste your site key and secret key, save, then test.', 'warning');
        } else {
            $testToken = is_string($_POST['g-recaptcha-response'] ?? null) ? $_POST['g-recaptcha-response'] : '';
            if ($testToken === '') {
                $messageStack->add_session('reCAPTCHA test: tick the "I\'m not a robot" box in the Google reCAPTCHA section below, then click Test again. (Google will not validate a secret key without a real widget token.) Settings were saved.', 'warning');
                $testToken = null;
            }
            $ch = $testToken === null ? false : curl_init('https://www.google.com/recaptcha/api/siteverify');
            if ($ch) curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8,
                CURLOPT_POSTFIELDS => http_build_query(['secret' => $secret, 'response' => $testToken])]);
            $resp = $ch ? curl_exec($ch) : false;
            $http = $ch ? curl_getinfo($ch, CURLINFO_RESPONSE_CODE) : 0;
            $data = json_decode((string)$resp, true);
            $codes = $data['error-codes'] ?? [];
            if ($testToken === null) {
                // warning already added above
            } elseif ($http === 200 && !empty($data['success'])) {
                $messageStack->add_session('reCAPTCHA test passed: Google verified the widget token with your secret key. Your keys work.', 'success');
            } elseif (in_array('invalid-input-secret', $codes, true)) {
                $messageStack->add_session('reCAPTCHA test failed: Google says the secret key is invalid. Re-copy it from the reCAPTCHA admin console.', 'error');
            } else {
                $messageStack->add_session('reCAPTCHA test was inconclusive (Google could not be reached or returned an unexpected reply). Settings were still saved.', 'warning');
            }
        }
    }
    foreach ($values as $key => $value) {
        // Dual-write: keep any pre-rename legacy JNS_TPL_ row in sync so
        // the template/other companions reading it see the same value.
        if (strpos((string)$key, 'ZENX_') === 0) {
            $legacyKey = 'JNS_' . substr((string)$key, 5);
            $db->Execute("UPDATE " . TABLE_CONFIGURATION . " SET configuration_value = '"
                . zen_db_input($value) . "', last_modified = NOW() WHERE configuration_key = '"
                . zen_db_input($legacyKey) . "'");
        }
        $db->Execute("UPDATE " . TABLE_CONFIGURATION . " SET configuration_value = '" . zen_db_input($value) . "',
            last_modified = NOW() WHERE configuration_key = '" . zen_db_input($key) . "'");
        if ($db->AffectedRows() === 0) {
            $check = $db->Execute("SELECT configuration_id FROM " . TABLE_CONFIGURATION . " WHERE configuration_key = '" . zen_db_input($key) . "'");
            if ($check->EOF) {
                [$title, $default] = $defs[$key];
                $db->Execute("INSERT INTO " . TABLE_CONFIGURATION . "
                    (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added)
                    VALUES ('" . zen_db_input($title) . "', '" . zen_db_input($key) . "', '" . zen_db_input($value) . "',
                    'Managed on Tools > zenX Template Settings.', " . zenx_tpl_config_group_id(true) . ", 10, NOW())");
            }
        }
    }
    if (($newLogoFile !== null || $action === 'remove_logo' || $action === 'reset') && $oldLogoFile !== '' && $oldLogoFile !== $newLogoFile) {
        zenx_logo_delete($oldLogoFile);
    }
    if (($newFaviconFile !== null || $action === 'remove_favicon' || $action === 'reset') && $oldFaviconFile !== '' && $oldFaviconFile !== $newFaviconFile) {
        zenx_logo_delete($oldFaviconFile);
    }
    if ($oldBannerFile !== '' && ($values['ZENX_TPL_MEGA_BANNER_IMAGE'] ?? '') !== $oldBannerFile) {
        zenx_logo_delete($oldBannerFile);
    }
    if ($oldLoaderFile !== '' && ($values['ZENX_TPL_PAGE_LOADER_IMAGE'] ?? '') !== $oldLoaderFile) {
        zenx_logo_delete($oldLoaderFile);
    }
    $newHomeSlides = json_decode((string)($values['ZENX_TPL_HOME_HERO_SLIDES'] ?? ''), true);
    $newHomeSlideImages = zenx_home_hero_uploaded_images(is_array($newHomeSlides) ? $newHomeSlides : []);
    foreach ($oldHomeSlideImages as $oldSlideImage) {
        if (!in_array($oldSlideImage, $newHomeSlideImages, true)) zenx_logo_delete($oldSlideImage);
    }
    // Clear config cache so the storefront picks changes up immediately.
    $db->Execute("TRUNCATE TABLE " . TABLE_DB_CACHE);
    if ($action === 'refresh_catalog') {
        // New constants are not loaded in this request; define/override via
        // the shared helper defaults by clearing cache + manifest. The next
        // homepage/download request rebuilds counts with saved settings.
        $catalogHelper = DIR_FS_CATALOG . 'includes/templates/zenx_bootstrap5/common/zenx_catalog_downloads.php';
        if (!is_file($catalogHelper)) {
            $catalogHelper = DIR_FS_CATALOG . 'includes/templates/jns_bootstrap5/common/zenx_catalog_downloads.php';
        }
        if (is_file($catalogHelper)) {
            require_once $catalogHelper;
            $removedCatalog = zenx_catalog_clear_cache();
            $messageStack->add_session('Catalog PDFs refreshed: ' . $removedCatalog
                . ' cached PDF(s) cleared and prices-as-of date set to today. '
                . 'Category counts rebuild on the next catalog page view; each PDF regenerates on its next download.', 'success');
        }
    }
    foreach ($errors as $e) $messageStack->add_session($e, 'error');
    if (!$errors && $action !== 'test_recaptcha' && $action !== 'refresh_catalog') {
        $messageStack->add_session($action === 'reset' ? 'zenX template settings reset to defaults, including the default text logo.'
            : ($action === 'upload_logo' ? 'Logo uploaded and saved. It now appears where enabled below.'
            : ($action === 'remove_logo' ? 'Uploaded logo removed. The default text logo is back.'
            : ($action === 'upload_favicon' ? 'Favicon uploaded and saved. Browsers may cache the old icon briefly; the new file URL is cache-busted.'
            : ($action === 'remove_favicon' ? 'Uploaded favicon removed. The default zenX favicon is back.'
            : 'zenX template settings saved.')))), 'success');
    }
    zen_redirect(zen_href_link(FILENAME_ZENX_TEMPLATE_SETTINGS, 'tab=' . $activeTab));
}

?>
<!doctype html>
<html <?php echo HTML_PARAMS; ?>>
<head>
<meta charset="<?php echo CHARSET; ?>">
<title>zenX Template Settings</title>
<?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
<style>
.zenx-set{max-width:1180px;margin-bottom:28px}
.zenx-set h1{margin-bottom:8px}
.zenx-intro{max-width:920px;color:#444}
#zenxPreview{border:1px solid #ccc;border-radius:8px;padding:16px;margin:0 0 20px;background:#fff}
.zenx-tpl-layout{display:grid;grid-template-columns:220px minmax(0,1fr);gap:20px;align-items:start}
.zenx-tab-nav{position:sticky;top:72px;border:1px solid #d7dde5;border-radius:8px;overflow:hidden;background:#fff}
.zenx-tab-nav [role="tab"]{display:block;width:100%;padding:12px 16px;border:0;border-bottom:1px solid #e5e9ef;background:#fff;color:#17365d;text-align:left;font-weight:600;cursor:pointer}
.zenx-tab-nav [role="tab"]:last-child{border-bottom:0}
.zenx-tab-nav [role="tab"]:hover,.zenx-tab-nav [role="tab"]:focus{background:#eef4fa}
.zenx-tab-nav [role="tab"][aria-selected="true"]{background:#17365d;color:#fff}
.zenx-tab-nav [role="tab"]:focus-visible,.zenx-set button:focus-visible,.zenx-set input:focus-visible,.zenx-set select:focus-visible{outline:3px solid #e8871e;outline-offset:2px}
.zenx-panels{min-width:0}
.zenx-panel{display:none;border:1px solid #d7dde5;border-radius:8px;padding:20px;margin:0;background:#fff}
.zenx-panel.is-active{display:block}
.zenx-panel h2{margin-top:0;font-size:22px}
.zenx-panel-desc{color:#555;margin:-4px 0 20px}
.zenx-row{display:grid;grid-template-columns:300px minmax(0,1fr);gap:12px;align-items:center;margin:0 0 14px}
.zenx-row label{font-weight:600}
.zenx-row input[type=text],.zenx-row input[type=password],.zenx-row input[type=tel],.zenx-row select,.zenx-row textarea{width:100%;padding:7px;box-sizing:border-box}
.zenx-row input[type=tel]{background:#fff;color:#17365d;border:1px solid #8a97a5;border-radius:4px}
.zenx-row input[type=tel]::placeholder{color:#5a6b7a;opacity:1}
.zenx-phone-note{display:block;margin:6px 0 0;color:#444}
.zenx-row textarea{min-height:76px;resize:vertical}
.zenx-row input[type=color]{width:64px;height:36px;padding:2px}
.zenx-color-controls{display:flex;gap:10px;align-items:center}
.zenx-color-controls input[type=text]{flex:0 0 110px;width:110px}
.zenx-note{color:#555;font-size:12px;margin:0 0 16px}
.zenx-recaptcha-widget{margin:0 0 16px 312px;min-height:78px}
.zenx-layout-card{border:1px solid #b9c9da;border-radius:10px;background:#f7fafc;margin:18px 0 0;overflow:hidden}
.zenx-layout-card>summary{cursor:pointer;padding:14px 16px;font-weight:800;color:#17365d;list-style:none}
.zenx-layout-card>summary::-webkit-details-marker{display:none}
.zenx-layout-card>summary:after{content:'▸';float:right;color:#1f6fb2}
.zenx-layout-card[open]>summary:after{content:'▾'}
.zenx-layout-card>summary:focus-visible{outline:3px solid #e8871e;outline-offset:-3px}
/* Style groups: one collapsible section per style (Styles tab) */
.zenx-style-group{border:1px solid #b9c9da;border-radius:10px;background:#f7fafc;margin:0 0 14px;overflow:hidden}
.zenx-style-group>summary{cursor:pointer;padding:14px 16px;font-weight:800;color:#17365d;list-style:none}
.zenx-style-group>summary::-webkit-details-marker{display:none}
.zenx-style-group>summary:after{content:'▸';float:right;color:#1f6fb2}
.zenx-style-group[open]>summary:after{content:'▾'}
.zenx-style-group>summary:focus-visible{outline:3px solid #e8871e;outline-offset:-3px}
.zenx-style-group-body{padding:0 16px 16px}
.zenx-layout-current{font-weight:600;color:#555;margin-left:8px}
.zenx-layout-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;padding:0 16px 16px}
.zenx-layout-option{position:relative;display:block;border:2px solid #d7dde5;border-radius:10px;background:#fff;padding:14px;cursor:pointer}
.zenx-layout-option:hover{border-color:#8fb3d9}
.zenx-layout-option:has(input:checked){border-color:#1f6fb2;background:#eef4fa;box-shadow:0 0 0 2px rgba(31,111,178,.15)}
.zenx-layout-option:has(input:focus-visible){outline:3px solid #e8871e;outline-offset:2px}
.zenx-layout-option input{position:absolute;top:14px;right:14px}
.zenx-layout-option strong{display:block;color:#17365d;margin-bottom:4px;padding-right:28px}
.zenx-layout-option span{display:block;color:#555;font-size:13px}
.zenx-layout-demo{display:block;height:54px;border:1px solid #cbd6e2;border-radius:6px;background:#e8eef5;margin-bottom:12px;overflow:hidden}
.zenx-layout-demo i{display:block;height:100%;background:linear-gradient(#17365d 0 14px,#fff 14px)}
.zenx-layout-demo.boxed i{width:62%;margin:0 auto;box-shadow:0 0 0 1px #cbd6e2}
@media (max-width:700px){.zenx-layout-options{grid-template-columns:1fr}}
.zenx-logo-preview{border:1px solid #d7dde5;border-radius:8px;padding:18px;margin:0 0 16px;background:#fff}
.zenx-logo-preview.dark{background:#0f2745}
.zenx-logo-preview img{display:block;max-width:100%;height:auto}
.zenx-logo-actions{display:flex;flex-wrap:wrap;gap:10px;margin:0 0 18px}
.zenx-favicon-card{border:1px solid #b9c9da;border-radius:10px;background:#f7fafc;padding:16px;margin:22px 0 18px}
.zenx-favicon-card h3{margin:0 0 8px;color:#17365d}
.zenx-favicon-preview{display:flex;align-items:end;gap:22px;border:1px solid #d7dde5;border-radius:8px;background:#fff;padding:16px;margin:0 0 14px}
.zenx-favicon-preview figure{margin:0;text-align:center;color:#555;font-size:12px}
.zenx-favicon-preview img{display:block;margin:0 auto 6px;image-rendering:auto}
.zenx-image-style-options{display:grid;gap:8px}
.zenx-image-style-option{display:flex;gap:10px;align-items:flex-start;border:2px solid #d7dde5;border-radius:8px;background:#f7fafc;padding:10px 12px;cursor:pointer}
.zenx-image-style-option:hover{border-color:#8fb3d9}
.zenx-image-style-option:has(input:checked){border-color:#1f6fb2;background:#eef4fa;box-shadow:0 0 0 2px rgba(31,111,178,.15)}
.zenx-image-style-option:has(input:focus-visible){outline:3px solid #e8871e;outline-offset:2px}
.zenx-image-style-option input{margin-top:3px}
.zenx-image-style-option strong{display:block;color:#17365d}
.zenx-image-style-option .zenx-note{display:block;margin:2px 0 0}

/* Style preview thumbnails */
.zenx-style-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(158px,1fr));gap:10px}
.zenx-style-option{position:relative;display:block;border:2px solid #d7dde5;border-radius:10px;background:#f7fafc;padding:8px;cursor:pointer}
.zenx-style-option:hover{border-color:#8fb3d9}
.zenx-style-option:has(input:checked){border-color:#1f6fb2;background:#eef4fa;box-shadow:0 0 0 2px rgba(31,111,178,.18)}
.zenx-style-option:has(input:focus-visible){outline:3px solid #e8871e;outline-offset:2px}
.zenx-style-option input{position:absolute;top:8px;right:8px;z-index:2}
.zenx-style-option strong{display:block;color:#17365d;font-size:13px;margin:7px 22px 2px 0}
.zenx-style-option .zenx-note{display:block;margin:0;font-size:11px;line-height:1.35}
.zenx-style-preview{position:relative;display:block;height:92px;border:1px solid #cbd6e2;border-radius:7px;background:#fff;overflow:hidden;color:#17365d}
.zenx-style-preview i{display:block;background:#dbe6f1;border-radius:3px}
.pv-top{display:flex;gap:5px;align-items:center;padding:7px;background:#fff;border-bottom:1px solid #e2e8f0}
.pv-logo{width:30px;height:11px;background:#17365d!important}.pv-search{flex:1;height:11px;border:1px solid #b9c9da;background:#fff!important}.pv-actions{width:20px;height:11px;background:#e8871e!important}
.pv-nav{display:flex;gap:5px;padding:5px 7px;background:#17365d}.pv-nav i{flex:1;height:5px;background:#9fc0dd}
.pv-hero{display:block;height:28px;margin:7px;background:linear-gradient(135deg,#17365d,#1f6fb2);border-radius:5px;padding:7px}.pv-hero i{width:55%;height:6px;background:#fff;margin-bottom:4px}.pv-hero i+i{width:38%;background:#f4b266}
.pv-main{display:flex;gap:6px;padding:0 7px}.pv-tile{flex:1;height:24px;background:linear-gradient(145deg,#bcd3e8,#eef4fa)}
.pv-label,.pv-badge,.pv-stars,.pv-lines,.pv-foot{display:none}
/* Header variants */
[data-kind=headerstyle] .pv-hero,[data-kind=headerstyle] .pv-main{opacity:.35}
[data-kind=headerstyle][data-value=centered] .pv-top{flex-direction:column;gap:4px}[data-kind=headerstyle][data-value=centered] .pv-search{width:70%;flex:none}
[data-kind=headerstyle][data-value=compact] .pv-top{padding:3px 7px}[data-kind=headerstyle][data-value=compact] .pv-nav{padding:2px 7px}
[data-kind=headerstyle][data-value=dark] .pv-top{background:#10243e}[data-kind=headerstyle][data-value=dark] .pv-logo{background:#fff!important}[data-kind=headerstyle][data-value=dark] .pv-nav{background:#08182c}
[data-kind=headerstyle][data-value=minimal] .pv-top{border:0}[data-kind=headerstyle][data-value=minimal] .pv-search{border-radius:99px}[data-kind=headerstyle][data-value=minimal] .pv-nav{background:#fff}[data-kind=headerstyle][data-value=minimal] .pv-nav i{background:#d7dde5}
[data-kind=headerstyle][data-value=search-first] .pv-logo{width:18px}[data-kind=headerstyle][data-value=search-first] .pv-search{height:16px;border:2px solid #1f6fb2}[data-kind=headerstyle][data-value=search-first] .pv-nav{justify-content:center}[data-kind=headerstyle][data-value=search-first] .pv-nav i{flex:0 0 18px}
/* Homepage variants */
[data-kind=homelayout] .pv-top,[data-kind=homelayout] .pv-nav{display:none}[data-kind=homelayout] .pv-hero{margin-top:7px}
[data-kind=homelayout][data-value=showcase] .pv-hero{height:42px}[data-kind=homelayout][data-value=showcase] .pv-main{padding:0 16px}
[data-kind=homelayout][data-value=compact] .pv-hero{height:18px;margin-bottom:4px}[data-kind=homelayout][data-value=compact] .pv-tile{height:34px}
[data-kind=homelayout][data-value=editorial] .pv-hero{border-radius:0;background:#f3ead9}[data-kind=homelayout][data-value=editorial] .pv-hero i{background:#17365d}[data-kind=homelayout][data-value=editorial] .pv-tile{border-radius:0}
[data-kind=homelayout][data-value=catalog] .pv-hero{height:20px;border-radius:0}[data-kind=homelayout][data-value=catalog] .pv-main{gap:2px;padding:0 3px}[data-kind=homelayout][data-value=catalog] .pv-tile{height:36px;border-radius:0}
[data-kind=homelayout][data-value=centered] .pv-hero{text-align:center}[data-kind=homelayout][data-value=centered] .pv-hero i{margin-left:auto;margin-right:auto}[data-kind=homelayout][data-value=centered] .pv-main{padding:0 24px}
/* Footer variants */
[data-kind=footerstyle] .pv-top,[data-kind=footerstyle] .pv-nav,[data-kind=footerstyle] .pv-hero{display:none}
[data-kind=footerstyle] .pv-main{height:24px;opacity:.35}[data-kind=footerstyle] .pv-foot{display:flex;gap:8px;position:absolute;left:0;right:0;bottom:0;height:52px;padding:10px;background:#17365d}[data-kind=footerstyle] .pv-foot i{flex:1;height:30px;background:#355b82}
[data-kind=footerstyle][data-value=centered] .pv-foot{justify-content:center}[data-kind=footerstyle][data-value=centered] .pv-foot i{flex:0 0 28px}
[data-kind=footerstyle][data-value=compact] .pv-foot{height:34px;padding:6px}[data-kind=footerstyle][data-value=compact] .pv-foot i{height:18px}
[data-kind=footerstyle][data-value=light] .pv-foot{background:#eef2f6;border-top:1px solid #cbd6e2}[data-kind=footerstyle][data-value=light] .pv-foot i{background:#b9c9da}
[data-kind=footerstyle][data-value=minimal] .pv-foot{background:#fff;border-top:1px solid #e2e8f0}[data-kind=footerstyle][data-value=minimal] .pv-foot i{height:8px;background:#d7dde5}
[data-kind=footerstyle][data-value=mega] .pv-foot{height:64px;border-top:5px solid #e8871e}[data-kind=footerstyle][data-value=mega] .pv-foot i{height:42px}
/* Category tile + label */
[data-kind=categorytilestyle] .pv-top,[data-kind=categorytilestyle] .pv-nav,[data-kind=categorytilestyle] .pv-hero,[data-kind=categorylabelstyle] .pv-top,[data-kind=categorylabelstyle] .pv-nav,[data-kind=categorylabelstyle] .pv-hero{display:none}
[data-kind=categorytilestyle] .pv-main,[data-kind=categorylabelstyle] .pv-main{padding:10px}[data-kind=categorytilestyle] .pv-tile,[data-kind=categorylabelstyle] .pv-tile{height:48px}
[data-kind=categorytilestyle] .pv-label,[data-kind=categorylabelstyle] .pv-label{display:block;text-align:center;font-size:11px;font-weight:700;margin-top:3px}
[data-kind=categorytilestyle][data-value=overlay] .pv-label{position:absolute;left:10px;right:10px;bottom:12px;color:#fff;background:linear-gradient(transparent,rgba(0,0,0,.65));padding:12px 0 4px}
[data-kind=categorytilestyle][data-value=circle] .pv-tile{border-radius:50%;height:42px}
[data-kind=categorytilestyle][data-value=list] .pv-main{flex-direction:column}[data-kind=categorytilestyle][data-value=list] .pv-tile{height:15px}
[data-kind=categorytilestyle][data-value=minimal] .pv-tile{background:#eef4fa}[data-kind=categorytilestyle][data-value=editorial] .pv-tile{border-radius:0;height:54px}[data-kind=categorytilestyle][data-value=editorial] .pv-label{font-size:15px;text-align:left;padding-left:10px}
[data-kind=categorylabelstyle][data-value=uppercase] .pv-label{text-transform:uppercase;letter-spacing:2px}
[data-kind=categorylabelstyle][data-value=pill] .pv-label{width:70px;margin:5px auto 0;background:#17365d;color:#fff;border-radius:99px;padding:2px}
[data-kind=categorylabelstyle][data-value=bar] .pv-label{background:#17365d;color:#fff;padding:4px;margin:4px 10px 0}
[data-kind=categorylabelstyle][data-value=overlay] .pv-label{position:absolute;left:10px;right:10px;bottom:12px;color:#fff;background:rgba(0,0,0,.55);padding:4px}
[data-kind=categorylabelstyle][data-value=accent] .pv-label{width:70px;margin:4px auto 0;border-bottom:3px solid #e8871e;padding-bottom:2px}
/* Product badges */
[data-kind=productbadgestyle] .pv-top,[data-kind=productbadgestyle] .pv-nav,[data-kind=productbadgestyle] .pv-hero{display:none}
[data-kind=productbadgestyle] .pv-main{padding:10px}[data-kind=productbadgestyle] .pv-tile{height:68px}[data-kind=productbadgestyle] .pv-tile+.pv-tile{display:none}
[data-kind=productbadgestyle] .pv-badge{display:block;position:absolute;top:16px;left:16px;background:#c62828;color:#fff;font-size:10px;font-weight:800;padding:3px 7px;border-radius:3px}
[data-kind=productbadgestyle][data-value=pill] .pv-badge{border-radius:99px;box-shadow:0 2px 5px rgba(0,0,0,.3)}
[data-kind=productbadgestyle][data-value=ribbon] .pv-badge{transform:rotate(-38deg);left:2px;top:24px;padding:3px 14px}
[data-kind=productbadgestyle][data-value=circle] .pv-badge{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;padding:0}
[data-kind=productbadgestyle][data-value=corner] .pv-badge{top:10px;left:10px;border-radius:0}
[data-kind=productbadgestyle][data-value=minimal] .pv-badge{background:#fff;color:#c62828;border:1px solid #c62828}
[data-kind=productbadgestyle][data-value=bottom] .pv-badge{top:auto;bottom:10px;left:10px;right:10px;text-align:center;border-radius:0}
/* Product cards */
[data-kind=listingstyle] .pv-top,[data-kind=listingstyle] .pv-nav,[data-kind=listingstyle] .pv-hero{display:none}
[data-kind=listingstyle] .pv-main{padding:10px}[data-kind=listingstyle] .pv-tile{height:62px;background:#fff;border:1px solid #b9c9da;box-shadow:inset 0 28px #dbe6f1}
[data-kind=listingstyle][data-value=compact] .pv-main{gap:3px;padding:6px}[data-kind=listingstyle][data-value=compact] .pv-tile{height:72px}
[data-kind=listingstyle][data-value=borderless] .pv-tile{border:0}
[data-kind=listingstyle][data-value=shadow] .pv-tile{border:0;box-shadow:inset 0 28px #dbe6f1,0 5px 12px rgba(0,0,0,.25)}
[data-kind=listingstyle][data-value=list] .pv-main{flex-direction:column}[data-kind=listingstyle][data-value=list] .pv-tile{height:20px;box-shadow:inset 34px 0 #dbe6f1}
[data-kind=listingstyle][data-value=editorial] .pv-tile{border-radius:0;box-shadow:inset 0 38px #dbe6f1}
/* Google reviews */
[data-kind=greviewsstyle] .pv-top,[data-kind=greviewsstyle] .pv-nav,[data-kind=greviewsstyle] .pv-hero{display:none}
[data-kind=greviewsstyle] .pv-stars{display:block;color:#f59e0b;font-size:13px;letter-spacing:2px;padding:8px 10px 2px}
[data-kind=greviewsstyle] .pv-main{padding:4px 10px}[data-kind=greviewsstyle] .pv-tile{height:48px;background:#fff;border:1px solid #d7dde5;box-shadow:inset 0 10px #fef3c7}
[data-kind=greviewsstyle][data-value=grid] .pv-main{flex-wrap:wrap}[data-kind=greviewsstyle][data-value=grid] .pv-tile{flex:1 1 30%;height:24px}
[data-kind=greviewsstyle][data-value=list] .pv-main{flex-direction:column}[data-kind=greviewsstyle][data-value=list] .pv-tile{height:16px}
[data-kind=greviewsstyle][data-value=cards] .pv-tile{box-shadow:0 5px 12px rgba(0,0,0,.18),inset 0 10px #fef3c7}[data-kind=greviewsstyle][data-value=cards] .pv-tile:nth-child(2){height:58px}
[data-kind=greviewsstyle][data-value=badge] .pv-stars{font-size:20px;text-align:center}[data-kind=greviewsstyle][data-value=badge] .pv-main{padding:2px 38px}[data-kind=greviewsstyle][data-value=badge] .pv-tile{height:28px;border-radius:99px}
[data-kind=greviewsstyle][data-value=carousel] .pv-main{padding:4px 24px}[data-kind=greviewsstyle][data-value=carousel] .pv-tile+.pv-tile{display:none}[data-kind=greviewsstyle][data-value=carousel]:before,[data-kind=greviewsstyle][data-value=carousel]:after{position:absolute;top:48px;font-size:22px;color:#1f6fb2}[data-kind=greviewsstyle][data-value=carousel]:before{content:'‹';left:7px}[data-kind=greviewsstyle][data-value=carousel]:after{content:'›';right:7px}

/* Breadcrumb style previews + live preview (mirrors storefront CSS) */
.pv-crumbs{display:none}
[data-kind=breadcrumbstyle] .pv-top,[data-kind=breadcrumbstyle] .pv-nav,[data-kind=breadcrumbstyle] .pv-hero,[data-kind=breadcrumbstyle] .pv-main{display:none}
[data-kind=breadcrumbstyle] .pv-crumbs{display:flex;align-items:center;gap:4px;padding:34px 8px 0;font-size:11px;white-space:nowrap}
[data-kind=breadcrumbstyle] .pv-crumbs b{color:#1f6fb2;font-weight:600}
[data-kind=breadcrumbstyle] .pv-crumbs em{color:#adb5bd;font-style:normal}
[data-kind=breadcrumbstyle] .pv-crumbs span{color:#6c757d}
[data-kind=breadcrumbstyle][data-value=pill] .pv-crumbs b,[data-kind=breadcrumbstyle][data-value=pill] .pv-crumbs>span{background:#eef4fa;border-radius:99px;padding:3px 8px}
[data-kind=breadcrumbstyle][data-value=pill] .pv-crumbs em{display:none}
[data-kind=breadcrumbstyle][data-value=chevron] .pv-crumbs{gap:2px}
[data-kind=breadcrumbstyle][data-value=chevron] .pv-crumbs b,[data-kind=breadcrumbstyle][data-value=chevron] .pv-crumbs>span{background:#eef4fa;padding:4px 10px 4px 14px;clip-path:polygon(0 0,calc(100% - 8px) 0,100% 50%,calc(100% - 8px) 100%,0 100%,8px 50%)}
[data-kind=breadcrumbstyle][data-value=chevron] .pv-crumbs b:first-child{padding-left:10px;clip-path:polygon(0 0,calc(100% - 8px) 0,100% 50%,calc(100% - 8px) 100%,0 100%)}
[data-kind=breadcrumbstyle][data-value=chevron] .pv-crumbs em{display:none}
[data-kind=breadcrumbstyle][data-value=slash] .pv-crumbs{text-transform:uppercase;letter-spacing:.06em;font-size:10px}
.zenx-crumb-preview-box{border:1px solid #d7dde5;border-radius:8px;background:#fff;padding:14px 16px;margin:0 0 6px;overflow-x:auto}
.zenx-breadcrumb{--zenx-crumb-link:#1f6fb2;--zenx-crumb-text:#6c757d;--zenx-crumb-bg:#eef4fa;--zenx-crumb-sep:#adb5bd;--zenx-crumb-size:14px;display:flex;flex-wrap:wrap;align-items:center;gap:.35rem;font-size:var(--zenx-crumb-size);color:var(--zenx-crumb-text);line-height:1.5}
.zenx-breadcrumb a{color:var(--zenx-crumb-link);text-decoration:none}
.zenx-breadcrumb a:hover,.zenx-breadcrumb a:focus-visible{text-decoration:underline}
.zenx-crumb-sep{color:var(--zenx-crumb-sep)}
.zenx-crumb[aria-current=page]{color:var(--zenx-crumb-text);font-weight:600}
.zenx-crumb-home{display:inline-flex;vertical-align:-.12em;margin-right:.3em}
.zenx-breadcrumb--pill .zenx-crumb{background:var(--zenx-crumb-bg);border-radius:99px;padding:.22em .8em}
.zenx-breadcrumb--chevron{gap:2px}
.zenx-breadcrumb--chevron .zenx-crumb{background:var(--zenx-crumb-bg);padding:.3em 1em .3em 1.35em;clip-path:polygon(0 0,calc(100% - .65em) 0,100% 50%,calc(100% - .65em) 100%,0 100%,.65em 50%)}
.zenx-breadcrumb--chevron .zenx-crumb:first-child{padding-left:.9em;clip-path:polygon(0 0,calc(100% - .65em) 0,100% 50%,calc(100% - .65em) 100%,0 100%)}
.zenx-breadcrumb--slash{text-transform:uppercase;letter-spacing:.06em}

.zenx-nav-checklist{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:8px}
.zenx-nav-checklist label{display:flex;gap:8px;align-items:center;border:1px solid #d7dde5;border-radius:8px;padding:10px 12px;background:#f7fafc;cursor:pointer}
.zenx-banner-overrides{border:1px solid #b9c9da;border-radius:10px;background:#f7fafc;padding:14px 16px;margin:6px 0 16px}
.zenx-banner-overrides h3{margin:0 0 6px;color:#17365d}
.zenx-banner-override{border-top:1px solid #d7dde5;padding:12px 0}
.zenx-banner-override strong{color:#17365d}
.zenx-banner-override .zenx-row{margin-bottom:8px}
.zenx-hero-slides{border:1px solid #b9c9da;border-radius:10px;background:#f7fafc;padding:14px 16px;margin:6px 0 16px}
.zenx-hero-slides h3{margin:0 0 6px;color:#17365d}
.zenx-hero-slide{border:1px solid #d7dde5;border-radius:8px;background:#fff;padding:14px;margin:12px 0}
.zenx-hero-slide-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-bottom:12px}
.zenx-hero-slide-head strong{color:#17365d;font-size:16px}
.zenx-hero-slide-head label{font-weight:600}
.zenx-hero-slide-head input[type=number]{width:76px;padding:6px}
.zenx-hero-slide-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.zenx-hero-slide-grid label{display:block;font-weight:600;margin-bottom:4px}
.zenx-hero-slide-grid input[type=text],.zenx-hero-slide-grid textarea{width:100%;padding:7px;box-sizing:border-box}
.zenx-hero-slide-grid textarea{min-height:64px;resize:vertical}
.zenx-hero-slide-wide{grid-column:1/-1}
.zenx-hero-slide-preview{display:block;max-width:100%;height:auto;max-height:180px;object-fit:cover;border-radius:8px;margin-bottom:8px}
@media (max-width:800px){.zenx-hero-slide-grid{grid-template-columns:1fr}}
.zenx-savebar{position:sticky;bottom:0;z-index:5;display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-top:20px;padding:14px 0;background:rgba(255,255,255,.96);border-top:1px solid #d7dde5}
@media (prefers-color-scheme:dark){
  .zenx-intro,.zenx-panel-desc,.zenx-note,.zenx-layout-current{color:#c3cedb}
  .zenx-panel,.zenx-tab-nav,.zenx-tab-nav [role="tab"],.zenx-logo-preview,
  .zenx-favicon-preview,.zenx-crumb-preview-box,.zenx-hero-slide{background:#1c2530;color:#e8eef5;border-color:#3a4656}
  .zenx-tab-nav [role="tab"]{color:#dbe7f3;border-bottom-color:#3a4656}
  .zenx-tab-nav [role="tab"]:hover,.zenx-tab-nav [role="tab"]:focus{background:#273444}
  .zenx-tab-nav [role="tab"][aria-selected="true"]{background:#1f6fb2;color:#fff}
  .zenx-layout-card,.zenx-style-group,.zenx-favicon-card,.zenx-banner-overrides,.zenx-hero-slides{background:#232f3d;border-color:#3a4656}
  .zenx-layout-card>summary,.zenx-style-group>summary,.zenx-favicon-card h3,
  .zenx-banner-overrides h3,.zenx-banner-override strong,.zenx-hero-slides h3,
  .zenx-hero-slide-head strong,.zenx-layout-option strong,.zenx-style-option strong,
  .zenx-image-style-option strong{color:#e8eef5}
  .zenx-layout-option,.zenx-style-option,.zenx-image-style-option,
  .zenx-nav-checklist label{background:#1c2530;color:#e8eef5;border-color:#3a4656}
  .zenx-layout-option span,.zenx-style-option .zenx-note,.zenx-favicon-preview figure{color:#c3cedb}
  .zenx-layout-option:has(input:checked),.zenx-style-option:has(input:checked),
  .zenx-image-style-option:has(input:checked){background:#273444;border-color:#5b9bd5}
  .zenx-row input[type=text],.zenx-row input[type=password],.zenx-row input[type=tel],
  .zenx-row select,.zenx-row textarea,.zenx-hero-slide-grid input[type=text],
  .zenx-hero-slide-grid textarea,.zenx-hero-slide-head input[type=number]{
    background:#141b24;color:#e8eef5;border:1px solid #4a5a6d}
  .zenx-row input[type=tel]::placeholder{color:#9fb0c2}
  .zenx-phone-note{color:#c3cedb}
  .zenx-savebar{background:rgba(20,27,36,.97);border-top-color:#3a4656;color:#e8eef5}
  .zenx-banner-override{border-top-color:#3a4656}
}
@media (max-width:900px){
  .zenx-tpl-layout{grid-template-columns:1fr}
  .zenx-tab-nav{position:static;display:flex;overflow-x:auto}
  .zenx-tab-nav [role="tab"]{flex:0 0 auto;width:auto;border-bottom:0;border-right:1px solid #e5e9ef;white-space:nowrap}
  .zenx-row{grid-template-columns:1fr;gap:6px}
  .zenx-recaptcha-widget{margin-left:0}
}
</style>
<noscript><style>.zenx-panel{display:block!important;margin-bottom:20px}.zenx-tab-nav{display:none}</style></noscript>
</head>
<body>
<?php require DIR_WS_INCLUDES . 'header.php'; ?>
<div class="container-fluid zenx-set">
<h1>zenX Template Settings</h1>
<p>Logo, fonts, colors, features, Google reCAPTCHA, and the Google Map for the zenX template.
Changes save to the database and show on the storefront right away. Secret keys are never shown again after saving — leave a secret field blank to keep the saved key, or type a new one to replace it.</p>

<div id="zenxPreview" aria-label="Preview">
  <div id="zenxPvHead" style="font-size:28px;font-weight:800">Your Store</div>
  <div id="zenxPvMega" style="margin:10px 0;padding:10px 14px;border-radius:6px;font-weight:700">Mega menu bar &nbsp; Category &nbsp; Category &nbsp; Category</div>
  <p id="zenxPvBody" style="margin:8px 0">Preview text — products and services from your store.</p>
  <button type="button" id="zenxPvBtn" style="border:0;border-radius:6px;padding:9px 18px;font-weight:700">Add to Cart</button>
  <a href="#" id="zenxPvLink" onclick="return false" style="margin-left:12px">Sample link</a>
  <span id="zenxPvLayout" style="margin-left:12px;color:#555"></span><span id="zenxPvSale" style="margin-left:12px;color:#fff;border-radius:4px;padding:3px 8px;font-weight:700">SALE</span>
</div>

<form method="post" enctype="multipart/form-data" action="<?php echo zen_href_link(FILENAME_ZENX_TEMPLATE_SETTINGS); ?>">
<input type="hidden" name="securityToken" value="<?php echo zenx_admin_e($_SESSION['securityToken'] ?? ''); ?>">
<input type="hidden" name="active_tab" id="zenxActiveTab" value="<?php echo zenx_admin_e($activeTab); ?>">
<div class="zenx-tpl-layout">
  <div class="zenx-tab-nav" role="tablist" aria-label="zenX Template Settings sections" aria-orientation="vertical">
    <?php foreach ($tabs as $slug => [$label, $description, $keys]) { ?>
    <button type="button" role="tab" id="zenx-tab-<?php echo zenx_admin_e($slug); ?>"
      aria-controls="zenx-panel-<?php echo zenx_admin_e($slug); ?>"
      aria-selected="<?php echo $slug === $activeTab ? 'true' : 'false'; ?>"
      tabindex="<?php echo $slug === $activeTab ? '0' : '-1'; ?>"
      data-zenx-tab="<?php echo zenx_admin_e($slug); ?>"><?php echo zenx_admin_e($label); ?></button>
    <?php } ?>
  </div>
  <div class="zenx-panels">
  <?php foreach ($tabs as $slug => [$label, $description, $keys]) { ?>
  <section class="zenx-panel<?php echo $slug === $activeTab ? ' is-active' : ''; ?>"
    id="zenx-panel-<?php echo zenx_admin_e($slug); ?>" role="tabpanel"
    aria-labelledby="zenx-tab-<?php echo zenx_admin_e($slug); ?>" tabindex="0">
    <h2><?php echo zenx_admin_e($label); ?></h2>
    <p class="zenx-panel-desc"><?php echo zenx_admin_e($description); ?></p>
    <?php if ($slug === 'general') { ?>
    <p>Use the tabs on the left for the other settings. The preview above updates as you change fonts and colors.
    Saving applies changes from every tab at once, and secret keys stay masked.</p>
    <p class="zenx-note"><strong>Page loader:</strong> Default shows a subtle spinner (with your uploaded logo above it when enabled).
    Custom shows your uploaded loader image instead, or the logo/text when no custom image is set. It fades out as soon as the
    page is ready, never stays longer than the maximum time, respects reduced-motion settings, and never appears in admin or on the POS register.</p>
    <?php } ?>
    <?php if ($slug === 'logo') { $zenxLogoFile = zenx_logo_current_file(); ?>
    <p class="zenx-note">Upload a PNG, JPG, SVG, or WebP logo, 2 MB or smaller, 50–4000 px wide and 20–4000 px tall.
    A transparent PNG or SVG usually looks best. Uploading replaces the current logo; removing it brings back the default zenX text logo.</p>
    <?php if ($zenxLogoFile !== '' && is_file(zenx_logo_dir() . $zenxLogoFile)) {
        [$zenxLogoW, $zenxLogoH] = zenx_logo_dimensions(zenx_logo_dir() . $zenxLogoFile, strtolower(pathinfo($zenxLogoFile, PATHINFO_EXTENSION)));
    ?>
    <div class="zenx-logo-preview"><img src="<?php echo zenx_admin_e(zenx_logo_url($zenxLogoFile)); ?>" alt="<?php echo zenx_admin_e(zenx_current('ZENX_TPL_LOGO_ALT', 'Store logo')); ?>"></div>
    <p class="zenx-note">Current logo: <?php echo zenx_admin_e($zenxLogoFile); ?><?php echo $zenxLogoW ? ' · ' . (int)$zenxLogoW . ' × ' . (int)$zenxLogoH . ' px' : ''; ?></p>
    <?php } else { ?>
    <div class="zenx-logo-preview"><strong style="font-size:28px;color:#17365d">Your Store</strong><div class="zenx-note">Default text logo — no uploaded logo yet.</div></div>
    <?php } ?>
    <div class="zenx-row">
      <label for="zenx_logo_upload">Upload your logo</label>
      <input type="file" id="zenx_logo_upload" name="zenx_logo_upload" accept=".png,.jpg,.jpeg,.svg,.webp,image/png,image/jpeg,image/svg+xml,image/webp">
    </div>
    <div class="zenx-logo-actions">
      <button type="submit" name="action" value="upload_logo" class="btn btn-primary">Upload Logo</button>
      <?php if ($zenxLogoFile !== '') { ?>
      <button type="submit" name="action" value="remove_logo" class="btn btn-warning"
        onclick="return confirm('Remove the uploaded logo and go back to the default text logo?')">Remove Logo / Reset to Default</button>
      <?php } ?>
    </div>
    <?php $zenxFaviconFile = zenx_favicon_current_file();
      $zenxFaviconShown = ($zenxFaviconFile !== '' && is_file(zenx_logo_dir() . $zenxFaviconFile)) ? $zenxFaviconFile : 'zenx-favicon-default.svg';
      $zenxFaviconExt = strtolower(pathinfo($zenxFaviconShown, PATHINFO_EXTENSION));
      $zenxFaviconSizes = $zenxFaviconExt === 'ico' ? zenx_favicon_ico_sizes(zenx_logo_dir() . $zenxFaviconShown) : [];
      [$zenxFaviconW, $zenxFaviconH] = zenx_favicon_dimensions(zenx_logo_dir() . $zenxFaviconShown, $zenxFaviconExt);
      $zenxFaviconUrl = zenx_logo_url($zenxFaviconShown) . '?v=' . (int)@filemtime(zenx_logo_dir() . $zenxFaviconShown);
    ?>
    <div class="zenx-favicon-card">
      <h3>Favicon</h3>
      <p class="zenx-note">The small icon in the browser tab. Upload an ICO, PNG, or SVG, 1 MB or smaller.
      A square 512x512 PNG works best (16x16 to 512x512 accepted); an ICO can contain several sizes such as 16x16, 32x32, and 48x48; SVG scales to any size.
      Uploading replaces the current favicon; removing it brings back the default zenX favicon.</p>
      <div class="zenx-favicon-preview" aria-label="Favicon preview">
        <figure><img src="<?php echo zenx_admin_e($zenxFaviconUrl); ?>" width="16" height="16" alt=""><figcaption>16 px</figcaption></figure>
        <figure><img src="<?php echo zenx_admin_e($zenxFaviconUrl); ?>" width="32" height="32" alt=""><figcaption>32 px</figcaption></figure>
        <figure><img src="<?php echo zenx_admin_e($zenxFaviconUrl); ?>" width="64" height="64" alt=""><figcaption>64 px</figcaption></figure>
      </div>
      <p class="zenx-note"><?php echo $zenxFaviconFile !== '' ? 'Current favicon: ' . zenx_admin_e($zenxFaviconFile) : 'Default zenX favicon — no uploaded favicon yet.';
        echo $zenxFaviconSizes ? ' · sizes ' . zenx_admin_e(implode(', ', $zenxFaviconSizes)) : ($zenxFaviconW ? ' · ' . (int)$zenxFaviconW . ' × ' . (int)$zenxFaviconH . ' px' : ''); ?></p>
      <div class="zenx-row">
        <label for="zenx_favicon_upload">Upload your favicon</label>
        <input type="file" id="zenx_favicon_upload" name="zenx_favicon_upload" accept=".ico,.png,.svg,image/x-icon,image/vnd.microsoft.icon,image/png,image/svg+xml">
      </div>
      <div class="zenx-logo-actions">
        <button type="submit" name="action" value="upload_favicon" class="btn btn-primary">Upload Favicon</button>
        <?php if ($zenxFaviconFile !== '') { ?>
        <button type="submit" name="action" value="remove_favicon" class="btn btn-warning"
          onclick="return confirm('Remove the uploaded favicon and go back to the default zenX favicon?')">Remove Favicon / Reset to Default</button>
        <?php } ?>
      </div>
    </div>
    <?php } ?>
    <?php if ($slug === 'recaptcha') { ?>
    <p class="zenx-note">Get keys at google.com/recaptcha (choose reCAPTCHA v2, "I'm not a robot" checkbox, add your domain).
    Paste the <strong>site key</strong> and <strong>secret key</strong> here, turn it on, save, then use <em>Save + Test reCAPTCHA Keys</em> below.
    The widget only appears when it is enabled <em>and</em> both keys are saved.</p>
    <?php $zenx_site_key = zenx_current('ZENX_TPL_RECAPTCHA_SITE_KEY', ''); if ($zenx_site_key !== '') { ?>
    <div id="zenxRecaptchaWidget" class="zenx-recaptcha-widget" data-sitekey="<?php echo zenx_admin_e($zenx_site_key); ?>"></div>
    <?php } } ?>
    <?php if ($slug === 'google-map') { ?>
    <p class="zenx-note">Paste a Google Maps embed URL or the whole iframe code from Google Maps &gt; Share &gt; Embed a map.
    Only the Google embed address is kept — all other HTML is stripped. No API key is needed for the basic embed.</p>
    <?php } ?>
    <?php if ($slug === 'google-reviews') { ?>
    <p class="zenx-note">No reviews are invented: the homepage shows only real Google reviews from the cache
    (<code>cache/zenx_google_reviews.json</code>), and hides the section when the cache is empty.
    Paste a Google Places API key above to refresh that cache daily; the key is masked and never shown again.
    Keep the checkout opt-in <strong>off</strong> on a test store — when on, Google can email real customers a survey.</p>
    <?php } ?>
    <?php if ($slug === 'cart-checkout') { ?>
    <p class="zenx-note">Checkout page behavior is managed separately under Configuration &gt; One-Page Checkout Settings.</p>
    <?php } ?>
    <?php foreach ($keys as $key) { [$title, $default, $type] = $defs[$key]; $cur = zenx_current($key, $default);
        if (in_array($type, ['text', 'textarea', 'mapurl', 'phone'], true)) $cur = zenx_admin_decode_entities($cur); ?>
    <?php if ($type === 'layout') { $cur = $cur === 'boxed' ? 'boxed' : 'wide'; ?>
    <details class="zenx-layout-card" id="zenxLayoutCard">
      <summary>Site layout <span class="zenx-layout-current" id="zenxLayoutCurrent"><?php echo $cur === 'boxed' ? 'Boxed — centered, 1200px max' : 'Wide — full width (default)'; ?></span></summary>
      <div class="zenx-layout-options" role="radiogroup" aria-label="Site layout">
        <label class="zenx-layout-option" for="ZENX_TPL_LAYOUT_MODE_WIDE">
          <span class="zenx-layout-demo wide" aria-hidden="true"><i></i></span>
          <input type="radio" id="ZENX_TPL_LAYOUT_MODE_WIDE" name="ZENX_TPL_LAYOUT_MODE" value="wide" <?php echo $cur === 'wide' ? 'checked' : ''; ?>>
          <strong>Wide</strong>
          <span>Full width (default). Header, main content, and footer stretch across the browser.</span>
        </label>
        <label class="zenx-layout-option" for="ZENX_TPL_LAYOUT_MODE_BOXED">
          <span class="zenx-layout-demo boxed" aria-hidden="true"><i></i></span>
          <input type="radio" id="ZENX_TPL_LAYOUT_MODE_BOXED" name="ZENX_TPL_LAYOUT_MODE" value="boxed" <?php echo $cur === 'boxed' ? 'checked' : ''; ?>>
          <strong>Boxed</strong>
          <span>Centered site in a 1200px container, with page background at the sides.</span>
        </label>
      </div>
    </details>
    <?php continue; } ?>
    <?php if ($type === 'heroslides') {
        $zenxHeroSlides = zenx_home_hero_current_slides();
        while (count($zenxHeroSlides) < 8) {
            $zenxHeroSlides[] = ['enabled' => 1, 'sort' => (count($zenxHeroSlides) + 1) * 10,
                'headline' => '', 'text' => '', 'button' => '', 'link' => '', 'image' => '', 'alt' => ''];
        }
    ?>
    <div class="zenx-hero-slides">
      <input type="hidden" name="zenx_home_slides_present" value="1">
      <input type="hidden" name="zenx_home_slides_json" value="">
      <h3>Homepage hero slides</h3>
      <p class="zenx-note">Used when Homepage hero is set to Slideshow. Lower order numbers show first.
      Upload a wide picture (about 1600 x 700 px) or leave the picture blank for the navy background.
      Blank rows are ignored. Clearing every row and saving restores the default slides.</p>
      <?php foreach ($zenxHeroSlides as $zenxSlideIndex => $zenxSlide) {
          $zenxSlideImageUrl = zenx_home_hero_slide_image_url($zenxSlide['image'] ?? '');
      ?>
      <div class="zenx-hero-slide">
        <div class="zenx-hero-slide-head">
          <strong>Slide <?php echo $zenxSlideIndex + 1; ?></strong>
          <label><input type="checkbox" name="zenx_home_slides[<?php echo $zenxSlideIndex; ?>][enabled]" data-zenx-pack="hero" data-zenx-index="<?php echo $zenxSlideIndex; ?>" data-zenx-field="enabled" value="1"
            <?php echo !empty($zenxSlide['enabled']) ? 'checked' : ''; ?>> Show this slide</label>
          <label>Order <input type="number" min="1" max="999"
            name="zenx_home_slides[<?php echo $zenxSlideIndex; ?>][sort]" data-zenx-pack="hero" data-zenx-index="<?php echo $zenxSlideIndex; ?>" data-zenx-field="sort"
            value="<?php echo (int)($zenxSlide['sort'] ?? (($zenxSlideIndex + 1) * 10)); ?>"></label>
        </div>
        <div class="zenx-hero-slide-grid">
          <div class="zenx-hero-slide-wide">
            <label>Headline</label>
            <input type="text" maxlength="160" name="zenx_home_slides[<?php echo $zenxSlideIndex; ?>][headline]" data-zenx-pack="hero" data-zenx-index="<?php echo $zenxSlideIndex; ?>" data-zenx-field="headline"
              value="<?php echo zenx_admin_e($zenxSlide['headline'] ?? ''); ?>">
          </div>
          <div class="zenx-hero-slide-wide">
            <label>Text</label>
            <textarea maxlength="500" name="zenx_home_slides[<?php echo $zenxSlideIndex; ?>][text]" data-zenx-pack="hero" data-zenx-index="<?php echo $zenxSlideIndex; ?>" data-zenx-field="text"><?php echo zenx_admin_e($zenxSlide['text'] ?? ''); ?></textarea>
          </div>
          <div>
            <label>Button text</label>
            <input type="text" maxlength="60" name="zenx_home_slides[<?php echo $zenxSlideIndex; ?>][button]" data-zenx-pack="hero" data-zenx-index="<?php echo $zenxSlideIndex; ?>" data-zenx-field="button"
              value="<?php echo zenx_admin_e($zenxSlide['button'] ?? ''); ?>" placeholder="Shop Now">
          </div>
          <div>
            <label>Button link</label>
            <input type="text" maxlength="500" name="zenx_home_slides[<?php echo $zenxSlideIndex; ?>][link]" data-zenx-pack="hero" data-zenx-index="<?php echo $zenxSlideIndex; ?>" data-zenx-field="link"
              value="<?php echo zenx_admin_e($zenxSlide['link'] ?? ''); ?>" placeholder="/category or https://... or tel:+1...">
          </div>
          <div>
            <label>Picture</label>
            <input type="hidden" name="zenx_home_slides[<?php echo $zenxSlideIndex; ?>][image]" data-zenx-pack="hero" data-zenx-index="<?php echo $zenxSlideIndex; ?>" data-zenx-field="image"
              value="<?php echo zenx_admin_e($zenxSlide['image'] ?? ''); ?>">
            <?php if ($zenxSlideImageUrl !== '') { ?>
            <img class="zenx-hero-slide-preview" src="<?php echo zenx_admin_e($zenxSlideImageUrl); ?>" alt="">
            <label style="font-weight:400"><input type="checkbox"
              name="zenx_home_slides[<?php echo $zenxSlideIndex; ?>][remove_image]" data-zenx-pack="hero" data-zenx-index="<?php echo $zenxSlideIndex; ?>" data-zenx-field="remove_image" value="1"> Remove picture on save</label><br>
            <?php } ?>
            <input type="file" name="zenx_home_slide_upload_<?php echo $zenxSlideIndex; ?>"
              accept=".png,.jpg,.jpeg,.svg,.webp,image/png,image/jpeg,image/svg+xml,image/webp">
            <span class="zenx-note">PNG, JPG, SVG, or WebP, 2 MB or smaller. Uploading replaces the current picture when you save.</span>
          </div>
          <div>
            <label>Picture description (alt text)</label>
            <input type="text" maxlength="160" name="zenx_home_slides[<?php echo $zenxSlideIndex; ?>][alt]" data-zenx-pack="hero" data-zenx-index="<?php echo $zenxSlideIndex; ?>" data-zenx-field="alt"
              value="<?php echo zenx_admin_e($zenxSlide['alt'] ?? ''); ?>">
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
    <?php continue; } ?>
    <?php if ($slug === 'styles' && isset(zenx_tpl_style_choices()[$type])) { $zenxStyleChoices = zenx_tpl_style_choices()[$type]; if (!isset($zenxStyleChoices[$cur])) $cur = array_key_first($zenxStyleChoices); $zenxStyleCurLabel = explode(' — ', $zenxStyleChoices[$cur], 2)[0]; ?>
    <details class="zenx-style-group"<?php echo $key === 'ZENX_TPL_HEADER_STYLE' ? ' open' : ''; ?>>
      <summary><?php echo zenx_admin_e($title); ?> <span class="zenx-layout-current"><?php echo zenx_admin_e($zenxStyleCurLabel); ?></span></summary>
      <div class="zenx-style-group-body">
        <span class="zenx-style-grid" role="radiogroup" aria-label="<?php echo zenx_admin_e($title); ?> previews">
          <?php foreach ($zenxStyleChoices as $zenxStyleValue => $zenxStyleLabel) { $zenxParts = explode(' — ', $zenxStyleLabel, 2); ?>
          <label class="zenx-style-option">
            <input type="radio" id="<?php echo $key . '_' . strtoupper(str_replace('-', '_', $zenxStyleValue)); ?>"
                   name="<?php echo $key; ?>" value="<?php echo zenx_admin_e($zenxStyleValue); ?>"
                   <?php echo $cur === $zenxStyleValue ? 'checked' : ''; ?>>
            <?php echo zenx_style_preview($type, $zenxStyleValue); ?>
            <strong><?php echo zenx_admin_e($zenxParts[0]); ?></strong>
            <span class="zenx-note"><?php echo zenx_admin_e($zenxParts[1] ?? ''); ?></span>
          </label>
          <?php } ?>
        </span>
        <?php if ($key === 'ZENX_TPL_BREADCRUMB_STYLE') { ?>
        <p class="zenx-note" style="margin:12px 0 6px"><strong>Live preview</strong> — updates as you pick a style and change the breadcrumb colors, size, separator, and home icon below. Save Settings to apply it to the store.</p>
        <div class="zenx-crumb-preview-box">
          <nav aria-label="Breadcrumb preview" id="zenxCrumbPreview" class="zenx-breadcrumb zenx-breadcrumb--simple"><span class="zenx-crumb"><a href="#" onclick="return false"><span class="zenx-crumb-home" aria-hidden="true" hidden><svg viewBox="0 0 16 16" width="1em" height="1em" fill="currentColor"><path d="M8 1 1 7h2v7h4V9h2v5h4V7h2z"/></svg></span>Home</a></span><span class="zenx-crumb-sep" aria-hidden="true">›</span><span class="zenx-crumb"><a href="#" onclick="return false">Category</a></span><span class="zenx-crumb-sep" aria-hidden="true">›</span><span class="zenx-crumb" aria-current="page">Product</span></nav>
        </div>
        <?php } ?>
      </div>
    </details>
    <?php continue; } ?>
    <div class="zenx-row">
      <label for="<?php echo $key; ?>"><?php echo zenx_admin_e($title); ?><?php if (!in_array($type, ['secret', 'ga4id'], true)) { $zenxDefaultShown = is_string($default) ? trim($default) : ''; if (strlen($zenxDefaultShown) > 120) $zenxDefaultShown = substr($zenxDefaultShown, 0, 117) . '...'; ?><br><span class="zenx-note">Default: <?php echo zenx_admin_e($zenxDefaultShown === '' ? '(blank)' : $zenxDefaultShown); ?></span><?php } ?></label>
      <?php if ($type === 'toggle') { ?>
        <input type="hidden" name="<?php echo $key; ?>_present" value="1">
        <input type="checkbox" id="<?php echo $key; ?>" name="<?php echo $key; ?>" value="1" <?php echo $cur === '1' ? 'checked' : ''; ?>>
      <?php } elseif ($type === 'color') { ?>
        <span class="zenx-color-controls">
          <input type="color" id="<?php echo $key; ?>" name="<?php echo $key; ?>" value="<?php echo zenx_admin_e($cur); ?>" data-zenx-color>
          <input type="text" value="<?php echo zenx_admin_e($cur); ?>" data-zenx-color-text="<?php echo $key; ?>" aria-label="<?php echo zenx_admin_e($title); ?> hex">
        </span>
      <?php } elseif (isset(zenx_tpl_style_choices()[$type])) { $zenxStyleChoices = zenx_tpl_style_choices()[$type]; if (!isset($zenxStyleChoices[$cur])) $cur = array_key_first($zenxStyleChoices); ?>
        <span class="zenx-style-grid" role="radiogroup" aria-label="<?php echo zenx_admin_e($title); ?> previews">
          <?php foreach ($zenxStyleChoices as $zenxStyleValue => $zenxStyleLabel) { $zenxParts = explode(' — ', $zenxStyleLabel, 2); ?>
          <label class="zenx-style-option">
            <input type="radio" id="<?php echo $key . '_' . strtoupper(str_replace('-', '_', $zenxStyleValue)); ?>"
                   name="<?php echo $key; ?>" value="<?php echo zenx_admin_e($zenxStyleValue); ?>"
                   <?php echo $cur === $zenxStyleValue ? 'checked' : ''; ?>>
            <?php echo zenx_style_preview($type, $zenxStyleValue); ?>
            <strong><?php echo zenx_admin_e($zenxParts[0]); ?></strong>
            <span class="zenx-note"><?php echo zenx_admin_e($zenxParts[1] ?? ''); ?></span>
          </label>
          <?php } ?>
        </span>
      <?php } elseif ($type === 'breadcrumbseparator') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="auto" <?php echo $cur === 'auto' ? 'selected' : ''; ?>>Auto — match the breadcrumb style (default)</option>
          <option value="chevron" <?php echo $cur === 'chevron' ? 'selected' : ''; ?>>Chevron ›</option>
          <option value="slash" <?php echo $cur === 'slash' ? 'selected' : ''; ?>>Slash /</option>
          <option value="arrow" <?php echo $cur === 'arrow' ? 'selected' : ''; ?>>Arrow →</option>
          <option value="dot" <?php echo $cur === 'dot' ? 'selected' : ''; ?>>Dot •</option>
          <option value="pipe" <?php echo $cur === 'pipe' ? 'selected' : ''; ?>>Pipe |</option>
          <option value="none" <?php echo $cur === 'none' ? 'selected' : ''; ?>>None</option>
        </select>
      <?php } elseif ($type === 'pageloader') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="off" <?php echo $cur === 'off' ? 'selected' : ''; ?>>Off — no page loader</option>
          <option value="default" <?php echo $cur !== 'off' && $cur !== 'custom' ? 'selected' : ''; ?>>Default — subtle spinner (default)</option>
          <option value="custom" <?php echo $cur === 'custom' ? 'selected' : ''; ?>>Custom — uploaded image, logo, or text</option>
        </select>
      <?php } elseif ($type === 'loaderfile') { $zenxLoaderFile = zenx_page_loader_current_file(); ?>
        <span>
          <?php if ($zenxLoaderFile !== '' && is_file(zenx_logo_dir() . $zenxLoaderFile)) { ?>
          <img src="<?php echo zenx_admin_e(zenx_logo_url($zenxLoaderFile)); ?>" alt="" style="display:block;max-width:240px;max-height:120px;height:auto;border-radius:8px;margin-bottom:8px">
          <span class="zenx-note">Current custom loader image: <?php echo zenx_admin_e($zenxLoaderFile); ?></span><br>
          <label><input type="checkbox" name="zenx_page_loader_remove" value="1"> Remove custom loader image on save</label><br>
          <?php } ?>
          <input type="file" name="zenx_page_loader_upload" accept=".png,.jpg,.jpeg,.gif,.svg,.webp,image/png,image/jpeg,image/gif,image/svg+xml,image/webp">
          <span class="zenx-note">PNG, JPG, GIF (animated works), SVG, or WebP, 2 MB or smaller. Used when Page loader is set to Custom; uploading replaces the current image when you save.</span>
        </span>
      <?php } elseif ($type === 'heromode') { ?>
        <span class="zenx-image-style-options" role="radiogroup" aria-label="Homepage hero">
          <label class="zenx-image-style-option">
            <input type="radio" id="<?php echo $key; ?>_STATIC" name="<?php echo $key; ?>" value="static"
              <?php echo $cur !== 'slideshow' ? 'checked' : ''; ?>>
            <span><strong>Static banner</strong>
            <span class="zenx-note">The current homepage banner, exactly as it is now (default).</span></span>
          </label>
          <label class="zenx-image-style-option">
            <input type="radio" id="<?php echo $key; ?>_SLIDESHOW" name="<?php echo $key; ?>" value="slideshow"
              <?php echo $cur === 'slideshow' ? 'checked' : ''; ?>>
            <span><strong>Slideshow</strong>
            <span class="zenx-note">Rotating slides edited below, with optional auto-play, arrows, and dots. Switch back to Static banner any time — your slides stay saved.</span></span>
          </label>
        </span>
      <?php } elseif ($type === 'megastyle') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="full" <?php echo $cur !== 'dropdown' && $cur !== 'vertical' && $cur !== 'simple' ? 'selected' : ''; ?>>Horizontal mega — full-width panel across the page (default)</option>
          <option value="dropdown" <?php echo $cur === 'dropdown' ? 'selected' : ''; ?>>Horizontal mega — wide dropdown under the menu item</option>
          <option value="vertical" <?php echo $cur === 'vertical' ? 'selected' : ''; ?>>Vertical mega — left category rail with flyout panels</option>
          <option value="simple" <?php echo $cur === 'simple' ? 'selected' : ''; ?>>Simple — classic single-column dropdown</option>
        </select>
      <?php } elseif ($type === 'megabannerpos') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="off" <?php echo $cur !== 'side' && $cur !== 'bottom' ? 'selected' : ''; ?>>Off — no banner (default)</option>
          <option value="side" <?php echo $cur === 'side' ? 'selected' : ''; ?>>Side — banner beside the categories (good for a sale)</option>
          <option value="bottom" <?php echo $cur === 'bottom' ? 'selected' : ''; ?>>Bottom — banner under the categories</option>
        </select>
      <?php } elseif ($type === 'greviewsstyle') { $zenxReviewStyles = [
          'scroller' => 'Scroller — horizontal review cards with arrows (default, current look)',
          'grid' => 'Grid — equal review cards in responsive rows',
          'list' => 'List — full-width review rows',
          'cards' => 'Cards — elevated quote cards in masonry-style columns',
          'badge' => 'Badge — compact rating summary with featured reviews',
          'carousel' => 'Carousel — swipe / arrows / dots, Homepage Carousels controls',
        ]; if (!isset($zenxReviewStyles[$cur])) $cur = 'scroller'; ?>
        <span class="zenx-style-grid" role="radiogroup" aria-label="Google reviews display style previews">
          <?php foreach ($zenxReviewStyles as $zenxStyleValue => $zenxStyleLabel) { $zenxParts = explode(' — ', $zenxStyleLabel, 2); ?>
          <label class="zenx-style-option">
            <input type="radio" id="<?php echo $key . '_' . strtoupper($zenxStyleValue); ?>"
                   name="<?php echo $key; ?>" value="<?php echo zenx_admin_e($zenxStyleValue); ?>"
                   <?php echo $cur === $zenxStyleValue ? 'checked' : ''; ?>>
            <?php echo zenx_style_preview('greviewsstyle', $zenxStyleValue); ?>
            <strong><?php echo zenx_admin_e($zenxParts[0]); ?></strong>
            <span class="zenx-note"><?php echo zenx_admin_e($zenxParts[1] ?? ''); ?></span>
          </label>
          <?php } ?>
        </span>
      <?php } elseif ($type === 'sectionlayout') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="grid" <?php echo $cur !== 'carousel' ? 'selected' : ''; ?>>Grid — all items in rows (default, current look)</option>
          <option value="carousel" <?php echo $cur === 'carousel' ? 'selected' : ''; ?>>Carousel — swipe / arrows / dots, optional auto-play</option>
        </select>
      <?php } elseif ($type === 'testimoniallayout') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="slider" <?php echo $cur !== 'grid' ? 'selected' : ''; ?>>Slider — one testimonial at a time (default)</option>
          <option value="grid" <?php echo $cur === 'grid' ? 'selected' : ''; ?>>Grid — all testimonials in rows</option>
        </select>
      <?php } elseif ($type === 'testimonials') { ?>
        <span>
          <textarea id="<?php echo $key; ?>" name="<?php echo $key; ?>" rows="6" maxlength="6000" placeholder="Great service from start to finish. | Jane D. | Kitchen remodel"><?php echo zenx_admin_e($cur); ?></textarea>
          <span class="zenx-note">One testimonial per line: Quote | Name | Detail. Detail is optional. Blank lines are ignored; up to 24 testimonials. The section stays hidden until it is turned on above and at least one testimonial is saved.</span>
        </span>
      <?php } elseif ($type === 'brandssource') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="featured" <?php echo $cur !== 'all' ? 'selected' : ''; ?>>Featured manufacturers only (default)</option>
          <option value="all" <?php echo $cur === 'all' ? 'selected' : ''; ?>>All brands with products, featured first</option>
        </select>
      <?php } elseif ($type === 'brandssort') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="featured" <?php echo $cur !== 'name' && $cur !== 'products' ? 'selected' : ''; ?>>Featured first, then A-Z (default)</option>
          <option value="name" <?php echo $cur === 'name' ? 'selected' : ''; ?>>A-Z within each section</option>
          <option value="products" <?php echo $cur === 'products' ? 'selected' : ''; ?>>Most products first within each section</option>
        </select>
      <?php } elseif ($type === 'badgeposition') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="bottom-left" <?php echo $cur !== 'bottom-right' ? 'selected' : ''; ?>>Bottom left</option>
          <option value="bottom-right" <?php echo $cur === 'bottom-right' ? 'selected' : ''; ?>>Bottom right</option>
        </select>
      <?php } elseif ($type === 'roomvoposition') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="middle-left" <?php echo $cur !== 'middle-right' && $cur !== 'bottom-left' && $cur !== 'bottom-right' ? 'selected' : ''; ?>>Middle left (default)</option>
          <option value="middle-right" <?php echo $cur === 'middle-right' ? 'selected' : ''; ?>>Middle right</option>
          <option value="bottom-left" <?php echo $cur === 'bottom-left' ? 'selected' : ''; ?>>Bottom left</option>
          <option value="bottom-right" <?php echo $cur === 'bottom-right' ? 'selected' : ''; ?>>Bottom right</option>
        </select>
      <?php } elseif ($type === 'utilityposition') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="below-banner" <?php echo $cur !== 'above-banner' && $cur !== 'below-nav' ? 'selected' : ''; ?>>Below top banner, above header (default)</option>
          <option value="above-banner" <?php echo $cur === 'above-banner' ? 'selected' : ''; ?>>Above top banner</option>
          <option value="below-nav" <?php echo $cur === 'below-nav' ? 'selected' : ''; ?>>Below main category menu</option>
        </select>
      <?php } elseif ($type === 'catalogcategories') { $zenxCatalogPicked = array_map('intval', array_filter(explode(',', (string)$cur), 'strlen')); ?>
        <span>
          <input type="hidden" name="zenx_catalog_categories_present" value="1">
          <input type="hidden" name="zenx_catalog_categories_json" value="">
          <span class="zenx-nav-checklist">
          <?php foreach (zenx_tpl_nav_items() as [$navLabel, $navId, $navStatus]) { if ((int)$navId === 0) continue; ?>
            <label><input type="checkbox" name="zenx_catalog_categories[]" data-zenx-pack="catalog" value="<?php echo (int)$navId; ?>" <?php echo in_array((int)$navId, $zenxCatalogPicked, true) ? 'checked' : ''; ?>> <?php echo zenx_admin_e($navLabel); ?><?php echo (int)$navStatus === 1 ? '' : ' (inactive category — will not show until enabled)'; ?></label>
          <?php } ?>
          </span>
          <span class="zenx-note">Ticked main categories appear as catalog download cards on the catalog page (and on the homepage only if that section is turned on). Each PDF includes that category and all its subcategories.</span>
        </span>
      <?php } elseif ($type === 'catalogchunk') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="100" <?php echo $cur === '100' ? 'selected' : ''; ?>>100 products per part — smallest files, most parts</option>
          <option value="250" <?php echo $cur !== '100' && $cur !== '500' ? 'selected' : ''; ?>>250 products per part (default)</option>
          <option value="500" <?php echo $cur === '500' ? 'selected' : ''; ?>>500 products per part — fewest parts, larger files</option>
        </select>
      <?php } elseif ($type === 'cataloggenerated') { ?>
        <span>
          <input type="text" id="<?php echo $key; ?>" name="<?php echo $key; ?>" value="<?php echo zenx_admin_e($cur); ?>" placeholder="<?php echo date('Y-m-d'); ?>">
          <span class="zenx-note">Shown on the homepage and in every PDF header. Use Refresh Catalog PDFs below after price changes; recommended weekly, for example Sundays after the sitemap rebuild.</span><br>
          <button type="submit" name="action" value="refresh_catalog" class="btn btn-success" data-zenx-set-tab="catalog-downloads"
            onclick="return confirm('Clear all cached catalog PDFs and set prices-as-of to today? PDFs regenerate on next download.')">Refresh Catalog PDFs</button>
        </span>
      <?php } elseif ($type === 'navcategories') { $zenxHidden = array_map('intval', array_filter(explode(',', (string)$cur), 'strlen')); ?>
        <span>
          <input type="hidden" name="zenx_nav_visible_present" value="1">
          <input type="hidden" name="zenx_nav_visible_json" value="">
          <span class="zenx-nav-checklist">
          <?php foreach (zenx_tpl_nav_items() as [$navLabel, $navId, $navStatus]) { ?>
            <label><input type="checkbox" name="zenx_nav_visible[]" data-zenx-pack="nav" value="<?php echo (int)$navId; ?>" <?php echo in_array((int)$navId, $zenxHidden, true) ? '' : 'checked'; ?>> <?php echo zenx_admin_e($navLabel); ?><?php echo (int)$navStatus === 1 ? '' : ' (inactive category)'; ?></label>
          <?php } ?>
          </span>
          <span class="zenx-note">Ticked categories show in the main menu and mobile menu. Unticking only hides the menu link. An inactive category will not appear until the category itself is enabled.</span>
        </span>
      <?php } elseif ($type === 'bannerfile') { $zenxBannerFile = zenx_mega_banner_current_file(); ?>
        <span>
          <?php if ($zenxBannerFile !== '' && is_file(zenx_logo_dir() . $zenxBannerFile)) { ?>
          <img src="<?php echo zenx_admin_e(zenx_logo_url($zenxBannerFile)); ?>" alt="" style="display:block;max-width:320px;height:auto;border-radius:8px;margin-bottom:8px">
          <span class="zenx-note">Current banner image: <?php echo zenx_admin_e($zenxBannerFile); ?></span><br>
          <label><input type="checkbox" name="zenx_mega_banner_remove" value="1"> Remove banner image on save</label><br>
          <?php } ?>
          <input type="file" name="zenx_mega_banner_upload" accept=".png,.jpg,.jpeg,.svg,.webp,image/png,image/jpeg,image/svg+xml,image/webp">
          <span class="zenx-note">PNG, JPG, SVG, or WebP, 2 MB or smaller. Uploading replaces the current banner image when you save.</span>
        </span>
      <?php } elseif ($type === 'megabanneroverrides') {
          $zenxOverrides = json_decode((string)$cur, true); if (!is_array($zenxOverrides)) $zenxOverrides = []; ?>
        <span class="zenx-banner-overrides">
          <input type="hidden" name="zenx_mega_banner_overrides_present" value="1">
          <input type="hidden" name="zenx_mega_banner_override_json" value="">
          <h3>Per-category banner overrides</h3>
          <p class="zenx-note">Leave a category on "Use global banner" to follow the settings above.
          Choose Off to hide the banner for that category only, or Side/Bottom with its own title, text, link, and image.
          Blank title/text/link/image fields fall back to the global banner.
          Products rail: show Featured, Best Sellers, On Sale (specials), or Custom picked products (type model numbers) from that category in the flyout side.</p>
          <?php foreach (zenx_tpl_nav_items() as [$navLabel, $navId]) {
              if ((int)$navId === 0) continue;
              $ov = is_array($zenxOverrides[(string)$navId] ?? null) ? $zenxOverrides[(string)$navId] : [];
              foreach (['title', 'text', 'link'] as $ovTextField) {
                  if (isset($ov[$ovTextField])) $ov[$ovTextField] = zenx_admin_decode_entities($ov[$ovTextField]);
              }
              $ovPosRaw = $ov['position'] ?? 'inherit';
              $ovPos = in_array($ovPosRaw, ['inherit', 'off', 'side', 'bottom'], true) ? $ovPosRaw : 'inherit';
          ?>
          <div class="zenx-banner-override">
            <strong><?php echo zenx_admin_e($navLabel); ?></strong>
            <div class="zenx-row"><label>Banner</label>
              <select name="zenx_mega_banner_override[<?php echo (int)$navId; ?>][position]" data-zenx-pack="mega" data-zenx-id="<?php echo (int)$navId; ?>" data-zenx-field="position">
                <option value="inherit" <?php echo $ovPos === 'inherit' ? 'selected' : ''; ?>>Use global banner</option>
                <option value="off" <?php echo $ovPos === 'off' ? 'selected' : ''; ?>>Off for <?php echo zenx_admin_e($navLabel); ?></option>
                <option value="side" <?php echo $ovPos === 'side' ? 'selected' : ''; ?>>Side</option>
                <option value="bottom" <?php echo $ovPos === 'bottom' ? 'selected' : ''; ?>>Bottom</option>
              </select></div>
            <div class="zenx-row"><label>Products</label>
              <select name="zenx_mega_banner_override[<?php echo (int)$navId; ?>][products]" data-zenx-pack="mega" data-zenx-id="<?php echo (int)$navId; ?>" data-zenx-field="products">
                <?php $ovProd = in_array(($ov['products'] ?? 'none'), ['none','featured','bestsellers','specials','custom'], true) ? ($ov['products'] ?? 'none') : 'none'; ?>
                <option value="none" <?php echo $ovProd === 'none' ? 'selected' : ''; ?>>No products</option>
                <option value="featured" <?php echo $ovProd === 'featured' ? 'selected' : ''; ?>>Featured products</option>
                <option value="bestsellers" <?php echo $ovProd === 'bestsellers' ? 'selected' : ''; ?>>Best sellers</option>
                <option value="specials" <?php echo $ovProd === 'specials' ? 'selected' : ''; ?>>On sale / specials</option>
                <option value="custom" <?php echo $ovProd === 'custom' ? 'selected' : ''; ?>>Custom picked (models below)</option>
              </select></div>
            <div class="zenx-row"><label>How many</label>
              <select name="zenx_mega_banner_override[<?php echo (int)$navId; ?>][products_count]" data-zenx-pack="mega" data-zenx-id="<?php echo (int)$navId; ?>" data-zenx-field="products_count">
                <?php foreach ([2,3,4] as $pc) { ?><option value="<?php echo $pc; ?>" <?php echo (int)($ov['products_count'] ?? 3) === $pc ? 'selected' : ''; ?>><?php echo $pc; ?></option><?php } ?>
              </select></div>
            <div class="zenx-row"><label>Products heading</label>
              <input type="text" name="zenx_mega_banner_override[<?php echo (int)$navId; ?>][products_title]" data-zenx-pack="mega" data-zenx-id="<?php echo (int)$navId; ?>" data-zenx-field="products_title" value="<?php echo zenx_admin_e($ov['products_title'] ?? ''); ?>" placeholder="Featured / Best Sellers / On Sale"></div>
            <div class="zenx-row"><label>Custom models</label>
              <input type="text" name="zenx_mega_banner_override[<?php echo (int)$navId; ?>][products_models]" data-zenx-pack="mega" data-zenx-id="<?php echo (int)$navId; ?>" data-zenx-field="products_models" value="<?php echo zenx_admin_e($ov['products_models'] ?? ''); ?>" placeholder="Model numbers, comma separated"></div>
            <div class="zenx-row"><label>Title</label>
              <input type="text" name="zenx_mega_banner_override[<?php echo (int)$navId; ?>][title]" data-zenx-pack="mega" data-zenx-id="<?php echo (int)$navId; ?>" data-zenx-field="title" value="<?php echo zenx_admin_e($ov['title'] ?? ''); ?>"></div>
            <div class="zenx-row"><label>Text</label>
              <input type="text" name="zenx_mega_banner_override[<?php echo (int)$navId; ?>][text]" data-zenx-pack="mega" data-zenx-id="<?php echo (int)$navId; ?>" data-zenx-field="text" value="<?php echo zenx_admin_e($ov['text'] ?? ''); ?>"></div>
            <div class="zenx-row"><label>Link</label>
              <input type="text" name="zenx_mega_banner_override[<?php echo (int)$navId; ?>][link]" data-zenx-pack="mega" data-zenx-id="<?php echo (int)$navId; ?>" data-zenx-field="link" value="<?php echo zenx_admin_e($ov['link'] ?? ''); ?>" placeholder="/page or https://..."></div>
            <div class="zenx-row"><label>Image</label>
              <span>
              <?php if (!empty($ov['image']) && is_file(zenx_logo_dir() . basename($ov['image']))) { ?>
                <img src="<?php echo zenx_admin_e(zenx_logo_url(basename($ov['image']))); ?>" alt="" style="display:block;max-width:240px;height:auto;border-radius:8px;margin-bottom:8px">
                <label><input type="checkbox" name="zenx_mega_banner_override[<?php echo (int)$navId; ?>][remove_image]" data-zenx-pack="mega" data-zenx-id="<?php echo (int)$navId; ?>" data-zenx-field="remove_image" value="1"> Remove image on save</label><br>
              <?php } ?>
              <input type="file" name="zenx_mega_banner_upload_<?php echo (int)$navId; ?>" accept=".png,.jpg,.jpeg,.svg,.webp,image/png,image/jpeg,image/svg+xml,image/webp">
              </span></div>
          </div>
          <?php } ?>
        </span>
      <?php } elseif ($type === 'calculator') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="auto" <?php echo $cur !== 'flooring' && $cur !== 'none' ? 'selected' : ''; ?>>Auto — all calculators, use category mode (default)</option>
          <option value="flooring" <?php echo $cur === 'flooring' ? 'selected' : ''; ?>>Area only — area calculators only, hide the other calculator modes</option>
          <option value="none" <?php echo $cur === 'none' ? 'selected' : ''; ?>>None — turn all calculators off</option>
        </select>
      <?php } elseif ($type === 'producttabs') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="bottom" <?php echo $cur !== 'accordion' && $cur !== 'vertical' ? 'selected' : ''; ?>>Bottom — full-width tabs under the product (default)</option>
          <option value="accordion" <?php echo $cur === 'accordion' ? 'selected' : ''; ?>>Accordion — underneath pricing / Add to Cart</option>
          <option value="vertical" <?php echo $cur === 'vertical' ? 'selected' : ''; ?>>Vertical — tabs down the left side</option>
        </select>
      <?php } elseif ($type === 'prevnextposition') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="both" <?php echo $cur !== 'top' && $cur !== 'bottom' ? 'selected' : ''; ?>>Both — top and bottom of the product page (default)</option>
          <option value="top" <?php echo $cur === 'top' ? 'selected' : ''; ?>>Top only — above the product</option>
          <option value="bottom" <?php echo $cur === 'bottom' ? 'selected' : ''; ?>>Bottom only — below the product</option>
        </select>
      <?php } elseif ($type === 'imagestyle') {
          $zenxImageStyles = [
              'zen-default' => ['Zen Cart Default', 'Main picture plus additional-picture thumbnails. Clicking opens the larger picture; no slider, lightbox, or hover zoom.'],
              'lightbox' => ['Lightbox', 'Main picture plus thumbnails. Clicking opens the full-screen lightbox gallery; no slider or hover zoom.'],
              'slider-lightbox' => ['Slider + Lightbox', 'Swipe or arrow through pictures and videos, with thumbnails and full-screen lightbox. No hover zoom.'],
              'slider-zoom-lightbox' => ['Slider + Hover Zoom + Lightbox', 'Current style: slider and thumbnails, hover to zoom on desktop, click for full-screen lightbox.'],
              'elevate-vertical' => ['Elevate Zoom Classic Vertical', 'Vertical thumbnails on the left, magnifying lens with a zoom pane beside the picture, click for full-screen lightbox.'],
              'elevate-horizontal' => ['Elevate Zoom Classic Horizontal', 'Horizontal thumbnails below, magnifying lens with a zoom pane beside the picture, click for full-screen lightbox.'],
          ];
          if (!isset($zenxImageStyles[$cur])) {
              $zenxOldSlider = zenx_current('ZENX_TPL_IMG_SLIDER', '1') === '1';
              $zenxOldLightbox = zenx_current('ZENX_TPL_IMG_LIGHTBOX', '1') === '1';
              $zenxOldZoom = zenx_current('ZENX_TPL_IMG_HOVER_ZOOM', '1') === '1';
              $cur = ($zenxOldSlider && $zenxOldLightbox && $zenxOldZoom) ? 'slider-zoom-lightbox'
                  : (($zenxOldSlider && $zenxOldLightbox) ? 'slider-lightbox'
                  : ((!$zenxOldSlider && $zenxOldLightbox) ? 'lightbox' : 'zen-default'));
          }
      ?>
        <span class="zenx-image-style-options" role="radiogroup" aria-label="Product image style">
          <?php foreach ($zenxImageStyles as $zenxStyleValue => [$zenxStyleLabel, $zenxStyleHelp]) { ?>
          <label class="zenx-image-style-option">
            <input type="radio" id="<?php echo $key . '_' . strtoupper(str_replace('-', '_', $zenxStyleValue)); ?>"
                   name="<?php echo $key; ?>" value="<?php echo zenx_admin_e($zenxStyleValue); ?>"
                   <?php echo $cur === $zenxStyleValue ? 'checked' : ''; ?>>
            <span><strong><?php echo zenx_admin_e($zenxStyleLabel); ?></strong>
            <span class="zenx-note"><?php echo zenx_admin_e($zenxStyleHelp); ?></span></span>
          </label>
          <?php } ?>
        </span>
      <?php } elseif ($type === 'thumbposition') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <option value="bottom" <?php echo $cur !== 'left' && $cur !== 'right' ? 'selected' : ''; ?>>Bottom — horizontal strip under the main picture (default)</option>
          <option value="left" <?php echo $cur === 'left' ? 'selected' : ''; ?>>Left — vertical strip beside the main picture</option>
          <option value="right" <?php echo $cur === 'right' ? 'selected' : ''; ?>>Right — vertical strip beside the main picture</option>
        </select>
        <span class="zenx-note">On phones, left and right thumbnails move below the main picture in a horizontal strip.</span>
      <?php } elseif ($type === 'font') { ?>
        <select id="<?php echo $key; ?>" name="<?php echo $key; ?>">
          <?php foreach ($fonts as $v => $fontLabel) { ?><option value="<?php echo zenx_admin_e($v); ?>" <?php echo $cur === $v ? 'selected' : ''; ?>><?php echo zenx_admin_e($fontLabel); ?></option><?php } ?>
        </select>
      <?php } elseif ($type === 'textarea') { ?>
        <span>
          <textarea id="<?php echo $key; ?>" name="<?php echo $key; ?>" maxlength="1000"><?php echo zenx_admin_e($cur); ?></textarea>
          <?php if ($key === 'ZENX_TPL_SHIPPING_NOTE_TEXT') { ?><span class="zenx-note">Plain text only &mdash; HTML typed here shows as text, not markup. Use {phone} for the linked call-us number and {contact} for a linked &ldquo;contact us&rdquo;. Blank uses the default wording. With no phone number set anywhere, the {phone} part is removed cleanly.</span><?php } ?>
          <?php if ($key === 'ZENX_TPL_UTILITY_MESSAGES') { ?><span class="zenx-note">One welcome message per line. The first line shows first; turn rotation on to cycle through them every few seconds. Blank hides the welcome text.</span><?php } ?>
          <?php if ($key === 'ZENX_TPL_SEARCH_PLACEHOLDER_PHRASES') { ?><span class="zenx-note">One phrase per line, typed out in the header search box like the live site. It pauses while a shopper is focused on or typing in the search box. With rotation off, or only one phrase, that phrase stays as the placeholder. Blank uses the default phrases.</span><?php } ?>
          <?php if ($key === 'ZENX_TPL_UTILITY_BUTTON_LINKS') { ?><span class="zenx-note">Optional button links shown in the second top banner before Resources, one per line as Label | URL — for example: Sale | /specials. Relative paths, #anchors, and https:// links are accepted. Blank shows no buttons.</span><?php } ?>
          <?php if ($key === 'ZENX_TPL_UTILITY_RESOURCES_LINKS' || $key === 'ZENX_TPL_UTILITY_CUSTOMER_LINKS') { ?><span class="zenx-note">Optional extra links, one per line as Label | URL — for example: Installation Videos | /faq. Relative paths, #anchors, and https:// links are accepted.</span><?php } ?>
        </span>
      <?php } elseif ($type === 'phone') { ?>
        <span>
          <input type="tel" id="<?php echo $key; ?>" name="<?php echo $key; ?>" value="<?php echo zenx_admin_e($cur); ?>"
            maxlength="32" autocomplete="tel" inputmode="tel"
            placeholder="Leave blank to use the Store phone"
            aria-describedby="<?php echo $key; ?>-note">
          <span class="zenx-note zenx-phone-note" id="<?php echo $key; ?>-note">Optional. Shown in every &ldquo;call us&rdquo; section (product help, footer message, Call for Price, home page banner, pop-up cart, Quick View, catalog downloads, shipping estimator) when they should use a different number from the header, which keeps the Store phone. Leave blank to use the Store phone above; if that is blank too, the customer-service / store telephone from Configuration &gt; My Store is used. Digits and + ( ) - . spaces only, no letters or extension.</span>
        </span>
      <?php } elseif ($type === 'secret' || $type === 'ga4id') { ?>
        <input type="password" id="<?php echo $key; ?>" name="<?php echo $key; ?>" value="" autocomplete="new-password"
          placeholder="<?php echo $cur !== '' ? 'Saved — leave blank to keep, type to replace' : 'Not set'; ?>">
      <?php } else { ?>
        <input type="text" id="<?php echo $key; ?>" name="<?php echo $key; ?>" value="<?php echo zenx_admin_e($cur); ?>">
      <?php } ?>
    </div>
    <?php } ?>
  </section>
  <?php } ?>
  </div>
</div>
<div class="zenx-savebar">
  <button type="submit" name="action" value="save" class="btn btn-primary">Save Settings</button>
  <button type="submit" name="action" value="test_recaptcha" class="btn btn-default" data-zenx-set-tab="recaptcha">Save + Test reCAPTCHA Keys</button>
  <button type="submit" name="action" value="reset" class="btn btn-warning"
    onclick="return confirm('Reset fonts, colors, features, banner, header and map to defaults? Secret keys are kept unless you tick the box below.')">Reset to Defaults</button>
  <label><input type="checkbox" name="clear_secrets" value="1"> also clear saved secret keys on reset</label>
</div>
</form>
</div>
<script>
(function(){
  var tabs=Array.prototype.slice.call(document.querySelectorAll('[data-zenx-tab]'));
  var panels=Array.prototype.slice.call(document.querySelectorAll('.zenx-panel'));
  var activeInput=document.getElementById('zenxActiveTab');
  var recaptchaStarted=false;
  function renderRecaptcha(){
    var widget=document.getElementById('zenxRecaptchaWidget');
    if(!widget || recaptchaStarted) return;
    recaptchaStarted=true;
    window.zenxRecaptchaOnload=function(){
      if(window.grecaptcha && !widget.hasChildNodes()){
        window.grecaptcha.render(widget,{sitekey:widget.getAttribute('data-sitekey')});
      }
    };
    var script=document.createElement('script');
    script.src='https://www.google.com/recaptcha/api.js?onload=zenxRecaptchaOnload&render=explicit';
    script.async=true; script.defer=true;
    document.head.appendChild(script);
  }
  function activateTab(slug,focus){
    var found=false;
    tabs.forEach(function(tab){
      var selected=tab.getAttribute('data-zenx-tab')===slug;
      if(selected) found=true;
      tab.setAttribute('aria-selected',selected?'true':'false');
      tab.tabIndex=selected?0:-1;
      if(selected && focus) tab.focus();
    });
    if(!found) slug='general';
    panels.forEach(function(panel){
      panel.classList.toggle('is-active',panel.id==='zenx-panel-'+slug);
    });
    if(activeInput) activeInput.value=slug;
    if(window.history && window.history.replaceState){
      window.history.replaceState(null,'',window.location.pathname+window.location.search+'#'+slug);
    }
    if(slug==='recaptcha') renderRecaptcha();
  }
  tabs.forEach(function(tab,index){
    tab.addEventListener('click',function(){activateTab(tab.getAttribute('data-zenx-tab'),false);});
    tab.addEventListener('keydown',function(event){
      var next=null;
      if(event.key==='ArrowDown' || event.key==='ArrowRight') next=(index+1)%tabs.length;
      else if(event.key==='ArrowUp' || event.key==='ArrowLeft') next=(index-1+tabs.length)%tabs.length;
      else if(event.key==='Home') next=0;
      else if(event.key==='End') next=tabs.length-1;
      if(next!==null){event.preventDefault();activateTab(tabs[next].getAttribute('data-zenx-tab'),true);}
    });
  });
  document.querySelectorAll('[data-zenx-set-tab]').forEach(function(button){
    button.addEventListener('click',function(){
      if(activeInput) activeInput.value=button.getAttribute('data-zenx-set-tab');
    });
  });
  var tablist=document.querySelector('.zenx-tab-nav');
  function syncOrientation(){
    if(tablist) tablist.setAttribute('aria-orientation',window.matchMedia('(max-width:900px)').matches?'horizontal':'vertical');
  }
  window.addEventListener('resize',syncOrientation); syncOrientation();
  var initial=activeInput?activeInput.value:'general';
  var hash=window.location.hash.replace('#','');
  if(tabs.some(function(tab){return tab.getAttribute('data-zenx-tab')===hash;})) initial=hash;
  activateTab(initial,false);
  function pv(){
    var g=function(id){var e=document.getElementById(id);return e?e.value:''};
    var head=document.getElementById('zenxPvHead'),body=document.getElementById('zenxPvBody'),
        btn=document.getElementById('zenxPvBtn'),link=document.getElementById('zenxPvLink'),sale=document.getElementById('zenxPvSale'),mega=document.getElementById('zenxPvMega'),
        box=document.getElementById('zenxPreview');
    var hf=g('ZENX_TPL_FONT_HEADING'),bf=g('ZENX_TPL_FONT_BODY');
    head.style.fontFamily=hf==='system'?'inherit':("'"+hf+"',sans-serif");
    body.style.fontFamily=bf==='system'?'inherit':("'"+bf+"',sans-serif");
    body.style.fontSize=(g('ZENX_TPL_FONT_SIZE_BASE')||16)+'px';
    var layoutRadio=document.querySelector('input[name="ZENX_TPL_LAYOUT_MODE"]:checked');
    var layout=layoutRadio && layoutRadio.value==='boxed'?'boxed':'wide';
    var layoutCurrent=document.getElementById('zenxLayoutCurrent');
    if(layoutCurrent) layoutCurrent.textContent=layout==='boxed'?'Boxed — centered, 1200px max':'Wide — full width (default)';
    box.style.maxWidth=layout==='boxed'?'720px':'none';box.style.marginLeft=layout==='boxed'?'auto':'0';box.style.marginRight=layout==='boxed'?'auto':'0';
    document.getElementById('zenxPvLayout').textContent=layout==='boxed'?'Boxed layout (1200px)':'Wide layout';
    box.style.background=g('ZENX_TPL_COLOR_HEADER_BG');head.style.color=g('ZENX_TPL_COLOR_HEADER_TEXT');
    if(mega){mega.style.background=g('ZENX_TPL_COLOR_MEGA_MENU_BG');mega.style.color=g('ZENX_TPL_COLOR_MEGA_MENU_TEXT');}
    btn.style.background=g('ZENX_TPL_COLOR_BUTTON_BG');btn.style.color=g('ZENX_TPL_COLOR_BUTTON_TEXT');
    link.style.color=g('ZENX_TPL_COLOR_LINK');sale.style.background=g('ZENX_TPL_COLOR_SALE_BADGE');
    var crumb=document.getElementById('zenxCrumbPreview');
    if(crumb){
      var styleRadio=document.querySelector('input[name="ZENX_TPL_BREADCRUMB_STYLE"]:checked');
      var cstyle=styleRadio?styleRadio.value:'simple';
      crumb.className='zenx-breadcrumb zenx-breadcrumb--'+cstyle;
      crumb.style.setProperty('--zenx-crumb-link',g('ZENX_TPL_BREADCRUMB_COLOR_LINK')||'#1f6fb2');
      crumb.style.setProperty('--zenx-crumb-text',g('ZENX_TPL_BREADCRUMB_COLOR_TEXT')||'#6c757d');
      crumb.style.setProperty('--zenx-crumb-bg',g('ZENX_TPL_BREADCRUMB_COLOR_BG')||'#eef4fa');
      crumb.style.setProperty('--zenx-crumb-sep',g('ZENX_TPL_BREADCRUMB_COLOR_SEPARATOR')||'#adb5bd');
      var csize=parseInt(g('ZENX_TPL_BREADCRUMB_SIZE'),10);if(!(csize>=11&&csize<=20))csize=14;
      crumb.style.setProperty('--zenx-crumb-size',csize+'px');
      var sepMap={chevron:'›',slash:'/',arrow:'→',dot:'•',pipe:'|',none:''};
      var sepChoice=g('ZENX_TPL_BREADCRUMB_SEPARATOR')||'auto';
      var sep=sepChoice==='auto'?(cstyle==='slash'?'/':'›'):(sepMap[sepChoice]||'›');
      if(cstyle==='chevron')sep='';
      crumb.querySelectorAll('.zenx-crumb-sep').forEach(function(el){el.textContent=sep;el.style.display=sep===''?'none':'';});
      var homeIcon=document.getElementById('ZENX_TPL_BREADCRUMB_HOME_ICON');
      var homeSpan=crumb.querySelector('.zenx-crumb-home');
      if(homeSpan)homeSpan.hidden=!(homeIcon&&homeIcon.checked);
    }
  }
  document.querySelectorAll('[data-zenx-color]').forEach(function(c){
    var t=document.querySelector('[data-zenx-color-text="'+c.id+'"]');
    c.addEventListener('input',function(){if(t)t.value=c.value;pv();});
    if(t)t.addEventListener('input',function(){if(/^#[0-9a-fA-F]{6}$/.test(t.value)){c.value=t.value;pv();}});
  });
  document.querySelectorAll('.zenx-set select,.zenx-set input').forEach(function(e){e.addEventListener('change',pv);e.addEventListener('input',pv);});
  document.querySelectorAll('.zenx-style-group').forEach(function(group){
    group.addEventListener('change',function(){
      var checked=group.querySelector('input[type=radio]:checked');
      var current=group.querySelector('.zenx-layout-current');
      if(checked&&current){
        var label=checked.closest('label');
        var strong=label?label.querySelector('strong'):null;
        if(strong) current.textContent=strong.textContent;
      }
    });
  });
  pv();
  // Pack category-sized groups into one JSON field each so stores
  // with many main categories stay under PHP's max_input_vars.
  var form=document.querySelector('.zenx-set form');
  if(form) form.addEventListener('submit',function(){
    function packList(kind,field){
      var boxes=form.querySelectorAll('[data-zenx-pack="'+kind+'"]');
      var hidden=form.querySelector('[name="'+field+'"]');
      if(!boxes.length||!hidden) return;
      var picked=[];
      boxes.forEach(function(box){ if(box.checked) picked.push(parseInt(box.value,10)); box.disabled=true; });
      hidden.value=JSON.stringify(picked);
    }
    function packRows(kind,field,keyAttr){
      var inputs=form.querySelectorAll('[data-zenx-pack="'+kind+'"]');
      var hidden=form.querySelector('[name="'+field+'"]');
      if(!inputs.length||!hidden) return;
      var rows={};
      inputs.forEach(function(input){
        var key=input.getAttribute(keyAttr);
        if(!rows[key]) rows[key]={};
        if(input.type==='checkbox'){ if(input.checked) rows[key][input.getAttribute('data-zenx-field')]='1'; }
        else rows[key][input.getAttribute('data-zenx-field')]=input.value;
        input.disabled=true;
      });
      hidden.value=JSON.stringify(rows);
    }
    packList('nav','zenx_nav_visible_json');
    packList('catalog','zenx_catalog_categories_json');
    packRows('mega','zenx_mega_banner_override_json','data-zenx-id');
    packRows('hero','zenx_home_slides_json','data-zenx-index');
  });
})();
</script>
<?php require DIR_WS_INCLUDES . 'footer.php'; ?>
</body>
</html>
<?php require DIR_WS_INCLUDES . 'application_bottom.php'; ?>
