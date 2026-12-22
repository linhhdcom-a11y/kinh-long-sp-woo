# Quy tắc làm việc VINSPORT

## Quy tắc chung
1. Không tự ý thay đổi chức năng đã thống nhất.
2. Trước khi sửa, phải đọc mã nguồn mới nhất trên repository và đối chiếu yêu cầu.
3. Nâng cấp phải kế thừa phiên bản trước, không viết lại tùy tiện.
4. Không đóng gói ZIP nếu chưa có lệnh rõ ràng.
5. Khi đóng gói, kiểm tra cấu trúc, cú pháp và chức năng theo phạm vi đã yêu cầu.
6. Không tuyên bố đã kiểm thử thực tế nếu chưa chạy trên môi trường website; ghi rõ phần đã và chưa kiểm tra.

## Thiết kế
- Màu thương hiệu chủ đạo: #60007E.
- Phong cách hiện đại, tinh tế, Liquid Glass khi phù hợp.
- Hạn chế chữ quá đậm; font-weight tối đa 700.
- Responsive desktop/tablet/mobile.
- Tránh màu đỏ làm màu nhấn mặc định.

## VINSPORT catalog/affiliate
- Website là danh mục giới thiệu/affiliate, không phải cửa hàng đặt hàng trực tiếp.
- Không tự thêm giỏ hàng, checkout hoặc thanh toán.
- Giữ các liên kết sàn ACF hiện có và nút liên hệ tư vấn.
- Giá hiển thị là giá tham khảo, có thể thay đổi theo nơi bán.
- Không làm hỏng WooCommerce data hoặc Rank Math schema hiện có.

## Quy trình code
- Tách PHP, CSS, JS khi hợp lý.
- Dùng prefix/class namespace riêng, tránh xung đột theme/plugin.
- Kiểm tra capability, nonce, sanitize và escape ở các luồng admin/AJAX/upload.
- Không commit secrets, dữ liệu cá nhân hoặc bản sao database production.
