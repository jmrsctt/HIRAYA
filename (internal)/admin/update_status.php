<?php
session_start();
$root = $_SERVER['DOCUMENT_ROOT'] . "/New";
require_once $root . "/config/db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['app_id'])) {
    $app_id = intval($_POST['app_id']);
    $status = $_POST['status']; // Make sure this matches your <option> values

    $stmt = $conn->prepare("UPDATE applications SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $app_id);
    
    if ($stmt->execute()) {
        header("Location: view_applications.php?success=1");
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: view_applications.php");
    exit();
}
?>