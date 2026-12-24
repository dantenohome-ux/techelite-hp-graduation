<?php
/**
 * よくあるご質問（固定ページ slug: faq）
 * ACF リピーター faqs（質問 faq_q／回答 faq_a。「サイト共通情報」の E で入力）。開閉は <details> で実装（JS不要）。先頭3件は開いた状態。
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');

// 入力は「サイト共通情報」の E。以前、固定ページ側に入力した内容が残っている場合も、その内容を表示する
$faqs = hk_rows('faqs', 'option', hk_rows('faqs', get_queried_object_id(), hk_defaults()['faqs']));

// 検索結果用の構造化データ（FAQPage）
$schema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(function ($row) {
        return [
            '@type'          => 'Question',
            'name'           => wp_strip_all_tags($row['faq_q'] ?? ''),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => wp_strip_all_tags($row['faq_a'] ?? '')],
        ];
    }, $faqs),
];
?>
<?php while (have_posts()) : the_post(); ?>
<article <?php post_class('page-article page-faq'); ?>>
  <header class="page-head">
    <div class="container">
      <h1 class="page-head__title"><?php echo esc_html(get_the_title()); ?></h1>
      <p class="page-head__lead">ご相談の前に、よくいただくご質問をまとめました。</p>
    </div>
  </header>

  <section class="section" aria-label="よくあるご質問一覧">
    <div class="container">
      <div class="faq-list">
        <?php foreach ($faqs as $i => $row) : ?>
          <details class="faq"<?php echo $i < 3 ? ' open' : ''; ?>>
            <summary class="faq__q">
              <span class="faq__mark" aria-hidden="true">Q</span>
              <span class="faq__q-text"><?php echo esc_html($row['faq_q'] ?? ''); ?></span>
            </summary>
            <div class="faq__a">
              <span class="faq__mark faq__mark--a" aria-hidden="true">A</span>
              <div class="faq__a-text"><?php echo wp_kses_post(wpautop($row['faq_a'] ?? '')); ?></div>
            </div>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <script type="application/ld+json"><?php echo wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
  <?php hk_part('page-extra'); ?>
</article>
<?php endwhile; ?>
<?php
hk_part('cta-contact');
get_footer();
