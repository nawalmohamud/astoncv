<?php
include 'db.php';

// Validate ID
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid CV ID");
}

$id = intval($_GET["id"]);

// Prepare and execute query
$sql = "SELECT * FROM cvs2 WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$cv = $stmt->get_result()->fetch_assoc();

// Check if CV exists
if (!$cv) {
    die("CV not found");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title><?php echo htmlspecialchars($cv["name"]); ?>'s CV</title>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <div class="nav-left">AstonCV</div>
    <div class="nav-right">
        <a href="index.php">Home</a>
        <a href="search.php">Search CVs</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
</nav>

<div class="container">
    <h2><?php echo htmlspecialchars($cv["name"]); ?>'s CV</h2>

    <table class="cv-details">
        <tr>
            <th>Name</th>
            <td><?php echo htmlspecialchars($cv["name"]); ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?php echo htmlspecialchars($cv["email"]); ?></td>
        </tr>
        <tr>
            <th>Key Programming Language</th>
            <td><?php echo htmlspecialchars($cv["keyprogramming"]); ?></td>
        </tr>
        <tr>
            <th>Profile</th>
            <td><?php echo nl2br(htmlspecialchars($cv["profile"])); ?></td>
        </tr>
        <tr>
            <th>Education</th>
            <td><?php echo nl2br(htmlspecialchars($cv["education"])); ?></td>
        </tr>
        <tr>
            <th>Links</th>
            <td><?php echo htmlspecialchars($cv["URLlinks"]); ?></td>
        </tr>
    </table>

    <a class="view-btn" href="index.php">Back</a>
</div>

</body>
</html>
