<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['admin'])) {
    header('Location: ../login_form.php');
    exit;
}

/* ===== ОБРАБОТКА ФОРМЫ (POST) ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $category = $_POST['category'];

    $imageName = time() . '_' . $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '../img/';
    $path = '../img/' . $imageName;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    move_uploaded_file($tmp, $uploadDir . $imageName);

    $stmt = $pdo->prepare("
        INSERT INTO anime (title, genre, category, image)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$title, $genre, $category, $path]);

    // 🔥 ВАЖНО: редирект, чтобы не было дублей
    header('Location: admin.php');
    exit;
}

/* ===== GET: получаем список аниме ===== */
$anime = $pdo->query("
    SELECT * FROM anime
    ORDER BY created_at DESC
")->fetchAll();
?>



<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Anime Admin</title>

<style>
* {
    box-sizing: border-box;
    font-family: "Segoe UI", sans-serif;
}

body {
    margin: 0;
    background: #0e0e11;
    color: #fff;
}

.admin {
    display: flex;
    min-height: 100vh;
}

/* ===== Sidebar ===== */
.sidebar {
    width: 260px;
    background: #15151c;
    padding: 25px;
    display: flex;
    flex-direction: column;
}

.logo {
    font-size: 26px;
    margin-bottom: 30px;
}

.logo span {
    color: #9b5cff;
}

.menu a {
    display: block;
    padding: 12px;
    border-radius: 10px;
    text-decoration: none;
    color: #aaa;
    margin-bottom: 8px;
}

.menu a.active,
.menu a:hover {
    background: #1f1f2b;
    color: #fff;
}

.logout {
    margin-top: auto;
    padding: 10px;
    border-radius: 10px;
    text-align: center;
    background: #9b5cff;
    color: #fff;
    text-decoration: none;
}

/* ===== Content ===== */
.content {
    flex: 1;
    padding: 30px;
}

/* Form */
.form-card {
    background: #15151c;
    border-radius: 20px;
    padding: 25px;
    max-width: 500px;
    margin-bottom: 40px;
}

.form-card h2 {
    margin-bottom: 20px;
}

.form-card input {
    width: 100%;
    padding: 12px 15px;
    border-radius: 12px;
    border: none;
    background: #1f1f2b;
    color: #fff;
    margin-bottom: 15px;
}

.form-card input::placeholder {
    color: #777;
}

.form-card button {
    width: 100%;
    padding: 12px;
    border-radius: 20px;
    border: none;
    background: #9b5cff;
    font-size: 16px;
    cursor: pointer;
}

/* Grid */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
    gap: 25px;
}

.card {
    background: #1a1a24;
    border-radius: 18px;
    overflow: hidden;
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.05);
}

.card img {
    width: 100%;
    height: 240px;
    object-fit: cover;
}

.card .info {
    padding: 12px;
    text-align: center;
}

.card .info strong {
    display: block;
    margin-bottom: 6px;
}
</style>
</head>

<body>
<div class="admin">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">Anime<span>Admin</span></div>
        <nav class="menu">
            <a class="active">Аниме</a>
        </nav>
        <a href="?logout=1" class="logout">Выйти</a>
    </aside>

    <!-- Content -->
    <main class="content">

        <div class="form-card">
            <h2>➕ Добавить аниме</h2>
            <form method="post" enctype="multipart/form-data">
                <input type="text" name="title" placeholder="Название" required>
                <input type="text" name="genre" placeholder="Жанр" required>
                <input type="text" name="category" placeholder="Категория" required>
                <input type="file" name="image" required>
                <button>Добавить</button>
            </form>
        </div>

        <div class="grid">
            <?php foreach ($anime as $a): ?>
            <div class="card">
                <img src="<?= $a['image'] ?>">
                <div class="info">
                    <strong><?= htmlspecialchars($a['title']) ?></strong>
                    <small><?= $a['genre'] ?> • <?= $a['category'] ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </main>

</div>
</body>
</html>
