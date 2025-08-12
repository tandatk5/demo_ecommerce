<?php
require_once __DIR__ . '/../../config/database.php';

if (!isset($_GET['user_id'])) {
    exit('User ID required');
}

$user_id = $_GET['user_id'];

try {
    // Get user information
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        exit('User not found');
    }
    
    // Get user's order list
    $stmt = $pdo->prepare('
        SELECT o.*, COUNT(oi.id) as item_count
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
    ');
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get overall statistics
    $stmt = $pdo->prepare('
        SELECT 
            COUNT(*) as total_orders,
            SUM(total_amount) as total_spent,
            AVG(total_amount) as avg_order_value,
            MIN(created_at) as first_order,
            MAX(created_at) as last_order
        FROM orders 
        WHERE user_id = ?
    ');
    $stmt->execute([$user_id]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    exit('Error: ' . $e->getMessage());
}
?>

<div class="row">
    <div class="col-md-6">
        <h6 class="font-weight-bold">Basic Information</h6>
        <table class="table table-sm">
            <tr>
                <td><strong>ID:</strong></td>
                <td><?php echo $user['id']; ?></td>
            </tr>
            <tr>
                <td><strong>Name:</strong></td>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
            </tr>
            <tr>
                <td><strong>Email:</strong></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
            </tr>
            <tr>
                <td><strong>Full Name:</strong></td>
                <td><?php echo htmlspecialchars($user['name'] ?? 'N/A'); ?></td>
            </tr>
            <tr>
                <td><strong>Phone:</strong></td>
                <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
            </tr>
            <tr>
                <td><strong>Address:</strong></td>
                <td><?php echo htmlspecialchars($user['address'] ?? 'N/A'); ?></td>
            </tr>
        </table>
    </div>
    
    <div class="col-md-6">
        <h6 class="font-weight-bold">Account Information</h6>
        <table class="table table-sm">
            <tr>
                <td><strong>Status:</strong></td>
                <td>
                    <?php $status = $user['status'] ?? 'active'; ?>
                    <span class="badge badge-<?php 
                        echo $status === 'active' ? 'success' : 
                            ($status === 'inactive' ? 'warning' : 'danger'); 
                    ?>">
                        <?php echo ucfirst($status); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <td><strong>Created Date:</strong></td>
                <td><?php echo isset($user['created_at']) ? date('d/m/Y H:i', strtotime($user['created_at'])) : 'N/A'; ?></td>
            </tr>
            <tr>
                <td><strong>Last Updated:</strong></td>
                <td><?php echo isset($user['updated_at']) && $user['updated_at'] ? date('d/m/Y H:i', strtotime($user['updated_at'])) : 'N/A'; ?></td>
            </tr>
            <tr>
                <td><strong>Role:</strong></td>
                <td><?php echo ucfirst($user['role'] ?? 'user'); ?></td>
            </tr>
        </table>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <h6 class="font-weight-bold">Shopping Statistics</h6>
        <div class="row">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h4><?php echo $stats['total_orders']; ?></h4>
                        <small>Total Orders</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h4><?php echo number_format($stats['total_spent'] ?? 0, 0, ',', '.'); ?> VND</h4>
                        <small>Total Spent</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h4><?php echo number_format($stats['avg_order_value'] ?? 0, 0, ',', '.'); ?> VND</h4>
                        <small>Average Order Value</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h4><?php echo $stats['first_order'] ? date('d/m/Y', strtotime($stats['first_order'])) : 'N/A'; ?></h4>
                        <small>First Order</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($orders)): ?>
<div class="row mt-3">
    <div class="col-12">
        <h6 class="font-weight-bold">Order History</h6>
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Order Date</th>
                        <th>Items Count</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Payment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                        <td><?php echo $order['item_count']; ?></td>
                        <td><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VND</td>
                        <td>
                            <span class="badge badge-<?php 
                                echo $order['status'] === 'completed' ? 'success' : 
                                    ($order['status'] === 'processing' ? 'warning' : 'secondary'); 
                            ?>">
                                <?php echo ucfirst($order['status'] ?? 'pending'); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-<?php 
                                echo $order['payment_status'] === 'paid' ? 'success' : 
                                    ($order['payment_status'] === 'failed' ? 'danger' : 'warning'); 
                            ?>">
                                <?php echo ucfirst($order['payment_status'] ?? 'pending'); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php else: ?>
<div class="row mt-3">
    <div class="col-12">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> This user has no orders yet.
        </div>
    </div>
</div>
<?php endif; ?>
