<?php
/**
 * Central configuration: database connection + small shared helpers.
 * Edit the four constants below to match your MySQL setup, then
 * import schema.sql once before first use.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'blood_donation');
define('DB_USER', 'root');
define('DB_PASS', '');

// Cooldown period (in days) before a donor is considered available again.
define('DONATION_COOLDOWN_DAYS', 90);

// Where donor photos are stored, relative to the site root.
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', 'uploads/');

date_default_timezone_set('Asia/Kathmandu');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Could not connect to the database. Check includes/config.php and make sure schema.sql has been imported. (' . $e->getMessage() . ')');
}

/** Escape a string for safe HTML output. */
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** Redirect the browser to a relative path and stop execution. */
function redirect($path) {
    header('Location: ' . $path);
    exit;
}

/** True if an admin is currently logged in. */
function admin_logged_in() {
    return !empty($_SESSION['admin_id']);
}

/** Kick the visitor to the login page if they are not an admin. */
function require_admin() {
    if (!admin_logged_in()) {
        redirect('login.php');
    }
}

/** Generate a certificate number like NBDC-2026-000482. */
function make_certificate_no($donationId) {
    return 'NBDC-' . date('Y') . '-' . str_pad($donationId, 6, '0', STR_PAD_LEFT);
}

$blood_groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
$nepal_districts = require __DIR__ . '/districts.php';
