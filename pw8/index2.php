<?php

$a = 5;
$b = 10;

echo "Сума: " . ($a + $b) . "<br>";
echo "Різниця: " . ($a - $b) . "<br>";
echo "Добуток: " . ($a * $b) . "<br>";
echo "Ділення: " . ($a / $b) . "<br>";

$days = ["Понеділок", "Вівторок", "Середа", "Четвер", "П'ятниця", "Субота", "Неділя"];

echo "3-й день: " . $days[2] . "<br>";
echo "5-й день: " . $days[4] . "<br>";

$products = [
    "Ноутбук" => 25000,
    "Мишка" => 800,
    "Клавіатура" => 1500,
    "Монітор" => 6000
];

foreach ($products as $product_name => $price) {
    echo "Товар: <strong>$product_name</strong>, Ціна: $price грн<br>";
}

$day = "Monday";

switch ($day) {
    case "Monday":
        echo "Сьогодні $day — Робочий тиждень розпочато.";
        break;
    case "Friday":
        echo "Сьогодні $day — Скоро вихідні!";
        break;
    default:
        echo "Сьогодні $day — Звичайний день.";
        break;
}

$x = 15;

if ($x % 2 == 0) {
    echo "Число $x — парне.";
} else {
    echo "Число $x — непарне.";
}

?>