<?php
require_once __DIR__ . '/includes/bootstrap.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ตรวจสอบ CSRF Token
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'คำขอไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง';
    } else {
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // ตรวจสอบ input
        if (empty($username) || empty($password)) {
            $error = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน';
        } else {
            // ใช้ password_verify สำหรับความปลอดภัย (ในที่นี้ใช้ hardcoded เพื่อการศึกษา)
            // ในระบบจริงควรดึง password hash จาก database
            $validUsers = [
                'admin' => password_hash('1234', PASSWORD_DEFAULT)
            ];

            if (isset($validUsers[$username]) && password_verify($password, $validUsers[$username])) {
                // Regenerate session ID เพื่อป้องกัน Session Fixation
                session_regenerate_id(true);
                $_SESSION['user'] = ['username' => $username];
                redirect('index.php');
            }

            $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
        }
    }
}

$pageTitle = 'เข้าสู่ระบบ';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

<main>
    <h2>เข้าสู่ระบบ</h2>

    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">
        <?= csrfField() ?>
        <label>
            ชื่อผู้ใช้
            <input type="text" name="username" value="<?= e($username) ?>" required maxlength="50" autocomplete="username">
        </label>
        <label>
            รหัสผ่าน
            <input type="password" name="password" required maxlength="100" autocomplete="current-password">
        </label>
        <button type="submit">เข้าสู่ระบบ</button>
    </form>

    <p>บัญชีตัวอย่าง: admin / 1234</p>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
