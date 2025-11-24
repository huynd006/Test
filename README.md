# Website Bán Điện Thoại - PhoneStore

Website bán điện thoại được xây dựng theo mô hình MVC với đầy đủ các chức năng cơ bản của một hệ thống e-commerce.

## Tính năng

- ✅ Đăng nhập / Đăng ký
- ✅ Trang giới thiệu
- ✅ Danh sách sản phẩm
- ✅ Danh mục sản phẩm
- ✅ Chi tiết sản phẩm
- ✅ Giỏ hàng
- ✅ Đánh giá sản phẩm
- ✅ Thanh toán
  - Thanh toán khi nhận hàng (COD)
  - Chuyển khoản ngân hàng với QR Code
  - Thẻ tín dụng
- ✅ Quản lý đơn hàng
- ✅ Thống kê doanh thu (Admin)
  - Tổng doanh thu
  - Doanh thu theo ngày/tháng
  - Sản phẩm bán chạy
  - Doanh thu theo phương thức thanh toán
  - Thống kê đơn hàng

## Cấu trúc thư mục

```
/
├── config/
│   ├── config.php          # Cấu hình chung
│   └── database.php        # Kết nối database
├── controllers/
│   ├── AuthController.php  # Xử lý đăng nhập/đăng ký
│   ├── ProductController.php
│   ├── CartController.php
│   ├── ReviewController.php
│   ├── PaymentController.php
│   ├── HomeController.php
│   └── StatisticsController.php  # Xử lý thống kê
├── models/
│   ├── User.php
│   ├── Product.php
│   ├── Category.php
│   ├── Cart.php
│   ├── Review.php
│   ├── Order.php
│   └── Statistics.php  # Model thống kê
├── helpers/
│   └── QRCodeHelper.php  # Helper tạo QR code
├── views/
│   ├── layout/
│   │   ├── header.php
│   │   └── footer.php
│   ├── home/
│   │   ├── index.php
│   │   └── about.php
│   ├── products/
│   │   ├── index.php
│   │   └── detail.php
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── cart/
│   │   └── index.php
│   └── payment/
│       ├── checkout.php
│       └── success.php
│   └── statistics/
│       └── index.php  # Trang thống kê
├── public/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── images/
├── database/
│   └── schema.sql          # File SQL tạo database
└── index.php               # File entry point
```

## Cài đặt

### 1. Cài đặt Database

- Tạo database MySQL
- Import file `database/schema.sql` vào database
- Cấu hình thông tin database trong `config/database.php`

### 2. Cấu hình

Chỉnh sửa file `config/database.php` với thông tin database của bạn:

```php
private $host = "localhost";
private $db_name = "phone_store";
private $username = "root";
private $password = "";
```

### 3. Cấu hình Web Server

- Đảm bảo web server (Apache/Nginx) đã được cài đặt
- Đặt thư mục project vào thư mục web server
- Cấu hình virtual host nếu cần

### 4. Thêm hình ảnh sản phẩm

- Đặt hình ảnh sản phẩm vào thư mục `public/images/`
- Tên file hình ảnh phải khớp với tên trong database

## Tài khoản mặc định

### Admin
- Username: `admin`
- Password: `admin123`

### Customer
- Username: `customer`
- Password: `customer123`

## Sử dụng

1. Truy cập `http://localhost/` (hoặc domain của bạn)
2. Đăng nhập hoặc đăng ký tài khoản mới
3. Duyệt sản phẩm và thêm vào giỏ hàng
4. Thanh toán và đặt hàng
   - Chọn phương thức thanh toán
   - Nếu chọn chuyển khoản, sẽ hiển thị QR code
   - Quét QR code để chuyển khoản
5. Admin có thể xem thống kê doanh thu tại menu "Thống Kê"

## Công nghệ sử dụng

- PHP 7.4+
- MySQL 5.7+
- HTML5, CSS3, JavaScript
- Font Awesome Icons
- PDO (PHP Data Objects)

## Lưu ý

- Đảm bảo PHP đã bật extension PDO và PDO_MySQL
- Cấu hình session trong PHP
- Bảo mật: Thay đổi mật khẩu mặc định trong production
- Cấu hình BASE_URL trong `config/config.php` nếu cần

## License

MIT License

