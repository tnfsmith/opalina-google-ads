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
