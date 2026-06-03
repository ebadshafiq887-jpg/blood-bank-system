<?php
require_once __DIR__ . '/includes/db.php';

$pdo = getConnection();

if ((int)$pdo->query("SELECT COUNT(*) FROM donors")->fetchColumn() > 0) {
    echo "Donors already exist — skipping seed.\n";
    exit;
}

$demo = [
    ['Ali',    'Khan',   'ali@example.com',    'Bahawalpur', 'O+',  '03001234567', 'Male'],
    ['Sara',   'Iqbal',  'sara@example.com',   'Lahore',     'A+',  '03017654321', 'Female'],
    ['Bilal',  'Ahmed',  'bilal@example.com',  'Karachi',    'B+',  '03029876543', 'Male'],
    ['Ayesha', 'Malik',  'ayesha@example.com', 'Lahore',     'AB+', '03031112222', 'Female'],
    ['Usman',  'Tariq',  'usman@example.com',  'Bahawalpur', 'O-',  '03044445555', 'Male'],
    ['Hira',   'Shah',   'hira@example.com',   'Islamabad',  'A-',  '03056667777', 'Female'],
];

$hash = password_hash('donor123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO donors
    (first_name,last_name,email,password,address,city,blood_group,contact,gender,available)
    VALUES (?,?,?,?,?,?,?,?,?,1)");

foreach ($demo as $d) {
    [$fn,$ln,$em,$city,$bg,$ct,$gen] = $d;
    $stmt->execute([$fn,$ln,$em,$hash,'Demo Address',$city,$bg,$ct,$gen]);
}

echo "Seeded " . count($demo) . " demo donors. (Password for all: donor123)\n";
echo "Admin login: admin@bloodbank.com / admin123\n";
