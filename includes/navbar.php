<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$current = basename($_SERVER['PHP_SELF']);
?>
<nav>
    <a href="index.php" class="nav-logo">
        ❤ <span>Blood</span>Bank
    </a>
    <div class="nav-links">
        <a href="index.php"          class="<?= $current==='index.php'?'active':'' ?>">Home</a>
        <a href="blood_info.php"     class="<?= $current==='blood_info.php'?'active':'' ?>">Blood Info</a>
        <a href="blood_tips.php"     class="<?= $current==='blood_tips.php'?'active':'' ?>">Blood Tips</a>
        <a href="request_blood.php"  class="<?= $current==='request_blood.php'?'active':'' ?>">Request Blood</a>
        <?php if (isset($_SESSION['donor_id'])): ?>
            <a href="edit_profile.php" class="<?= $current==='edit_profile.php'?'active':'' ?>">My Profile</a>
            <a href="logout.php" class="btn-nav">Logout</a>
        <?php else: ?>
            <a href="login.php"    class="<?= $current==='login.php'?'active':'' ?>">Sign In</a>
            <a href="register.php" class="btn-nav">Register</a>
        <?php endif; ?>
    </div>
</nav>
