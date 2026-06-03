<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$pdo = getConnection();
$id  = (int)($_GET['id'] ?? 0);
$error = $success = '';

$stmt = $pdo->prepare("SELECT * FROM donors WHERE id = ?");
$stmt->execute([$id]);
$donor = $stmt->fetch();
if (!$donor) { echo "Donor not found."; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    $firstName  = trim($_POST['first_name']  ?? '');
    $lastName   = trim($_POST['last_name']   ?? '');
    $email      = trim($_POST['email']       ?? '');
    $address    = trim($_POST['address']     ?? '');
    $city       = trim($_POST['city']        ?? '');
    $bloodGroup = trim($_POST['blood_group'] ?? '');
    $contact    = trim($_POST['contact']     ?? '');
    $gender     = trim($_POST['gender']      ?? 'Male');
    $available  = isset($_POST['available']) ? 1 : 0;

    if (!$firstName || !$lastName || !$email || !$bloodGroup) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!in_array($bloodGroup, bloodGroups(), true)) {
        $error = 'Invalid blood group.';
    } elseif (!in_array($gender, ['Male','Female'], true)) {
        $error = 'Invalid gender.';
    } else {
        try {
            $sql = "UPDATE donors SET first_name=?, last_name=?, email=?, address=?, city=?,
                    blood_group=?, contact=?, gender=?, available=? WHERE id=?";
            $pdo->prepare($sql)->execute([$firstName,$lastName,$email,$address,$city,$bloodGroup,$contact,$gender,$available,$id]);
            $success = 'Donor updated successfully!';
            $stmt = $pdo->prepare("SELECT * FROM donors WHERE id = ?");
            $stmt->execute([$id]);
            $donor = $stmt->fetch();
        } catch (PDOException $ex) {
            $error = 'Update failed (perhaps email is already in use).';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Donor — Admin</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav>
    <a href="../index.php" class="nav-logo">❤ <span>Blood</span>Bank</a>
    <div class="nav-links"><a href="logout.php" class="btn-nav">Logout</a></div>
</nav>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-main">
        <div class="admin-header">
            <h1>Edit <span style="color:var(--red)">Donor</span></h1>
            <a href="donors.php" style="font-size:0.9rem;color:var(--mid);text-decoration:none;">← Back to Donors</a>
        </div>

        <div style="max-width:600px;">
            <?php if ($error):   ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

            <div class="card" style="padding:2rem;">
                <form method="POST">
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
                        <label>Email *</label>
                        <input type="email" name="email" value="<?= e($donor['email']) ?>" required>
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
                        <input type="checkbox" name="available" id="available" <?= $donor['available']?'checked':'' ?> style="width:18px;height:18px;">
                        <label for="available" style="text-transform:none;font-size:0.95rem;font-weight:500;margin:0;cursor:pointer;">Available to donate</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full" style="margin-top:1rem;">Update Donor</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
