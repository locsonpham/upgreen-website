<?php
/* Trang /awards/: danh sách giải thưởng (cùng khối với trang chủ) + nội dung soạn trong trình chỉnh sửa (nếu có) */
get_header();
?>

<main class="wp-main wp-main-flush">
  <?php get_template_part( 'template-parts/awards' ); ?>
  <?php while ( have_posts() ) : the_post(); ?>
    <?php if ( trim( get_the_content() ) ) : ?>
      <div class="wrap-content wp-narrow wp-content"><?php the_content(); ?></div>
    <?php endif; ?>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
