<nav>
    <a href="index.php">หน้าหลัก</a>
    <a href="products.php">รายการสินค้า</a>
    <a href="preferences.php">ตั้งค่า</a>

    <?php if (isLoggedIn()): ?>
        <a href="logout.php">ออกจากระบบ</a>
    <?php else: ?>
        <a href="login.php">เข้าสู่ระบบ</a>
    <?php endif; ?>
</nav>
