<?php
require __DIR__ . '/includes/config.php';
$base = '';
$page_title = 'Certificate';

$certNo = trim($_GET['cert_no'] ?? '');
$stmt = $pdo->prepare(
    "SELECT d.donation_date, d.location, d.certificate_no, dn.full_name, dn.blood_group, dn.district
     FROM donations d JOIN donors dn ON dn.id = d.donor_id
     WHERE d.certificate_no = ?"
);
$stmt->execute([$certNo]);
$cert = $stmt->fetch();

if (!$cert) {
    include __DIR__ . '/includes/header.php';
    echo '<section class="section container" style="max-width:520px;"><div class="alert alert-error">Certificate not found. Check the certificate number and try again.</div><a href="verify_certificate.php" class="btn btn-primary">Look up a certificate</a></section>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

include __DIR__ . '/includes/header.php';
?>
<div class="cert-page">
    <div class="print-bar no-print">
        <a href="verify_certificate.php" class="btn btn-outline">Verify another</a>
        <button onclick="window.print()" class="btn btn-primary">Print / Save as PDF</button>
    </div>

    <div class="certificate">
        <div class="inner">
            <span class="corner tl"></span><span class="corner tr"></span>
            <span class="corner bl"></span><span class="corner br"></span>

            <div class="emblem"></div>
            <div class="kicker">Nepal Raktadaan &middot; Blood Donation Network</div>
            <h1>Certificate of Blood Donation</h1>

            <p class="body-text">This is to certify that</p>
            <div class="recipient"><?= h($cert['full_name']) ?></div>
            <p class="body-text">
                of <?= h($cert['district']) ?> district, blood group <strong><?= h($cert['blood_group']) ?></strong>,
                voluntarily donated blood on <?= h(date('d F Y', strtotime($cert['donation_date']))) ?>
                at <?= h($cert['location']) ?>. This selfless act may have helped save a life.
            </p>

            <div class="meta-row">
                <div><span class="label">Certificate No.</span><span class="cert-no mono"><?= h($cert['certificate_no']) ?></span></div>
                <div><span class="label">Donation Date</span><?= h(date('d M Y', strtotime($cert['donation_date']))) ?></div>
                <div><span class="label">Location</span><?= h($cert['location']) ?></div>
            </div>
        </div>
    </div>

    <p class="text-center small no-print" style="margin-top:16px;">
        Anyone can verify this certificate at
        <a href="verify_certificate.php?cert_no=<?= urlencode($cert['certificate_no']) ?>">verify_certificate.php</a>
        using the certificate number above.
    </p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
