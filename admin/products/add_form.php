<?php include '../admin_header.php'; ?>
<?php
require_once '../../config/database.php';
// Lấy danh mục để chọn
$cat_stmt = $pdo->query('SELECT * FROM categories ORDER BY name');
$categories = $cat_stmt->fetchAll();
?>
<div class="container mt-5">
    <h2>Thêm sản phẩm</h2>
    <form method="post" action="add.php" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Tên sản phẩm</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="price">Giá</label>
            <input type="number" class="form-control" id="price" name="price" required min="0">
        </div>
        <div class="form-group">
            <label for="category_id">Danh mục</label>
            <select class="form-control" id="category_id" name="category_id" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="thumbnail">Ảnh đại diện (thumbnail)</label>
            <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*" required>
        </div>
        <div class="form-group">
            <label for="stock">Tồn kho</label>
            <input type="number" class="form-control" id="stock" name="stock" min="0" value="0">
        </div>
        <div class="form-group">
            <label for="descriptions">Mô tả</label>
            <textarea class="form-control" id="descriptions" name="descriptions" rows="3"></textarea>
        </div>
        <div class="form-group">
            <label for="images">Ảnh chi tiết (có thể chọn nhiều)</label>
            <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*">
        </div>
        <button type="submit" class="btn btn-success">Thêm</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
