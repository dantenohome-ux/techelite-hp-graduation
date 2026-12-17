<?php
/**
 * SEO（設計書 §12）
 * title・description・OGP・noindex・構造化データ（LocalBusiness）。
 * プラグインは使わず、必要最低限だけをテーマで出力する。
 * パンくずの構造化データ（BreadcrumbList）は parts/breadcrumb.php。
 */
if (!defined('ABSPATH')) {
    exit;
}

/**
 * タイトルは「ページ名｜事務所名」（全角の縦線、前後に空白なし）。
 * WordPress 標準は「ページ名 ｜ 事務所名」と空白が入るため、1つの文字列にまとめる。
 */
add_filter('document_title_parts', function ($parts) {
    if (is_404()) {
        $parts['title'] = 'ページが見つかりません'; // 画面の見出しと同じ表記にそろえる
    }
    if (!empty($parts['site']) && !empty($parts['title']) && $parts['title'] !== $parts['site']) {
        $parts['title'] .= '｜' . $parts['site'];
        unset($parts['site']);
    }
    return $parts;
});

/**
 * 固定ページは、ACF の seo_title があればそれを使う（「◯◯｜事務所名」。トップだけは入力した文字のまま）。
 * 未入力なら WordPress 標準（ページ名｜事務所名。トップは事務所名のみ）。
 */
add_filter('pre_get_document_title', function ($title) {
    if (is_page()) {
        $custom = trim((string) hk_field('seo_title', get_queried_object_id()));
        if ($custom !== '') {
            // トップは、入力した文字をそのままタイトルにする（トップのタイトルが事務所名だけにならないように）
            return is_front_page() ? $custom : $custom . '｜' . hk_opt('office_name');
        }
    }
    return $title;
});

/**
 * ページの説明（description）。固定ページは ACF の seo_description、なければ本文冒頭から自動生成。
 */
function hk_seo_description() {
    if (is_front_page()) {
        $custom = trim((string) hk_field('seo_description', get_queried_object_id()));
        return $custom !== '' ? $custom : hk_plain(hk_opt('hero_sub'));
    }
    if (function_exists('hk_is_contact_page') && hk_is_contact_page()) {
        return '助成金・就業規則・労務顧問のご相談を受け付けています。フォームから、内容を入力してお送りください。';
    }
    if (is_singular()) {
        $id     = get_queried_object_id();
        $custom = is_page() ? trim((string) hk_field('seo_description', $id)) : '';
        if ($custom !== '') {
            return $custom;
        }
        $post = get_post($id);
        $text = $post ? hk_plain($post->post_excerpt !== '' ? $post->post_excerpt : $post->post_content) : '';
        return $text !== '' ? $text : hk_plain(hk_opt('hero_sub'));
    }
    if (is_home()) {
        return '助成金・就業規則・労務管理について、社会保険労務士がわかりやすく解説するコラムです。';
    }
    if (is_category()) {
        return single_cat_title('', false) . 'に関するコラムの一覧です。' . hk_opt('office_name') . 'が解説します。';
    }
    if (is_post_type_archive('news') || is_tax('news_cat')) {
        return hk_opt('office_name') . 'からのお知らせの一覧です。';
    }
    return '';
}

/**
 * タグ・ブロックコメントを除き、空白を詰めて110字に丸める。
 */
function hk_plain($html) {
    $text = wp_strip_all_tags(strip_shortcodes((string) $html), true);
    $text = trim(preg_replace('/\s+/u', ' ', $text));
    return mb_strlen($text) > 110 ? mb_substr($text, 0, 110) . '…' : $text;
}

/**
 * OGP 画像（共通の1枚）。サイトアイコンではなく、テーマ内の画像を使う。
 */
function hk_ogp_image() {
    return get_template_directory_uri() . '/assets/img/ogp.png';
}

/**
 * 確認・完了ページ、404、検索結果は検索結果に出さない。
 */
add_filter('wp_robots', function ($robots) {
    if (is_404() || is_search() || (function_exists('hk_is_contact_page') && hk_is_contact_page() && !is_page('contact'))) {
        $robots['noindex'] = true;
        $robots['follow']  = true;
        unset($robots['max-image-preview']);
    }
    return $robots;
});

/**
 * <head> に description・OGP・構造化データを出力。
 */
function hk_seo_head() {
    $desc = hk_seo_description();
    $site = hk_opt('office_name');
    $url  = is_singular() ? get_permalink() : home_url(add_query_arg([]));
    if ($desc !== '') {
        echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    }
    echo '<meta property="og:locale" content="ja_JP">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($site) . '">' . "\n";
    echo '<meta property="og:type" content="' . (is_singular(['post', 'news']) ? 'article' : 'website') . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
    if ($desc !== '') {
        echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    }
    if ($url !== '') {
        echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    }
    echo '<meta property="og:image" content="' . esc_url(hk_ogp_image()) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

    if (is_front_page()) {
        $schema = [
            '@context'    => 'https://schema.org',
            '@type'       => 'LocalBusiness',
            'name'        => $site,
            'url'         => home_url('/'),
            'image'       => hk_ogp_image(),
            'telephone'   => hk_opt('office_tel'),
            'email'       => hk_opt('office_mail'),
            'address'     => [
                '@type'           => 'PostalAddress',
                'postalCode'      => hk_opt('office_zip'),
                'addressRegion'   => '神奈川県',
                'addressLocality' => '横浜市',
                'streetAddress'   => preg_replace('/^神奈川県横浜市/u', '', (string) hk_opt('office_address')),
                'addressCountry'  => 'JP',
            ],
            'areaServed'  => hk_opt('office_area'),
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
    }
}
add_action('wp_head', 'hk_seo_head', 5);

/**
 * ファビコン。管理画面の「サイトアイコン」が設定されていれば WordPress 標準の出力に任せ、
 * 未設定のときだけ、テーマ同梱の画像（assets/img）を出す。
 */
function hk_favicon() {
    if (has_site_icon()) {
        return;
    }
    $base = get_template_directory_uri() . '/assets/img/';
    echo '<link rel="icon" href="' . esc_url($base . 'favicon.svg') . '" type="image/svg+xml">' . "\n";
    echo '<link rel="icon" href="' . esc_url($base . 'favicon.ico') . '" sizes="48x48">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url($base . 'apple-touch-icon.png') . '">' . "\n";
}
add_action('wp_head', 'hk_favicon', 6);

/**
 * 存在しないURLは、トップへ飛ばさず 404 ページを表示する（検索エンジンに404と伝えるため）。
 * 固定ページのURL規則が個別に作られる設定では、どの規則にも合わないURLがトップ扱いになり、
 * 200（正常）のままトップへ転送されてしまう。規則に合わなかったときは 404 にする。
 */
add_action('parse_request', function ($wp) {
    if ($wp->request !== '' && $wp->matched_rule === '' && empty($wp->query_vars)) {
        $wp->query_vars['error'] = '404';
    }
});

/**
 * XML サイトマップ（WordPress 標準）から、検索結果に出さないページを外す。
 * ・お問い合わせの確認・完了ページ（noindex のため）
 * ・投稿者のページ（コラム一覧へ移動するため）
 */
add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
    if ($post_type === 'page') {
        $exclude = [];
        foreach (['contact/confirm', 'contact/thanks'] as $path) {
            $page = get_page_by_path($path);
            if ($page) {
                $exclude[] = $page->ID;
            }
        }
        $args['post__not_in'] = array_merge($args['post__not_in'] ?? [], $exclude);
    }
    return $args;
}, 10, 2);
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    return $name === 'users' ? false : $provider;
}, 10, 2);
