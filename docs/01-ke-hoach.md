# 01. Kế hoạch chiến dịch Noel 2026 và Năm mới 2027

## Mục tiêu

Bán được đơn qua website opalina.vn cho 4 sản phẩm Moissanite "dễ ra đơn", nhân hai dịp cuối năm: Giáng sinh 2026 và Tết Dương lịch 2027. Website đã chuẩn bị sẵn giao diện cho hai dịp này.

Đo lường phải chính xác ở cả 3 nơi: Google Site Kit (GA4), WooCommerce và Google Ads.

## Sản phẩm

Giá lấy từ WooCommerce Store API ngày 18/12/2026. Kiểm tra lại trước khi dùng trong quảng cáo.

| ID Woo | Sản phẩm | SKU | Biến thể | Giá |
|---|---|---|---|---|
| 1546 | Bông tai nụ Moissanite Trắng | OPL-E3-MSW-4 | 1 chiếc hoặc 1 đôi, 4 li hoặc 5 li | 308.000đ đến 552.000đ |
| 1545 | Bông tai nụ Moissanite Xanh lá | OPL-E3-MSG-4 | 1 chiếc hoặc 1 đôi, 4 li hoặc 5 li | 415.000đ đến 648.000đ |
| 1548 | Mặt dây Moissanite Trắng | OPL-PP-MSW-5 | Mặt 4 li hoặc 5 li, dây, combo | 266.000đ đến 581.000đ |
| 1547 | Mặt dây Moissanite Xanh lá | OPL-PP-MSG-5 | Mặt 4 li hoặc 5 li, dây, combo | 266.000đ đến 611.000đ |

Chất liệu: bạc S925 xi bạch kim, đá Moissanite lab-created, giác cắt tròn (round cut).

Trong Merchant Center, mỗi biến thể là một mặt hàng riêng, mã dạng `gla_XXXX`:

- Bông tai nụ: `gla_2719` đến `gla_2726`
- Mặt dây: `gla_2357`, `gla_2359`, `gla_2360`, `gla_2362`, `gla_2730`, `gla_2731`, `gla_2732`, `gla_2733`

## Điểm bán hàng anh Thai yêu cầu đưa vào quảng cáo

- Nội thành TP.HCM **giao hỏa tốc trong 4 giờ**.
- **Free ship** nội thành TP.HCM.
- Đặt trước 20/12 để kịp nhận quà Noel (chỉ dùng đến hết 20/12).

## Số liệu dùng để ra quyết định

**Shopee (từ plugin Shopee Sync > Quảng cáo > Đề xuất, AI phân tích 14:37 ngày 18/12, kèm Tavily Research):**

- Dòng Moissanite trên Shopee đã chi **30,95 triệu** tiền quảng cáo, ROAS **1,58**.
- Hai bài bông tai nụ **lỗ 23,7 triệu** sau quảng cáo.
- ROAS hòa vốn trên Shopee khoảng **7,9 đến 8,0**, vì phí sàn 30,8% và chỉ khoảng 42% giá trị đơn được giữ lại sau hủy.
- Plugin khuyên không mở thêm quảng cáo Shopee cho hai mẫu này dịp Giáng sinh.

**Website thì khác**, vì không có phí sàn. Tính với giá vốn trong tab Giá vốn của plugin, cộng 6% chi phí giao hàng và thanh toán:

| Món | Giá web | Giá vốn | Chi phí quảng cáo tối đa một đơn để hòa vốn |
|---|---|---|---|
| Bông tai trắng, 1 chiếc 4 li | 308.000đ | 20% | khoảng 227.000đ |
| Bông tai trắng, 1 đôi 4 li | 489.000đ | 26% | khoảng 334.000đ |
| Bông tai xanh lá, 1 đôi 5 li | 648.000đ | 29% | khoảng 422.000đ |
| Mặt dây 5 li (chưa dây) | 315.000đ đến 335.000đ | 40% | khoảng 170.000đ đến 180.000đ |
| Combo mặt 5 li + dây | 581.000đ đến 601.000đ | khoảng 39% | khoảng 320.000đ |

Đơn bình quân khoảng 450.000đ thì hòa vốn ở khoảng **290.000đ một đơn**, tức **ROAS khoảng 1,6**. Với 500.000đ/ngày, cần ít nhất 2 đơn thật mỗi ngày để hòa vốn.

**Kết luận:** ngưỡng dừng 400.000đ/đơn trong kế hoạch tổng (cho đơn khoảng 1,1 triệu) quá cao với 4 món giá thấp này. Chiến dịch này dùng ngưỡng riêng 300.000đ/đơn, xem [04-van-hanh-va-theo-doi.md](04-van-hanh-va-theo-doi.md).

**Số tham khảo ngành:** tỷ lệ chuyển đổi ngành trang sức khoảng 1,1% (Thunderbit 2026); PMax thương mại điện tử khoảng 1,9% (COREPPC 2026). Website opalina.vn chưa có số đo riêng.

## Vì sao chọn 1 PMax chung, không tách 4 chiến dịch

Anh Thai cho 2 phương án ngân sách:

- 1 chiến dịch cho cả 4 sản phẩm: **500.000đ/ngày**.
- Tách từng mẫu: 300.000đ/ngày mỗi mẫu, tổng 1,2 triệu/ngày.

Chọn phương án 1 chiến dịch (anh Thai duyệt 18/12), vì:

1. Tài khoản chưa có đơn mua nào được Google ghi nhận. Performance Max cần dữ liệu chuyển đổi để học. Tách 4 chiến dịch thì mỗi chiến dịch quá ít dữ liệu.
2. Tổng chi thấp hơn hơn một nửa, phù hợp số dư 5 triệu.
3. Vẫn tách được nội dung theo dòng sản phẩm bằng 2 nhóm tài sản (bông tai và mặt dây), chia chung ngân sách.

PMax cũ đang bật 500.000đ/ngày cho toàn bộ sản phẩm, trùng 4 sản phẩm này. Nó đã được tạm dừng để không tranh nhau và không chi gấp đôi.

## Nhắm mục tiêu

**Khu vực:** chỉ **TP.HCM** và **Hà Nội**, chọn "người đang ở trong khu vực" (Presence), không lấy "người quan tâm". Anh Thai yêu cầu ngày 18/12 để tập trung ngân sách vào nơi có sức mua cao và giao hàng nhanh.

**Tín hiệu đối tượng** (theo khuyến nghị ngành trang sức, anh Thai nhấn mạnh "người thích trang sức cũng là target"):

- Sở thích (Affinity): Jewelry (người yêu thích trang sức)
- Đang tìm mua (In-market): Jewelry & Watches, Gifts & Occasions, Christmas Shopping
- Nhân khẩu học: tất cả. PMax tự học. Không giới hạn giới tính, vì nam giới mua quà cho người yêu cũng là khách chính.

**Chủ đề tìm kiếm (search themes)** cho từng nhóm, xem [02-cau-hinh-chien-dich.md](02-cau-hinh-chien-dich.md).

**Từ khóa phủ định nên thêm cấp tài khoản** (theo kế hoạch tổng, **chưa làm**): vàng, giá rẻ, sỉ, cũ, PNJ, DOJI, Bảo Tín, kim cương thật, nam.

## Lịch chạy

| Giai đoạn (giờ Việt Nam) | Thông điệp | Ngân sách |
|---|---|---|
| 18/12 đến 20/12 | Quà Noel. Đặt trước 20/12 để kịp nhận. Giao 4 giờ, free ship nội thành HCM | 500.000đ/ngày |
| 21/12 đến 31/12 | Quà năm mới 2027. Gỡ thông điệp "đặt trước 20/12" | 500.000đ/ngày, chỉ chỉnh tối đa 20% mỗi lần theo kết quả |
| 01/01/2027 khoảng 15:00 | Chiến dịch tự kết thúc (ngày kết thúc 31/12 theo giờ tài khoản GMT-8) | 0 |

Ban đầu đề xuất kết thúc 28/12. Ngày 18/12 anh Thai yêu cầu chạy đến 31/12/2026.

**Tiền:** 14 ngày x 500.000đ = khoảng 7 triệu nếu tiêu hết ngân sách mỗi ngày. Số dư nạp ngày 18/12 là 5 triệu, nên cần nạp thêm khoảng 2 triệu trước 28/12.

## Sau chiến dịch

Tổng kết đơn thật trong WooCommerce (bỏ đơn hủy) so với chi tiêu, rồi đề xuất có chạy tiếp cho Tết Nguyên đán 2027 hay không (hạn chốt đơn liên tỉnh khoảng 29/01/2027).
