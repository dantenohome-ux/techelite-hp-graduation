<?php
/**
 * カスタム投稿タイプ news（お知らせ）とタクソノミー news_cat（設計書 §4）
 */
if (!defined('ABSPATH')) {
    exit;
}

/**
 * お知らせ（CPT）と分類（タクソノミー）の登録
 */
function hk_register_news() {
    // 分類を先に登録する（/news/category/xxx/ が投稿の添付ファイル用URLと取り違えられないようにするため）
    register_taxonomy('news_cat', 'news', [
        'labels' => [
            'name'          => 'お知らせの分類',
            'singular_name' => 'お知らせの分類',
            'all_items'     => 'すべての分類',
            'edit_item'     => '分類を編集',
            'search_items'  => '分類を検索',
        ],
        'hierarchical'      => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'news/category', 'with_front' => false],
        // 分類は初期の3つ以外を増やさない（新規作成・編集・削除は不可。記事への割り当てだけ許可）
        'capabilities'      => [
            'manage_terms' => 'do_not_allow',
            'edit_terms'   => 'do_not_allow',
            'delete_terms' => 'do_not_allow',
            'assign_terms' => 'edit_news_items',
        ],
    ]);

    register_post_type('news', [
        'labels' => [
            'name'               => 'お知らせ',
            'singular_name'      => 'お知らせ',
            'menu_name'          => 'お知らせ',
            'add_new'            => '新規追加',
            'add_new_item'       => 'お知らせを追加',
            'edit_item'          => 'お知らせを編集',
            'new_item'           => '新しいお知らせ',
            'view_item'          => 'お知らせを表示',
            'search_items'       => 'お知らせを検索',
            'not_found'          => 'お知らせが見つかりませんでした。',
            'not_found_in_trash' => 'ゴミ箱にお知らせはありません。',
            'all_items'          => 'お知らせ一覧',
        ],
        'public'          => true,
        'has_archive'     => true, // /news/
        'rewrite'         => ['slug' => 'news', 'with_front' => false],
        'menu_icon'       => 'dashicons-megaphone',
        'menu_position'   => 5,
        'capability_type' => ['news', 'news_items'], // コラム担当（投稿者）に操作させないため独立した権限にする
        'map_meta_cap'    => true,
        'supports'        => ['title', 'editor', 'thumbnail', 'revisions'],
        'show_in_rest'    => true, // ブロックエディタ利用
    ]);
}
add_action('init', 'hk_register_news');

/**
 * 分類の初期値：法改正／事務所／募集（初回のみ作成）
 */
function hk_seed_news_terms() {
    if (get_option('hk_news_terms_seeded')) {
        return;
    }
    foreach (['law' => '法改正', 'office' => '事務所', 'recruit' => '募集'] as $slug => $name) {
        if (!term_exists($slug, 'news_cat')) {
            wp_insert_term($name, 'news_cat', ['slug' => $slug]);
        }
    }
    update_option('hk_news_terms_seeded', 1);
}
add_action('init', 'hk_seed_news_terms', 20);

/**
 * お知らせの権限を管理者（所長）に付与する（初回のみ）。
 * 独立した権限にしているため、投稿者（コラム担当）はお知らせを操作できない。
 */
function hk_grant_news_caps() {
    if (get_option('hk_news_caps_granted')) {
        return;
    }
    $role = get_role('administrator');
    $type = get_post_type_object('news');
    if (!$role || !$type) {
        return;
    }
    foreach ((array) $type->cap as $cap) {
        $role->add_cap($cap);
    }
    update_option('hk_news_caps_granted', 1);
}
add_action('init', 'hk_grant_news_caps', 30);

/**
 * お知らせの一覧（/news/）と分類別（/news/category/xxx/）のメインクエリを調整する。
 * ・10件／ページ（コラムと同じ）
 * ・分類別は投稿タイプ news のみ対象にする（指定しないと標準の投稿だけを探して 404 になる）
 */
function hk_news_main_query($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }
    if ($query->is_post_type_archive('news') || $query->is_tax('news_cat')) {
        $query->set('posts_per_page', 10);
        $query->set('post_type', 'news');
    }
}
add_action('pre_get_posts', 'hk_news_main_query');

/**
 * テーマを有効にしたときに、URL（パーマリンク）の設定を更新する
 */
function hk_flush_rewrite() {
    hk_register_news();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'hk_flush_rewrite');
