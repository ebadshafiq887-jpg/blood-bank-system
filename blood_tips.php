<?php require_once 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blood Tips & Facts — BloodBank</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<!-- Header -->
<div style="background:linear-gradient(135deg,#1a1a1a,#3a0a10);color:#fff;padding:3rem 1.5rem;text-align:center;">
    <h1 style="font-family:'Playfair Display',serif;font-size:2.5rem;">
        Blood Tips & <span style="color:var(--red-light);">Facts</span>
    </h1>
    <p style="color:#bbb;margin-top:0.5rem;">Everything you need to know before and after donating blood</p>
</div>

<!-- TIPS -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Before <span>Donation</span></h2>
        <p class="section-sub">Prepare your body for a safe and comfortable donation</p>
        <div class="tips-grid">
            <?php
            $tips = [
                'Drink plenty of water the night and morning before you donate.',
                'Eat breakfast to help keep your blood sugar stable.',
                'Eat iron-rich foods for 2 weeks before your appointment — spinach, whole grains, eggs, and beef are excellent choices.',
                'Avoid fatty foods for 24 hours before you donate, as fat in your blood can affect testing.',
                'Avoid smoking on the day before donating blood.',
                'Get a good night\'s sleep before your donation appointment.',
                'Wear comfortable, loose-fitting clothing with sleeves that roll up easily.',
                'Bring a valid ID and any donor card from previous donations.',
            ];
            foreach ($tips as $i => $tip): ?>
            <div class="tip-card">
                <div class="tip-num"><?= $i+1 ?></div>
                <div class="tip-text"><?= $tip ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- AFTER DONATION -->
<section class="section" style="background:#fff;padding-top:1rem;">
    <div class="container">
        <h2 class="section-title">After <span>Donation</span></h2>
        <p class="section-sub">Take care of yourself after giving the gift of life</p>
        <div class="tips-grid">
            <?php
            $after = [
                'Have a snack after the donation and rest for a few minutes before leaving the site.',
                'Eat a protein-rich meal after donation — beef, chicken, or legumes.',
                'Drink extra fluids for the next 24–48 hours.',
                'You can smoke 3 hours after donation, but waiting longer is better.',
                'Avoid strenuous physical activity for the rest of the day.',
                'Ask for a blanket if your hands or feet feel cold during or after donation.',
                'Keep the bandage on for at least 4–5 hours after donation.',
                'If you feel dizzy or faint, lie down and raise your feet above your heart level.',
            ];
            foreach ($after as $i => $tip): ?>
            <div class="tip-card">
                <div class="tip-num" style="background:var(--dark);"><?= $i+1 ?></div>
                <div class="tip-text"><?= $tip ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- BLOOD FACTS -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Blood <span>Facts</span></h2>
        <p class="section-sub">Did you know?</p>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1.2rem;">
            <?php
            $facts = [
                ['🩸','Blood is the fluid of life','It circulates through the heart, arteries, veins and capillaries carrying nourishment and oxygen to every cell.'],
                ['💧','Human body contains 4.7–5.5 litres','A woman has approximately 4.7 litres of blood while men have around 5.6 litres on average.'],
                ['🌍','Blood makes up 7% of body weight','It is one of the heaviest components of the human body proportionally.'],
                ['♻️','400 million litres recycled daily','Each day, 400 million gallons of recycled blood are pumped through the kidneys for filtration.'],
                ['👶','Newborns have very little blood','A newborn baby has about one cup (250ml) of blood in his or her body.'],
                ['🦠','White cells are the body\'s defence','White blood cells are the body\'s primary defence against infection and foreign invaders.'],
                ['❤️','One donation saves up to 3 lives','A single pint of donated blood can be separated into components to help multiple patients.'],
                ['⏱️','Donation takes only 10–15 minutes','The actual blood collection process is quick; total time is about an hour including check-in.'],
            ];
            foreach ($facts as [$icon, $title, $desc]): ?>
            <div class="card" style="display:flex;gap:1rem;align-items:flex-start;">
                <div style="font-size:2rem;flex-shrink:0;"><?= $icon ?></div>
                <div>
                    <div style="font-weight:600;margin-bottom:0.3rem;"><?= $title ?></div>
                    <div style="color:var(--mid);font-size:0.88rem;line-height:1.6;"><?= $desc ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Blood group compatibility -->
<section class="section" style="background:#fff;padding-top:1rem;">
    <div class="container">
        <h2 class="section-title">Blood Group <span>Compatibility</span></h2>
        <p class="section-sub">Who can donate to whom?</p>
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
                        'A+'  => ['A+, AB+',           'A+, A-, O+, O-'],
                        'A-'  => ['A+, A-, AB+, AB-',  'A-, O-'],
                        'B+'  => ['B+, AB+',            'B+, B-, O+, O-'],
                        'B-'  => ['B+, B-, AB+, AB-',  'B-, O-'],
                        'AB+' => ['AB+ only',           'All blood groups'],
                        'AB-' => ['AB+, AB-',           'AB-, A-, B-, O-'],
                        'O+'  => ['A+, B+, O+, AB+',   'O+, O-'],
                        'O-'  => ['All blood groups',   'O- only'],
                    ];
                    foreach ($compat as $group => [$donate, $receive]): ?>
                    <tr>
                        <td><span class="badge badge-red" style="font-size:0.9rem;"><?= $group ?></span></td>
                        <td><?= $donate ?></td>
                        <td><?= $receive ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
