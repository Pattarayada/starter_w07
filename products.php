<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';

$products = require __DIR__ . '/data/products.php';

$pageTitle = 'รายการสินค้า';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

<main>
    <h2>รายการสินค้า</h2>

    <table>
        <thead>
            <tr>
                <th>สินค้า</th>
                <th>ราคา</th>
                <th>จำนวน</th>
                <th>มูลค่า</th>
                <th>สถานะ</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $grand_total = 0;
            foreach ($products as $p):
                $value = $p['price'] * $p['qty'];
                $grand_total += $value;
                $status = $p['qty'] > 0 ? 'มีสินค้า' : 'สินค้าหมด';
            ?>
            <tr>
                <td><?= e($p['name']) ?></td>
                <td><?= formatPrice($p['price']) ?></td>
                <td><?= $p['qty'] ?></td>
                <td><?= formatPrice($value) ?></td>
                <td><?= $status ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="total">รวม <?= formatPrice($grand_total) ?> บาท</p>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
