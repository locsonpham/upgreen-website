<?php
/* Trang chủ */
get_header( null, array(
	'title'       => 'UPGREEN Việt Nam – Not A Choice But A Way Of Life',
	'description' => 'UPGREEN Việt Nam mang đến Giải pháp Xanh với những sản phẩm có giá trị sử dụng và thẩm mỹ cao từ vật liệu tái chế, tổ chức workshop xanh và hỗ trợ hoạt động CSR cho doanh nghiệp.',
) );
?>

<!-- ============ HERO SLIDER ============ -->
<section class="hero">
  <div class="hero-track" id="heroTrack">
    <div class="hero-slide ph ph-1 has-img" style="background-image:url(<?php echo UG_IMG; ?>/hero/slide-1.webp)"><div class="wrap-content"><p class="kicker" data-i18n="hero.1.kicker">Thương hiệu xanh</p><h1 data-i18n="hero.1.title">Sống xanh<br>mỗi ngày</h1><a href="#intro" class="btn" data-i18n="hero.1.btn">Khám phá</a></div></div>
    <div class="hero-slide ph ph-2 has-img" style="background-image:url(<?php echo UG_IMG; ?>/hero/slide-2.webp)"><div class="wrap-content"><p class="kicker" data-i18n="hero.2.kicker">Sản phẩm tái chế</p><h1 data-i18n="hero.2.title">Từ rác thải<br>đến giá trị</h1><a href="#products" class="btn" data-i18n="hero.2.btn">Xem sản phẩm</a></div></div>
    <div class="hero-slide ph ph-3 has-img" style="background-image:url(<?php echo UG_IMG; ?>/hero/slide-3.webp)"><div class="wrap-content"><p class="kicker" data-i18n="hero.3.kicker">ESG / CSR</p><h1 data-i18n="hero.3.title">Đồng hành cùng<br>doanh nghiệp</h1><a href="#services" class="btn" data-i18n="hero.3.btn">Dịch vụ</a></div></div>
    <div class="hero-slide ph ph-4 has-img" style="background-image:url(<?php echo UG_IMG; ?>/hero/slide-4.webp)"><div class="wrap-content"><p class="kicker" data-i18n="hero.4.kicker">Lối sống xanh</p><h1 data-i18n="hero.4.title">Lan tỏa<br>giá trị bền vững</h1><a href="#news" class="btn" data-i18n="hero.4.btn">Tin tức</a></div></div>
  </div>
  <button class="hero-nav prev" data-dir="-1" aria-label="Trước" data-i18n-attr="aria-label:common.prev"><i class="fa-solid fa-chevron-left"></i></button>
  <button class="hero-nav next" data-dir="1" aria-label="Sau" data-i18n-attr="aria-label:common.next"><i class="fa-solid fa-chevron-right"></i></button>
  <div class="hero-dots" id="heroDots"></div>
</section>

<!-- ============ BANNER CAROUSEL ============ -->
<section class="banners">
  <div class="wrap-content">
    <div class="carousel" data-carousel>
      <div class="carousel-track">
        <a href="#" class="banner ph ph-2 has-img" style="background-image:url(<?php echo UG_IMG; ?>/banner/banner-1.webp)"><span data-i18n="banner.1">Banner khuyến mãi 1</span></a>
        <a href="#" class="banner ph ph-3 has-img" style="background-image:url(<?php echo UG_IMG; ?>/banner/banner-2.webp)"><span data-i18n="banner.2">Banner khuyến mãi 2</span></a>
        <a href="#" class="banner ph ph-1 has-img" style="background-image:url(<?php echo UG_IMG; ?>/banner/banner-3.webp)"><span data-i18n="banner.3">Banner khuyến mãi 3</span></a>
        <a href="#" class="banner ph ph-4 has-img" style="background-image:url(<?php echo UG_IMG; ?>/banner/banner-1.webp)"><span data-i18n="banner.4">Banner khuyến mãi 4</span></a>
      </div>
      <button class="c-nav prev" aria-label="Trước" data-i18n-attr="aria-label:common.prev"><i class="fa-solid fa-arrow-left"></i></button>
      <button class="c-nav next" aria-label="Sau" data-i18n-attr="aria-label:common.next"><i class="fa-solid fa-arrow-right"></i></button>
    </div>
  </div>
</section>

<!-- ============ INTRO ============ -->
<section class="intro reveal" id="intro">
  <div class="wrap-content intro-row">
    <div class="intro-img ph ph-1" style="background-image:url(<?php echo UG_IMG; ?>/intro/intro-1.webp)"><span class="badge-year">Since<br><b>2018</b></span></div>
    <div class="intro-txt">
      <p class="name-sm">UPGREEN Việt Nam</p>
      <h2 class="name-lg">Not A Choice But A Way Of Life</h2>
      <ul class="intro-list">
        <li><i class="fa-solid fa-seedling"></i><span data-i18n="intro.p1">Mang đến Giải pháp Xanh với những sản phẩm có giá trị sử dụng và thẩm mỹ cao từ vật liệu tái chế</span></li>
        <li><i class="fa-solid fa-seedling"></i><span data-i18n="intro.p2">Tổ chức các workshop xanh</span></li>
        <li><i class="fa-solid fa-seedling"></i><span data-i18n="intro.p3">Hỗ trợ thực hiện hoạt động CSR cho doanh nghiệp</span></li>
      </ul>
      <a href="#" class="btn btn-outline"><span data-i18n="common.more">Xem thêm</span> <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- ============ PROCESS ============ -->
<section class="process reveal">
  <div class="wrap-content process-row">
    <div class="process-head">
      <p class="name-sm light" data-i18n="process.kicker">Quy trình hoạt động</p>
      <h2 class="name-lg light" data-i18n="process.title">Quy trình hoạt động trải qua 05 bước chính</h2>
      <p class="light-p" data-i18n="process.desc">Mô tả ngắn về cách thương hiệu vận hành, từ thu gom nguyên liệu tới khi sản phẩm đến tay khách hàng.</p>
    </div>
    <div class="steps">
      <div class="step"><span class="num">01</span><img src="<?php echo UG_IMG; ?>/process/step-1.webp" alt="" width="64" height="64" loading="lazy"><h3 data-i18n="process.1.title">Thu gom</h3><p data-i18n="process.1.desc">Mô tả bước thu gom nguyên liệu.</p></div>
      <div class="step"><span class="num">02</span><img src="<?php echo UG_IMG; ?>/process/step-2.webp" alt="" width="64" height="64" loading="lazy"><h3 data-i18n="process.2.title">Phân loại</h3><p data-i18n="process.2.desc">Mô tả bước phân loại, làm sạch.</p></div>
      <div class="step"><span class="num">03</span><img src="<?php echo UG_IMG; ?>/process/step-3.webp" alt="" width="64" height="64" loading="lazy"><h3 data-i18n="process.3.title">Xử lý</h3><p data-i18n="process.3.desc">Mô tả bước xử lý vật liệu.</p></div>
      <div class="step"><span class="num">04</span><img src="<?php echo UG_IMG; ?>/process/step-4.webp" alt="" width="64" height="64" loading="lazy"><h3 data-i18n="process.4.title">Thiết kế</h3><p data-i18n="process.4.desc">Mô tả bước thiết kế sản phẩm.</p></div>
      <div class="step"><span class="num">05</span><img src="<?php echo UG_IMG; ?>/process/step-5.webp" alt="" width="64" height="64" loading="lazy"><h3 data-i18n="process.5.title">Hoàn thiện</h3><p data-i18n="process.5.desc">Mô tả bước sản xuất và giao hàng.</p></div>
    </div>
  </div>
</section>

<!-- ============ GREEN PASSPORT ============ -->
<section class="passport" id="passport">
  <div class="wrap-content">
    <div class="sec-title"><p class="title-a"><span>Green</span> Passport</p><h2 class="title-b" data-i18n="gp.title">Hộ chiếu xanh của sản phẩm</h2>
      <p class="sec-desc" data-i18n="gp.desc">Nhập mã in trên sản phẩm hoặc quét mã QR để xem sản phẩm của bạn được tái chế từ những gì và hành trình đằng sau nó.</p></div>

    <form class="gp-search" id="gpForm" autocomplete="off">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text" id="gpInput" placeholder="Nhập mã sản phẩm, ví dụ UG-RENO-001" aria-label="Mã sản phẩm" data-i18n-attr="placeholder:gp.placeholder;aria-label:gp.inputLabel">
      <button type="submit" class="btn" data-i18n="gp.search">Tra cứu</button>
      <button type="button" class="btn btn-outline" id="gpScanBtn"><i class="fa-solid fa-qrcode"></i> <span data-i18n="gp.scan">Quét QR</span></button>
    </form>
    <p class="gp-hint"><span data-i18n="gp.samples">Mã mẫu:</span> <button type="button" data-code="UG-RENO-001">UG-RENO-001</button> <button type="button" data-code="UG-CHAIR-102">UG-CHAIR-102</button> <button type="button" data-code="UG-GIFT-205">UG-GIFT-205</button></p>

    <div class="gp-scanner" id="gpScanner" hidden>
      <div class="gp-video"><video id="gpVideo" playsinline muted></video><span class="gp-frame"></span></div>
      <p id="gpScanStatus"></p>
      <div class="gp-scan-actions">
        <label class="btn btn-sm btn-outline"><i class="fa-regular fa-image"></i> <span data-i18n="gp.pickImage">Chọn ảnh QR</span><input type="file" id="gpFile" accept="image/*" hidden></label>
        <button type="button" class="btn btn-sm" id="gpScanClose" data-i18n="gp.close">Đóng</button>
      </div>
    </div>

    <div id="gpResult" aria-live="polite"></div>
  </div>
</section>

<!-- ============ PRODUCTS (accordion panels) ============ -->
<section class="products reveal" id="products">
  <div class="wrap-content">
    <div class="sec-title"><p class="title-a"><span>UP</span>GREEN</p><h2 class="title-b" data-i18n="products.title">Dòng sản phẩm</h2></div>
    <div class="accordion" id="productAcc">
      <div class="acc-item active ph ph-1 has-img" style="background-image:url(<?php echo UG_IMG; ?>/products/reno-collection.webp)">
        <div class="acc-label" data-i18n="products.a">Bộ sưu tập A</div>
        <div class="acc-body"><h3 data-i18n="products.a">Bộ sưu tập A</h3><div class="cats"><a href="#" data-i18n="products.keychains">Móc khóa</a><a href="#" data-i18n="products.coasters">Lót ly</a><a href="#" data-i18n="products.accessories">Phụ kiện</a></div><a href="#" class="btn btn-sm" data-i18n="common.viewAll">Xem tất cả</a></div>
      </div>
      <div class="acc-item ph ph-2 has-img" style="background-image:url(<?php echo UG_IMG; ?>/products/noi-that-tai-che.webp)">
        <div class="acc-label" data-i18n="products.b">Bộ sưu tập B</div>
        <div class="acc-body"><h3 data-i18n="products.b">Bộ sưu tập B</h3><div class="cats"><a href="#" data-i18n="products.furniture">Nội thất</a><a href="#" data-i18n="products.decor">Décor</a></div><a href="#" class="btn btn-sm" data-i18n="common.viewAll">Xem tất cả</a></div>
      </div>
      <div class="acc-item ph ph-3 has-img" style="background-image:url(<?php echo UG_IMG; ?>/products/qua-tang.webp)">
        <div class="acc-label" data-i18n="products.gifts">Quà tặng doanh nghiệp</div>
        <div class="acc-body"><h3 data-i18n="products.gifts">Quà tặng doanh nghiệp</h3><div class="cats"><a href="#" data-i18n="products.eventGifts">Quà sự kiện</a><a href="#" data-i18n="products.logoPrint">In logo</a></div><a href="#" class="btn btn-sm" data-i18n="common.viewAll">Xem tất cả</a></div>
      </div>
      <div class="acc-item ph ph-4 has-img" style="background-image:url(<?php echo UG_IMG; ?>/products/ngoai-that-tai-che.webp)">
        <div class="acc-label" data-i18n="products.materials">Vật liệu tái chế</div>
        <div class="acc-body"><h3 data-i18n="products.materials">Vật liệu tái chế</h3><div class="cats"><a href="#" data-i18n="products.sheets">Tấm nhựa</a><a href="#" data-i18n="products.pellets">Hạt nhựa</a></div><a href="#" class="btn btn-sm" data-i18n="common.viewAll">Xem tất cả</a></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ SERVICES ============ -->
<section class="services reveal" id="services">
  <div class="wrap-content">
    <div class="sec-title"><p class="title-a"><span>UP</span>GREEN</p><h2 class="title-b" data-i18n="services.title">Dịch vụ ESG / CSR</h2>
      <p class="sec-desc" data-i18n="services.desc">Giới thiệu ngắn về các dịch vụ tư vấn và triển khai chương trình phát triển bền vững cho doanh nghiệp.</p></div>
    <div class="service-grid">
      <article class="service"><div class="s-img ph ph-1" style="background-image:url(<?php echo UG_IMG; ?>/services/workshop.webp)"></div><div class="s-body"><h3 data-i18n="services.1">Tư vấn chiến lược ESG</h3><p data-i18n="services.itemDesc">Mô tả ngắn về dịch vụ.</p><a href="#"><span data-i18n="common.details">Chi tiết</span> <i class="fa-solid fa-arrow-right"></i></a></div></article>
      <article class="service"><div class="s-img ph ph-2" style="background-image:url(<?php echo UG_IMG; ?>/services/csr-van-phong.webp)"></div><div class="s-body"><h3 data-i18n="services.2">Sự kiện CSR</h3><p data-i18n="services.itemDesc">Mô tả ngắn về dịch vụ.</p><a href="#"><span data-i18n="common.details">Chi tiết</span> <i class="fa-solid fa-arrow-right"></i></a></div></article>
      <article class="service"><div class="s-img ph ph-3" style="background-image:url(<?php echo UG_IMG; ?>/services/dao-tao-co-van.webp)"></div><div class="s-body"><h3 data-i18n="services.3">Workshop tái chế</h3><p data-i18n="services.itemDesc">Mô tả ngắn về dịch vụ.</p><a href="#"><span data-i18n="common.details">Chi tiết</span> <i class="fa-solid fa-arrow-right"></i></a></div></article>
      <article class="service"><div class="s-img ph ph-4" style="background-image:url(<?php echo UG_IMG; ?>/services/qua-tang.webp)"></div><div class="s-body"><h3 data-i18n="services.4">Quà tặng xanh</h3><p data-i18n="services.itemDesc">Mô tả ngắn về dịch vụ.</p><a href="#"><span data-i18n="common.details">Chi tiết</span> <i class="fa-solid fa-arrow-right"></i></a></div></article>
    </div>
  </div>
</section>

<!-- ============ PARTNER LOGOS (marquee) ============ -->
<section class="partners">
  <div class="wrap-content">
    <div class="partner-title"><p class="title-a">UPGREEN</p><h2 class="title-b" data-i18n="partners.title">&amp; Những đối tác hàng đầu</h2></div>
  </div>
  <div class="marquee"><div class="marquee-track" id="marquee"></div></div>
  <div class="marquee reverse"><div class="marquee-track" id="marquee2"></div></div>
</section>

<!-- ============ ACHIEVEMENTS ============ -->
<section class="stats reveal">
  <div class="wrap-content stats-row">
    <div class="stats-left">
      <p class="name-sm light">UPGREEN Việt Nam</p>
      <h2 class="name-lg light" data-i18n="stats.title">Thành tựu <span>của chúng tôi</span></h2>
      <div class="stat-grid">
        <div class="stat"><p class="count"><span data-count="266">0</span>+</p><p data-i18n="stats.1">Điểm phân phối</p></div>
        <div class="stat"><p class="count"><span data-count="120">0</span>+</p><p data-i18n="stats.2">Doanh nghiệp đối tác</p></div>
        <div class="stat"><p class="count"><span data-count="50">0</span>T+</p><p data-i18n="stats.3">Tấn nhựa tái chế</p></div>
        <div class="stat"><p class="count"><span data-count="300">0</span>+</p><p data-i18n="stats.4">Sự kiện đã tổ chức</p></div>
      </div>
    </div>
    <div class="stats-right ph ph-3" style="background-image:url(<?php echo UG_IMG; ?>/brand/achievements.webp)"></div>
  </div>
</section>

<?php get_template_part( 'template-parts/awards' ); ?>

<!-- ============ TEAM ============ -->
<section class="team reveal">
  <div class="wrap-content">
    <div class="sec-title"><p class="title-a"><span>UP</span>GREEN</p><h2 class="title-b" data-i18n="team.title">Đội ngũ của chúng tôi</h2></div>
    <div class="team-grid">
      <div class="member"><div class="avatar ph ph-1" style="background-image:url(<?php echo UG_IMG; ?>/team/kim-nguyet.webp)"></div><h3 data-i18n="team.name">Họ và tên</h3><p data-i18n="team.role">Chức vụ</p></div>
      <div class="member"><div class="avatar ph ph-2" style="background-image:url(<?php echo UG_IMG; ?>/team/hoang-nguyen.webp)"></div><h3 data-i18n="team.name">Họ và tên</h3><p data-i18n="team.role">Chức vụ</p></div>
      <div class="member"><div class="avatar ph ph-3"><i class="fa-solid fa-user"></i></div><h3 data-i18n="team.name">Họ và tên</h3><p data-i18n="team.role">Chức vụ</p></div>
      <div class="member"><div class="avatar ph ph-4"><i class="fa-solid fa-user"></i></div><h3 data-i18n="team.name">Họ và tên</h3><p data-i18n="team.role">Chức vụ</p></div>
    </div>
  </div>
</section>

<!-- ============ COLLABORATION ============ -->
<section class="collab reveal">
  <div class="wrap-content">
    <div class="sec-title"><p class="title-a"><span>UP</span>GREEN</p><h2 class="title-b" data-i18n="collab.title">Đồng hành cùng những đối tác</h2></div>
    <div class="collab-row">
      <div class="collab-list">
        <a href="#" class="collab-item"><div class="ph ph-1" style="background-image:url(<?php echo UG_IMG; ?>/collab/coca-cola-long-an.webp)"></div><div><h3 data-i18n="collab.1">Dự án hợp tác 1</h3><p data-i18n="collab.itemDesc">Mô tả ngắn về dự án hợp tác với đối tác.</p></div></a>
        <a href="#" class="collab-item"><div class="ph ph-2" style="background-image:url(<?php echo UG_IMG; ?>/collab/fwd-fun-run.webp)"></div><div><h3 data-i18n="collab.2">Dự án hợp tác 2</h3><p data-i18n="collab.itemDesc">Mô tả ngắn về dự án hợp tác với đối tác.</p></div></a>
        <a href="#" class="collab-item"><div class="ph ph-3" style="background-image:url(<?php echo UG_IMG; ?>/collab/vnpr-awards.webp)"></div><div><h3 data-i18n="collab.3">Dự án hợp tác 3</h3><p data-i18n="collab.itemDesc">Mô tả ngắn về dự án hợp tác với đối tác.</p></div></a>
      </div>
      <div class="collab-feature ph ph-4 has-img" style="background-image:url(<?php echo UG_IMG; ?>/collab/feature-1.webp)"><div class="cf-cap"><h3 data-i18n="collab.feature">Dự án tiêu biểu</h3><p data-i18n="collab.featureDesc">Mô tả dự án nổi bật nhất.</p></div></div>
    </div>
  </div>
</section>

<?php get_template_part( 'template-parts/news-faq' ); ?>

<?php get_footer(); ?>
