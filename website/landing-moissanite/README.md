# Landing page Moissanite (Noel 2026 / Năm mới 2027)

- Trang WordPress: page `3147`, slug `/qua-moissanite/`. Nội dung trang chỉ là shortcode `[opl_moissanite_landing]`.
- Shortcode do Code Snippets **#20** tạo. Sửa `landing-moissanite.html`, chạy `./build-snippet.sh`, rồi dán `snippet-landing-moissanite.php` vào snippet #20 (hoặc POST REST `/wp-json/code-snippets/v1/snippets/20` với `code`). Không dán HTML thẳng vào trang: WordPress sẽ chèn `<p>` và đổi `&&` làm hỏng JavaScript.
- Giá, giá gốc, tồn kho lấy từ WooCommerce Store API khi tải trang; giá trong mã chỉ là dự phòng.
- Nút "Mua ngay" POST `add-to-cart=<mã biến thể>` lên `/checkout/`.
- Đánh giá lấy từ đánh giá thật của 4 sản phẩm (từ 4 sao). Không thêm đánh giá tự viết.
- Đường dẫn cho quảng cáo: `/qua-moissanite/#bong-tai` hoặc `#mat-day` (cuộn đến nhóm), `#bong-tai-trang`, `#bong-tai-xanh`, `#mat-day-trang`, `#mat-day-xanh` (cuộn và làm nổi thẻ sản phẩm).
- Sau khi sửa: xóa cache LiteSpeed cho page 3147.
- Ảnh hộp quà: media `3148`, `3149` (trong `img/`).
