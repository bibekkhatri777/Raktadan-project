<?php
require __DIR__ . '/includes/config.php';
$base = '';
$page_title = 'Become a donor';

$errors = [];
$old = ['full_name' => '', 'phone' => '', 'address' => '', 'district' => '', 'blood_group' => '', 'age' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $_) {
        $old[$key] = trim($_POST[$key] ?? '');
    }

    if ($old['full_name'] === '' || mb_strlen($old['full_name']) < 2) {
        $errors[] = 'Please enter your full name.';
    }
    if (!preg_match('/^[0-9+ \-]{7,15}$/', $old['phone'])) {
        $errors[] = 'Please enter a valid phone number.';
    }
    if ($old['address'] === '') {
        $errors[] = 'Please enter your address (municipality / ward).';
    }
    if (!in_array($old['district'], array_merge(...array_values($nepal_districts)), true)) {
        $errors[] = 'Please select a valid district.';
    }
    if (!in_array($old['blood_group'], $blood_groups, true)) {
        $errors[] = 'Please select a valid blood group.';
    }
    if ($old['age'] !== '' && (!ctype_digit($old['age']) || (int)$old['age'] < 18 || (int)$old['age'] > 65)) {
        $errors[] = 'Donors are usually expected to be between 18 and 65 years old.';
    }

    $photoName = null;
    if (!empty($_FILES['photo']['name'])) {
        $file = $_FILES['photo'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'There was a problem uploading the photo. Please try again.';
        } else {
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Photo must be a JPG, PNG, or WEBP image.';
            } elseif ($file['size'] > 4 * 1024 * 1024) {
                $errors[] = 'Photo must be smaller than 4MB.';
            } else {
                $photoName = 'donor_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
                if (!is_dir(UPLOAD_DIR)) { mkdir(UPLOAD_DIR, 0755, true); }
                if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $photoName)) {
                    $errors[] = 'Could not save the uploaded photo. Please try again.';
                    $photoName = null;
                }
            }
        }
    } else {
        $errors[] = 'Please upload a photo.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO donors (full_name, phone, address, district, blood_group, age, photo, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')"
        );
        $stmt->execute([
            $old['full_name'],
            $old['phone'],
            $old['address'],
            $old['district'],
            $old['blood_group'],
            $old['age'] !== '' ? (int)$old['age'] : null,
            $photoName,
        ]);
        redirect('thankyou.php?type=donor');
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container" style="max-width:640px;">
        <h1>Register as a blood donor</h1>
        <p>Your request is reviewed by an admin before it appears in search results. This usually takes a short while — thank you for your patience.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <strong>Please fix the following:</strong>
                <ul style="margin:8px 0 0 18px; padding:0;">
                    <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="card" method="post" enctype="multipart/form-data" novalidate>
            <div class="field">
                <label for="full_name">Full name</label>
                <input type="text" id="full_name" name="full_name" value="<?= h($old['full_name']) ?>" required>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="phone">Phone number</label>
                    <input type="tel" id="phone" name="phone" value="<?= h($old['phone']) ?>" placeholder="98XXXXXXXX" required>
                </div>
                <div class="field">
                    <label for="age">Age</label>
                    <input type="number" id="age" name="age" min="18" max="65" value="<?= h($old['age']) ?>">
                    <div class="hint">Optional, but donors are usually 18–65.</div>
                </div>
            </div>

            <div class="field">
                <label for="address">Address (municipality / ward / tole)</label>
                <input type="text" id="address" name="address" value="<?= h($old['address']) ?>" required>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="district">District</label>
                    <select id="district" name="district" required>
                        <option value="">Select district</option>
                        <?php foreach ($nepal_districts as $province => $districts): ?>
                            <optgroup label="<?= h($province) ?>">
                                <?php foreach ($districts as $d): ?>
                                    <option value="<?= h($d) ?>" <?= $old['district'] === $d ? 'selected' : '' ?>><?= h($d) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="blood_group">Blood group</label>
                    <select id="blood_group" name="blood_group" required>
                        <option value="">Select blood group</option>
                        <?php foreach ($blood_groups as $bg): ?>
                            <option value="<?= h($bg) ?>" <?= $old['blood_group'] === $bg ? 'selected' : '' ?>><?= h($bg) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="field">
                <label for="photo">Your photo</label>
                <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" required>
                <div class="hint">JPG, PNG, or WEBP, under 4MB. Shown next to your listing once approved.</div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Submit donor request</button>
        </form>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
