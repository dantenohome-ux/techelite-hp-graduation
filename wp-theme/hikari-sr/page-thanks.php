<?php
/**
 * お問い合わせ（完了）固定ページ slug: thanks（contact の子ページ）
 * 本体は parts/contact-page.php。フォームは固定ページ本文のショートコード（MW WP Form）で出力する。
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');
hk_part('contact-page', ['step' => 3, 'lead' => 'お問い合わせを受け付けました。']);
get_footer();
