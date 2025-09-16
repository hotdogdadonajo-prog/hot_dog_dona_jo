<?php
require_once '../config.php';

header('Content-Type: application/json');

$count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
$total = isset($_SESSION['cart']) ? calculateCartTotal($_SESSION['cart']) : 0;

echo json_encode([
    'count' => $count,
    'total' => $total
]);
?>

