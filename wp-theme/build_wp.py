#!/usr/bin/env python3
"""Generate the WordPress theme templates in wp/upgreen from the static site.

Static files stay the source of truth for markup; run again after editing
index.html / awards page. Hand-written PHP (functions.php, index.php, ...) is not touched.
"""
import re, shutil, sys
from pathlib import Path

ROOT = Path(sys.argv[1]) if len(sys.argv) > 1 else Path(__file__).resolve().parent.parent
THEME = Path(__file__).resolve().parent / 'upgreen'
AWARD_DIR = ROOT / 'awards' / 'pvcfc_award_2026'

home = (ROOT / 'index.html').read_text(encoding='utf-8')
award = (AWARD_DIR / 'index.html').read_text(encoding='utf-8')


def between(s, start, end, incl_start=True):
    i = s.index(start)
    j = s.index(end, i)
    return s[i if incl_start else i + len(start):j]


def must_sub(pattern, repl, s, count_expected=None, flags=0):
    out, n = re.subn(pattern, repl, s, flags=flags)
    if count_expected is not None and n != count_expected:
        raise SystemExit(f'pattern {pattern!r}: expected {count_expected}, got {n}')
    if n == 0:
        raise SystemExit(f'pattern {pattern!r} not found')
    return out


IMG = '<?php echo UG_IMG; ?>'


def theme_images(s):
    s = s.replace('src="images/', f'src="{IMG}/')
    s = s.replace('url(images/', f'url({IMG}/')
    return s


# ---------- header.php ----------
header = between(home, '<!-- ============ HEADER', '<!-- ============ HERO')
header = theme_images(header)
header = must_sub(r'<a href="#" class="logo">', '<a href="<?php echo esc_url( home_url( \'/\' ) ); ?>" class="logo">', header, 1)
header = must_sub(r'<li><a href="#" class="active"',
                  '<li><a href="<?php echo esc_url( home_url( \'/\' ) ); ?>"<?php echo is_front_page() ? \' class="active"\' : \'\'; ?>',
                  header, 1)
header = must_sub(r'href="#news"', 'href="<?php echo esc_url( ug_blog_url() ); ?>"', header, 1)
header = must_sub(r'href="#(\w[\w-]*)"', lambda m: f'href="<?php echo esc_url( ug_url( \'#{m.group(1)}\' ) ); ?>"', header)
header = must_sub(r'<form class="search-bar" id="searchBar" onsubmit="return false">',
                  '<form class="search-bar" id="searchBar" role="search" method="get" action="<?php echo esc_url( home_url( \'/\' ) ); ?>">', header, 1)
header = must_sub(r'<input type="text" placeholder=', '<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder=', header, 1)
header = must_sub(r'<button><i class="fa-solid fa-magnifying-glass">', '<button type="submit" aria-label="Tìm kiếm" data-i18n-attr="aria-label:search.label"><i class="fa-solid fa-magnifying-glass">', header, 1)

head_meta = '''<?php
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

'''
(THEME / 'header.php').write_text(head_meta + header.rstrip() + '\n', encoding='utf-8')

# ---------- footer.php ----------
footer = between(home, '<!-- ============ FOOTER', '<script src="i18n.js">')
footer = theme_images(footer)
footer = must_sub(r'<a href="#" class="logo light">', '<a href="<?php echo esc_url( home_url( \'/\' ) ); ?>" class="logo light">', footer, 1)
footer = must_sub(r'© 2026 UPGREEN', '© <?php echo esc_html( wp_date( \'Y\' ) ); ?> UPGREEN', footer, 1)
(THEME / 'footer.php').write_text(
    '<?php /* Footer + nút chat nổi + lên đầu trang */ ?>\n' + footer.rstrip() + '\n\n<?php wp_footer(); ?>\n</body>\n</html>\n',
    encoding='utf-8')

# ---------- front-page sections ----------
body = between(home, '<!-- ============ HERO', '<!-- ============ FOOTER')
body = theme_images(body)

awards_sec = between(body, '<!-- ============ AWARDS', '<!-- ============ TEAM')
news_sec = between(body, '<!-- ============ NEWS', '<!-- ============ FOOTER') if '<!-- ============ FOOTER' in body else body[body.index('<!-- ============ NEWS'):]

awards_part = must_sub(r'href="awards/pvcfc_award_2026/"', 'href="<?php echo esc_url( ug_award_url() ); ?>"', awards_sec, 1)
(THEME / 'template-parts').mkdir(exist_ok=True)
(THEME / 'template-parts' / 'awards.php').write_text(
    '<?php /* Khối Giải thưởng — dùng ở trang chủ và trang /awards/ */ ?>\n' + awards_part.rstrip() + '\n', encoding='utf-8')

# News: static markup is kept as fallback when the site has no posts yet.
news_static = news_sec
news_static = must_sub(r'<a href="#" class="news-main">(.*?)</a>\n',
                       lambda m: '<?php if ( $ug_posts ) : ug_news_main( $ug_posts[0] ); else : ?>\n      <a href="#" class="news-main">' + m.group(1) + '</a>\n      <?php endif; ?>\n',
                       news_static, 1, flags=re.S)
news_static = must_sub(r'(<div class="news-list">\n)(.*?)(\n      </div>)',
                       lambda m: m.group(1) + '        <?php if ( $ug_posts ) : foreach ( array_slice( $ug_posts, 1 ) as $ug_p ) { ug_news_item( $ug_p ); } else : ?>\n'
                       + m.group(2) + '\n        <?php endif; ?>' + m.group(3),
                       news_static, 1, flags=re.S)
(THEME / 'template-parts' / 'news-faq.php').write_text(
    '<?php\n/* Tin tức + FAQ. Có bài viết WordPress thì hiện 4 bài mới nhất, chưa có thì hiện nội dung mẫu. */\n'
    '$ug_posts = get_posts( array( \'numberposts\' => 4, \'post_status\' => \'publish\' ) );\n?>\n'
    + news_static.rstrip() + '\n', encoding='utf-8')

front = body.replace(awards_sec, "<?php get_template_part( 'template-parts/awards' ); ?>\n\n")
front = front.replace(news_sec, "<?php get_template_part( 'template-parts/news-faq' ); ?>\n")
(THEME / 'front-page.php').write_text(
    "<?php\n/* Trang chủ */\nget_header( null, array(\n"
    "\t'title'       => 'UPGREEN Việt Nam – Not A Choice But A Way Of Life',\n"
    "\t'description' => 'UPGREEN Việt Nam mang đến Giải pháp Xanh với những sản phẩm có giá trị sử dụng và thẩm mỹ cao từ vật liệu tái chế, tổ chức workshop xanh và hỗ trợ hoạt động CSR cho doanh nghiệp.',\n"
    ") );\n?>\n\n" + front.rstrip() + "\n\n<?php get_footer(); ?>\n", encoding='utf-8')

# ---------- award page ----------
pv_main = between(award, '<main class="pv">', '</main>')
pv_main = pv_main.replace('src="images/', '<<AW>>')
pv_main = pv_main.replace('<<AW>>', f'src="{IMG}/awards/pvcfc_award_2026/')
title = re.search(r'<title data-i18n="pv.metaTitle">(.*?)</title>', award).group(1)
desc = re.search(r'<meta name="description" content="(.*?)">', award).group(1)
(THEME / 'page-pvcfc_award_2026.php').write_text(
    "<?php\n/**\n * Template Name: PVCFC Award 2026\n * Trang câu chuyện thiết kế cúp PVCFC Award 2026 (URL: /awards/pvcfc_award_2026/).\n */\n"
    "get_header( null, array(\n"
    f"\t'title'       => '{title}',\n"
    "\t'title_i18n'  => 'pv.metaTitle',\n"
    f"\t'description' => '{desc}',\n"
    "\t'og_image'    => UG_IMG . '/awards/pvcfc_award_2026/infographic.jpg',\n"
    ") );\n?>\n\n" + pv_main.rstrip() + "\n</main>\n\n<?php get_footer(); ?>\n", encoding='utf-8')

# EN strings of the award page -> own JS file, loaded before i18n.js
i18n_en = between(award, '<script>\nwindow.I18N_EN', '</script>', incl_start=False)
(THEME / 'assets' / 'js' / 'award-i18n.js').write_text('// Bản dịch EN cho trang PVCFC Award 2026 (nạp trước i18n.js)\nwindow.I18N_EN' + i18n_en, encoding='utf-8')

# ---------- static assets ----------
A = THEME / 'assets'
for f in ['styles.css']:
    shutil.copy2(ROOT / f, A / 'css' / f)
shutil.copy2(AWARD_DIR / 'award.css', A / 'css' / 'award.css')
for f in ['i18n.js', 'passport.js']:
    shutil.copy2(ROOT / f, A / 'js' / f)

js = (ROOT / 'main.js').read_text(encoding='utf-8')
js = must_sub(r'src="images/partners/', 'src="${window.UG_IMG || \'images\'}/partners/', js, 1)
(A / 'js' / 'main.js').write_text(js, encoding='utf-8')

pd = (ROOT / 'passport-data.js').read_text(encoding='utf-8')
pd = must_sub(r"image: 'images/", "image: (window.UG_IMG || 'images') + '/", pd, 3)
(A / 'js' / 'passport-data.js').write_text(pd, encoding='utf-8')

site_js = between(award, '<script>\n// Menu mobile', '</script>')
site_js = site_js[len('<script>\n'):]
(A / 'js' / 'site.js').write_text(site_js, encoding='utf-8')

img = A / 'images'
if img.exists():
    shutil.rmtree(img)
shutil.copytree(ROOT / 'images', img)
shutil.copytree(AWARD_DIR / 'images', img / 'awards' / 'pvcfc_award_2026')

# sanity: no leftover relative paths in generated php
for p in THEME.rglob('*.php'):
    t = p.read_text(encoding='utf-8')
    bad = re.findall(r'(?:src|href)="(?:\.\./|images/|awards/)', t) + re.findall(r'url\(images/', t)
    if bad:
        raise SystemExit(f'{p}: leftover relative path {bad[:3]}')
print('ok')
