<?php
if (isset($_COOKIE['last_visit'])) {
    echo "Останній візит був: " . $_COOKIE['last_visit'] . "<br>";
} else {
    echo "Історія візитів порожня.<br>";
}

echo "<a href='index.php'>Back</a>";