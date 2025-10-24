<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Grooming — Регистрация</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        body{background:#ffffff;}
        .auth-box{max-width:920px;margin:0 auto;}
        .grid2{display:grid;grid-template-columns:1fr 1fr;gap:24px;}
        .auth-panel{background:#fff;border:1px solid #ead4d3;border-radius:12px;padding:16px;}
        .photo {width:120px;height:120px;border-radius:50%;object-fit:cover;background:#eee;display:block;}
    </style>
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
    <section class="section"><div class="container"><h2 class="title" style="color:#15343b; text-shadow:none;">Регистрация</h2></div></section>
    <section class="section compact">
        <div class="container auth-box">
            @if($errors->any())
                <div style="color:#be2e2e; margin-bottom:18px;">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="/register" enctype="multipart/form-data">
                @csrf
                <div class="grid2">
                    <div class="auth-panel">
                        <h3>Личные данные</h3>
                        <div style="display:flex; gap:16px; align-items:center;" class="mb-24">
                            <img class="photo" src="/assets/user-placeholder.png" alt="Фото" />
                            <div>
                                <div class="form-row">
                                    <input class="input" type="file" name="avatar_url" accept="image/*" />
                                </div>
                                <div class="note">Фото профиля (необязательно)</div>
                            </div>
                        </div>
                        <div class="form-row"><input class="input" name="email" placeholder="Логин/Почта" required /></div>
                        <div class="form-row"><input class="input" name="password" placeholder="Пароль" type="password" required /></div>
                    </div>
                    <div class="auth-panel">
                        <h3>Питомец</h3>
                        <div class="form-row"><input class="input" name="pet_name" placeholder="Кличка" /></div>
                        <div class="form-row">
                            <select class="input" name="pet_breed">
                                <option value="Большая порода">Большая порода</option>
                                <option value="Средняя порода">Средняя порода</option>
                                <option value="Маленькая порода">Маленькая порода</option>
                            </select>
                        </div>
                        <div class="form-row"><textarea class="input" name="pet_notes" placeholder="Особенности ухода, поведения..."></textarea></div>
                    </div>
                </div>
                <div style="display:flex; align-items:center; justify-content:space-between; margin-top:16px;">
                    <label class="agree" style="margin:0;"><input type="checkbox" required/> <span>Согласен с обработкой персональных данных</span></label>
                    <button class="btn" type="submit">Зарегистрироваться</button>
                </div>
            </form>
        </div>
    </section>
</main>
</body>
</html>
