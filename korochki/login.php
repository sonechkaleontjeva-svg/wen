<?php

session_start();

include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = $_POST["login"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users
            WHERE login='$login'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        $_SESSION["user_id"] = $user["id"];

        header("Location: my_applications.php");

    } else {

        $message = "Неверный логин или пароль";

    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Авторизация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Авторизация</h1>

<p><?php echo $message; ?></p>

<form method="POST">

    <p>
        Логин:<br>
        <input type="text" name="login" required>
    </p>

    <p>
        Пароль:<br>
        <input type="password" name="password" required>
    </p>

    <button type="submit">Войти</button>

</form>

<p>
    Еще не зарегистрированы?
    <a href="register.php">Регистрация</a>
</p>
</div>
</body>
</html>