<?php
/**
 * お問い合わせ（入力／確認／完了）の共通本体
 * 引数：step（1＝入力、2＝確認、3＝完了）／lead（見出し下の説明文）
 * フォームの中身は、固定ページ本文のショートコード（MW WP Form）が出力する。
 */
if (!defined('ABSPATH')) {
    exit;
}
$step  = (int) ($args['step'] ?? 1);
$lead  = $args['lead'] ?? '';
$steps = [1 => '入力', 2 => '確認', 3 => '完了'];
$tel   = hk_opt('office_tel');
?>
<article <?php post_class('page-article page-contact page-contact--step' . $step); ?>>
  <header class="page-head">
    <div class="container">
      <h1 class="page-head__title">お問い合わせ</h1>
      <p class="page-head__lead"><?php echo esc_html($lead); ?></p>
      <ol class="steps" aria-label="お問い合わせの流れ">
        <?php foreach ($steps as $no => $label) : ?>
          <li class="steps__item<?php echo $no === $step ? ' is-current' : ''; ?>"<?php echo $no === $step ? ' aria-current="step"' : ''; ?>>
            <span class="steps__no"><?php echo (int) $no; ?></span><?php echo esc_html($label); ?>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </header>

  <div class="section">
    <div class="container contact-layout<?php echo $step === 1 ? '' : ' contact-layout--single'; ?>">
      <div class="cform-card">
        <?php while (have_posts()) : the_post(); ?>
          <?php the_content(); ?>
        <?php endwhile; ?>
      </div>

      <?php if ($step === 1) : ?>
        <aside class="contact-aside" aria-label="その他のご相談方法">
          <div class="contact-aside__box contact-aside__box--tel">
            <p class="contact-aside__label">お電話でのご相談</p>
            <p class="contact-aside__tel"><a href="<?php echo esc_url(hk_tel_href($tel)); ?>"><?php echo esc_html($tel); ?></a></p>
            <p class="contact-aside__text"><?php echo nl2br(esc_html(hk_opt('office_hours'))); ?></p>
          </div>
          <div class="contact-aside__box">
            <h2 class="contact-aside__title">事務所へのご来所</h2>
            <p class="contact-aside__text">〒<?php echo esc_html(hk_opt('office_zip')); ?><br><?php echo esc_html(hk_opt('office_address')); ?><br><?php echo nl2br(esc_html(hk_opt('office_access'))); ?></p>
          </div>
          <div class="contact-aside__box">
            <h2 class="contact-aside__title">オンラインのご相談</h2>
            <p class="contact-aside__text">全国どちらからでも、オンラインでご相談いただけます。</p>
          </div>
        </aside>
      <?php endif; ?>
    </div>
  </div>
</article>
