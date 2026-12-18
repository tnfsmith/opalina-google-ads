# Landing page Moissanite (Noel 2026 / Năm mới 2027)

- Trang WordPress: page `3147`, slug `/qua-moissanite/`. Nội dung trang chỉ là shortcode `[opl_moissanite_landing]`.
- Shortcode do Code Snippets **#20** tạo. Sửa `landing-moissanite.html`, chạy `./build-snippet.sh`, rồi dán `snippet-landing-moissanite.php` vào snippet #20 (hoặc POST REST `/wp-json/code-snippets/v1/snippets/20` với `code`). Không dán HTML thẳng vào trang: WordPress sẽ chèn `<p>` và đổi `&&` làm hỏng JavaScript.
- Giá, giá gốc, tồn kho lấy từ WooCommerce Store API khi tải trang; giá trong mã chỉ là dự phòng.
- Nút "Mua ngay" POST `add-to-cart=<mã biến thể>` lên `/checkout/`.
- Đánh giá lấy từ đánh giá thật của 4 sản phẩm (từ 4 sao). Không thêm đánh giá tự viết.
- Đường dẫn cho quảng cáo: `/qua-moissanite/#bong-tai` hoặc `#mat-day` (cuộn đến nhóm), `#bong-tai-trang`, `#bong-tai-xanh`, `#mat-day-trang`, `#mat-day-xanh` (cuộn và làm nổi thẻ sản phẩm).
- Sau khi sửa: xóa cache LiteSpeed cho page 3147.
- Ảnh hộp quà: media `3148`, `3149` (trong `img/`).

## SEO và GEO (18/12/2026, anh Thai yêu cầu)

- Rank Math (meta của page 3147, sửa trong wp-admin hoặc REST `wp/v2/pages/3147` `meta`): title "Bông tai, dây chuyền Moissanite bạc S925 – Quà Noel | Opalina", mô tả 141 ký tự (có "từ 308k": đổi khi giá thấp nhất thay đổi), từ khóa chính `bông tai moissanite, dây chuyền moissanite, quà noel moissanite, moissanite bạc s925`, tiêu đề và mô tả chia sẻ Facebook/Zalo.
- Ảnh chia sẻ 1200x630: media `3165` (`img/opl-og-qua-moissanite-1200x630.jpg`, tạo bằng `img/make-og.py`). REST không ghi được `rank_math_facebook_image_id`, nên `seo-geo.php` đặt og:image và twitter:image bằng filter.
- `seo-geo.php` (ghép chung vào snippet #20):
  - Bảng giá "Tóm tắt nhanh" (`#thong-tin`): PHP điền tên mẫu, phân loại, khoảng giá từ WooCommerce lúc tạo trang, để Google và công cụ AI không chạy JavaScript vẫn đọc được. JS cập nhật lại theo Store API.
  - Schema: bỏ NewsArticle và Person mặc định; thêm BreadcrumbList, ItemList 4 sản phẩm (chỉ link, không gắn Product để đúng hướng dẫn Google), FAQPage lấy đúng 6 câu hỏi đang hiện trên trang, 4 VideoObject, ảnh chia sẻ. Rank Math Pro tự gộp FAQPage vào WebPage, nên WebPage hiện type FAQPage: vẫn hợp lệ.
  - og:type = website.
- robots.txt của site đã cho GPTBot, ClaudeBot, PerplexityBot, Google-Extended đọc (`ai-input yes`). Trang có trong `page-sitemap.xml`.
- `/llms.txt` là file tĩnh trên hosting (không sửa được qua WordPress). Cần anh tự thêm vào mục `## Sản phẩm` dòng:
  `- [Quà Moissanite Noel và Năm mới 2027](https://opalina.vn/qua-moissanite/): Bông tai nụ và mặt dây chuyền Moissanite 4–5 li bạc S925 xi bạch kim, kèm thẻ GRA, bảng giá, giao hỏa tốc 4 giờ nội thành TP.HCM cho đơn trước 19h.`
