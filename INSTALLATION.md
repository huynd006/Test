# Hướng Dẫn Cài Đặt Website Bán Điện Thoại

## Yêu Cầu Hệ Thống

- PHP 7.4 trở lên
- MySQL 5.7 trở lên (hoặc MariaDB 10.2 trở lên)
- Apache/Nginx web server
- PDO extension cho PHP
- mbstring extension cho PHP

## Các Bước Cài Đặt

### 1. Cài Đặt Database

1. Tạo database MySQL:
```sql
CREATE DATABASE phone_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Import file SQL:
```bash
mysql -u root -p phone_store < database/schema.sql
```

Hoặc sử dụng phpMyAdmin để import file `database/schema.sql`

### 2. Cấu Hình Database

Chỉnh sửa file `config/database.php` với thông tin database của bạn:

```php
private $host = "localhost";
private $db_name = "phone_store";
private $username = "root";  // Thay đổi theo cấu hình của bạn
private $password = "";      // Thay đổi theo cấu hình của bạn
```

### 3. Cấu Hình Web Server

#### Apache

1. Đặt thư mục project vào thư mục `htdocs` (XAMPP) hoặc `www` (WAMP)
2. Đảm bảo file `.htaccess` được enable
3. Cấu hình virtual host (tùy chọn):

```apache
<VirtualHost *:80>
    ServerName phonestore.local
    DocumentRoot "D:/Nam2/Web/Test"
    <Directory "D:/Nam2/Web/Test">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx

Cấu hình server block:

```nginx
server {
    listen 80;
    server_name phonestore.local;
    root D:/Nam2/Web/Test;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### 4. Cấu Hình PHP

Đảm bảo các extension sau được bật trong `php.ini`:

```ini
extension=pdo_mysql
extension=mbstring
extension=openssl
```

### 5. Quyền Truy Cập Thư Mục

Đảm bảo web server có quyền đọc/ghi vào các thư mục:

```bash
chmod 755 public/images
chmod 755 config
```

### 6. Thêm Hình Ảnh Sản Phẩm

1. Đặt hình ảnh sản phẩm vào thư mục `public/images/`
2. Tên file hình ảnh phải khớp với tên trong database
3. Tạo file `no-image.jpg` làm hình ảnh mặc định (nếu sản phẩm không có hình ảnh)

### 7. Truy Cập Website

Mở trình duyệt và truy cập:
- `http://localhost/` (nếu đặt trong thư mục gốc)
- `http://localhost/Test/` (nếu đặt trong thư mục Test)
- `http://phonestore.local/` (nếu cấu hình virtual host)

## Tài Khoản Mặc Định

### Admin
- Username: `admin`
- Password: `admin123`

### Customer
- Username: `customer`
- Password: `customer123`

**Lưu ý:** Thay đổi mật khẩu mặc định trong production!

## Khắc Phục Sự Cố

### Lỗi Kết Nối Database

- Kiểm tra thông tin database trong `config/database.php`
- Đảm bảo MySQL đang chạy
- Kiểm tra quyền truy cập của user database

### Lỗi 404 Not Found

- Kiểm tra cấu hình web server
- Đảm bảo file `.htaccess` được enable
- Kiểm tra đường dẫn trong URL

### Lỗi Session

- Kiểm tra quyền ghi vào thư mục session
- Kiểm tra cấu hình session trong `php.ini`

### Lỗi Hiển Thị Hình Ảnh

- Kiểm tra đường dẫn hình ảnh
- Đảm bảo file hình ảnh tồn tại trong `public/images/`
- Kiểm tra quyền truy cập thư mục `public/images/`

## Cấu Trúc Thư Mục

```
/
├── config/           # Cấu hình
├── controllers/      # Controllers
├── models/          # Models
├── views/           # Views
├── public/          # Tài nguyên public
│   ├── css/        # CSS
│   ├── js/         # JavaScript
│   └── images/     # Hình ảnh
├── database/        # Database schema
├── index.php        # Entry point
└── .htaccess        # Apache configuration
```

## Hỗ Trợ

Nếu gặp vấn đề, vui lòng kiểm tra:
1. Logs của web server
2. Logs của PHP
3. Logs của MySQL
4. Console của trình duyệt (F12)

## License

MIT License











