<?php
session_start();
$root = $_SERVER['DOCUMENT_ROOT'] . "/New";
require_once $root . "/config/db_connect.php";
include 'admin_header.php';

// Fetch all jobs
$sql = "SELECT * FROM jobs ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Job Listings - HIRAYA Admin</title>
    <link rel="stylesheet" href="../../asset/css/style.css">
    <style>
        .admin-container { padding: 40px; max-width: 1200px; margin: auto; }
        .job-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .job-table th { background: #008080; color: white; padding: 15px; text-align: left; }
        .job-table td { padding: 15px; border-bottom: 1px solid #eee; }
        .btn-edit { color: #008080; text-decoration: none; font-weight: bold; margin-right: 10px; }
        .btn-delete { color: #ff4d4d; text-decoration: none; font-weight: bold; }
        .add-job-btn { background: #001f3f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; float: right; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="admin-container">
    <a href="post_job.php" class="add-job-btn">+ Post New Job</a>
    <h1 style="color: #001f3f;">Manage Job Listings</h1>
    <p>View, edit, or remove your current job openings.</p>

    <table class="job-table">
        <thead>
            <tr>
                <th>Job Title</th>
                <th>Company</th>
                <th>Location</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($job = $result->fetch_assoc()): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($job['title']); ?></strong></td>
                <td><?php echo htmlspecialchars($job['company_name']); ?></td>
                <td><?php echo htmlspecialchars($job['location']); ?></td>
                <td><?php echo $job['job_type']; ?></td>
                <td>
                    <a href="edit_job.php?id=<?php echo $job['id']; ?>" class="btn-edit">Edit</a>
                    <a href="delete_job.php?id=<?php echo $job['id']; ?>" class="btn-delete" onclick="return confirm('Delete this job listing? Applicants will no longer be able to see it.');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>