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
        'stat_applied'   => 45,
        'stat_granted'   => 42,
        'stat_period'    => '2023年11月〜2026年10月',
        'stat_years'     => 14,
        'stat_note'      => '助成金の受給をお約束するものではありません。',
        'stat_open_years' => 9, // 開業◯年目（TOPの実績表記）

        // トップページ（フロントページ）
        'hero_title'     => "担当は変わりません。\n最後まで、所長が対応します。",
        'hero_sub'       => "従業員10〜50名の中小企業の人事・労務を、横浜からオンラインで全国まで。\n助成金の申請実績をもとに、貴社に合った進め方をご提案します。",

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
