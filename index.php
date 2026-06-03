<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$pdo = getConnection();

$totalDonors = (int)$pdo->query("SELECT COUNT(*) c FROM donors WHERE available=1")->fetchColumn();
$totalCities = (int)$pdo->query("SELECT COUNT(DISTINCT city) c FROM donors WHERE city IS NOT NULL AND city <> ''")->fetchColumn();
$totalGroups = 8;

$donors = [];
$searched = false;
$searchCity  = trim($_GET['city'] ?? '');
$searchGroup = trim($_GET['blood_group'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'GET' && (isset($_GET['city']) || isset($_GET['blood_group']))) {
    $searched = true;
    $sql = "SELECT * FROM donors WHERE available=1";
    $params = [];
    if ($searchCity !== '') {
        $sql .= " AND city LIKE ?";
        $params[] = '%' . $searchCity . '%';
    }
    if ($searchGroup !== '' && in_array($searchGroup, bloodGroups(), true)) {
        $sql .= " AND blood_group = ?";
        $params[] = $searchGroup;
    }
    $sql .= " ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $donors = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online Blood Bank System</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<section class="hero">
    <div class="hero-content">
        <div>
            <h1>Save A Life.<br><span>Donate Blood</span> Today.</h1>
            <p>Register as a blood donor and become the reason for a saved life. Every drop counts — be a hero in someone's story.</p>
            <a href="register.php" class="btn btn-primary">Become a Donor</a>
            &nbsp;
            <a href="request_blood.php" class="btn btn-outline" style="color:#fff;border-color:rgba(255,255,255,0.4);">Request Blood</a>
            &nbsp;
            <a href="blood_tips.php" class="btn btn-outline" style="color:#fff;border-color:rgba(255,255,255,0.4);">Blood Tips</a>
        </div>

        <div class="search-card">
            <h3>🔍 Find a Blood Donor</h3>
            <form method="GET" action="index.php">
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" placeholder="e.g. Bahawalpur, Lahore..."
                           value="<?= e($searchCity) ?>">
                </div>
                <div class="form-group">
                    <label>Blood Group</label>
                    <select name="blood_group">
                        <option value="">All Blood Groups</option>
                        <?php foreach(bloodGroups() as $g): ?>
                            <option value="<?= e($g) ?>" <?= $searchGroup===$g?'selected':'' ?>><?= e($g) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Search Donors</button>
            </form>
        </div>
    </div>
</section>

<div class="stats-bar">
    <div class="stats-inner">
        <div><div class="stat-num"><?= $totalDonors ?>+</div><div class="stat-label">Registered Donors</div></div>
        <div><div class="stat-num"><?= $totalCities ?>+</div><div class="stat-label">Cities Covered</div></div>
        <div><div class="stat-num"><?= $totalGroups ?></div><div class="stat-label">Blood Groups Available</div></div>
    </div>
</div>

<?php if ($searched): ?>
<section class="section">
    <div class="container">
        <h2 class="section-title">Search <span>Results</span></h2>
        <p class="section-sub">
            <?= count($donors) ?> donor(s) found
            <?= $searchGroup ? "for blood group <strong>" . e($searchGroup) . "</strong>" : '' ?>
            <?= $searchCity  ? "in <strong>" . e($searchCity) . "</strong>" : '' ?>
        </p>

        <?php if (empty($donors)): ?>
            <div class="alert alert-info">No donors found for your search. Try a different city or blood group.</div>
        <?php else: ?>
            <div class="donor-grid">
                <?php foreach ($donors as $d): ?>
                <div class="card donor-card">
                    <div class="blood-badge"><?= e($d['blood_group']) ?></div>
                    <div class="donor-name"><?= e($d['first_name'].' '.$d['last_name']) ?></div>
                    <div class="donor-meta">
                        <span>📍 <?= e($d['city']) ?></span>
                        <span>📞 <?= e($d['contact']) ?></span>
                    </div>
                    <div class="donor-meta" style="margin-top:0.4rem;">
                        <span>✉️ <?= e($d['email']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <h2 class="section-title">How It <span>Works</span></h2>
        <p class="section-sub">Simple steps to connect donors with those in need</p>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.5rem;">
            <?php $steps = [
                ['🩸','Register','Sign up as a donor with your blood group and city'],
                ['🔍','Search','Patients search donors by city and blood group'],
                ['📞','Connect','Contact the donor directly via phone or email'],
                ['💉','Donate','Go to the donation center and save a life']
            ];
            foreach ($steps as [$icon, $title, $desc]): ?>
            <div class="card" style="text-align:center;padding:2rem 1.5rem;">
                <div style="font-size:2.5rem;margin-bottom:1rem;"><?= $icon ?></div>
                <div style="font-family:'Playfair Display',serif;font-size:1.1rem;margin-bottom:0.5rem;"><?= e($title) ?></div>
                <div style="color:var(--mid);font-size:0.9rem;line-height:1.6;"><?= e($desc) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
