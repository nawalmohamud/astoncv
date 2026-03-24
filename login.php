<?php
session_start();
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM cvs2 WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            header("Location: add_cv.php");
            exit;
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <div class="nav-left">AstonCV</div>
    <div class="nav-right">
        <a href="index.php">Home</a>
        <a href="search.php">Search CVs</a>
        <a href="register.php">Register</a>
    </div>
</nav>

<div class="container">
    <h2>Login</h2>

    <?php if (!empty($message)) { ?>
        <p class="error-msg"><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>

</body>
</html>
