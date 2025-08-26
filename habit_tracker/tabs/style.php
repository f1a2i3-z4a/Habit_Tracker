<?php
// Make sure user is logged in
if (!isset($_SESSION["user_id"])) {
    echo "<p>Please <a href='login.html'>login</a> first.</p>";
    exit();
}

$user_id = $_SESSION["user_id"];

// Handle photo upload for style advice
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["style_photo"])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir);

    $photo_path = $target_dir . basename($_FILES["style_photo"]["name"]);
    move_uploaded_file($_FILES["style_photo"]["tmp_name"], $photo_path);

    // For simplicity, we'll assign **predefined style suggestions** based on gender
    $stmt = $conn->prepare("SELECT gender FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($gender);
    $stmt->fetch();
    $stmt->close();

    if ($gender == "Male") {
        $hairstyle = "Fade Cut, Undercut";
        $beard = "Light Stubble, Clean Shave";
        $outfit = "Slim-fit Casual Shirts, Joggers + Sneakers";
    } else {
        $hairstyle = "Layered Hair, Ponytail Styles";
        $beard = "N/A";
        $outfit = "Kurtis, Crop Tops + Jeans";
    }

    // Save style advice to DB
    $stmt2 = $conn->prepare("INSERT INTO style_advice (user_id, hairstyle, beard, outfit) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param("isss", $user_id, $hairstyle, $beard, $outfit);
    $stmt2->execute();
    $stmt2->close();

    echo "<h3>Your Style Suggestions:</h3>";
    echo "<p><strong>Hairstyle:</strong> $hairstyle</p>";
    if($gender == "Male") echo "<p><strong>Beard:</strong> $beard</p>";
    echo "<p><strong>Outfit:</strong> $outfit</p>";
}
?>

<h3>Upload Your Photo for Style Advice</h3>
<form action="" method="POST" enctype="multipart/form-data">
    <input type="file" name="style_photo" accept="image/*" required><br><br>
    <button type="submit">Get Style Advice</button>
</form>
