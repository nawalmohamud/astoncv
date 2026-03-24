<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION["user_id"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $keyprogramming = $_POST["keyprogramming"];
    $profile = $_POST["profile"];
    $education = $_POST["education"];
    $URLlinks = $_POST["URLlinks"];

    $sql = "UPDATE cvs2 SET keyprogramming=?, profile=?, education=?, URLlinks=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $keyprogramming, $profile, $education, $URLlinks, $id);

    if ($stmt->execute()) {
        $message = "CV updated successfully!";
    }
}

$sql = "SELECT * FROM cvs2 WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Update CV</title>
</head>
<body>
<h2>Update Your CV</h2>
<p><?php echo $message; ?></p>

<form method="POST">
    <label>Key Programming Language:</label><br>
    <input type="text" name="keyprogramming" value="<?php echo $user['keyprogramming']; ?>"><br>

    <label>Profile:</label><br>
    <textarea name="profile"><?php echo $user['profile']; ?></textarea><br>

    <label>Education:</label><br>
    <textarea name="education"><?php echo $user['education']; ?></textarea><br>

    <label>URL Links:</label><br>
    <input type="text" name="URLlinks" value="<?php echo $user['URLlinks']; ?>"><br>

    <button type="submit">Save</button>
</form>

<a href="index.php">Back to Home</a> |
<a href="logout.php">Logout</a>
</body>
</html>
