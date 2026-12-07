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
