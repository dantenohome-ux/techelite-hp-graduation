<?php
/**
 * ACF の設定（設計書 §6）
 *
 * ・Options ページ「サイト共通情報」の登録
 * ・固定ページを slug で指定する表示ルール（ページ ID は環境ごとに変わるため）
 * ・入力値のチェック
 *
 * フィールドグループ本体は acf-json/ に保存（ACF が自動で読み込む）。
 * ACF PRO が無い環境では、ここの処理は動かず、defaults.php の既定値で表示される。
 */
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Options ページ「サイト共通情報」
 * manage_options 権限（管理者）のみ表示されるため、投稿者（有資格スタッフ）には出ない。
 */
function hk_acf_options_page() {
    if (!function_exists('acf_add_options_page')) {
        return;
    }
    acf_add_options_page([
        'page_title' => 'サイト共通情報',
        'menu_title' => 'サイト共通情報',
        'menu_slug'  => 'site-info',
        'capability' => 'manage_options',
        'position'   => 4,
        'icon_url'   => 'dashicons-building',
        'redirect'   => false,
    ]);
}
add_action('acf/init', 'hk_acf_options_page');

/**
 * 表示ルール「固定ページ（スラッグ）」を追加する。
 * 標準の「ページ」ルールは ID 指定のため、環境が変わると外れてしまう。
 */
function hk_acf_rule_types($choices) {
    $choices['ページ']['hk_page_slug'] = '固定ページ（スラッグ）';
    return $choices;
}
add_filter('acf/location/rule_types', 'hk_acf_rule_types');

function hk_acf_rule_values($choices) {
    return [
        'about' => '事務所案内（about）',
        'voice' => 'お客様の声（voice）',
        'faq'   => 'よくあるご質問（faq）',
    ];
}
add_filter('acf/location/rule_values/hk_page_slug', 'hk_acf_rule_values');

function hk_acf_rule_match($result, $rule, $screen) {
    $post_id = isset($screen['post_id']) ? (int) $screen['post_id'] : 0;
    $post    = $post_id ? get_post($post_id) : null;
    if (!$post || $post->post_type !== 'page') {
        return false;
    }
    $match = ($post->post_name === $rule['value']);
    return ($rule['operator'] === '!=') ? !$match : $match;
}
add_filter('acf/location/rule_match/hk_page_slug', 'hk_acf_rule_match', 10, 3);

/**
 * 支給決定件数は、申請件数以下であること（設計書 §6.1 グループB）
 */
function hk_acf_validate_granted($valid, $value) {
    if ($valid !== true || $value === '' || $value === null) {
        return $valid;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Missing -- ACF が nonce を検証済みの保存処理の中で呼ばれる
    $applied = isset($_POST['acf']['field_hk_stat_applied']) ? (int) $_POST['acf']['field_hk_stat_applied'] : null;
    if ($applied !== null && (int) $value > $applied) {
        return '支給決定件数は、申請件数以下の数字を入力してください。';
    }
    return $valid;
}
add_filter('acf/validate_value/key=field_hk_stat_granted', 'hk_acf_validate_granted', 10, 2);

/**
 * 地図は、Google マップの「地図を埋め込む」のコード（iframe）であること。
 */
function hk_acf_validate_map($valid, $value) {
    if ($valid !== true || $value === '' || $value === null) {
        return $valid;
    }
    if (hk_map_embed_src((string) $value) === '') {
        return 'Google マップの「地図を埋め込む」で出る、&lt;iframe …&gt; で始まるコードを、そのまま貼り付けてください。';
    }
    return $valid;
}
add_filter('acf/validate_value/key=field_hk_office_map', 'hk_acf_validate_map', 10, 2);
