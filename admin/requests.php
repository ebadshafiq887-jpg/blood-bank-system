<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$pdo = getConnection();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['req_id'])) {
    csrfCheck();
    $reqId  = (int)$_POST['req_id'];
    $status = $_POST['status'] ?? 'pending';
    if (!in_array($status, ['pending','fulfilled','cancelled'], true)) $status = 'pending';
    $pdo->prepare("UPDATE blood_requests SET status = ? WHERE id = ?")->execute([$status, $reqId]);
    $msg = '<div class="alert alert-success">Request status updated.</div>';
}

$requests = $pdo->query("SELECT * FROM blood_requests ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blood Requests — Admin</title>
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
            <h1>Blood <span style="color:var(--red)">Requests</span></h1>
        </div>
        <?= $msg ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Name</th><th>Blood</th><th>City</th><th>Contact</th><th>Message</th><th>Status</th><th>Date</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                    <tr><td colspan="9" style="text-align:center;padding:2rem;color:var(--mid);">No blood requests yet.</td></tr>
                    <?php else: ?>
                    <?php foreach ($requests as $i => $r): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= e($r['requester_name']) ?></td>
                        <td><span class="badge badge-red"><?= e($r['blood_group']) ?></span></td>
                        <td><?= e($r['city']) ?></td>
                        <td><?= e($r['requester_contact']) ?></td>
                        <td style="font-size:0.82rem;max-width:180px;"><?= e($r['message']) ?></td>
                        <td>
                            <span class="badge <?= $r['status']==='fulfilled'?'badge-green':'badge-red' ?>">
                                <?= ucfirst(e($r['status'])) ?>
                            </span>
                        </td>
                        <td style="font-size:0.82rem;"><?= e(date('d M Y', strtotime($r['created_at']))) ?></td>
                        <td>
                            <form method="POST" style="display:flex;gap:0.4rem;">
                                <?= csrfField() ?>
                                <input type="hidden" name="req_id" value="<?= (int)$r['id'] ?>">
                                <select name="status" style="padding:0.3rem;font-size:0.8rem;border-radius:6px;border:1px solid #ddd;">
                                    <option value="pending"   <?= $r['status']==='pending'?'selected':''   ?>>Pending</option>
                                    <option value="fulfilled" <?= $r['status']==='fulfilled'?'selected':'' ?>>Fulfilled</option>
                                    <option value="cancelled" <?= $r['status']==='cancelled'?'selected':'' ?>>Cancelled</option>
                                </select>
                                <button type="submit" class="btn btn-primary" style="padding:0.3rem 0.7rem;font-size:0.8rem;">Save</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
