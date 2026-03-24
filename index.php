<?php
include 'db.php';
$sql = "SELECT id, name, email, keyprogramming FROM cvs2";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>AstonCV</title>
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
    <h2>All CVs</h2>

    <table class="cv-table">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Key Programming Language</th>
            <th>View</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo htmlspecialchars($row["email"]); ?></td>
            <td><?php echo htmlspecialchars($row["keyprogramming"]); ?></td>
            <td><a class="view-btn" href="view_cv.php?id=<?php echo $row["id"]; ?>">View</a></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
