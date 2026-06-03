<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isLoggedIn())      redirect('edit_profile.php');
if (isAdminLoggedIn()) redirect('admin/dashboard.php');

$error = '';
$mode  = ($_GET['mode'] ?? 'donor') === 'admin' ? 'admin' : 'donor';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    $pdo   = getConnection();
    $email = trim($_POST['email']    ?? '');
    $pass  = $_POST['password'] ?? '';
    $mode  = ($_POST['mode'] ?? 'donor') === 'admin' ? 'admin' : 'donor';

    if (!$email || !$pass) {
        $error = 'Please enter your email and password.';
    } elseif ($mode === 'admin') {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        if ($row && password_verify($pass, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']    = $row['id'];
            $_SESSION['admin_email'] = $row['email'];
            redirect('admin/dashboard.php');
        }
        $error = 'Invalid admin email or password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM donors WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        if ($row && password_verify($pass, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['donor_id']   = $row['id'];
            $_SESSION['donor_name'] = $row['first_name'];
            redirect('edit_profile.php');
        }
        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $mode==='admin' ? 'Admin' : 'Donor' ?> Login — BloodBank</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="auth-wrapper">
    <div class="auth-box">
        <h2><?= $mode==='admin' ? 'Admin' : 'Donor' ?> <span style="color:var(--red);">Login</span></h2>
        <p>Sign in to <?= $mode==='admin' ? 'access the admin panel' : 'manage your donor profile' ?></p>

        <div style="display:flex;gap:0.5rem;margin-bottom:1rem;">
            <a href="login.php?mode=donor" class="btn <?= $mode==='donor'?'btn-primary':'btn-outline' ?>" style="flex:1;padding:0.5rem;font-size:0.85rem;">Donor</a>
            <a href="login.php?mode=admin" class="btn <?= $mode==='admin'?'btn-primary':'btn-outline' ?>" style="flex:1;padding:0.5rem;font-size:0.85rem;">Admin</a>
        </div>

        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

        <form method="POST" action="login.php">
            <?= csrfField() ?>
            <input type="hidden" name="mode" value="<?= e($mode) ?>">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="<?= $mode==='admin'?'admin@bloodbank.com':'your@email.com' ?>" required value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Your password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Sign In</button>
        </form>

        <?php if ($mode==='donor'): ?>
        <div class="auth-link">Don't have an account? <a href="register.php">Register here</a></div>
        <?php else: ?>
        <div class="auth-link" style="font-size:0.8rem;color:var(--mid);">Default: admin@bloodbank.com / admin123</div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
