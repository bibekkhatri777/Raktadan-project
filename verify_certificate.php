<?php
require __DIR__ . '/includes/config.php';
$base = '';
$page_title = 'Verify certificate';

$certNo = trim($_GET['cert_no'] ?? '');
$result = null;
$searched = false;

if ($certNo !== '') {
    $searched = true;
    $stmt = $pdo->prepare(
        "SELECT d.donation_date, d.location, d.certificate_no, dn.full_name, dn.blood_group, dn.district
         FROM donations d JOIN donors dn ON dn.id = d.donor_id
         WHERE d.certificate_no = ?"
    );
    $stmt->execute([$certNo]);
    $result = $stmt->fetch();
}

include __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container" style="max-width:560px;">
        <h1>Verify a certificate</h1>
        <p>Enter the certificate number printed at the bottom of a donation certificate to confirm it's genuine.</p>

        <form method="get" class="card" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
            <div class="field" style="flex:1; min-width:200px; margin-bottom:0;">
                <label for="cert_no">Certificate number</label>
                <input type="text" id="cert_no" name="cert_no" value="<?= h($certNo) ?>" placeholder="NBDC-2026-000123" required>
            </div>
            <button type="submit" class="btn btn-primary">Verify</button>
        </form>

        <?php if ($searched): ?>
            <div class="spacer-lg"></div>
            <?php if ($result): ?>
                <div class="alert alert-success">This certificate is genuine.</div>
                <div class="card">
                    <table class="data">
                        <tr><th>Certificate no.</th><td class="mono"><?= h($result['certificate_no']) ?></td></tr>
                        <tr><th>Donor</th><td><?= h($result['full_name']) ?></td></tr>
                        <tr><th>Blood group</th><td><?= h($result['blood_group']) ?></td></tr>
                        <tr><th>District</th><td><?= h($result['district']) ?></td></tr>
                        <tr><th>Donation date</th><td><?= h(date('d M Y', strtotime($result['donation_date']))) ?></td></tr>
                        <tr><th>Location</th><td><?= h($result['location']) ?></td></tr>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-error">No certificate found with that number. Double-check it and try again.</div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
