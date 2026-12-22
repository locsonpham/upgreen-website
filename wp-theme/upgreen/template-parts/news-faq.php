<?php
/* Tin tức + FAQ. Có bài viết WordPress thì hiện 4 bài mới nhất, chưa có thì hiện nội dung mẫu. */
$ug_posts = get_posts( array( 'numberposts' => 4, 'post_status' => 'publish' ) );
?>
<!-- ============ NEWS + FAQ ============ -->
<section class="news-faq reveal" id="news">
  <div class="wrap-content nf-row">
    <div class="news">
      <h2 class="nf-title" data-i18n="news.title">Sự kiện nổi bật</h2>
      <?php if ( $ug_posts ) : ug_news_main( $ug_posts[0] ); else : ?>
      <a href="#" class="news-main"><div class="ph ph-2" style="background-image:url(<?php echo UG_IMG; ?>/news/reno-son-mai.webp)"></div><span class="date">01/09/2026</span><h3 data-i18n="news.mainTitle">Tiêu đề bài viết nổi bật</h3><p data-i18n="news.mainExcerpt">Đoạn trích ngắn của bài viết hiển thị tại đây...</p></a>
      <?php endif; ?>
      <div class="news-list">
        <?php if ( $ug_posts ) : foreach ( array_slice( $ug_posts, 1 ) as $ug_p ) { ug_news_item( $ug_p ); } else : ?>
        <a href="#" class="news-item"><div class="ph ph-1" style="background-image:url(<?php echo UG_IMG; ?>/news/moc-khoa-con-vat.webp)"></div><div><span class="date">20/08/2026</span><h4 data-i18n="news.2">Tiêu đề bài viết 2</h4></div></a>
        <a href="#" class="news-item"><div class="ph ph-3" style="background-image:url(<?php echo UG_IMG; ?>/news/lot-ly-son-mai.webp)"></div><div><span class="date">12/08/2026</span><h4 data-i18n="news.3">Tiêu đề bài viết 3</h4></div></a>
        <a href="#" class="news-item"><div class="ph ph-4" style="background-image:url(<?php echo UG_IMG; ?>/news/ghe-nhua-tai-che.webp)"></div><div><span class="date">02/08/2026</span><h4 data-i18n="news.4">Tiêu đề bài viết 4</h4></div></a>
        <?php endif; ?>
      </div>
    </div>
    <div class="faq" id="faq">
      <h2 class="nf-title" data-i18n="faq.title">Câu hỏi thường gặp</h2>
      <details open><summary data-i18n="faq.q1">Sản phẩm được làm từ chất liệu gì?</summary><p data-i18n="faq.answer">Câu trả lời mẫu. Thay bằng nội dung thực tế.</p></details>
      <details><summary data-i18n="faq.q2">Có nhận đặt hàng số lượng lớn không?</summary><p data-i18n="faq.answer">Câu trả lời mẫu. Thay bằng nội dung thực tế.</p></details>
      <details><summary data-i18n="faq.q3">Có in logo doanh nghiệp lên sản phẩm được không?</summary><p data-i18n="faq.answer">Câu trả lời mẫu. Thay bằng nội dung thực tế.</p></details>
      <details><summary data-i18n="faq.q4">Thời gian giao hàng bao lâu?</summary><p data-i18n="faq.answer">Câu trả lời mẫu. Thay bằng nội dung thực tế.</p></details>
      <details><summary data-i18n="faq.q5">Chính sách đổi trả như thế nào?</summary><p data-i18n="faq.answer">Câu trả lời mẫu. Thay bằng nội dung thực tế.</p></details>
    </div>
  </div>
</section>
