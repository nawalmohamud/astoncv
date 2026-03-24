<?php
include 'db.php';

$results = [];

if (isset($_GET["q"])) {
    $q = "%" . $_GET["q"] . "%";

    $sql = "SELECT * FROM cvs2 WHERE name LIKE ? OR keyprogramming LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $q, $q);
    $stmt->execute();
    $results = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Search CVs</title>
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
    <h2>Search CVs</h2>

    <form method="GET" class="search-form">
        <input type="text" name="q" placeholder="Search by name or language" value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
        <button type="submit">Search</button>
    </form>

    <?php if (!empty($results) && $results->num_rows > 0) { ?>
    <table class="cv-table">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Language</th>
            <th>View</th>
        </tr>

        <?php while ($row = $results->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo htmlspecialchars($row["email"]); ?></td>
            <td><?php echo htmlspecialchars($row["keyprogramming"]); ?></td>
            <td><a class="view-btn" href="view_cv.php?id=<?php echo $row["id"]; ?>">View</a></td>
        </tr>
        <?php } ?>
    </table>

    <?php } elseif (isset($_GET["q"])) { ?>
        <p>No results found.</p>
    <?php } ?>
</div>

</body>
</html>
