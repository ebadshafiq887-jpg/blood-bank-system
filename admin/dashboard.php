<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$pdo = getConnection();
$totalDonors  = (int)$pdo->query("SELECT COUNT(*) FROM donors")->fetchColumn();
$availDonors  = (int)$pdo->query("SELECT COUNT(*) FROM donors WHERE available=1")->fetchColumn();
$totalCities  = (int)$pdo->query("SELECT COUNT(DISTINCT city) FROM donors WHERE city IS NOT NULL AND city <> ''")->fetchColumn();
$pendingReqs  = (int)$pdo->query("SELECT COUNT(*) FROM blood_requests WHERE status='pending'")->fetchColumn();
$recentDonors = $pdo->query("SELECT * FROM donors ORDER BY created_at DESC LIMIT 8")->fetchAll();
$groups       = $pdo->query("SELECT blood_group, COUNT(*) cnt FROM donors GROUP BY blood_group ORDER BY cnt DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — BloodBank</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body style="background:var(--cream);">

<nav>
    <a href="../index.php" class="nav-logo">❤ <span>Blood</span>Bank</a>
    <div class="nav-links">
        <span style="color:#aaa;font-size:0.85rem;">Welcome, Admin</span>
        <a href="logout.php" class="btn-nav">Logout</a>
    </div>
</nav>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>

    <div class="admin-main">
        <div class="admin-header">
            <h1>Dashboard <span style="color:var(--red)">Overview</span></h1>
            <p style="color:var(--mid);font-size:0.9rem;">Manage the Online Blood Bank System</p>
        </div>

        <div class="stat-grid">
            <?php
            $stats = [
                ['Total Donors',     $totalDonors, '🩸', 'var(--red)'],
                ['Available Now',    $availDonors, '✅', '#2e7d32'],
                ['Cities Covered',   $totalCities, '📍', '#1565c0'],
                ['Pending Requests', $pendingReqs, '📋', '#ef6c00'],
            ];
            foreach ($stats as [$label, $val, $icon, $color]): ?>
            <div class="stat-card">
                <div class="stat-icon"><?= $icon ?></div>
                <div class="stat-value" style="color:<?= $color ?>;"><?= $val ?></div>
                <div class="stat-label"><?= e($label) ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="admin-grid-2">

            <div>
                <h3 class="admin-section-title">Recent Registrations</h3>
                <div class="table-wrap">
                    <table>
                        <thead><tr>
                            <th>Name</th><th>Blood</th><th>City</th><th>Contact</th><th>Status</th>
                        </tr></thead>
                        <tbody>
                            <?php if (empty($recentDonors)): ?>
                                <tr><td colspan="5" style="text-align:center;padding:1.5rem;color:var(--mid);">No donors yet.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($recentDonors as $d): ?>
                            <tr>
                                <td><?= e($d['first_name'].' '.$d['last_name']) ?></td>
                                <td><span class="badge badge-red"><?= e($d['blood_group']) ?></span></td>
                                <td><?= e($d['city']) ?></td>
                                <td><?= e($d['contact']) ?></td>
                                <td><span class="badge <?= $d['available']?'badge-green':'badge-red' ?>"><?= $d['available']?'Available':'Unavailable' ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div style="margin-top:1rem;">
                    <a href="donors.php" class="btn btn-outline" style="font-size:0.85rem;padding:0.5rem 1.2rem;">View All Donors →</a>
                </div>
            </div>

            <div>
                <h3 class="admin-section-title">By Blood Group</h3>
                <div class="card" style="padding:1.5rem;">
                    <?php foreach ($groups as $g): ?>
                    <div style="margin-bottom:1rem;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:0.3rem;">
                            <span style="font-weight:600;"><?= e($g['blood_group']) ?></span>
                            <span style="color:var(--mid);font-size:0.85rem;"><?= (int)$g['cnt'] ?> donor(s)</span>
                        </div>
                        <div style="background:#f0f0f0;border-radius:4px;height:8px;">
                            <div style="background:var(--red);height:8px;border-radius:4px;width:<?= $totalDonors>0?round($g['cnt']/$totalDonors*100):0 ?>%;"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($groups)): ?>
                        <p style="color:var(--mid);font-size:0.9rem;">No donors registered yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
