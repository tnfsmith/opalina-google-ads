# 04. Vận hành và theo dõi

## Kiểm tra hằng ngày (10:00 sáng giờ Việt Nam)

1. **Google Ads:** chi tiêu hôm qua, số dư còn lại, số lượt hiển thị và lượt nhấp, số chuyển đổi và giá trị chuyển đổi, trạng thái 2 nhóm tài sản (có bị từ chối tài sản nào không).
2. **WooCommerce:** đơn có nguồn `google / cpc` và campaign `noel26-namoi27_moissanite`. Bỏ đơn hủy.
3. **Đối chiếu:** số đơn Ads ghi nhận so với số đơn thật trong Woo. Lệch nhiều thì xem lại phần đo lường ([03-do-luong.md](03-do-luong.md)).
4. Ghi số liệu vào bảng "Nhật ký số liệu" ở cuối file này.

Lưu ý múi giờ: báo cáo Google Ads tính ngày theo GMT-8. "Hôm qua" trong Ads kết thúc lúc 15:00 hôm nay theo giờ Việt Nam.

## Quy tắc điều chỉnh

- **7 ngày đầu là giai đoạn học (Learning).** Không chỉnh ngân sách, giá thầu hay nhắm mục tiêu, trừ khi vượt ngưỡng dừng.
- **Mỗi lần chỉnh ngân sách không quá 20%.**
- **Ngưỡng dừng:** sau khi đã tiêu 3 triệu, nếu chi phí mỗi đơn thật vượt **300.000đ** (tức ROAS dưới 1,6), thì giảm ngân sách 20% hoặc tạm dừng nhóm tài sản kém hơn. **Phải hỏi anh Thai trước.**
- **Khi có khoảng 15 đến 20 đơn được ghi nhận:** đề xuất chuyển sang ROAS mục tiêu (khoảng 250%). Phải hỏi anh Thai trước.
- **Không tính đơn hủy** khi đánh giá.

## Việc theo ngày

| Thời điểm (giờ Việt Nam) | Việc | Trạng thái |
|---|---|---|
| 18/12 tối | Kiểm tra chuyển đổi Mua hàng đã ghi đơn #3146 chưa. Kiểm tra PMax cũ không còn chi tiêu | Chờ |
| 19/12 | Kiểm tra dữ liệu GA4 đã về Google Ads chưa | Chờ |
| 21/12 sáng | **Gỡ tiêu đề "Đặt Trước 20/12 Kịp Noel" và mô tả "Đặt trước 20/12..." ở cả 2 nhóm.** Đề xuất thay bằng thông điệp năm mới, ví dụ "Quà Tặng Năm Mới 2027", "Mở Đầu 2027 Thật Lấp Lánh". Hỏi anh duyệt nội dung thay thế | Chờ |
| 21/12 (thứ Hai) | Báo cáo tuần đầu | Chờ |
| Trước 28/12 | **Nhắc anh nạp thêm khoảng 2 triệu.** Số dư 5 triệu không đủ cho 14 ngày x 500.000đ | Chờ |
| 28/12 (thứ Hai) | Báo cáo tuần hai | Chờ |
| 01/01/2027, khoảng 15:00 | Chiến dịch tự dừng. Tổng kết và đề xuất cho Tết Nguyên đán | Chờ |

Khi làm xong một việc, đổi "Chờ" thành "Xong (ngày)" và ghi vào [CHANGELOG.md](../CHANGELOG.md).

## Mẫu báo cáo tuần

```
Báo cáo tuần [từ ngày] đến [ngày]: OPL_PMax_Moissanite_Noel26-NamMoi27

Chi tiêu: ...đ (ngân sách ...đ)
Hiển thị / Nhấp / CTR: ... / ... / ...%
Đơn Ads ghi nhận: ... (giá trị ...đ), ROAS ...
Đơn thật trong Woo (bỏ hủy): ... (giá trị ...đ)
Chi phí mỗi đơn thật: ...đ, so với ngưỡng dừng: đạt / không đạt
Nhóm bông tai: ...
Nhóm mặt dây: ...
Khu vực: TP.HCM ... / Hà Nội ...
Đề xuất tuần tới: ...
```

## Nhật ký số liệu

| Ngày (giờ tài khoản) | Chi tiêu | Hiển thị | Nhấp | Đơn Ads | Giá trị Ads | Đơn Woo thật | Ghi chú |
|---|---|---|---|---|---|---|---|
| 18/12 | 0đ | 0 | 0 | 0 | 0đ | Chưa | Chiến dịch vừa xuất bản, đang học |
