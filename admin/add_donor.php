<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$pdo = getConnection();
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    $firstName  = trim($_POST['first_name']  ?? '');
    $lastName   = trim($_POST['last_name']   ?? '');
    $email      = trim($_POST['email']       ?? '');
    $password   = $_POST['password'] ?: 'donor123';
    $address    = trim($_POST['address']     ?? '');
    $city       = trim($_POST['city']        ?? '');
    $bloodGroup = trim($_POST['blood_group'] ?? '');
    $contact    = trim($_POST['contact']     ?? '');
    $gender     = trim($_POST['gender']      ?? '');

    if (!$firstName || !$lastName || !$email || !$bloodGroup || !$gender) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!in_array($bloodGroup, bloodGroups(), true)) {
        $error = 'Invalid blood group.';
    } elseif (!in_array($gender, ['Male','Female'], true)) {
        $error = 'Invalid gender.';
    } else {
        $check = $pdo->prepare("SELECT id FROM donors WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'A donor with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO donors
                (first_name,last_name,email,password,address,city,blood_group,contact,gender)
                VALUES (?,?,?,?,?,?,?,?,?)");
            try {
                $stmt->execute([$firstName,$lastName,$email,$hashed,$address,$city,$bloodGroup,$contact,$gender]);
                $success = "Donor added successfully! Default password: <strong>donor123</strong>";
            } catch (PDOException $ex) {
                $error = 'Failed to add donor.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Donor — Admin</title>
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
            <h1>Add <span style="color:var(--red)">New Donor</span></h1>
            <a href="donors.php" style="font-size:0.9rem;color:var(--mid);text-decoration:none;">← Back to Donors</a>
        </div>
        <div style="max-width:600px;">
            <?php if ($error):   ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert alert-success"><?= $success ?> &nbsp;<a href="donors.php">View all donors</a></div><?php endif; ?>

            <div class="card" style="padding:2rem;">
                <form method="POST">
                    <?= csrfField() ?>
                    <div class="form-row">
                        <div class="form-group"><label>First Name *</label><input type="text" name="first_name" required></div>
                        <div class="form-group"><label>Last Name *</label><input type="text" name="last_name" required></div>
                    </div>
                    <div class="form-group"><label>Email *</label><input type="email" name="email" required></div>
                    <div class="form-group"><label>Address</label><input type="text" name="address"></div>
                    <div class="form-row">
                        <div class="form-group"><label>City</label><input type="text" name="city"></div>
                        <div class="form-group"><label>Contact</label><input type="text" name="contact"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Blood Group *</label>
                            <select name="blood_group" required>
                                <option value="">Select...</option>
                                <?php foreach(bloodGroups() as $g): ?>
                                    <option value="<?= e($g) ?>"><?= e($g) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Gender *</label>
                            <select name="gender" required>
                                <option value="">Select...</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                    </div>
                    <div class="alert alert-info" style="font-size:0.85rem;">Default password will be <strong>donor123</strong>. The donor can change it after logging in.</div>
                    <button type="submit" class="btn btn-primary btn-full">Add Donor</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
