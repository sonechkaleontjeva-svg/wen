<?php

session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $text = $_POST["text"];

    $sql_review = "INSERT INTO reviews (user_id, text)
                   VALUES ('$user_id', '$text')";

    if (mysqli_query($conn, $sql_review)) {
        $message = "Отзыв сохранен!";
    } else {
        $message = "Ошибка: " . mysqli_error($conn);
    }
}

$sql_user = "SELECT * FROM users WHERE id='$user_id'";
$user_result = mysqli_query($conn, $sql_user);
$user = mysqli_fetch_assoc($user_result);

$sql = "SELECT * FROM applications WHERE user_id='$user_id'";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="logo">👤</div>

    <h1>Личный кабинет</h1>

    <div class="nav">
        <a href="index.php">Главная</a>
        <a href="courses.php">Курсы</a>
        <a href="create_application.php">Создать заявку</a>
        <a href="logout.php">Выйти</a>
    </div>

    <p class="message">
        Добро пожаловать, <?php echo $user["full_name"]; ?>!
    </p>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo $message; ?></p>
    <?php } ?>

    <h2>Мои данные</h2>

    <div class="cards">
        <div class="card">
            <h3>Логин</h3>
            <p><?php echo $user["login"]; ?></p>
        </div>

        <div class="card">
            <h3>Телефон</h3>
            <p><?php echo $user["phone"]; ?></p>
        </div>

        <div class="card">
            <h3>Email</h3>
            <p><?php echo $user["email"]; ?></p>
        </div>
    </div>

    <h2>Мои заявки</h2>

    <table>
        <tr>
            <th>Курс</th>
            <th>Дата начала</th>
            <th>Способ оплаты</th>
            <th>Статус</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row["course_name"]; ?></td>
                <td><?php echo $row["start_date"]; ?></td>
                <td><?php echo $row["payment_method"]; ?></td>
                <td><?php echo $row["status"]; ?></td>
            </tr>
        <?php } ?>
    </table>

    <h2>Оставить отзыв</h2>

    <form method="POST">
        <p>
            Ваш отзыв:<br>
            <textarea
                name="text"
                required
                placeholder="Напишите отзыв о качестве образовательных услуг"
            ></textarea>
        </p>

        <button type="submit">Отправить отзыв</button>
    </form>

</div>

</body>
</html>