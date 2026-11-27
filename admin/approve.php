<?php
require __DIR__ . '/../includes/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

$id = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

if ($id > 0 && in_array($action, ['approve', 'reject'], true)) {
    $status = $action === 'approve' ? 'approved' : 'rejected';
    $stmt = $pdo->prepare("UPDATE donors SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    $msg = $action === 'approve' ? 'Donor approved and now visible in search results.' : 'Donor request rejected.';
    redirect('dashboard.php?msg=' . urlencode($msg));
}

redirect('dashboard.php');
