<?php
require __DIR__ . '/../includes/config.php';
require_admin();
$base = '../';
$page_title = 'Admin dashboard';

$pending = $pdo->query("SELECT * FROM donors WHERE status='pending' ORDER BY created_at ASC")->fetchAll();
$approved = $pdo->query("SELECT * FROM donors WHERE status='approved' ORDER BY full_name ASC")->fetchAll();
$recentDonations = $pdo->query(
    "SELECT d.id, d.donation_date, d.certificate_no, dn.full_name, dn.blood_group
     FROM donations d JOIN donors dn ON dn.id = d.donor_id
     ORDER BY d.id DESC LIMIT 10"
)->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<section class="section-tight">
    <div class="container flex-between">
        <div>
            <h1 style="margin-bottom:2px;">Admin dashboard</h1>
            <p class="small" style="margin:0;">Signed in as <?= h($_SESSION['admin_username']) ?></p>
        </div>
        <a href="logout.php" class="btn btn-outline">Sign out</a>
    </div>
</section>

<section class="section" style="padding-top:10px;">
    <div class="container">

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?= h($_GET['msg']) ?></div>
        <?php endif; ?>

        <h2>Pending donor requests (<?= count($pending) ?>)</h2>
        <?php if (empty($pending)): ?>
            <p class="small">No pending requests right now.</p>
        <?php else: ?>
            <?php foreach ($pending as $d): ?>
                <div class="donor-card">
                    <?php if (!empty($d['photo']) && file_exists(__DIR__ . '/../uploads/' . $d['photo'])): ?>
                        <img class="donor-photo" src="../uploads/<?= h($d['photo']) ?>" alt="">
                    <?php else: ?>
                        <div class="donor-photo placeholder"><?= h(strtoupper(mb_substr($d['full_name'],0,1))) ?></div>
                    <?php endif; ?>
                    <div class="donor-info">
                        <div class="flex-between">
                            <h3><?= h($d['full_name']) ?> <span class="badge badge-pending"><?= h($d['blood_group']) ?></span></h3>
                        </div>
                        <div class="donor-meta">
                            <span>&#9742; <?= h($d['phone']) ?></span>
                            <span>&#128205; <?= h($d['address']) ?>, <?= h($d['district']) ?></span>
                            <?php if ($d['age']): ?><span>Age <?= (int)$d['age'] ?></span><?php endif; ?>
                        </div>
                        <div style="margin-top:10px; display:flex; gap:8px;">
                            <form method="post" action="approve.php">
                                <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="btn btn-navy">Approve</button>
                            </form>
                            <form method="post" action="approve.php" onsubmit="return confirm('Reject this donor request?');">
                                <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="btn btn-outline">Reject</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="spacer-lg"></div>

        <h2>Approved donors (<?= count($approved) ?>)</h2>
        <table class="data">
            <tr>
                <th>Name</th><th>Group</th><th>District</th><th>Phone</th>
                <th>Donations</th><th>Last donation</th><th></th>
            </tr>
            <?php foreach ($approved as $d): ?>
            <tr>
                <td><?= h($d['full_name']) ?></td>
                <td><?= h($d['blood_group']) ?></td>
                <td><?= h($d['district']) ?></td>
                <td><?= h($d['phone']) ?></td>
                <td><?= (int)$d['donation_count'] ?></td>
                <td><?= $d['last_donation_date'] ? h(date('d M Y', strtotime($d['last_donation_date']))) : '—' ?></td>
                <td><a href="record_donation.php?donor_id=<?= (int)$d['id'] ?>" class="btn btn-primary" style="padding:6px 12px; font-size:0.85rem;">Record donation</a></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($approved)): ?><tr><td colspan="7" class="small">No approved donors yet.</td></tr><?php endif; ?>
        </table>

        <div class="spacer-lg"></div>

        <h2>Recent certificates</h2>
        <table class="data">
            <tr><th>Certificate no.</th><th>Donor</th><th>Group</th><th>Date</th><th></th></tr>
            <?php foreach ($recentDonations as $r): ?>
            <tr>
                <td class="mono"><?= h($r['certificate_no']) ?></td>
                <td><?= h($r['full_name']) ?></td>
                <td><?= h($r['blood_group']) ?></td>
                <td><?= h(date('d M Y', strtotime($r['donation_date']))) ?></td>
                <td><a href="../cert.php?cert_no=<?= urlencode($r['certificate_no']) ?>" target="_blank">View</a></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($recentDonations)): ?><tr><td colspan="5" class="small">No donations recorded yet.</td></tr><?php endif; ?>
        </table>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
