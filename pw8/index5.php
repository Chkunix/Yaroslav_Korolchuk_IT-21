<?php
$first_name = "Олексій";
$last_name = "Петренко";
$year_of_birth = 1995;

$full_name = $first_name . " " . $last_name;
$age = date("Y") - $year_of_birth;

echo "1. Дані користувача:\n";
echo "   Ім'я: $full_name\n";
echo "   Вік:  $age років\n\n";

$countries = ["Україна", "Польща", "Німеччина", "Франція"];

echo "2. Список країн\n";
echo "<ol>\n";
foreach ($countries as $country) {
    echo "  <li>$country</li>\n";
}
echo "</ol>\n\n";

$cities = [
    "Київ"    => 2800000,
    "Львів"   => 720000,
    "Харків"  => 1400000,
    "Одеса"   => 1010000,
    "Вінниця" => 370000
];

echo "3. Міста з населенням понад 1 млн:\n";
foreach ($cities as $city => $population) {
    if ($population > 1000000) {
        echo "   - $city: " . number_format($population) . " чол.\n";
    }
}
echo "\n";


$number = 8;
echo "4. Перевірка числа $number:\n";

if ($number % 2 == 0) {
    echo "   Результат: Парне\n\n";
} else {
    echo "   Результат: Непарне\n\n";
}


$current_year = (int)date("Y");

echo "5. Перевірка року ($current_year):\n";
if ($current_year % 4 == 0) {
    echo "   Це високосний рік.";
} else {
    echo "   Це звичайний рік.";
}

?>