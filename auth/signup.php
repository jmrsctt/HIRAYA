<?php
session_start();
require_once __DIR__ . "/../config/db_connect.php";

$message = "";
$message_type = "";

/* ===================== SIGNUP ===================== */
if (isset($_POST['signup'])) {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
        $message_type = "error";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match.";
        $message_type = "error";
    } else {
        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email already registered.";
            $message_type = "error";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $fullname, $email, $hashed_password);

            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['fullname'] = $fullname;

                header("Location: ../index.php");
                exit();
            } else {
                $message = "Something went wrong.";
                $message_type = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HIRAYA - Sign Up</title>
    <link rel="stylesheet" href="../assets/styles/auth.css">
</head>
<body>
<div class="container">
    <h1>Sign Up</h1>

    <?php if ($message != ""){ ?>
        <div class="form-message <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <form method="POST">
        <div class="input-group">
            <input type="text" name="fullname" placeholder=" " required>
            <label>Full Name</label>
        </div>
        <div class="input-group">
            <input type="email" name="email" placeholder=" " required>
            <label>Email</label>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder=" " required>
            <label>Password</label>
        </div>
        <div class="input-group">
            <input type="password" name="confirm_password" placeholder=" " required>
            <label>Confirm Password</label>
        </div>
        <button type="submit" name="signup" class="submit-btn">Sign Up</button>
        <p>Already have an account? <a href="login.php">Log In</a></p>
    </form>
</div>
</body>
</html>