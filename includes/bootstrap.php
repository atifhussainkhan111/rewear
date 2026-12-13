<?php

require_once __DIR__ . '/config.php';
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function go($url) {
    header('Location: ' . $url);
    exit;
}

function flash($message, $type = 'success') {
    $_SESSION['flash'] = [
        $message,
        $type
    ];
}

function db() {
    static $pdo;
    if (!$pdo) {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
        } catch (PDOException $ex) {
            http_response_code(503);
            exit('<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><link rel="stylesheet" href="assets/css/style.css?v=7"><title>ReWear setup</title><main class="wrap page-space"><div class="panel"><p class="eyebrow">REWEAR / SETUP</p><h1>Connect your wardrobe.</h1><p>Start Apache and MySQL in XAMPP, import database.sql into phpMyAdmin (creates rewear_db), then check includes/config.php (port 3306 or 3307). Open this page again.</p><p><a class="btn" href="index.php">Try again</a></p></div></main></html>');
        }
    }
    return $pdo;
}

function rows($sql, $params = []) {
    $s = db()->prepare($sql);
    $s->execute($params);
    return $s->fetchAll();
}

function one($sql, $params = []) {
    $s = db()->prepare($sql);
    $s->execute($params);
    return $s->fetch();
}

function run($sql, $params = []) {
    $s = db()->prepare($sql);
    $s->execute($params);
    return $s;
}

function user() {
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return one('SELECT user_id,full_name,email,role FROM users WHERE user_id=? AND active=1', [$_SESSION['user_id']]) ?: null;
}

function require_user($next = '') {
    $u = user();
    if (!$u) {
        flash('Please sign in to continue.', 'error');
        go($next === 'sell' ? 'login.php?next=sell' : 'login.php');
    }
    return $u;
}

function require_admin() {
    $u = user();
    if (!$u) {
        flash('Please sign in as an administrator.', 'error');
        go('admin-login.php');
    }
    if ($u['role'] !== 'admin') {
        http_response_code(403);
        exit('Access denied. Administrator account required.');
    }
    return $u;
}

function is_main_admin($u) {
    return $u && $u['role'] === 'admin' && strcasecmp($u['email'], MAIN_ADMIN_EMAIL) === 0;
}

function token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf() {
    return '<input type="hidden" name="csrf" value="' . e(token()) . '">';
}

function verify_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(token(), (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Invalid form request. Return to the page and try again.');
    }
}

function field($name) {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function fail($message, $url) {
    flash($message, 'error');
    go($url);
}

function price($item) {
    return $item['listing_type'] === 'Exchange' ? 'Open to swap' : 'Rs. ' . number_format((float) $item['price'], 0) . ($item['listing_type'] === 'Rent' ? ' / day' : '');
}
// Only the three collections and non-legacy products are visible.
const COLLECTION_FILTER = "c.name IN ('Fancy','Formal','Casual') AND l.photo NOT IN ('assets/photos/midnight-bomber.webp','assets/photos/olive-utility.webp','assets/photos/sand-blazer.webp','assets/photos/indigo-denim.webp','assets/photos/ivory-tee.webp','assets/photos/rose-dress.webp','assets/black-jacket.jpg','assets/olive-jacket.webp','assets/blazer.svg','assets/denim.svg','assets/tee.svg','assets/dress.svg') AND NOT (u.email IN ('seller@rewear.test','buyer@rewear.test','collection@rewear.invalid') AND l.item_name IN ('Midnight bomber','Olive utility jacket','Sand tailored blazer','Indigo straight-leg denim','Everyday cotton tee','Rose evening dress'))";

function photo($item) {
    $path = $item['photo'] ?: 'assets/placeholder.svg';
    return is_file(__DIR__ . '/../' . $path) ? $path : 'assets/placeholder.svg';
}

function listing($id) {
    return one('SELECT l.*, c.name AS category, u.full_name AS seller, u.active AS seller_active FROM listings l JOIN categories c ON c.category_id=l.category_id JOIN users u ON u.user_id=l.seller_id WHERE l.listing_id=? AND ' . COLLECTION_FILTER, [$id]);
}

function categories() {
    return rows('SELECT * FROM categories WHERE name IN (\'Fancy\',\'Formal\',\'Casual\') ORDER BY FIELD(name,\'Fancy\',\'Formal\',\'Casual\')');
}

function save_photo() {
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE) return '';
    $f = $_FILES['photo'];
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 5 * 1024 * 1024) throw new Exception('Choose an image smaller than 5 MB.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $types = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];
    if (!isset($types[$mime]) || !getimagesize($f['tmp_name'])) throw new Exception('Only JPG, PNG and WebP images are allowed.');
    $name = bin2hex(random_bytes(16)) . '.' . $types[$mime];
    $directory = __DIR__ . '/../uploads/';
    if (!is_dir($directory) || !is_writable($directory)) {
        throw new Exception('The uploads folder is missing or not writable.');
    }
    if (!move_uploaded_file($f['tmp_name'], $directory . $name)) throw new Exception('Image upload failed. Check the uploads folder.');
    return 'uploads/' . $name;
}
