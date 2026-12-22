# Changelog

## 1.1.0
- Chuyển từ thay thế một số hook loop sang template thẻ sản phẩm dùng chung qua filter `wc_get_template_part`.
- Áp dụng cho trang cửa hàng, danh mục, tìm kiếm và các vòng lặp chuẩn dùng `content-product.php`.
- Hỗ trợ các widget Product Grid của Elementor khi widget gọi template loop chuẩn WooCommerce.
- Thêm template riêng trong plugin, giữ nguyên cấu trúc `li.product` mà WooCommerce grid cần.
- Giữ nguyên ảnh gallery thứ hai khi hover, giá WooCommerce, trạng thái “Liên hệ” và đánh giá.
- Chưa xác nhận tương thích với Elementor Loop Grid/custom skin, WooCommerce Blocks hoặc template tự dựng không gọi template chuẩn.

## 1.0.0
- Bản đầu tiên thay giao diện thẻ sản phẩm WooCommerce cổ điển bằng Liquid Glass.
