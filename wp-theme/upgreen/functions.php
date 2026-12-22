<?php
/**
 * UPGREEN Việt Nam theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'UG_VERSION', '1.0.0' );
define( 'UG_URI', get_template_directory_uri() );
define( 'UG_IMG', esc_url( UG_URI . '/assets/images' ) );

/* ------------------------------------------------------------------
 * Theme setup
 * ------------------------------------------------------------------ */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
} );

/** Trang PVCFC Award: gán template, hoặc trang có slug pvcfc_award_2026 (template page-{slug}.php). */
function ug_is_award_page() {
	return is_page_template( 'page-pvcfc_award_2026.php' ) || is_page( 'pvcfc_award_2026' );
}

/* ------------------------------------------------------------------
 * CSS / JS
 * ------------------------------------------------------------------ */
add_action( 'wp_enqueue_scripts', function () {
	$css = UG_URI . '/assets/css/';
	$js  = UG_URI . '/assets/js/';
	$is_award = ug_is_award_page();

	$fonts = 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800'
		. ( $is_award ? '&family=Noto+Serif:wght@400' : '' ) . '&display=swap';
	wp_enqueue_style( 'ug-fonts', $fonts, array(), null );
	wp_enqueue_style( 'ug-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css', array(), '6.5.2' );
	wp_enqueue_style( 'ug-styles', $css . 'styles.css', array(), UG_VERSION );
	wp_enqueue_style( 'ug-wp', $css . 'wp.css', array( 'ug-styles' ), UG_VERSION );

	$i18n_deps = array();
	if ( $is_award ) {
		wp_enqueue_style( 'ug-award', $css . 'award.css', array( 'ug-styles' ), UG_VERSION );
		wp_register_script( 'ug-award-i18n', $js . 'award-i18n.js', array(), UG_VERSION, true );
		$i18n_deps[] = 'ug-award-i18n';
	}

	wp_enqueue_script( 'ug-i18n', $js . 'i18n.js', $i18n_deps, UG_VERSION, true );
	// Đường dẫn ảnh của theme cho JS (logo đối tác, ảnh Green Passport)
	wp_add_inline_script( 'ug-i18n', 'window.UG_IMG = ' . wp_json_encode( UG_URI . '/assets/images' ) . ';', 'before' );

	if ( is_front_page() ) {
		wp_enqueue_script( 'ug-passport-data', $js . 'passport-data.js', array( 'ug-i18n' ), UG_VERSION, true );
		wp_enqueue_script( 'ug-main', $js . 'main.js', array( 'ug-i18n' ), UG_VERSION, true );
		wp_enqueue_script( 'ug-passport', $js . 'passport.js', array( 'ug-passport-data', 'ug-main' ), UG_VERSION, true );
	} else {
		wp_enqueue_script( 'ug-site', $js . 'site.js', array( 'ug-i18n' ), UG_VERSION, true );
	}
} );

add_filter( 'body_class', function ( $classes ) {
	if ( ug_is_award_page() ) {
		$classes[] = 'pv-page';
	}
	return $classes;
} );

/* ------------------------------------------------------------------
 * URL helpers
 * ------------------------------------------------------------------ */

/** Link tới một khối của trang chủ: '#x' khi đang ở trang chủ, ngược lại '/#x'. */
function ug_url( $hash ) {
	return is_front_page() ? $hash : home_url( '/' . $hash );
}

/** Trang Blog (Cài đặt → Đọc → Trang bài viết), nếu chưa có thì về khối tin tức ở trang chủ. */
function ug_blog_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : ug_url( '#news' );
}

function ug_award_url() {
	$page = get_page_by_path( 'awards/pvcfc_award_2026' );
	return $page ? get_permalink( $page ) : home_url( '/awards/pvcfc_award_2026/' );
}

/** Ảnh đại diện của bài viết, hoặc ảnh mẫu nếu bài chưa có ảnh. */
function ug_post_image( $post, $size = 'large' ) {
	$url = get_the_post_thumbnail_url( $post, $size );
	return $url ? $url : UG_URI . '/assets/images/news/reno-son-mai.webp';
}

/* ------------------------------------------------------------------
 * Khối tin tức trên trang chủ (template-parts/news-faq.php)
 * ------------------------------------------------------------------ */
function ug_news_main( $post ) {
	printf(
		'<a href="%s" class="news-main"><div class="ph ph-2" style="background-image:url(%s)"></div><span class="date">%s</span><h3>%s</h3><p>%s</p></a>' . "\n",
		esc_url( get_permalink( $post ) ),
		esc_url( ug_post_image( $post ) ),
		esc_html( get_the_date( 'd/m/Y', $post ) ),
		esc_html( get_the_title( $post ) ),
		esc_html( wp_trim_words( get_the_excerpt( $post ), 24 ) )
	);
}

function ug_news_item( $post ) {
	static $n = 0;
	$ph = array( 'ph-1', 'ph-3', 'ph-4' );
	printf(
		'        <a href="%s" class="news-item"><div class="ph %s" style="background-image:url(%s)"></div><div><span class="date">%s</span><h4>%s</h4></div></a>' . "\n",
		esc_url( get_permalink( $post ) ),
		esc_attr( $ph[ $n++ % 3 ] ),
		esc_url( ug_post_image( $post, 'medium_large' ) ),
		esc_html( get_the_date( 'd/m/Y', $post ) ),
		esc_html( get_the_title( $post ) )
	);
}

/* ------------------------------------------------------------------
 * Khi kích hoạt theme: tạo sẵn các trang cần thiết
 *   Trang chủ (front page), Blog (posts page), Awards, Awards › pvcfc_award_2026
 * Chỉ tạo khi chưa có; không ghi đè cài đặt người dùng đã chọn.
 * ------------------------------------------------------------------ */
function ug_ensure_page( $slug, $title, $parent = 0, $template = '' ) {
	$path = $parent ? get_page_uri( $parent ) . '/' . $slug : $slug;
	$page = get_page_by_path( $path );
	if ( $page ) {
		return $page->ID;
	}
	$id = wp_insert_post( array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_title'  => $title,
		'post_name'   => $slug,
		'post_parent' => $parent,
	) );
	if ( $id && ! is_wp_error( $id ) && $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return is_wp_error( $id ) ? 0 : $id;
}

/** Server Apache/LiteSpeed có rewrite và WordPress ghi được .htaccess. */
function ug_can_write_rewrites() {
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	if ( ! got_url_rewrite() ) {
		return false;
	}
	global $is_apache;
	if ( ! $is_apache ) {
		return false; // nginx/IIS: WordPress không tự cấu hình rewrite được, để người dùng bật trong Cài đặt → Đường dẫn tĩnh
	}
	$file = get_home_path() . '.htaccess';
	return file_exists( $file ) ? wp_is_writable( $file ) : wp_is_writable( get_home_path() );
}

add_action( 'after_switch_theme', function () {
	$home   = ug_ensure_page( 'trang-chu', 'Trang chủ' );
	$blog   = ug_ensure_page( 'blog', 'Blog' );
	$awards = ug_ensure_page( 'awards', 'Giải thưởng' );
	if ( $awards ) {
		ug_ensure_page( 'pvcfc_award_2026', 'PVCFC Award 2026', $awards, 'page-pvcfc_award_2026.php' );
	}

	if ( 'posts' === get_option( 'show_on_front' ) && $home && $blog ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
		update_option( 'page_for_posts', $blog );
	}

	// URL đẹp (/awards/pvcfc_award_2026/) cần permalink dạng "Tên bài viết".
	// Chỉ bật khi server hỗ trợ rewrite và WordPress ghi được .htaccess; nếu không,
	// bật permalink sẽ làm mọi trang (trừ trang chủ) bị 404 của server.
	if ( '' === get_option( 'permalink_structure' ) && ug_can_write_rewrites() ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
} );
