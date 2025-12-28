<?php
$conn = new mysqli("localhost", "root", "", "bnms_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$total = $conn->query("SELECT COUNT(*) total FROM residents")->fetch_assoc()['total'];
$normal = $conn->query("SELECT COUNT(*) total FROM residents WHERE classification='Normal'")->fetch_assoc()['total'];
$underweight = $conn->query("SELECT COUNT(*) total FROM residents WHERE classification='Underweight'")->fetch_assoc()['total'];
?>
