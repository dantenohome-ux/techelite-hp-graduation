<?php
/**
 * お問い合わせ帯（各ページ末尾）。Figma「CTA/Band」に準拠。
 */
if (!defined('ABSPATH')) {
    exit;
}
$tel   = hk_opt('office_tel');
$hours = strtok(hk_opt('office_hours'), "\n");
?>
<section class="cta-band" aria-labelledby="cta-band-title">
  <div class="container cta-band__inner">
    <h2 id="cta-band-title" class="cta-band__title">まずはお気軽にご相談ください</h2>
    <p class="cta-band__text">助成金・就業規則・労務顧問まで、所長が直接お話をうかがいます。</p>
    <div class="cta-band__actions">
      <a class="btn btn--on-dark btn--lg" href="<?php echo esc_url(hk_contact_url()); ?>">お問い合わせフォームへ →</a>
      <a class="cta-band__tel" href="<?php echo esc_attr(hk_tel_href($tel)); ?>">
        <span class="cta-band__tel-label">お電話でのご相談</span>
        <span class="cta-band__tel-num"><?php echo esc_html($tel); ?></span>
        <span class="cta-band__tel-hours"><?php echo esc_html($hours); ?></span>
      </a>
    </div>
  </div>
</section>
