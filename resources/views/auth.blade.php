<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Grooming — Вход и регистрация</title>
    <link rel="stylesheet" href="/css/app.css">
    <style> body{background:#f6e6e1;} .auth-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;} .auth-panel{background:#fff;border:1px solid #ead4d3;border-radius:12px;padding:16px;} .auth-panel h3{margin:0 0 12px;} </style>
</head>
<body>
<header>
    <div class="container nav">
        <a class="brand" href="/"><img src="assets/logo.svg" alt="Grooming" /><span>GROOMING</span></a>
        <nav>
            <a href="services">Услуги</a>
            <a href="contacts">Контакты</a>
            <a href="works">Отзывы</a>
            <a href="login">Войти</a>
            <a href="profile">Профиль</a>
            <a href="booking" class="btn small">Записаться</a>
        </nav>
    </div>
</header>

<main>
    <section class="section"><div class="container"><h2 class="title" style="color:#15343b; text-shadow:none;">Вход и регистрация</h2></div></section>

    <section class="section">
        <div class="container">
            <div class="auth-grid">
                <div class="auth-panel">
                    <h3>Вход</h3>
                    <div class="form-row"><input class="input" placeholder="Email" /></div>
                    <div class="form-row"><input class="input" placeholder="Пароль" type="password" /></div>
                    <div class="form-actions"><a class="btn" href="profile">Войти</a></div>
                </div>
                <div class="auth-panel">
                    <h3>Регистрация</h3>
                    <div class="form-row"><input class="input" placeholder="Имя" value="Анна" /></div>
                    <div class="form-row"><input class="input" placeholder="Email" value="anna@example.com" /></div>
                    <div class="form-row"><input class="input" placeholder="Телефон" value="+7 913 123-45-67" /></div>
                    <div class="form-row"><input class="input" placeholder="Пароль" type="password" value="******" /></div>
                    <div class="form-actions"><a class="btn" href="profile">Зарегистрироваться</a></div>
                </div>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container">
        <div class="footer-top">
            <div><h4>Контакты</h4><div>89138031855</div></div>
            <div><h4>Адрес</h4><div>Г. Томск, ул.Олега Кошевого, 66</div></div>
            <div><h4>График работы</h4><div>с 9.00 до 22.00</div></div>
            <div class="footer-social"><a href="#">Ⓣ</a><a href="#">Ⓥ</a><a href="#">✕</a></div>
        </div>
        <div class="footer-bottom">
            <a class="brand" href="home"><img src="assets/logo.svg" alt="Grooming" /><span>GROOMING</span></a>
            <nav class="footer-nav">
                <a href="home">Главная</a>
                <a href="services">Услуги</a>
                <a href="contacts">Контакты</a>
                <a href="booking">Записаться</a>
            </nav>
        </div>
    </div>
</footer>

</body>
</html>


