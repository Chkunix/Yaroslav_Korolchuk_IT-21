<?php
$a = 15;
$b = 28;

if ($a > $b) {
    $max = $a;
    $min = $b;
} else {
    $max = $b;
    $min = $a;
}

echo "1. Результат порівняння:\n";
echo "   Максимум: $max\n";
echo "   Мінімум:  $min\n\n";


$numbers = [10, 20, 30, 40, 55];
$count   = count($numbers);
$sum     = array_sum($numbers);
$average = $sum / $count;

echo "2. Середнє арифметичне масиву:\n";
echo "   Сума: $sum, Кількість: $count\n";
echo "   Результат: $average\n\n";


$students = [
    "Іваненко Іван Іванович"    => 75,
    "Петренко Петро Петрович"   => 92,
    "Сидоренко Ганна Сергіївна" => 88
];

echo "3. Студенти з балом вище 80:\n";
foreach ($students as $pib => $score) {
    if ($score > 80) {
        echo "   - $pib: $score балів\n";
    }
}
echo "\n";


$num = 12;

echo "4. Перевірка числа $num:\n";
if ($num % 3 == 0 || $num % 5 == 0) {
    echo "   Повідомлення: Число кратне 3 або 5.\n\n";
} else {
    echo "   Повідомлення: Число не відповідає умові.\n\n";
}


echo "5. Таблиця множення на 7:\n";
for ($i = 1; $i <= 10; $i++) {
    $result = 7 * $i;
    echo "   7 * " . str_pad($i, 2, " ", STR_PAD_LEFT) . " = $result\n";
}
?>