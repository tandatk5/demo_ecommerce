<?php
require_once 'config/database.php';

echo "<h2>Kiểm tra Database</h2>";

try {
    // Kiểm tra kết nối
    echo "<p>✅ Kết nối database thành công</p>";
    
    // Kiểm tra bảng products
    $stmt = $pdo->query("SHOW TABLES LIKE 'products'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Bảng 'products' tồn tại</p>";
        
        // Kiểm tra cấu trúc bảng products
        $stmt = $pdo->query("DESCRIBE products");
        $columns = $stmt->fetchAll();
        echo "<h3>Cấu trúc bảng products:</h3>";
        echo "<ul>";
        foreach ($columns as $column) {
            echo "<li>{$column['Field']} - {$column['Type']}</li>";
        }
        echo "</ul>";
        
        // Đếm số sản phẩm
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
        $count = $stmt->fetch();
        echo "<p>📊 Số sản phẩm: {$count['count']}</p>";
    } else {
        echo "<p>❌ Bảng 'products' không tồn tại</p>";
    }
    
    // Kiểm tra bảng categories
    $stmt = $pdo->query("SHOW TABLES LIKE 'categories'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Bảng 'categories' tồn tại</p>";
        
        // Đếm số danh mục
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
        $count = $stmt->fetch();
        echo "<p>📊 Số danh mục: {$count['count']}</p>";
    } else {
        echo "<p>❌ Bảng 'categories' không tồn tại</p>";
    }
    
    // Kiểm tra bảng product_images
    $stmt = $pdo->query("SHOW TABLES LIKE 'product_images'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Bảng 'product_images' tồn tại</p>";
        
        // Đếm số ảnh
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM product_images");
        $count = $stmt->fetch();
        echo "<p>📊 Số ảnh: {$count['count']}</p>";
    } else {
        echo "<p>❌ Bảng 'product_images' không tồn tại</p>";
    }
    
    // Kiểm tra bảng users
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Bảng 'users' tồn tại</p>";
        
        // Đếm số user
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $count = $stmt->fetch();
        echo "<p>📊 Số user: {$count['count']}</p>";
    } else {
        echo "<p>❌ Bảng 'users' không tồn tại</p>";
    }
    
    // Kiểm tra bảng cart_items (mới thêm)
    $stmt = $pdo->query("SHOW TABLES LIKE 'cart_items'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Bảng 'cart_items' tồn tại</p>";
        
        // Đếm số item trong giỏ hàng
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM cart_items");
        $count = $stmt->fetch();
        echo "<p>📊 Số item trong giỏ hàng: {$count['count']}</p>";
    } else {
        echo "<p>❌ Bảng 'cart_items' không tồn tại - Cần chạy file add_cart_table.sql</p>";
    }
    
    // Kiểm tra bảng orders
    $stmt = $pdo->query("SHOW TABLES LIKE 'orders'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Bảng 'orders' tồn tại</p>";
        
        // Đếm số đơn hàng
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
        $count = $stmt->fetch();
        echo "<p>📊 Số đơn hàng: {$count['count']}</p>";
    } else {
        echo "<p>❌ Bảng 'orders' không tồn tại</p>";
    }
    
    // Kiểm tra bảng order_details
    $stmt = $pdo->query("SHOW TABLES LIKE 'order_details'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Bảng 'order_details' tồn tại</p>";
        
        // Đếm số chi tiết đơn hàng
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM order_details");
        $count = $stmt->fetch();
        echo "<p>📊 Số chi tiết đơn hàng: {$count['count']}</p>";
    } else {
        echo "<p>❌ Bảng 'order_details' không tồn tại</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Lỗi: " . $e->getMessage() . "</p>";
}
?>
