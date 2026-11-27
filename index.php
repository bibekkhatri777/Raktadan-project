<?php
require __DIR__ . '/includes/config.php';
$base = '';
$page_title = 'Find blood';

// A couple of headline numbers for the hero — real counts from the database.
$totalDonors = (int)$pdo->query("SELECT COUNT(*) FROM donors WHERE status='approved'")->fetchColumn();
$totalDonations = (int)$pdo->query("SELECT COUNT(*) FROM donations")->fetchColumn();
$totalDistricts = (int)$pdo->query("SELECT COUNT(DISTINCT district) FROM donors WHERE status='approved'")->fetchColumn();

include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <div>
            <div class="eyebrow">Community blood register &middot; Nepal</div>
            <h1>Find blood when it matters most.</h1>
            <p>Search registered, approved donors by blood group and district.
            No sign-up needed to search — just tell us what's needed and where.</p>
            <div class="hero-stats">
                <div><span class="stat-num"><?= $totalDonors ?></span><span class="stat-label">Registered donors</span></div>
                <div><span class="stat-num"><?= $totalDonations ?></span><span class="stat-label">Donations recorded</span></div>
                <div><span class="stat-num"><?= $totalDistricts ?></span><span class="stat-label">Districts covered</span></div>
            </div>
        </div>

        <div class="drop-card">
            <h2 class="text-center" style="margin-bottom:18px;">Search for a donor</h2>
            <form action="search.php" method="get">
                <div class="field">
                    <label for="blood_group">Blood group needed</label>
                    <select name="blood_group" id="blood_group" required>
                        <option value="">Select blood group</option>
                        <?php foreach ($blood_groups as $bg): ?>
                            <option value="<?= h($bg) ?>"><?= h($bg) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="district">District</label>
                    <select name="district" id="district" required>
                        <option value="">Select district</option>
                        <?php foreach ($nepal_districts as $province => $districts): ?>
                            <optgroup label="<?= h($province) ?>">
                                <?php foreach ($districts as $d): ?>
                                    <option value="<?= h($d) ?>"><?= h($d) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Search for donors</button>
            </form>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2 class="text-center">How it works</h2>
        <div class="grid-3" style="margin-top:24px;">
            <div class="card">
                <h3>1. Search</h3>
                <p>Pick a blood group and district. We show approved donors in that area, with how many times each has donated.</p>
            </div>
            <div class="card">
                <h3>2. Contact directly</h3>
                <p>Call the donor's listed phone number yourself. This register does not arrange transport or coordinate hospitals.</p>
            </div>
            <div class="card">
                <h3>3. Donate &amp; get certified</h3>
                <p>After you donate, our admin team records it and issues a numbered certificate you can verify online any time.</p>
            </div>
        </div>
    </div>
</section>

<section class="section text-center">
    <div class="container">
        <h2>Willing to save a life?</h2>
        <p style="max-width:480px; margin:0 auto 18px;">Register as a donor in a few minutes. Your details are reviewed before appearing in search results.</p>
        <a href="donate.php" class="btn btn-navy">Register as a donor</a>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
