<?php
if (!isset($_SESSION["user_id"])) {
    echo "<p>Please <a href='login.html'>login</a> first.</p>";
    exit();
}

$user_id = $_SESSION["user_id"];
$today = date("Y-m-d");

// Define some example workouts based on user's goal
$stmt = $conn->prepare("SELECT goal FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($goal);
$stmt->fetch();
$stmt->close();

// Predefined workouts for demo
$workouts = [];
switch($goal) {
    case "Weight Loss":
        $workouts = ["Morning Jog 30 min", "HIIT 20 min", "Stretching 10 min"];
        break;
    case "Weight Gain":
        $workouts = ["Push-ups 3 sets", "Weight Training 30 min", "Protein Shake"];
        break;
    case "Stamina":
        $workouts = ["Cycling 20 min", "Jump Rope 10 min", "Yoga 15 min"];
        break;
    case "Flexibility":
        $workouts = ["Yoga 30 min", "Pilates 20 min", "Stretching 15 min"];
        break;
    case "Core Strength":
        $workouts = ["Plank 3 min", "Sit-ups 3 sets", "Leg Raises 3 sets"];
        break;
    default:
        $workouts = ["General Fitness 30 min"];
}

// Handle habit completion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["habit"])) {
    $habit_name = $_POST["habit"];

    // Insert or update habit for today
    $stmt2 = $conn->prepare("INSERT INTO habits (user_id, habit_name, status, date) VALUES (?, ?, 'completed', ?) 
                             ON DUPLICATE KEY UPDATE status='completed'");
    $stmt2->bind_param("iss", $user_id, $habit_name, $today);
    $stmt2->execute();
    $stmt2->close();

    // Update XP and streak in progress table
    $stmt3 = $conn->prepare("SELECT streak, xp, level FROM progress WHERE user_id=?");
    $stmt3->bind_param("i", $user_id);
    $stmt3->execute();
    $stmt3->bind_result($streak, $xp, $level);
    if (!$stmt3->fetch()) {
        // No progress row exists, create one
        $streak = 1;
        $xp = 10;
        $level = 1;
        $stmt3->close();
        $stmt4 = $conn->prepare("INSERT INTO progress (user_id, streak, xp, level) VALUES (?, ?, ?, ?)");
        $stmt4->bind_param("iiii", $user_id, $streak, $xp, $level);
        $stmt4->execute();
        $stmt4->close();
    } else {
        // Update existing progress
        $xp += 10;
        $streak += 1;
        $level = floor($xp / 100) + 1;
        $stmt3->close();
        $stmt5 = $conn->prepare("UPDATE progress SET streak=?, xp=?, level=? WHERE user_id=?");
        $stmt5->bind_param("iiii", $streak, $xp, $level, $user_id);
        $stmt5->execute();
        $stmt5->close();
    }

    echo "<p>Habit marked complete! ✅ XP and streak updated.</p>";
}
?>

<h3>Today's Workout Plan (Goal: <?php echo $goal; ?>)</h3>
<form method="POST">
    <?php foreach($workouts as $w) { ?>
        <input type="radio" name="habit" value="<?php echo $w; ?>" required> <?php echo $w; ?><br>
    <?php } ?>
    <br>
    <button type="submit">Mark as Completed</button>
</form>
