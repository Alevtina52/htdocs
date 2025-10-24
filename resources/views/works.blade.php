<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Grooming — Отзывы</title>
    <link rel="stylesheet" href="/css/app.css">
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
    <section class="section"><div class="container"><h2 class="title">Отзывы</h2></div></section>

    <section class="section">
        <div class="container">
            <div class="reviews-head">
                <h3 style="margin:0;">Оставить отзыв</h3>
            </div>
            <form class="review-form">
                <div class="form-grid">
                    <div class="form-row"><input class="input" placeholder="Ваше имя" /></div>
                    <div class="form-row">
                        <select class="input">
                            <option selected>Выберите оценку</option>
                            <option>★★★★★</option>
                            <option>★★★★☆</option>
                            <option>★★★☆☆</option>
                            <option>★★☆☆☆</option>
                            <option>★☆☆☆☆</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <textarea class="input" placeholder="Ваш отзыв"></textarea>
                </div>
                <div class="form-actions">
                    <button class="btn" type="submit">Отправить отзыв</button>
                </div>
            </form>

            <div class="reviews-list">
                <div class="review-item">
                    <div class="meta"><div class="avatar">А</div><div>Анна П.</div><div class="stars">★★★★★</div></div>
                    <div class="mt-8">Отличный сервис! Мой Лабрадор вышел красавцем. Мирослава — мастер своего дела!</div>
                </div>
                <div class="review-item">
                    <div class="meta"><div class="avatar">М</div><div>Михаил К.</div><div class="stars">★★★★★</div></div>
                    <div class="mt-8">Профессиональный подход к каждому питомцу. Стрижка нашему спаниелю идеальная.</div>
                </div>
            </div>
        </div>
    </section>
</main>

</body>
</html>


