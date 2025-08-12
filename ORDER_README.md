# Hướng Dẫn Sử Dụng Chức Năng Order

## Tổng Quan
Chức năng order cho phép người dùng đặt hàng từ giỏ hàng với form xác nhận đầy đủ thông tin.

## Các File Đã Tạo/Cập Nhật

### 1. `process_order.php` (File mới)
- Xử lý việc tạo order từ giỏ hàng
- Validate dữ liệu đầu vào
- Lưu order vào database
- Cập nhật stock sản phẩm
- Xóa giỏ hàng sau khi đặt hàng thành công

### 2. `cart.php` (Đã cập nhật)
- Thêm nút "Place Order"
- Thêm modal xác nhận order
- Thêm modal thông báo thành công
- Thêm JavaScript xử lý order

### 3. `authentication-login.php` (Đã cập nhật)
- Lưu thêm thông tin user vào session

## Cách Hoạt Động

### 1. Khi nhấn nút "Place Order"
- Hiển thị modal xác nhận với thông tin:
  - Tóm tắt đơn hàng (sản phẩm, giá, số lượng, tổng)
  - Form thông tin khách hàng
  - Phương thức thanh toán

### 2. Tự động điền thông tin
- Nếu đã đăng nhập: tự động điền tên, email, số điện thoại
- Nếu chưa đăng nhập: cần nhập đầy đủ thông tin

### 3. Validation
- Kiểm tra thông tin bắt buộc
- Validate format email
- Validate số điện thoại
- Kiểm tra stock sản phẩm

### 4. Xử lý order
- Tạo order trong database
- Tạo order items
- Cập nhật stock sản phẩm
- Xóa giỏ hàng
- Hiển thị thông báo thành công

## Cấu Trúc Database

### Bảng `orders`
- `id`: ID đơn hàng
- `order_number`: Mã đơn hàng (tự động tạo)
- `user_id`: ID người dùng (nếu đã đăng nhập)
- `session_id`: Session ID (nếu chưa đăng nhập)
- `customer_name`: Tên khách hàng
- `customer_email`: Email khách hàng
- `customer_phone`: Số điện thoại
- `customer_address`: Địa chỉ giao hàng
- `subtotal`: Tổng tiền hàng
- `tax_amount`: Thuế (5%)
- `total_amount`: Tổng tiền cuối cùng
- `payment_method`: Phương thức thanh toán
- `status`: Trạng thái đơn hàng
- `payment_status`: Trạng thái thanh toán

### Bảng `order_items`
- `id`: ID item
- `order_id`: ID đơn hàng
- `product_id`: ID sản phẩm
- `product_name`: Tên sản phẩm
- `product_price`: Giá sản phẩm
- `quantity`: Số lượng
- `total_price`: Tổng tiền item

## Tính Năng Bảo Mật

1. **Validate dữ liệu**: Kiểm tra format email, số điện thoại
2. **Kiểm tra stock**: Đảm bảo sản phẩm còn đủ trong kho
3. **Transaction**: Sử dụng database transaction để đảm bảo tính nhất quán
4. **Session management**: Xử lý cả user đã đăng nhập và chưa đăng nhập

## Giao Diện

### Modal Xác Nhận Order
- Hiển thị tóm tắt đơn hàng
- Form thông tin khách hàng
- Nút xác nhận và hủy

### Modal Thành Công
- Thông báo đặt hàng thành công
- Hiển thị mã đơn hàng
- Nút tiếp tục mua sắm

## Xử Lý Lỗi

1. **Giỏ hàng trống**: Hiển thị thông báo lỗi
2. **Thông tin không hợp lệ**: Validate và hiển thị lỗi cụ thể
3. **Lỗi database**: Rollback transaction và hiển thị lỗi
4. **Lỗi kết nối**: Hiển thị thông báo lỗi mạng

## Tùy Chỉnh

### Thay đổi thuế
- Sửa giá trị `0.05` trong `process_order.php` và JavaScript

### Thay đổi phương thức thanh toán
- Sửa options trong select `paymentMethod`

### Thay đổi thông báo
- Sửa text trong các modal và thông báo

## Lưu Ý

1. **Stock management**: Hệ thống sẽ tự động cập nhật stock sau khi đặt hàng
2. **Session cleanup**: Giỏ hàng sẽ được xóa sau khi đặt hàng thành công
3. **Order number**: Mã đơn hàng được tạo tự động theo format `ORD + YYYYMMDD + 4 số ngẫu nhiên`
4. **Email confirmation**: Có thể thêm chức năng gửi email xác nhận sau này

