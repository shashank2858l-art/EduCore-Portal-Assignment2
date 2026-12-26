<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

function clean(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

date_default_timezone_set('Asia/Kolkata');

$name     = clean($_POST["name"] ?? "");
$usn      = strtoupper(clean($_POST["usn"] ?? ""));
$dob      = clean($_POST["dob"] ?? "");
$gender   = clean($_POST["gender"] ?? "");
$email    = clean($_POST["email"] ?? "");
$mobile   = clean($_POST["mobile"] ?? "");
$address  = clean($_POST["address"] ?? "");
$course   = clean($_POST["course"] ?? "");
$semester = clean($_POST["semester"] ?? "");
$skills   = array_map('clean', is_array($_POST["skills"] ?? null) ? $_POST["skills"] : []);

$parts    = preg_split('/\s+/', $name);
$initials = strtoupper(substr($parts[0] ?? 'S', 0, 1) . substr($parts[1] ?? '', 0, 1));
$refId    = 'EDU-' . strtoupper(substr(hash('crc32b', $usn . $email . microtime()), 0, 6));
$issuedAt = date('d M Y, h:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Student ID — <?= $refId ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar no-print">
        <div class="brand">
            <span class="brand-dot"></span>
            <span>EduCore <strong>Portal</strong></span>
        </div>
        <span class="badge ok">Registration Confirmed</span>
    </header>

    <main class="result-wrap">
        <div class="id-card issued">
            <div class="id-card-head">
                <span>EDUCORE INSTITUTE OF TECHNOLOGY</span>
                <span class="ref-code"><?= $refId ?></span>
            </div>
            <div class="id-card-body">
                <div class="avatar"><?= $initials ?: 'ST' ?></div>
                <div class="id-meta">
                    <h2><?= $name ?></h2>
                    <p class="usn-line">USN: <?= $usn ?></p>
                </div>
            </div>
            <div class="id-grid">
                <div><span>BRANCH</span><strong><?= $course ?></strong></div>
                <div><span>SEMESTER</span><strong><?= $semester ?></strong></div>
                <div><span>GENDER</span><strong><?= $gender ?></strong></div>
                <div><span>DOB</span><strong><?= $dob ?></strong></div>
            </div>
            <div class="detail-list">
                <p><span>Email</span><strong><?= $email ?></strong></p>
                <p><span>Mobile</span><strong><?= $mobile ?></strong></p>
                <p><span>Address</span><strong><?= $address ?></strong></p>
                <p><span>Tracks</span><strong><?= $skills ? implode(', ', $skills) : 'General' ?></strong></p>
            </div>
            <div class="id-foot">
                <span>Issued: <?= $issuedAt ?></span>
                <span>Verified Entry</span>
            </div>
        </div>

        <div class="actions center no-print">
            <button onclick="window.print()" class="btn-primary">Print ID Card</button>
            <a href="index.php" class="btn-ghost link-btn">New Registration</a>
        </div>
    </main>
</body>
</html>
