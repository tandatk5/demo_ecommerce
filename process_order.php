<?php
session_start();
require_once __DIR__ . '/config/database.php';

header('Content-Type: application/json');

try {
    // Check request method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Get data from form
    $customer_name = trim($_POST['customer_name'] ?? '');
    $customer_email = trim($_POST['customer_email'] ?? '');
    $customer_phone = trim($_POST['customer_phone'] ?? '');
    $customer_address = trim($_POST['customer_address'] ?? '');
    $payment_method = $_POST['payment_method'] ?? 'cod';
    $order_notes = trim($_POST['order_notes'] ?? '');

    // Validate data
    if (empty($customer_name) || empty($customer_email) || empty($customer_phone) || empty($customer_address)) {
        throw new Exception('Please fill in all required information');
    }

    if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email');
    }

    // Validate phone number (basic validation)
    if (!preg_match('/^[0-9+\-\s()]{10,}$/', $customer_phone)) {
        throw new Exception('Invalid phone number');
    }

    // Validate name length
    if (strlen($customer_name) < 2 || strlen($customer_name) > 100) {
        throw new Exception('Name must be between 2-100 characters');
    }

    // Validate address length
    if (strlen($customer_address) < 10 || strlen($customer_address) > 500) {
        throw new Exception('Address must be between 10-500 characters');
    }

    // Determine user_id or session_id
    $user_id = null;
    $session_id = null;

    if (!empty($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    } else {
        $session_id = $_SESSION['cart_session_id'] ?? null;
    }

    if (!$user_id && !$session_id) {
        throw new Exception('Cart information not found');
    }

    // Get cart from database
    $cart_items = [];
    $subtotal = 0;

    if ($user_id) {
        $stmt = $pdo->prepare('
            SELECT ci.*, p.name, p.price, p.thumbnail, p.stock
            FROM cart_items ci 
            JOIN products p ON ci.product_id = p.id 
            WHERE ci.user_id = ?
        ');
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->prepare('
            SELECT ci.*, p.name, p.price, p.thumbnail, p.stock
            FROM cart_items ci 
            JOIN products p ON ci.product_id = p.id 
            WHERE ci.session_id = ?
        ');
        $stmt->execute([$session_id]);
    }
    
    $cart_items = $stmt->fetchAll();
    
    if (empty($cart_items)) {
        throw new Exception('Cart is empty');
    }

    // Check stock and calculate total
    foreach ($cart_items as $item) {
        if ($item['stock'] < $item['quantity']) {
            throw new Exception('Product ' . $item['name'] . ' only has ' . $item['stock'] . ' in stock');
        }
        $subtotal += $item['quantity'] * $item['price'];
    }



    $tax_amount = round($subtotal * 0.05, 2);
    $total_amount = $subtotal + $tax_amount;

    // Create order number
    $order_number = 'ORD' . date('Ymd') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

    // Begin transaction
    $pdo->beginTransaction();

    try {
        // Create order
        $stmt = $pdo->prepare('
            INSERT INTO orders (
                order_number, user_id, session_id, customer_name, customer_email, 
                customer_phone, customer_address, subtotal, tax_amount, total_amount, 
                payment_method, note
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        
        $stmt->execute([
            $order_number, $user_id, $session_id, $customer_name, $customer_email,
            $customer_phone, $customer_address, $subtotal, $tax_amount, $total_amount,
            $payment_method, $order_notes
        ]);

        $order_id = $pdo->lastInsertId();

        // Create order items
        $stmt = $pdo->prepare('
            INSERT INTO order_items (
                order_id, product_id, product_name, product_price, quantity, total_price
            ) VALUES (?, ?, ?, ?, ?, ?)
        ');

        foreach ($cart_items as $item) {
            $total_price = $item['quantity'] * $item['price'];
            $stmt->execute([
                $order_id, $item['product_id'], $item['name'], 
                $item['price'], $item['quantity'], $total_price
            ]);
        }

        // Update product stock
        $stmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
        foreach ($cart_items as $item) {
            $stmt->execute([$item['quantity'], $item['product_id']]);
        }

        // Delete cart after successful order creation
        if ($user_id) {
            $stmt = $pdo->prepare('DELETE FROM cart_items WHERE user_id = ?');
            $stmt->execute([$user_id]);
        } else {
            $stmt = $pdo->prepare('DELETE FROM cart_items WHERE session_id = ?');
            $stmt->execute([$session_id]);
        }

        // Commit transaction
        $pdo->commit();

        // Return success result
        echo json_encode([
            'success' => true,
            'message' => 'Order created successfully!',
            'order_number' => $order_number,
            'order_id' => $order_id,
            'total_amount' => $total_amount
        ]);

    } catch (Exception $e) {
        // Rollback on error
        $pdo->rollBack();
        throw new Exception('Error creating order: ' . $e->getMessage());
    } catch (PDOException $e) {
        // Rollback on database error
        $pdo->rollBack();
        throw new Exception('Database error: ' . $e->getMessage());
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
