<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ตรวจสอบ CSRF Token
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'คำขอไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง';
    } else {
        $displayName = sanitize($_POST['display_name'] ?? '');

        if ($displayName === '') {
            $error = 'กรุณากรอกชื่อที่แสดง';
        } elseif (strlen($displayName) > 100) {
            $error = 'ชื่อที่แสดงต้องไม่เกิน 100 ตัวอักษร';
        } else {
            $_SESSION['user']['username'] = $displayName;
            flash('success', 'บันทึกการตั้งค่าเรียบร้อยแล้ว');
            redirect('preferences.php');
        }
    }
}

$pageTitle = 'ตั้งค่า';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

<main>
    <h2>ตั้งค่า</h2>

    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <?php if ($saved = flash('success')): ?>
        <p class="notice"><?= e($saved) ?></p>
    <?php endif; ?>

    <form method="post" action="preferences.php">
        <?= csrfField() ?>
        <label>
            ชื่อที่แสดง
            <input type="text" name="display_name"
                   value="<?= e($_SESSION['user']['username'] ?? '') ?>" 
                   required maxlength="100">
        </label>
        <button type="submit">บันทึก</button>
    </form>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
