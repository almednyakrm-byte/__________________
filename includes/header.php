<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand">مشروع_متجر_الاحذية</a>
        <span class="text-white">مرحباً <?php echo $_SESSION['fullname']; ?> (<?php echo $_SESSION['role']; ?>)</span>
        <a href="../controllers/logout.php" class="btn btn-danger">تسجيل خروج</a>
    </div>
</nav>