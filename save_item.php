<?php
// Start the session to see who is logged in
session_start();
include 'db.php';

// 1. Check if the user is actually logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "Unauthorized: Please Login"]);
    exit;
}

// 2. Get data from the JavaScript "fetch" call
$user_id = $_SESSION['user_id'];
$item = mysqli_real_escape_string($conn, $_POST['item']);
$pity = isset($_POST['pity']) ? (int)$_POST['pity'] : 0;

// 3. Update the user's Pity Points in the 'users' table
$updatePity = "UPDATE users SET pity_points = '$pity' WHERE id = '$user_id'";
mysqli_query($conn, $updatePity);

// 4. Save the new item into the 'inventory' table
// We assume quantity is 1 for every drop
$sql = "INSERT INTO inventory (user_id, item_name, level, quantity) 
        VALUES ('$user_id', '$item', 1, 1)";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        "status" => "Archived in Imperial Vault",
        "item" => $item,
        "current_pity" => $pity
    ]);
} else {
    echo json_encode(["status" => "Database Error: " . mysqli_error($conn)]);
}
?>