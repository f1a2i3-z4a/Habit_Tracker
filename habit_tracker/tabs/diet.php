<?php
if (!isset($_SESSION["user_id"])) {
    echo "<p>Please <a href='login.html'>login</a> first.</p>";
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch user goal
$stmt = $conn->prepare("SELECT goal FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($goal);
$stmt->fetch();
$stmt->close();

// Predefined diet plans based on goal
$diets = [];
switch($goal) {
    case "Weight Loss":
        $diets = [
            "Breakfast: Oatmeal with fruits",
            "Lunch: Grilled chicken salad",
            "Snack: Almonds",
            "Dinner: Steamed vegetables + brown rice"
        ];
        break;
    case "Weight Gain":
        $diets = [
            "Breakfast: Eggs + whole grain toast",
            "Lunch: Chicken curry + rice",
            "Snack: Peanut butter smoothie",
            "Dinner: Fish + quinoa + veggies"
        ];
        break;
    case "Stamina":
        $diets = [
            "Breakfast: Banana + oats",
            "Lunch: Lentils + brown rice",
            "Snack: Trail mix",
            "Dinner: Grilled chicken + vegetables"
        ];
        break;
    case "Flexibility":
        $diets = [
            "Breakfast: Yogurt + fruits",
            "Lunch: Vegetable wrap",
            "Snack: Smoothie",
            "Dinner: Grilled tofu + quinoa"
        ];
        break;
    case "Core Strength":
        $diets = [
            "Breakfast: Protein shake + oats",
            "Lunch: Chicken breast + sweet potatoes",
            "Snack: Boiled eggs",
            "Dinner: Salmon + vegetables"
        ];
        break;
    default:
        $diets = ["Breakfast: Any healthy meal", "Lunch: Any healthy meal", "Snack: Fruits", "Dinner: Any healthy meal"];
}
?>

<h3>Your Diet Plan (Goal: <?php echo $goal; ?>)</h3>
<ul>
<?php foreach($diets as $meal) { ?>
    <li><?php echo $meal; ?></li>
<?php } ?>
</ul>
