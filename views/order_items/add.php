<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head><meta charset="UTF-8"><title>إضافة order_items</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css"><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="sidebar"><?php include '../includes/sidebar.php'; ?></div>
<div class="main-content">
    <?php include '../includes/header.php'; ?>
    <div class="container mt-4">
        <h2>إضافة جديد</h2>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="post">
            <div class="mb-3"><label>order_id</label><input type="text" name="order_id" class="form-control" required></div>
<div class="mb-3"><label>product_id</label><input type="text" name="product_id" class="form-control" required></div>
<div class="mb-3"><label>quantity</label><input type="text" name="quantity" class="form-control" required></div>
<div class="mb-3"><label>price_at_time</label><input type="text" name="price_at_time" class="form-control" required></div>

            <button type="submit" name="submit" class="btn btn-primary">حفظ</button>
            <a href="order_items.php?action=list" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
</div>
</body>
</html>