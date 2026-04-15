<?php
$name = "Олексій";       
$age = 20;               
$is_student = true;      

$student_status = $is_student ? "є студентом" : "не є студентом";

echo "Мене звати $name, мені $age років, і я $student_status.<br>";

$numbers = [1, 2, 3, 4, 5];
$sum = array_sum($numbers);

echo "junior: " . implode(", ", $numbers) . "<br>";
echo "Сума всіх елементів масиву: <strong>$sum</strong><br>";


$user_info = [
    "name"  => "Олексій",
    "email" => "oleksii@example.com",
    "phone" => "+380-00-000-00-00"
];

echo "<ul>";

foreach ($user_info as $key => $value) {
    echo "<li><strong>" . ucfirst($key) . ":</strong> $value</li>";
}
echo "</ul>";


if ($age > 18) {
    echo "Користувач повнолітній (вік: $age).<br>";
} else {
    echo "Користувач неповнолітній (вік: $age).<br>";
}


$grade = 85;
$result = "";

if ($grade >= 90 && $grade <= 100) {
    $result = "Відмінно";
} elseif ($grade >= 70 && $grade <= 89) {
    $result = "Добре";
} elseif ($grade >= 50 && $grade <= 69) {
    $result = "Задовільно";
} else {
    $result = "Незадовільно";
}

echo "Оцінка: $grade. Результат: <strong>$result</strong>";
?>