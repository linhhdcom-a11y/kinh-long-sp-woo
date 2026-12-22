# VINSPORT WordPress Plugins

Repository quản lý mã nguồn các plugin WordPress/WooCommerce của VINSPORT.

## Nguyên tắc phát triển
- Mỗi plugin nằm trong một thư mục riêng.
- Mỗi plugin có README và CHANGELOG riêng.
- Không ghi đè bản phát hành đã có; tăng phiên bản khi nâng cấp.
- Không đóng gói ZIP nếu chưa có yêu cầu rõ ràng.
- Trước khi phát hành: kiểm tra cú pháp PHP/JS, cấu trúc plugin, tương thích WooCommerce và các chức năng đã thống nhất.
- Không đưa mật khẩu, token, thông tin khách hàng hoặc dữ liệu production vào Git.

## Cấu trúc
- `plugins/single-product/` — giao diện sản phẩm đơn dạng catalog/affiliate.
- `plugins/kinh-long-san-pham-woo/` — thẻ sản phẩm Liquid Glass.
- `plugins/affiliate-tools/` — tiện ích liên kết affiliate và ACF.
- `docs/` — quy chuẩn và quyết định kỹ thuật dùng chung.

## Quy trình
1. Đọc README/CHANGELOG và kiểm tra code hiện tại trước khi sửa.
2. Giữ nguyên hành vi đã thống nhất; hỏi trước nếu thay đổi kiến trúc hoặc dữ liệu.
3. Ghi lại thay đổi và trạng thái kiểm thử.
4. Chỉ tạo ZIP khi chủ dự án yêu cầu.
