<?php
session_start();
require_once __DIR__ . '/config/database.php';

// Chỉ chấp nhận POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Lấy dữ liệu từ request
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

// Validate dữ liệu
if ($product_id <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product or quantity']);
    exit;
}

try {
    // Lấy thông tin sản phẩm từ database
    $stmt = $pdo->prepare('SELECT id, name, price, thumbnail, stock FROM products WHERE id = ?');
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
    
    // Kiểm tra tồn kho
    if ($product['stock'] < $quantity) {
        echo json_encode(['success' => false, 'message' => 'Not enough stock available']);
        exit;
    }
    
    // Xác định user_id hoặc session_id
    $user_id = null;
    $session_id = null;
    
    if (!empty($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    } else {
        // Tạo session_id nếu chưa có
        if (empty($_SESSION['cart_session_id'])) {
            $_SESSION['cart_session_id'] = uniqid('cart_', true);
        }
        $session_id = $_SESSION['cart_session_id'];
    }
    
    // Kiểm tra sản phẩm đã có trong giỏ hàng chưa
    if ($user_id) {
        $stmt = $pdo->prepare('SELECT * FROM cart_items WHERE user_id = ? AND product_id = ?');
        $stmt->execute([$user_id, $product_id]);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM cart_items WHERE session_id = ? AND product_id = ?');
        $stmt->execute([$session_id, $product_id]);
    }
    
    $existing_item = $stmt->fetch();
    
    if ($existing_item) {
        // Cập nhật số lượng nếu sản phẩm đã có
        $new_quantity = $existing_item['quantity'] + $quantity;
        
        // Kiểm tra lại tồn kho
        if ($product['stock'] < $new_quantity) {
            echo json_encode(['success' => false, 'message' => 'Not enough stock available']);
            exit;
        }
        
        if ($user_id) {
            $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ?, updated_at = NOW() WHERE user_id = ? AND product_id = ?');
            $stmt->execute([$new_quantity, $user_id, $product_id]);
        } else {
            $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ?, updated_at = NOW() WHERE session_id = ? AND product_id = ?');
            $stmt->execute([$new_quantity, $session_id, $product_id]);
        }
    } else {
        // Thêm sản phẩm mới vào giỏ hàng
        if ($user_id) {
            $stmt = $pdo->prepare('INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)');
            $stmt->execute([$user_id, $product_id, $quantity]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO cart_items (session_id, product_id, quantity) VALUES (?, ?, ?)');
            $stmt->execute([$session_id, $product_id, $quantity]);
        }
    }
    
    // Tính tổng số sản phẩm trong giỏ hàng
    if ($user_id) {
        $stmt = $pdo->prepare('SELECT SUM(quantity) as total FROM cart_items WHERE user_id = ?');
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->prepare('SELECT SUM(quantity) as total FROM cart_items WHERE session_id = ?');
        $stmt->execute([$session_id]);
    }
    
    $result = $stmt->fetch();
    $total_items = $result['total'] ?? 0;
    
    echo json_encode([
        'success' => true, 
        'message' => 'Product added to cart successfully',
        'cart_count' => $total_items,
        'product_name' => $product['name']
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error adding product to cart: ' . $e->getMessage()]);
}
?> 