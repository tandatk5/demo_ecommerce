<?php
require_once __DIR__ . '/../config/database.php';

// Handle user status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user_status'])) {
    $user_id = $_POST['user_id'];
    $new_status = $_POST['new_status'];
    
    try {
        $stmt = $pdo->prepare('UPDATE users SET status = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$new_status, $user_id]);
        
        $success_message = 'User status updated successfully!';
    } catch (Exception $e) {
        $error_message = 'Error updating: ' . $e->getMessage();
    }
}

// Handle user deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $user_id = $_POST['user_id'];
    
    try {
        // Check if user has orders
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE user_id = ?');
        $stmt->execute([$user_id]);
        $order_count = $stmt->fetchColumn();
        
        if ($order_count > 0) {
            $error_message = 'Cannot delete user with existing orders!';
        } else {
            // Delete cart_items first
            $stmt = $pdo->prepare('DELETE FROM cart_items WHERE user_id = ?');
            $stmt->execute([$user_id]);
            
            // Delete user
            $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$user_id]);
            
            $success_message = 'User deleted successfully!';
        }
    } catch (Exception $e) {
        $error_message = 'Error deleting: ' . $e->getMessage();
    }
}

// Get users list
try {
    $stmt = $pdo->query('
        SELECT u.*, 
               COUNT(o.id) as order_count,
               SUM(o.total_amount) as total_spent
        FROM users u 
        LEFT JOIN orders o ON u.id = o.user_id 
        GROUP BY u.id 
        ORDER BY u.id DESC
    ');
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error_message = 'Error getting users list: ' . $e->getMessage();
    $users = [];
}
?>

        <?php include '../admin_header.php'; ?>
                
                <div class="container-fluid">
                    <h1 class="h3 mb-2 text-gray-800">User Management</h1>
                    <p class="mb-4">Manage all users in the system</p>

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
                            <h6 class="m-0 font-weight-bold text-primary">Users List</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="usersTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Information</th>
                                            <th>Contact</th>
                                            <th>Orders</th>
                                            <th>Status</th>
                                            <th>Created Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td><?php echo $user['id']; ?></td>
                                            <td>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($user['name']); ?></strong><br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($user['name'] ?? 'N/A'); ?></strong><br>
                                                    <small><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></small>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <span class="badge badge-info"><?php echo $user['order_count']; ?> orders</span><br>
                                                    <small><?php echo number_format($user['total_spent'] ?? 0, 0, ',', '.'); ?> VND</small>
                                                </div>
                                            </td>
                                            <td>
                                                <?php $status = $user['status'] ?? 'active'; ?>
                                                <span class="badge badge-<?php 
                                                    echo $status === 'active' ? 'success' : 
                                                        ($status === 'inactive' ? 'warning' : 'danger'); 
                                                ?>">
                                                    <?php echo ucfirst($status); ?>
                                                </span>
                                            </td>
                                            <td><?php echo isset($user['created_at']) ? date('d/m/Y H:i', strtotime($user['created_at'])) : 'N/A'; ?></td>
                                            <td>
                                                <button class="btn btn-info btn-sm" onclick="viewUserDetails(<?php echo $user['id']; ?>)">
                                                    <i class="fas fa-eye"></i> View
                                                </button>
                                                <button class="btn btn-warning btn-sm" onclick="editUserStatus(<?php echo $user['id']; ?>, '<?php echo $status; ?>')">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <?php if ($user['order_count'] == 0): ?>
                                                <button class="btn btn-danger btn-sm" onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['name']); ?>')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                                <?php endif; ?>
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

    <!-- Modal View User Details -->
    <div class="modal fade" id="userDetailsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">User Details</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="userDetailsContent">
                    <!-- Content will be loaded via AJAX -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Update User Status -->
    <div class="modal fade" id="editUserStatusModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update User Status</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="editUserId">
                        
                        <div class="form-group">
                            <label>Status:</label>
                            <select name="new_status" class="form-control" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="banned">Banned</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" name="update_user_status" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Confirm Delete User -->
    <div class="modal fade" id="deleteUserModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="deleteUserId">
                        <p>Are you sure you want to delete user <strong id="deleteUserName"></strong>?</p>
                        <p class="text-danger">This action cannot be undone!</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="delete_user" class="btn btn-danger">Delete</button>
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
        $(document).ready(function() {
            $('#usersTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Vietnamese.json"
                }
            });
        });

        function viewUserDetails(userId) {
            $.get('get_user_details.php', {user_id: userId}, function(data) {
                $('#userDetailsContent').html(data);
                $('#userDetailsModal').modal('show');
            });
        }

        function editUserStatus(userId, currentStatus) {
            $('#editUserId').val(userId);
            $('select[name="new_status"]').val(currentStatus);
            $('#editUserStatusModal').modal('show');
        }

        function deleteUser(userId, username) {
            $('#deleteUserId').val(userId);
            $('#deleteUserName').text(username);
            $('#deleteUserModal').modal('show');
        }
    </script>
</body>
</html>
