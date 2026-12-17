<?php
/**
 * お知らせ詳細（/news/記事名/）
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');
?>
<?php while (have_posts()) : the_post(); ?>
  <?php
  $terms = get_the_terms(get_the_ID(), 'news_cat');
  $term  = ($terms && !is_wp_error($terms)) ? $terms[0] : null;
  $slug  = $term ? $term->slug : '';
  $prev  = get_previous_post(); // 古い方
  $next  = get_next_post();     // 新しい方

  // 記事末尾の案内（募集＝この件でお問い合わせ、法改正＝就業規則のご相談）。事務所のお知らせには出さない
  $cta = [
      'recruit' => ['この件でお問い合わせください', 'この件でお問い合わせ'],
      'law'     => ['就業規則の見直しもご相談ください', 'お問い合わせフォームへ'],
  ][$slug] ?? null;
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
          <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
          <?php if ($term) : ?><a class="tag tag--lg" href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a><?php endif; ?>
        </p>

        <div class="entry-content">
          <?php the_content(); ?>
        </div>

        <?php if ($cta) : ?>
          <aside class="related-service" aria-label="お問い合わせのご案内">
            <h2 class="related-service__title"><?php echo esc_html($cta[0]); ?></h2>
            <div class="related-service__actions">
              <a class="btn btn--accent" href="<?php echo esc_url(hk_contact_url()); ?>"><?php echo esc_html($cta[1]); ?></a>
            </div>
          </aside>
        <?php endif; ?>

        <nav class="post-nav" aria-label="前後のお知らせ">
          <span class="post-nav__prev"><?php if ($prev) : ?><a href="<?php echo esc_url(get_permalink($prev)); ?>">‹ 前の記事</a><?php endif; ?></span>
          <span class="post-nav__next"><?php if ($next) : ?><a href="<?php echo esc_url(get_permalink($next)); ?>">次の記事 ›</a><?php endif; ?></span>
        </nav>
        <p class="post-back"><a class="btn btn--outline" href="<?php echo esc_url(hk_news_url()); ?>">お知らせ一覧へ戻る</a></p>
      </div>
    </div>
  </article>
<?php endwhile; ?>
<?php
hk_part('cta-contact');
get_footer();
