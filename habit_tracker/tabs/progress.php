<?php
if (!isset($_SESSION["user_id"])) {
    echo "<p>Please <a href='login.html'>login</a> first.</p>";
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch user progress
$stmt = $conn->prepare("SELECT streak, xp, level FROM progress WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($streak, $xp, $level);
if (!$stmt->fetch()) {
    $streak = 0;
    $xp = 0;
    $level = 1;
}
$stmt->close();
?>

<h3>Your Progress</h3>
<p><strong>Streak:</strong> <?php echo $streak; ?> days</p>
<p><strong>XP:</strong> <?php echo $xp; ?></p>
<p><strong>Level:</strong> <?php echo $level; ?></p>

<!-- Optional: Graph using Chart.js -->
<canvas id="progressChart" width="400" height="200"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('progressChart').getContext('2d');
const progressChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Streak', 'XP', 'Level'],
        datasets: [{
            label: 'Your Progress',
            data: [<?php echo $streak; ?>, <?php echo $xp; ?>, <?php echo $level; ?>],
            backgroundColor: ['#4caf50','#2196f3','#ff9800']
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
