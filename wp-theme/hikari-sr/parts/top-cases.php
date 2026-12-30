<?php
/**
 * TOP：助成金のご相談事例（サイト共通情報 グループD cases。最大3件。未導入時は既定値）
 * 会社名・所在地など、顧問先が特定できる項目は扱わない。
 */
if (!defined('ABSPATH')) {
    exit;
}
$args  = wp_parse_args($args ?? [], [
    'eyebrow' => 'CASE',
    'title'   => '助成金のご相談事例',
    'lead'    => '会社名は掲載していません。',
    'id'      => 'cases-title',
]);
$cases = array_slice((array) hk_opt('cases'), 0, 3);
?>
<section class="section section--lg" aria-labelledby="<?php echo esc_attr($args['id']); ?>">
  <div class="container">
    <?php hk_part('section-head', $args); ?>
    <ul class="grid-3 cases">
      <?php foreach ($cases as $row) : ?>
        <li class="case">
          <?php
          // 従業員規模は人数だけを入力する。以前の「従業員28名」の形で入っている場合は、そのまま表示する
          $size = trim((string) ($row['case_size'] ?? ''));
          if ($size !== '' && ctype_digit($size)) {
              $size = '従業員' . $size . '名';
          }
          ?>
          <span class="badge"><?php echo esc_html(($row['case_industry'] ?? '') . ' ／ ' . $size); ?></span>
          <p class="case__label">ご相談内容</p>
          <p class="case__issue"><?php echo esc_html($row['case_issue'] ?? ''); ?></p>
          <p class="case__label">結果</p>
          <p class="case__result"><?php echo hk_text($row['case_result'] ?? '', 'sp'); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
