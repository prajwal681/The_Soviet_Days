<?php
session_start();
require 'db.php';

// Enforce login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// check inventory
$query = "SELECT * FROM inventory WHERE user_id = $user_id";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("QUERY FAILED: " . mysqli_error($conn));
}

// count items
$item_count = mysqli_num_rows($result);

// if empty → insert starter item
if ($item_count == 0) {
    $insert = "INSERT INTO inventory (user_id, item_name, level, quantity)
               VALUES ($user_id, 'Starter Rations', 1, 1)";
    
    if (!mysqli_query($conn, $insert)) {
        die("INSERT FAILED: " . mysqli_error($conn));
    }

    $item_count = 1;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Soviet Days</title>
</head>
<body style="background:black; color:#00aaff; text-align:center;">

<h1>THE SOVIET DAYS</h1>

<p>User ID: <?php echo $user_id; ?></p>

<p>Storage: <?php echo $item_count; ?> / 30</p>

<hr>

<h3>Inventory:</h3>
<button onclick="getLoot()">SCAN FOR RESOURCES</button>

<?php
while ($row = mysqli_fetch_assoc($result)) {
    echo "<p>" . $row['item_name'] . " (Level " . $row['level'] . ")</p>";
}
?>
<script>
function getLoot() {
    fetch("loot.php")
    .then(res => res.json())
    .then(data => {
        console.log("Loot:", data.item);

        return fetch("save_item.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "item=" + encodeURIComponent(data.item) + "&pity=0"
        });
    })
    .then(res => res.json())
    .then(result => {
        alert(result.status);
        location.reload(); // reload to see item
    })
    .catch(err => {
        console.error(err);
        alert("ERROR OCCURRED");
    });
}
</script>
</body>
</html>