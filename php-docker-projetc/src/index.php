<?php
$host = 'localhost'; 
$user = 'me';
$pass = ''; 
$db   = 'university';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}

$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    group_name VARCHAR(20),
    birth_date DATE
)";

if ($conn->query($sql) === TRUE) {
    echo "<h1>Успіх!</h1>";
    echo "База <b>university</b> підключена, таблиця <b>students</b> готова.";
} else {
    echo "Помилка створення таблиці: " . $conn->error;
}
?>