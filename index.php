<?php
// --- 1. Session Start ---
// We must start the session to check if the user is logged in
session_start();

// --- 2. Login Check ---
// If the user_id session is NOT set, they shouldn't be here.
// We redirect them to the login page.
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

// --- 3. Get User Data ---
// Since they are logged in, we can use the data we stored during login
$fullname = $_SESSION['fullname'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HIRAYA - Home</title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <header>
        <nav>
            <h1>HIRAYA</h1>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="app/navigations/findjob/findjob.php">Find Jobs</a></li>
                <li><a href="auth/logout.php" style="color: red;">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Welcome back, <?php echo htmlspecialchars($fullname); ?>!</h2>
        <p>Your journey toward ethical and inclusive employment starts here.</p>
        
        <div class="dashboard-cards">
            <div class="card">
                <h3>Find Jobs</h3>
                <p>Explore PWD-friendly and youth-focused roles tailored for your skills.</p>
                <a href="app/navigations/findjob/findjob.php">Browse Now</a>
            </div>
            
            <div class="card">
                <h3>Companies</h3>
                <p>Connect with verified employers committed to sustainable practices.</p>
                <a href="app/navigations/companies/companies.php">View Partners</a>
            </div>

            <div class="card">
                <h3>Resources</h3>
                <p>Access legal resources and career guides for labor rights awareness.</p>
                <a href="app/navigations/resources/resources.php">Get Informed</a>
            </div>
        </div>
    </main>

</body>
</html>