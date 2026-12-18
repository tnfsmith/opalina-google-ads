/* Dòng "Giao hỏa tốc 4 giờ nội thành TP.HCM" ngay dưới nút Thêm vào giỏ / Mua ngay cho 4 sản phẩm Moissanite chạy Google Ads.
 * Nguồn: github.com/tnfsmith/opalina-google-ads/tree/main/website/product-moissanite . Tắt snippet này để trả lại như cũ. */
add_action('wp_footer', function () {
	if ( ! is_singular( 'product' ) || ! in_array( get_the_ID(), array( 1545, 1546, 1547, 1548 ), true ) ) {
		return;
	}
	?>
<style id="opl-hoa-toc-4h">
.opl-ship4h{display:flex;align-items:center;gap:10px;margin:12px 0 4px;padding:10px 14px;border-radius:12px;background:#fff5e6;border:1px solid #f3dcb5;color:#7a4b06;font-size:14px;line-height:1.4}
.opl-ship4h svg{flex:none;color:#b3261e}
.opl-ship4h b{color:#5a3604}
.opl-ship4h a{margin-left:auto;font-weight:700;color:#0e3b2c;white-space:nowrap;text-decoration:underline}
@media (max-width:767px){.opl-ship4h{font-size:13px;padding:9px 12px}}
</style>
<script id="opl-hoa-toc-4h-js" data-no-optimize="1" data-no-defer="1">
(function(){
  var t=document.querySelector('form.variations_form.cart, form.cart')||document.querySelector('.opl-trust'); if(!t||document.querySelector('.opl-ship4h'))return;
  var d=document.createElement('div'); d.className='opl-ship4h';
  d.innerHTML='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg><span><b>Nội thành TP.HCM, đặt trước 19h:</b> nhận trong 4 giờ, miễn phí ship.</span><a href="https://t.me/opalinasell_bot" target="_blank" rel="noopener">Đặt qua Telegram</a>';
  t.parentNode.insertBefore(d,t.nextSibling);
  // Dải niềm tin: Moissanite luôn kèm thẻ GRA (anh Thai xác nhận 18/12/2026).
  document.querySelectorAll('.opl-trust .t').forEach(function(x){ if(/Kiểm định/.test(x.textContent)) x.innerHTML='<i>❖</i>Kèm thẻ<br>GRA'; });
})();
</script>
	<?php
}, 99);
