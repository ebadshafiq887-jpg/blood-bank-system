<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$pdo = getConnection();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    if (isset($_POST['delete_id'])) {
        $id = (int)$_POST['delete_id'];
        $pdo->prepare("DELETE FROM donors WHERE id = ?")->execute([$id]);
        $msg = '<div class="alert alert-success">Donor deleted successfully.</div>';
    } elseif (isset($_POST['toggle_id'])) {
        $id = (int)$_POST['toggle_id'];
        $pdo->prepare("UPDATE donors SET available = 1 - available WHERE id = ?")->execute([$id]);
        $msg = '<div class="alert alert-success">Donor availability updated.</div>';
    }
}

$search      = trim($_GET['search'] ?? '');
$filterGroup = trim($_GET['group']  ?? '');

$sql = "SELECT * FROM donors WHERE 1=1";
$params = [];
if ($search !== '') {
    $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR city LIKE ? OR email LIKE ?)";
    $like = '%' . $search . '%';
    $params = [$like, $like, $like, $like];
}
if ($filterGroup !== '' && in_array($filterGroup, bloodGroups(), true)) {
    $sql .= " AND blood_group = ?";
    $params[] = $filterGroup;
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$donors = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Donors — Admin</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav>
    <a href="../index.php" class="nav-logo">❤ <span>Blood</span>Bank</a>
    <div class="nav-links">
        <span style="color:#aaa;font-size:0.85rem;">Admin Panel</span>
        <a href="logout.php" class="btn-nav">Logout</a>
    </div>
</nav>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-main">
        <div class="admin-header">
            <h1>Manage <span style="color:var(--red)">Donors</span></h1>
        </div>

        <?= $msg ?>

        <form method="GET" style="display:flex;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:200px;">
                <label>Search</label>
                <input type="text" name="search" placeholder="Name, city, email..." value="<?= e($search) ?>">
            </div>
            <div class="form-group" style="margin:0;">
                <label>Blood Group</label>
                <select name="group">
                    <option value="">All Groups</option>
                    <?php foreach(bloodGroups() as $g): ?>
                        <option value="<?= e($g) ?>" <?= $filterGroup===$g?'selected':'' ?>><?= e($g) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="donors.php" class="btn btn-outline">Reset</a>
            <a href="add_donor.php" class="btn btn-dark">+ Add Donor</a>
        </form>

        <p style="color:var(--mid);font-size:0.85rem;margin-bottom:1rem;"><?= count($donors) ?> donor(s) found</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Name</th><th>Email</th><th>Blood</th>
                        <th>City</th><th>Contact</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($donors)): ?>
                    <tr><td colspan="8" style="text-align:center;color:var(--mid);padding:2rem;">No donors found.</td></tr>
                    <?php else: ?>
                    <?php foreach ($donors as $i => $d): ?>
                    <tr>
                        <td style="color:var(--mid);"><?= $i+1 ?></td>
                        <td style="font-weight:500;"><?= e($d['first_name'].' '.$d['last_name']) ?></td>
                        <td style="font-size:0.85rem;"><?= e($d['email']) ?></td>
                        <td><span class="badge badge-red"><?= e($d['blood_group']) ?></span></td>
                        <td><?= e($d['city']) ?></td>
                        <td><?= e($d['contact']) ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <?= csrfField() ?>
                                <input type="hidden" name="toggle_id" value="<?= (int)$d['id'] ?>">
                                <button type="submit"
                                        class="badge <?= $d['available']?'badge-green':'badge-red' ?>"
                                        style="cursor:pointer;border:0;"
                                        title="Click to toggle">
                                    <?= $d['available'] ? 'Available' : 'Unavailable' ?>
                                </button>
                            </form>
                        </td>
                        <td style="white-space:nowrap;">
                            <a href="edit_donor.php?id=<?= (int)$d['id'] ?>"
                               class="btn btn-outline" style="padding:0.3rem 0.8rem;font-size:0.8rem;">Edit</a>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this donor?');">
                                <?= csrfField() ?>
                                <input type="hidden" name="delete_id" value="<?= (int)$d['id'] ?>">
                                <button type="submit" class="btn btn-primary"
                                        style="padding:0.3rem 0.8rem;font-size:0.8rem;background:#c62828;border:0;">
                                    Delete
                                </button>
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
