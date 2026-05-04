<?php
session_start();

require_once 'connect.php';
$error = '';
 

if (isset($_REQUEST['auth-btn'])) {
 
    if (!$_REQUEST['login_input']) {
        $error = 'Введите логин';
    }
    if (!$_REQUEST['password']) {
        $error = 'Введите пароль';
    }
    if (!$error) {
        $login = $_REQUEST['login_input'];
        $pass = $_REQUEST['password'];
 
        if ($result = mysqli_query($db, "SELECT `pass`, `id` FROM `users` WHERE `login`='" . $login . "'")) {
            while( $row = mysqli_fetch_assoc($result) ){ 
                if ($row['id']) {
                    if (password_verify($pass, $row['pass'])) {
                        $_SESSION['session_username'] = $login;
                        header("location:profile.php");
                    } else {
                         echo "Пароль не совпадает";
                    }
                } else {
                    echo "Ввели не верны логин";
                }
            } 
        }
    } else {
         echo $error;
    }
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_REQUEST['reg-btn'])) {
    if ($_POST['pass'] !== $_POST['pass_rep']) {
        $error = 'Пароль не совпадает';
    }
    if (empty($_POST['pass_rep'])) {
        $error = 'Введите повторный пароль';
    }
    if (empty($_POST['pass'])) {
        $error = 'Введите пароль';
    }
    if (empty($_POST['email'])) {
        $error = 'Введите email';
    }
    if (empty($_POST['login'])) {
        $error = 'Введите login';
    }

    if (empty($error)) {
        $login = $_POST['login'];
        $email = $_POST['email'];
        $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
        
        if (mysqli_query($db, "INSERT INTO `users` (`login`, `email`, `pass`) VALUES ('$login','$email','$pass')")) {
            $_SESSION['session_username'] = $login;
            header("location:profile.php");
       } else {
            echo 'Ошибка при добавлении пользователя: ' . mysqli_error($db);
        }
    } else {
        echo $error; 
    }
}

$is_logged_in = isset($_SESSION['session_username']);
$username = $is_logged_in ? $_SESSION['session_username'] : '';
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>WorkTap — Маркетплейс фриланс-услуг</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../styles/home.css">
    <link rel="stylesheet" href="../styles/welcome.css">
    <script src="../scripts/modal.js" defer></script>
    <script src="../scripts/home.js" defer></script>
</head>

<body>
    <div class="top-background">
        <div class="container">
            <div class="navbar">
                <a href="index.php" style="text-decoration: none; display: flex; align-items: center; gap: 12px;">
                    <div class="logo-area">
                        <img src="../images/logo.png" width='50' height='50' alt="Логотип компании"
                            class="custom-logo-img" style="height: 44px; width: auto;">
                        <div class="logo">Work<span>Tap</span></div>
                    </div>
                </a>
                <div class="nav-links">
                    <a href="catalog.php">Искать услуги</a>
                    <a href="#">Стать исполнителем</a>
                    <?php if ($is_logged_in): ?>
                        <div id="welcome">
                            <a href="profile.php" class="redirect-profile"><?php echo htmlspecialchars($username); ?></a>
                            <a href="logout.php" class="logout">Выйти</a>
                        </div>
                    <?php else: ?>
                        <a href="#" class="btn-outline" id="openLoginBtn">Вход</a>
                        <a href="#" class="btn-primary-sm" id="openRegisterBtn">Регистрация</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="hero">
                <div class="badge-work">✨ Фриланс-маркетплейс нового поколения</div>
                <h1>Покупайте фриланс-услуги <br> в два клика</h1>
                <p>Ворк — единица работы продавца, которую можно купить как товар в магазине</p>
            </div>

            <div class="categories-section">
                <div class="section-title">
                    <span>Что нужно сделать? <span
                            style="font-size: 16px; font-weight: normal; margin-left: 12px;">Найти</span></span>
                    <span style="font-size: 14px; font-weight: normal;">Выберите рубрику, чтобы начать</span>
                </div>
                <div class="category-grid" id="mainCategoryGrid">
                    <div class="cat-item active" data-cat="design">Дизайн</div>
                    <div class="cat-item" data-cat="dev">Разработка</div>
                    <div class="cat-item" data-cat="marketing">Маркетинг</div>
                    <div class="cat-item" data-cat="copy">Копирайтинг</div>
                    <div class="cat-item" data-cat="seo">SEO</div>
                    <div class="cat-item" data-cat="video">Видео/Анимация</div>
                </div>
                <div class="category-grid" id="subCategoryGrid">
                    <div class="cat-item">Дизайн сайтов</div>
                    <div class="cat-item">Дизайн логотипа</div>
                    <div class="cat-item">Дизайн визиток</div>
                    <div class="cat-item">Арт и иллюстрации</div>
                    <div class="cat-item">Флаера и брошюры</div>
                    <div class="cat-item">Баннеры и стенды</div>
                    <div class="cat-item">Дизайн презентации</div>
                </div>
                <div class="subcat-link" id="allSubcategoriesLink">Все подкатегории <i class="fas fa-arrow-right"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="see-all-link">
            <a id="seeAllWorksLink">Смотреть все ворки →</a>
        </div>
        <div class="works-grid">
            <div class="work-card">
                <div class="work-title">Сделать дизайн интернет-магазина</div>
                <div class="work-desc">Ищу дизайнера, который нарисует красивый и удобный дизайн для небольшого
                    интернет-магазина. Торгуем косметикой ручной работы, аудитории — девушки и женщины 25–45 лет. Нужно
                    передать уютную, натуральную атмосферу, но...</div>
                <div class="work-footer"><span class="badge-hot">🔥 Актуально</span><button
                        class="btn-view">Посмотреть</button></div>
            </div>
            <div class="work-card">
                <div class="work-title">Верстка лендинговой страницы</div>
                <div class="work-desc">Нужен лендинг для небольшого бизнеса. Занимаемся остеклением балконов, работаем в
                    городе и области. Хочется нормальный продающий сайт, чтобы люди заходили, читали и сразу хотели
                    заказать звонок или расчёт. Нужно...</div>
                <div class="work-footer"><button class="btn-view">Посмотреть</button></div>
            </div>
            <div class="work-card">
                <div class="work-title">Сделать дизайн сайта-каталога и посадить на какой-нибудь ко...</div>
                <div class="work-desc">Ищу дизайнера, который нарисует красивый и удобный дизайн для небольшого
                    интернет-магазина. Торгуем косметикой ручной работы, аудитории — девушки и женщины 25–45 лет. Нужно
                    передать уютную, натуральную атмосферу, но...</div>
                <div class="work-footer"><button class="btn-view">Посмотреть</button></div>
            </div>
            <div class="work-card">
                <div class="work-title">Продвижение instagram</div>
                <div class="work-desc">Нужен простой одностраничный сайт для мастера по ремонту бытовой техники. Работаю
                    сам на себя. Нужно чтобы потенциальный клиент сразу понимал, какие услуги я оказываю...</div>
                <div class="work-footer"><button class="btn-view">Посмотреть</button></div>
            </div>
            <div class="work-card">
                <div class="work-title">Срочно! Нужен веб дизайнер!</div>
                <div class="work-desc">Нужен простой одностраничный сайт для мастера по ремонту бытовой техники. Работаю
                    сам на себя. Нужно чтобы потенциальный клиент сразу понимал, какие услуги я оказываю, в каких
                    районах работаю, видел цены...</div>
                <div class="work-footer"><button class="btn-view">Посмотреть</button></div>
            </div>
            <div class="work-card">
                <div class="work-title">Лендинг для остекления</div>
                <div class="work-desc">Нужен лендинг для небольшого бизнеса. Занимаемся остеклением балконов, работаем в
                    городе и области. Хочется нормальный продающий сайт, чтобы люди заходили, читали и сразу хотели
                    заказать звонок или расчёт.</div>
                <div class="work-footer"><button class="btn-view">Посмотреть</button></div>
            </div>
        </div>

        <div class="freelancers-section">
            <div class="section-title">Топ исполнители</div>
            <div class="freelancers-grid">
                <div class="freelancer-card">
                    <div class="avatar">МК</div>
                    <div class="freelancer-name">Марина Королёва</div>
                    <div class="freelancer-role">Разработчик PHP</div>
                    <div class="projects-count">✅ Выполнено проектов: 65</div><button
                        class="btn-message">Написать</button>
                </div>
                <div class="freelancer-card">
                    <div class="avatar">СС</div>
                    <div class="freelancer-name">Семён Семёнов</div>
                    <div class="freelancer-role">Копирайтер</div>
                    <div class="projects-count">📝 128 работ</div><button class="btn-message">Написать</button>
                </div>
                <div class="freelancer-card">
                    <div class="avatar">КК</div>
                    <div class="freelancer-name">Кирилл Кирюк</div>
                    <div class="freelancer-role">Веб-дизайнер</div>
                    <div class="projects-count">🎨 42 проекта</div><button class="btn-message">Написать</button>
                </div>
                <div class="freelancer-card">
                    <div class="avatar">МК</div>
                    <div class="freelancer-name">Марина Королёва</div>
                    <div class="freelancer-role">Frontend-разработчик</div>
                    <div class="projects-count">✅ Выполнено проектов: 65</div><button
                        class="btn-message">Написать</button>
                </div>
            </div>
        </div>

        <div class="steps-section">
            <div style="text-align: center; margin-bottom: 20px;">
                <h3 style="font-size: 28px;">Как это работает</h3>
                <p style="color: #426280;">В супермаркете WorkTap представлен широкий выбор услуг от квалифицированных
                    специалистов.</p>
            </div>
            <div class="steps-grid">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <div class="step-title">Выберите услугу</div>
                    <p style="margin-top: 8px; font-size: 14px;">Каталог ворков или заказ под себя</p>
                </div>
                <div class="step-item">
                    <div class="step-number">2</div>
                    <div class="step-title">Оплатите</div>
                    <p style="margin-top: 8px; font-size: 14px;">Безопасная сделка через сервис</p>
                </div>
                <div class="step-item">
                    <div class="step-number">3</div>
                    <div class="step-title">Получите результат</div>
                    <p style="margin-top: 8px; font-size: 14px;">Деньги будут перечислены после того, как исполнитель
                        выполнит работу, и вы её одобрите.</p>
                </div>
            </div>
            <div class="guarantee-block">
                <div class="guarantee-text"><i class="fas fa-shield-alt" style="margin-right: 10px;"></i> Наш
                    супермаркет гарантирует вам возврат средств в полном объёме в случае невыполнения заказа.</div>
                <div><i class="fas fa-credit-card"></i> Оплачивайте с карты компании</div>
            </div>
        </div>

        <div class="help-business-wrapper">
            <img src="../images/back.png" alt="WorkTap фон" class="help-bg-img" id="bgHelpImg">
            <div class="help-overlay">
                <div class="help-content-centered">
                    <div class="help-title">Как WorkTap помогает бизнесу?</div>
                    <div class="cards-row">
                        <div class="benefit-card">
                            <div class="benefit-icon"><i class="fas fa-chart-line"></i></div>
                            <div class="benefit-text">Рост продаж<br>до 40%</div>
                        </div>
                        <div class="benefit-card">
                            <div class="benefit-icon"><i class="fas fa-stopwatch"></i></div>
                            <div class="benefit-text">Экономия времени<br>на поиске</div>
                        </div>
                        <div class="benefit-card">
                            <div class="benefit-icon"><i class="fas fa-shield-alt"></i></div>
                            <div class="benefit-text">Безопасная<br>сделка</div>
                        </div>
                    </div>
                    <div class="sub-moto">WorkTap — быстро, просто и безопасно!</div>
                    <button class="btn-start-purple" id="startNowBtn">Начать!</button>
                </div>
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
            <div class="copyright">
                <p>© 2025 WorkTap — маркетплейс фриланс-услуг. Все сделки защищены.</p>
            </div>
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