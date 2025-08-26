<?php
session_start();
include("config.php");

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

// Fetch user info
$user_id = $_SESSION["user_id"];
$stmt = $conn->prepare("SELECT name, age, gender, weight, goal, photo FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - Gamified Habit Tracker</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    nav { margin-bottom: 20px; }
    nav a { margin-right: 15px; text-decoration: none; }
    .tab-content { border: 1px solid #ccc; padding: 20px; }
    img.profile { width: 100px; height: 100px; border-radius: 50%; }
  </style>
</head>
  <link rel="stylesheet" href="assets/css/style.css">

<body>
  <h2>Welcome, <?php echo $user['name']; ?>!</h2>
  <?php if($user['photo']) { ?>
      <img src="<?php echo $user['photo']; ?>" class="profile">
  <?php } ?>

  <nav>
    <a href="dashboard.php?tab=workout">Workout</a>
    <a href="dashboard.php?tab=diet">Diet</a>
    <a href="dashboard.php?tab=style">Style Advisor</a>
    <a href="dashboard.php?tab=progress">Progress</a>
    <a href="auth/logout.php">Logout</a>
  </nav>

  <div class="tab-content">
    <?php
      $tab = isset($_GET['tab']) ? $_GET['tab'] : 'workout';
      switch($tab) {
          case 'workout':
              include("tabs/workout.php");
              break;
          case 'diet':
              include("tabs/diet.php");
              break;
          case 'style':
              include("tabs/style.php");
              break;
          case 'progress':
              include("tabs/progress.php");
              break;
          default:
              echo "<p>Welcome! Select a tab to view your data.</p>";
      }
    ?>
  </div>
</body>
</html>
