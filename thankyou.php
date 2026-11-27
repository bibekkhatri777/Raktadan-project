<?php
require __DIR__ . '/includes/config.php';
$base = '';
$page_title = 'Thank you';
$type = $_GET['type'] ?? 'donor';
include __DIR__ . '/includes/header.php';
?>
<section class="section text-center">
    <div class="container" style="max-width:520px;">
        <div class="brand" style="justify-content:center; margin-bottom:14px;">
            <span class="drop" style="width:34px;height:40px;"></span>
        </div>
        <?php if ($type === 'donor'): ?>
            <h1>Thank you for stepping forward.</h1>
            <p>Your donor request has been received. An admin will review your details, and you'll appear in search results once approved. Keep your phone reachable — someone in need may call.</p>
        <?php else: ?>
            <h1>Thank you.</h1>
            <p>Your submission has been received.</p>
        <?php endif; ?>
        <a href="index.php" class="btn btn-primary">Back to home</a>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
