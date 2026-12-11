<?php
/**
 * TOP：ヒーロー
 * キャッチコピー／サブコピーは ACF（hero_title／hero_sub）。未入力時は既定値。
 */
if (!defined('ABSPATH')) {
    exit;
}
$post_id  = get_queried_object_id();
$defaults = hk_defaults();
$title    = hk_field('hero_title', $post_id, $defaults['hero_title']);
$sub      = hk_field('hero_sub', $post_id, $defaults['hero_sub']);
$hours   = implode(' ／ ', array_filter(array_map('trim', explode("\n", hk_opt('office_hours')))));
?>
<section class="hero" aria-labelledby="hero-title">
  <div class="container hero__inner">
    <div class="hero__copy">
      <p class="hero__eyebrow">助成金・就業規則・労務顧問</p>
      <h1 id="hero-title" class="hero__title"><?php echo nl2br(esc_html($title)); ?></h1>
      <p class="hero__sub"><?php echo nl2br(esc_html($sub)); ?></p>
      <div class="hero__actions">
        <a class="btn btn--accent btn--lg" href="<?php echo esc_url(hk_contact_url()); ?>">ご相談・お問い合わせ</a>
        <a class="btn btn--outline btn--lg" href="<?php echo esc_url(home_url('/service/')); ?>">サービスを見る</a>
      </div>
      <p class="hero__hours"><?php echo esc_html($hours); ?></p>
    </div>
    <?php /* 所長写真：トップ・ごあいさつ・事務所案内で同じ1枚（hk_boss_photo） */ ?>
    <div class="hero__photo boss-photo">
      <?php echo hk_boss_photo(true); // 属性は関数内で esc 済み ?>
    </div>
  </div>
</section>
