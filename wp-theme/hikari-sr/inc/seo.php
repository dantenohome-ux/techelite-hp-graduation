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
    $office = hk_opt('office_name');
    if (is_front_page()) {
        $custom = trim((string) hk_field('seo_description', get_queried_object_id()));
        return $custom !== '' ? $custom : hk_plain('横浜市の社会保険労務士事務所です。' . hk_opt('hero_sub'));
    }
    if (function_exists('hk_is_contact_page') && hk_is_contact_page()) {
        return '助成金・就業規則・労務顧問のご相談を受け付けています。お名前・メールアドレス・相談内容を入力してお送りください。内容を確認のうえ、ご連絡します。';
    }
    if (is_singular()) {
        $id     = get_queried_object_id();
        $custom = is_page() ? trim((string) hk_field('seo_description', $id)) : '';
        if ($custom !== '') {
            return $custom;
        }
        $post = get_post($id);
        if ($post && $post->post_excerpt !== '') {
            return hk_plain($post->post_excerpt);
        }
        // ACF で内容を管理するページは、本文が空か短いので、ページごとの既定の説明を使う
        $defaults = hk_seo_page_defaults();
        if ($post && isset($defaults[$post->post_name])) {
            return $defaults[$post->post_name];
        }
        $text = $post ? hk_plain($post->post_content) : '';
        return $text !== '' ? $text : hk_plain(hk_opt('hero_sub'));
    }
    if (is_home()) {
        return '助成金・就業規則・労働時間・残業代など、労務管理について、社会保険労務士がわかりやすく解説するコラムです。申請や見直しの前に確認したいポイントをまとめています。';
    }
    if (is_category()) {
        $cat = single_cat_title('', false);
        return $cat . 'に関するコラムの一覧です。' . $office . 'の社会保険労務士が、' . $cat . 'について、実務の視点でわかりやすく解説します。';
    }
    if (is_tax('news_cat')) {
        $term = single_term_title('', false);
        return $term . 'のお知らせの一覧です。' . $office . 'からの、法改正に関する情報・事務所のお知らせ・スタッフ募集などを掲載しています。';
    }
    if (is_post_type_archive('news')) {
        return $office . 'からのお知らせの一覧です。法改正に関する情報、事務所のお知らせ、スタッフ募集などを掲載しています。';
    }
    return '';
}

/**
 * 管理画面で内容を管理する固定ページの、既定の説明（100字前後）。
 * ACF の「ページの説明」や、固定ページの抜粋があれば、そちらを優先する。
 */
function hk_seo_page_defaults() {
    $office = hk_opt('office_name');
    return [
        'about'   => $office . 'の事務所案内です。所長とスタッフの紹介、事務所の特長、所在地・営業時間・アクセスをご案内します。助成金と就業規則のご相談はお任せください。',
        'service' => '助成金の申請支援、就業規則の作成・見直し、労務顧問のサービス内容と料金の目安をご紹介します。ご相談から受給までの流れ、助成金の事例もご覧いただけます。',
        'voice'   => $office . 'をご利用いただいた企業のお客様の声をご紹介します。助成金の申請、就業規則の見直し、労務のご相談について、実際のご感想をご覧ください。',
        'faq'     => '助成金・就業規則・料金・進め方など、' . $office . 'へのご相談の前によくいただくご質問にお答えします。費用や対応の範囲も、あわせてご確認いただけます。',
    ];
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
 * OGP 画像（共通の1枚）。サイトアイコンではなく、テーマ内の画像を使う。トップ・固定ページ・一覧は、この1枚。
 */
function hk_ogp_image() {
    return get_template_directory_uri() . '/assets/img/ogp.png';
}

/**
 * 記事（コラム・お知らせ）の OGP 画像。アイキャッチがあればそれを、なければ共通の1枚。
 */
function hk_ogp_image_for_page() {
    if (is_singular(['post', 'news']) && has_post_thumbnail()) {
        $url = wp_get_attachment_image_url(get_post_thumbnail_id(), 'large');
        if ($url) {
            return $url;
        }
    }
    return hk_ogp_image();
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
    echo '<meta property="og:image" content="' . esc_url(hk_ogp_image_for_page()) . '">' . "\n";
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
        $hours = hk_opening_hours_schema(hk_opt('office_hours'));
        if ($hours) {
            $schema['openingHoursSpecification'] = $hours;
        }
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
    }

    // 記事（コラム・お知らせ）の構造化データ
    if (is_singular(['post', 'news'])) {
        $post_id = get_queried_object_id();
        $author  = is_singular('post') ? trim((string) get_the_author_meta('display_name', (int) get_post_field('post_author', $post_id))) : '';
        $article = [
            '@context'         => 'https://schema.org',
            '@type'            => is_singular('post') ? 'BlogPosting' : 'Article',
            'headline'         => wp_strip_all_tags(get_the_title($post_id)),
            'description'      => $desc,
            'image'            => hk_ogp_image_for_page(),
            'datePublished'    => get_post_time('c', true, $post_id),
            'dateModified'     => get_post_modified_time('c', true, $post_id),
            'mainEntityOfPage' => get_permalink($post_id),
            'author'           => $author !== '' ? ['@type' => 'Person', 'name' => $author] : ['@type' => 'Organization', 'name' => $site],
            'publisher'        => ['@type' => 'Organization', 'name' => $site, 'url' => home_url('/')],
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($article, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
    }
}

/**
 * 営業時間の文章（例：「平日9:00〜18:00（土日祝休み）」）から、構造化データの営業時間を作る。
 * 「平日◯:◯◯〜◯:◯◯」の形が読み取れたときだけ、月〜金で返す。読み取れなければ、出力しない（誤った情報を出さない）。
 */
function hk_opening_hours_schema($text) {
    if (!preg_match('/平日\s*(\d{1,2}):(\d{2})\s*[〜～~\-－ー]\s*(\d{1,2}):(\d{2})/u', (string) $text, $m)) {
        return [];
    }
    return [[
        '@type'     => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
        'opens'     => sprintf('%02d:%s', (int) $m[1], $m[2]),
        'closes'    => sprintf('%02d:%s', (int) $m[3], $m[4]),
    ]];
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
 * 一覧ページ（コラム・お知らせ・カテゴリ・分類）の canonical（正規 URL）。
 * WordPress 標準は、固定ページと記事の詳細にしか出さないため、一覧にはここで出す。
 * ページ送りは、そのページ自身の URL。?utm_… などのパラメータは含めない。
 */
function hk_canonical_archive() {
    if (is_singular() || is_front_page() || is_404() || is_search()) {
        return;
    }
    $base = '';
    if (is_home()) {
        $page_for_posts = (int) get_option('page_for_posts');
        $base           = $page_for_posts ? get_permalink($page_for_posts) : home_url('/');
    } elseif (is_category() || is_tax('news_cat')) {
        $link = get_term_link(get_queried_object());
        $base = is_wp_error($link) ? '' : $link;
    } elseif (is_post_type_archive('news')) {
        $base = get_post_type_archive_link('news');
    }
    if (!$base) {
        return;
    }
    $paged = (int) get_query_var('paged');
    if ($paged > 1) {
        global $wp_rewrite;
        $base = user_trailingslashit(trailingslashit($base) . $wp_rewrite->pagination_base . '/' . $paged);
    }
    echo '<link rel="canonical" href="' . esc_url($base) . '">' . "\n";
}
add_action('wp_head', 'hk_canonical_archive', 6);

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
