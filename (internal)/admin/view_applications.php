<?php
session_start();
$root = $_SERVER['DOCUMENT_ROOT'] . "/New";
require_once $root . "/config/db_connect.php";

include 'admin_header.php';

// Check if a search or filter is applied
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter = isset($_GET['filter']) ? mysqli_real_escape_string($conn, $_GET['filter']) : '';

// Build the SQL query dynamically
// Secure version of your query building
$query = "SELECT a.*, j.title as job_title, j.company_name 
          FROM applications a 
          JOIN jobs j ON a.job_id = j.id 
          WHERE (a.applicant_name LIKE ? OR j.title LIKE ?)";

if ($filter != '') {
    $query .= " AND a.status = ?";
}
$query .= " ORDER BY a.applied_at DESC";

$stmt = $conn->prepare($query);
$searchTerm = "%$search%";

if ($filter != '') {
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $filter);
} else {
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Applications - HIRAYA Admin</title>
    <link rel="stylesheet" href="../../asset/css/style.css">
    <style>
        .admin-container { padding: 40px; max-width: 1200px; margin: auto; }
        .app-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .app-table th { background: #001f3f; color: white; padding: 15px; text-align: left; }
        .app-table td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: top; }
        .app-table tbody tr:hover { background-color: #f9f9f9; transition: 0.2s; }
    </style>
</head>
<body>

<div class="admin-container">
    <?php if (isset($_GET['success'])): ?>
        <div style="background: #e0f2f1; color: #008080; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-weight: bold; text-align: center;">
            ✅ Status updated successfully!
        </div>
    <?php endif; ?>

    <?php
    // Fetch statistics for the cards
    $stats_sql = "SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'Hired' THEN 1 ELSE 0 END) as hired,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending
        FROM applications";
    $stats_result = $conn->query($stats_sql);
    $stats = $stats_result->fetch_assoc();
    ?>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
        <div style="background: #001f3f; color: white; padding: 20px; border-radius: 8px; text-align: center;">
            <small>Total Applications</small>
            <h2 style="margin: 5px 0;"><?php echo $stats['total']; ?></h2>
        </div>
        <div style="background: #008080; color: white; padding: 20px; border-radius: 8px; text-align: center;">
            <small>Hired</small>
            <h2 style="margin: 5px 0;"><?php echo $stats['hired']; ?></h2>
        </div>
        <div style="background: #ff9800; color: white; padding: 20px; border-radius: 8px; text-align: center;">
            <small>Pending Review</small>
            <h2 style="margin: 5px 0;"><?php echo $stats['pending']; ?></h2>
        </div>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; display: flex; gap: 15px; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <form method="GET" style="display: flex; gap: 10px; flex-grow: 1;">
        <input type="text" name="search" placeholder="Search by name or job title..." value="<?php echo htmlspecialchars($search); ?>" style="flex-grow: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        
        <select name="filter" style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            <option value="">All Statuses</option>
            <option value="Pending" <?php echo ($filter == 'Pending') ? 'selected' : ''; ?>>Pending</option>
            <option value="Hired" <?php echo ($filter == 'Hired') ? 'selected' : ''; ?>>Hired</option>
            <option value="Reviewed" <?php echo ($filter == 'Reviewed') ? 'selected' : ''; ?>>Reviewed</option>
        </select>
        
        <button type="submit" style="background: #001f3f; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Filter</button>
        <a href="view_applications.php" style="text-decoration: none; color: #666; padding: 10px; font-size: 0.9rem;">Reset</a>
    </form>
</div>

    <h1 style="color: #001f3f;">Job Applications Received</h1>
    <p style="margin-bottom: 25px;">Manage and review candidates for published positions.</p>
    
    <table class="app-table">
    <thead>
        <tr>
            <th>Date</th>
            <th>Candidate</th>
            <th>Applied For</th>
            <th>Message / Intent & Resume</th> <th>Status & Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if($result->num_rows > 0): ?>
            <?php while($app = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($app['applicant_name']); ?></strong><br>
                        <span style="font-size: 0.85rem; color: #666;"><?php echo htmlspecialchars($app['applicant_email']); ?></span>
                    </td>
                    <td>
                        <span style="color: #008080; font-weight: bold;"><?php echo htmlspecialchars($app['job_title']); ?></span><br>
                        <small><?php echo htmlspecialchars($app['company_name']); ?></small>
                    </td>
                    <td style="max-width: 300px; font-size: 0.9rem; color: #444;">
                        <?php echo nl2br(htmlspecialchars($app['message'])); ?>
                        
                        <?php if (!empty($app['resume_path'])): ?>
                            <div style="margin-top: 10px;">
                                <a href="../../uploads/resumes/<?php echo $app['resume_path']; ?>" 
                                   target="_blank" 
                                   style="display: inline-block; background: #f0f0f0; padding: 5px 10px; border-radius: 4px; text-decoration: none; color: #001f3f; font-size: 0.8rem; border: 1px solid #ccc;">
                                   📄 View Resume (PDF)
                                </a>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form action="update_status.php" method="POST" style="display: flex; gap: 5px; margin-bottom: 10px;">
                            <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                            <select name="status" style="padding: 5px; border-radius: 4px; border: 1px solid #ddd; font-size: 0.8rem; font-weight: bold;">
                                <option value="Pending" <?php echo ($app['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="Reviewed" <?php echo ($app['status'] == 'Reviewed') ? 'selected' : ''; ?>>Reviewed</option>
                                <option value="Contacted" <?php echo ($app['status'] == 'Contacted') ? 'selected' : ''; ?>>Contacted</option>
                                <option value="Hired" <?php echo ($app['status'] == 'Hired') ? 'selected' : ''; ?>>Hired</option>
                            </select>
                            <button type="submit" style="background: #008080; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 0.75rem;">Update</button>
                        </form>
                        <a href="delete_application.php?id=<?php echo $app['id']; ?>" 
                           onclick="return confirm('Are you sure?');" 
                           style="color: #ff4d4d; text-decoration: none; font-size: 0.75rem; font-weight: bold;">
                           Delete Application
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align: center; padding: 30px; color: #999;">No applications received yet.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</div>

</body>
</html>