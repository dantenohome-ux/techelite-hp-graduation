<?php
/**
 * セクション見出し（英字ラベル＋タイトル＋任意のリード文）
 * 引数：eyebrow／title／lead／id（見出しのid）
 */
if (!defined('ABSPATH')) {
    exit;
}
$eyebrow = $args['eyebrow'] ?? '';
$title   = $args['title'] ?? '';
$lead    = $args['lead'] ?? '';
$id      = $args['id'] ?? '';
?>
<div class="section-head">
  <?php if ($eyebrow) : ?><p class="section-head__en"><?php echo esc_html($eyebrow); ?></p><?php endif; ?>
  <h2 class="section-head__title"<?php echo $id ? ' id="' . esc_attr($id) . '"' : ''; ?>><?php echo esc_html($title); ?></h2>
  <?php if ($lead) : ?><p class="section-head__lead"><?php echo esc_html($lead); ?></p><?php endif; ?>
</div>
