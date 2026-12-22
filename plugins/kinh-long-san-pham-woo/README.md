# Kính Lỏng Sản Phẩm Woo

Plugin thay giao diện thẻ sản phẩm WooCommerce bằng phong cách Liquid Glass.

## Phiên bản 1.0.0
- Có công tắc bật/tắt trong WooCommerce → Kính Lỏng Sản Phẩm.
- Áp dụng cho các vòng lặp WooCommerce cổ điển: cửa hàng, danh mục, tìm kiếm, sản phẩm liên quan và shortcode dùng loop chuẩn.
- Ảnh hover chuyển sang ảnh gallery thứ hai và zoom nhẹ, không phủ tối.
- Tên sản phẩm tối đa hai dòng.
- Dùng giá WooCommerce gốc (bao gồm giá thấp nhất của sản phẩm biến thể); sản phẩm chưa có giá hiển thị “Liên hệ”.
- Hiển thị đánh giá và số lượt đánh giá khi có.
- Màu chủ đạo #60007E, có giao diện responsive.

## Cài đặt
1. Tải thư mục `kinh-long-san-pham-woo` vào `wp-content/plugins/`.
2. Kích hoạt plugin.
3. Vào WooCommerce → Kính Lỏng Sản Phẩm để bật/tắt.

## Lưu ý
Bản đầu tiên thay thế các hook thẻ sản phẩm của vòng lặp WooCommerce cổ điển. Các Product Grid dùng WooCommerce Blocks hoặc widget tự dựng template riêng có thể không dùng các hook này; cần tích hợp riêng nếu website đang dùng các loại đó.
