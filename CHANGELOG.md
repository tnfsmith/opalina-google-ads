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

**18:45: header và footer theo mùa cho 2 trang landing** (anh Thai yêu cầu: đồng bộ header/footer với body trang Noel và Tết, không ảnh hưởng trang chủ, logo không được chìm vào nền)
- Trang [Quà Noel & Năm mới](https://opalina.vn/qua-noel-nam-moi/) (page 2964): header và footer nền xanh thông, chữ kem, điểm nhấn vàng kim.
- Trang [Quà Tết 2027](https://opalina.vn/qua-tet-2027/) (page 2969): header và footer nền đỏ son, chữ kem, điểm nhấn vàng kim.
- Logo ở header và footer: chữ đổi sang vàng sáng, thêm viền sáng nhẹ và quầng sáng; mũ Noel / hoa mai Tết có bóng sáng để nổi trên nền tối. Header dính khi cuộn và thanh công cụ dưới cùng trên điện thoại cũng đổi theo.
- Cách làm: thêm snippet mới #19 trong Code Snippets "Header + footer theo mùa cho trang Quà Noel (2964) và Quà Tết (2969)", chỉ in CSS khi `is_page(2964, 2969)`. Không sửa theme, header builder, footer, hay snippet cũ nào (#14 đến #18 giữ nguyên). Mã nguồn: [website/](website/).
- Hoàn tác: tắt snippet #19 trong Snippets, rồi xóa cache LiteSpeed 2 trang (Toolbox > Purge > Post ID 2964, 2969).
- Kiểm tra: đã xóa cache LiteSpeed theo Post ID 2964, 2969. Khách chưa đăng nhập tải 2 trang thấy CSS mới; trang chủ không có CSS này, header trang chủ vẫn nền kem như cũ. Đã xem thử desktop và mobile (390px).

**19:05: logo chân trang, hoa mai đào, nút nhạc nền** (anh Thai yêu cầu)
- Logo chân trang ở cả 2 trang nhỏ lại 20% (300px còn 240px); nón Noel ở chân trang Noel thu nhỏ theo.
- Chân trang Tết: thêm hoa mai (chữ O) và hoa đào (chữ A), dùng đúng hình đang chạy ở header (snippet #18), không có pháo hoa.
- Nút bật/tắt nhạc ngay cạnh logo header (cả header dính khi cuộn):
  - Trang Noel: nút chuông, bật lên thì chuông lắc và lấp lánh. Nhạc Jingle Bells không lời, tiếng chuông + lục lạc + bass nhẹ, nhịp vui.
  - Trang Tết: nút lồng đèn, bật lên thì đèn đung đưa. Giai điệu ngũ cung tự soạn (tiếng đàn gảy, trống nhẹ) + tiếng pháo hoa xa mỗi 7 đến 13 giây.
  - Nhạc tạo bằng Web Audio ngay trên trình duyệt, không tải file, không lời. Jingle Bells (1857) là giai điệu phạm vi công cộng; nhạc Tết tự soạn nên không vướng bản quyền.
  - Mặc định tắt, khách bấm mới phát (trình duyệt cũng chặn tự phát). Tự tắt khi khách chuyển tab. Âm lượng đo offline: khoảng -30 dBFS RMS, đỉnh khoảng -11 dBFS, tức nhạc nền nhỏ.
- Cách làm: cập nhật snippet #19 (thêm phần `wp_footer` in script). Bản cũ của snippet nằm ở commit trước trong repo.
- Kiểm tra: xóa cache LiteSpeed Post ID 2964, 2969. Khách chưa đăng nhập tải 2 trang thấy cả CSS và script mới; trang chủ không có. Đã bấm thử bật/tắt trên cả 2 trang, xem desktop và mobile 390px.

**19:20: đổi nhạc trang Tết sang âm hưởng truyền thống Việt Nam** (anh Thai yêu cầu: tone như "Xuân đã về", "Tết đến rồi", vui tươi hơn)
- Giai điệu ngũ cung mới, tự soạn, khoảng 50 giây rồi lặp. Không chép giai điệu 2 bài anh nêu vì có thể còn bản quyền.
- Nhạc cụ mô phỏng: sáo trúc dẫn giai điệu (luyến vào nốt, rung hơi ở nốt dài), đàn tranh rải hợp âm theo nửa phách và vuốt dây đầu mỗi câu, đàn tranh đánh đôi giai điệu ở đoạn điệp khúc, trống, phách, chũm chọe nhẹ. Tiếng pháo hoa xa giãn ra 10 đến 16 giây một lần.
- Âm lượng: khoảng -29 dBFS RMS, ngang nhạc trang Noel.
- Cập nhật snippet #19, xóa cache LiteSpeed 2964, 2969. Kiểm tra: khách chưa đăng nhập tải được bản mới; trang chủ không có; bấm bật/tắt trên trang Tết chạy, console không lỗi.
