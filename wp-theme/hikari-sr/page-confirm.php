<?php
/**
 * お問い合わせ（確認）固定ページ slug: confirm（contact の子ページ）
 * 本体は parts/contact-page.php。フォームは固定ページ本文のショートコード（MW WP Form）で出力する。
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');
hk_part('contact-page', ['step' => 2, 'lead' => '入力内容をご確認ください。よろしければ「送信する」を押してください。']);
get_footer();
