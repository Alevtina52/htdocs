<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Grooming — Запись</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body style="background:#ffffff;">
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
    <section class="section"><div class="container"><h2 class="title">Запись на услугу</h2></div></section>

    <section class="section compact">
        <div class="container">
            <div class="panel booking-flow" style="background:#fff;">

                <!-- hidden progress triggers (CSS-only flow) -->
                <input id="breedPicked" type="radio" name="breed" class="card-control" />
                <input id="servicePicked" type="radio" name="service" class="card-control" />

                <div id="step-breed" class="step-section">
                    <h3 class="title" style="font-size:26px; margin-top:0;">Выберите размер породы</h3>
                    <div class="option-cards">
                        <div class="option-card">
                            <label class="card-label" for="breedPicked"><h3>Большие породы</h3><div class="muted">Немецкая овчарка, Лабрадор, Золотистый ретривер и др.</div></label>
                        </div>
                        <div class="option-card">
                            <label class="card-label" for="breedPicked"><h3>Средние породы</h3><div class="muted">Бульдог, Кокер-спаниель, Бордер-колли и др.</div></label>
                        </div>
                        <div class="option-card">
                            <label class="card-label" for="breedPicked"><h3>Мелкие породы</h3><div class="muted">Йоркширский терьер, Чихуахуа, Мальтезе и др.</div></label>
                        </div>
                    </div>
                </div>

                <div id="step-service" class="step-section mt-24">
                    <h3 class="title" style="font-size:26px;">Выберите услугу</h3>
                    <div class="option-cards">
                        <div class="option-card"><label class="card-label" for="servicePicked"><h3>Комплекс с экспресс-линькой</h3><div class="muted">1800 ₽</div></label></div>
                        <div class="option-card"><label class="card-label" for="servicePicked"><h3>Подготовка к выставке</h3><div class="muted">3050 ₽</div></label></div>
                        <div class="option-card"><label class="card-label" for="servicePicked"><h3>Комплекс со стрижкой под машинку</h3><div class="muted">1692 ₽</div></label></div>
                        <div class="option-card"><label class="card-label" for="servicePicked"><h3>Мойте-сушка, включая гигиену</h3><div class="muted">1336 ₽</div></label></div>
                    </div>
                </div>

                <div id="step-date" class="step-section mt-24">
                    <h3 class="title" style="font-size:26px;">Выберите дату и время</h3>
                    <div class="form-grid">
                        <div class="form-row"><input class="input" type="date" value="2025-10-22" /></div>
                        <div class="form-row">
                            <select class="input">
                                <option>10:00</option>
                                <option selected>11:00</option>
                                <option>12:00</option>
                                <option>13:00</option>
                                <option>14:00</option>
                                <option>15:00</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div id="step-master" class="step-section mt-24">
                    <h3 class="title" style="font-size:26px;">Мастер</h3>
                    <div class="form-grid">
                        <div class="form-row">
                            <select class="input">
                                <option selected>Мирослава</option>
                                <option>Станислав</option>
                                <option>Ева</option>
                            </select>
                        </div>
                        <div class="form-row"><input class="input" placeholder="Телефон" /></div>
                    </div>
                </div>

                <div id="step-confirm" class="step-section mt-24" style="display:flex; align-items:center; justify-content:space-between;">
                    <label class="agree" style="margin:0;">
                        <input type="checkbox" /> <span>Согласен с обработкой персональных данных</span>
                    </label>
                    <a class="btn" href="confirm">Подтвердить запись</a>
                </div>
            </div>
        </div>
    </section>
</main>

</body>
</html>


