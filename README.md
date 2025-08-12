# 🛒 Demo E-Commerce Website

Một website thương mại điện tử được xây dựng bằng PHP thuần với giao diện hiện đại và hệ thống quản trị hoàn chỉnh.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

## 📋 Mục lục

- [Tính năng](#-tính-năng)
- [Công nghệ sử dụng](#-công-nghệ-sử-dụng)
- [Cài đặt](#-cài-đặt)
- [Cấu hình](#-cấu-hình)
- [Sử dụng](#-sử-dụng)
- [Cấu trúc dự án](#-cấu-trúc-dự-án)
- [Database Schema](#-database-schema)
- [Screenshots](#-screenshots)
- [Roadmap](#-roadmap)
- [Đóng góp](#-đóng-góp)
- [Liên hệ](#-liên-hệ)

## ✨ Tính năng

### 🛍️ Frontend (Khách hàng)
- ✅ **Trang chủ**: Carousel slider, sản phẩm nổi bật, danh mục
- ✅ **Đăng ký/Đăng nhập**: Xác thực người dùng an toàn
- ✅ **Danh mục sản phẩm**: Hiển thị sản phẩm theo danh mục với filter
- ✅ **Chi tiết sản phẩm**: Thông tin chi tiết, đánh giá, sản phẩm tương tự
- ✅ **Giỏ hàng**: Quản lý sản phẩm trong giỏ
- ✅ **Trang cá nhân**: Quản lý thông tin cá nhân
- ✅ **Liên hệ**: Form liên hệ và bản đồ
- ✅ **Responsive Design**: Tương thích mọi thiết bị
- ✅ **Dark/Light Theme**: Chuyển đổi giao diện

### ⚙️ Backend (Quản trị)
- ✅ **Dashboard**: Thống kê tổng quan với biểu đồ
- ✅ **Quản lý danh mục**: Thêm, sửa, xóa danh mục sản phẩm
- ✅ **Quản lý sản phẩm**: CRUD sản phẩm với upload nhiều ảnh
- ✅ **Upload ảnh**: Hỗ trợ thumbnail và ảnh chi tiết
- ✅ **Role-based Access**: Phân quyền admin/user
- 🚧 **Quản lý đơn hàng**: Đang phát triển
- 🚧 **Quản lý người dùng**: Đang phát triển

## 🛠️ Công nghệ sử dụng

### Backend
- **PHP 7.4+**: Server-side scripting
- **MySQL**: Cơ sở dữ liệu
- **PDO**: Database abstraction layer

### Frontend
- **HTML5 & CSS3**: Markup và styling
- **Bootstrap 5**: CSS framework
- **JavaScript & jQuery**: Client-side scripting
- **Bootstrap Icons**: Icon library
- **Slick Carousel**: Image slider
- **Toastr**: Notification system

### Admin Panel
- **SB Admin 2**: Professional admin template
- **Chart.js**: Data visualization
- **DataTables**: Advanced tables

## 🚀 Cài đặt

### Yêu cầu hệ thống
- PHP 7.4 hoặc cao hơn
- MySQL 5.7 hoặc cao hơn
- Apache/Nginx web server
- XAMPP/WAMP/LAMP (khuyến nghị cho development)

### Các bước cài đặt

1. **Clone repository**
   ```bash
   git clone https://github.com/yourusername/demo_ecommerce.git
   cd demo_ecommerce
   ```

2. **Cài đặt với XAMPP**
   - Tải và cài đặt [XAMPP](https://www.apachefriends.org/download.html)
   - Copy thư mục dự án vào `C:\xampp\htdocs\`
   - Khởi động Apache và MySQL từ XAMPP Control Panel

3. **Tạo cơ sở dữ liệu**
   - Truy cập http://localhost/phpmyadmin
   - Tạo database mới tên `demo`
   - Import file SQL (nếu có) hoặc tạo các bảng theo schema bên dưới

4. **Cấu hình database**
   - Mở file `config/database.php`
   - Cập nhật thông tin kết nối database:
   ```php
   $host = 'localhost';
   $db   = 'demo';
   $user = 'root';
   $pass = '';
   ```

5. **Cấu hình URL**
   - Mở file `config/app.php`
   - Cập nhật APP_URL:
   ```php
   define('APP_URL', 'http://localhost/demo_ecommerce');
   ```

6. **Truy cập website**
   - Frontend: http://localhost/demo_ecommerce
   - Admin Panel: http://localhost/demo_ecommerce/admin

## ⚙️ Cấu hình

### Tài khoản mặc định
Tạo tài khoản admin đầu tiên:
```sql
INSERT INTO users (name, email, phone, password, role) 
VALUES ('Admin', 'admin@demo.com', '0123456789', 
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
        'admin');
-- Password: password
```

### Cấu hình upload ảnh
- Thư mục upload: `assets/images/product-images/`
- Định dạng hỗ trợ: JPG, PNG, GIF
- Kích thước tối đa: 5MB (có thể thay đổi trong PHP config)

## 📖 Sử dụng

### Dành cho khách hàng
1. **Đăng ký tài khoản** tại trang Register
2. **Đăng nhập** để sử dụng đầy đủ tính năng
3. **Duyệt sản phẩm** theo danh mục hoặc trang chủ
4. **Xem chi tiết** sản phẩm và thêm vào giỏ hàng
5. **Quản lý tài khoản** trong trang Profile

### Dành cho admin
1. **Đăng nhập** với tài khoản admin
2. **Quản lý danh mục**: Tạo, sửa, xóa danh mục sản phẩm
3. **Quản lý sản phẩm**: Thêm sản phẩm mới với ảnh và thông tin chi tiết
4. **Xem thống kê** trên Dashboard
5. **Upload ảnh**: Hỗ trợ thumbnail và nhiều ảnh chi tiết

## 📁 Cấu trúc dự án

```
demo_ecommerce/
├── 📁 admin/                    # Admin panel
│   ├── 📁 categories/           # Quản lý danh mục
│   ├── 📁 products/             # Quản lý sản phẩm
│   ├── 📁 css/                  # Admin styles
│   ├── 📁 js/                   # Admin scripts
│   └── 📁 vendor/               # Admin template libraries
├── 📁 assets/                   # Frontend assets
│   ├── 📁 css/                  # Stylesheets
│   ├── 📁 js/                   # JavaScript files
│   ├── 📁 images/               # Images và product photos
│   └── 📁 plugins/              # Third-party plugins
├── 📁 config/                   # Configuration files
│   ├── 📄 database.php          # Database connection
│   └── 📄 app.php               # App configuration
├── 📄 index.php                 # Homepage
├── 📄 header.php                # Site header
├── 📄 footer.php                # Site footer
├── 📄 authentication-login.php  # Login page
├── 📄 authentication-register.php # Register page
├── 📄 product-details.php       # Product details
├── 📄 categories.php            # Category listing
├── 📄 cart.php                  # Shopping cart
├── 📄 contact-us.php            # Contact page
├── 📄 account-profile.php       # User profile
└── 📄 README.md                 # This file
```

## 🗄️ Database Schema

### Bảng `users`
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Bảng `categories`
```sql
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Bảng `products`
```sql
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category_id INT,
    thumbnail VARCHAR(255),
    stock INT DEFAULT 0,
    descriptions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);
```

## 📱 Screenshots

### Frontend
![Homepage](screenshots/homepage.png)
*Trang chủ với carousel và sản phẩm nổi bật*

![Product Details](screenshots/product-details.png)
*Trang chi tiết sản phẩm với gallery ảnh*

### Admin Panel
![Admin Dashboard](screenshots/admin-dashboard.png)
*Dashboard với thống kê và biểu đồ*

![Product Management](screenshots/product-management.png)
*Quản lý sản phẩm với bảng dữ liệu*

## 🛣️ Roadmap

### Version 2.0 (Sắp tới)
- [ ] Hệ thống giỏ hàng hoàn chỉnh
- [ ] Tích hợp payment gateway
- [ ] Quản lý đơn hàng
- [ ] Email notifications
- [ ] Advanced search & filtering

### Version 3.0 (Tương lai)
- [ ] REST API
- [ ] Multi-vendor support
- [ ] Mobile app
- [ ] Advanced analytics
- [ ] SEO optimization

## 🤝 Đóng góp

Chúng tôi hoan nghênh mọi đóng góp! Để đóng góp:

1. Fork dự án
2. Tạo feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Mở Pull Request

### Coding Standards
- Sử dụng PSR-4 autoloading
- Comment code bằng tiếng Việt hoặc tiếng Anh
- Tuân thủ PHP coding standards
- Test trước khi submit PR

## 📄 License

Dự án này được phân phối dưới MIT License. Xem file `LICENSE` để biết thêm chi tiết.

## 📞 Liên hệ

- **Email**: your.email@example.com
- **GitHub**: [@yourusername](https://github.com/yourusername)
- **Website**: https://yourwebsite.com

---

## 🙏 Acknowledgments

- [Bootstrap](https://getbootstrap.com/) - CSS Framework
- [SB Admin 2](https://startbootstrap.com/theme/sb-admin-2) - Admin Template
- [Bootstrap Icons](https://icons.getbootstrap.com/) - Icon Library
- [Slick Carousel](https://kenwheeler.github.io/slick/) - Image Slider
- [Chart.js](https://www.chartjs.org/) - Charts Library

---

⭐ **Nếu dự án này hữu ích, hãy cho chúng tôi một star!** ⭐