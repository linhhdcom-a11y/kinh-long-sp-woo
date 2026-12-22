# Kính Lỏng Sản Phẩm Woo

Plugin thay giao diện thẻ sản phẩm WooCommerce bằng phong cách Liquid Glass, dùng chung một template cho các vòng lặp tương thích.

## Phiên bản 1.1.0
- Có công tắc bật/tắt trong WooCommerce → Kính Lỏng Sản Phẩm.
- Thay template `content-product.php` thông qua filter `wc_get_template_part`, thay vì chỉ tháo/lắp các hook riêng lẻ.
- Áp dụng cho trang cửa hàng, danh mục, tìm kiếm, sản phẩm liên quan và các vòng lặp chuẩn gọi template WooCommerce.
- Hỗ trợ widget Product Grid của Elementor khi widget sử dụng `wc_get_template_part( 'content', 'product' )`.
- Ảnh hover chuyển sang ảnh gallery thứ hai và zoom nhẹ, không phủ tối.
- Tên sản phẩm tối đa hai dòng.
- Dùng giá WooCommerce gốc (bao gồm giá thấp nhất của sản phẩm biến thể); sản phẩm chưa có giá hiển thị “Liên hệ”.
- Hiển thị đánh giá và số lượt đánh giá khi có.
- Màu chủ đạo #60007E, responsive.

## Giới hạn tương thích
Elementor Loop Grid, custom skin, WooCommerce Blocks hoặc widget/plugin tự dựng HTML riêng có thể không dùng template `content-product.php`; các loại này cần adapter riêng. Không thể xác nhận chúng được thay thế chỉ bằng filter hiện tại. Nếu một widget Elementor vẫn hiện thẻ mặc định sau nâng cấp, cần xác định chính xác loại widget/skin để bổ sung adapter mà không ảnh hưởng các vòng lặp khác.

## Cài đặt
1. Tải thư mục `kinh-long-san-pham-woo` vào `wp-content/plugins/`.
2. Kích hoạt plugin.
3. Vào WooCommerce → Kính Lỏng Sản Phẩm để bật/tắt.

## Kiểm thử
- Đã rà soát luồng template và cấu trúc mã nguồn.
- Chưa chạy trên website VINSPORT thực tế; cần kiểm tra trang danh mục và từng loại widget Elementor đang sử dụng.
