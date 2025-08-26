<?php
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $weight = $_POST["weight"];
    $goal = $_POST["goal"];

    // Email validation (only gmail.com allowed)
    if (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)) {
        die("Invalid email. Only Gmail allowed. <a href='../register.html'>Go Back</a>");
    }

    // Password validation
    if (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[\W]).{8,}$/", $password)) {
        die("Password must contain upper, lower, number, symbol, min 8 chars. <a href='../register.html'>Go Back</a>");
    }

    // Handle photo upload
    $photo = null;
    if (!empty($_FILES["photo"]["name"])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $photo = $target_dir . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], $photo);
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user into database
    $stmt = $conn->prepare("INSERT INTO users (name,email,password,age,gender,weight,photo,goal) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssissss", $name, $email, $hashed_password, $age, $gender, $weight, $photo, $goal);

    if ($stmt->execute()) {
        echo "Registration successful! <a href='../login.html'>Login Here</a>";
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../register.html");
    exit();
}
?>
