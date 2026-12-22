<?php
/* Danh sách bài viết: Blog, chuyên mục, thẻ, tác giả, tìm kiếm */
get_header();

if ( is_search() ) {
	$ug_heading = sprintf( 'Kết quả tìm kiếm: “%s”', get_search_query() );
} elseif ( is_home() ) {
	$ug_heading = get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : 'Blog';
} else {
	$ug_heading = wp_strip_all_tags( get_the_archive_title() );
}
?>

<main class="wp-main">
  <div class="wrap-content">
    <header class="wp-head">
      <p class="title-a"><span>UP</span>GREEN</p>
      <h1 class="title-b"><?php echo esc_html( $ug_heading ); ?></h1>
    </header>

    <?php if ( have_posts() ) : ?>
      <div class="wp-grid">
        <?php while ( have_posts() ) : the_post(); ?>
          <a href="<?php the_permalink(); ?>" class="wp-card">
            <div class="ph ph-2" style="background-image:url(<?php echo esc_url( ug_post_image( get_post(), 'medium_large' ) ); ?>)"></div>
            <div class="wp-card-body">
              <span class="date"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></span>
              <h2><?php the_title(); ?></h2>
              <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
            </div>
          </a>
        <?php endwhile; ?>
      </div>
      <div class="wp-pagination">
        <?php the_posts_pagination( array( 'prev_text' => '‹', 'next_text' => '›' ) ); ?>
      </div>
    <?php else : ?>
      <p class="wp-empty">Chưa có nội dung phù hợp.</p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
