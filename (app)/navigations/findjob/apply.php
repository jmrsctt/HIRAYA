<?php
session_start();
$root = $_SERVER['DOCUMENT_ROOT'] . "/New";
require_once $root . "/config/db_connect.php";

$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply - HIRAYA</title>
    <link rel="stylesheet" href="../../../asset/css/style.css">
</head>
<body style="background: #f4f7f6; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px;">
    <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 450px;">
        <h2 style="color: #001f3f; margin-top: 0;">Apply for Position</h2>
        
        <form action="process_application.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold;">Full Name</label>
                <input type="text" name="name" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold;">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold;">Resume (PDF only)</label>
                <input type="file" name="resume" accept=".pdf" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold;">Message to Employer</label>
                <textarea name="message" rows="4" style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-family: inherit;"></textarea>
            </div>

            <button type="submit" style="width: 100%; background: #008080; color: white; border: none; padding: 12px; border-radius: 5px; font-weight: bold; cursor: pointer;">
                Submit Application
            </button>

            <p style="text-align: center; margin-top: 15px;">
                <a href="job_details.php?id=<?php echo $job_id; ?>" style="color: #666; text-decoration: none; font-size: 0.9rem;">Cancel</a>
            </p>
        </form>
    </div>
</body>
</html>