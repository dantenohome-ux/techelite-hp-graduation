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

/**
 * 郵便番号・電話・FAX の形式チェック。
 * 半角の数字と半角のハイフンだけを許し、桁数が合わないものは保存できない。
 *   郵便番号：231-0015（3桁-4桁）
 *   電話・FAX：045-123-4567（市外局番・市内局番・番号。数字は、全部で10桁か11桁。0120 や 050 も可）
 * 返すメッセージは、ACF が HTML として出すため、「<」「>」を含めない。
 */
function hk_acf_validate_format($valid, $value, $kind) {
    if ($valid !== true || $value === '' || $value === null) {
        return $valid;
    }
    $value   = (string) $value;
    $example = $kind === 'zip' ? '231-0015' : '045-123-4567';
    if (preg_match('/[^\x21-\x7E]/', $value)) {
        return '全角の文字や空白が含まれています。半角の数字と半角のハイフンだけで、入力してください。例：' . $example;
    }
    if ($kind === 'zip') {
        $ok = preg_match('/^[0-9]{3}-[0-9]{4}$/', $value) === 1;
    } else {
        $digits = strlen(str_replace('-', '', $value));
        $ok     = preg_match('/^0[0-9]{1,4}-[0-9]{1,4}-[0-9]{3,4}$/', $value) === 1 && ($digits === 10 || $digits === 11);
    }
    if (!$ok) {
        return $kind === 'zip'
            ? '郵便番号の形式が正しくありません（3桁-4桁）。例：' . $example
            : '桁数か、ハイフンの位置が正しくありません（数字は10桁か11桁）。例：' . $example;
    }
    return $valid;
}
function hk_acf_validate_zip($valid, $value) {
    return hk_acf_validate_format($valid, $value, 'zip');
}
function hk_acf_validate_phone($valid, $value) {
    return hk_acf_validate_format($valid, $value, 'phone');
}
add_filter('acf/validate_value/key=field_hk_office_zip', 'hk_acf_validate_zip', 10, 2);
add_filter('acf/validate_value/key=field_hk_office_tel', 'hk_acf_validate_phone', 10, 2);
add_filter('acf/validate_value/key=field_hk_office_fax', 'hk_acf_validate_phone', 10, 2);

/**
 * よくあるご質問の入力場所を、固定ページから「サイト共通情報」の E に移したため、
 * 固定ページに入力済みの質問と回答を、一度だけ、サイト共通情報へ写す。
 * 写すのは、サイト共通情報の側がまだ空のときだけ（すでに入力済みなら、何もしない）。
 */
function hk_acf_migrate_faqs() {
    if (!function_exists('get_field') || !function_exists('update_field') || !current_user_can('manage_options') || get_option('hk_faqs_migrated')) {
        return;
    }
    $page = get_page_by_path('faq');
    if ($page && !get_field('faqs', 'option', false)) {
        $rows = get_field('faqs', $page->ID, false);
        if (is_array($rows) && $rows) {
            update_field('faqs', $rows, 'option');
        }
    }
    update_option('hk_faqs_migrated', 1, false);
}
add_action('admin_init', 'hk_acf_migrate_faqs');
