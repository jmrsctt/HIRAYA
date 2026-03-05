<?php
session_start();
$root = $_SERVER['DOCUMENT_ROOT'] . "/New";
require_once $root . "/config/db_connect.php";

// Fetch all jobs
$sql = "SELECT * FROM jobs ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>HIRAYA - Find Jobs</title>
    <link rel="stylesheet" href="../../../asset/css/style.css">
</head>
<body>
    <header>
        <nav>
            <h1>HIRAYA</h1>
            <ul>
                <li><a href="../../../index.php">Home</a></li>
                <li><a href="findjob.php">Find Jobs</a></li>
                <li><a href="../../../auth/logout.php" style="color: red;">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main style="padding: 20px;">
        <h2>Inclusive Job Openings</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
            <?php while($job = $result->fetch_assoc()): ?>
                <div style="border: 1px solid #ddd; padding: 20px; border-radius: 8px; background: white; box-shadow: 2px 2px 10px rgba(0,0,0,0.05);">
                    <h3 style="margin: 0;"><?php echo htmlspecialchars($job['title']); ?></h3>
                    <p style="color: #008080; font-weight: bold;"><?php echo htmlspecialchars($job['company_name']); ?></p>
                    
                    <p>📍 <?php echo htmlspecialchars($job['location']); ?></p>
                    <p>🕒 <?php echo $job['job_type']; ?> (<?php echo $job['arrangement']; ?>)</p>
                    
                    <?php if($job['is_pwd_friendly']): ?>
                        <span style="background: #e0f2f1; color: #008080; padding: 5px 10px; border-radius: 4px; font-size: 0.8rem; font-weight: bold;">♿ PWD Friendly</span>
                    <?php endif; ?>

                    <p style="margin-top: 15px; font-size: 0.9rem; color: #555;">
                        <?php echo substr(htmlspecialchars($job['description']), 0, 100); ?>...
                    </p>
                    
                    <a href="job_details.php?id=<?php echo $job['id']; ?>" style="display: block; margin-top: 15px; color: #001f3f; font-weight: bold;">View Full Details →</a>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
</body>
</html>