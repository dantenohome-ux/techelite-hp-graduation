<?php
/**
 * パンくず（自前実装）＋ BreadcrumbList 構造化データ
 */
if (!defined('ABSPATH')) {
    exit;
}
if (is_front_page()) {
    return;
}

$crumbs = array_merge([['label' => 'ホーム', 'url' => home_url('/')]], hk_breadcrumb_items());

$schema = [
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => [],
];
foreach ($crumbs as $i => $crumb) {
    $schema['itemListElement'][] = [
        '@type'    => 'ListItem',
        'position' => $i + 1,
        'name'     => $crumb['label'],
    ] + ($crumb['url'] ? ['item' => $crumb['url']] : []);
}
?>
<nav class="breadcrumb" aria-label="パンくずリスト">
  <ol class="breadcrumb__list container">
    <?php foreach ($crumbs as $crumb) : ?>
      <li class="breadcrumb__item">
        <?php if ($crumb['url']) : ?>
          <a href="<?php echo esc_url($crumb['url']); ?>"><?php echo esc_html($crumb['label']); ?></a>
        <?php else : ?>
          <span aria-current="page"><?php echo esc_html($crumb['label']); ?></span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
</nav>
<script type="application/ld+json"><?php echo wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
