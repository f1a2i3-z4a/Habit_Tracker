<?php
session_start();
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Fetch user from database
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($user_id, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION["user_id"] = $user_id;
            header("Location: ../dashboard.php");
            exit();
        } else {
            echo "Invalid password. <a href='../login.html'>Try Again</a>";
        }
    } else {
        echo "No user found with this email. <a href='../register.html'>Register Here</a>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../login.html");
    exit();
}
?>
