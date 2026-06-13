<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head><meta charset="UTF-8"><title>تعديل products</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css"><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="sidebar"><?php include '../includes/sidebar.php'; ?></div>
<div class="main-content">
    <?php include '../includes/header.php'; ?>
    <div class="container mt-4">
        <h2>تعديل</h2>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="post">
            <div class="mb-3"><label>name</label><input type="text" name="name" value="<?= $item['name'] ?>" class="form-control" required></div>
<div class="mb-3"><label>slug</label><input type="text" name="slug" value="<?= $item['slug'] ?>" class="form-control" required></div>
<div class="mb-3"><label>description</label><input type="text" name="description" value="<?= $item['description'] ?>" class="form-control" required></div>
<div class="mb-3"><label>price</label><input type="text" name="price" value="<?= $item['price'] ?>" class="form-control" required></div>
<div class="mb-3"><label>stock_quantity</label><input type="text" name="stock_quantity" value="<?= $item['stock_quantity'] ?>" class="form-control" required></div>
<div class="mb-3"><label>category_id</label><input type="text" name="category_id" value="<?= $item['category_id'] ?>" class="form-control" required></div>
<div class="mb-3"><label>image</label><input type="text" name="image" value="<?= $item['image'] ?>" class="form-control" required></div>
<div class="mb-3"><label>is_active</label><input type="text" name="is_active" value="<?= $item['is_active'] ?>" class="form-control" required></div>

            <button type="submit" name="submit" class="btn btn-primary">تحديث</button>
            <a href="products.php?action=list" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
</div>
</body>
</html>