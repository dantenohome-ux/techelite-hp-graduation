<?php
/**
 * お問い合わせ（入力）固定ページ slug: contact
 * 本体は parts/contact-page.php。フォームは固定ページ本文のショートコード（MW WP Form）で出力する。
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');
hk_part('contact-page', ['step' => 1, 'lead' => '助成金・就業規則・労務顧問のご相談を受け付けています。内容を確認のうえ、ご連絡します。']);
get_footer();
