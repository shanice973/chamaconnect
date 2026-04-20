<?php
// 1. Tell PHP to ignore the database and just read our JSON file
$jsonFile = "data.json";

if (file_exists($jsonFile)) {
    $jsonData = file_get_contents($jsonFile);
    $data = json_decode($jsonData, true);
} else {
    // Fallback if the file is missing
    $data = [
        "name" => "Shanice Nyaboke",
        "balance" => "Error: No Data",
        "trust_score" => 0,
        "status" => "Offline"
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ChamaConnect Admin Portal</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .dashboard { background: white; padding: 40px; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); width: 320px; text-align: center; border-top: 8px solid #28a745; }
        .trust-badge { background: #e8f5e9; color: #2e7d32; padding: 8px 20px; border-radius: 50px; font-weight: bold; font-size: 14px; margin-bottom: 20px; display: inline-block; }
        h2 { color: #1c1e21; margin: 5px 0; font-size: 24px; }
        .balance { font-size: 32px; color: #28a745; font-weight: 800; margin: 25px 0; }
        .status-dot { height: 10px; width: 10px; background-color: #28a745; border-radius: 50%; display: inline-block; margin-right: 5px; }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="trust-badge">Trust Score: <?php echo $data['trust_score']; ?>%</div>
        <p style="color: #65676b; margin-bottom: 0;">Member Profile</p>
        <h2><?php echo $data['name']; ?></h2>
        <div class="balance">KES <?php echo $data['balance']; ?></div>
        <div style="font-size: 14px; color: #28a745; font-weight: 600;">
            <span class="status-dot"></span> <?php echo $data['status']; ?>
        </div>
        <p style="font-size: 11px; color: #bcc0c4; margin-top: 30px;">ChamaConnect ICDMS v1.0 | Project: SecureCircle</p>
    </div>
</body>
</html>