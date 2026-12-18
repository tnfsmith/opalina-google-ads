# 03. Đo lường

Anh Thai yêu cầu đo lường phải chính xác ở cả 3 nơi: **Google Site Kit (GA4), WooCommerce và Google Ads**.

## Sơ đồ

```
Khách bấm quảng cáo (URL có utm_campaign=noel26-namoi27_moissanite)
        │
        ▼
opalina.vn (WooCommerce)
  ├─ Google for WooCommerce  → thẻ Ads AW-828659332 → chuyển đổi "Mua hàng" trong Google Ads (chuyển đổi chính)
  ├─ Site Kit                → GA4 G-YNVWCJ86XS (property 542856344) + thẻ Ads AW-828659332
  └─ Google Tag Manager       GTM-W3XXDRV3
        │
        ▼
GA4 ←── liên kết ──→ Google Ads 859-234-6947
Merchant Center 5824687380 ←── feed sản phẩm ── Google for WooCommerce
```

## Trạng thái từng phần

| Phần | Trạng thái | Ghi chú |
|---|---|---|
| Chuyển đổi chính trong Ads: "Google for WooCommerce purchase action" | **Chưa xác nhận** | Đến 18/12 chưa từng ghi đơn nào. Đang chờ kiểm tra đơn thử |
| Thẻ Google Ads trên website | **Đã sửa 18/12** | Trước đó module Ads của Site Kit gắn sai mã `AW-7686012840` (không thuộc tài khoản đang dùng), nên site chạy 2 thẻ Ads. Đã đổi sang `AW-828659332`, đúng thẻ của Google for WooCommerce |
| GA4 qua Site Kit | Hoạt động | Đã thấy sự kiện purchase |
| Liên kết GA4 với Google Ads | **Đã liên kết 18/12** | Bật "Import app and web metrics" và "Import Google Analytics audiences". Cần đến 24 giờ mới có dữ liệu |
| Google Tag Manager | Đang chạy | Chưa kiểm tra kỹ trong GTM có thêm thẻ GA4 hay Ads trùng không |
| Merchant Center | Đã nối, 4 sản phẩm có trong feed, không lỗi | **Chưa khai báo chính sách đổi trả.** Nên làm để tránh sản phẩm bị hạn chế |

## Kiểm tra sau khi sửa thẻ (18/12)

Mở mã nguồn trang sản phẩm bông tai nụ trên opalina.vn. Chỉ còn 3 mã Google: thẻ Google `GT-...`, `AW-828659332` và `GTM-W3XXDRV3`. Mã sai `AW-7686012840` không còn.

## Nguyên tắc tránh đếm sai

- **Chỉ 1 chuyển đổi chính** cho chiến dịch: Mua hàng từ Google for WooCommerce.
- **Không** đặt GA4 purchase làm chuyển đổi chính, vì sẽ đếm một đơn hai lần.
- Page view và Phone call không dùng làm mục tiêu của chiến dịch này.
- **Đơn hủy không tính.** Khi đánh giá hiệu quả, lấy đơn thật trong WooCommerce (trạng thái Processing hoặc Completed), lọc nguồn `google / cpc`, campaign `noel26-namoi27_moissanite`.

## Việc đo lường còn mở

1. **Xác nhận chuyển đổi Mua hàng ghi được đơn.**
   - Đơn #3146 lúc 16:50 ngày 18/12 (594.000đ, đã hủy) có thể là đơn thử. Google Ads cần khoảng 3 giờ để hiện.
   - Nếu tối 18/12 vẫn không thấy, cần đặt một đơn thử mới qua link quảng cáo, hoặc kiểm tra bằng Tag Assistant.
2. Kiểm tra GTM không có thẻ GA4 hay Ads trùng.
3. Khai báo chính sách đổi trả trong Merchant Center theo trang đổi trả của shop.
4. Sau 24 giờ, kiểm tra trong Google Ads có cột chỉ số GA4 (tỷ lệ thoát, thời gian phiên) và tệp đối tượng GA4.
