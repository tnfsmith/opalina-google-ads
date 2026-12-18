# Hướng dẫn cho agent tiếp quản

Tài liệu này dành cho bất kỳ agent nào (Claude hoặc agent khác) được giao làm tiếp việc Google Ads cho Opalina. Đọc hết trước khi đụng vào tài khoản.

## 1. Bối cảnh trong 30 giây

- **Chủ:** anh Thai, chủ Opalina. Luôn trả lời bằng **tiếng Việt**, xưng "em", gọi "anh". Múi giờ của anh: Asia/Bangkok (UTC+7).
- **Website:** opalina.vn, chạy WordPress + WooCommerce. Sản phẩm được đẩy lên Google qua plugin Google for WooCommerce, sang Merchant Center.
- **Chiến dịch đang chạy:** 1 Performance Max cho 4 sản phẩm Moissanite, 500.000đ/ngày, đến 31/12/2026. Chi tiết ở [docs/02-cau-hinh-chien-dich.md](docs/02-cau-hinh-chien-dich.md).
- **Trạng thái mới nhất:** xem bảng ở [README.md](README.md) và mục cuối của [CHANGELOG.md](CHANGELOG.md).

## 2. Quy tắc bắt buộc

1. **Không bao giờ hỏi mật khẩu trong chat.** Anh Thai tự đăng nhập Google Ads, WordPress và plan.opalina.vn trong trình duyệt. Agent chỉ dùng phiên đã đăng nhập sẵn.
2. **Phải hỏi anh xác nhận trước khi:**
   - bật hoặc tạm dừng chiến dịch, tạo chiến dịch mới;
   - đổi ngân sách, giá thầu, ROAS mục tiêu, ngày chạy;
   - thay đổi bất kỳ cài đặt nào trên website (plugin, thẻ, Site Kit, giá, nội dung trang);
   - nạp tiền hoặc đổi phương thức thanh toán. Việc nạp tiền luôn do anh tự làm.
3. **Được làm không cần hỏi:** đọc báo cáo, kiểm tra trạng thái, tải số liệu, viết báo cáo, đề xuất.
4. **Ngân sách đã chốt:** 1 chiến dịch chung cho 4 sản phẩm = 500.000đ/ngày. Nếu tách riêng từng mẫu thì 300.000đ/ngày mỗi mẫu. Không tự tăng.
5. **Mọi thông tin trong quảng cáo phải khớp với website** (giá, khuyến mãi, giao hàng, chất liệu). Không bịa cam kết.
6. **Repo này công khai.** Anh Thai đồng ý ghi đủ mã tài khoản và số liệu tài chính. **Không bao giờ** ghi email, mật khẩu, mã đăng nhập hay token.
7. **Sau mỗi thay đổi trên tài khoản:** thêm một dòng vào [CHANGELOG.md](CHANGELOG.md) (ngày giờ Việt Nam, ai duyệt, đã làm gì, kiểm tra ra sao) và sửa bảng trạng thái trong [README.md](README.md).

## 3. Truy cập

| Hệ thống | Cách vào | Ghi chú |
|---|---|---|
| Google Ads | `ads.google.com`, tài khoản `859-234-6947`, vào qua tài khoản quản lý (tham số URL `ocid=245566711`) | Múi giờ tài khoản **GMT-8**, chậm hơn Việt Nam 15 giờ |
| Merchant Center | `5824687380` | Nối qua Google for WooCommerce |
| WordPress admin | `opalina.vn/wp-admin` | Site Kit, WooCommerce, Shopee Sync |
| Kế hoạch tổng | `plan.opalina.vn` | Sau Cloudflare Access, anh Thai tự đăng nhập |
| Số liệu Shopee | WP admin > Shopee Sync > Quảng cáo > Đề xuất; giá vốn ở tab Giá vốn | Dùng để tính hòa vốn |

**Mạng:** container cloud của Claude **không** vào được opalina.vn (proxy chặn). Phải đọc qua trình duyệt tích hợp (built-in browser) trên máy của anh Thai.


## 4. Mẹo thao tác giao diện Google Ads (đã kiểm chứng 18/12/2026)

Giao diện Google Ads dùng Angular Material, nên thao tác tự động hay lỗi. Những điều sau đã kiểm chứng:

- `element.click()` bằng JavaScript trên `material-button` **thường không có tác dụng** (nút Next, Save ở vị trí). Hãy dùng click thật theo `ref` (từ `find`) hoặc theo tọa độ trên ảnh chụp màn hình.
- Gõ chữ: focus đúng ô bằng JS (`el.scrollIntoView(); el.focus(); el.select()`), kiểm tra `document.activeElement === el`, **rồi mới** gõ bằng thao tác bàn phím. Nếu focus thất bại, chữ sẽ rơi vào ô focus trước đó. Đã có lần tiêu đề bị gõ dính vào ô Final URL.
- Ở trang tạo nhóm tài sản, một số khu vực có class `hide`. Gỡ bằng:
  `document.querySelectorAll('section.multi-text-input-container.hide').forEach(s=>s.classList.remove('hide'))`
- Thêm ô tiêu đề hoặc mô tả: click JS vào `material-button` có `aria-label` "Add Headline" hoặc "Add Description". Cách này chạy được.
- Đổi vị trí địa lý sẽ hiện hộp "You're removing some locations. Continue?". Phải bấm **Continue** thì mới lưu.
- Trong ngăn "asset optimization", lệnh JS bấm "Save" có thể bấm trúng nhiều nút Save cùng lúc. Bấm từng nút bằng `ref`.
- Đường dẫn chạy được: `/aw/assetgroup?campaignId=...` và `/aw/assetgroup/new?campaignId=...`. Đường dẫn `/aw/campaigns/settings` và `/aw/assetgroups` trả về 404.
- Liên kết GA4: Tools > Data manager > Google Analytics (GA4).
- Khi khung trình duyệt bị ẩn, chụp màn hình sẽ lỗi, nhưng JS, `find` và `get_page_text` vẫn chạy.

## 5. Site Kit qua REST

Nếu cần đọc hoặc sửa cài đặt Site Kit mà không qua giao diện:

- Lấy nonce từ script inline trong trang wp-admin: `s.match(/createNonceMiddleware\(\s*"([a-f0-9]+)"/)`
- Đọc: `GET /wp-json/google-site-kit/v1/modules/ads/data/settings`
- Ghi: `POST` cùng endpoint, body `{"data":{"conversionID":"..."}}`, header `X-WP-Nonce`.
- **Sửa cài đặt website phải có anh Thai duyệt trước.**

## 6. Khi bắt đầu một phiên mới

1. Đọc `README.md` và mục cuối `CHANGELOG.md`.
2. Mở Google Ads, kiểm tra trạng thái chiến dịch, chi tiêu, số dư, số chuyển đổi so với bảng trạng thái.
3. Đối chiếu đơn trong WooCommerce (lọc nguồn `google / cpc`, campaign `noel26-namoi27_moissanite`). Không tính đơn hủy.
4. Nếu số liệu khác với ghi chép, cập nhật repo trước, rồi mới báo anh.
5. Làm việc theo [docs/04-van-hanh-va-theo-doi.md](docs/04-van-hanh-va-theo-doi.md).
