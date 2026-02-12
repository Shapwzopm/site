<?php
session_start();

// Защита от повторного запуска сессии
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

// Проверяем подключение к БД
if (!$con) {
    die("Ошибка подключения к базе данных: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Получаем и очищаем данные
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Валидация данных
    $errors = [];

    if (empty($username)) {
        $errors[] = "Имя пользователя не может быть пустым.";
    } elseif (strlen($username) < 3) {
        $errors[] = "Имя пользователя должно быть не менее 3 символов.";
    }

    if (empty($email)) {
        $errors[] = "Email не может быть пустым.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный формат email.";
    }

    if (empty($password)) {
        $errors[] = "Пароль не может быть пустым.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Пароль должен быть не менее 6 символов.";
    }

    // Если есть ошибки — выводим их
    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        header("Location: registration_form.php");
        exit();
    }

    // Защита от SQL-инъекций: используем подготовленные запросы
    $stmt = mysqli_prepare($con, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    
    if (!$stmt) {
        die("Ошибка подготовки запроса: " . mysqli_error($con));
    }

    // Хешируем пароль (используем современный алгоритм)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashed_password);

    if (mysqli_stmt_execute($stmt)) {
        // Сохраняем имя пользователя в сессии
        $_SESSION['username'] = $username;
        $_SESSION['success_message'] = "Регистрация успешна! Добро пожаловать, " . htmlspecialchars($username) . "!";
        header("Location: /");
        exit();
    } else {
        $_SESSION['registration_errors'] = ["Ошибка при регистрации: " . mysqli_stmt_error($stmt)];
        header("Location: registration_form.php");
        exit();
    }

    mysqli_stmt_close($stmt);
} else {
    // Если метод не POST — показываем форму регистрации
    include 'registration_form.php';
}

mysqli_close($con);
?>
