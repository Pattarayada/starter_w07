<?php 
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'หน้าหลัก';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

<main>
    <h2>หน้าหลัก</h2>

    <?php if (isLoggedIn()): ?>
        <p>สวัสดี <?= e($_SESSION['user']['username'] ?? 'ผู้ใช้งาน') ?></p>
        <p>คุณเข้าสู่ระบบเรียบร้อยแล้ว</p>
        <p>
            <a href="products.php">ดูรายการสินค้า</a> |
            <a href="preferences.php">ตั้งค่า</a> |
            <a href="logout.php">ออกจากระบบ</a>
        </p>
    <?php else: ?>
        <p>ยินดีต้อนรับสู่ระบบจัดการสินค้า</p>
        <p><a href="login.php">เข้าสู่ระบบ</a>เพื่อใช้งาน</p>
    <?php endif; ?>
    
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
