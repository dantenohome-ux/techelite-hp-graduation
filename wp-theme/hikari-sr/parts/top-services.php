<?php
/**
 * TOP：サービスと料金の目安（3カード）
 * 料金は「サイト共通情報」から出力（hk_price_man／hk_price）。直書きしない。
 */
if (!defined('ABSPATH')) {
    exit;
}
$advisor_note = hk_opt('price_advisor_note');
$prices       = hk_service_prices();
$services = [
    [
        'title'  => '顧問契約（労務顧問）',
        'price'  => $prices['advisor'],
        'text'   => "日々の労務のご相談から｜法改正への対応まで。\n" . ($advisor_note ? $advisor_note . "。\n" : '') . 'スポットのご相談も承ります。',
        'anchor' => 'advisor',
    ],
    [
        'title'  => '助成金の申請',
        'price'  => $prices['subsidy'],
        'text'   => "使える助成金の確認から申請、受給まで。\n成功報酬は実際に｜受け取った額に対する割合です。",
        'anchor' => 'subsidy',
    ],
    [
        'title'  => '就業規則の作成',
        'price'  => $prices['rules'],
        'text'   => "会社の実情に合わせた作成・見直し。\n従業員が増えたタイミングでの｜整備をお手伝いします。",
        'anchor' => 'rules',
    ],
];
?>
<section class="section section--lg section--alt section--services" aria-labelledby="services-title">
  <div class="container">
    <?php
    hk_part('section-head', [
        'eyebrow' => 'SERVICE',
        'title'   => 'サービスと料金の目安',
        'lead'    => 'すべて税別の目安です。従業員数や内容により変わりますので、まずはご相談ください。',
        'id'      => 'services-title',
    ]);
    ?>
    <ul class="grid-3 service-cards">
      <?php foreach ($services as $i => $svc) : ?>
        <li class="card service-card">
          <span class="badge"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
          <h3 class="service-card__title"><?php echo esc_html($svc['title']); ?></h3>
          <p class="service-card__price"><?php echo esc_html($svc['price']); ?></p>
          <p class="service-card__text"><?php echo hk_text($svc['text'], 'narrow'); ?></p>
          <a class="service-card__link" href="<?php echo esc_url(home_url('/service/#' . $svc['anchor'])); ?>">詳しく見る →</a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
