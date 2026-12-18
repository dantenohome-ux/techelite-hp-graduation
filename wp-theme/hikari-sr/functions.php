<?php
/**
 * ひかり社会保険労務士事務所 テーマ functions
 */
if (!defined('ABSPATH')) {
    exit;
}

define('HK_VERSION', '0.1.0');
define('HK_TOP_NEWS_COUNT', 3); // TOPに出すお知らせ件数（設計書 §4）

require_once get_template_directory() . '/inc/defaults.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/acf-options.php';
require_once get_template_directory() . '/inc/contact-form.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/admin.php';
require_once get_template_directory() . '/inc/phrase-guard.php';

/**
 * テーマの基本設定
 */
function hk_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_image_size('card', 700, 360, true); // コラムのカード用サムネイル（設計書 §5）
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'global' => 'グローバルナビ',
        'footer' => 'フッターナビ',
    ]);
}
add_action('after_setup_theme', 'hk_setup');

/**
 * 画像は WebP に変換（設計書 §12）。アップロードした JPEG・PNG の各サイズを WebP で作る。
 * 元の画像はそのまま残る。サーバーが WebP に対応していないときは、元の形式のまま。
 */
add_filter('image_editor_output_format', function ($formats) {
    $formats['image/jpeg'] = 'image/webp';
    $formats['image/png']  = 'image/webp';
    return $formats;
});

/**
 * CSS・JS の読み込み（wp_enqueue）
 */
function hk_enqueue_assets() {
    wp_enqueue_style(
        'hk-fonts',
        'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&family=Zen+Kaku+Gothic+New:wght@500;700&display=swap',
        [],
        null
    );
    wp_enqueue_style('hk-style', get_stylesheet_uri(), ['hk-fonts'], HK_VERSION);
    wp_enqueue_script('hk-main', get_template_directory_uri() . '/assets/js/main.js', [], HK_VERSION, true);
}
add_action('wp_enqueue_scripts', 'hk_enqueue_assets');

/**
 * Google Fonts の CSS を、画面の表示をじゃましない読み込みにする。
 * 通常の <link rel="stylesheet"> は、読み込み・解析が終わるまで画面を表示しない（render-blocking）。
 * media="print" で先に読み込み、読み込み後に media="all" へ切り替える。JS が使えない環境では、<noscript> で通常どおり読み込む。
 * 文字は、読み込めるまで代わりの書体で表示される（URL の display=swap）。
 */
function hk_fonts_non_blocking($html, $handle) {
    if ($handle !== 'hk-fonts') {
        return $html;
    }
    $async = str_replace("media='all'", "media='print' onload=\"this.media='all'\"", $html);
    // <noscript> 側は id を外す（同じ id が2つになり、HTML 検証で指摘されるため）
    $fallback = str_replace(" id='" . $handle . "-css'", '', $html);
    return $async . '<noscript>' . $fallback . '</noscript>' . "\n";
}
add_filter('style_loader_tag', 'hk_fonts_non_blocking', 10, 2);

/**
 * Google Fonts への preconnect
 */
function hk_resource_hints($urls, $relation_type) {
    if ($relation_type === 'preconnect') {
        $urls[] = ['href' => 'https://fonts.googleapis.com'];
        $urls[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous'];
    }
    return $urls;
}
add_filter('wp_resource_hints', 'hk_resource_hints', 10, 2);

/**
 * 日付別・投稿者別のアーカイブは使わない（導線がなく、専用テンプレートも持たないため）。
 * アクセスされたらコラム一覧へ移動する。
 */
function hk_redirect_unused_archives() {
    if (is_date() || is_author()) {
        wp_safe_redirect(hk_column_url(), 301);
        exit;
    }
}
add_action('template_redirect', 'hk_redirect_unused_archives');
