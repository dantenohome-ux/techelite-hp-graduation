<?php
/**
 * コラムのカード（一覧・関連記事・TOPで共通）。ループ内（the_post 済み）で使う。
 */
if (!defined('ABSPATH')) {
    exit;
}
$cats = get_the_category();
$cat  = $cats ? $cats[0] : null;
?>
<li class="column-card">
  <div class="column-card__thumb">
    <?php if (has_post_thumbnail()) : ?>
      <?php the_post_thumbnail('card', ['class' => 'column-card__img', 'loading' => 'lazy']); ?>
    <?php else : ?>
      <?php /* アイキャッチ未設定時の共通の代替画像 */ ?>
      <span class="column-card__ph" aria-hidden="true"></span>
    <?php endif; ?>
  </div>
  <div class="column-card__body">
    <p class="column-card__meta">
      <?php if ($cat) : ?><span class="tag"><?php echo esc_html($cat->name); ?></span><?php endif; ?>
      <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
    </p>
    <h3 class="column-card__title"><a href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title()); ?></a></h3>
    <p class="column-card__excerpt"><?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?></p>
  </div>
</li>
