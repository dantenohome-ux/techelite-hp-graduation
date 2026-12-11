<?php
/**
 * TOP：お客様の声（固定ページ voice の ACF リピーター voices から先頭2件。未導入時は既定値）
 */
if (!defined('ABSPATH')) {
    exit;
}
$defaults   = hk_defaults();
$voice_page = get_page_by_path('voice');
$voices     = array_slice(hk_rows('voices', $voice_page ? $voice_page->ID : 0, $defaults['voices']), 0, 2);
?>
<section class="section section--lg section--alt" aria-labelledby="voices-title">
  <div class="container">
    <?php hk_part('section-head', ['eyebrow' => 'VOICE', 'title' => 'お客様の声', 'id' => 'voices-title']); ?>
    <ul class="grid-2 voices">
      <?php foreach ($voices as $row) : ?>
        <li class="card voice">
          <p class="voice__body">「<?php echo hk_text($row['voice_body'] ?? '', 'sp'); ?>」</p>
          <p class="voice__meta"><?php echo esc_html(($row['voice_industry'] ?? '') . ' ／ ' . ($row['voice_size'] ?? '')); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
