<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$pdo = getConnection();
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    $name        = trim($_POST['name']        ?? '');
    $contact     = trim($_POST['contact']     ?? '');
    $email       = trim($_POST['email']       ?? '');
    $bloodGroup  = trim($_POST['blood_group'] ?? '');
    $city        = trim($_POST['city']        ?? '');
    $message     = trim($_POST['message']     ?? '');

    if (!$name || !$contact || !$bloodGroup) {
        $error = 'Name, contact, and blood group are required.';
    } elseif (!in_array($bloodGroup, bloodGroups(), true)) {
        $error = 'Invalid blood group.';
    } elseif ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO blood_requests
            (requester_name, requester_contact, requester_email, blood_group, city, message)
            VALUES (?,?,?,?,?,?)");
        $stmt->execute([$name, $contact, $email, $bloodGroup, $city, $message]);
        $success = 'Your request has been submitted. We will contact matching donors and get back to you.';
        $_POST = [];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Request Blood — BloodBank</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div style="max-width:600px;margin:3rem auto;padding:0 1.5rem;">
    <div class="card" style="padding:2.5rem;">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.8rem;margin-bottom:0.3rem;">
            Request <span style="color:var(--red);">Blood</span>
        </h2>
        <p style="color:var(--mid);margin-bottom:1.5rem;">
            Need blood urgently? Fill in the form and we will alert matching donors in your city.
        </p>

        <?php if ($error):   ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

        <form method="POST" action="request_blood.php">
            <?= csrfField() ?>
            <div class="form-group">
                <label>Your Name *</label>
                <input type="text" name="name" required value="<?= e($_POST['name'] ?? '') ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Contact Number *</label>
                    <input type="text" name="contact" required value="<?= e($_POST['contact'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Email (optional)</label>
                    <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Blood Group *</label>
                    <select name="blood_group" required>
                        <option value="">Select...</option>
                        <?php foreach(bloodGroups() as $g): ?>
                            <option value="<?= e($g) ?>" <?= (($_POST['blood_group'] ?? '')===$g)?'selected':'' ?>><?= e($g) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" value="<?= e($_POST['city'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Message / Details</label>
                <textarea name="message" rows="4" placeholder="Patient name, hospital, urgency, etc."><?= e($_POST['message'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Submit Request</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
