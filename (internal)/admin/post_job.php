<?php
session_start();

/* --- 1. Robust Pathing --- */
// This finds the root "New" folder regardless of how many subfolders you are in
$root = $_SERVER['DOCUMENT_ROOT'] . "/New";
require_once $root . "/config/db_connect.php";

// ... the rest of your code ...
// This pulls in your new menu!
include 'admin_header.php'; 

// 1. Fetch all active companies so the admin can choose who is hiring
$companies = $conn->query("SELECT id, name FROM companies WHERE status = 'active'");

// 2. Logic to process the new job posting
if (isset($_POST['post_job'])) {
    $company_id = $_POST['company_id'];
    $title      = trim($_POST['title']);
    $desc       = trim($_POST['description']);
    $location   = trim($_POST['location']);
    $type       = $_POST['job_type'];
    $arrange    = $_POST['arrangement'];
    $salary     = trim($_POST['salary_range']);
    $is_pwd     = isset($_POST['is_pwd_friendly']) ? 1 : 0;

    $sql = "INSERT INTO jobs (company_id, title, description, location, job_type, arrangement, is_pwd_friendly, salary_range) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssssis", $company_id, $title, $desc, $location, $type, $arrange, $is_pwd, $salary);
    
    if ($stmt->execute()) {
        echo "<script>alert('Job Posted Successfully!'); window.location='manage_companies.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Post a Job</title>
    <link rel="stylesheet" href="../../../asset/css/style.css">
</head>
<body>

    <?php include 'admin_nav.php'; ?>

    <main style="max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <h2 style="color: #001f3f; margin-bottom: 20px;">Post a New Job</h2>
        
        <form method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            
            <label><strong>Select Hiring Company:</strong></label>
            <select name="company_id" required style="padding: 10px;">
                <option value="">-- Choose a Company --</option>
                <?php while($row = $companies->fetch_assoc()): ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                <?php endwhile; ?>
            </select>

            <input type="text" name="title" placeholder="Job Title (e.g. Senior Accountant)" required style="padding: 10px;">
            
            <textarea name="description" placeholder="Full Job Description & Requirements" rows="5" required style="padding: 10px;"></textarea>
            
            <input type="text" name="location" placeholder="City / Region" style="padding: 10px;">
            
            <div style="display: flex; gap: 10px;">
                <select name="job_type" style="flex: 1; padding: 10px;">
                    <option value="Full-time">Full-time</option>
                    <option value="Part-time">Part-time</option>
                    <option value="Contract">Contract</option>
                </select>

                <select name="arrangement" style="flex: 1; padding: 10px;">
                    <option value="On-site">On-site</option>
                    <option value="Remote">Remote</option>
                    <option value="Hybrid">Hybrid</option>
                </select>
            </div>

            <input type="text" name="salary_range" placeholder="Salary Range (e.g. P30,000 - P45,000)" style="padding: 10px;">

            <label style="background: #e0f2f1; padding: 10px; border-radius: 5px; cursor: pointer;">
                <input type="checkbox" name="is_pwd_friendly"> ♿ Mark as PWD Friendly
            </label>

            <button type="submit" name="post_job" style="background: #008080; color: white; border: none; padding: 15px; font-weight: bold; cursor: pointer; border-radius: 5px;">
                Publish Job Opening
            </button>
        </form>
    </main>
</body>
</html>