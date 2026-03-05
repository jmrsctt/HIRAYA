<?php
// --- 1. Session Start ---
session_start();

// --- 2. Session Destruction ---
// This clears all user data (fullname, user_id) from the server's memory
session_unset();
session_destroy();

// --- 3. Redirect ---
// Send them back to the login page
header("Location: login.php");
exit();
?>