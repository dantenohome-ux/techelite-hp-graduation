<?php
/**
 * TOP：所長のごあいさつ
 * ごあいさつ文＝トップの ACF（top_greeting）、ひとこと・氏名＝事務所案内の ACF（boss_message／boss_name）。
 */
if (!defined('ABSPATH')) {
    exit;
}
$defaults   = hk_defaults();
$about      = get_page_by_path('about');
$about_id   = $about ? $about->ID : 0;
$greeting   = hk_field('top_greeting', get_queried_object_id(), $defaults['top_greeting']);
$message    = hk_field('boss_message', $about_id, $defaults['boss_message']);
$boss_name  = hk_field('boss_name', $about_id, $defaults['boss_name']);
?>
<section class="section section--lg" aria-labelledby="greeting-title">
  <div class="container greeting">
    <?php /* 所長写真：素材が届くまで枠で表示（差し替えは Phase 7） */ ?>
    <div class="greeting__photo" role="img" aria-label="所長 プロフィール写真（準備中）">
      <p>所長 プロフィール写真</p>
    </div>
    <div class="greeting__copy">
      <p class="section-head__en">MESSAGE</p>
      <h2 id="greeting-title" class="section-head__title">所長のごあいさつ</h2>
      <p class="greeting__lead">「<?php echo esc_html($message); ?>」</p>
      <p class="greeting__body"><?php echo nl2br(esc_html($greeting)); ?></p>
      <p class="greeting__name"><?php echo esc_html($boss_name); ?></p>
      <a class="btn btn--outline btn--lg" href="<?php echo esc_url(home_url('/about/')); ?>">事務所案内を見る</a>
    </div>
  </div>
</section>
