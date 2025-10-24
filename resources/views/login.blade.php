<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Grooming — Вход</title>
    <link rel="stylesheet" href="/css/app.css">
    <style> body{background:#ffffff;} .auth-box{max-width:760px;margin:0 auto;} .auth-panel{background:#fff;border:1px solid #ead4d3;border-radius:12px;padding:16px;} </style>
</head>
<body>
<header>
    <div class="container nav">
        <a class="brand" href="/"><img src="/assets/logo.svg" alt="Grooming" /><span>GROOMING</span></a>
        <nav>
            <a href="/services">Услуги</a>
            <a href="/contacts">Контакты</a>
            <a href="/works">Отзывы</a>
            <a href="/login">Войти</a>
            <a href="/profile">Профиль</a>
            <a href="/booking" class="btn small">Записаться</a>
        </nav>
    </div>
</header>

<main>
    <section class="section"><div class="container"><h2 class="title" style="color:#15343b; text-shadow:none;">Вход</h2></div></section>
    <section class="section compact">
        <div class="container auth-box">
            <div class="auth-panel">
                <form method="POST" action="/login">
                    @csrf
                    @if($errors->any())
                        <div style="color:#be2e2e; margin-bottom:12px;">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <div class="form-row"><input class="input" name="email" placeholder="Email или логин" required /></div>
                    <div class="form-row"><input class="input" name="password" placeholder="Пароль" type="password" required /></div>
                    <div style="display:flex; align-items:center; justify-content:space-between;">
                        <button class="btn" type="submit">Войти</button>
                        <a href="/register">Нет аккаунта? Зарегистрироваться</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>
</body>
</html>
