<?php
date_default_timezone_set("Europe/Kyiv");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = $_POST["name"];
    $email = $_POST["email"];
    $q1    = $_POST["q1"];
    $q2    = $_POST["q2"];
    $q3    = $_POST["q3"];

    $datetime = date("Y-m-d_H-i-s");

    if (!is_dir("survey")) {
        mkdir("survey");
    }

    $filename = "survey/response_" . $datetime . ".txt";

    $content = 
        "Ім'я: $name\n".
        "Email: $email\n".
        "Улюблена мова: $q1\n".
        "Стаж в ІТ: $q2\n".
        "Коментар: $q3\n".
        "Дата та час заповнення: $datetime\n";

    file_put_contents($filename, $content);

    echo "<h2>Дякуємо за відповідь!</h2>";
    echo "Дата та час: <b>$datetime</b><br>";
    echo "Ваші дані збережені у файлі: <b>$filename</b>";
}
?>
