<?php
require __DIR__ . '/includes/config.php';
$base = '';
$page_title = 'Search results';

$bloodGroup = trim($_GET['blood_group'] ?? '');
$district = trim($_GET['district'] ?? '');
$validGroups = $blood_groups;

$donors = [];
$searched = false;

if ($bloodGroup !== '' && $district !== '' && in_array($bloodGroup, $validGroups, true)) {
    $searched = true;
    $stmt = $pdo->prepare(
        "SELECT id, full_name, phone, address, district, blood_group, photo,
                donation_count, last_donation_date
         FROM donors
         WHERE status = 'approved' AND blood_group = ? AND district = ?
         ORDER BY last_donation_date IS NOT NULL, last_donation_date ASC, donation_count DESC"
    );
    $stmt->execute([$bloodGroup, $district]);
    $donors = $stmt->fetchAll();
}

include __DIR__ . '/includes/header.php';
?>
<section class="section-tight">
    <div class="container">
        <a href="index.php" class="small">&larr; New search</a>
        <div class="flex-between" style="margin-top:10px;">
            <h1 style="margin-bottom:0;">
                <?php if ($searched): ?>
                    <?= h($bloodGroup) ?> donors in <?= h($district) ?>
                <?php else: ?>
                    Search for a donor
                <?php endif; ?>
            </h1>
            <?php if ($searched): ?><span class="bg-tag"><?= h($bloodGroup) ?></span><?php endif; ?>
        </div>
    </div>
</section>

<section class="section" style="padding-top:10px;">
    <div class="container">
        <?php if (!$searched): ?>
            <div class="alert alert-info">Choose a blood group and a district on the home page to search.</div>
            <a href="index.php" class="btn btn-primary">Go to search</a>

        <?php elseif (empty($donors)): ?>
            <div class="alert alert-error">
                No approved <?= h($bloodGroup) ?> donors are currently registered in <?= h($district) ?>.
            </div>
            <p>Try a nearby district, or ask people you know with this blood group to
            <a href="donate.php">register as a donor</a> so they show up here next time.</p>

        <?php else: ?>
            <p class="small"><?= count($donors) ?> donor<?= count($donors) === 1 ? '' : 's' ?> found. Donors who gave blood in the last <?= DONATION_COOLDOWN_DAYS ?> days are marked "resting" — the body needs time to recover, so please try someone else first.</p>

            <?php foreach ($donors as $d):
                $isResting = false;
                $daysLeft = 0;
                if (!empty($d['last_donation_date'])) {
                    $last = new DateTime($d['last_donation_date']);
                    $ready = (clone $last)->modify('+' . DONATION_COOLDOWN_DAYS . ' days');
                    $today = new DateTime('today');
                    if ($ready > $today) {
                        $isResting = true;
                        $daysLeft = (int)$today->diff($ready)->format('%a');
                    }
                }
                $initials = strtoupper(mb_substr($d['full_name'], 0, 1));
            ?>
            <div class="donor-card">
                <?php if (!empty($d['photo']) && file_exists(__DIR__ . '/uploads/' . $d['photo'])): ?>
                    <img class="donor-photo" src="uploads/<?= h($d['photo']) ?>" alt="Photo of <?= h($d['full_name']) ?>">
                <?php else: ?>
                    <div class="donor-photo placeholder"><?= h($initials) ?></div>
                <?php endif; ?>
                <div class="donor-info">
                    <div class="flex-between">
                        <h3><?= h($d['full_name']) ?></h3>
                        <?php if ($isResting): ?>
                            <span class="badge badge-resting">Resting &middot; <?= $daysLeft ?>d left</span>
                        <?php else: ?>
                            <span class="badge badge-available">Available now</span>
                        <?php endif; ?>
                    </div>
                    <div class="donor-meta">
                        <span>&#9742; <a href="tel:<?= h($d['phone']) ?>"><?= h($d['phone']) ?></a></span>
                        <span>&#128205; <?= h($d['address']) ?>, <?= h($d['district']) ?></span>
                        <span>Donated <?= (int)$d['donation_count'] ?> time<?= (int)$d['donation_count'] === 1 ? '' : 's' ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
