<?php
/**
 * トップページ（フロントページ）
 * セクションは parts/ に分割。動的部分（お知らせ・コラム）は後続 Phase でループに置換する。
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<?php hk_part('top-hero'); ?>
<?php hk_part('stat-block'); ?>
<?php hk_part('top-reasons'); ?>
<?php hk_part('top-worries'); ?>
<?php hk_part('top-services'); ?>
<?php hk_part('top-cases'); ?>
<?php hk_part('top-voices'); ?>
<?php hk_part('top-greeting'); ?>
<?php hk_part('top-news-column'); ?>
<?php hk_part('cta-contact'); ?>
<?php
get_footer();
