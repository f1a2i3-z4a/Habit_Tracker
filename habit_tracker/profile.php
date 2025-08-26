<?php
session_start();
include("../config.php");

if (!isset($_SESSION['email'])) {
    echo "Please <a href='login.html'>login</a> first.";
    exit;
}

$email = $_SESSION['email'];

// Fetch user details from DB
$sql = "SELECT name, profile_pic FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$name = $user['name'];
$profile_pic = $user['profile_pic'] ?? "uploads/default.png"; // default image if none
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($name); ?>!</h2>
    <p>Email: <?php echo htmlspecialchars($email); ?></p>

    <img src="<?php echo $profile_pic; ?>" width="200"><br><br>

    <h3>Upload New Profile Picture</h3>
    <form action="upload_profile.php" method="post" enctype="multipart/form-data">
        <input type="file" name="profile_pic" accept="image/*" required>
        <button type="submit">Upload</button>
    </form>
</body>
</html>
