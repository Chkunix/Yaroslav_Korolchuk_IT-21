<?php
session_start();

if (!isset($_SESSION['session_visits'])) {
    $_SESSION['session_visits'] = 1;
} else {
    $_SESSION['session_visits']++;
}

$total_visits = isset($_COOKIE['total_visits']) ? $_COOKIE['total_visits'] + 1 : 1;
setcookie('total_visits', $total_visits, time() + (86400 * 30), "/");

setcookie('last_visit', date("Y-m-d H:i:s"), time() + (86400 * 30), "/");

echo "Дані оновлено. <a href='visit.php'>Visit</a> | <a href='history.php'>History</a> | <a href='clear.php'>Clear</a>";