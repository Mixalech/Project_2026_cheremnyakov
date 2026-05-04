<?php
require_once 'connect.php';

$id = $_GET['id'] ?? null;
$client_id = $_SESSION['id'];

$stmt = mysqli_prepare($db, "SELECT * FROM catalog WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Заказ — Дизайн сайта | WorkTap</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="..//styles/product.css">
    <script src="../scripts/modal.js" defer></script>
</head>

<body>

    <div class="top-background">
        <div class="container">
            <div class="navbar">
                <a href="index.php" style="text-decoration: none; display: flex; align-items: center; gap: 12px;">
                    <div class="logo-area">
                        <img src="..//images/logo.png" width='50' height='50' viewBox='0 0 50 50' %3E%3Ccircle cx='25'
                            cy='25' r='22' fill='%232ecc71' /%3E%3Ctext x='25' y='35' text-anchor='middle'
                            font-size='28' fill='white' font-weight='bold' %3EWT%3C/text%3E%3C/svg%3E" alt="WorkTap"
                            class="custom-logo-img">
                        <div class="logo">Work<span>Tap</span></div>
                    </div>
                </a>
                <div class="nav-links">
                    <a href="catalog.php">Искать услуги</a>
                    <a href="#">Стать исполнителем</a>
                    <a href="#" class="btn-outline" id="openLoginBtn">Вход</a>
                    <a href="#" class="btn-primary-sm" id="openRegisterBtn">Регистрация</a>
                </div>
            </div>
            <div class="breadcrumbs">
                <a href="index.php">Главная</a> / <a href="catalog.php">Каталог</a> / <a href="#">Дизайн</a> /
                <span>Веб-дизайн</span>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="order-layout">
            <div class="main-info">
                <h1><?= htmlspecialchars($product['title']) ?></h1>
                <div class="category-path"><?= htmlspecialchars($product['category'] ?? 'Без категории') ?></div>

                <div class="service-image">
                    <img src="../images/product.png" alt="Дизайн сайта" id="serviceImg">
                </div>

                <div class="package-card">
                    <div class="package-title">Эконом пакет</div>
                    <div class="package-desc">Дизайн лэндинга с мобильной и компьютерной версией дизайна.</div>
                    <div class="price-row">
                        <span class="price"><?= htmlspecialchars($product['price']) ?> рублей</span>
                        <span class="deadline"><i class="far fa-clock"></i> Сделаю за 5 дней</span>
                    </div>
                    <div class="revisions">
                        <span>Количество доработок:</span>
                        <strong>5</strong>
                    </div>
                    <div class="variables">
                        <div class="var-item"><span>Переменная 1:</span> <strong>Значение 1</strong></div>
                        <div class="var-item"><span>Переменная 2:</span> <strong>Значение 2</strong></div>
                    </div>
                </div>

                <div class="options-title">Дополнительные опции</div>
                <div class="option-item">
                    <div>
                        <div class="option-name">Планшетная версия</div>
                        <div class="option-desc">Адаптив под планшеты</div>
                    </div>
                    <div class="option-right">
                        <div class="option-price">+ 2 500 ₽</div>
                        <button class="add-btn" data-option="Планшетная версия" data-price="2500">Добавить</button>
                    </div>
                </div>
                <div class="option-item">
                    <div>
                        <div class="option-name">Перенести в фотошоп</div>
                        <div class="option-desc">PSD с слоями</div>
                    </div>
                    <div class="option-right">
                        <div class="option-price">+ 1 500 ₽</div>
                        <button class="add-btn" data-option="Перенести в фотошоп" data-price="1500">Добавить</button>
                    </div>
                </div>
                <div class="option-item">
                    <div>
                        <div class="option-name">Подготовка к верстке</div>
                        <div class="option-desc">Настройка всех слоев и назвать так, чтобы было понятно верстальщику.
                            Цена за 1 страницу</div>
                    </div>
                    <div class="option-right">
                        <div class="option-price">+ 4 000 ₽ (1 день)</div>
                        <button class="add-btn" data-option="Подготовка к верстке" data-price="4000">Добавить</button>
                    </div>
                </div>

                <div class="executor-bio">
                    <p>Привет! Раз ты открыл этот work, значит, тебе нужен не просто сайт, а дизайн, который будет
                        реально работать и приносить прибыль. И да, ты попал по адресу! В UX/UI дизайне я уже 2 года и
                        за это время успел поработать с очень крупными компаниями («Газпром нефть», МФТИ, туроператор
                        «Русский Экспресс», логистический сервис YLP) и знаменитыми личностями. Например, делал проекты
                        для Артемия Лебедева и Аяза Шабудгинова — создал для них очень крутые дизайны сайтов и не
                        только. Хочешь и тебе сделаю? Выбери интересующий пакет и пожелали</p>
                    <div class="action-buttons">
                        <button class="btn-primary" id="buyMainBtn">Купить за <?= htmlspecialchars($product['price']) ?>
                            рублей</button>
                        <button class="btn-secondary" id="addToOrderBtn">Добавить к заказу</button>
                    </div>
                    <form method="post" action="product.php?id=<?= $product['id'] ?>">
                        <input type="hidden" name="action" value="buy">
                        <input type="hidden" name="package" value="Эконом пакет">
                        <input type="hidden" name="base_price" value="<?= htmlspecialchars($product['price']) ?>">
                        <input type="hidden" name="selected_options" id="selectedOptionsInput" value="">

                        <button type="submit" class="btn-primary" id="buyMainBtn">
                            Купить за
                            <?= htmlspecialchars($product['price']) ?> рублей
                        </button>
                    </form>

                </div>
            </div>

            <div class="order-sidebar">
                <div class="executor-profile">
                    <div class="executor-avatar">АК</div>
                    <div class="executor-details">
                        <h4><?= htmlspecialchars($product['worker']) ?></h4>
                        <div class="executor-role">UX/UI дизайнер, веб-дизайнер</div>
                        <div class="executor-stats">
                            <span><i class="fas fa-check-circle"></i> <?= (int) $product['count'] ?> работы</span>
                            <span><i class="fas fa-star"></i> 4.98 ★</span>
                        </div>
                    </div>
                </div>

                <h3>Ваш заказ</h3>
                <div id="selectedPackage"
                    style="margin: 16px 0; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0;">
                    <strong>📦 Эконом пакет</strong><br>
                    25 000 ₽ · 5 дней
                </div>
                <div id="optionsList"></div>
                <div class="total-price" id="totalPriceDisplay"><?= htmlspecialchars($product['price']) ?> ₽</div>
                <button class="buy-btn" id="checkoutBtn">Купить сейчас</button>
                <button class="add-to-order" id="fullAddToOrderBtn">➕ Добавить к заказу</button>
            </div>
        </div>

        <div class="faq-section">
            <div class="faq-title">Часто задаваемые вопросы</div>
            <div class="faq-item">
                <div class="faq-question">Исходники будут? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">Да, все исходные файлы (PSD, Figma, AI) вы получаете после полной оплаты.
                    Выслать могу на почту или в облако.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Сколько длится гарантия? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">Предоставляю 30 дней бесплатных правок после сдачи проекта. Любые доработки в
                    рамках ТЗ — без доплат.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Что входит в доработки? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">Правки макетов, цветокоррекция, шрифты, адаптив. Исправление замечаний по ТЗ.
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Можно ли заказать отдельно только мобильную версию? <i
                        class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">Да, выберите соответствующий пакет или свяжитесь со мной для кастомного
                    предложения.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Как происходит оплата? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">Безопасная сделка через WorkTap: вы вносите средства на счет, я выполняю работу,
                    после одобрения деньги переводятся.</div>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-columns">
                <div class="footer-col">
                    <h4>Топ категории</h4>
                    <ul>
                        <li><a href="#">Тексты и переводы</a></li>
                        <li><a href="#">Разработка</a></li>
                        <li><a href="#">Дизайн</a></li>
                        <li><a href="#">Аудио, видео монтаж</a></li>
                        <li><a href="#">Соцсети и реклама</a></li>
                        <li><a href="#">Бизнес и жизнь</a></li>
                        <li><a href="#">SEO и оптимизация</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>О Проекте</h4>
                    <ul>
                        <li><a href="#">О Нас</a></li>
                        <li><a href="#">Как Это Работает</a></li>
                        <li><a href="#">Политика Приватности</a></li>
                        <li><a href="#">Правила Пользования</a></li>
                        <li><a href="#">Пресса о нас</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Поддержка</h4>
                    <ul>
                        <li><a href="#">Контакты</a></li>
                        <li><a href="#">Политика Безопасности</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Follow</h4>
                    <div class="social-icons"><a href="#"><i class="fab fa-telegram-plane"></i></a><a href="#"><i
                                class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-vk"></i></a><a
                            href="#"><i class="fab fa-linkedin-in"></i></a></div>
                </div>
            </div>
            <div class="copyright">© 2025 WorkTap — маркетплейс фриланс-услуг. Все сделки защищены.</div>
        </div>
    </footer>

    <div id="loginModal" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-close">&times;</div>
            <div class="modal-title">Добро пожаловать!</div>
            <div class="modal-sub">Войдите в свой аккаунт</div>

            <form method="post" action="">
                <input type="hidden" name="action" value="login">
                <div class="input-group">
                    <label>Логин или E-mail</label>
                    <input type="text" name="login_input" placeholder="Введите логин или email" required>
                </div>
                <div class="input-group">
                    <label>Пароль</label>
                    <input type="password" name="password" placeholder="Пароль" required>
                </div>
                <div class="checkbox-row">
                    <label><input type="checkbox"> Запомнить меня</label>
                    <a href="#" class="forgot-link">Забыли пароль?</a>
                </div>

                <button type="submit" class="modal-btn" name="auth-btn">Войти</button>
            </form>

            <button class="google-btn"><i class="fab fa-google"></i> Войти с помощью Google</button>
            <div class="register-note">У Вас все еще нет аккаунта? <a href="#" id="switchToRegisterFromLogin"
                    class="switch-link">Зарегистрируйтесь бесплатно!</a></div>
        </div>
    </div>

    <div id="registerModal" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-close">&times;</div>
            <div class="modal-title">Давайте создадим Вам аккаунт</div>
            <div class="modal-sub">Заполните все поля</div>

            <form method="post" action="">
                <input type="hidden" name="action" value="register">
                <div class="input-group"><label>Логин</label><input type="text" name="login"
                        placeholder="Придумайте логин" required></div>
                <div class="input-group"><label>E-mail</label><input type="email" name="email" placeholder="E-mail"
                        required></div>
                <div class="input-group"><label>Пароль</label><input type="password" name="pass" placeholder="Пароль"
                        required></div>
                <div class="input-group"><label>Повторите пароль</label><input type="password" name="pass_rep"
                        placeholder="Пароль" required></div>
                <div class="role-switch">
                    <div class="role-option active" data-role="executor">Я исполнитель</div>
                    <div class="role-option" data-role="customer">Я заказчик</div>
                </div>
                <button type="submit" class="modal-btn" name="reg-btn">Зарегистрироваться</button>
            </form>

            <div class="register-note">У Вас есть аккаунт? <a href="#" id="switchToLoginFromRegister"
                    class="switch-link">Войдите</a></div>
        </div>
    </div>
</body>

</html>