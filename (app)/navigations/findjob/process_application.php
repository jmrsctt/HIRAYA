<?php
session_start();
$root = $_SERVER['DOCUMENT_ROOT'] . "/New";
require_once $root . "/config/db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['resume'])) {
    
    $job_id = intval($_POST['job_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // --- FILE UPLOAD LOGIC ---
    $target_dir = $root . "/uploads/resumes/";

    
    
    // Create folder if it doesn't exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Rename file to prevent overwriting (e.g., 167890123_JohnDoe.pdf)
    $file_extension = strtolower(pathinfo($_FILES["resume"]["name"], PATHINFO_EXTENSION));
    $new_filename = time() . "_" . str_replace(' ', '_', $name) . "." . $file_extension;
    $target_file = $target_dir . $new_filename;

    // Validate if it's actually a PDF
    if ($file_extension !== 'pdf') {
        die("Error: Only PDF files are allowed.");
    }

    // Move the file from temp storage to your uploads folder
    if (move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file)) {
        
        // Save the filename in the database (resume_path column)
        $sql = "INSERT INTO applications (job_id, applicant_name, applicant_email, message, resume_path) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issss", $job_id, $name, $email, $message, $new_filename);

        if ($stmt->execute()) {
            echo "<script>alert('Application and Resume submitted successfully!'); window.location='findjob.php';</script>";
        } else {
            echo "Database error: Could not save application.";
        }
    } else {
        echo "Error: There was a problem uploading your file.";
    }
} else {
    // If someone tries to access this file directly, send them back to the job list
    header("Location: findjob.php");
    exit();
}
?>