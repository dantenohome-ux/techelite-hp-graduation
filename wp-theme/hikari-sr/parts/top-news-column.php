<?php
/**
 * TOP：新着お知らせ｜新着コラム
 * 今はダミー。お知らせ＝Phase 4（CPT news の WP_Query）、コラム＝Phase 3（投稿の WP_Query）でループに置き換える。
 */
if (!defined('ABSPATH')) {
    exit;
}
$blocks = [
    [
        'title' => 'お知らせ',
        'more'  => home_url('/news/'),
        'rows'  => [
            ['2026.11.20', '法改正', '育児・介護に関する制度改正のポイント'],
            ['2026.11.05', '事務所', '年末年始の営業についてのお知らせ'],
            ['2026.10.28', '募集', 'スタッフ（社会保険労務士・有資格者）募集のお知らせ'],
        ],
    ],
    [
        'title' => 'コラム',
        'more'  => home_url('/column/'),
        'rows'  => [
            ['2026.11.15', '助成金', '助成金を申請する前に確認したい3つのこと'],
            ['2026.10.30', '就業規則', '従業員が10名を超えたら、就業規則を見直すタイミング'],
            ['2026.10.12', '労働時間・残業代', '労基署の調査が入る前に確認しておきたい勤怠管理'],
        ],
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
          <?php foreach ($block['rows'] as $row) : ?>
            <li class="news-row">
              <time class="news-row__date" datetime="<?php echo esc_attr(str_replace('.', '-', $row[0])); ?>"><?php echo esc_html($row[0]); ?></time>
              <span class="news-row__tag"><?php echo esc_html($row[1]); ?></span>
              <a class="news-row__title" href="<?php echo esc_url($block['more']); ?>"><?php echo esc_html($row[2]); ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</section>
