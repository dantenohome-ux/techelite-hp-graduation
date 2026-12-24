<?php
/**
 * 共通ヘルパー
 */
if (!defined('ABSPATH')) {
    exit;
}

/**
 * サイト共通情報（ACF Options）を取得。未導入・未入力なら既定値。
 */
function hk_opt($name) {
    $value = function_exists('get_field') ? get_field($name, 'option') : null;
    if ($value === null || $value === '' || $value === false) {
        $defaults = hk_defaults();
        return $defaults[$name] ?? '';
    }
    return $value;
}

/**
 * 固定ページ等のACFフィールドを取得（未導入・未入力なら $fallback）。
 */
function hk_field($name, $post_id = false, $fallback = '') {
    $value = function_exists('get_field') ? get_field($name, $post_id) : null;
    return ($value === null || $value === '' || $value === false) ? $fallback : $value;
}

/**
 * 料金の整形。3桁区切り＋単位。例：hk_price('price_rules') → 150,000円〜（税別）
 * テンプレートに数字を直書きしないための関数。
 */
function hk_price($key, $with_tax_note = true) {
    $n = hk_opt($key);
    if (!is_numeric($n)) {
        return '';
    }
    if ($key === 'price_subsidy_rate') {
        return number_format_i18n((float) $n) . '%';
    }
    $text = number_format_i18n((float) $n) . '円';
    if ($key === 'price_advisor' || $key === 'price_rules') {
        $text .= '〜';
    }
    if ($with_tax_note) {
        $text .= '（税別）';
    }
    return $text;
}

/**
 * 繰り返しフィールド（ACF PRO のリピーター）の行を取得。未導入・未入力なら $default。
 */
function hk_rows($name, $post_id, $default) {
    $rows = function_exists('get_field') ? get_field($name, $post_id) : null;
    return (is_array($rows) && $rows) ? $rows : $default;
}

/**
 * 料金を「3万円」「15万円」の短い表記に整形（カード見出し用）。万円で割り切れない場合は「円」。
 */
function hk_price_man($key) {
    $n = hk_opt($key);
    if (!is_numeric($n)) {
        return '';
    }
    $n = (int) $n;
    if ($n >= 10000 && $n % 10000 === 0) {
        return number_format_i18n($n / 10000) . '万円';
    }
    return number_format_i18n($n) . '円';
}

/**
 * 3サービスの料金表記（TOPのカード・サービス紹介・料金表で共通）。数字は Options 由来。
 */
function hk_service_prices() {
    return [
        'advisor' => '月' . hk_price_man('price_advisor') . '〜',
        'subsidy' => '着手金' . hk_price_man('price_subsidy_fee') . '＋成功報酬' . hk_price('price_subsidy_rate'),
        'rules'   => hk_price_man('price_rules') . '〜',
    ];
}

/**
 * 電話番号を tel: リンク用に整形（ハイフン・空白を除去）。
 */
function hk_tel_href($tel) {
    return 'tel:' . preg_replace('/[^0-9+]/', '', (string) $tel);
}

/**
 * 所長の写真（<img>）。トップのメイン画像・ごあいさつ・事務所案内で同じ1枚を使う。
 * 事務所案内の ACF「所長の写真」（boss_photo）に画像が入っていればそれを優先し、
 * 無ければテーマ内の仮写真（assets/img/boss.webp）を出す。
 * 仮写真：Pexels（RDNE Stock project）、Pexels ライセンス。本番では ACF から差し替える。
 *
 * @param bool $priority true のとき、先頭表示用に遅延読み込みを外す（トップのメイン画像・事務所案内の所長の写真）
 */
function hk_boss_photo($priority = false) {
    $about    = get_page_by_path('about');
    $photo    = $about ? hk_field('boss_photo', $about->ID, '') : '';
    $alt      = '所長 丸山 浩之（社会保険労務士）';
    $img_attr = ['alt' => $alt, 'class' => 'boss-photo__img'];
    $img_attr += $priority ? ['loading' => 'eager', 'fetchpriority' => 'high'] : ['loading' => 'lazy'];
    if ($photo) {
        $html = wp_get_attachment_image(is_array($photo) ? $photo['ID'] : $photo, 'large', false, $img_attr);
        if ($html) {
            return $html;
        }
    }
    $attrs = '';
    foreach ($img_attr + ['width' => 800, 'height' => 964, 'decoding' => 'async'] as $k => $v) {
        $attrs .= ' ' . $k . '="' . esc_attr($v) . '"';
    }
    return '<img src="' . esc_url(get_template_directory_uri() . '/assets/img/boss.webp') . '"' . $attrs . '>';
}

/**
 * お問い合わせページのURL。
 */
function hk_contact_url() {
    return home_url('/contact/');
}

/**
 * テーマ内パーツを読み込む（parts/xxx.php）。
 */
function hk_part($name, $args = []) {
    get_template_part('parts/' . $name, null, $args);
}

/**
 * ナビ項目の既定（メニュー未設定時のフォールバック）。
 * $location: 'global' | 'footer'
 */
function hk_fallback_menu($location = 'global') {
    $items = hk_default_menu();
    if ($location === 'footer') {
        $items[] = ['プライバシーポリシー', '/privacy/'];
    }
    echo '<ul class="' . esc_attr($location) . '-nav__list">';
    foreach ($items as $item) {
        $url     = home_url($item[1]);
        $class   = ($item[1] === '/contact/' && $location === 'global') ? ' is-cta' : '';
        $current = hk_nav_is_current($item[1]);
        printf(
            '<li class="menu-item%s%s"><a href="%s"%s>%s</a></li>',
            esc_attr($class),
            $current ? ' current-menu-item' : '',
            esc_url($url),
            $current ? ' aria-current="page"' : '',
            esc_html($item[0])
        );
    }
    echo '</ul>';
}

/**
 * 「お問い合わせ」へのメニュー項目に CTA クラスを自動付与。
 */
function hk_menu_cta_class($classes, $item) {
    $path = wp_parse_url($item->url, PHP_URL_PATH);
    if ($path && untrailingslashit($path) === untrailingslashit(wp_parse_url(hk_contact_url(), PHP_URL_PATH))) {
        $classes[] = 'is-cta';
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'hk_menu_cta_class', 10, 2);

/**
 * ナビの項目が、いま表示しているページ（またはその配下）か。$path は「/column/」のようなサイト内パス。
 * 標準の判定は固定ページだけなので、コラム詳細（投稿）・お知らせ（CPT）・お問い合わせの確認／完了も含める。
 */
function hk_nav_is_current($path) {
    $path = untrailingslashit((string) $path);
    switch ($path) {
        case '':
            return is_front_page();
        case '/column':
            return is_home() || is_singular('post') || is_category();
        case '/news':
            return is_post_type_archive('news') || is_singular('news') || is_tax('news_cat');
        case '/contact':
            return function_exists('hk_is_contact_page') && hk_is_contact_page();
    }
    if (is_page() && !is_front_page()) {
        $current = wp_parse_url(get_permalink(get_queried_object_id()), PHP_URL_PATH);
        return untrailingslashit((string) $current) === $path;
    }
    return false;
}

/**
 * wp_nav_menu の項目に、現在地のクラスと aria-current を付ける（見た目は CSS の .current-menu-item）。
 */
function hk_menu_current_class($classes, $item) {
    $path = wp_parse_url($item->url, PHP_URL_PATH);
    if ($path && hk_nav_is_current(preg_replace('#^' . preg_quote(untrailingslashit((string) wp_parse_url(home_url('/'), PHP_URL_PATH)), '#') . '#', '', $path))) {
        $classes[] = 'current-menu-item';
    }
    return array_values(array_unique($classes));
}
add_filter('nav_menu_css_class', 'hk_menu_current_class', 10, 2);

function hk_menu_current_attr($atts, $item) {
    if (in_array('current-menu-item', (array) $item->classes, true)) {
        $atts['aria-current'] = 'page';
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'hk_menu_current_attr', 10, 2);

/**
 * パンくずの項目を返す。[['label' => 表示名, 'url' => URL（現在地は空）], ...]
 * トップは含めない（パーツ側で先頭に付ける）。
 */
function hk_breadcrumb_items() {
    $items = [];

    if (is_page()) {
        $ancestors = array_reverse(get_post_ancestors(get_the_ID()));
        foreach ($ancestors as $id) {
            $items[] = ['label' => get_the_title($id), 'url' => get_permalink($id)];
        }
        $items[] = ['label' => get_the_title(), 'url' => ''];
    } elseif (is_home()) {
        $items[] = ['label' => 'コラム', 'url' => ''];
    } elseif (is_singular('post')) {
        $items[] = ['label' => 'コラム', 'url' => get_permalink((int) get_option('page_for_posts')) ?: home_url('/column/')];
        $items[] = ['label' => get_the_title(), 'url' => ''];
    } elseif (is_category()) {
        $items[] = ['label' => 'コラム', 'url' => home_url('/column/')];
        $items[] = ['label' => single_cat_title('', false), 'url' => ''];
    } elseif (is_post_type_archive('news')) {
        $items[] = ['label' => 'お知らせ', 'url' => ''];
    } elseif (is_singular('news')) {
        $items[] = ['label' => 'お知らせ', 'url' => home_url('/news/')];
        $items[] = ['label' => get_the_title(), 'url' => ''];
    } elseif (is_tax('news_cat')) {
        $items[] = ['label' => 'お知らせ', 'url' => home_url('/news/')];
        $items[] = ['label' => single_term_title('', false), 'url' => ''];
    } elseif (is_404()) {
        $items[] = ['label' => 'ページが見つかりません', 'url' => ''];
    } else {
        $items[] = ['label' => wp_get_document_title(), 'url' => ''];
    }

    return $items;
}

/**
 * ページ末尾の「お問い合わせ帯」を出すか。
 * プライバシーポリシー・お問い合わせ（入力／確認／完了）では出さない。
 */
function hk_show_cta_band() {
    if (is_page('privacy') || is_404()) {
        return false;
    }
    if (function_exists('hk_is_contact_page') && hk_is_contact_page()) {
        return false;
    }
    return true;
}

/**
 * コラム記事末尾の「関連サービスへの案内」。カテゴリのスラッグから出し分ける。
 * 戻り値：[見出し, 説明, ボタン名, サービス紹介ページのアンカー]
 */
function hk_column_service($slug) {
    $map = [
        'subsidy' => ['助成金の申請をご検討の方へ', '使える助成金の確認から、申請、受給まで対応します。', '助成金の申請を見る', 'subsidy'],
        'rules'   => ['就業規則の作成をご検討の方へ', '会社の実情に合わせて、就業規則を作成・見直しします。', '就業規則の作成を見る', 'rules'],
    ];
    return $map[$slug] ?? ['労務のご相談をご検討の方へ', '日々の労務のご相談から、法改正への対応まで、継続してサポートします。', '顧問契約を見る', 'advisor'];
}

/**
 * コラムの一覧ページ（投稿ページ）のURL。
 */
function hk_column_url() {
    $id = (int) get_option('page_for_posts');
    return $id ? get_permalink($id) : home_url('/column/');
}

/**
 * お知らせの一覧ページのURL。
 */
function hk_news_url() {
    return get_post_type_archive_link('news') ?: home_url('/news/');
}

/**
 * 文章を出力用に整える（エスケープ済みHTMLを返す）。
 * - 入力された改行は、そのまま <br> にする。
 * - 全角の縦線「｜」は、画面幅によって効く改行にする（$mode で決まる）。
 *     'narrow'：カードの幅が狭い画面（PC・スマホ。タブレットは除く）で改行
 *     'sp'    ：スマホ（767px 以下）だけで改行
 *     'none'  ：「｜」を取り除く（改行しない）
 * - 「¦」（破線の縦線）は、PC（901px 以上）だけで効く改行にする（'none' では取り除く）。
 */
function hk_text($text, $mode = 'narrow') {
    $html = nl2br(esc_html((string) $text));
    $br   = $mode === 'sp' ? '<br class="br-sp">' : ($mode === 'narrow' ? '<br class="br-n">' : '');
    $pc   = $mode === 'none' ? '' : '<br class="br-pc">';
    return str_replace(['｜', '¦'], [$br, $pc], $html);
}

/**
 * 地図の入力欄（Google マップの「地図を埋め込む」のコード）から、地図の URL だけを取り出す。
 * Google マップの埋め込み用の URL（https://www.google.com/maps/embed…）以外は、使わない（空文字を返す）。
 * 引用符の前に「\」が付いた形（\"）で保存されていても、読み取れる。
 */
function hk_map_embed_src($raw) {
    if (!is_string($raw) || !preg_match('#\bsrc\s*=\s*\\\\?["\']([^"\'\\\\]+)#i', $raw, $m)) {
        return '';
    }
    $url   = html_entity_decode(trim($m[1]), ENT_QUOTES);
    $parts = wp_parse_url($url);
    $host  = strtolower((string) ($parts['host'] ?? ''));
    $path  = (string) ($parts['path'] ?? '');
    if (($parts['scheme'] ?? '') !== 'https' || !in_array($host, ['www.google.com', 'maps.google.com'], true) || strpos($path, '/maps/embed') !== 0) {
        return '';
    }
    return $url;
}

/**
 * 本文中の、他サイトへのリンクを、別のタブで開く。
 * 管理画面で本文を書き換えても効くよう、出力時に付ける（target と rel が、すでにあるリンクは、そのまま）。
 */
function hk_external_links_new_tab($content) {
    if (strpos($content, 'href=') === false || !class_exists('WP_HTML_Tag_Processor')) {
        return $content;
    }
    $host = wp_parse_url(home_url(), PHP_URL_HOST);
    $tags = new WP_HTML_Tag_Processor($content);
    while ($tags->next_tag('a')) {
        $href = (string) $tags->get_attribute('href');
        if (!preg_match('#^https?://#i', $href)) {
            continue;
        }
        $link_host = wp_parse_url($href, PHP_URL_HOST);
        if (!$link_host || strcasecmp($link_host, (string) $host) === 0 || $tags->get_attribute('target')) {
            continue;
        }
        $tags->set_attribute('target', '_blank');
        $tags->set_attribute('rel', 'noopener noreferrer');
    }
    return $tags->get_updated_html();
}
add_filter('the_content', 'hk_external_links_new_tab', 20);
