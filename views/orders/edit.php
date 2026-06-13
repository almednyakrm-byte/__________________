<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head><meta charset="UTF-8"><title>تعديل orders</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css"><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="sidebar"><?php include '../includes/sidebar.php'; ?></div>
<div class="main-content">
    <?php include '../includes/header.php'; ?>
    <div class="container mt-4">
        <h2>تعديل</h2>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="post">
            <div class="mb-3"><label>user_id</label><input type="text" name="user_id" value="<?= $item['user_id'] ?>" class="form-control" required></div>
<div class="mb-3"><label>order_date</label><input type="text" name="order_date" value="<?= $item['order_date'] ?>" class="form-control" required></div>
<div class="mb-3"><label>total</label><input type="text" name="total" value="<?= $item['total'] ?>" class="form-control" required></div>
<div class="mb-3"><label>status</label><input type="text" name="status" value="<?= $item['status'] ?>" class="form-control" required></div>
<div class="mb-3"><label>shipping_address</label><input type="text" name="shipping_address" value="<?= $item['shipping_address'] ?>" class="form-control" required></div>

            <button type="submit" name="submit" class="btn btn-primary">تحديث</button>
            <a href="orders.php?action=list" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
</div>
</body>
</html>