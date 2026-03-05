<?php
session_start();
require_once __DIR__ . "/../config/db_connect.php";

$message = "";
$message_type = "";

/* ===================== LOGIN ===================== */
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
        $message_type = "error";
    } else {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['fullname'] = $user['fullname'];

                header("Location: ../index.php");
                exit();
            } else {
                $message = "Incorrect password.";
                $message_type = "error";
            }
        } else {
            $message = "Email not found.";
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HIRAYA - Log In</title>
    <link rel="stylesheet" href="../assets/styles/auth.css">
</head>
<body>
<div class="container">
    <h1>Log In</h1>

    <?php if ($message != ""){ ?>
        <div class="form-message <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <form method="POST">
        <div class="input-group">
            <input type="email" name="email" placeholder=" " required>
            <label>Email</label>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder=" " required>
            <label>Password</label>
        </div>
        <button type="submit" name="login" class="submit-btn">Log In</button>
        <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
    </form>
</div>
</body>
</html>