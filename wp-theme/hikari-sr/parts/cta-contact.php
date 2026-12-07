<?php
/**
 * お問い合わせ帯（各ページ末尾）
 */
if (!defined('ABSPATH')) {
    exit;
}
$tel = hk_opt('office_tel');
?>
<section class="cta-band" aria-labelledby="cta-band-title">
  <div class="container cta-band__inner">
    <h2 id="cta-band-title" class="cta-band__title">まずはお気軽にご相談ください</h2>
    <p class="cta-band__text">顧問契約でなくても、スポットでのご相談を承ります。オンラインなら全国どちらからでも。</p>
    <div class="cta-band__actions">
      <a class="btn btn--accent btn--lg" href="<?php echo esc_url(hk_contact_url()); ?>">お問い合わせへ</a>
      <a class="cta-band__tel" href="<?php echo esc_attr(hk_tel_href($tel)); ?>">
        <span class="cta-band__tel-label">お電話でのご相談</span>
        <span class="cta-band__tel-num"><?php echo esc_html($tel); ?></span>
      </a>
    </div>
    <p class="cta-band__hours"><?php echo esc_html(strtok(hk_opt('office_hours'), "\n")); ?></p>
  </div>
</section>
