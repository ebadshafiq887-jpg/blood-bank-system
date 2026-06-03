<?php require_once 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blood Information — BloodBank</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div style="background:linear-gradient(135deg,#1a1a1a,#3a0a10);color:#fff;padding:3rem 1.5rem;text-align:center;">
    <h1 style="font-family:'Playfair Display',serif;font-size:2.5rem;">
        Blood <span style="color:var(--red-light);">Information</span>
    </h1>
    <p style="color:#bbb;margin-top:0.5rem;">Everything you need to know about blood and donation</p>
</div>

<section class="section">
    <div class="container">
        <h2 class="section-title">What Is <span>Blood</span>?</h2>
        <p style="max-width:780px;margin:0 auto 2rem;color:var(--mid);line-height:1.8;text-align:center;">
            Blood is the fluid of life. It is a specialized body fluid that delivers oxygen and nutrients to all cells
            and carries away metabolic waste. An average adult has roughly 5 litres of blood circulating through the
            heart, arteries, veins, and capillaries.
        </p>
    </div>
</section>

<section class="section" style="background:#fff;padding-top:1rem;">
    <div class="container">
        <h2 class="section-title">Blood <span>Components</span></h2>
        <p class="section-sub">What's inside every drop you donate</p>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.2rem;">
            <?php
            $components = [
                ['🔴', 'Red Blood Cells', 'Carry oxygen from the lungs to body tissues and return carbon dioxide to the lungs.'],
                ['⚪', 'White Blood Cells', 'Defend the body against infection and foreign invaders.'],
                ['🟡', 'Plasma',          'The liquid portion that carries cells, proteins, hormones, and nutrients throughout the body.'],
                ['🟣', 'Platelets',       'Small cell fragments that help blood clot and stop bleeding.'],
            ];
            foreach ($components as [$icon, $title, $desc]): ?>
            <div class="card" style="padding:1.5rem;text-align:center;">
                <div style="font-size:2.5rem;margin-bottom:0.5rem;"><?= $icon ?></div>
                <div style="font-weight:600;font-family:'Playfair Display',serif;margin-bottom:0.3rem;"><?= e($title) ?></div>
                <div style="color:var(--mid);font-size:0.88rem;line-height:1.6;"><?= e($desc) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title">Eligibility to <span>Donate</span></h2>
        <p class="section-sub">Basic requirements for a safe donation</p>
        <div style="max-width:760px;margin:0 auto;">
            <ul style="line-height:2;color:#333;list-style:none;padding:0;">
                <li>✅ Age between 18 and 65 years</li>
                <li>✅ Weight at least 50 kg (110 lbs)</li>
                <li>✅ Haemoglobin level above 12.5 g/dL</li>
                <li>✅ Pulse between 50–100 beats per minute</li>
                <li>✅ Blood pressure within the normal range</li>
                <li>✅ No fever, cold, or active infection at the time of donation</li>
                <li>❌ Have not donated whole blood in the past 3 months</li>
                <li>❌ Are not pregnant or breastfeeding</li>
            </ul>
        </div>
    </div>
</section>

<section class="section" style="background:#fff;padding-top:1rem;">
    <div class="container">
        <h2 class="section-title">Blood Group <span>Compatibility</span></h2>
        <p class="section-sub">Who can give and receive from whom</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Blood Group</th>
                        <th>Can Donate To</th>
                        <th>Can Receive From</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $compat = [
                        'A+'  => ['A+, AB+',          'A+, A-, O+, O-'],
                        'A-'  => ['A+, A-, AB+, AB-', 'A-, O-'],
                        'B+'  => ['B+, AB+',          'B+, B-, O+, O-'],
                        'B-'  => ['B+, B-, AB+, AB-', 'B-, O-'],
                        'AB+' => ['AB+ only',         'All blood groups'],
                        'AB-' => ['AB+, AB-',         'AB-, A-, B-, O-'],
                        'O+'  => ['A+, B+, O+, AB+',  'O+, O-'],
                        'O-'  => ['All blood groups', 'O- only'],
                    ];
                    foreach ($compat as $group => [$donate, $receive]): ?>
                    <tr>
                        <td><span class="badge badge-red" style="font-size:0.9rem;"><?= e($group) ?></span></td>
                        <td><?= e($donate) ?></td>
                        <td><?= e($receive) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section">
    <div class="container" style="text-align:center;">
        <h2 class="section-title">Ready to <span>Help</span>?</h2>
        <p class="section-sub">Register as a donor or request blood for someone in need</p>
        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;margin-top:1.5rem;">
            <a href="register.php"      class="btn btn-primary">Become a Donor</a>
            <a href="request_blood.php" class="btn btn-dark">Request Blood</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
