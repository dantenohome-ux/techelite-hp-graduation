<?php
/**
 * 汎用固定ページ（privacy／contact とその子ページなど）
 * 本文は the_content() で管理画面から編集する。
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');
?>
<?php while (have_posts()) : the_post(); ?>
  <article <?php post_class('page-article'); ?>>
    <header class="page-head">
      <div class="container">
        <h1 class="page-head__title"><?php echo esc_html(get_the_title()); ?></h1>
      </div>
    </header>
    <div class="container section page-body">
      <div class="entry-content">
        <?php the_content(); ?>
      </div>
    </div>
  </article>
<?php endwhile; ?>
<?php
if (hk_show_cta_band()) {
    hk_part('cta-contact');
}
get_footer();
