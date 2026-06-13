<?php
session_start();
require_once '../config/db.php';
require_once '../models/OrdersModel.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$model = new OrdersModel($db);

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

switch($action) {
    case 'list':
        $items = $model->getAll();
        include '../views/orders/list.php';
        break;
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $_POST;
            unset($data['submit']);
            if ($model->create($data)) {
                header("Location: orders.php?action=list");
            } else {
                $error = "حدث خطأ أثناء الإضافة";
                include '../views/orders/add.php';
            }
        } else {
            include '../views/orders/add.php';
        }
        break;
    case 'edit':
        $id = intval($_GET['id']);
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $_POST;
            unset($data['submit']);
            if ($model->update($id, $data)) {
                header("Location: orders.php?action=list");
            } else {
                $error = "حدث خطأ أثناء التعديل";
                $item = $model->getById($id);
                include '../views/orders/edit.php';
            }
        } else {
            $item = $model->getById($id);
            include '../views/orders/edit.php';
        }
        break;
    case 'delete':
        $id = intval($_GET['id']);
        $model->delete($id);
        header("Location: orders.php?action=list");
        break;
    default:
        header("Location: orders.php?action=list");
}
?>