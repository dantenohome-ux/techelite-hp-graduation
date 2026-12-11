<?php
/**
 * 固定ページの本文（the_content）
 * 事務所案内・サービス紹介・お客様の声・よくあるご質問は、主な内容を ACF で管理する。
 * 管理画面の本文エディタに入力した内容は、ページ末尾の「補足」として表示する（空なら何も出さない）。
 */
if (!defined('ABSPATH')) {
    exit;
}
if (trim(wp_strip_all_tags(get_the_content())) === '') {
    return;
}
?>
<section class="section page-extra">
  <div class="container">
    <div class="entry-content">
      <?php the_content(); ?>
    </div>
  </div>
</section>
