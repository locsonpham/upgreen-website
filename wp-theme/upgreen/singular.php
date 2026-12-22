<?php
/* Bài viết và trang thông thường */
get_header();
?>

<main class="wp-main">
  <div class="wrap-content wp-narrow">
    <?php while ( have_posts() ) : the_post(); ?>
      <article <?php post_class( 'wp-article' ); ?>>
        <header class="wp-head">
          <?php if ( is_single() ) : ?>
            <span class="date"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></span>
          <?php endif; ?>
          <h1 class="title-b"><?php the_title(); ?></h1>
        </header>
        <?php if ( has_post_thumbnail() ) : ?>
          <figure class="wp-thumb"><?php the_post_thumbnail( 'large' ); ?></figure>
        <?php endif; ?>
        <div class="wp-content">
          <?php the_content(); ?>
          <?php wp_link_pages(); ?>
        </div>
      </article>
      <?php
      if ( is_single() ) {
          the_post_navigation( array( 'prev_text' => '‹ %title', 'next_text' => '%title ›' ) );
      }
      if ( comments_open() || get_comments_number() ) {
          comments_template();
      }
      ?>
    <?php endwhile; ?>
  </div>
</main>

<?php get_footer(); ?>
