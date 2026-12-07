<?php
/**
 * 既定値（ダミーコンテンツ）
 *
 * ACF PRO（Options ページ）が未導入・未入力のときの表示用。
 * 値の出所は docs/00_client-brief.md。管理画面で入力した値が常に優先される。
 */
if (!defined('ABSPATH')) {
    exit;
}

function hk_defaults() {
    $applied = 45;
    $granted = 42;
    $years   = 14;
    $open    = 9;

    return [
        // グループA：事務所情報
        'office_name'    => 'ひかり社会保険労務士事務所',
        'office_zip'     => '231-0015',
        'office_address' => '神奈川県横浜市中区尾上町1丁目2番3号 ひかりビル5階',
        'office_tel'     => '045-123-4567',
        'office_fax'     => '045-123-4568',
        'office_mail'    => 'info@hikari-sr.jp',
        'office_hours'   => "平日9:00〜18:00（土日祝休み）\n事前連絡で夜間・土曜も可",
        'office_access'  => "JR根岸線 関内駅から徒歩6分。\n駐車場なし（近隣のコインパーキングをご案内します）",
        'office_map'     => '',
        'office_area'    => '事務所から車で1時間ほど／オンラインは全国',
        'office_reg_no'  => '第14123456号',
        'office_assoc'   => '神奈川県社会保険労務士会',

        // グループB：実績の数字
        'stat_clients'   => 38,
        'stat_applied'   => $applied,
        'stat_granted'   => $granted,
        'stat_period'    => '2023年11月〜2026年10月',
        'stat_years'     => $years,
        'stat_note'      => '助成金の受給をお約束するものではありません。',
        'stat_open_years' => $open, // 開業◯年目（TOPの実績表記）

        // トップページ（フロントページ）
        'hero_title'     => "担当は変わりません。\n最後まで、所長が対応します。",
        'hero_sub'       => "従業員10〜50名の中小企業の人事・労務を、横浜からオンラインで全国まで。\n助成金の申請実績をもとに、貴社に合った進め方をご提案します。",

        // トップ：選ばれる3つの理由（ACF リピーター reasons）
        'reasons' => [
            ['reason_title' => '助成金の実績', 'reason_body' => sprintf('直近3年で、申請%d件のうち%d件が支給決定。使える助成金の確認から申請、受給まで一貫して対応します。', $applied, $granted)],
            ['reason_title' => '担当が変わらない', 'reason_body' => 'ご相談から手続きまで、所長が最後まで対応します。そのたびに事情を説明し直す必要はありません。'],
            ['reason_title' => 'スポットのご相談もOK', 'reason_body' => '顧問契約でなくても、ご相談いただけます。オンラインなら、全国どちらからでもご利用いただけます。'],
        ],

        // トップ：お悩みリスト（ACF リピーター worries）
        'worries' => [
            ['worry_text' => '使える助成金があるか、知りたい'],
            ['worry_text' => '従業員が増えて、就業規則が会社の実情に合わなくなった'],
            ['worry_text' => '労働時間や残業代の扱いに不安がある'],
        ],

        // グループD：助成金の事例（ACF リピーター cases、最大3行。会社名は載せない）
        'cases' => [
            ['case_industry' => '製造業', 'case_size' => '従業員28名', 'case_type' => '正社員化の助成金', 'case_issue' => '有期契約の社員を、正社員にしたい', 'case_result' => '雇用形態の見直しを整理し、要件を確認のうえ申請。支給が決定しました。'],
            ['case_industry' => '運送業', 'case_size' => '従業員35名', 'case_type' => '働き方改善の助成金', 'case_issue' => '労働時間の改善に取り組みたい', 'case_result' => '現状の勤務体制を確認し、取り組みに合う助成金を提案。申請を経て支給が決定しました。'],
            ['case_industry' => '介護事業', 'case_size' => '従業員18名', 'case_type' => '人材確保・定着の助成金', 'case_issue' => '人材の定着に使える制度を知りたい', 'case_result' => '複数の制度から、会社の状況に合うものを選定。申請から受給まで対応しました。'],
        ],

        // お客様の声（固定ページ voice の ACF リピーター voices、最大3行。TOPには先頭2件）
        'voices' => [
            ['voice_industry' => '運送業', 'voice_size' => '従業員35名', 'voice_topic' => '助成金の申請', 'voice_body' => '助成金の申請を任せられて、本業に集中できました。担当の方が変わらないので、毎回の説明も不要で助かっています。'],
            ['voice_industry' => '製造業', 'voice_size' => '従業員28名', 'voice_topic' => '就業規則の見直し', 'voice_body' => '就業規則を見直したことで、社内のルールがはっきりしました。質問にもすぐ答えてもらえます。'],
            ['voice_industry' => '介護事業', 'voice_size' => '従業員18名', 'voice_topic' => '労働時間の管理', 'voice_body' => '労働時間の管理で悩んでいたとき、状況に合わせて具体的に教えてもらえました。相談しやすい雰囲気です。'],
        ],

        // 事務所案内（所長ひとこと・氏名）／トップのごあいさつ
        'boss_message'   => '担当が変わらず、最後まで私が対応します。',
        'boss_name'      => '所長　社会保険労務士　丸山 浩之',
        'boss_career'    => sprintf('社会保険労務士として%d年。最初の5年は別の事務所で経験を積み、開業して%d年目になります。得意分野は、助成金と就業規則です。' . "\n" . '総務のご担当者さまが、経理や庶務と兼任しながら労務を抱えている会社は少なくありません。そんなとき、気軽に相談できる相手でありたいと考えています。', $years, $open),
        'staff' => [
            ['staff_name' => '佐藤', 'staff_license' => '社会保険労務士', 'staff_comment' => '「日々の小さな疑問にも、わかりやすくお答えします。お気軽にご相談ください。」'],
        ],
        'top_greeting'   => sprintf('社会保険労務士として%d年、開業して%d年目になります。得意とするのは助成金と就業規則です。総務のご担当者さまが、経理や庶務と兼務しながら労務を抱え込んでいる会社は少なくありません。そんなとき、気軽に相談できる相手でありたいと考えています。', $years, $open),

        // グループC：料金の目安（税別）
        'price_advisor'       => 30000,
        'price_advisor_note'  => '従業員数により変動します',
        'price_subsidy_fee'   => 30000,
        'price_subsidy_rate'  => 20,
        'price_rules'         => 150000,
    ];
}

/**
 * グローバルナビ／フッターナビの既定項目（メニュー未設定時のフォールバック）
 * [表示名, パス]
 */
function hk_default_menu() {
    return [
        ['事務所案内', '/about/'],
        ['サービス紹介', '/service/'],
        ['お客様の声', '/voice/'],
        ['よくあるご質問', '/faq/'],
        ['お知らせ', '/news/'],
        ['コラム', '/column/'],
        ['お問い合わせ', '/contact/'],
    ];
}
