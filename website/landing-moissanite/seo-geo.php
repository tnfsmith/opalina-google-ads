
/* ===== SEO + GEO cho trang 3147 (/qua-moissanite/) =====
 * Title, mô tả, ảnh chia sẻ đặt trong Rank Math (meta của trang). Phần dưới đây:
 * 1) Bảng giá tĩnh do PHP điền: công cụ AI và bot không chạy JS vẫn đọc được tên mẫu, giá, link.
 * 2) Schema JSON-LD: CollectionPage + Breadcrumb + ItemList 4 sản phẩm + FAQPage (lấy đúng từ FAQ trên trang) + VideoObject.
 *    Bỏ NewsArticle/Person mặc định của Rank Math vì landing không phải bài báo.
 */
function opl_msn_items() {
	return array(
		array( 1546, 'Bông tai nụ Moissanite trắng', '1 chiếc hoặc 1 đôi · 4 li, 5 li', 'bong-tai-moissanite-trang' ),
		array( 1545, 'Bông tai nụ Moissanite xanh lá', '1 chiếc hoặc 1 đôi · 4 li, 5 li', 'bong-tai-moissanite-xanh-la' ),
		array( 1548, 'Mặt dây chuyền Moissanite trắng', 'Mặt riêng hoặc combo kèm dây · 4 li, 5 li', 'mat-day-moissanite-trang' ),
		array( 1547, 'Mặt dây chuyền Moissanite xanh lá', 'Mặt riêng hoặc combo kèm dây · 4 li, 5 li', 'mat-day-moissanite-xanh-la' ),
	);
}

function opl_msn_vnd( $n ) {
	return number_format( (float) $n, 0, ',', '.' ) . '₫';
}

function opl_msn_price_rows() {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return '';
	}
	$rows    = '';
	$anchors = array( 1546 => 'bong-tai-trang', 1545 => 'bong-tai-xanh', 1548 => 'mat-day-trang', 1547 => 'mat-day-xanh' );
	foreach ( opl_msn_items() as $it ) {
		$p = wc_get_product( $it[0] );
		if ( ! $p ) {
			continue;
		}
		if ( $p->is_type( 'variable' ) ) {
			$lo = $p->get_variation_price( 'min', true );
			$hi = $p->get_variation_price( 'max', true );
		} else {
			$lo = $hi = $p->get_price();
		}
		$price = ( $lo === $hi ) ? opl_msn_vnd( $lo ) : opl_msn_vnd( $lo ) . ' – ' . opl_msn_vnd( $hi );
		$rows .= '<tr><th scope="row"><a href="' . esc_url( get_permalink( $it[0] ) ) . '">' . esc_html( $it[1] ) . '</a><small>' . esc_html( $it[2] ) . '</small></th>'
			. '<td class="opt">' . esc_html( $it[2] ) . '</td><td><b data-pt="' . (int) $it[0] . '">' . esc_html( $price ) . '</b>'
			. ( isset( $anchors[ $it[0] ] ) ? '<a class="qi-buy" href="#' . $anchors[ $it[0] ] . '">Chọn mua</a>' : '' ) . '</td></tr>';
	}
	return $rows;
}

add_filter( 'rank_math/opengraph/type', function ( $type ) {
	return is_page( 3147 ) ? 'website' : $type;
} );

// Ảnh chia sẻ 1200x630 riêng cho landing (media 3165). REST không ghi được image_id của Rank Math nên đặt bằng filter.
define( 'OPL_MSN_OG', '/wp-content/uploads/2026/12/opl-og-qua-moissanite-1200x630-1.jpg' );
foreach ( array( 'rank_math/opengraph/facebook/image', 'rank_math/opengraph/twitter/image' ) as $opl_f ) {
	add_filter( $opl_f, function ( $img ) {
		return is_page( 3147 ) ? home_url( OPL_MSN_OG ) : $img;
	} );
}

add_filter( 'rank_math/json_ld', function ( $data, $jsonld ) {
	if ( ! is_page( 3147 ) ) {
		return $data;
	}
	$url  = get_permalink( 3147 );
	$home = home_url( '/' );
	$name = 'Quà Moissanite Noel và Năm mới 2027: bông tai, mặt dây chuyền bạc S925';
	$desc = 'Bông tai nụ và mặt dây chuyền Moissanite 4 li, 5 li trên bạc S925 xi bạch kim, kèm thẻ kiểm định GRA, hộp quà sẵn. Nội thành TP.HCM đặt trước 19h giao hỏa tốc 4 giờ, miễn phí ship.';

	// Landing không phải bài báo: bỏ NewsArticle/Article và Person tác giả.
	foreach ( $data as $k => $v ) {
		$t = isset( $v['@type'] ) ? (array) $v['@type'] : array();
		if ( array_intersect( $t, array( 'NewsArticle', 'Article', 'BlogPosting', 'Person' ) ) ) {
			unset( $data[ $k ] );
		}
	}
	$links = array();
	$list  = array();
	$pos   = 0;
	foreach ( opl_msn_items() as $it ) {
		$p = function_exists( 'wc_get_product' ) ? wc_get_product( $it[0] ) : null;
		if ( ! $p ) {
			continue;
		}
		$pos++;
		$links[] = get_permalink( $it[0] );
		$li      = array(
			'@type'    => 'ListItem',
			'position' => $pos,
			'url'      => get_permalink( $it[0] ),
			'name'     => $it[1],
		);
		$img = wp_get_attachment_image_url( $p->get_image_id(), 'large' );
		if ( $img ) {
			$li['image'] = $img;
		}
		$list[] = $li;
	}
	foreach ( $data as $k => $v ) {
		if ( isset( $v['@type'] ) && in_array( 'WebPage', (array) $v['@type'], true ) ) {
			$data[ $k ]['@type']           = array( 'WebPage', 'CollectionPage' );
			$data[ $k ]['name']            = $name;
			$data[ $k ]['description']     = $desc;
			$data[ $k ]['breadcrumb']      = array( '@id' => $url . '#breadcrumb' );
			$data[ $k ]['primaryImageOfPage'] = array( '@id' => $url . '#ogimage' );
			$data[ $k ]['image']           = array( '@id' => $url . '#ogimage' );
			$data[ $k ]['mainEntity']      = array( '@id' => $url . '#products' );
			$data[ $k ]['significantLink'] = $links;
			$data[ $k ]['about']           = array(
				array( '@type' => 'Thing', 'name' => 'Moissanite', 'sameAs' => 'https://en.wikipedia.org/wiki/Moissanite' ),
				array( '@type' => 'Thing', 'name' => 'Trang sức bạc S925' ),
			);
		}
	}
	$data['oplImage'] = array(
		'@type'      => 'ImageObject',
		'@id'        => $url . '#ogimage',
		'url'        => home_url( OPL_MSN_OG ),
		'width'      => 1200,
		'height'     => 630,
		'caption'    => 'Quà Moissanite Noel và Năm mới 2027: bông tai, dây chuyền bạc S925 Opalina, kèm thẻ GRA',
		'inLanguage' => 'vi',
	);
	$data['oplBreadcrumb'] = array(
		'@type'           => 'BreadcrumbList',
		'@id'             => $url . '#breadcrumb',
		'itemListElement' => array(
			array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Trang chủ', 'item' => $home ),
			array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Quà Moissanite Noel và Năm mới 2027', 'item' => $url ),
		),
	);
	$data['oplItemList'] = array(
		'@type'           => 'ItemList',
		'@id'             => $url . '#products',
		'name'            => 'Bông tai và mặt dây chuyền Moissanite bạc S925 Opalina',
		'numberOfItems'   => count( $list ),
		'itemListElement' => $list,
	);

	// FAQPage: lấy đúng câu hỏi, câu trả lời đang hiện trên trang.
	if ( preg_match_all( '#<details[^>]*>\s*<summary>(.*?)</summary>\s*<div class="a">(.*?)</div>\s*</details>#s', opl_msn_landing_html(), $m, PREG_SET_ORDER ) ) {
		$qa = array();
		foreach ( $m as $row ) {
			$q    = trim( html_entity_decode( wp_strip_all_tags( $row[1] ), ENT_QUOTES, 'UTF-8' ) );
			$a    = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( str_replace( '<br>', ' ', $row[2] ) ), ENT_QUOTES, 'UTF-8' ) ) );
			$qa[] = array(
				'@type'          => 'Question',
				'name'           => $q,
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ),
			);
		}
		$data['oplFaq'] = array( '@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => $qa );
	}

	// Video Opalina tự quay trên sản phẩm thật.
	foreach ( opl_msn_items() as $i => $it ) {
		$base = home_url( '/wp-content/uploads/2026/12/opl-' . $it[3] );
		$data[ 'oplVideo' . $i ] = array(
			'@type'        => 'VideoObject',
			'@id'          => $url . '#video-' . $it[3],
			'name'         => 'Video ' . $it[1] . ' bạc S925 Opalina',
			'description'  => 'Clip Opalina tự quay trên sản phẩm thật: ' . $it[1] . ' bạc S925 xi bạch kim, kèm thẻ GRA.',
			'thumbnailUrl' => $base . '-poster.jpg',
			'contentUrl'   => $base . '-web.mp4',
			'uploadDate'   => '2026-12-18T19:00:00+07:00',
			'inLanguage'   => 'vi',
		);
	}
	return $data;
}, 99, 2 );
