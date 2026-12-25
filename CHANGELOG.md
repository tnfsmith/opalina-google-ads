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

**Tối 18/12: làm theo khuyến nghị Google Advisor, phần độ mạnh quảng cáo** (anh Thai yêu cầu)
- Cả 2 nhóm: thêm tiêu đề 14 "Miễn Phí Ship Toàn Quốc", 15 "Bảo Hành 12 Tháng Tại Opalina" và 2 tiêu đề dài (xem docs/02). Kiểm tra: 15 tiêu đề, 3 tiêu đề dài.
- Thêm 6 sitelink cấp chiến dịch: bảo hành, free ship, đổi trả, trang quà Noel, danh mục bông tai, danh mục dây chuyền.
- Ảnh nhóm bông tai: cắt ảnh anh Thai gửi (Moissanite trắng, xanh lá trong hộp nhung) thành 3 khổ, bỏ khung chữ. Không dùng ảnh Garnet, Topaz, Citrine, Amethyst và ảnh bìa có chữ.
- Lọc ảnh theo yêu cầu "ảnh phải đẹp, chuẩn chỉnh": nhóm bông tai bỏ 7 ảnh quét từ web (nền tối, bạc ngả vàng), thêm 3 ảnh hộp quà, còn 16. Nhóm mặt dây bỏ 4 ảnh ngang cắt mất viên đá, thêm 11 ảnh cắt lại từ ảnh sản phẩm 1707x2560 trên web, còn 14.
- Kiểm tra: cả 2 nhóm lưu xong, Google báo không có vấn đề chính sách. Độ mạnh quảng cáo đang tính lại (trước khi lọc, nhóm bông tai đạt Good).
- Chưa gắn video: thư viện chỉ có video ngọc trai.
- Mâu thuẫn còn mở: trang chính sách vận chuyển ghi 3 đến 7 ngày cho mọi đơn, chưa nhắc giao 4 giờ nội thành TP.HCM như quảng cáo. Chờ anh Thai quyết.

**19:50: gắn video** (anh Thai gửi 4 clip, chọn đăng qua kênh lưu trữ quảng cáo của YouTube)
- 4 clip dọc 9:16, 12 đến 18 giây, chuyển sang H.264, lưu ở `assets/ads-videos/`.
- Đăng lên YouTube ở chế độ không công khai, qua kênh lưu trữ do YouTube tạo cho quảng cáo, không dùng kênh cá nhân đang đăng nhập.
- Nhóm bông tai: clip bông tai xanh lá và trắng. Nhóm mặt dây: clip mặt dây xanh lá và trắng.
- Kiểm tra: bảng nhóm tài sản hiện "+2 videos" ở cả 2 nhóm, Google báo không có vấn đề chính sách.
- Lưu ý: agent không nghe được nhạc nền. Nếu YouTube báo bản quyền âm thanh thì phải thay nhạc.

**20:55: đối chiếu khuyến nghị CRO của Advisor, thêm video vuông và ngang** (anh Thai yêu cầu kiểm tra đã tối ưu hết chưa)
- Từ 4 clip dọc, tạo bản vuông 1:1 (cắt giữa khung) và ngang 16:9 (clip dọc ở giữa, nền mờ), lưu ở `assets/ads-videos/`. Đăng qua kênh lưu trữ quảng cáo như lần trước.
- Mỗi nhóm giờ có 6 video. Kiểm tra: độ mạnh quảng cáo cả 2 nhóm là **Excellent**, Google báo không có vấn đề chính sách.
- Trang sản phẩm (chỉ đọc, không sửa): đã có nút "Mua Ngay" đưa thẳng tới thanh toán, dock Zalo/Messenger nổi trên di động, dòng giao hỏa tốc 4 giờ. Bộ ảnh sản phẩm chưa có ảnh hộp quà và thẻ GRA. Phần hỏi đáp còn ghi "nội thành nhận sau 1–2 ngày". Có 0 đánh giá.

**21:20: đổi Final URL sang landing page mới** (anh Thai duyệt "Công khai + đổi Final URL" ở luồng landing page)
- Nhóm "Bong tai nu Moissanite": `https://opalina.vn/qua-moissanite/#bong-tai` (trước đó là trang sản phẩm bông tai trắng 4 li).
- Nhóm "Mat day Moissanite": `https://opalina.vn/qua-moissanite/#mat-day` (trước đó là trang sản phẩm mặt dây trắng 5 li).
- Google đặt gclid và hậu tố URL trước dấu `#`, nên đo lường không bị ảnh hưởng. Nút "Mua ngay" trên landing đưa thẳng tới /checkout/, nên chuyển đổi G4W vẫn ghi như cũ.
- Kiểm tra: mở lại 2 nhóm thấy URL mới đã lưu, Google báo không có vấn đề chính sách, độ mạnh quảng cáo vẫn Excellent.
- Quảng cáo mua sắm (Shopping) vẫn dẫn về trang sản phẩm theo Merchant Center.

**22:45: thêm từ khóa phủ định** (anh Thai yêu cầu: nghiên cứu kỹ, không làm theo nguyên văn Advisor, giữ khách tìm vàng)
- Tạo danh sách dùng chung `Opalina - Phu dinh chung` (sharedSetId 12396116359) gồm 39 từ, gắn vào PMax 24643960943. Trước đó chiến dịch có 0 phủ định.
- Đồ cũ, không mua mới: thanh lý, "đồ cũ", "hàng cũ", secondhand, "second hand", 2hand, "cho thuê", "cho mượn", "cầm đồ", "thu mua", "bán lại", "định giá".
- Việc làm, học nghề, tự làm: tuyển dụng, "việc làm", "tuyển thợ", "khóa học", "học nghề", "dạy làm", "tự làm", diy, "hướng dẫn làm".
- Dụng cụ thử đá: "bút thử", "máy thử", "máy đo", "máy kiểm tra".
- File thiết kế, hình vẽ: "file 3d", stl, "bản vẽ", vector, cad, "hình nền", "ảnh vẽ", "tranh vẽ", png, clipart.
- Nguyên liệu: "đá thô", "phôi bạc", "phôi đá", "nguyên liệu làm".
- **Cố ý không thêm** những từ Advisor gợi ý sau:
  - "miễn phí" và "free": sẽ chặn "free ship" và "miễn phí vận chuyển".
  - "cho tặng": dễ trùng với "mua để tặng".
  - "cũ" đứng một mình: chặn cả "người yêu cũ". Thay bằng "đồ cũ" và "hàng cũ".
  - "hình ảnh": người xem mẫu cũng có thể mua.
  - Vàng 24k, 9999, vàng tây: anh Thai muốn giữ khách tìm vàng.
- Cũng không thêm tên thương hiệu đối thủ, để giữ khách đang so sánh giá.
- Kiểm tra: danh sách hiện "1 - 10 of 39". Công cụ ước tính mức ảnh hưởng báo mất 0% giá trị chuyển đổi, vì chiến dịch chưa có dữ liệu.

## 19/12/2026

**09:00: kiểm tra định kỳ (không thay đổi gì)**
- PMax mới từ khi xuất bản: 0 lượt hiển thị, 0 lượt nhấp, 0đ chi, 0 chuyển đổi. PMax cũ vẫn Paused, 0đ.
- Cả 2 nhóm Ad strength Excellent. Chuyển đổi "[304d] Google for WooCommerce purchase action" vẫn "Awaiting conversions".
- Trạng thái chiến dịch: "Eligible (Limited) — Your targeted goal is missing a primary conversion action". Chẩn đoán: Tài khoản, Tài sản, Tín hiệu, Sản phẩm, Dữ liệu doanh nghiệp đều ổn; chiến lược giá thầu đang học (còn 5 ngày).
- Nguyên nhân: chiến dịch dùng mục tiêu mặc định của tài khoản, trong đó có mục tiêu "Page view" (nguồn Website) không có hành động chuyển đổi chính nào (Misconfigured). Đề xuất bỏ "Page view" khỏi mục tiêu của chiến dịch, chỉ giữ Mua hàng. Chờ anh Thai duyệt.

**09:20: đổi mục tiêu chuyển đổi của PMax mới** (anh Thai duyệt "Bỏ Page view, chỉ giữ Mua hàng")
- Cài đặt chiến dịch > Conversion goals: từ "Account-default" (Purchases + Page views) sang "Campaign-specific", chỉ chọn Purchases. Mặc định tài khoản và chiến dịch khác giữ nguyên.
- Kiểm tra: dòng tóm tắt hiện "optimized to drive Purchases"; danh sách chiến dịch hiện "Eligible (Learning)", hết cảnh báo "missing a primary conversion action".

**09:35: sửa chuyển đổi "Click Messenger"** (anh Thai duyệt "Gắn mã đo click chat, để phụ")
- Chuyển đổi tạo từ 2017 (ID 254185392), nguồn Website, sự kiện thủ công, chưa từng nhận dữ liệu vì site không có mã gửi sự kiện (nên báo Misconfigured và làm hỏng mục tiêu mặc định "Page views").
- Trong Ads: Action optimization từ Primary sang **Secondary** (chỉ báo cáo, không dùng tối ưu giá thầu); đổi tên thành "Click chat - Messenger, Zalo, Telegram, Goi". Kiểm tra: trang cài đặt hiện "Page views, Secondary action" và tên mới.
- Mã website: `website/tracking/snippet-click-chat-conversion.php` gửi `AW-828659332/es0eCLCfmnkQhK2RiwM` (500đ) khi bấm link m.me, messenger.com, zalo.me, t.me, tel:. Đã thử trên /qua-moissanite/ với gtag giả: 4 loại link đều gửi đúng, link thường không gửi. Không gửi thêm sự kiện GA4 vì Site Kit đã tự gửi `contact_link_click`. Chuyển luồng website gắn bằng Code Snippets.
- 09:34: luồng website gắn Code Snippets **#22** "OPL - Đo click chat (Messenger, Zalo, Telegram, Gọi)", toàn site, đã xóa cache LiteSpeed.
- 09:41: thử thật trên /qua-moissanite/ (bấm link m.me, chặn mở link, gtag thật): trình duyệt gửi hit `en=conversion`, `value=500`, `currency_code=VND` tới 828659332 qua đường gateway first-party `opalina.vn/3isy/...`. Ads thường mất vài giờ mới đổi trạng thái khỏi Misconfigured; kiểm lại 18:00.

**18:00: kiểm tra định kỳ (không thay đổi gì)**
- PMax mới, khoảng ngày 13–19/12 (giờ tài khoản): vẫn 0 hiển thị, 0 click, 0đ. Trạng thái "Eligible (Learning)", chẩn đoán không còn lỗi (hết cảnh báo thiếu chuyển đổi chính, lượt hiển thị "Upcoming"). Số dư khả dụng 5.000.000đ. Sản phẩm trong 2 nhóm (vd gla_2720, gla_2362) Eligible, không lỗi. Chưa thấy nguyên nhân chặn; theo dõi tiếp sáng 20/12.
- Chuyển đổi "Click chat - Messenger, Zalo, Telegram, Goi" (254185392) đang ở trạng thái **Removed**: lịch sử thay đổi ghi người dùng tài khoản gỡ thủ công lúc 00:00 19/12 giờ PT (15:00 giờ VN), không phải luồng này. Snippet #22 vẫn gửi tín hiệu tới chuyển đổi đã gỡ. Đang hỏi anh Thai.
- Thấy thêm 2 chuyển đổi mới tạo ngày 19/12 (không phải luồng này): "Opalina - Don Telegram (bot)" (Import from clicks, Primary, nhóm Purchases, nên chiến dịch PMax cũng tối ưu theo nó) và "Opalina - Don Telegram tu quang cao" (Secondary).

**18:27: tắt snippet #22** (anh Thai chọn "Anh đã gỡ, tắt snippet #22": anh tự gỡ chuyển đổi Click chat lúc 15:00)
- Luồng website tắt (không xóa) Code Snippets #22, xóa cache LiteSpeed. Kiểm tra khi chưa đăng nhập: trang chủ, /qua-moissanite/, /qua-noel-nam-moi/ không còn mã `es0eCLCfmnkQhK2RiwM`. Lượt bấm chat vẫn có trong GA4 qua sự kiện `contact_link_click` của Site Kit. File `website/tracking/snippet-click-chat-conversion.php` giữ lại để tham khảo.

## 20/12/2026

**09:00: kiểm tra (không thay đổi gì)**
- PMax mới, toàn thời gian đến 19/12 giờ PT: vẫn 0 hiển thị, 0 click, 0đ (khoảng 40 giờ sau khi xuất bản, 24 giờ sau khi sửa mục tiêu).
- Đã soát: trạng thái Eligible (Learning), chẩn đoán không có lỗi; 2 nhóm tài sản Eligible + Excellent; sản phẩm trong nhóm Eligible; giá thầu Maximize conversion value không đặt tROAS; số dư 5.000.000đ; chính sách: không có lỗi quảng cáo. Tài khoản có "Advertiser verification (Dun & Bradstreet) recommended", anh Thai đã nộp 19/12, đang xét (tối đa 5 ngày làm việc).
- Chưa thấy nguyên nhân chặn rõ ràng. Kiểm lại 21/12 09:00 (cùng lúc gỡ tiêu đề "Đặt trước 20/12"). Nếu vẫn 0: đề xuất anh Thai chat hỗ trợ Google Ads, hoặc tạm mở vùng ra toàn Việt Nam (hỏi trước).

## 21/12/2026

**Khoảng 13:30: kiểm tra (không thay đổi gì)**
- Cả 3 chiến dịch đang bật (PMax Moissanite và 2 chiến dịch Search LQT) đều 0 hiển thị trong 30 ngày. Trạng thái Eligible, chẩn đoán PMax không báo lỗi. Số dư 5.000.000đ, không có thông báo.

**Khoảng 14:30: gỡ dòng Noel hết hạn khỏi PMax Moissanite** (anh Thai duyệt "Gỡ tiêu đề Noel")
- Cả 2 nhóm "Bong tai nu Moissanite" và "Mat day Moissanite": gỡ tiêu đề "Đặt Trước 20/12 Kịp Noel" và mô tả "Đặt trước 20/12 để kịp nhận quà Noel. Giao hàng toàn quốc từ Opalina."
- Kiểm tra: Google báo không có vấn đề chính sách. Mỗi nhóm còn 14 tiêu đề và 4 mô tả, không còn dòng nào nhắc 20/12. Độ mạnh quảng cáo đang tính lại (Pending).
- Chưa thêm dòng năm mới thay vào.

## 25/12/2026

**Khoảng 15:20: thêm dòng năm mới vào PMax Moissanite** (anh Thai duyệt "Làm như vậy")
- Cả 2 nhóm "Bong tai nu Moissanite" và "Mat day Moissanite":
  - Thay tiêu đề "Quà Noel Cho Bạn Gái" bằng "Tặng Kèm Thẻ Kiểm Định GRA".
  - Thêm tiêu đề "Đặt Trước 28/12 Kịp Năm Mới" (đủ 15 tiêu đề).
  - Thay mô tả "Nội thành TP.HCM giao hỏa tốc trong 4 giờ, free ship. Đặt quà Noel ngay hôm nay!" bằng "Đặt trước 28/12 để kịp quà Tết Dương lịch. Nội thành TP.HCM giao hỏa tốc 4 giờ."
  - Thêm mô tả "Quà năm mới 2027 cho nàng: Moissanite lấp lánh trên bạc S925 xi bạch kim, kèm thẻ GRA." (đủ 5 mô tả).
- Kiểm tra: Google báo không có vấn đề chính sách sau mỗi lần lưu. Mở lại nhóm bông tai thấy đúng các dòng mới. Độ mạnh quảng cáo cả 2 nhóm đang tính lại (Pending).
- Lưu ý: hạn 28/12 theo lời anh Thai, chưa thấy trên website. Giao toàn quốc 3 đến 7 ngày, nên chỉ đơn nội thành TP.HCM là chắc kịp.
- Để dành, chưa dùng: "Quà Tết Dương Lịch 2027", "Quà Đầu Năm 2027 Cho Nàng".

## 25/12/2026

**23:00: kiểm tra (không thay đổi gì)** (việc nhắc 21/12 bị lỗi giữa chừng, làm bù)
- Anh Thai chọn "Thay bằng câu GRA + Năm mới" cho dòng "Đặt trước 20/12". Khi mở 2 nhóm thì nội dung **đã được sửa từ trước** (không phải luồng này): cả 2 nhóm có tiêu đề "Tặng Kèm Thẻ Kiểm Định GRA", "Đặt Trước 28/12 Kịp Năm Mới"; mô tả "Đặt trước 28/12 để kịp quà Tết Dương lịch. Nội thành TP.HCM giao hỏa tốc 4 giờ." và "Quà năm mới 2027 cho nàng: ... kèm thẻ GRA."; đã bỏ "Quà Noel Cho Bạn Gái". Còn sót chữ Noel ở tiêu đề dài 2 và mô tả 1. Sau 28/12 cần gỡ dòng "Đặt trước 28/12".
- PMax mới, 30 ngày đến 24/12: vẫn **0 hiển thị, 0 click, 0đ**; trạng thái Eligible. Chính sách: không lỗi, xác minh nhà quảng cáo đã xong (chỉ còn mục EU political ads khuyến nghị). Số dư 5.000.000đ. Chưa tìm ra nguyên nhân; đề xuất anh Thai liên hệ hỗ trợ Google Ads.
