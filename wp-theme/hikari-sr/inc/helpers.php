<?php
/**
 * 共通ヘルパー
 */
if (!defined('ABSPATH')) {
    exit;
}

/**
 * サイト共通情報（ACF Options）を取得。未導入・未入力なら既定値。
 */
function hk_opt($name) {
    $value = function_exists('get_field') ? get_field($name, 'option') : null;
    if ($value === null || $value === '' || $value === false) {
        $defaults = hk_defaults();
        return $defaults[$name] ?? '';
    }
    return $value;
}

/**
 * 固定ページ等のACFフィールドを取得（未導入・未入力なら $fallback）。
 */
function hk_field($name, $post_id = false, $fallback = '') {
    $value = function_exists('get_field') ? get_field($name, $post_id) : null;
    return ($value === null || $value === '' || $value === false) ? $fallback : $value;
}

/**
 * 料金の整形。3桁区切り＋単位。例：hk_price('price_rules') → 150,000円〜（税別）
 * テンプレートに数字を直書きしないための関数。
 */
function hk_price($key, $with_tax_note = true) {
    $n = hk_opt($key);
    if (!is_numeric($n)) {
        return '';
    }
    if ($key === 'price_subsidy_rate') {
        return number_format_i18n((float) $n) . '%';
    }
    $text = number_format_i18n((float) $n) . '円';
    if ($key === 'price_advisor' || $key === 'price_rules') {
        $text .= '〜';
    }
    if ($with_tax_note) {
        $text .= '（税別）';
    }
    return $text;
}

/**
 * 電話番号を tel: リンク用に整形（ハイフン・空白を除去）。
 */
function hk_tel_href($tel) {
    return 'tel:' . preg_replace('/[^0-9+]/', '', (string) $tel);
}

/**
 * お問い合わせページのURL。
 */
function hk_contact_url() {
    return home_url('/contact/');
}

/**
 * テーマ内パーツを読み込む（parts/xxx.php）。
 */
function hk_part($name, $args = []) {
    get_template_part('parts/' . $name, null, $args);
}

/**
 * ナビ項目の既定（メニュー未設定時のフォールバック）。
 * $location: 'global' | 'footer'
 */
function hk_fallback_menu($location = 'global') {
    $items = hk_default_menu();
    if ($location === 'footer') {
        $items[] = ['プライバシーポリシー', '/privacy/'];
    }
    echo '<ul class="' . esc_attr($location) . '-nav__list">';
    foreach ($items as $item) {
        $url   = home_url($item[1]);
        $class = ($item[1] === '/contact/' && $location === 'global') ? ' is-cta' : '';
        printf(
            '<li class="menu-item%s"><a href="%s">%s</a></li>',
            esc_attr($class),
            esc_url($url),
            esc_html($item[0])
        );
    }
    echo '</ul>';
}

/**
 * 「お問い合わせ」へのメニュー項目に CTA クラスを自動付与。
 */
function hk_menu_cta_class($classes, $item) {
    $path = wp_parse_url($item->url, PHP_URL_PATH);
    if ($path && untrailingslashit($path) === untrailingslashit(wp_parse_url(hk_contact_url(), PHP_URL_PATH))) {
        $classes[] = 'is-cta';
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'hk_menu_cta_class', 10, 2);
