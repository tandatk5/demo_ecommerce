<?php
require_once __DIR__ . '/../config/database.php';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['new_status'];
    $payment_status = $_POST['payment_status'];
    
    try {
        $stmt = $pdo->prepare('UPDATE orders SET status = ?, payment_status = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$new_status, $payment_status, $order_id]);
        
        $success_message = 'Order status updated successfully!';
    } catch (Exception $e) {
        $error_message = 'Error updating: ' . $e->getMessage();
    }
}

// Get orders list
try {
    $stmt = $pdo->query('
        SELECT o.*, u.name, u.email as user_email
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC
    ');
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error_message = 'Error getting orders list: ' . $e->getMessage();
    $orders = [];
}
?>

        <?php include '../admin_header.php'; ?>
                
                <div class="container-fluid">
                    <h1 class="h3 mb-2 text-gray-800">Order Management</h1>
                    <p class="mb-4">Manage all orders in the system</p>

                    <?php if (isset($success_message)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $success_message; ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $error_message; ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Orders List</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="ordersTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Order Number</th>
                                            <th>Customer</th>
                                            <th>Total Amount</th>
                                            <th>Status</th>
                                            <th>Payment</th>
                                            <th>Created Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td><?php echo $order['id']; ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong><br>
                                                    <small><?php echo htmlspecialchars($order['customer_email']); ?></small><br>
                                                    <small><?php echo htmlspecialchars($order['customer_phone']); ?></small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-success">
                                                    <?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VND
                                                </span>
                                            </td>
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
                                            <td>
                                                <span class="badge badge-<?php 
                                                    echo $order['payment_status'] === 'paid' ? 'success' : 
                                                         ($order['payment_status'] === 'failed' ? 'danger' : 'warning'); 
                                                ?>">
                                                    <?php echo ucfirst($order['payment_status'] ?? 'pending'); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                            <td>
                                                <button class="btn btn-info btn-sm" onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                                    <i class="fas fa-eye"></i> View
                                                </button>
                                                <button class="btn btn-warning btn-sm" onclick="editOrderStatus(<?php echo $order['id']; ?>, '<?php echo $order['status']; ?>', '<?php echo $order['payment_status']; ?>')">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php include '../admin_footer.php'; ?>
        </div>
    </div>

    <!-- Modal View Order Details -->
    <div class="modal fade" id="orderDetailsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Order Details</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="orderDetailsContent">
                    <!-- Content will be loaded via AJAX -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Update Order Status -->
    <div class="modal fade" id="editOrderStatusModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Order Status</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="order_id" id="editOrderId">
                        
                        <div class="form-group">
                            <label>Order Status:</label>
                            <select name="new_status" class="form-control" required>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="shipped">Shipped</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Payment Status:</label>
                            <select name="payment_status" class="form-control" required>
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="failed">Failed</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../js/sb-admin-2.min.js"></script>
    <script src="../vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <script>
        // Initialize DataTable after page and scripts are loaded (avoid layout shift due to scripts not ready)
        window.addEventListener('load', function() {
            if (window.jQuery && $('#ordersTable').length) {
                $('#ordersTable').DataTable({
                    language: { url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Vietnamese.json" }
                });
            }
        });

        function viewOrderDetails(orderId) {
            $.get('get_order_details.php', {order_id: orderId}, function(data) {
                $('#orderDetailsContent').html(data);
                $('#orderDetailsModal').modal('show');
            });
        }

        function editOrderStatus(orderId, currentStatus, currentPaymentStatus) {
            $('#editOrderId').val(orderId);
            $('select[name="new_status"]').val(currentStatus);
            $('select[name="payment_status"]').val(currentPaymentStatus);
            $('#editOrderStatusModal').modal('show');
        }
    </script>
</body>
</html>
