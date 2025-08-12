<?php
session_start();
require_once __DIR__ . '/config/database.php';

// Chỉ chạy khi user đã đăng nhập và có session cart
if (!empty($_SESSION['user_id']) && !empty($_SESSION['cart_session_id'])) {
    try {
        $user_id = $_SESSION['user_id'];
        $session_id = $_SESSION['cart_session_id'];
        
        // Lấy giỏ hàng từ session
        $stmt = $pdo->prepare('SELECT * FROM cart_items WHERE session_id = ?');
        $stmt->execute([$session_id]);
        $session_cart = $stmt->fetchAll();
        
        foreach ($session_cart as $item) {
            // Kiểm tra xem sản phẩm đã có trong user cart chưa
            $stmt = $pdo->prepare('SELECT * FROM cart_items WHERE user_id = ? AND product_id = ?');
            $stmt->execute([$user_id, $item['product_id']]);
            $existing_item = $stmt->fetch();
            
            if ($existing_item) {
                // Cập nhật số lượng
                $new_quantity = $existing_item['quantity'] + $item['quantity'];
                $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ?, updated_at = NOW() WHERE user_id = ? AND product_id = ?');
                $stmt->execute([$new_quantity, $user_id, $item['product_id']]);
            } else {
                // Thêm mới vào user cart
                $stmt = $pdo->prepare('INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)');
                $stmt->execute([$user_id, $item['product_id'], $item['quantity']]);
            }
        }
        
        // Xóa giỏ hàng session
        $stmt = $pdo->prepare('DELETE FROM cart_items WHERE session_id = ?');
        $stmt->execute([$session_id]);
        
        // Xóa session_id
        unset($_SESSION['cart_session_id']);
        
    } catch (Exception $e) {
        // Log error nếu cần
        error_log('Error merging cart: ' . $e->getMessage());
    }
}
?>

