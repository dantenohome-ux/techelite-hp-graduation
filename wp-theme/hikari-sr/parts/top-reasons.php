<?php
/**
 * TOP：選ばれる3つの理由（ACF リピーター reasons。未導入時は既定値）
 */
if (!defined('ABSPATH')) {
    exit;
}
$defaults = hk_defaults();
$reasons  = hk_rows('reasons', get_queried_object_id(), $defaults['reasons']);
?>
<section class="section section--lg section--alt" aria-labelledby="reasons-title">
  <div class="container">
    <?php hk_part('section-head', ['eyebrow' => 'REASONS', 'title' => '選ばれる3つの理由', 'id' => 'reasons-title']); ?>
    <ol class="grid-3 reasons">
      <?php foreach (array_slice($reasons, 0, 3) as $i => $row) : ?>
        <li class="card reason">
          <span class="badge"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
          <h3 class="reason__title"><?php echo esc_html($row['reason_title'] ?? ''); ?></h3>
          <p class="reason__body"><?php echo hk_text($row['reason_body'] ?? '', 'narrow'); ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
