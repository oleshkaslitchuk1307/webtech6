<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Анкета опитування</title>
</head>
<body>
    <h2>Опитування: Ваші вподобання в ІТ</h2>

    <form method="POST" action="submit.php">
        <label>Ім'я:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Яка ваша улюблена мова програмування?</label><br>
        <select name="q1">
            <option>Python</option>
            <option>Java</option>
            <option>JavaScript</option>
            <option>C++</option>
            <option>PHP</option>
        </select><br><br>

        <label>Як давно ви в ІТ?</label><br>
        <input type="radio" name="q2" value="Менше року"> Менше року<br>
        <input type="radio" name="q2" value="1–3 роки"> 1–3 роки<br>
        <input type="radio" name="q2" value="3+ років"> 3+ років<br><br>

        <label>Ваш коментар:</label><br>
        <textarea name="q3"></textarea><br><br>

        <button type="submit">Надіслати</button>
    </form>
</body>
</html>
