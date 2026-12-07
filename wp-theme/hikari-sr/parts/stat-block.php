<?php
/**
 * 実績の数字（TOP・サービス紹介で共通）
 * 数字はすべて「サイト共通情報」（hk_opt）から出力し、直書きしない。
 */
if (!defined('ABSPATH')) {
    exit;
}
$period = hk_opt('stat_period');
?>
<section class="stats" aria-label="実績の数字">
  <div class="container">
    <ul class="stats__row">
      <li class="stats__item">
        <p class="stats__num"><?php echo esc_html(number_format_i18n((float) hk_opt('stat_clients'))); ?>社</p>
        <p class="stats__label">顧問先（製造・運送・介護が多い）</p>
      </li>
      <li class="stats__item">
        <p class="stats__num"><?php echo esc_html(number_format_i18n((float) hk_opt('stat_granted'))); ?>件 / <?php echo esc_html(number_format_i18n((float) hk_opt('stat_applied'))); ?>件</p>
        <p class="stats__label">助成金の申請のうち、支給が決定した件数<br>（<?php echo esc_html($period); ?>）</p>
      </li>
      <li class="stats__item">
        <p class="stats__num"><?php echo esc_html(number_format_i18n((float) hk_opt('stat_years'))); ?>年</p>
        <p class="stats__label">社会保険労務士としての経験<br>（開業<?php echo esc_html(hk_opt('stat_open_years')); ?>年目）</p>
      </li>
    </ul>
    <p class="stats__note">※実績は<?php echo esc_html($period); ?>の集計です。<?php echo esc_html(hk_opt('stat_note')); ?></p>
  </div>
</section>
