# Nhật ký thay đổi

Mọi thay đổi trên Google Ads, Merchant Center, GA4 và website đều ghi ở đây. Giờ là giờ Việt Nam (UTC+7). Mục mới nhất nằm ở cuối.

Mỗi dòng ghi: làm gì, ai duyệt, kiểm tra ra sao.

## 18/12/2026

**Nghiên cứu (không thay đổi gì)**
- Đọc kế hoạch tổng ở plan.opalina.vn, sản phẩm qua WooCommerce, số liệu Shopee Sync > Quảng cáo > Đề xuất, tài khoản Google Ads, Merchant Center, Site Kit.
- Phát hiện: PMax cũ đang bật 500.000đ/ngày; chuyển đổi Mua hàng chưa từng ghi đơn; Site Kit gắn sai thẻ Ads; GA4 chưa liên kết Ads; Merchant Center chưa có chính sách đổi trả.
- Viết đề xuất. Anh Thai chọn: 1 PMax 500.000đ/ngày, tạm dừng PMax cũ.

**Yêu cầu bổ sung của anh Thai**
- Chạy đến 31/12/2026 (đề xuất ban đầu là 28/12).
- Thêm thông điệp "Nội thành TP.HCM giao hỏa tốc trong 4 giờ" và "Free ship nội thành".

**Khoảng 17:36: xuất bản PMax mới** (anh Thai duyệt "Bật tất cả")
- `OPL_PMax_Moissanite_Noel26-NamMoi27`, 500.000đ/ngày, Tối đa hóa giá trị chuyển đổi, 18/12 đến 31/12, tiếng Việt, tắt mở rộng URL, có hậu tố UTM.
- Nhóm "Bong tai nu Moissanite": `gla_2719` đến `gla_2726`, 13 tiêu đề, 1 tiêu đề dài, 5 mô tả, 4 ảnh, logo, 6 chủ đề tìm kiếm.
- Kiểm tra: chiến dịch ở trạng thái Eligible (Learning).

**17:37: tạm dừng PMax cũ** `Opalina-2026-08-11 10:58:18` (anh Thai duyệt). Kiểm tra: trạng thái Paused.

**Đổi khu vực** (anh Thai yêu cầu: tập trung TP.HCM và Hà Nội)
- Từ "Việt Nam" sang "Ho Chi Minh City" và "Hanoi", tùy chọn Presence.
- Kiểm tra: phần cài đặt hiện "2 locations".

**Thêm tín hiệu đối tượng** (anh Thai yêu cầu: nhắm nhu cầu theo ngành trang sức, "người thích trang sức cũng là target")
- Tạo tín hiệu "Opalina - Trang suc va qua tang Noel": Jewelry (Affinity), Jewelry & Watches, Gifts & Occasions, Christmas Shopping (In-market), mọi nhân khẩu học.
- Gắn vào nhóm bông tai.

**Thêm nhóm "Mat day Moissanite"** (anh Thai duyệt)
- Listing group `gla_2357`, `2359`, `2360`, `2362`, `2730` đến `2733`; 13 tiêu đề, 1 tiêu đề dài, 5 mô tả, 7 ảnh, 6 chủ đề tìm kiếm, cùng tín hiệu đối tượng.
- Một số ảnh `OPL-PP-...-1200x1200` bị Google từ chối, đã thay ảnh khác.

**Sửa thẻ Ads trong Site Kit** (anh Thai duyệt)
- Module Ads của Site Kit: `AW-7686012840` → `AW-828659332`, sửa qua REST API của Site Kit (trả về 200).
- Kiểm tra: mã nguồn trang sản phẩm chỉ còn `GT-...`, `AW-828659332`, `GTM-W3XXDRV3`.

**Liên kết GA4 với Google Ads** (anh Thai duyệt)
- Tools > Data manager > Google Analytics (GA4) > property opalina.vn `542856344`. Bật nhập chỉ số và nhập đối tượng.
- Kiểm tra: Google báo "Your Google Analytics property is linked successfully", trạng thái Linked.

**18:40: kiểm tra lại**
- Cả 2 nhóm tài sản đã ở trạng thái Eligible (Google duyệt xong). Độ mạnh quảng cáo: Poor ở cả 2 nhóm.
- Ở dạng Summary, cả 2 nhóm có "Audience signal: Interests and detailed demographics".
- Chưa có lượt hiển thị (chiến dịch vừa bắt đầu học).

**Tạo repo này** để agent khác tiếp quản được.

**~19:30: Landing page Moissanite và tối ưu trang sản phẩm** (anh Thai yêu cầu làm theo khuyến nghị B của Google Advisor)
- Khảo sát: 4 trang sản phẩm đã có sẵn dải niềm tin (chính hãng, kiểm định GRA theo yêu cầu, bảo hành 12 tháng, freeship toàn quốc, đổi trả 7 ngày) và nút mua ghim trên di động của Woodmart. Chỉ có 1 đánh giá thật (mặt dây trắng); không thêm đánh giá giả.
- Tạo trang **nháp** "Quà Moissanite Noel & Năm mới 2027", page `3147`, slug `/qua-moissanite/`. Nội dung là shortcode `[opl_moissanite_landing]` từ Code Snippets **#20** (mã nguồn `website/landing-moissanite/`). Giá và tồn kho lấy trực tiếp từ WooCommerce; nút "Mua ngay" thêm đúng biến thể vào giỏ và mở thẳng trang thanh toán.
- Tải lên 2 ảnh hộp quà anh Thai gửi: media `3148`, `3149`.
- Code Snippets **#21**: dòng "Nội thành TP.HCM: giao hỏa tốc trong 4 giờ, miễn phí ship" ngay dưới nút Mua, chỉ trên sản phẩm 1545–1548. Đã xóa cache LiteSpeed cho 4 sản phẩm.
- Kiểm tra: trang nháp hiển thị đúng trên máy tính và di động (390px); thử "Mua ngay" bằng phiên khách mới (không đụng giỏ hàng của anh): vào trang thanh toán với "Combo (Mặt 5 li + Dây)" 581.000đ, miễn phí vận chuyển. 4 trang sản phẩm khi chưa đăng nhập đã có dòng hỏa tốc; trang chủ không đổi.
- Chưa làm: công khai trang và đổi Final URL trong Google Ads (chờ anh Thai duyệt).

**~21:30: Landing page công khai và nâng cấp theo góp ý của anh Thai**
- Anh Thai xác nhận: thẻ GRA kèm sẵn với Moissanite (đá quý khác thì theo yêu cầu); hỏa tốc 4 giờ cho đơn đặt trước 19h nội thành TP.HCM; đơn thường giữ như cũ.
- Mô tả 4 sản phẩm 1545–1548: sửa 3 câu GRA thành "kèm sẵn" và câu giao hàng thành "hỏa tốc 4 giờ cho đơn trước 19h; đơn thường nội thành 1–2 ngày, tỉnh 2–4 ngày". Bản gốc lưu ở meta `opl_desc_backup_20261218` của từng sản phẩm.
- Snippet #21: dòng hỏa tốc ghi "đặt trước 19h", nút "Đặt qua Telegram"; ô "Kiểm định theo yêu cầu" ở dải niềm tin đổi thành "Kèm thẻ GRA" (chỉ 4 sản phẩm này).
- Landing (snippet #20): video thật trong phần đầu và trong từng thẻ sản phẩm, khối 4 clip dọc (clip nén 540x960, tắt tiếng, media `3152`–`3159`), trang trí Noel (quả châu, nút ánh kim), trợ lý phong thủy theo năm sinh (Can Chi, Ngũ hành nạp âm, gợi ý sắc đá theo mô tả sản phẩm: trắng hợp Kim/Thủy, xanh lá hợp Mộc/Hỏa), nút đặt qua bot Telegram `@opalinasell_bot` (đầu trang, từng thẻ sản phẩm có sao chép mẫu đã chọn, thanh di động, cuối trang), nút mở Trợ lý AI của site.
- 21:15: **công khai** `/qua-moissanite/` (anh Thai chọn "Công khai + đổi Final URL"). Luồng Google Ads đổi Final URL lúc 21:20: bông tai → `#bong-tai`, mặt dây → `#mat-day`. Không đổi slug và 2 anchor này nếu chưa báo.
- Kiểm tra: trang trả 200 khi chưa đăng nhập, kể cả có UTM và gclid; năm 1988, 1990, 1995 ra đúng Đại Lâm Mộc, Lộ Bàng Thổ, Sơn Đầu Hỏa; video tự chạy khi cuộn tới. Đã xóa cache LiteSpeed cho 3147 và 1545–1548.
- Lưu ý: tham số `?m=` trên URL là tham số lưu trữ của WordPress, sẽ ra 404. Đừng dùng nó khi gắn tham số quảng cáo.

**21:52–22:20: landing `/qua-moissanite/` theo yêu cầu anh Thai** (anh yêu cầu trong luồng landing)
- Header và footer dùng chung giao diện Noel: thêm page 3147 vào snippet #19 (header/footer theo mùa) ngay trên site. Mã nguồn snippet #19 nằm ở nhánh của luồng header, cần thêm `3147` ở đó cho khớp.
- Dải "Trợ lý AI phong thủy Opalina · Tư vấn miễn phí" như trang Noel; nút đỏ "Tư vấn AI miễn phí" ở hero, nút nổi (máy tính, hiện sau khi cuộn qua hero) và trên thanh mua di động. Bấm mở popup Trợ lý AI Opalina của site.
- Phong thủy rút gọn: chỉ nhập năm sinh dương lịch, kết quả hiện ngay dưới ô, không popup.
- SEO/GEO: title, mô tả, ảnh chia sẻ riêng (media 3165), bảng giá tĩnh "Tóm tắt nhanh", schema Breadcrumb/ItemList/FAQ/Video, bỏ NewsArticle. Chi tiết ở `website/landing-moissanite/README.md`. Slug và anchor `#bong-tai`, `#mat-day` giữ nguyên.
- Kiểm tra: trang 200 khi chưa đăng nhập, schema đọc được (1 khối JSON-LD), og:image mới, nhập 1990 ra Canh Ngọ Lộ Bàng Thổ, nút AI mở popup, xem máy tính và di động 390px. Đã xóa cache LiteSpeed page 3147.

**22:30: landing `/qua-moissanite/` chỉnh theo góp ý anh Thai**
- Nút "Tư vấn miễn phí" (dải trên cùng) mở bot AI Agent Dify ("Trợ lý AI Opalina" trong dock của site), không mở trợ lý của plugin nữa.
- Khôi phục vòng ngũ hành bản trước (vòng lớn có tên 5 hành, kết quả có thanh % và gợi ý mẫu), chỉ thay ô nhập năm sinh bằng ô gọn kiểu viên thuốc. Trên di động, bấm Xem ngay tự cuộn tới kết quả.
- Hero: bỏ nút "Tư vấn AI miễn phí", thay bằng nút "Chọn đá hợp mệnh theo năm sinh" (cuộn tới ô nhập); bỏ dòng link trùng. Bỏ nút AI nổi góc trái; thanh mua di động trả lại nút Zalo. Chỉ còn 1 nút AI ở dải trên cùng.
- Kiểm tra: nút mở đúng khung Dify; nhập 1995 ra Ất Hợi Sơn Đầu Hỏa; xem máy tính và di động 390px. Đã xóa cache page 3147.

**23:15: landing, khối tra phong thủy** (anh Thai yêu cầu)
- Sau khi tra mệnh: nút Telegram đổi thành "Đặt mua qua Telegram" (sao chép mẫu hợp mệnh đang chọn để dán vào bot đặt hàng), không còn "Hỏi thêm qua Telegram".
- Thêm nút "Hỏi thêm trợ lý phong thủy AI": mở khung chat "Trợ lý phong thủy Opalina" ngay trên trang, cùng bot Dify và cách gửi thông tin như trang Quà Noel (mệnh, nạp âm, năm Can Chi, màu hợp và nên tránh, 4 mẫu kèm giá và link, lịch giao hàng). Có câu hỏi gợi ý, trả lời chạy chữ, link chỉ cho phép opalina.vn, Telegram, Zalo. Trên điện thoại khung chat mở từ dưới lên.
- Kiểm tra: năm 1992 ra Nhâm Thân Kiếm Phong Kim; hỏi thử 1 câu, bot trả lời đúng mệnh và gợi ý đúng 4 mẫu với link sản phẩm. Đã xóa cache page 3147.

## 19/12/2026

**~09:40: gắn mã đo click chat** (anh Thai duyệt thẻ "Gắn mã đo click chat, để phụ"; mã do luồng Google Ads viết, `website/tracking/snippet-click-chat-conversion.php` trên main, commit 7e7dc36)
- Tạo Code Snippets **#22** "OPL - Đo click chat (Messenger, Zalo, Telegram, Gọi)", chỉ chạy front-end, toàn site, đã kích hoạt. Xóa toàn bộ cache LiteSpeed.
- Kiểm tra: trang chủ, `/qua-moissanite/`, `/qua-noel-nam-moi/` khi chưa đăng nhập đều có mã; bấm thử link gọi điện, Zalo, Telegram trên landing đều gửi conversion `AW-828659332/es0eCLCfmnkQhK2RiwM` (thử bằng gtag giả, chặn mở link).
- Tắt snippet #22 là gỡ hoàn toàn.

## 19/12/2026 ~12:30 landing Moissanite: chọn ngày sinh, đánh giá Shopee, bảng giá

Anh Thai yêu cầu (19/12 11:22). Snippet #20 (`website/landing-moissanite/`), xóa cache trang 3147.
- Nút "Tư vấn miễn phí" trên cùng giờ chạy xuống mục "Phong thủy · Khoa học · AI" và làm sáng khung chọn năm (không mở chat nữa).
- Ô nhập năm đổi thành 3 danh sách Ngày / Tháng / Năm (1935 đến 2015) như trang Quà Noel. Chỉ bắt buộc năm. Có ngày tháng thì đổi sang năm âm lịch theo ngày Tết (giờ Việt Nam), ví dụ 20/01/1990 ra Kỷ Tỵ 1989, Đại Lâm Mộc. Ngày sinh gửi kèm sang khung chat Dify.
- Mục "Khách hàng nói gì": bỏ lưới cũ, thay bằng 2 hàng cuộn ngang tự chạy ngược chiều (dừng khi rê chuột, chạm, vuốt; tắt tự chạy khi máy bật giảm chuyển động). Hàng 1: 6 thẻ từ 6 ảnh chụp đánh giá 5 sao ở Shopee Mall @opalina.vn. Hàng 2: 3 cảm nhận khách ở trang chủ (Bảo Phương, khanhine_, annguyen1007) và đánh giá thật trên website. Bấm thẻ mở khung xem ảnh: đóng, qua lại, phím mũi tên, vuốt, chạm để phóng to trên di động.
- 6 ảnh đánh giá đã che tên khách (3 ký tự đầu + 2 cuối), che mã đơn, làm mờ ảnh đại diện, cắt bỏ phần phản hồi của shop (có họ tên khách). Media 3168 đến 3173. Ảnh gốc chưa che không đưa lên repo.
- Bảng giá: nền và viền nổi bật hơn, nút "Chọn mua" từng dòng chạy tới đúng thẻ sản phẩm, hàng nút "Mua ngay" (lên Bộ sưu tập), Telegram @opalinasell_bot, Zalo 0935.23.1818, Gọi 07 8484 8888. Dòng "Đặt hàng" có liên kết.
- Đoạn "Tóm tắt nhanh" rộng ra, còn 2 dòng trên desktop. Di động: chữ nội dung tăng 1 đến 2px.
- Sự kiện GA4 mới: `review_gallery_open`, `price_table_buy`.
- Kiểm tra: desktop 1440px và di động 390px; 20/01/1990 ra Mộc; mở gallery 1/6, qua 2/6, đóng bằng Esc; slug và neo `#bong-tai`, `#mat-day` giữ nguyên.
