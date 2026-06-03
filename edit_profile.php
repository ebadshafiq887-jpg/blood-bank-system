<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

$pdo = getConnection();
$donorId = (int)$_SESSION['donor_id'];
$error = $success = '';

$stmt = $pdo->prepare("SELECT * FROM donors WHERE id = ?");
$stmt->execute([$donorId]);
$donor = $stmt->fetch();
if (!$donor) { session_destroy(); redirect('login.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    $firstName  = trim($_POST['first_name']  ?? '');
    $lastName   = trim($_POST['last_name']   ?? '');
    $address    = trim($_POST['address']     ?? '');
    $city       = trim($_POST['city']        ?? '');
    $bloodGroup = trim($_POST['blood_group'] ?? '');
    $contact    = trim($_POST['contact']     ?? '');
    $gender     = trim($_POST['gender']      ?? 'Male');
    $available  = isset($_POST['available']) ? 1 : 0;
    $newPass    = $_POST['new_password'] ?? '';
    $confirm    = $_POST['confirm']      ?? '';

    if (!$firstName || !$lastName || !$bloodGroup) {
        $error = 'Name and blood group are required.';
    } elseif (!in_array($bloodGroup, bloodGroups(), true)) {
        $error = 'Invalid blood group.';
    } elseif (!in_array($gender, ['Male','Female'], true)) {
        $error = 'Invalid gender.';
    } else {
        $passSet = '';
        $params  = [$firstName,$lastName,$address,$city,$bloodGroup,$contact,$gender,$available];
        if ($newPass !== '') {
            if (strlen($newPass) < 5) {
                $error = 'New password must be at least 5 characters.';
            } elseif ($newPass !== $confirm) {
                $error = 'Passwords do not match.';
            } else {
                $passSet  = ', password = ?';
                $params[] = password_hash($newPass, PASSWORD_DEFAULT);
            }
        }

        if (!$error) {
            $params[] = $donorId;
            $sql = "UPDATE donors SET
                    first_name=?, last_name=?, address=?, city=?,
                    blood_group=?, contact=?, gender=?, available=?
                    $passSet
                    WHERE id=?";
            $pdo->prepare($sql)->execute($params);
            $success = 'Profile updated successfully!';
            $_SESSION['donor_name'] = $firstName;
            $stmt = $pdo->prepare("SELECT * FROM donors WHERE id = ?");
            $stmt->execute([$donorId]);
            $donor = $stmt->fetch();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile — BloodBank</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div style="max-width:640px;margin:3rem auto;padding:0 1.5rem;">

    <div class="card" style="padding:2rem;margin-bottom:1.5rem;display:flex;gap:1.5rem;align-items:center;">
        <div class="blood-badge" style="font-size:2rem;padding:0.8rem 1.2rem;"><?= e($donor['blood_group']) ?></div>
        <div>
            <div style="font-family:'Playfair Display',serif;font-size:1.4rem;"><?= e($donor['first_name'].' '.$donor['last_name']) ?></div>
            <div style="color:var(--mid);font-size:0.9rem;">📍 <?= e($donor['city'] ?: 'City not set') ?> &nbsp;|&nbsp; <?= e($donor['gender']) ?></div>
            <div style="margin-top:0.5rem;">
                <span class="badge <?= $donor['available'] ? 'badge-green' : 'badge-red' ?>">
                    <?= $donor['available'] ? '✅ Available to donate' : '⏸ Not available' ?>
                </span>
            </div>
        </div>
    </div>

    <div class="card" style="padding:2.5rem;">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.6rem;margin-bottom:2rem;">
            Edit <span style="color:var(--red);">Information</span>
        </h2>

        <?php if ($error):   ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

        <form method="POST" action="edit_profile.php">
            <?= csrfField() ?>
            <div class="form-row">
                <div class="form-group">
                    <label>First Name *</label>
                    <input type="text" name="first_name" value="<?= e($donor['first_name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" value="<?= e($donor['last_name']) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Email Address (read-only)</label>
                <input type="email" value="<?= e($donor['email']) ?>" disabled style="background:#f5f5f5;cursor:not-allowed;">
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" value="<?= e($donor['address']) ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" value="<?= e($donor['city']) ?>">
                </div>
                <div class="form-group">
                    <label>Contact</label>
                    <input type="text" name="contact" value="<?= e($donor['contact']) ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Blood Group *</label>
                    <select name="blood_group" required>
                        <?php foreach(bloodGroups() as $g): ?>
                            <option value="<?= e($g) ?>" <?= $donor['blood_group']===$g?'selected':'' ?>><?= e($g) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="Male"   <?= $donor['gender']==='Male'?'selected':''   ?>>Male</option>
                        <option value="Female" <?= $donor['gender']==='Female'?'selected':'' ?>>Female</option>
                    </select>
                </div>
            </div>

            <div class="form-group" style="display:flex;align-items:center;gap:0.8rem;padding:0.8rem;background:#f9f9f9;border-radius:8px;">
                <input type="checkbox" name="available" id="available" value="1" <?= $donor['available']?'checked':'' ?> style="width:18px;height:18px;cursor:pointer;">
                <label for="available" style="text-transform:none;font-size:0.95rem;font-weight:500;cursor:pointer;margin:0;">
                    I am currently available to donate blood
                </label>
            </div>

            <hr style="margin:1.5rem 0;border:none;border-top:1px solid #eee;">
            <p style="font-size:0.85rem;color:var(--mid);margin-bottom:1rem;">Change password (leave blank to keep current)</p>
            <div class="form-row">
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" placeholder="New password">
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm" placeholder="Repeat new password">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-full">Update Profile</button>
        </form>

        <div style="margin-top:1.5rem;text-align:center;">
            <a href="logout.php" style="color:var(--mid);font-size:0.9rem;text-decoration:none;">Sign out</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
