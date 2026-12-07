<?php
/**
 * 404 ページ
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');
?>
<section class="container section not-found">
  <h1 class="page-head__title">ページが見つかりません</h1>
  <p>お探しのページは、移動または削除された可能性があります。</p>
  <p>
    <a class="btn btn--outline" href="<?php echo esc_url(home_url('/')); ?>">トップページへ戻る</a>
    <a class="btn btn--accent" href="<?php echo esc_url(hk_contact_url()); ?>">お問い合わせ</a>
  </p>
</section>
<?php
get_footer();
