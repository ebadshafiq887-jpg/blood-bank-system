<?php $cur = basename($_SERVER['PHP_SELF']); ?>
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        ❤ <span style="color:var(--red-light);">Blood</span>Bank
        <div class="sub">Admin Panel</div>
    </div>
    <div class="sidebar-nav">
        <a href="dashboard.php" class="<?= $cur==='dashboard.php'?'active':'' ?>">📊 Dashboard</a>
        <a href="donors.php"    class="<?= $cur==='donors.php'?'active':'' ?>">🩸 Manage Donors</a>
        <a href="requests.php"  class="<?= $cur==='requests.php'?'active':'' ?>">📋 Blood Requests</a>
        <a href="add_donor.php" class="<?= $cur==='add_donor.php'?'active':'' ?>">➕ Add Donor</a>
        <a href="../index.php">🌐 View Site</a>
        <div class="spacer"></div>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>
</aside>
