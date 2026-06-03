<?php

session_start();
include "db.php";

$message = "";

/* Вход администратора */
if (isset($_POST["admin_login"])) {

    $login = $_POST["login"];
    $password = $_POST["password"];

    if ($login == "Admin" && $password == "KorokNET") {
        $_SESSION["admin"] = true;
    } else {
        $message = "Неверный логин или пароль администратора";
    }
}

/* Смена статуса заявки */
if (isset($_POST["change_status"])) {

    $application_id = $_POST["application_id"];
    $status = $_POST["status"];

    $sql_update = "
        UPDATE applications
        SET status='$status'
        WHERE id='$application_id'
    ";

    mysqli_query($conn, $sql_update);
}

/* Если админ не авторизован */
if (!isset($_SESSION["admin"])) {
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход администратора</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="logo">👩‍💼</div>

    <h1>Панель администратора</h1>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST">

        <p>
            Логин:<br>
            <input
                type="text"
                name="login"
                required
                placeholder="Admin"
            >
        </p>

        <p>
            Пароль:<br>
            <input
                type="password"
                name="password"
                required
                placeholder="KorokNET"
            >
        </p>

        <button type="submit" name="admin_login">
            Войти
        </button>

    </form>

    <div class="nav">
        <a href="index.php">Главная</a>
        <a href="login.php">Авторизация</a>
    </div>

</div>

</body>
</html>

<?php
exit;
}

/* Получение статистики */

$total = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS count FROM applications")
)["count"];

$new = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS count FROM applications WHERE status='Новая'")
)["count"];

$study = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS count FROM applications WHERE status='Идет обучение'")
)["count"];

$done = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS count FROM applications WHERE status='Обучение завершено'")
)["count"];

/* Получение всех заявок */

$sql = "
SELECT
    applications.*,
    users.full_name,
    users.phone,
    users.email
FROM applications
JOIN users
ON applications.user_id = users.id
ORDER BY applications.id DESC
";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Администратор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="logo">📊</div>

    <h1>Панель администратора</h1>

    <div class="nav">
        <a href="index.php">Главная</a>
        <a href="courses.php">Курсы</a>
        <a href="logout.php">Выйти</a>
    </div>

    <h2>Статистика</h2>

    <div class="cards">

        <div class="card">
            <h3>Всего заявок</h3>
            <p><?php echo $total; ?></p>
        </div>

        <div class="card">
            <h3>Новые</h3>
            <p><?php echo $new; ?></p>
        </div>

        <div class="card">
            <h3>Идет обучение</h3>
            <p><?php echo $study; ?></p>
        </div>

        <div class="card">
            <h3>Завершено</h3>
            <p><?php echo $done; ?></p>
        </div>

    </div>

    <h2>Все заявки пользователей</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>ФИО</th>
            <th>Телефон</th>
            <th>Email</th>
            <th>Курс</th>
            <th>Дата начала</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Изменить статус</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>

            <td><?php echo $row["id"]; ?></td>

            <td><?php echo $row["full_name"]; ?></td>

            <td><?php echo $row["phone"]; ?></td>

            <td><?php echo $row["email"]; ?></td>

            <td><?php echo $row["course_name"]; ?></td>

            <td><?php echo $row["start_date"]; ?></td>

            <td><?php echo $row["payment_method"]; ?></td>

            <td><?php echo $row["status"]; ?></td>

            <td>

                <form method="POST">

                    <input
                        type="hidden"
                        name="application_id"
                        value="<?php echo $row["id"]; ?>"
                    >

                    <select name="status">

                        <option value="Новая"
                            <?php if ($row["status"] == "Новая") echo "selected"; ?>>
                            Новая
                        </option>

                        <option value="Идет обучение"
                            <?php if ($row["status"] == "Идет обучение") echo "selected"; ?>>
                            Идет обучение
                        </option>

                        <option value="Обучение завершено"
                            <?php if ($row["status"] == "Обучение завершено") echo "selected"; ?>>
                            Обучение завершено
                        </option>

                    </select>

                    <button
                        type="submit"
                        name="change_status"
                    >
                        Сохранить
                    </button>

                </form>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>