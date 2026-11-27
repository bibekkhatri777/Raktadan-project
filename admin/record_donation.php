<?php

require __DIR__ . '/../includes/config.php';
require_admin();

$base = '../';
$page_title = 'Record donation';

$donorId = (int)($_GET['donor_id'] ?? $_POST['donor_id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT * FROM donors WHERE id = ? AND status = 'approved'"
);
$stmt->execute([$donorId]);
$donor = $stmt->fetch();

if (!$donor) {
    redirect('dashboard.php?msg=' . urlencode('Donor not found or not yet approved.'));
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $donationDate = trim($_POST['donation_date'] ?? '');
    $location = trim($_POST['location'] ?? '');

    $dateObject = DateTime::createFromFormat('Y-m-d', $donationDate);

    if (
        $donationDate === '' ||
        !$dateObject ||
        $dateObject->format('Y-m-d') !== $donationDate
    ) {
        $errors[] = 'Please provide a valid donation date.';
    } elseif ($donationDate > date('Y-m-d')) {
        $errors[] = 'Donation date cannot be in the future.';
    }

    if ($location === '') {
        $errors[] = 'Please provide where the donation took place.';
    }

    if (empty($errors)) {

        try {

            $pdo->beginTransaction();

            $insert = $pdo->prepare(
                "INSERT INTO donations
                (donor_id, donation_date, location, certificate_no, recorded_by)
                VALUES (?, ?, ?, '', ?)"
            );

            $insert->execute([
                $donor['id'],
                $donationDate,
                $location,
                $_SESSION['admin_id']
            ]);

            $donationId = (int)$pdo->lastInsertId();

            $certNo = make_certificate_no($donationId);

            $updateCertificate = $pdo->prepare(
                "UPDATE donations
                 SET certificate_no = ?
                 WHERE id = ?"
            );

            $updateCertificate->execute([
                $certNo,
                $donationId
            ]);

            $updateDonor = $pdo->prepare(
                "UPDATE donors
                 SET donation_count = donation_count + 1,
                     last_donation_date = CASE
                         WHEN last_donation_date IS NULL
                              OR last_donation_date < ?
                         THEN ?
                         ELSE last_donation_date
                     END
                 WHERE id = ?"
            );

            $updateDonor->execute([
                $donationDate,
                $donationDate,
                $donor['id']
            ]);

            $pdo->commit();

            redirect(
                '../cert.php?cert_no=' .
                urlencode($certNo) .
                '&fresh=1'
            );

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $errors[] = 'Unable to record the donation. Please try again.';
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container" style="max-width:560px;">

        <a href="dashboard.php" class="small">
            &larr; Back to dashboard
        </a>

        <h1>Record a donation</h1>

        <p>
            For
            <strong><?= h($donor['full_name']) ?></strong>
            (<?= h($donor['blood_group']) ?>,
            <?= h($donor['district']) ?>)
            —
            this will be donation #<?= (int)$donor['donation_count'] + 1 ?>
            and will generate a printable certificate.
        </p>

        <?php if ($errors): ?>

            <div class="alert alert-error">
                <ul style="margin:0 0 0 18px; padding:0;">

                    <?php foreach ($errors as $e): ?>

                        <li><?= h($e) ?></li>

                    <?php endforeach; ?>

                </ul>
            </div>

        <?php endif; ?>

        <form class="card" method="post">

            <input
                type="hidden"
                name="donor_id"
                value="<?= (int)$donor['id'] ?>"
            >

            <div class="field">

                <label for="donation_date">
                    Donation date
                </label>

                <input
                    type="date"
                    id="donation_date"
                    name="donation_date"
                    value="<?= h($_POST['donation_date'] ?? date('Y-m-d')) ?>"
                    max="<?= date('Y-m-d') ?>"
                    required
                >

            </div>

            <div class="field">

                <label for="location">
                    Donation location
                </label>

                <input
                    type="text"
                    id="location"
                    name="location"
                    placeholder="e.g. Nepal Red Cross Society, Kohalpur"
                    value="<?= h($_POST['location'] ?? '') ?>"
                    required
                >

            </div>

            <button
                type="submit"
                class="btn btn-primary btn-block"
            >
                Save and generate certificate
            </button>

        </form>

    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>