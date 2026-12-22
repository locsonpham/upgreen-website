<?php /* Khối Giải thưởng — dùng ở trang chủ và trang /awards/ */ ?>
<!-- ============ AWARDS ============ -->
<!-- Thẻ 2, 3 là nội dung mẫu đang ẩn (hidden): điền giải thưởng thật rồi bỏ thuộc tính hidden -->
<section class="awards reveal" id="awards">
  <div class="wrap-content">
    <div class="sec-title"><p class="title-a"><span>UP</span>GREEN</p><h2 class="title-b" data-i18n="awards.title">Giải thưởng &amp; Ghi nhận</h2>
      <p class="sec-desc" data-i18n="awards.intro">Những giải thưởng và ghi nhận dành cho hành trình lan tỏa lối sống xanh của UPGREEN.</p></div>
    <div class="award-grid">
      <a href="<?php echo esc_url( ug_award_url() ); ?>" class="award award-link"><span class="award-icon"><i class="fa-solid fa-trophy"></i></span><span class="award-year">2026</span><h3>PVCFC Award 2026</h3><p class="award-org" data-i18n="awards.pvcfc.org">Thiết kế &amp; chế tác cúp vinh danh cho PVCFC</p><p data-i18n="awards.pvcfc.desc">Cúp chế tác từ 10 kg nhựa tái chế RePlastic™, giảm ước tính 41 kg CO₂e so với nhựa nguyên sinh.</p><span class="award-more"><span data-i18n="awards.more">Xem câu chuyện thiết kế</span> <i class="fa-solid fa-arrow-right"></i></span></a>
      <article class="award" hidden><span class="award-icon"><i class="fa-solid fa-medal"></i></span><span class="award-year">20XX</span><h3 data-i18n="awards.2.name">Tên giải thưởng 2</h3><p class="award-org" data-i18n="awards.org">Đơn vị trao giải</p><p data-i18n="awards.desc">Mô tả ngắn về giải thưởng và hạng mục đạt được.</p></article>
      <article class="award" hidden><span class="award-icon"><i class="fa-solid fa-award"></i></span><span class="award-year">20XX</span><h3 data-i18n="awards.3.name">Tên giải thưởng 3</h3><p class="award-org" data-i18n="awards.org">Đơn vị trao giải</p><p data-i18n="awards.desc">Mô tả ngắn về giải thưởng và hạng mục đạt được.</p></article>
    </div>
  </div>
</section>
