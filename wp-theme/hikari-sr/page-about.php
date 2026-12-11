<?php
/**
 * 事務所案内（固定ページ slug: about）
 * 所長・スタッフ・事務所情報は ACF（未導入時は既定値）。本文エディタの内容は、末尾に「補足」として表示する（parts/page-extra.php）。
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
hk_part('breadcrumb');

$defaults  = hk_defaults();
$page_id   = get_queried_object_id();
$boss_name = hk_field('boss_name', $page_id, $defaults['boss_name']);
// 「所長　社会保険労務士　丸山 浩之」→ 氏名と肩書きに分ける（氏名は末尾）
$name_parts = preg_split('/　+/u', trim($boss_name));
$name_only  = end($name_parts);
$boss_photo = hk_field('boss_photo', $page_id, '');
$career     = hk_field('boss_career', $page_id, $defaults['boss_career']);
$message    = hk_field('boss_message', $page_id, $defaults['boss_message']);
$staff      = hk_rows('staff', $page_id, $defaults['staff']);
$years      = hk_opt('stat_years');
$open       = hk_opt('stat_open_years');
$reg_no     = hk_opt('office_reg_no');
$tel        = hk_opt('office_tel');
$fax        = hk_opt('office_fax');
$mail       = hk_opt('office_mail');
$map        = hk_opt('office_map');

$career_rows = [
    '資格'     => sprintf('社会保険労務士（登録番号 %s）', $reg_no),
    '経歴'     => sprintf('社会保険労務士 %s年（開業%s年目）', $years, $open),
    '得意分野' => '助成金の申請／就業規則の作成',
];
$features = [
    ['title' => '担当が変わらない', 'body' => '所長が最後まで対応します。そのたびに事情を説明し直す必要はありません。'],
    ['title' => 'スポットのご相談も可', 'body' => '顧問契約でなくても、ご相談いただけます。まずはお気軽にご連絡ください。'],
    ['title' => 'オンラインで全国に対応', 'body' => '事務所から車で1時間ほどの地域は訪問も可能です。それ以外は、オンラインで全国に対応します。'],
];
$office_rows = [
    '事務所名'   => esc_html(hk_opt('office_name')),
    '所長'       => esc_html($name_only . '（社会保険労務士）'),
    '所在地'     => esc_html('〒' . hk_opt('office_zip') . ' ' . hk_opt('office_address')),
    '電話 ／ FAX' => '<a href="' . esc_url(hk_tel_href($tel)) . '">' . esc_html($tel) . '</a> ／ ' . esc_html($fax),
    'メール'     => '<a href="' . esc_url('mailto:' . $mail) . '">' . esc_html($mail) . '</a>',
    '営業時間'   => nl2br(esc_html(hk_opt('office_hours'))),
    '所属会'     => esc_html(hk_opt('office_assoc') . ' 会員　登録番号 ' . $reg_no),
    '対応エリア' => esc_html(hk_opt('office_area')),
];
$access_lines = preg_split('/\R/u', trim(hk_opt('office_access')), 2);
?>
<?php while (have_posts()) : the_post(); ?>
<article <?php post_class('page-article page-about'); ?>>
  <header class="page-head">
    <div class="container">
      <h1 class="page-head__title"><?php the_title(); ?></h1>
      <p class="page-head__lead">3名の小さな事務所だからこそ、所長が最初から最後まで対応します。</p>
    </div>
  </header>

  <section class="section section--lg" aria-labelledby="boss-title">
    <div class="container greeting greeting--top">
      <?php if ($boss_photo) : ?>
        <div class="greeting__photo greeting__photo--img">
          <?php echo wp_get_attachment_image(is_array($boss_photo) ? $boss_photo['ID'] : $boss_photo, 'large'); ?>
        </div>
      <?php else : ?>
        <div class="greeting__photo about__photo" role="img" aria-label="所長 プロフィール写真（準備中）">
          <p>所長 プロフィール写真</p>
        </div>
      <?php endif; ?>
      <div class="greeting__copy">
        <p class="section-head__en">DIRECTOR</p>
        <h2 id="boss-title" class="about__name"><?php echo esc_html($name_only); ?></h2>
        <p class="about__role">社会保険労務士　／　所長</p>
        <p class="greeting__lead">「<?php echo esc_html($message); ?>」</p>
        <p class="greeting__body"><?php echo nl2br(esc_html($career)); ?></p>
        <dl class="career">
          <?php foreach ($career_rows as $label => $value) : ?>
            <div class="career__row">
              <dt><?php echo esc_html($label); ?></dt>
              <dd><?php echo esc_html($value); ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
      </div>
    </div>
  </section>

  <section class="section section--lg section--alt" aria-labelledby="staff-title">
    <div class="container">
      <?php hk_part('section-head', ['eyebrow' => 'STAFF', 'title' => 'スタッフ紹介', 'id' => 'staff-title']); ?>
      <ul class="staff-list">
        <?php foreach ($staff as $row) : ?>
          <li class="card staff">
            <span class="staff__avatar" aria-hidden="true"><?php echo esc_html($row['staff_name'] ?? ''); ?></span>
            <div class="staff__info">
              <h3 class="staff__name"><?php echo esc_html($row['staff_name'] ?? ''); ?></h3>
              <p class="staff__license"><?php echo esc_html($row['staff_license'] ?? ''); ?></p>
              <p class="staff__comment"><?php echo esc_html($row['staff_comment'] ?? ''); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="section section--lg" aria-labelledby="features-title">
    <div class="container">
      <?php hk_part('section-head', ['eyebrow' => 'FEATURES', 'title' => '事務所の3つの特長', 'id' => 'features-title']); ?>
      <ol class="grid-3 reasons">
        <?php foreach ($features as $i => $f) : ?>
          <li class="card reason reason--tint">
            <span class="badge"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
            <h3 class="reason__title"><?php echo esc_html($f['title']); ?></h3>
            <p class="reason__body"><?php echo esc_html($f['body']); ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <section class="section section--lg section--alt" aria-labelledby="office-title">
    <div class="container">
      <?php hk_part('section-head', ['eyebrow' => 'OFFICE', 'title' => '事務所情報・アクセス', 'id' => 'office-title']); ?>
      <div class="office">
        <dl class="card office__table">
          <?php foreach ($office_rows as $label => $html) : ?>
            <div class="office__row">
              <dt><?php echo esc_html($label); ?></dt>
              <dd><?php echo $html; // 各値は上で esc_html／esc_url 済み ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
        <div class="office__access">
          <?php if ($map) : ?>
            <?php
            // ACF の oEmbed は iframe の HTML を、URL 入力なら URL を返す。どちらでも表示できるようにする
            $map_html = (strpos($map, '<iframe') !== false)
                ? wp_kses($map, ['iframe' => ['src' => true, 'width' => true, 'height' => true, 'title' => true, 'loading' => true, 'allowfullscreen' => true, 'referrerpolicy' => true, 'style' => true]])
                : wp_oembed_get($map);
            ?>
            <div class="office__map"><?php echo $map_html ?: ''; // 上で wp_kses／oEmbed 済み ?></div>
          <?php else : ?>
            <div class="office__map office__map--ph" role="img" aria-label="地図（準備中）"><p>地図（Google マップ）</p></div>
          <?php endif; ?>
          <h3 class="office__access-title"><?php echo esc_html($access_lines[0] ?? ''); ?></h3>
          <?php if (!empty($access_lines[1])) : ?>
            <p class="office__access-text"><?php echo nl2br(esc_html($access_lines[1])); ?></p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
  <?php hk_part('page-extra'); ?>
</article>
<?php endwhile; ?>
<?php
hk_part('cta-contact');
get_footer();
