<?php

// ฟังก์ชันป้องกันการแสดงผล HTML ที่ไม่ปลอดภัย (XSS Prevention)
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// ฟังก์ชันเปลี่ยนหน้าเว็บไซต์
function redirect($url)
{
    header("Location: " . $url);
    exit;
}

// ฟังก์ชันจัดรูปแบบราคา
function formatPrice($price)
{
    return number_format($price, 2);
}

// ฟังก์ชันแสดงข้อความแจ้งเตือน
function flash($key, $message = null)
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return;
    }

    $value = $_SESSION['flash'][$key] ?? '';
    unset($_SESSION['flash'][$key]);

    return $value;
}

// ฟังก์ชันตรวจสอบการเข้าสู่ระบบ
function isLoggedIn()
{
    return isset($_SESSION['user']);
}

// ฟังก์ชันสร้าง CSRF Token
function csrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// ฟังก์ชันตรวจสอบ CSRF Token
function validateCsrfToken($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// ฟังก์ชันสร้าง CSRF Field สำหรับฟอร์ม
function csrfField()
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

// ฟังก์ชัน sanitize input
function sanitize($value)
{
    return trim(strip_tags((string) $value));
}

// ฟังก์ชัน validate ว่าเป็นตัวเลข
function validateNumeric($value)
{
    return is_numeric($value) && $value >= 0;
}
