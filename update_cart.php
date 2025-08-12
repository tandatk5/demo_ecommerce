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
$action = $_POST['action'] ?? '';
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

// Validate dữ liệu
if ($action === '' || $product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    exit;
}

// Xác định user_id hoặc session_id
$user_id = null;
$session_id = null;

if (!empty($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $session_id = $_SESSION['cart_session_id'] ?? null;
}

if (!$user_id && !$session_id) {
    echo json_encode(['success' => false, 'message' => 'No cart session found']);
    exit;
}

try {
    if ($action === 'update') {
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        
        if ($quantity <= 0) {
            echo json_encode(['success' => false, 'message' => 'Quantity must be greater than 0']);
            exit;
        }
        
        // Cập nhật số lượng trong database
        if ($user_id) {
            $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ?, updated_at = NOW() WHERE user_id = ? AND product_id = ?');
            $stmt->execute([$quantity, $user_id, $product_id]);
        } else {
            $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ?, updated_at = NOW() WHERE session_id = ? AND product_id = ?');
            $stmt->execute([$quantity, $session_id, $product_id]);
        }
        
    } elseif ($action === 'delete') {
        // Xóa sản phẩm khỏi giỏ hàng
        if ($user_id) {
            $stmt = $pdo->prepare('DELETE FROM cart_items WHERE user_id = ? AND product_id = ?');
            $stmt->execute([$user_id, $product_id]);
        } else {
            $stmt = $pdo->prepare('DELETE FROM cart_items WHERE session_id = ? AND product_id = ?');
            $stmt->execute([$session_id, $product_id]);
        }
    }
    
    // Tính toán lại tổng tiền từ database
    if ($user_id) {
        $stmt = $pdo->prepare('
            SELECT SUM(ci.quantity * p.price) as subtotal, SUM(ci.quantity) as cart_count 
            FROM cart_items ci 
            JOIN products p ON ci.product_id = p.id 
            WHERE ci.user_id = ?
        ');
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->prepare('
            SELECT SUM(ci.quantity * p.price) as subtotal, SUM(ci.quantity) as cart_count 
            FROM cart_items ci 
            JOIN products p ON ci.product_id = p.id 
            WHERE ci.session_id = ?
        ');
        $stmt->execute([$session_id]);
    }
    
    $result = $stmt->fetch();
    $subtotal = $result['subtotal'] ?? 0;
    $cart_count = $result['cart_count'] ?? 0;
    
    $tax_fee = round($subtotal * 0.05, 2);
    $total = $subtotal + $tax_fee;
    
    echo json_encode([
        'success' => true,
        'message' => $action === 'update' ? 'Cart updated successfully' : 'Product removed from cart',
        'cart_count' => $cart_count,
        'subtotal' => $subtotal,
        'tax_fee' => $tax_fee,
        'total' => $total
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error processing cart operation: ' . $e->getMessage()]);
}
?>
