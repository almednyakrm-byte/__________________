<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head><meta charset="UTF-8"><title>إدارة orders</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
</head>
<body>
<div class="sidebar"><?php include '../includes/sidebar.php'; ?></div>
<div class="main-content">
<?php include '../includes/header.php'; ?>
<div class="container mt-4">
<h2>قائمة orders</h2>
<a href="orders.php?action=add" class="btn btn-success mb-3">+ إضافة جديد</a>
<table id="dataTable" class="table table-bordered">
<thead><tr><th>ID</th><th>user_id</th><th>order_date</th><th>total</th><th>status</th><th>shipping_address</th><th>إجراءات</th></tr></thead>
<tbody>
<?php foreach($items as $row): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['user_id'] ?></td>
<td><?= $row['order_date'] ?></td>
<td><?= $row['total'] ?></td>
<td><?= $row['status'] ?></td>
<td><?= $row['shipping_address'] ?></td>
<td>
<a href="orders.php?action=edit&id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">تعديل</a>
<a href="orders.php?action=delete&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد?')">حذف</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script>$(document).ready(function(){$('#dataTable').DataTable();});</script>
</body>
</html>