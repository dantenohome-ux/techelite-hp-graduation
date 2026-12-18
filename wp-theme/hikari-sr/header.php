<?php
/**
 * 共通ヘッダー
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">本文へスキップ</a>

<header class="site-header">
  <div class="site-header__inner container">
    <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>">
      <svg class="site-logo__mark" width="32" height="32" viewBox="0 0 32 32" aria-hidden="true" focusable="false">
        <rect width="32" height="32" rx="6" fill="#1B3A6B"/>
        <circle cx="16" cy="16" r="5" fill="#fff"/>
        <path d="M16 4v5M16 23v5M4 16h5M23 16h5" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
      </svg>
      <span class="site-logo__text"><?php echo esc_html(hk_opt('office_name')); ?></span>
    </a>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="global-nav">
      <span class="nav-toggle__bar" aria-hidden="true"></span>
      <span class="screen-reader-text">メニュー</span>
    </button>

    <nav id="global-nav" class="global-nav" aria-label="グローバルナビゲーション">
      <?php
      wp_nav_menu([
          'theme_location' => 'global',
          'container'      => false,
          'menu_id'        => 'global-nav-list',
          'menu_class'     => 'global-nav__list',
          'depth'          => 1,
          'fallback_cb'    => function () {
              hk_fallback_menu('global');
          },
      ]);
      ?>
    </nav>
  </div>
</header>

<main id="main" class="site-main">
