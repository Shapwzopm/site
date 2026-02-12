<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Anisite — Anime Platform</title>
    <link  href="../css/main.css" rel="stylesheet">
</head>
<body>

<div class="app">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h1 class="logo">Ani<span>site</span></h1>

        <nav class="menu">
            <a href="#">Профиль</a>
            <a href="#">Жанры</a>
            <a href="#" class="active">Мой список</a>
            <a href="#">Загрузки</a>
            <a href="#">Избранное</a>
            <a href="#">Настройки</a>
        </nav>

        <div class="filters">
            <h3>Фильтр</h3>
            <select><option>Жанр</option></select>
            <select><option>Тип</option></select>
            <select><option>Статус</option></select>
            <button>Применить</button>
        </div>
    </aside>

    <!-- Main -->
    <main class="content">

        <!-- Top bar -->
        <header class="topbar">

    <div class="top-left">
    <div class="search-box">
        <span class="search-icon">🔍</span>
        <input type="text" placeholder="Поиск аниме...">
    </div>
</div>


    <nav class="top-menu">
        <a href="#" class="active">Главная</a>
        <a href="#">О нас</a>
        <a href="#">Читать мангу</a>
    </nav>
    
    <div class="top-right">
        <?php if ( @$_SESSION['username'] != "" && isset($_SESSION['username'])): ?>
        <a class="login" href="/auth/login_form.php">Войти</a>
        <a class="reg" href="/auth/registration_form.php">Регистрация</a>
        <?php else: ?>
            <!-- Профиль аватарка чикибрики -->
            <a href="/auth/exit.php">Выйти</a>
            <?php print_r( $_SESSION['username']) ;?>
            
        <?php endif ?>
    </div>

    

</header>


        <!-- Баннер -->
<section class="banner-slider">

    <button class="arrow left" onclick="prevSlide()">❮</button>
    <button class="arrow right" onclick="nextSlide()">❯</button>

    <div class="slides">

        <div class="slide active">
            <img src="/img/bleach.jpg">
            <div class="banner-info">
                <h2>Jujutsu Kaisen Season 2</h2>
                <div class="banner-actions">
                    <button class="fav">★ Любимые</button>
                    <button class="watch">▶ Смотреть сейчас</button>
                </div>
            </div>
        </div>

        <div class="slide">
            <img src="/img/ghoul.jpg">
            <div class="banner-info">
                <h2>Attack on Titan</h2>
                <div class="banner-actions">
                    <span class="fav">★ Любимые</span>
                    <button class="watch">▶ Смотреть сейчас</button>
                </div>
            </div>
        </div>

        <div class="slide">
            <img src="/img/darling.jpg">
            <div class="banner-info">
                <h2>Attack on Titan</h2>
                <div class="banner-actions">
                    <span class="fav">★ Любимые</span>
                    <button class="watch">▶ Смотреть сейчас</button>
                </div>
            </div>
        </div>

        <div class="slide">
            <img src="img/hxh.jpg">
            <div class="banner-info">
                <h2>Attack on Titan</h2>
                <div class="banner-actions">
                    <span class="fav">★ Любимые</span>
                    <button class="watch">▶ Смотреть сейчас</button>
                </div>
            </div>
        </div>

        <div class="slide">
            <img src="img/note.jpg">
            <div class="banner-info">
                <h2>Attack on Titan</h2>
                <div class="banner-actions">
                    <span class="fav">★ Любимые</span>
                    <button class="watch">▶ Смотреть сейчас</button>
                </div>
            </div>
        </div>

    </div>

    <div class="dots"></div>
    <div>
        <span class="dot active" onclick="goSlide(0)"></span>
        <span class="dot" onclick="goSlide(1)"></span>
    </div>

</section>

<?php
require_once 'auth/config.php';

$anime = $pdo->query("
    SELECT * FROM anime
    ORDER BY created_at DESC
    LIMIT 8
")->fetchAll();
?>
        <!--  Продолжить просмотр  -->
<section class="section">
    <h2>Продолжить просмотр</h2>

    <div class="cards">
        <?php foreach ($anime as $a): ?>
            <div class="card">
                <img src="<?= $a['image'] ?>" alt="<?= htmlspecialchars($a['title']) ?>">
                <span><?= htmlspecialchars($a['title']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>


    </main>
</div>

<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const dotsContainer = document.querySelector('.dots');

slides.forEach((_, i) => {
    const dot = document.createElement('span');
    dot.className = 'dot';
    dot.onclick = () => showSlide(i);
    dotsContainer.appendChild(dot);
});

const dots = document.querySelectorAll('.dot');
dots[0].classList.add('active');
slides[0].classList.add('active');

function showSlide(index) {
    slides.forEach((s, i) => {
        s.classList.toggle('active', i === index);
        dots[i].classList.toggle('active', i === index);
    });
    currentSlide = index;
}

function nextSlide() {
    showSlide((currentSlide + 1) % slides.length);
}

function prevSlide() {
    showSlide((currentSlide - 1 + slides.length) % slides.length);
}
</script>


</body>
</html>
