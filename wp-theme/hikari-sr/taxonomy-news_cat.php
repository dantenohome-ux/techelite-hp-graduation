<?php
/**
 * お知らせの分類別（/news/category/xxx/）
 * 本体は parts/news-archive.php（一覧と分類別で共通）。
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');
hk_part('news-archive');
hk_part('cta-contact');
get_footer();
