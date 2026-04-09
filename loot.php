<?php
// Simple Randomizer Logic
$luck = rand(1, 100);

if ($luck <= 5) {
    $item = "RUSSIAN VODKA"; // 5% LEGENDARY
    $color = "#ffd700"; // Gold
} elseif ($luck <= 30) {
    $item = "T-34 TANK"; // 25% ASSET
    $color = "#4CAF50"; // Green
} else {
    // COMMON DROPS
    $commons = ["CASH", "WOOD", "WHEAT"];
    $item = $commons[array_rand($commons)];
    $color = "#ffffff"; // White
}

echo json_encode(['item' => $item, 'color' => $color]);
?>