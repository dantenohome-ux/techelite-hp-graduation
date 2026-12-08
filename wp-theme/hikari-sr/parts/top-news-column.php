<?php
/**
 * TOP：新着お知らせ｜新着コラム
 * お知らせ＝CPT news の新着（HK_TOP_NEWS_COUNT 件）、コラム＝投稿の新着3件。どちらも WP_Query。
 * 各行：[日付, 分類名, タイトル, URL]
 */
if (!defined('ABSPATH')) {
    exit;
}
$news_url   = hk_news_url();
$column_url = hk_column_url();

// お知らせ：新着（件数は functions.php の HK_TOP_NEWS_COUNT）
$news_rows  = [];
$news_query = new WP_Query([
    'post_type'           => 'news',
    'posts_per_page'      => HK_TOP_NEWS_COUNT,
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
]);
while ($news_query->have_posts()) {
    $news_query->the_post();
    $terms       = get_the_terms(get_the_ID(), 'news_cat');
    $news_rows[] = [get_the_date('Y.m.d'), ($terms && !is_wp_error($terms)) ? $terms[0]->name : '', get_the_title(), get_permalink()];
}
wp_reset_postdata();

// コラム：新着3件
$column_rows = [];
$column_query = new WP_Query([
    'post_type'           => 'post',
    'posts_per_page'      => 3,
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
]);
while ($column_query->have_posts()) {
    $column_query->the_post();
    $cats = get_the_category();
    $column_rows[] = [get_the_date('Y.m.d'), $cats ? $cats[0]->name : '', get_the_title(), get_permalink()];
}
wp_reset_postdata();

$blocks = [
    [
        'title' => 'お知らせ',
        'more'  => $news_url,
        'rows'  => $news_rows,
    ],
    [
        'title' => 'コラム',
        'more'  => $column_url,
        'rows'  => $column_rows,
    ],
];
?>
<section class="section section--lg section--alt" aria-label="新着のお知らせとコラム">
  <div class="container news-column">
    <?php foreach ($blocks as $block) : ?>
      <div class="news-block">
        <div class="news-block__head">
          <h2 class="news-block__title"><?php echo esc_html($block['title']); ?></h2>
          <a class="news-block__more" href="<?php echo esc_url($block['more']); ?>">一覧を見る →</a>
        </div>
        <ul class="news-list">
          <?php if (!$block['rows']) : ?>
            <li class="news-row"><span class="news-row__title">記事は準備中です。</span></li>
          <?php endif; ?>
          <?php foreach ($block['rows'] as $row) : ?>
            <li class="news-row">
              <time class="news-row__date" datetime="<?php echo esc_attr(str_replace('.', '-', $row[0])); ?>"><?php echo esc_html($row[0]); ?></time>
              <?php if ($row[1]) : ?><span class="news-row__tag"><?php echo esc_html($row[1]); ?></span><?php endif; ?>
              <a class="news-row__title" href="<?php echo esc_url($row[3]); ?>"><?php echo esc_html($row[2]); ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</section>
