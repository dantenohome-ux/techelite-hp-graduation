<?php
/**
 * コラム詳細（/column/記事名/）
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');
?>
<?php while (have_posts()) : the_post(); ?>
  <?php
  $cats     = get_the_category();
  $cat      = $cats ? $cats[0] : null;
  $service  = hk_column_service($cat ? $cat->slug : '');
  $post_id  = get_the_ID();
  $prev     = get_previous_post(); // 古い方
  $next     = get_next_post();     // 新しい方

  // 関連コラム：同じカテゴリ3件。足りなければ新着で補う（現在の記事は除く）
  $related_ids = [];
  if ($cats) {
      $same = new WP_Query([
          'post_type'           => 'post',
          'posts_per_page'      => 3,
          'post__not_in'        => [$post_id],
          'category__in'        => wp_list_pluck($cats, 'term_id'),
          'ignore_sticky_posts' => true,
          'no_found_rows'       => true,
          'fields'              => 'ids',
      ]);
      $related_ids = $same->posts;
      wp_reset_postdata();
  }
  if (count($related_ids) < 3) {
      $more = new WP_Query([
          'post_type'           => 'post',
          'posts_per_page'      => 3 - count($related_ids),
          'post__not_in'        => array_merge([$post_id], $related_ids),
          'ignore_sticky_posts' => true,
          'no_found_rows'       => true,
          'fields'              => 'ids',
      ]);
      $related_ids = array_merge($related_ids, $more->posts);
      wp_reset_postdata();
  }
  ?>
  <article <?php post_class('page-article post-article'); ?>>
    <header class="page-head">
      <div class="container">
        <h1 class="page-head__title"><?php echo esc_html(get_the_title()); ?></h1>
      </div>
    </header>

    <div class="section post-body">
      <div class="container post-body__inner">
        <p class="post-meta">
          <?php if ($cat) : ?><a class="tag tag--lg" href="<?php echo esc_url(get_category_link($cat)); ?>"><?php echo esc_html($cat->name); ?></a><?php endif; ?>
          <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
          <span>執筆：<?php echo esc_html(get_the_author()); ?></span>
        </p>

        <div class="post-thumb">
          <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large', ['class' => 'post-thumb__img']); ?>
          <?php else : ?>
            <span class="post-thumb__ph" aria-hidden="true"></span>
          <?php endif; ?>
        </div>

        <div class="entry-content">
          <?php the_content(); ?>
        </div>

        <aside class="related-service" aria-label="関連サービスのご案内">
          <h2 class="related-service__title"><?php echo esc_html($service[0]); ?></h2>
          <p class="related-service__text"><?php echo esc_html($service[1]); ?></p>
          <div class="related-service__actions">
            <a class="btn btn--accent" href="<?php echo esc_url(hk_contact_url()); ?>">お問い合わせフォームへ</a>
            <a class="btn btn--outline" href="<?php echo esc_url(home_url('/service/#' . $service[3])); ?>"><?php echo esc_html($service[2]); ?></a>
          </div>
        </aside>

        <nav class="post-nav" aria-label="前後のコラム">
          <span class="post-nav__prev"><?php if ($prev) : ?><a href="<?php echo esc_url(get_permalink($prev)); ?>">‹ 前の記事</a><?php endif; ?></span>
          <span class="post-nav__next"><?php if ($next) : ?><a href="<?php echo esc_url(get_permalink($next)); ?>">次の記事 ›</a><?php endif; ?></span>
        </nav>
        <p class="post-back"><a class="btn btn--outline" href="<?php echo esc_url(hk_column_url()); ?>">コラム一覧へ戻る</a></p>
      </div>
    </div>

    <?php if ($related_ids) : ?>
      <?php
      $related = new WP_Query([
          'post_type'           => 'post',
          'post__in'            => $related_ids,
          'orderby'             => 'post__in',
          'posts_per_page'      => 3,
          'ignore_sticky_posts' => true,
          'no_found_rows'       => true,
      ]);
      ?>
      <section class="section section--alt related-column" aria-labelledby="related-title">
        <div class="container">
          <h2 id="related-title" class="related-column__title">関連するコラム</h2>
          <ul class="grid-3 column-list">
            <?php while ($related->have_posts()) : $related->the_post(); ?>
              <?php hk_part('column-card'); ?>
            <?php endwhile; ?>
          </ul>
        </div>
      </section>
      <?php wp_reset_postdata(); ?>
    <?php endif; ?>
  </article>
<?php endwhile; ?>
<?php
hk_part('cta-contact');
get_footer();
