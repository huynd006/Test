# Changelog

## Version 2.0 - Cập nhật QR Code và Thống Kê

### Tính năng mới

#### 1. QR Code cho Chuyển Khoản
- ✅ Hiển thị mã QR code khi chọn phương thức thanh toán chuyển khoản
- ✅ Thông tin tài khoản ngân hàng chi tiết
- ✅ Tự động tạo QR code dựa trên thông tin đơn hàng
- ✅ Animation khi hiển thị QR code

#### 2. Thống Kê Doanh Thu
- ✅ Trang thống kê dành cho Admin
- ✅ Tổng doanh thu
- ✅ Thống kê đơn hàng (pending, processing, shipped, delivered, cancelled)
- ✅ Doanh thu theo ngày/tháng
- ✅ Top sản phẩm bán chạy
- ✅ Doanh thu theo phương thức thanh toán
- ✅ Lọc theo khoảng thời gian

#### 3. Cải thiện Giao diện
- ✅ Giao diện hiện đại với gradient màu sắc
- ✅ Animations và transitions mượt mà
- ✅ Responsive design cho mobile
- ✅ Card design với shadow effects
- ✅ Hover effects trên các elements
- ✅ Sticky navbar
- ✅ Color scheme chuyên nghiệp

### Cải tiến

- Cải thiện UX khi thanh toán
- Giao diện thống kê trực quan với icons và màu sắc
- Tối ưu hiệu suất CSS
- Cải thiện responsive design

### Files mới

- `helpers/QRCodeHelper.php` - Helper class để tạo QR code
- `models/Statistics.php` - Model cho thống kê
- `controllers/StatisticsController.php` - Controller cho thống kê
- `views/statistics/index.php` - View cho trang thống kê

### Files đã cập nhật

- `controllers/PaymentController.php` - Thêm QR code generation
- `views/payment/checkout.php` - Thêm hiển thị QR code
- `views/layout/header.php` - Thêm link thống kê cho admin
- `public/css/style.css` - Cải thiện toàn bộ giao diện
- `index.php` - Thêm routing cho statistics

## Version 1.0 - Phiên bản đầu tiên

### Tính năng cơ bản

- Đăng nhập / Đăng ký
- Quản lý sản phẩm
- Giỏ hàng
- Đánh giá sản phẩm
- Thanh toán cơ bản
- Quản lý đơn hàng











