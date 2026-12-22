<?php
/**
 * Header: <head> + thanh điều hướng.
 * $args (tùy chọn, truyền qua get_header( null, $args )):
 *   title, title_i18n, description, og_image
 */
$ug_args  = isset( $args ) && is_array( $args ) ? $args : array();
$ug_title = $ug_args['title'] ?? wp_get_document_title();
$ug_desc  = $ug_args['description'] ?? ( is_singular() && has_excerpt() ? get_the_excerpt() : get_bloginfo( 'description' ) );
?><!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title<?php echo ! empty( $ug_args['title_i18n'] ) ? ' data-i18n="' . esc_attr( $ug_args['title_i18n'] ) . '"' : ''; ?>><?php echo esc_html( $ug_title ); ?></title>
<?php if ( $ug_desc ) : ?><meta name="description" content="<?php echo esc_attr( wp_strip_all_tags( $ug_desc ) ); ?>">
<?php endif; ?>
<?php if ( ! empty( $ug_args['og_image'] ) ) : ?><meta property="og:title" content="<?php echo esc_attr( $ug_title ); ?>">
<meta property="og:image" content="<?php echo esc_url( $ug_args['og_image'] ); ?>">
<?php endif; ?>
<?php if ( ! has_site_icon() ) : ?><link rel="icon" href="<?php echo UG_IMG; ?>/brand/favicon.webp">
<?php endif; ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ============ HEADER ============ -->
<header class="header" id="header">
  <div class="wrap-content header-inner">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo"><img src="<?php echo UG_IMG; ?>/brand/logo.webp" alt="Logo" width="187" height="78"></a>
    <nav class="menu" id="menu">
      <ul>
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' class="active"' : ''; ?> aria-label="Trang chủ" data-i18n-attr="aria-label:nav.home"><i class="fa-solid fa-house"></i></a></li>
        <li class="has-sub"><a href="<?php echo esc_url( ug_url( '#products' ) ); ?>"><span data-i18n="nav.products">Sản phẩm</span> <i class="fa-solid fa-chevron-down fa-xs"></i></a>
          <ul class="sub">
            <li><a href="#" data-i18n="nav.cat1">Danh mục 1</a></li>
            <li><a href="#" data-i18n="nav.cat2">Danh mục 2</a></li>
            <li><a href="#" data-i18n="nav.cat3">Danh mục 3</a></li>
            <li><a href="#" data-i18n="nav.cat4">Danh mục 4</a></li>
          </ul>
        </li>
        <li><a href="<?php echo esc_url( ug_url( '#services' ) ); ?>" data-i18n="nav.services">Dịch vụ</a></li>
        <li><a href="<?php echo esc_url( ug_url( '#passport' ) ); ?>" data-i18n="nav.passport">Green Passport</a></li>
        <li class="has-sub"><a href="<?php echo esc_url( ug_url( '#intro' ) ); ?>"><span data-i18n="nav.intro">Giới thiệu</span> <i class="fa-solid fa-chevron-down fa-xs"></i></a>
          <ul class="sub">
            <li><a href="<?php echo esc_url( ug_url( '#awards' ) ); ?>" data-i18n="nav.awards">Giải thưởng</a></li>
            <li><a href="<?php echo esc_url( ug_blog_url() ); ?>" data-i18n="nav.blog">Blog</a></li>
            <li><a href="<?php echo esc_url( ug_url( '#faq' ) ); ?>" data-i18n="nav.faq">Câu hỏi</a></li>
            <li><a href="<?php echo esc_url( ug_url( '#footer' ) ); ?>" data-i18n="nav.contact">Liên hệ</a></li>
          </ul>
        </li>
        <li class="menu-lang"><a href="?lang=vi" data-lang="vi" class="on">VI</a><a href="?lang=en" data-lang="en">EN</a></li>
      </ul>
    </nav>
    <div class="header-tools">
      <button class="icon-btn" id="searchToggle" aria-label="Tìm kiếm" data-i18n-attr="aria-label:search.label"><i class="fa-solid fa-magnifying-glass"></i></button>
      <div class="lang"><a href="?lang=vi" data-lang="vi" class="on">VI</a> | <a href="?lang=en" data-lang="en">EN</a></div>
      <button class="icon-btn burger" id="burger" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
    </div>
  </div>
  <form class="search-bar" id="searchBar" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <div class="wrap-content"><input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Nhập từ khóa tìm kiếm..." data-i18n-attr="placeholder:search.placeholder"><button type="submit" aria-label="Tìm kiếm" data-i18n-attr="aria-label:search.label"><i class="fa-solid fa-magnifying-glass"></i></button></div>
  </form>
</header>
