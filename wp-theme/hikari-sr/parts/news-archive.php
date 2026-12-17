<?php
/**
 * お知らせ一覧（/news/）と分類別（/news/category/xxx/）で共通の本体。メインクエリを使う。
 */
if (!defined('ABSPATH')) {
    exit;
}
$is_tax = is_tax('news_cat');
$title  = $is_tax ? 'お知らせ：' . single_term_title('', false) : 'お知らせ';
$terms  = get_terms(['taxonomy' => 'news_cat', 'hide_empty' => false, 'orderby' => 'term_id']);
if (is_wp_error($terms)) {
    $terms = [];
}
?>
<header class="page-head">
  <div class="container">
    <h1 class="page-head__title"><?php echo esc_html($title); ?></h1>
    <p class="page-head__lead">法改正のお知らせや、事務所からのお知らせを掲載しています。</p>
  </div>
</header>

<section class="section news-archive" aria-label="お知らせ一覧">
  <div class="container">
    <h2 class="screen-reader-text">お知らせ一覧</h2>
    <nav class="chips" aria-label="分類で絞り込む">
      <a class="chip<?php echo $is_tax ? '' : ' is-current'; ?>" href="<?php echo esc_url(hk_news_url()); ?>"<?php echo $is_tax ? '' : ' aria-current="page"'; ?>>すべて</a>
      <?php foreach ($terms as $term) : ?>
        <?php $current = $is_tax && is_tax('news_cat', $term->term_id); ?>
        <a class="chip<?php echo $current ? ' is-current' : ''; ?>" href="<?php echo esc_url(get_term_link($term)); ?>"<?php echo $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html($term->name); ?></a>
      <?php endforeach; ?>
    </nav>

    <?php if (have_posts()) : ?>
      <ul class="news-archive__list">
        <?php while (have_posts()) : the_post(); ?>
          <?php
          $post_terms = get_the_terms(get_the_ID(), 'news_cat');
          $term       = ($post_terms && !is_wp_error($post_terms)) ? $post_terms[0] : null;
          ?>
          <li class="news-item">
            <time class="news-item__date" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
            <?php if ($term) : ?><span class="tag"><?php echo esc_html($term->name); ?></span><?php endif; ?>
            <a class="news-item__title" href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title()); ?></a>
            <span class="news-item__arrow" aria-hidden="true">›</span>
          </li>
        <?php endwhile; ?>
      </ul>
      <?php hk_part('pagination'); ?>
    <?php else : ?>
      <p class="column-empty">この分類のお知らせは、まだありません。</p>
    <?php endif; ?>
  </div>
</section>
