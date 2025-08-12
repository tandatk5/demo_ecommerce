<?php
require_once __DIR__ . '/config/database.php';

echo "Test chức năng đặt hàng...\n";

try {
    // Kiểm tra cấu trúc bảng orders
    $stmt = $pdo->query("DESCRIBE orders");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Bảng orders có các cột:\n";
    foreach ($columns as $column) {
        echo "- {$column['Field']}: {$column['Type']}\n";
    }
    
    // Kiểm tra bảng order_items
    $stmt = $pdo->query("DESCRIBE order_items");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nBảng order_items có các cột:\n";
    foreach ($columns as $column) {
        echo "- {$column['Field']}: {$column['Type']}\n";
    }
    
    // Kiểm tra bảng cart_items
    $stmt = $pdo->query("DESCRIBE cart_items");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nBảng cart_items có các cột:\n";
    foreach ($columns as $column) {
        echo "- {$column['Field']}: {$column['Type']}\n";
    }
    
    echo "\nTest hoàn tất!\n";
    
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage() . "\n";
}
?>
