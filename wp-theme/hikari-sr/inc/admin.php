<?php
/**
 * 管理画面まわり
 * 標準の「投稿」を「コラム」として使う（設計書 §5）。
 */
if (!defined('ABSPATH')) {
    exit;
}

/**
 * 投稿タイプ post の表示名を「コラム」に変更（register_post_type_args フィルタ）
 */
function hk_rename_post_type($args, $post_type) {
    if ($post_type !== 'post') {
        return $args;
    }
    $args['labels'] = array_merge((array) ($args['labels'] ?? []), [
        'name'               => 'コラム',
        'singular_name'      => 'コラム',
        'menu_name'          => 'コラム',
        'name_admin_bar'     => 'コラム',
        'add_new'            => '新規追加',
        'add_new_item'       => '新しいコラムを追加',
        'edit_item'          => 'コラムを編集',
        'new_item'           => '新しいコラム',
        'view_item'          => 'コラムを表示',
        'view_items'         => 'コラムを表示',
        'search_items'       => 'コラムを検索',
        'not_found'          => 'コラムが見つかりませんでした。',
        'not_found_in_trash' => 'ゴミ箱にコラムはありません。',
        'all_items'          => 'コラム一覧',
        'archives'           => 'コラム一覧',
    ]);
    return $args;
}
add_filter('register_post_type_args', 'hk_rename_post_type', 10, 2);

/**
 * タグは使わない（カテゴリのみ）。管理画面・投稿編集から外す。
 */
function hk_disable_tags() {
    unregister_taxonomy_for_object_type('post_tag', 'post');
}
add_action('init', 'hk_disable_tags');

/**
 * 制作側のアカウントか。制作側は、管理画面のメニューをすべて使える。
 * 既定は「admin」。wp-config.php で HK_DEVELOPERS（ログイン名の配列）を定義すると差し替えられる。
 */
function hk_is_developer($user = null) {
    $user = $user ?: wp_get_current_user();
    if (!$user || !$user->exists()) {
        return false;
    }
    $logins = defined('HK_DEVELOPERS') ? (array) HK_DEVELOPERS : ['admin'];
    return in_array($user->user_login, apply_filters('hk_developer_logins', $logins), true);
}

/**
 * 所長（制作側以外）の管理画面から、不要なメニューを外して誤操作を防ぐ（設計書 §10）。
 * 外すのは表示だけで、権限は変えない。制作側は URL で直接開ける。
 * お問い合わせデータ（MW WP Form の保存データ）だけは、所長が見られるよう独立したメニューにする。
 */
function hk_cleanup_admin_menu() {
    if (hk_is_developer()) {
        return;
    }
    foreach ([
        'edit-comments.php',                      // コメント（使わない）
        'themes.php',                             // 外観
        'plugins.php',                            // プラグイン
        'tools.php',                              // ツール
        'options-general.php',                    // 設定
        'edit.php?post_type=mw-wp-form',          // MW WP Form（フォームの設定は制作側のみ）
        'edit.php?post_type=acf-field-group',     // ACF（フィールドの設定は制作側のみ）
    ] as $slug) {
        remove_menu_page($slug);
    }
    if (post_type_exists('mw-wp-form')) {
        add_menu_page('お問い合わせデータ', 'お問い合わせデータ', 'manage_options', 'admin.php?page=mw-wp-form-save-data', '', 'dashicons-email-alt', 26);
    }
}
add_action('admin_menu', 'hk_cleanup_admin_menu', 999);

/**
 * ダッシュボードのうち、事務所の運用に関係のない枠（WordPress ニュース・クイックドラフト・ようこそ）を外す。
 */
function hk_cleanup_dashboard() {
    remove_action('welcome_panel', 'wp_welcome_panel');
    remove_meta_box('dashboard_primary', 'dashboard', 'side');
    remove_meta_box('dashboard_quick_press', 'dashboard', 'side');
}
add_action('wp_dashboard_setup', 'hk_cleanup_dashboard');

/**
 * 固定ページの削除（ゴミ箱への移動を含む）を、制作側以外にはさせない。
 * トップ・お問い合わせ（入力・確認・完了）などを消すと、サイトやフォームの流れが壊れるため。
 * 編集と、固定ページの追加は、これまでどおり使える。
 * 権限そのものを外すので、一覧の「ゴミ箱へ移動」や、編集画面の同じ操作も、自動で表示されなくなる。
 */
function hk_block_page_delete($caps, $cap, $user_id, $args) {
    if ($cap !== 'delete_post' || empty($args[0]) || get_post_type($args[0]) !== 'page') {
        return $caps;
    }
    $user = get_userdata($user_id);
    if ($user && hk_is_developer($user)) {
        return $caps;
    }
    return ['do_not_allow'];
}
add_filter('map_meta_cap', 'hk_block_page_delete', 10, 4);

/** 固定ページ一覧の「一括操作」からも、「ゴミ箱へ移動」を外す（制作側以外）。 */
add_filter('bulk_actions-edit-page', function ($actions) {
    if (!hk_is_developer()) {
        unset($actions['trash']);
    }
    return $actions;
});

/**
 * 固定ページにも「抜粋」を使う。ページの説明（description）を、ACF が無い環境でも管理画面から入れられるようにする。
 */
add_action('init', function () {
    add_post_type_support('page', 'excerpt');
});
