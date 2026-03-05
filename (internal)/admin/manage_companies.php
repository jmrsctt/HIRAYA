<?php
session_start();
require_once __DIR__ . "/../../config/db_connect.php";

// Logic to Suspend/Activate Company
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $new_status = ($_GET['action'] == 'suspend') ? 'suspended' : 'active';
    
    $stmt = $conn->prepare("UPDATE companies SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $id);
    $stmt->execute();
    header("Location: manage_companies.php?msg=Status Updated");
}

// Fetch all companies
$result = $conn->query("SELECT * FROM companies ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Manage Companies</title>
    <link rel="stylesheet" href="../../asset/css/style.css">
</head>
<body>
    <?php include 'admin_nav.php'; ?>
    <div style="padding: 20px;">
        <h2>Manage Companies</h2>
        <table border="1" width="100%" style="border-collapse: collapse; margin-top: 20px;">
            <tr style="background: #001f3f; color: white;">
                <th>Name</th>
                <th>Industry</th>
                <th>Status</th>
                <th>Verification</th>
                <th>Actions</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['industry']; ?></td>
                <td><strong><?php echo ucfirst($row['status']); ?></strong></td>
                <td><?php echo $row['is_verified'] ? "✅ Verified" : "❌ Unverified"; ?></td>
                <td>
                    <?php if($row['status'] == 'active'): ?>
                        <a href="?action=suspend&id=<?php echo $row['id']; ?>" style="color: red;">Suspend</a>
                    <?php else: ?>
                        <a href="?action=activate&id=<?php echo $row['id']; ?>" style="color: green;">Activate</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>

<?php
// Logic to ADD a new company
if (isset($_POST['add_company'])) {
    $name = trim($_POST['name']);
    $industry = trim($_POST['industry']);
    $desc = trim($_POST['description']);
    $verified = isset($_POST['is_verified']) ? 1 : 0;

    $stmt = $conn->prepare("INSERT INTO companies (name, industry, description, is_verified) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $industry, $desc, $verified);
    $stmt->execute();
    header("Location: manage_companies.php?msg=Company Added");
}
?>

<div style="background: #f0f0f0; padding: 20px; margin-bottom: 30px; border-radius: 8px;">
    <h3>Add New Company</h3>
    <form method="POST">
        <input type="text" name="name" placeholder="Company Name" required>
        <input type="text" name="industry" placeholder="Industry (e.g. Tech)">
        <textarea name="description" placeholder="Short Description"></textarea>
        <label>
            <input type="checkbox" name="is_verified"> Mark as Verified Employer
        </label>
        <button type="submit" name="add_company" style="background: #008080; color: white; border: none; padding: 10px;">Save Company</button>
    </form>
</div>