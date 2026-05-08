<?php
session_start();

$session_visits = $_SESSION['session_visits'] ?? 0;
$total_visits = $_COOKIE['total_visits'] ?? 0;

echo "Візитів за сесію: " . $session_visits . "<br>";
echo "Загалом візитів: " . $total_visits . "<br>";
echo "<a href='index.php'>Back</a>";