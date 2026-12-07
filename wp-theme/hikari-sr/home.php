<?php
/**
 * コラム一覧（投稿ページ /column/）
 * 本体は parts/column-archive.php（一覧とカテゴリ別で共通）。
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');
hk_part('column-archive');
hk_part('cta-contact');
get_footer();
