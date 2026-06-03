<?php

session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION["user_id"];
    $course_name = $_POST["course_name"];
    $start_date = $_POST["start_date"];
    $payment_method = $_POST["payment_method"];

    $sql = "INSERT INTO applications (user_id, course_name, start_date, payment_method)
            VALUES ('$user_id', '$course_name', '$start_date', '$payment_method')";

    if (mysqli_query($conn, $sql)) {
        $message = "Заявка успешно отправлена!";
    } else {
        $message = "Ошибка: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Создать заявку</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="logo">📝</div>

    <h1>Создать заявку</h1>

    <div class="nav">
        <a href="index.php">Главная</a>
        <a href="courses.php">Курсы</a>
        <a href="my_applications.php">Личный кабинет</a>
        <a href="logout.php">Выйти</a>
    </div>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo $message; ?></p>
    <?php } ?>

    <p class="message">
        Заполните форму, чтобы отправить заявку на рассмотрение администратору.
    </p>

    <form method="POST">

        <p>
            Наименование курса:<br>
            <input
                type="text"
                name="course_name"
                required
                placeholder="Например: Веб-разработка"
            >
        </p>

        <p>
            Желаемая дата начала обучения:<br>
            <input
                type="date"
                name="start_date"
                required
            >
        </p>

        <p>
            Способ оплаты:<br>
            <select name="payment_method" required>
                <option value="">Выберите способ оплаты</option>
                <option value="Наличными">Наличными</option>
                <option value="Переводом по номеру телефона">Переводом по номеру телефона</option>
            </select>
        </p>

        <button type="submit">Отправить заявку</button>

    </form>

</div>

</body>
</html>