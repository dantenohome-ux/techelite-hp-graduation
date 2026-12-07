<?php
/**
 * コラム一覧（/column/）とカテゴリ別（/column/category/xxx/）で共通の本体。
 * メインクエリをそのまま使う（home.php／category.php から読み込む）。
 */
if (!defined('ABSPATH')) {
    exit;
}
$is_cat     = is_category();
$title      = $is_cat ? 'コラム：' . single_cat_title('', false) : 'コラム';
$categories = get_categories(['hide_empty' => false, 'orderby' => 'term_id']);
// 並び順：「その他の労務」を最後にする（設計書 §5 の順）
usort($categories, function ($a, $b) {
    return ($a->slug === 'other') <=> ($b->slug === 'other');
});
$pagination = paginate_links([
    'type'      => 'array',
    'mid_size'  => 1,
    'prev_text' => '<span aria-hidden="true">‹</span><span class="screen-reader-text">前のページ</span>',
    'next_text' => '<span aria-hidden="true">›</span><span class="screen-reader-text">次のページ</span>',
]);
?>
<header class="page-head">
  <div class="container">
    <h1 class="page-head__title"><?php echo esc_html($title); ?></h1>
    <p class="page-head__lead">労務の基礎知識や、助成金・就業規則のポイントを解説します。</p>
  </div>
</header>

<section class="section column-archive" aria-label="コラム一覧">
  <div class="container">
    <h2 class="screen-reader-text">コラム記事一覧</h2>
    <nav class="chips" aria-label="カテゴリで絞り込む">
      <a class="chip<?php echo $is_cat ? '' : ' is-current'; ?>" href="<?php echo esc_url(hk_column_url()); ?>"<?php echo $is_cat ? '' : ' aria-current="page"'; ?>>すべて</a>
      <?php foreach ($categories as $category) : ?>
        <?php $current = $is_cat && is_category($category->term_id); ?>
        <a class="chip<?php echo $current ? ' is-current' : ''; ?>" href="<?php echo esc_url(get_category_link($category)); ?>"<?php echo $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html($category->name); ?></a>
      <?php endforeach; ?>
    </nav>

    <?php if (have_posts()) : ?>
      <ul class="grid-3 column-list">
        <?php while (have_posts()) : the_post(); ?>
          <?php hk_part('column-card'); ?>
        <?php endwhile; ?>
      </ul>
      <?php if ($pagination) : ?>
        <nav class="pagination" aria-label="ページ送り">
          <ul class="pagination__list">
            <?php foreach ($pagination as $link) : ?>
              <li><?php echo wp_kses_post($link); ?></li>
            <?php endforeach; ?>
          </ul>
        </nav>
      <?php endif; ?>
    <?php else : ?>
      <p class="column-empty">このカテゴリの記事は、まだありません。</p>
    <?php endif; ?>
  </div>
</section>
