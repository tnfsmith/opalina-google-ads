add_action('wp_head', function () {
	if ( ! is_page( array( 2964, 2969 ) ) ) {
		return;
	}
	echo '<style id="opl-seasonal-header-footer">';
	echo <<<'CSS'
/* Opalina: header + footer theo mùa cho 2 trang landing
   - Quà Noel & Năm mới: page-id 2964 (xanh thông, đỏ, vàng kim)
   - Quà Tết 2027:       page-id 2969 (đỏ son, vàng kim)
   Chỉ áp cho 2 page-id này. Trang chủ và trang khác không đổi. */

body.page-id-2964{--opls-bg1:#0f3326;--opls-bg2:#1d5a44;--opls-deep:#0b281e;--opls-line:rgba(246,207,98,.45);--opls-text:#fff4dc;--opls-muted:rgba(255,244,220,.74);--opls-gold:#f6cf62;--opls-gold2:#c9a24a;--opls-hot:#e3262f}
body.page-id-2969{--opls-bg1:#5a070d;--opls-bg2:#8e0c14;--opls-deep:#45050a;--opls-line:rgba(255,215,122,.45);--opls-text:#fff1d2;--opls-muted:rgba(255,236,200,.74);--opls-gold:#ffd77a;--opls-gold2:#e8b84f;--opls-hot:#ffd77a}

/* ---------- HEADER ---------- */
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .whb-row{background:linear-gradient(90deg,var(--opls-bg1),var(--opls-bg2) 50%,var(--opls-bg1))!important;border-color:transparent!important}
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .whb-header-bottom{border-top:1px solid var(--opls-line)!important;box-shadow:inset 0 -1px 0 var(--opls-line)}
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li>a,
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li>a .nav-link-text{color:var(--opls-text)!important}
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li:hover>a,
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li:hover>a .nav-link-text,
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li.current-menu-item>a,
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li.current-menu-item>a .nav-link-text{color:var(--opls-gold)!important}
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li>a .nav-link-text:after{background-color:var(--opls-gold)!important}
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-nav-main>li>a:after{color:var(--opls-muted)!important;background:none!important}
/* logo chữ đồng -> vàng sáng trên nền tối */
/* Logo: chữ vàng sáng + viền sáng nhẹ để không chìm vào nền tối; giữ hiệu ứng mũ Noel / hoa Tết nổi rõ */
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .site-logo{background:radial-gradient(closest-side,rgba(255,244,220,.16),rgba(255,244,220,0));border-radius:50%}
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-logo img{filter:brightness(2.05) saturate(1.3) drop-shadow(0 0 1px rgba(255,244,220,.55)) drop-shadow(0 1px 6px rgba(0,0,0,.35))}
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-logo::before,
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-logo::after{filter:drop-shadow(0 0 3px rgba(255,244,220,.7)) drop-shadow(0 1px 2px rgba(0,0,0,.35))}
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-tools-element>a,
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-tools-element .wd-tools-icon,
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-tools-element .wd-tools-text,
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-tools-element .wd-cart-subtotal,
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-tools-element .amount{color:var(--opls-text)!important}
:is(body.page-id-2964,body.page-id-2969) :is(.whb-header,.whb-clone) .wd-tools-element>a:hover .wd-tools-icon{color:var(--opls-gold)!important}

/* ---------- FOOTER ---------- */
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer{background:radial-gradient(900px 400px at 85% 0,rgba(246,207,98,.10),transparent 60%),linear-gradient(180deg,var(--opls-deep),var(--opls-bg1))!important;border-top:2px solid var(--opls-line);color:var(--opls-muted)}
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer :is(h1,h2,h3,h4,h5,h6,.title,.wd-toggle .wd-toggle-title,.elementor-heading-title){color:var(--opls-gold)!important}
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer :is(p,li,span,div.wd-text-block,.wd-text-block *,label){color:var(--opls-muted)}
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer a:not(.wd-social-icon):not(.ff-btn){color:var(--opls-text)!important}
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer a:not(.wd-social-icon):not(.ff-btn):hover{color:var(--opls-gold)!important}
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer .wd-image img,
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer .elementor-widget-wd_image_or_svg img{filter:brightness(2.05) saturate(1.3) drop-shadow(0 0 1px rgba(255,244,220,.55)) drop-shadow(0 1px 6px rgba(0,0,0,.35))}
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer a[href="https://opalina.vn/"]::before{filter:drop-shadow(0 0 3px rgba(255,244,220,.7)) drop-shadow(0 1px 2px rgba(0,0,0,.35))!important}
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer :is(hr,.elementor-divider-separator){border-color:var(--opls-line)!important}
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer [class*=elementor-element]{border-color:var(--opls-line)}
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer input:not([type=submit]){background:rgba(255,255,255,.08)!important;border-color:var(--opls-line)!important;color:var(--opls-text)!important}
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer input::placeholder{color:var(--opls-muted)!important}
:is(body.page-id-2964,body.page-id-2969) footer.wd-footer .ff-btn-submit{background:linear-gradient(135deg,#f3dd9e,var(--opls-gold2) 55%,#a3802f)!important;color:#2a1a08!important;border:0!important}

/* ---------- THANH CÔNG CỤ DƯỚI CÙNG (mobile) ---------- */
:is(body.page-id-2964,body.page-id-2969) .wd-toolbar{background:linear-gradient(90deg,var(--opls-bg1),var(--opls-bg2) 50%,var(--opls-bg1))!important;border-top:1px solid var(--opls-line);box-shadow:0 -4px 14px rgba(0,0,0,.18)!important}
:is(body.page-id-2964,body.page-id-2969) .wd-toolbar :is(a,.wd-toolbar-label,.wd-tools-icon){color:var(--opls-text)!important}
CSS;
	echo '</style>';
}, 99);
