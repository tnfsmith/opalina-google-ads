/* Header + footer theo mùa, nút nhạc nền cạnh logo cho trang Quà Noel (2964) và Quà Tết (2969).
 * Nguồn: github.com/tnfsmith/opalina-google-ads/tree/main/website . Tắt snippet này để trả lại như cũ. */
add_action('wp_head', function () {
	if ( ! is_page( array( 2964, 2969, 3147 ) ) ) {
		return;
	}
	echo '<style id="opl-seasonal-header-footer">';
	echo <<<'CSS'
/* Opalina: header + footer theo mùa cho 2 trang landing
   - Quà Noel & Năm mới: page-id 2964 (xanh thông, đỏ, vàng kim)
   - Quà Tết 2027:       page-id 2969 (đỏ son, vàng kim)
   Chỉ áp cho 2 page-id này. Trang chủ và trang khác không đổi. */

body.page-id-2964,body.page-id-3147{--opls-bg1:#0f3326;--opls-bg2:#1d5a44;--opls-deep:#0b281e;--opls-line:rgba(246,207,98,.45);--opls-text:#fff4dc;--opls-muted:rgba(255,244,220,.74);--opls-gold:#f6cf62;--opls-gold2:#c9a24a;--opls-hot:#e3262f}
body.page-id-2969{--opls-bg1:#5a070d;--opls-bg2:#8e0c14;--opls-deep:#45050a;--opls-line:rgba(255,215,122,.45);--opls-text:#fff1d2;--opls-muted:rgba(255,236,200,.74);--opls-gold:#ffd77a;--opls-gold2:#e8b84f;--opls-hot:#ffd77a}

/* ---------- HEADER ---------- */
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .whb-row{background:linear-gradient(90deg,var(--opls-bg1),var(--opls-bg2) 50%,var(--opls-bg1))!important;border-color:transparent!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .whb-header-bottom{border-top:1px solid var(--opls-line)!important;box-shadow:inset 0 -1px 0 var(--opls-line)}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li>a,
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li>a .nav-link-text{color:var(--opls-text)!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li:hover>a,
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li:hover>a .nav-link-text,
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li.current-menu-item>a,
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li.current-menu-item>a .nav-link-text{color:var(--opls-gold)!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li>a .nav-link-text:after{background-color:var(--opls-gold)!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li>a:after{color:var(--opls-muted)!important;background:none!important}
/* logo chữ đồng -> vàng sáng trên nền tối */
/* Logo: chữ vàng sáng + viền sáng nhẹ để không chìm vào nền tối; giữ hiệu ứng mũ Noel / hoa Tết nổi rõ */
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .site-logo{background:radial-gradient(closest-side,rgba(255,244,220,.16),rgba(255,244,220,0));border-radius:50%}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-logo img{filter:brightness(2.05) saturate(1.3) drop-shadow(0 0 1px rgba(255,244,220,.55)) drop-shadow(0 1px 6px rgba(0,0,0,.35))}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-logo::before,
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-logo::after{filter:drop-shadow(0 0 3px rgba(255,244,220,.7)) drop-shadow(0 1px 2px rgba(0,0,0,.35))}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-tools-element>a,
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-tools-element .wd-tools-icon,
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-tools-element .wd-tools-text,
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-tools-element .wd-cart-subtotal,
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-tools-element .amount{color:var(--opls-text)!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-tools-element>a:hover .wd-tools-icon{color:var(--opls-gold)!important}

/* ---------- FOOTER ---------- */
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer{background:radial-gradient(900px 400px at 85% 0,rgba(246,207,98,.10),transparent 60%),linear-gradient(180deg,var(--opls-deep),var(--opls-bg1))!important;border-top:2px solid var(--opls-line);color:var(--opls-muted)}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer :is(h1,h2,h3,h4,h5,h6,.title,.wd-toggle .wd-toggle-title,.elementor-heading-title){color:var(--opls-gold)!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer :is(p,li,span,div.wd-text-block,.wd-text-block *,label){color:var(--opls-muted)}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer a:not(.wd-social-icon):not(.ff-btn){color:var(--opls-text)!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer a:not(.wd-social-icon):not(.ff-btn):hover{color:var(--opls-gold)!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer .wd-image img,
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer .elementor-widget-wd_image_or_svg img{filter:brightness(2.05) saturate(1.3) drop-shadow(0 0 1px rgba(255,244,220,.55)) drop-shadow(0 1px 6px rgba(0,0,0,.35))}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer a[href="https://opalina.vn/"]::before{filter:drop-shadow(0 0 3px rgba(255,244,220,.7)) drop-shadow(0 1px 2px rgba(0,0,0,.35))!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer :is(hr,.elementor-divider-separator){border-color:var(--opls-line)!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer [class*=elementor-element]{border-color:var(--opls-line)}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer input:not([type=submit]){background:rgba(255,255,255,.08)!important;border-color:var(--opls-line)!important;color:var(--opls-text)!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer input::placeholder{color:var(--opls-muted)!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer .ff-btn-submit{background:linear-gradient(135deg,#f3dd9e,var(--opls-gold2) 55%,#a3802f)!important;color:#2a1a08!important;border:0!important}

/* ---------- THANH CÔNG CỤ DƯỚI CÙNG (mobile) ---------- */
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) .wd-toolbar{background:linear-gradient(90deg,var(--opls-bg1),var(--opls-bg2) 50%,var(--opls-bg1))!important;border-top:1px solid var(--opls-line);box-shadow:0 -4px 14px rgba(0,0,0,.18)!important}
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) .wd-toolbar :is(a,.wd-toolbar-label,.wd-tools-icon){color:var(--opls-text)!important}

/* ---------- FOOTER LOGO: nhỏ lại 20% (300px -> 240px) ---------- */
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) footer.wd-footer a[href="https://opalina.vn/"] img{width:240px!important;max-width:100%!important;height:auto!important}
/* nón Noel (snippet #14) thu nhỏ theo logo */
body.page-id-2964 footer.wd-footer a[href="https://opalina.vn/"]::before,body.page-id-3147 footer.wd-footer a[href="https://opalina.vn/"]::before{width:51px!important;height:40px!important;top:-19px!important;left:2px!important}
@media(max-width:767px){body.page-id-2964 footer.wd-footer a[href="https://opalina.vn/"]::before,body.page-id-3147 footer.wd-footer a[href="https://opalina.vn/"]::before{width:40px!important;height:31px!important;top:-15px!important;left:0!important}}
/* hoa mai (chữ O) + hoa đào (chữ A) ở logo chân trang Tết, giống header, không có pháo hoa */
body.page-id-2969 footer.wd-footer .opl-ft-flower{position:absolute;z-index:2;pointer-events:none;background:transparent center/contain no-repeat}
body.page-id-2969 footer.wd-footer .opl-ft-mai{left:-28px;top:-26px;width:85px;height:85px;animation:oplTetGlow 3s ease-in-out infinite}
body.page-id-2969 footer.wd-footer .opl-ft-dao{left:203px;top:-22px;width:47px;height:55px;animation:oplTetGlow2 3.6s ease-in-out infinite}

/* ---------- NÚT NHẠC CẠNH LOGO ---------- */
:is(body.page-id-2964,body.page-id-3147,body.page-id-2969) .site-logo{position:relative;overflow:visible!important}
.opl-music{position:absolute;top:50%;left:calc(100% + 8px);transform:translateY(-50%);width:36px;height:36px;padding:0!important;margin:0;border-radius:50%;border:1.5px solid var(--opls-gold,#f6cf62)!important;background:radial-gradient(circle at 35% 30%,rgba(255,236,170,.30),rgba(255,215,122,.10) 70%)!important;color:var(--opls-gold,#f6cf62)!important;cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:5;box-shadow:0 0 0 0 rgba(255,215,122,.5);transition:background .2s,box-shadow .2s;line-height:1;min-height:0!important}
.opl-music:hover,.opl-music:focus-visible{background:radial-gradient(circle at 35% 30%,rgba(255,236,170,.45),rgba(255,215,122,.18) 70%)!important;outline:none;box-shadow:0 0 0 3px rgba(255,215,122,.25)}
.opl-music svg{width:22px;height:22px;display:block;overflow:visible}
.opl-music.is-hint{animation:oplMusicPulse 2.2s ease-out 3}
@keyframes oplMusicPulse{0%{box-shadow:0 0 0 0 rgba(255,215,122,.55)}100%{box-shadow:0 0 0 12px rgba(255,215,122,0)}}
/* gạch chéo khi đang tắt */
.opl-music::after{content:"";position:absolute;width:26px;height:2px;border-radius:2px;background:currentColor;transform:rotate(-45deg);opacity:.85;box-shadow:0 0 0 1px rgba(0,0,0,.25)}
.opl-music.is-on::after{opacity:0}
/* sóng nhạc khi đang bật */
.opl-music-eq{position:absolute;right:-3px;bottom:-3px;display:none;gap:1px;align-items:flex-end;height:10px;padding:1px 2px;border-radius:4px;background:var(--opls-bg1,#0f3326)}
.opl-music-eq i{display:block;width:2px;height:3px;background:var(--opls-gold,#f6cf62);border-radius:1px;animation:oplEq .9s ease-in-out infinite}
.opl-music-eq i:nth-child(2){animation-delay:.2s}.opl-music-eq i:nth-child(3){animation-delay:.45s}
.opl-music.is-on .opl-music-eq{display:flex}
@keyframes oplEq{0%,100%{height:3px}50%{height:8px}}
/* Noel: chuông lắc + lấp lánh khi bật */
.opl-music--noel.is-on svg{transform-origin:50% 12%;animation:oplBell 1.2s ease-in-out infinite}
@keyframes oplBell{0%,100%{transform:rotate(0)}20%{transform:rotate(14deg)}40%{transform:rotate(-12deg)}60%{transform:rotate(8deg)}80%{transform:rotate(-5deg)}}
/* Tết: lồng đèn đung đưa khi bật */
.opl-music--tet.is-on svg{transform-origin:50% 0;animation:oplLantern 2.4s ease-in-out infinite}
@keyframes oplLantern{0%,100%{transform:rotate(-7deg)}50%{transform:rotate(7deg)}}
.opl-music-spark{position:absolute;inset:-10px;pointer-events:none;display:none}
.opl-music.is-on .opl-music-spark{display:block}
.opl-music-spark i{position:absolute;width:7px;height:7px;background:radial-gradient(circle,#fff 0 20%,rgba(255,236,170,.9) 35%,transparent 70%);clip-path:polygon(50% 0,62% 38%,100% 50%,62% 62%,50% 100%,38% 62%,0 50%,38% 38%);opacity:0;animation:oplSpark 1.8s ease-in-out infinite}
.opl-music-spark i:nth-child(1){left:0;top:4px}
.opl-music-spark i:nth-child(2){right:0;top:0;animation-delay:.6s}
.opl-music-spark i:nth-child(3){left:50%;bottom:-2px;animation-delay:1.2s}
@keyframes oplSpark{0%,100%{opacity:0;transform:scale(.4)}50%{opacity:1;transform:scale(1.15)}}
body.page-id-2969 .opl-music{left:calc(100% + 14px)}
@media(max-width:1024px){.opl-music{width:30px;height:30px;left:calc(100% + 4px)}.opl-music svg{width:18px;height:18px}.opl-music::after{width:22px}}
@media(prefers-reduced-motion:reduce){.opl-music,.opl-music *{animation:none!important}}
CSS;
	echo '</style>';
}, 99);

add_action('wp_footer', function () {
	if ( ! is_page( array( 2964, 2969, 3147 ) ) ) {
		return;
	}
	echo '<script id="opl-seasonal-music" data-no-optimize="1" data-no-defer="1" data-cfasync="false">';
	echo <<<'JS'
/* Opalina: nút nhạc nền cạnh logo cho 2 trang landing.
 * - Trang Quà Noel (2964): giai điệu Jingle Bells (J. Pierpont, 1857, phạm vi công cộng), chuông + tiếng lục lạc nhẹ.
 * - Trang Quà Tết (2969): giai điệu ngũ cung tự soạn, âm hưởng nhạc Tết truyền thống (sáo trúc, đàn tranh, trống, phách),
 *   không chép bài hát có bản quyền; thêm tiếng pháo hoa xa.
 * Âm thanh tổng hợp bằng Web Audio ngay trên trình duyệt: không tải file nhạc, không lời.
 * Mặc định TẮT. Khách bấm nút mới phát. Âm lượng nhỏ, tự dừng khi chuyển tab.
 * Kèm: hoa mai + hoa đào ở logo chân trang Tết (lấy đúng hình đang dùng ở header, snippet #18). */
(function () {
	var B = document.body;
	var isNoel = (B.classList.contains('page-id-2964')||B.classList.contains('page-id-3147'));
	var isTet = B.classList.contains('page-id-2969');
	if (!isNoel && !isTet) return;
	var THEME = isNoel ? 'noel' : 'tet';
	var LABEL_ON = isNoel ? 'Bật nhạc Giáng sinh' : 'Bật nhạc Tết';
	var LABEL_OFF = 'Tắt nhạc';
	var VOL = isNoel ? 0.26 : 0.19;

	var BELL = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2a1.4 1.4 0 0 1 1.4 1.4v.4a5.8 5.8 0 0 1 4.4 5.6v4.2l1.9 2.1v.9H4.3v-.9l1.9-2.1v-4.2A5.8 5.8 0 0 1 10.6 5v-.4A1.4 1.4 0 0 1 12 3.2z" fill="currentColor"/><circle cx="12" cy="19.9" r="1.9" fill="currentColor"/><path d="M9.6 4.3C8.2 3 6.3 3.5 6.5 4.9c.2 1.2 2.1 1.3 3.1.7zM14.4 4.3c1.4-1.3 3.3-.8 3.1.6-.2 1.2-2.1 1.3-3.1.7z" fill="#e3262f"/><circle cx="12" cy="4.6" r="1" fill="#e3262f"/></svg>';
	var LANTERN = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 .8v2.4" stroke="currentColor" stroke-width="1.2"/><rect x="8.3" y="2.8" width="7.4" height="2" rx="1" fill="currentColor"/><ellipse cx="12" cy="11.3" rx="7" ry="6.4" fill="#e3262f" stroke="currentColor" stroke-width="1"/><path d="M12 4.9v12.8M8.6 6c-1.7 3.5-1.7 7.1 0 10.6M15.4 6c1.7 3.5 1.7 7.1 0 10.6" stroke="currentColor" stroke-width=".8" fill="none"/><rect x="9" y="17.2" width="6" height="1.9" rx=".9" fill="currentColor"/><path d="M12 19v4" stroke="currentColor" stroke-width="1.3"/></svg>';

	/* ---------- Nút cạnh logo ---------- */
	function addButtons() {
		var list = document.querySelectorAll('.whb-header .site-logo, .whb-clone .site-logo');
		for (var i = 0; i < list.length; i++) {
			var sl = list[i];
			if (sl.querySelector('.opl-music')) continue;
			var b = document.createElement('button');
			b.type = 'button';
			b.className = 'opl-music opl-music--' + THEME + (on ? ' is-on' : ' is-hint');
			b.setAttribute('aria-pressed', on ? 'true' : 'false');
			b.setAttribute('aria-label', on ? LABEL_OFF : LABEL_ON);
			b.title = on ? LABEL_OFF : LABEL_ON;
			b.innerHTML = (isNoel ? BELL : LANTERN) +
				'<span class="opl-music-eq" aria-hidden="true"><i></i><i></i><i></i></span>' +
				'<span class="opl-music-spark" aria-hidden="true"><i></i><i></i><i></i></span>';
			sl.appendChild(b);
		}
	}
	function setUI() {
		var list = document.querySelectorAll('.opl-music');
		for (var i = 0; i < list.length; i++) {
			var b = list[i];
			b.classList.toggle('is-on', on);
			b.classList.remove('is-hint');
			b.setAttribute('aria-pressed', on ? 'true' : 'false');
			b.setAttribute('aria-label', on ? LABEL_OFF : LABEL_ON);
			b.title = on ? LABEL_OFF : LABEL_ON;
		}
	}
	document.addEventListener('click', function (e) {
		var t = e.target && e.target.closest ? e.target.closest('.opl-music') : null;
		if (!t) return;
		e.preventDefault();
		e.stopPropagation();
		on ? stop() : start();
	}, true);

	/* ---------- Hoa mai + đào ở logo chân trang (chỉ trang Tết) ---------- */
	function footerFlowers() {
		if (!isTet || document.documentElement.className.indexOf('opl-tet') < 0) return;
		var src = document.querySelector('.whb-header .site-logo .wd-logo');
		var fa = document.querySelector('footer.wd-footer a[href="https://opalina.vn/"]');
		if (!src || !fa || fa.querySelector('.opl-ft-flower')) return;
		var mai = getComputedStyle(src, '::before').backgroundImage;
		var dao = getComputedStyle(src, '::after').backgroundImage;
		[['opl-ft-mai', mai], ['opl-ft-dao', dao]].forEach(function (p) {
			if (!p[1] || p[1] === 'none') return;
			var s = document.createElement('span');
			s.className = 'opl-ft-flower ' + p[0];
			s.setAttribute('aria-hidden', 'true');
			s.style.backgroundImage = p[1];
			fa.appendChild(s);
		});
	}

	/* ---------- Bản nhạc ---------- */
	function mtof(n) { return 440 * Math.pow(2, (n - 69) / 12); }
	var NOTE = { C: 0, D: 2, E: 4, F: 5, G: 7, A: 9, B: 11 };
	function nn(s) { return NOTE[s[0]] + (s[1] === '#' ? 1 : 0) + 12 * (parseInt(s.slice(-1), 10) + 1); }
	function seq(str) { /* "E5:1 G5:.5 ..." -> [[midi, beats]] ; R = nghỉ */
		return str.trim().split(/\s+/).map(function (x) { var p = x.split(':'); return [p[0] === 'R' ? null : nn(p[0]), parseFloat(p[1])]; });
	}
	function build(melody, chords, beatsPerBar) {
		var ev = [], b = 0;
		melody.forEach(function (m) { if (m[0] !== null) ev.push({ b: b, k: 'lead', n: m[0], d: m[1] }); b += m[1]; });
		chords.forEach(function (c, i) {
			for (var j = 0; j < beatsPerBar; j++) ev.push({ b: i * beatsPerBar + j, k: 'beat', n: c, j: j });
		});
		ev.sort(function (a, c) { return a.b - c.b; });
		return { ev: ev, len: Math.max(b, chords.length * beatsPerBar) };
	}

	var SONG;
	if (isNoel) {
		/* Jingle Bells: điệp khúc + đoạn đầu, giọng Đô trưởng */
		var chorus1 = 'E5:1 E5:1 E5:2 E5:1 E5:1 E5:2 E5:1 G5:1 C5:1.5 D5:.5 E5:4 F5:1 F5:1 F5:1.5 F5:.5 F5:1 E5:1 E5:1 E5:.5 E5:.5 E5:1 D5:1 D5:1 E5:1 D5:2 G5:2';
		var chorus2 = 'E5:1 E5:1 E5:2 E5:1 E5:1 E5:2 E5:1 G5:1 C5:1.5 D5:.5 E5:4 F5:1 F5:1 F5:1.5 F5:.5 F5:1 E5:1 E5:1 E5:.5 E5:.5 G5:1 G5:1 F5:1 D5:1 C5:4';
		var verse = 'G4:1 E5:1 D5:1 C5:1 G4:3 G4:.5 G4:.5 G4:1 E5:1 D5:1 C5:1 A4:4 A4:1 F5:1 E5:1 D5:1 B4:4 G5:1 G5:1 F5:1 D5:1 E5:4 ' +
			'G4:1 E5:1 D5:1 C5:1 G4:4 G4:1 E5:1 D5:1 C5:1 A4:3 A4:1 A4:1 F5:1 E5:1 D5:1 G5:1 G5:1 G5:1 G5:1 A5:1 G5:1 F5:1 D5:1 C5:2 G5:2';
		var mel = seq(verse + ' ' + chorus1 + ' ' + chorus2);
		var C = 36, F = 41, G = 43, A = 45; /* C2.. */
		var ch = [C, C, C, F, F, G, G, C, C, C, C, F, F, G, G, C,
			C, C, C, C, F, C, G, G, C, C, C, C, F, C, G, C];
		SONG = build(mel, ch, 4);
		SONG.beat = 0.29;
	} else {
		/* Giai điệu ngũ cung tự soạn cho Opalina, âm hưởng nhạc Tết truyền thống Việt Nam:
		 * sáo trúc dẫn giai điệu (luyến, rung hơi), đàn tranh rải hợp âm và vuốt dây đầu câu,
		 * trống + phách giữ nhịp vui. Không chép giai điệu bài hát nào. */
		var tA = 'G5:.5 A5:.5 C6:.75 A5:.25 G5:.5 E5:.5 G5:1 ' +
			'A5:.5 G5:.5 E5:.5 D5:.5 E5:2 ' +
			'G5:.5 E5:.5 D5:.5 C5:.5 D5:.75 E5:.25 G5:1 ' +
			'A5:.5 C6:.5 A5:.5 G5:.5 A5:2 ' +
			'C6:.5 D6:.5 E6:.75 D6:.25 C6:.5 A5:.5 C6:1 ' +
			'D6:.5 C6:.5 A5:.5 G5:.5 A5:1 R:.5 G5:.5 ' +
			'E5:.5 G5:.5 A5:.5 C6:.5 A5:.75 G5:.25 E5:.5 D5:.5 ' +
			'C5:.5 D5:.5 E5:.5 G5:.5 C5:2';
		var tB = 'E6:.5 E6:.5 D6:.5 C6:.5 D6:1 C6:.5 A5:.5 ' +
			'C6:.5 C6:.5 A5:.5 G5:.5 A5:2 ' +
			'G5:.5 A5:.5 G5:.5 E5:.5 G5:.75 A5:.25 C6:1 ' +
			'D6:.5 E6:.5 D6:.5 C6:.5 D6:2 ' +
			'E6:.5 D6:.5 C6:.5 A5:.5 C6:.75 D6:.25 E6:1 ' +
			'D6:.5 C6:.5 A5:.5 G5:.5 A5:1 C6:1 ' +
			'G5:.5 E5:.5 G5:.5 A5:.5 G5:.75 E5:.25 D5:1 ' +
			'E5:.5 G5:.5 D5:.5 E5:.5 C5:2';
		var C3 = 48, A2 = 45, D3 = 50, G2 = 43;
		var chA = [C3, A2, C3, A2, C3, A2, G2, C3], chB = [C3, A2, G2, D3, C3, A2, G2, C3];
		var PENTA = [0, 2, 4, 7, 9];
		var evT = [], bt = 0, bars = 0;
		function addPart(mel, chords, dbl) {
			var b0 = bt;
			seq(mel).forEach(function (m) { if (m[0] !== null) evT.push({ b: bt, k: 'lead', n: m[0], d: m[1], dbl: dbl }); bt += m[1]; });
			chords.forEach(function (r, i) {
				var bb = b0 + i * 4;
				/* đàn tranh rải: gốc - quãng 5 - quãng 8 - quãng 5, mỗi nửa phách */
				var pat = [0, 7, 12, 7, 0, 7, 12, 16];
				for (var j = 0; j < 8; j++) evT.push({ b: bb + j / 2, k: 'arp', n: r + 12 + pat[j], acc: j === 0 });
				evT.push({ b: bb, k: 'bass', n: r });
				for (var q = 0; q < 4; q++) evT.push({ b: bb + q, k: 'drum', acc: q === 0 || q === 2 });
				for (var h = 0; h < 4; h++) evT.push({ b: bb + h + 0.5, k: 'phach' });
				if (i % 4 === 0) { evT.push({ b: bb, k: 'cym' }); evT.push({ b: bb - 0.45, k: 'gliss', n: r + 24 }); }
				bars++;
			});
		}
		addPart(tA, chA, false); addPart(tB, chB, true);
		addPart(tA, chA, false); addPart(tB, chB, true);
		evT.sort(function (x, y) { return x.b - y.b; });
		evT = evT.filter(function (e) { return e.b >= 0; });
		SONG = { ev: evT, len: bt, beat: 0.40, penta: PENTA };
	}

	/* ---------- Bộ tổng hợp âm thanh ---------- */
	function Engine(ctx, out) {
		var nb = ctx.createBuffer(1, ctx.sampleRate, ctx.sampleRate), d = nb.getChannelData(0);
		for (var i = 0; i < d.length; i++) d[i] = Math.random() * 2 - 1;
		function env(g, t, peak, att, dec) {
			g.gain.setValueAtTime(0.0001, t);
			g.gain.linearRampToValueAtTime(peak, t + att);
			g.gain.exponentialRampToValueAtTime(0.0001, t + att + dec);
		}
		function osc(type, f, t, peak, att, dec, dest) {
			var o = ctx.createOscillator(), g = ctx.createGain();
			o.type = type; o.frequency.setValueAtTime(f, t);
			env(g, t, peak, att, dec);
			o.connect(g); g.connect(dest || out);
			o.start(t); o.stop(t + att + dec + 0.05);
			return o;
		}
		function noise(t, dur, peak, ftype, f, q, dest) {
			var s = ctx.createBufferSource(), fl = ctx.createBiquadFilter(), g = ctx.createGain();
			s.buffer = nb; fl.type = ftype; fl.frequency.setValueAtTime(f, t); if (q) fl.Q.value = q;
			env(g, t, peak, 0.004, dur);
			s.connect(fl); fl.connect(g); g.connect(dest || out);
			s.start(t, Math.random() * 0.5); s.stop(t + dur + 0.05);
			return fl;
		}
		return {
			bell: function (n, t, beats, beat) { /* chuông celesta */
				var f = mtof(n), dec = Math.min(1.6, 0.5 + beats * beat * 1.2);
				osc('sine', f, t, 0.34, 0.006, dec);
				osc('sine', f * 2, t, 0.09, 0.004, dec * 0.45);
				osc('sine', f * 4.01, t, 0.035, 0.002, 0.18);
			},
			bass: function (n, t, dur) { osc('triangle', mtof(n), t, 0.20, 0.01, dur); },
			flute: function (n, t, beats, beat) { /* sáo trúc: hơi thổi, luyến vào nốt, rung hơi */
				var f = mtof(n), len = Math.max(0.12, beats * beat * 0.92);
				var lp = ctx.createBiquadFilter(); lp.type = 'lowpass'; lp.frequency.value = 4200; lp.connect(out);
				var g = ctx.createGain();
				g.gain.setValueAtTime(0.0001, t);
				g.gain.linearRampToValueAtTime(0.26, t + 0.035);
				g.gain.setValueAtTime(0.22, t + Math.max(0.05, len - 0.06));
				g.gain.exponentialRampToValueAtTime(0.0001, t + len + 0.09);
				g.connect(lp);
				var o = ctx.createOscillator(); o.type = 'sine';
				o.frequency.setValueAtTime(f * 0.965, t);
				o.frequency.exponentialRampToValueAtTime(f, t + 0.06);
				var o2 = ctx.createOscillator(); o2.type = 'triangle'; o2.frequency.setValueAtTime(f, t);
				var g2 = ctx.createGain(); g2.gain.value = 0.18; o2.connect(g2); g2.connect(g);
				o.connect(g);
				if (len > 0.35) { /* rung hơi ở nốt dài */
					var lfo = ctx.createOscillator(), lg = ctx.createGain();
					lfo.frequency.value = 5.6;
					lg.gain.setValueAtTime(0, t); lg.gain.linearRampToValueAtTime(f * 0.014, t + 0.25);
					lfo.connect(lg); lg.connect(o.frequency); lg.connect(o2.frequency);
					lfo.start(t); lfo.stop(t + len + 0.15);
				}
				o.start(t); o2.start(t); o.stop(t + len + 0.15); o2.stop(t + len + 0.15);
				noise(t, 0.09, 0.03, 'bandpass', f * 2, 2, lp); /* tiếng hơi */
			},
			tranh: function (n, t, peak) { /* đàn tranh: gảy sáng, nhấn nhẹ cao độ rồi thả */
				var f = mtof(n);
				var lp = ctx.createBiquadFilter(); lp.type = 'lowpass'; lp.frequency.value = 3800; lp.connect(out);
				var o = osc('triangle', f, t, peak, 0.003, 0.9, lp);
				o.frequency.setValueAtTime(f, t);
				o.frequency.setValueAtTime(f, t + 0.12);
				o.frequency.linearRampToValueAtTime(f * 1.012, t + 0.28);
				o.frequency.linearRampToValueAtTime(f, t + 0.5);
				osc('sine', f * 2, t, peak * 0.35, 0.002, 0.3, lp);
				osc('sine', f * 3, t, peak * 0.12, 0.002, 0.12, lp);
			},
			phach: function (t) { osc('sine', 1650, t, 0.07, 0.001, 0.04); osc('sine', 2480, t, 0.03, 0.001, 0.025); },
			cym: function (t) { noise(t, 0.45, 0.035, 'highpass', 6500); },
			sleigh: function (t, acc) { /* lục lạc */
				noise(t, 0.07, acc ? 0.06 : 0.035, 'highpass', 7000);
				noise(t + 0.03, 0.05, acc ? 0.035 : 0.02, 'highpass', 8000);
			},
			drum: function (t, acc) { /* trống nhẹ */
				var o = osc('sine', 120, t, acc ? 0.30 : 0.16, 0.004, 0.22);
				o.frequency.exponentialRampToValueAtTime(55, t + 0.15);
			},
			firework: function (t) { /* pháo hoa ở xa: tiếng vút, tiếng nổ, tiếng lách tách */
				var w = noise(t, 0.75, 0.025, 'bandpass', 350, 4);
				w.frequency.exponentialRampToValueAtTime(2400, t + 0.7);
				noise(t + 0.78, 0.6, 0.10, 'lowpass', 700);
				var th = osc('sine', 75, t + 0.78, 0.10, 0.005, 0.4);
				th.frequency.exponentialRampToValueAtTime(40, t + 1.1);
				for (var k = 0; k < 16; k++) noise(t + 0.9 + Math.random() * 1.1, 0.02, 0.012 + Math.random() * 0.02, 'highpass', 2500 + Math.random() * 3000);
			}
		};
	}

	function playEv(E, ev, t, beat) {
		if (ev.k === 'lead') {
			if (isNoel) E.bell(ev.n, t, ev.d, beat);
			else { E.flute(ev.n, t, ev.d, beat); if (ev.dbl) E.tranh(ev.n - 12, t, 0.10); }
		} else if (isNoel) {
			if (ev.j === 0) E.bass(ev.n, t, beat * 1.6);
			if (ev.j === 2) E.bass(ev.n + 7, t, beat * 1.6);
			E.sleigh(t, ev.j % 2 === 1);
		} else if (ev.k === 'arp') {
			E.tranh(ev.n, t, ev.acc ? 0.11 : 0.075);
		} else if (ev.k === 'bass') {
			E.bass(ev.n, t, beat * 3.4);
		} else if (ev.k === 'drum') {
			E.drum(t, ev.acc);
		} else if (ev.k === 'phach') {
			E.phach(t);
		} else if (ev.k === 'cym') {
			E.cym(t);
		} else if (ev.k === 'gliss') { /* vuốt dây đàn tranh đi lên trước đầu câu */
			for (var g = 0; g < 6; g++) {
				var nn2 = ev.n - 12 + SONG.penta[g % 5] + 12 * Math.floor(g / 5);
				E.tranh(nn2, t + g * 0.06, 0.06);
			}
		}
	}
	/* xếp lịch các nốt trong khoảng [from, to) giây; dùng chung cho phát thật và kiểm tra offline */
	function scheduler(ctx, E) {
		var st = { i: 0, loop0: 0, fw: 0 };
		return {
			reset: function (t0) { st.i = 0; st.loop0 = t0; st.fw = t0 + 3; },
			run: function (to) {
				var beat = SONG.beat;
				while (true) {
					var ev = SONG.ev[st.i], t = st.loop0 + ev.b * beat;
					if (t >= to) break;
					playEv(E, ev, t, beat);
					st.i++;
					if (st.i >= SONG.ev.length) { st.i = 0; st.loop0 += SONG.len * beat + beat; }
				}
				if (isTet) while (st.fw < to) { E.firework(st.fw); st.fw += 10 + Math.random() * 6; }
			}
		};
	}

	var AC = window.AudioContext || window.webkitAudioContext;
	var ctx = null, master = null, sch = null, timer = null, on = false;
	function init() {
		ctx = new AC();
		var comp = ctx.createDynamicsCompressor();
		comp.threshold.value = -18; comp.ratio.value = 4;
		master = ctx.createGain(); master.gain.value = 0;
		master.connect(comp); comp.connect(ctx.destination);
		sch = scheduler(ctx, Engine(ctx, master));
	}
	function start() {
		if (!AC) return;
		if (!ctx) init();
		on = true; setUI();
		ctx.resume().then(function () {
			if (!on) return;
			var t = ctx.currentTime;
			master.gain.cancelScheduledValues(t);
			master.gain.setValueAtTime(0.0001, t);
			master.gain.linearRampToValueAtTime(VOL, t + 1.2);
			sch.reset(t + 0.15);
			clearInterval(timer);
			timer = setInterval(function () { sch.run(ctx.currentTime + 0.3); }, 80);
			sch.run(ctx.currentTime + 0.3);
		});
	}
	function stop() {
		on = false; setUI();
		clearInterval(timer);
		if (!ctx) return;
		var t = ctx.currentTime;
		master.gain.cancelScheduledValues(t);
		master.gain.setValueAtTime(master.gain.value, t);
		master.gain.linearRampToValueAtTime(0.0001, t + 0.35);
		setTimeout(function () { if (!on && ctx) ctx.suspend(); }, 450);
	}
	document.addEventListener('visibilitychange', function () {
		if (document.hidden && on) stop();
	});

	/* phục vụ kiểm tra âm lượng offline (không ảnh hưởng khách) */
	window.OPLSeasonalMusic = { song: SONG, Engine: Engine, scheduler: scheduler, VOL: VOL };

	function boot() { addButtons(); footerFlowers(); }
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
	window.addEventListener('load', function () { boot(); setTimeout(boot, 1500); });
	var sc = 0;
	window.addEventListener('scroll', function () {
		if (sc) return;
		sc = setTimeout(function () { sc = 0; addButtons(); }, 300);
	}, { passive: true });
})();
JS;
	echo '</script>';
}, 99);
