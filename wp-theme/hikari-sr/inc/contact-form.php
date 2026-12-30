<?php
/**
 * お問い合わせフォーム（MW WP Form）の設定（設計書 §9）
 *
 * ・フォーム本体（inc/contact-form.html）と各種設定を、初回のみ自動で登録する
 * ・迷惑メール対策：ハニーポット／本文のリンク拒否／reCAPTCHA v3（独自の検証ルール）
 * ・受信メールに「送信日時」「送信元ページURL」を入れるためのメールタグ
 *
 * MW WP Form が無い環境では、何も動かない。
 * reCAPTCHA は、wp-config.php に HK_RECAPTCHA_SITE_KEY／HK_RECAPTCHA_SECRET_KEY を定義したときだけ有効になる。
 */
if (!defined('ABSPATH')) {
    exit;
}

/**
 * 検証ルール（MW WP Form の拡張）
 * MW WP Form が有効なときだけ定義する。
 */
if (class_exists('MW_WP_Form_Abstract_Validation_Rule')) {

    /**
     * ハニーポット：人には見えない欄が入力されていたら、機械による送信とみなして拒否する。
     */
    class HK_Validation_Rule_Blank extends MW_WP_Form_Abstract_Validation_Rule {
        protected $name = 'hk_blank';

        public function rule($name, array $options = array()) {
            $value = $this->Data->get($name);
            if ($value === null || $value === '') {
                return;
            }
            return '送信できませんでした。';
        }

        public function admin($key, $value) {
        }
    }

    /**
     * 本文にリンク（URL）を含む場合は拒否する（迷惑メール対策）。
     */
    class HK_Validation_Rule_NoLink extends MW_WP_Form_Abstract_Validation_Rule {
        protected $name = 'hk_nolink';

        public function rule($name, array $options = array()) {
            $value = (string) $this->Data->get($name);
            if ($value === '' || !preg_match('#(https?://|www\.)#i', $value)) {
                return;
            }
            return 'リンク（URL）を含む内容は送信できません。URLを除いてご入力ください。';
        }

        public function admin($key, $value) {
        }
    }

    /**
     * reCAPTCHA v3：サーバー側で、Google にトークンを照会して確認する。
     * キーが未設定の環境（開発など）では、何もしない。
     */
    class HK_Validation_Rule_Recaptcha extends MW_WP_Form_Abstract_Validation_Rule {
        protected $name = 'hk_recaptcha';

        public function rule($name, array $options = array()) {
            // 送信（POST）のときだけ確認する。入力画面の表示だけで、エラーを出さないため
            if (!hk_recaptcha_enabled() || !isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
                return;
            }
            $token   = (string) $this->Data->get($name);
            $message = '送信できませんでした。お手数ですが、ページを再読み込みして、もう一度お試しください。';
            if ($token === '') {
                return $message;
            }
            $response = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', [
                'timeout' => 10,
                'body'    => [
                    'secret'   => HK_RECAPTCHA_SECRET_KEY,
                    'response' => $token,
                ],
            ]);
            if (is_wp_error($response)) {
                return $message;
            }
            $result = json_decode(wp_remote_retrieve_body($response), true);
            $score  = isset($result['score']) ? (float) $result['score'] : 0;
            if (empty($result['success']) || ($result['action'] ?? '') !== 'contact' || $score < 0.5) {
                return $message;
            }
        }

        public function admin($key, $value) {
        }
    }

    // 検証ルールの登録は、インスタンスを作るだけでよい（MW WP Form が拾う）
    new HK_Validation_Rule_Blank();
    new HK_Validation_Rule_NoLink();
    new HK_Validation_Rule_Recaptcha();
}

/**
 * reCAPTCHA を使うか（キーが両方定義されているとき）
 */
function hk_recaptcha_enabled() {
    return defined('HK_RECAPTCHA_SITE_KEY') && defined('HK_RECAPTCHA_SECRET_KEY')
        && HK_RECAPTCHA_SITE_KEY !== '' && HK_RECAPTCHA_SECRET_KEY !== '';
}

/**
 * お問い合わせフォーム（MW WP Form の投稿）の ID。無ければ 0。
 */
function hk_contact_form_id() {
    $id = (int) get_option('hk_contact_form_id');
    return ($id && get_post_type($id) === 'mw-wp-form') ? $id : 0;
}

/**
 * 受信メール・自動返信メールの本文（項目一覧）
 */
function hk_contact_mail_fields() {
    $rows = [
        'お名前'             => '{name}',
        '会社名'             => '{company}',
        'メールアドレス'     => '{email}',
        '相談の種類'         => '{category}',
        '相談内容'           => "{message}",
        '電話番号'           => '{tel}',
        '従業員数'           => '{employees}',
        'ご希望の連絡方法'   => '{contact_method}',
        '来所かオンラインか' => '{style}',
        '個人情報の取り扱い' => '{agree}',
    ];
    $text = '';
    foreach ($rows as $label => $tag) {
        $text .= '■' . $label . "\n" . $tag . "\n\n";
    }
    return $text;
}

/**
 * フォームと設定を登録する（初回のみ）。
 * 管理画面で編集した内容を上書きしないよう、登録済みなら何もしない。
 */
function hk_seed_contact_form() {
    if (hk_contact_form_id() || !post_type_exists('mw-wp-form') || !class_exists('MW_WP_Form_Setting')) {
        return;
    }

    $content = file_get_contents(get_template_directory() . '/inc/contact-form.html');
    if ($content === false) {
        return;
    }

    $form_id = wp_insert_post([
        'post_type'    => 'mw-wp-form',
        'post_status'  => 'publish',
        'post_title'   => 'お問い合わせ',
        'post_name'    => 'contact',
        'post_content' => $content,
    ]);
    if (!$form_id || is_wp_error($form_id)) {
        return;
    }

    $office = hk_opt('office_name');
    $mail   = hk_opt('office_mail');
    $tel    = hk_opt('office_tel');
    $hours  = strtok(hk_opt('office_hours'), "\n");
    $hours_short = trim(preg_replace('/（[^）]*）/u', '', $hours)); // 「平日9:00〜18:00」（かっこの補足は除く）
    $fields = hk_contact_mail_fields();

    $admin_body = "ホームページのお問い合わせフォームから、お問い合わせがありました。\n\n" . $fields
        . "送信日時：{send_datetime}\n送信元ページ：{source_url}\n";
    $reply_body = "{name} 様\n\nこのたびは、お問い合わせいただき、ありがとうございます。\n"
        . "以下の内容で受け付けました。内容を確認のうえ、ご連絡します。\n\n" . $fields
        . "※このメールは自動で送信しています。\n"
        . "お急ぎの場合は、お電話（" . $tel . "　" . $hours_short . "）でもご相談いただけます。\n\n"
        . "――――――――――――――――\n" . $office . "\nTEL " . $tel . "\n" . $mail . "\n";

    $complete = '<div class="cthanks">'
        . '<p class="cthanks__check" aria-hidden="true">✓</p>'
        . '<h2 class="cthanks__title">送信が完了しました</h2>'
        . '<p class="cthanks__lead">お問い合わせいただき、ありがとうございます。<br>内容を確認のうえ、ご連絡します。ご入力のメールアドレス宛に、確認のメールをお送りしました。</p>'
        . '<p class="cthanks__note">確認のメールが届かない場合は、迷惑メールフォルダーをご確認ください。<br>お急ぎの場合は、お電話（' . esc_html($tel) . '　' . esc_html($hours_short) . '）でもご相談いただけます。</p>'
        . '<a class="btn btn--outline btn--lg" href="' . esc_url(home_url('/')) . '">トップページへ戻る</a>'
        . '</div>';

    // 検証ルール（設計書 §9 の表）。target は入力欄の name。
    // 文言は、翻訳ファイルに頼らず、ここで日本語を指定する
    $validation = [
        ['target' => 'name',            'noempty' => ['message' => 'お名前を入力してください。']],
        ['target' => 'company',         'noempty' => ['message' => '会社名を入力してください。']],
        ['target' => 'email',           'noempty' => ['message' => 'メールアドレスを入力してください。'], 'mail' => ['message' => 'メールアドレスの形式が正しくありません。']],
        ['target' => 'category',        'required' => ['message' => '相談の種類を選んでください。']],
        ['target' => 'message',         'noempty' => ['message' => '相談内容を入力してください。'], 'hk_nolink' => []],
        ['target' => 'tel',             'tel' => ['message' => '電話番号は、数字とハイフンでご入力ください。']],
        ['target' => 'agree',           'required' => ['message' => '個人情報の取り扱いへの同意が必要です。']],
        ['target' => 'website',         'hk_blank' => []],
        ['target' => 'recaptcha_token', 'hk_recaptcha' => []],
    ];

    $Setting = new MW_WP_Form_Setting($form_id);
    $Setting->sets([
        'input_url'             => home_url('/contact/'),
        'confirmation_url'      => home_url('/contact/confirm/'),
        'complete_url'          => home_url('/contact/thanks/'),
        'validation_error_url'  => '',
        'complete_message'      => $complete,
        'usedb'                 => 1, // 問い合わせデータを管理画面にも保存（取りこぼし防止）
        'scroll'                => 1,
        'style'                 => '',
        // 受信メール（事務所宛）
        'mail_to'               => $mail,
        'admin_mail_from'       => $mail,
        'admin_mail_sender'     => $office,
        'admin_mail_subject'    => '【ホームページ】お問い合わせがありました',
        'admin_mail_content'    => $admin_body,
        // 自動返信メール（ご入力者宛）
        'automatic_reply_email' => 'email',
        'mail_from'             => $mail,
        'mail_sender'           => $office,
        'mail_subject'          => 'お問い合わせを受け付けました',
        'mail_content'          => $reply_body,
        'validation'            => $validation,
    ]);
    $Setting->save();

    update_option('hk_contact_form_id', $form_id);
}
add_action('init', 'hk_seed_contact_form', 40);

/**
 * お問い合わせの3ページ（入力／確認／完了）に、フォームのショートコードを入れる。
 * 本文が空、または開発用のダミー本文のときだけ。公開後に編集した本文は上書きしない。
 */
function hk_link_contact_pages() {
    $form_id = hk_contact_form_id();
    if (!$form_id || get_option('hk_contact_pages_linked')) {
        return;
    }
    $paths = ['contact', 'contact/confirm', 'contact/thanks'];
    $pages = [];
    foreach ($paths as $path) {
        $page = get_page_by_path($path);
        if (!$page) {
            return; // ページがそろってから（開発環境では、作成の後に実行される）
        }
        $pages[] = $page;
    }
    foreach ($pages as $page) {
        $body = trim(wp_strip_all_tags($page->post_content));
        if ($body !== '' && strpos($body, 'ダミー本文') === false) {
            continue;
        }
        wp_update_post([
            'ID'           => $page->ID,
            'post_content' => '[mwform_formkey key="' . $form_id . '"]',
        ]);
    }
    update_option('hk_contact_pages_linked', 1);
}
add_action('init', 'hk_link_contact_pages', 50);

/**
 * 受信メールに入れる情報（送信日時・送信元ページURL）。メール本文の {send_datetime} {source_url} に対応。
 */
function hk_contact_mail_tag($value, $name) {
    if ($name === 'send_datetime') {
        return wp_date('Y年n月j日 H:i');
    }
    if ($name === 'source_url') {
        return hk_contact_url();
    }
    return $value;
}

function hk_contact_register_filters() {
    $form_id = hk_contact_form_id();
    if ($form_id) {
        add_filter('mwform_custom_mail_tag_mw-wp-form-' . $form_id, 'hk_contact_mail_tag', 10, 2);
        // フォームの本文に、<br> や <p> を自動で挿入させない（レイアウトを崩さないため）
        add_filter('mwform_content_wpautop_mw-wp-form-' . $form_id, '__return_false');
    }
}
add_action('init', 'hk_contact_register_filters', 60);

/**
 * お問い合わせの3ページ（入力／確認／完了）か。
 */
function hk_is_contact_page() {
    if (!is_page()) {
        return false;
    }
    $page_id   = get_queried_object_id();
    $ancestors = get_post_ancestors($page_id);
    $root_id   = $ancestors ? end($ancestors) : $page_id;
    return get_post_field('post_name', $root_id) === 'contact';
}

/**
 * お問い合わせのページだけ、スクリプトを読み込む。
 */
function hk_contact_enqueue() {
    if (!hk_is_contact_page()) {
        return;
    }
    $deps = [];
    if (hk_recaptcha_enabled()) {
        wp_enqueue_script('hk-recaptcha', 'https://www.google.com/recaptcha/api.js?render=' . rawurlencode(HK_RECAPTCHA_SITE_KEY), [], null, true);
        $deps[] = 'hk-recaptcha';
    }
    wp_enqueue_script('hk-contact', get_template_directory_uri() . '/assets/js/contact.js', $deps, hk_asset_ver('assets/js/contact.js'), true);
    if (hk_recaptcha_enabled()) {
        wp_localize_script('hk-contact', 'hkContact', ['siteKey' => HK_RECAPTCHA_SITE_KEY]);
    }
}
add_action('wp_enqueue_scripts', 'hk_contact_enqueue');

/**
 * MW WP Form は <form action=""> を出力するが、HTML としては action の値が空だと不正になる。
 * 属性ごと外す（外すと、いま表示しているURLへ送信される。動作は同じ）。
 */
add_filter('the_content', function ($content) {
    if (hk_is_contact_page() && strpos($content, ' action=""') !== false) {
        $content = str_replace(' action=""', '', $content);
    }
    return $content;
}, 20);
