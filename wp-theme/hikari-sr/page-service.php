<?php
/**
 * サービス紹介（固定ページ slug: service）
 * 料金・実績の数字は「サイト共通情報」から出力（直書きしない）。
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');

$prices   = hk_service_prices();
$applied  = hk_opt('stat_applied');
$granted  = hk_opt('stat_granted');
$period   = hk_opt('stat_period');
$note     = hk_opt('price_advisor_note');

$services = [
    [
        'id'     => 'advisor',
        'title'  => '顧問契約（労務顧問）',
        'price'  => $prices['advisor'],
        'note'   => ($note ?: '従業員数により変動します') . '（税別）',
        'text'   => '日々の労務のご相談から、法改正への対応まで。顧問契約でなく、スポットのご相談もお受けしています。',
        'for'    => ['労務の専任者がいない', '気軽に相談できる相手がほしい', '法改正への対応が追いつかない'],
        'covers' => ['日々の労務のご相談（電話・メール・オンライン）', '法改正の情報のご案内', '就業規則・労使協定などのご相談'],
    ],
    [
        'id'     => 'subsidy',
        'title'  => '助成金の申請',
        'price'  => $prices['subsidy'],
        'note'   => '成功報酬は、実際に受け取った助成金の額に対する割合（税別）',
        'text'   => sprintf('使える助成金の確認から、申請、受給まで。直近3年で、申請%d件のうち%d件が支給決定しています。', $applied, $granted),
        'for'    => ['使える助成金があるか知りたい', '申請の手間をかけられない', '過去に断念したことがある'],
        'covers' => ['使える助成金の確認', '申請書類の作成・提出', '受給までの手続き'],
        'flow'   => [
            ['ご相談', '使える助成金を確認します'],
            ['お申し込み', '着手金のご入金後に着手します'],
            ['申請', '書類を作成し、提出します'],
            ['受給', '成功報酬は支給決定後に請求'],
        ],
        'flow_note' => '※助成金は、要件を満たす場合に申請できます。受給をお約束するものではありません。',
    ],
    [
        'id'     => 'rules',
        'title'  => '就業規則の作成',
        'price'  => $prices['rules'],
        'note'   => '内容により変動します（税別）',
        'text'   => '会社の実情に合わせて、就業規則を作成・見直しします。従業員が増えたタイミングでの整備もお手伝いします。',
        'for'    => ['従業員が10人以上になった', '作成してから見直していない', '労働時間・残業代の扱いが不安'],
        'covers' => ['就業規則の作成・見直し', '従業員数や業種に合わせた内容の提案', '法改正に合わせた更新のご相談'],
    ],
];
$menu = [
    'advisor' => '顧問契約',
    'subsidy' => '助成金の申請',
    'rules'   => '就業規則の作成',
    'results' => '実績と事例',
    'price'   => '料金の目安',
];
$price_rows = [
    ['顧問契約（労務顧問）', $prices['advisor'], '従業員数により変動。スポットのご相談も可'],
    ['助成金の申請', $prices['subsidy'], '成功報酬は、実際に受け取った助成金の額に対する割合'],
    ['就業規則の作成', $prices['rules'], '作成・見直し。内容により変動'],
];
?>
<?php while (have_posts()) : the_post(); ?>
<article <?php post_class('page-article page-service'); ?>>
  <header class="page-head">
    <div class="container">
      <h1 class="page-head__title"><?php echo esc_html(get_the_title()); ?></h1>
      <p class="page-head__lead">顧問契約・助成金の申請・就業規則の作成。会社の状況に合わせて、必要なものからご利用いただけます。</p>
    </div>
  </header>

  <nav class="page-menu" aria-label="ページ内メニュー">
    <ul class="container page-menu__list">
      <?php foreach ($menu as $anchor => $label) : ?>
        <li><a class="page-menu__chip" href="#<?php echo esc_attr($anchor); ?>"><?php echo esc_html($label); ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>

  <?php foreach ($services as $i => $svc) : ?>
    <section id="<?php echo esc_attr($svc['id']); ?>" class="section section--lg svc<?php echo $i === 1 ? ' section--alt' : ''; ?>" aria-labelledby="<?php echo esc_attr($svc['id']); ?>-title">
      <div class="container">
        <div class="svc__row">
          <div class="svc__summary">
            <span class="badge"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
            <h2 id="<?php echo esc_attr($svc['id']); ?>-title" class="svc__title"><?php echo esc_html($svc['title']); ?></h2>
            <p class="svc__price"><?php echo esc_html($svc['price']); ?></p>
            <p class="svc__note"><?php echo esc_html($svc['note']); ?></p>
            <p class="svc__text"><?php echo esc_html($svc['text']); ?></p>
          </div>
          <div class="card svc__detail">
            <?php foreach ([['こんな方に', $svc['for']], ['対応内容', $svc['covers']]] as $group) : ?>
              <h3 class="svc__group-title"><?php echo esc_html($group[0]); ?></h3>
              <ul class="svc__list">
                <?php foreach ($group[1] as $item) : ?>
                  <li><?php echo esc_html($item); ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endforeach; ?>
          </div>
        </div>

        <?php if (!empty($svc['flow'])) : ?>
          <h3 class="svc__flow-title">ご利用の流れ</h3>
          <ol class="flow">
            <?php foreach ($svc['flow'] as $n => $step) : ?>
              <li class="card flow__step">
                <span class="flow__no">STEP <?php echo esc_html($n + 1); ?></span>
                <strong class="flow__name"><?php echo esc_html($step[0]); ?></strong>
                <span class="flow__text"><?php echo esc_html($step[1]); ?></span>
              </li>
            <?php endforeach; ?>
          </ol>
          <p class="svc__flow-note"><?php echo esc_html($svc['flow_note']); ?></p>
        <?php endif; ?>
      </div>
    </section>
  <?php endforeach; ?>

  <div id="results">
    <?php
    hk_part('top-cases', [
        'eyebrow' => 'RESULTS',
        'title'   => '助成金の実績と事例',
        'lead'    => sprintf('直近3年（%s）：申請%d件のうち、%d件が支給決定', $period, $applied, $granted),
        'id'      => 'results-title',
    ]);
    ?>
  </div>

  <section id="price" class="section section--lg section--alt" aria-labelledby="price-title">
    <div class="container">
      <?php hk_part('section-head', ['eyebrow' => 'PRICE', 'title' => '料金の目安（税別）', 'id' => 'price-title']); ?>
      <table class="price-table">
        <thead>
          <tr><th scope="col">サービス</th><th scope="col">料金の目安（税別）</th><th scope="col">備考</th></tr>
        </thead>
        <tbody>
          <?php foreach ($price_rows as $row) : ?>
            <tr>
              <th scope="row"><?php echo esc_html($row[0]); ?></th>
              <td class="price-table__price"><?php echo esc_html($row[1]); ?></td>
              <td><?php echo esc_html($row[2]); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <p class="price-note">従業員数や内容により変わりますので、まずはお気軽にご相談ください。</p>
    </div>
  </section>
  <?php hk_part('page-extra'); ?>
</article>
<?php endwhile; ?>
<?php
hk_part('cta-contact');
get_footer();
