<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isLoggedIn()) redirect('edit_profile.php');

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    $pdo = getConnection();

    $firstName  = trim($_POST['first_name'] ?? '');
    $lastName   = trim($_POST['last_name']  ?? '');
    $email      = trim($_POST['email']      ?? '');
    $password   = $_POST['password'] ?? '';
    $confirm    = $_POST['confirm']  ?? '';
    $address    = trim($_POST['address']    ?? '');
    $city       = trim($_POST['city']       ?? '');
    $bloodGroup = trim($_POST['blood_group']?? '');
    $contact    = trim($_POST['contact']    ?? '');
    $gender     = trim($_POST['gender']     ?? '');

    if (!$firstName || !$lastName || !$email || !$password || !$bloodGroup || !$gender) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 5) {
        $error = 'Password must be at least 5 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!in_array($bloodGroup, bloodGroups(), true)) {
        $error = 'Invalid blood group.';
    } elseif (!in_array($gender, ['Male','Female'], true)) {
        $error = 'Invalid gender.';
    } else {
        $check = $pdo->prepare("SELECT id FROM donors WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO donors
                (first_name,last_name,email,password,address,city,blood_group,contact,gender)
                VALUES (?,?,?,?,?,?,?,?,?)");
            try {
                $stmt->execute([$firstName,$lastName,$email,$hashed,$address,$city,$bloodGroup,$contact,$gender]);
                $success = 'Registration successful! You can now <a href="login.php">sign in</a>.';
            } catch (PDOException $ex) {
                $error = 'Registration failed. Please try again.';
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
<title>Donor Registration — BloodBank</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div style="max-width:600px;margin:3rem auto;padding:0 1.5rem;">
    <div class="card" style="padding:2.5rem;">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.8rem;margin-bottom:0.3rem;">
            Donor <span style="color:var(--red);">Sign Up</span>
        </h2>
        <p style="color:var(--mid);margin-bottom:2rem;">Register to become a life saver in your community.</p>

        <?php if ($error):   ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" action="register.php">
            <?= csrfField() ?>
            <div class="form-row">
                <div class="form-group">
                    <label>First Name *</label>
                    <input type="text" name="first_name" placeholder="John" required value="<?= e($_POST['first_name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" placeholder="Doe" required value="<?= e($_POST['last_name'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" placeholder="john@example.com" required value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" placeholder="Min 5 characters" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password *</label>
                    <input type="password" name="confirm" placeholder="Repeat password" required>
                </div>
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" placeholder="Street address" value="<?= e($_POST['address'] ?? '') ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" placeholder="City name" value="<?= e($_POST['city'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="contact" placeholder="03XXXXXXXXX" value="<?= e($_POST['contact'] ?? '') ?>">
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
                    <label>Gender *</label>
                    <select name="gender" required>
                        <option value="">Select...</option>
                        <option value="Male"   <?= (($_POST['gender'] ?? '')==='Male')?'selected':'' ?>>Male</option>
                        <option value="Female" <?= (($_POST['gender'] ?? '')==='Female')?'selected':'' ?>>Female</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-full" style="margin-top:0.5rem;">Create Account</button>
        </form>
        <?php endif; ?>

        <div class="auth-link">Already have an account? <a href="login.php">Sign In</a></div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
