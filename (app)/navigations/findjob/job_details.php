<?php
session_start();
$root = $_SERVER['DOCUMENT_ROOT'] . "/New";
require_once $root . "/config/db_connect.php";

// 1. Get the Job ID from the URL
if (!isset($_GET['id'])) {
    header("Location: findjob.php");
    exit();
}

$job_id = intval($_GET['id']);

// 2. Fetch Job Details
$sql = "SELECT * FROM jobs WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $job_id);
$stmt->execute();
$result = $stmt->get_result();
$job = $result->fetch_assoc();

if (!$job) {
    die("Job listing not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($job['title']); ?> - HIRAYA</title>
    <link rel="stylesheet" href="../../../asset/css/style.css">
    <style>
        .details-container { max-width: 800px; margin: 40px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .badge { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; margin-bottom: 10px; }
        .pwd-badge { background: #e0f2f1; color: #008080; }
        .apply-btn { background: #001f3f; color: white; padding: 15px 30px; border-radius: 5px; text-decoration: none; display: inline-block; font-weight: bold; margin-top: 20px; transition: 0.3s; }
        .apply-btn:hover { background: #008080; }
    </style>
</head>
<body>
    <header>
        <nav>
            <h1>HIRAYA</h1>
            <ul>
                <li><a href="../../../index.php">Home</a></li>
                <li><a href="findjob.php">← Back to Jobs</a></li>
            </ul>
        </nav>
    </header>

    <div class="details-container">
        <?php if($job['is_pwd_friendly']): ?>
            <span class="badge pwd-badge">♿ Inclusive Opportunity (PWD Friendly)</span>
        <?php endif; ?>

        <h2 style="font-size: 2.2rem; color: #001f3f; margin-bottom: 5px;"><?php echo htmlspecialchars($job['title']); ?></h2>
        <p style="font-size: 1.2rem; color: #666; margin-bottom: 25px;">at <strong><?php echo htmlspecialchars($job['company_name']); ?></strong></p>

        <hr style="border: 0.5px solid #eee; margin-bottom: 25px;">

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
            <div>
                <p><strong>📍 Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
                <p><strong>🕒 Arrangement:</strong> <?php echo $job['arrangement']; ?></p>
            </div>
            <div>
                <p><strong>💰 Salary:</strong> <?php echo htmlspecialchars($job['salary_range']); ?></p>
                <p><strong>💼 Job Type:</strong> <?php echo $job['job_type']; ?></p>
            </div>
        </div>

        <h4 style="color: #001f3f; margin-top: 30px; border-bottom: 2px solid #f4f7f6; padding-bottom: 10px;">Job Description & Responsibilities</h4>
        <div style="line-height: 1.7; color: #444;">
            <?php echo nl2br(htmlspecialchars($job['description'])); ?>
        </div>

        <a href="apply.php?job_id=<?php echo $job['id']; ?>" class="apply-btn">Submit Application</a>
    </div>
</body>
</html>