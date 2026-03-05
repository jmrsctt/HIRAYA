<?php
session_start();
// Climb 3 levels up to reach auth/login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../auth/login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "hiraya_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetching your actual database data
$sql = "SELECT * FROM companies WHERE status = 'active'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HIRAYA - Companies</title>
    <link rel="stylesheet" href="../../../asset/css/style.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 40px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .tag { background: #e8f5f3; color: #00a68a; padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; margin-right: 5px; }
    </style>
</head>
<body>
    <div style="margin-bottom: 20px;">
        <a href="../../../index.php" style="text-decoration:none; color:#00a68a;">← Back to Dashboard</a>
    </div>
    
    <h1 style="color: #004d40;">Verified Employers</h1>
    
    <div class="grid">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p style="color: #666;"><strong><?php echo htmlspecialchars($row['industry']); ?></strong> | <?php echo htmlspecialchars($row['location']); ?></p>
                    <div style="margin-top: 10px;">
                        <?php 
                        $tags = explode(',', $row['tags']);
                        foreach($tags as $tag) echo '<span class="tag">'.trim($tag).'</span>';
                        ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No companies found. Make sure your database table 'companies' is populated!</p>
        <?php endif; ?>
    </div>
</body>
</html>