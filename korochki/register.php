<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = $_POST["login"];
    $password = $_POST["password"];
    $full_name = $_POST["full_name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];

    if (!preg_match('/^[A-Za-z0-9]{6,}$/', $login)) {
        $message = "Логин должен содержать минимум 6 символов (латиница и цифры)";
    }

    elseif (strlen($password) < 8) {
        $message = "Пароль должен быть минимум 8 символов";
    }

    elseif (!preg_match('/^[А-Яа-яЁё\s]+$/u', $full_name)) {
        $message = "ФИО должно содержать только кириллицу";
    }

    elseif (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone)) {
        $message = "Телефон должен быть в формате 8(XXX)XXX-XX-XX";
    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Некорректный email";
    }

    else {

        $sql = "INSERT INTO users (login, password, full_name, phone, email)
                VALUES ('$login', '$password', '$full_name', '$phone', '$email')";

        if (mysqli_query($conn, $sql)) {
            $message = "Пользователь успешно зарегистрирован!";
        } else {
            $message = "Ошибка: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Регистрация</h1>

    <p><?php echo $message; ?></p>

   <form method="POST">

    <p>
        Логин:<br>
        <input
            type="text"
            name="login"
            required
            minlength="6"
            pattern="[A-Za-z0-9]+"
            placeholder="Минимум 6 символов"
            title="Только латиница и цифры, минимум 6 символов"
        >
    </p>

    <p>
        Пароль:<br>
        <input
            type="password"
            name="password"
            required
            minlength="8"
            placeholder="Минимум 8 символов"
            title="Пароль должен содержать минимум 8 символов"
        >
    </p>

    <p>
        ФИО:<br>
        <input
            type="text"
            name="full_name"
            required
            pattern="[А-Яа-яЁё\s]+"
            placeholder="Иванов Иван Иванович"
            title="Только кириллица"
        >
    </p>

    <p>
        Телефон:<br>
        <input
            type="text"
            name="phone"
            required
            pattern="8\([0-9]{3}\)[0-9]{3}-[0-9]{2}-[0-9]{2}"
            placeholder="8(999)999-99-99"
            title="Формат: 8(XXX)XXX-XX-XX"
        >
    </p>

    <p>
        Email:<br>
        <input
            type="email"
            name="email"
            required
            placeholder="example@mail.ru"
        >
    </p>

    <button type="submit">Создать пользователя</button>

</form>
    </div>
</body>
</html>