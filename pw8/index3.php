<?php
$item1 = 150; 
$item2 = 220;
$item3 = 180;

$totalSum = $item1 + $item2 + $item3;

echo "<h3>1. Розрахунок вартості</h3>";
echo "Загальна вартість товарів: " . $totalSum . " грн<br>";

if ($totalSum > 500) {
    $discount = $totalSum * 0.10;
    $finalSum = $totalSum - $discount;
    echo "Сума перевищує 500 грн. Надано знижку 10%: " . $discount . " грн<br>";
    echo "<b>Підсумкова сума до сплати: " . $finalSum . " грн</b><br>";
} else {
    echo "Знижка не застосована. До сплати: " . $totalSum . " грн<br>";
}

echo "<hr>";

$favoriteMovies = ["Початок", "Інтерстеллар", "Матриця", "Дюна", "Гладіатор"];

echo "<h3>2. Список улюблених фільмів</h3>";
echo "<ul>";
foreach ($favoriteMovies as $movie) {
    echo "<li>" . $movie . "</li>";
}
echo "</ul>";

echo "<hr>";


$userData = [
    "login" => "admin_ukraine",
    "password" => "securePass123",
    "email" => "test@example.com"
];

echo "Логін: " . $userData['login'] . "<br>";
echo "Email: " . $userData['email'] . "<br>";


$inputLogin = "admin_ukraine";
$inputPassword = "securePass123";

if ($inputLogin === $userData['login'] && $inputPassword === $userData['password']) {
    echo "<span style='color: green;'>Авторизація успішна! Ласкаво просимо.</span>";
} else {
    echo "<span style='color: red;'>Помилка: логін або пароль не збігаються.</span>";
}
?>