"\\http://chkunix.xo.je//"
<?php
$lang = 'uk';

if (isset($_POST['lang'])) {
    $lang = $_POST['lang'];
    setcookie('user_lang', $lang, time() + (86400 * 30), "/");
} elseif (isset($_COOKIE['user_lang'])) {
    $lang = $_COOKIE['user_lang'];
}

$locales = [
    'uk' => 'uk_UA.UTF-8',
    'en' => 'en_US.UTF-8',
    'de' => 'de_DE.UTF-8',
    'fr' => 'fr_FR.UTF-8'
];

setlocale(LC_TIME, $locales[$lang]);

date_default_timezone_set('Europe/Kyiv');

$date = new DateTime();

$displayDate = strftime('%d %B %Y, %H:%M:%S');

$user_ip = $_SERVER['REMOTE_ADDR'];
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>PHP Test</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f0f0f0;
            padding: 20px;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            max-width: 400px;
            margin: auto;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Налаштування</h2>

    <form method="post">
        <select name="lang" onchange="this.form.submit()">

            <option value="uk" <?php if($lang=='uk') echo 'selected'; ?>>
                Українська
            </option>

            <option value="en" <?php if($lang=='en') echo 'selected'; ?>>
                English
            </option>

            <option value="de" <?php if($lang=='de') echo 'selected'; ?>>
                Deutsch
            </option>

            <option value="fr" <?php if($lang=='fr') echo 'selected'; ?>>
                Français
            </option>

        </select>
    </form>

    <hr>

    <p><b>Дата:</b> <?php echo $displayDate; ?></p>
    <p><b>Ваш IP:</b> <?php echo $user_ip; ?></p>
</div>

</body>
</html>