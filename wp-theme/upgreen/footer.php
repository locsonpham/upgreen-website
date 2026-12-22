<?php /* Footer + nút chat nổi + lên đầu trang */ ?>
<!-- ============ FOOTER ============ -->
<footer class="footer" id="footer">
  <div class="wrap-content footer-row">
    <div class="f-col f-about">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo light"><img src="<?php echo UG_IMG; ?>/brand/logo-white.webp" alt="Logo" width="244" height="101"></a>
      <p class="f-company">UPGREEN VIỆT NAM</p>
      <p data-i18n="footer.about">Trung tâm tái chế · Studio thiết kế nội thất. Not A Choice But A Way Of Life.</p>
      <div class="socials">
        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
        <a href="https://www.facebook.com/upgreen.vietnam" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="https://www.instagram.com/upgreen_vietnam/" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" aria-label="Shop"><i class="fa-solid fa-bag-shopping"></i></a>
      </div>
    </div>
    <div class="f-col"><h3 data-i18n="footer.policies">Chính sách</h3><ul><li><a href="#" data-i18n="footer.privacy">Chính sách bảo mật</a></li><li><a href="#" data-i18n="footer.returns">Chính sách đổi trả</a></li><li><a href="#" data-i18n="footer.shipping">Chính sách vận chuyển</a></li><li><a href="#" data-i18n="footer.guide">Hướng dẫn mua hàng</a></li></ul></div>
    <div class="f-col"><h3 data-i18n="footer.contact">Liên hệ</h3><ul class="contact"><li><i class="fa-solid fa-location-dot"></i> <a href="https://www.google.com/maps/search/?api=1&amp;query=163%2F14%2F14+T%C3%B4+Hi%E1%BA%BFn+Th%C3%A0nh%2C+Ph%C6%B0%E1%BB%9Dng+13%2C+Qu%E1%BA%ADn+10%2C+TP.HCM" target="_blank" rel="noopener" data-i18n="footer.address">163/14/14 Tô Hiến Thành, P.13, Q.10, TP.HCM</a></li><li><i class="fa-solid fa-phone"></i> <a href="tel:+84972502701">097 250 27 01</a></li><li><i class="fa-solid fa-envelope"></i> <a href="mailto:upgreenvn.info@gmail.com">upgreenvn.info@gmail.com</a></li><li><i class="fa-brands fa-instagram"></i> <a href="https://www.instagram.com/upgreen_vietnam/" target="_blank" rel="noopener">upgreen_vietnam</a></li><li><i class="fa-solid fa-globe"></i> <a href="https://xanhlenvn.com" target="_blank" rel="noopener">xanhlenvn.com</a></li></ul></div>
    <div class="f-col"><h3 data-i18n="footer.newsletter">Đăng ký nhận tin</h3><p data-i18n="footer.newsletterDesc">Nhận thông tin sản phẩm và sự kiện mới nhất.</p>
      <form class="newsletter" onsubmit="this.querySelector('input').value='';alert(i18n.t('newsletter.thanks'));return false"><input type="email" required placeholder="Email của bạn" data-i18n-attr="placeholder:footer.email"><button aria-label="Gửi" data-i18n-attr="aria-label:footer.send"><i class="fa-solid fa-paper-plane"></i></button></form>
    </div>
  </div>
  <div class="footer-bottom"><div class="wrap-content">© <?php echo esc_html( wp_date( 'Y' ) ); ?> UPGREEN Việt Nam. All rights reserved.</div></div>
</footer>

<!-- Nút chat nổi -->
<div class="chat-bubbles">
  <a href="https://m.me/upgreen.vietnam" target="_blank" rel="noopener" class="chat-bubble messenger" aria-label="Chat qua Messenger" data-i18n-attr="aria-label:chat.messenger">
    <i class="fa-brands fa-facebook-messenger"></i><span class="chat-tip" data-i18n="chat.messenger">Chat qua Messenger</span>
  </a>
  <a href="https://zalo.me/0972502701" target="_blank" rel="noopener" class="chat-bubble zalo" aria-label="Chat qua Zalo" data-i18n-attr="aria-label:chat.zalo">
    <b>Zalo</b><span class="chat-tip" data-i18n="chat.zalo">Chat qua Zalo</span>
  </a>
</div>

<a href="#" class="to-top" id="toTop" aria-label="Lên đầu trang" data-i18n-attr="aria-label:toTop"><i class="fa-solid fa-arrow-up"></i></a>

<?php wp_footer(); ?>
</body>
</html>
