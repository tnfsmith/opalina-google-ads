<?php
/**
 * Code Snippets: "OPL - Đo click chat (Messenger, Zalo, Telegram, Gọi)"
 * Chạy: Only run on site front-end. Ưu tiên: 10.
 *
 * Gửi chuyển đổi Google Ads "Click chat - Messenger, Zalo, Telegram, Goi"
 * (conversion type ID 254185392, mục tiêu Phụ / Secondary, giá trị 500đ)
 * khi khách bấm bất kỳ link nào tới m.me, messenger.com, zalo.me, t.me hoặc tel:.
 * Không gửi sự kiện GA4: Site Kit đã tự gửi "contact_link_click" (link_type messenger/zalo/telegram/phone)
 * cho các link này, thêm nữa sẽ bị trùng.
 *
 * Không chặn điều hướng: dùng transport beacon, link vẫn mở như cũ.
 * Anh Thai duyệt 19/12/2026 (thẻ "Gắn mã đo click chat, để phụ").
 */
add_action( 'wp_footer', function () {
	?>
<script id="opl-click-chat-conversion">
(function () {
	var SEND_TO = 'AW-828659332/es0eCLCfmnkQhK2RiwM';
	var RX = /^(https?:\/\/(www\.)?(m\.me|messenger\.com|zalo\.me|t\.me)\/|tel:)/i;
	function kind(h) {
		if (/m\.me|messenger\.com/i.test(h)) return 'messenger';
		if (/zalo\.me/i.test(h)) return 'zalo';
		if (/t\.me/i.test(h)) return 'telegram';
		return 'phone';
	}
	document.addEventListener('click', function (e) {
		var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
		if (!a) return;
		var h = a.getAttribute('href') || '';
		if (!RX.test(h)) return;
		if (typeof window.gtag !== 'function') return;
		var m = kind(h);
		window.gtag('event', 'conversion', {
			send_to: SEND_TO,
			value: 500,
			currency: 'VND',
			transport_type: 'beacon'
		});
		window.oplLastChatClick = { method: m, href: h, t: Date.now() };
	}, true);
})();
</script>
	<?php
}, 100 );
