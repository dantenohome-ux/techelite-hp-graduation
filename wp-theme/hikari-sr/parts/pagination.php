<?php
/**
 * ページ送り（コラム・お知らせの一覧で共通）。メインクエリを使う。
 */
if (!defined('ABSPATH')) {
    exit;
}
$links = paginate_links([
    'type'      => 'array',
    'mid_size'  => 1,
    'prev_text' => '<span aria-hidden="true">‹</span><span class="screen-reader-text">前のページ</span>',
    'next_text' => '<span aria-hidden="true">›</span><span class="screen-reader-text">次のページ</span>',
]);
if (!$links) {
    return;
}
?>
<nav class="pagination" aria-label="ページ送り">
  <ul class="pagination__list">
    <?php foreach ($links as $link) : ?>
      <li><?php echo wp_kses_post($link); ?></li>
    <?php endforeach; ?>
  </ul>
</nav>
