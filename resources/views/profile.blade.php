<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Grooming — Профиль пользователя</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        body { background:#f6e6e1; }
        .panel { background:#fff;border:1px solid #ead4d3;border-radius:12px;padding:16px;margin-bottom:24px;}
        .two-col { display:flex;gap:24px; }
        .history-card { margin-top:12px;padding:12px;border:1px solid #eee;border-radius:12px;}
        .mt-16 { margin-top:16px;}
        .mt-24 { margin-top:24px;}
        .btn { background:#a14a4a; color:#fff; padding:6px 18px; border-radius:8px; border:0;}
        .form-row input, .form-row select, .form-row textarea { width:100%; margin-top:6px; margin-bottom:12px; }
        .form-actions { margin-top:8px; }
        .muted { color:#aaa; font-size:.97em;}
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
    <section class="section"><div class="container"><h2 class="title" style="color:#15343b; text-shadow:none;">Профиль пользователя</h2></div></section>
    <section class="section">
        <div class="container">
            <div class="two-col">
                <div class="panel">
                    <h3>Личные данные</h3>
                    <div style="display:flex; gap:16px; align-items:center;" class="mb-24">
                        <img src="/assets/user-placeholder.png" alt="Фото" style="width:120px;height:120px;border-radius:50%;object-fit:cover;" />
                        <div>
                            <div><strong>Логин:</strong> {{ $user->login }}</div>
                            <div><strong>Email:</strong> {{ $user->login }}</div>
                        </div>
                    </div>
                </div>
                <div class="panel">
                    <h3>Данные питомца</h3>
                    @if(isset($pets[0]))
                        <div><strong>Кличка:</strong> {{ $pets[0]->name }}</div>
                        <div><strong>Размер породы:</strong> {{ $pets[0]->breed_category }}</div>
                        <div><strong>Особенности:</strong> {{ $pets[0]->notes }}</div>
                    @else
                        <div>Нет данных о питомце</div>
                    @endif
                </div>
            </div>

            <div class="panel mt-24">
                <h3>История услуг</h3>
                @if(isset($appointments) && count($appointments))
                    @foreach($appointments as $app)
                        <div class="history-card">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
                                <div>
                                    <strong>{{ $app->service->title }}</strong>
                                    <div class="muted">{{ $app->date }}, Мастер: {{ $app->master_name ?? '—' }}</div>
                                </div>
                                <a class="btn small" href="/booking">Редактировать</a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="muted">Нет истории услуг</div>
                @endif
            </div>

            <div class="panel mt-24">
                <h3>Оставить отзыв</h3>
                <form class="review-form" method="POST" action="/reviews">
                    @csrf
                    <div class="form-row"><input class="input" name="name" placeholder="Ваше имя" /></div>
                    <div class="form-row">
                        <select class="input" name="rating">
                            <option selected>Выберите оценку</option>
                            <option value="5">★★★★★</option>
                            <option value="4">★★★★☆</option>
                            <option value="3">★★★☆☆</option>
                            <option value="2">★★☆☆☆</option>
                            <option value="1">★☆☆☆☆</option>
                        </select>
                    </div>
                    <div class="form-row"><textarea class="input" name="comment" placeholder="Ваш отзыв"></textarea></div>
                    <div class="form-actions"><button class="btn" type="submit">Отправить отзыв</button></div>
                </form>
            </div>
        </div>
    </section>
</main>
</body>
</html>
