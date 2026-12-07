<?php
/**
 * 共通フッター
 */
if (!defined('ABSPATH')) {
    exit;
}
$tel = hk_opt('office_tel');
?>
</main>

<footer class="site-footer">
  <div class="container site-footer__inner">
    <div class="site-footer__info">
      <p class="site-footer__name"><?php echo esc_html(hk_opt('office_name')); ?></p>
      <address class="site-footer__address">
        〒<?php echo esc_html(hk_opt('office_zip')); ?><br>
        <?php echo esc_html(hk_opt('office_address')); ?><br>
        TEL <a href="<?php echo esc_attr(hk_tel_href($tel)); ?>"><?php echo esc_html($tel); ?></a>
        <?php if (hk_opt('office_fax')) : ?> ／ FAX <?php echo esc_html(hk_opt('office_fax')); ?><?php endif; ?><br>
        <?php echo nl2br(esc_html(hk_opt('office_hours'))); ?>
      </address>
      <p class="site-footer__reg">
        <?php echo esc_html(hk_opt('office_assoc')); ?>
        <?php if (hk_opt('office_reg_no')) : ?> ／ 登録番号 <?php echo esc_html(hk_opt('office_reg_no')); ?><?php endif; ?>
      </p>
    </div>

    <nav class="footer-nav" aria-label="フッターナビゲーション">
      <?php
      wp_nav_menu([
          'theme_location' => 'footer',
          'container'      => false,
          'menu_class'     => 'footer-nav__list',
          'depth'          => 1,
          'fallback_cb'    => function () {
              hk_fallback_menu('footer');
          },
      ]);
      ?>
    </nav>
  </div>
  <p class="site-footer__copy">&copy; <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html(hk_opt('office_name')); ?></p>
</footer>

<?php /* SP：画面下の固定ボタン（設計書 §8） */ ?>
<div class="fixed-cta" role="region" aria-label="お問い合わせ">
  <a class="btn btn--accent" href="<?php echo esc_url(hk_contact_url()); ?>">お問い合わせ</a>
  <a class="btn btn--outline" href="<?php echo esc_attr(hk_tel_href($tel)); ?>">電話する</a>
</div>

<?php wp_footer(); ?>
</body>
</html>
