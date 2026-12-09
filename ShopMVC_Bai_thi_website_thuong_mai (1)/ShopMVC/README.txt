HƯỚNG DẪN CHẠY WEBSITE QUẢN LÝ SẢN PHẨM

1. Giải nén thư mục ShopMVC vào:
   C:\xampp\htdocs\

2. Mở XAMPP Control Panel, bật Apache và MySQL.

3. Mở trình duyệt:
   http://localhost/phpmyadmin

4. Chọn Import, chọn file shop_db.sql trong thư mục ShopMVC và nhấn Import/Go.
   File SQL tạo database shop_db, 3 danh mục và 5 sản phẩm mẫu.

5. Kiểm tra thông tin kết nối trong config/database.php:
   Host: localhost
   Database: shop_db
   Username: root
   Password: (để trống theo cấu hình XAMPP mặc định)

6. Mở website:
   http://localhost/ShopMVC/

CHỨC NĂNG ĐÃ CÓ
- Thêm sản phẩm với dropdown danh mục lấy từ database.
- Hiển thị danh sách sản phẩm và tên danh mục bằng INNER JOIN.
- Lọc sản phẩm theo danh mục.
- Xóa sản phẩm.
- Dùng PHP thuần theo mô hình MVC, PDO và Bootstrap 5.
- Có kiểm tra dữ liệu, prepared statements và CSRF token.

CẤU TRÚC
ShopMVC/
  index.php
  config/database.php
  models/Product.php
  controllers/ProductController.php
  views/products.php
  shop_db.sql
  README.txt

LƯU Ý
- Máy cần bật Apache và MySQL khi chạy.
- Giao diện dùng Bootstrap CDN nên cần kết nối Internet để tải CSS/JS.
- Nếu MySQL của bạn có mật khẩu root, hãy cập nhật biến $password trong config/database.php.
