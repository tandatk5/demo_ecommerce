<?php include '../admin_header.php'; ?>
<div class="container mt-5">
    <h2>Thêm danh mục</h2>
    <form method="post" action="add.php">
        <div class="form-group">
            <label for="name">Tên danh mục</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <button type="submit" class="btn btn-success">Thêm</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
