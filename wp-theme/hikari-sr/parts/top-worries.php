<?php
/**
 * TOP：こんなお悩みは、ご相談ください（ACF リピーター worries。未導入時は既定値）
 */
if (!defined('ABSPATH')) {
    exit;
}
$defaults = hk_defaults();
$worries  = hk_rows('worries', get_queried_object_id(), $defaults['worries']);
?>
<section class="section section--lg" aria-labelledby="worries-title">
  <div class="container">
    <?php
    hk_part('section-head', [
        'eyebrow' => 'CONSULTATION',
        'title'   => 'こんなお悩みは、ご相談ください',
        'lead'    => '労務の専任者がいない会社のご担当者さまから、よくいただくご相談です。',
        'id'      => 'worries-title',
    ]);
    ?>
    <ul class="grid-3 worries">
      <?php foreach ($worries as $row) : ?>
        <li class="worry">
          <span class="worry__check" aria-hidden="true">✓</span>
          <span class="worry__text"><?php echo esc_html($row['worry_text'] ?? ''); ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
