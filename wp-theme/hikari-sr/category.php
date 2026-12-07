<?php
/**
 * コラム一覧（カテゴリ別 /column/category/xxx/）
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
