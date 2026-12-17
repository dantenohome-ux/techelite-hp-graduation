<?php
/**
 * フォールバックテンプレート（専用テンプレートがないページ用）
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<div class="container section">
  <?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
      <article <?php post_class('entry'); ?>>
        <h1 class="entry__title"><a href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title()); ?></a></h1>
        <div class="entry__body"><?php the_content(); ?></div>
      </article>
    <?php endwhile; ?>
    <?php the_posts_pagination(['mid_size' => 1]); ?>
  <?php else : ?>
    <p>コンテンツが見つかりませんでした。</p>
  <?php endif; ?>
</div>
<?php
get_footer();
