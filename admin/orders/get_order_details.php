<?php
require_once __DIR__ . '/../../config/database.php';

if (!isset($_GET['order_id'])) {
    exit('Order ID required');
}

$order_id = $_GET['order_id'];

try {
    // Get order information
    $stmt = $pdo->prepare('
        SELECT o.*, u.name, u.email as user_email
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        WHERE o.id = ?
    ');
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        exit('Order not found');
    }
    
    // Get order items details
    $stmt = $pdo->prepare('
        SELECT oi.*, p.thumbnail
        FROM order_items oi
        LEFT JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ');
    $stmt->execute([$order_id]);
    $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    exit('Error: ' . $e->getMessage());
}
?>

<div class="row">
    <div class="col-md-6">
        <h6 class="font-weight-bold">Order Information</h6>
        <table class="table table-sm">
            <tr>
                <td><strong>Order Number:</strong></td>
                <td><?php echo htmlspecialchars($order['order_number']); ?></td>
            </tr>
            <tr>
                <td><strong>Order Date:</strong></td>
                <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
            </tr>
            <tr>
                <td><strong>Status:</strong></td>
                <td>
                    <span class="badge badge-<?php 
                        echo $order['status'] === 'delivered' ? 'success' : 
                             ($order['status'] === 'shipped' ? 'info' : 
                             ($order['status'] === 'confirmed' ? 'warning' : 
                             ($order['status'] === 'cancelled' ? 'danger' : 'secondary'))); 
                    ?>">
                        <?php echo ucfirst($order['status'] ?? 'pending'); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <td><strong>Payment:</strong></td>
                <td>
                    <span class="badge badge-<?php 
                        echo $order['payment_status'] === 'paid' ? 'success' : 
                             ($order['payment_status'] === 'failed' ? 'danger' : 'warning'); 
                    ?>">
                        <?php echo ucfirst($order['payment_status'] ?? 'pending'); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <td><strong>Payment Method:</strong></td>
                <td><?php echo ucfirst($order['payment_method'] ?? 'cod'); ?></td>
            </tr>
        </table>
    </div>
    
    <div class="col-md-6">
        <h6 class="font-weight-bold">Customer Information</h6>
        <table class="table table-sm">
            <tr>
                <td><strong>Name:</strong></td>
                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
            </tr>
            <tr>
                <td><strong>Email:</strong></td>
                <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
            </tr>
            <tr>
                <td><strong>Phone:</strong></td>
                <td><?php echo htmlspecialchars($order['customer_phone']); ?></td>
            </tr>
            <tr>
                <td><strong>Address:</strong></td>
                <td><?php echo htmlspecialchars($order['customer_address']); ?></td>
            </tr>
            <?php if ($order['user_id']): ?>
            <tr>
                <td><strong>User Account:</strong></td>
                <td><?php echo htmlspecialchars($order['user_email']); ?></td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php if ($order['notes']): ?>
<div class="row mt-3">
    <div class="col-12">
        <h6 class="font-weight-bold">Notes</h6>
        <p class="text-muted"><?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
    </div>
</div>
<?php endif; ?>

<div class="row mt-3">
    <div class="col-12">
        <h6 class="font-weight-bold">Order Items</h6>
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <?php if ($item['thumbnail']): ?>
                                <img src="../../assets/images/product-images/<?php echo htmlspecialchars($item['thumbnail']); ?>" 
                                     width="50" height="50" class="mr-2" alt="Product">
                                <?php endif; ?>
                                <span><?php echo htmlspecialchars($item['product_name']); ?></span>
                            </div>
                        </td>
                        <td><?php echo number_format($item['price'], 0, ',', '.'); ?> VND</td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> VND</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Subtotal:</strong></td>
                        <td><strong><?php echo number_format($order['subtotal'], 0, ',', '.'); ?> VND</strong></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Tax:</strong></td>
                        <td><strong><?php echo number_format($order['tax_amount'], 0, ',', '.'); ?> VND</strong></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Total:</strong></td>
                        <td><strong class="text-success"><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VND</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
