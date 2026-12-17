<?php
/**
 * お客様の声（固定ページ slug: voice）
 * ACF リピーター voices（最大3行）。未導入時は既定値。会社名・個人名は扱わない。
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');

$voices = array_slice(hk_rows('voices', get_queried_object_id(), hk_defaults()['voices']), 0, 3);
?>
<?php while (have_posts()) : the_post(); ?>
<article <?php post_class('page-article page-voice'); ?>>
  <header class="page-head">
    <div class="container">
      <h1 class="page-head__title"><?php echo esc_html(get_the_title()); ?></h1>
      <p class="page-head__lead">ご利用いただいたお客様からいただいた、ご感想の一部をご紹介します。</p>
    </div>
  </header>

  <section class="section" aria-label="お客様の声一覧">
    <div class="container">
      <p class="notice">掲載にあたり、お客様の了承をいただいています。会社名は掲載せず、業種と従業員規模のみ表示しています。</p>
      <ul class="voice-list">
        <?php foreach ($voices as $row) : ?>
          <li class="card voice-item">
            <p class="voice-item__meta">
              <span class="badge"><?php echo esc_html(($row['voice_industry'] ?? '') . ' ／ ' . ($row['voice_size'] ?? '')); ?></span>
              <?php if (!empty($row['voice_topic'])) : ?>
                <span class="tag-outline">ご相談内容：<?php echo esc_html($row['voice_topic']); ?></span>
              <?php endif; ?>
            </p>
            <p class="voice-item__body">「<?php echo hk_text($row['voice_body'] ?? '', 'none'); ?>」</p>
            <?php if (!empty($row['voice_note'])) : ?>
              <p class="voice-item__note"><?php echo esc_html($row['voice_note']); ?></p>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
  <?php hk_part('page-extra'); ?>
</article>
<?php endwhile; ?>
<?php
hk_part('cta-contact');
get_footer();
