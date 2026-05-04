<?php

session_start();

if(!isset($_SESSION["session_username"])):
header("location:index.php");
else:
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Личный кабинет — Павел Игнатов | WorkTap</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../styles/profile.css">
    <link rel="stylesheet" href="../styles/welcome.css">
    <script src="../scripts/modal.js" defer></script>
    <script src="../scripts/profile.js" defer></script>
</head>

<body>
    <div class="top-background">
        <div class="container">
            <div class="navbar">
                <a href="index.php" style="text-decoration: none; display: flex; align-items: center; gap: 12px;">
                    <div class="logo-area">
                        <img src="..//images/logo.png" width='50' height='50' viewBox='0 0 50 50'%3E%3Ccircle cx='25' cy='25' r='22' fill='%232ecc71'/%3E%3Ctext x='25' y='35' text-anchor='middle' font-size='28' fill='white' font-weight='bold'%3EWT%3C/text%3E%3C/svg%3E"
                            alt="WorkTap" class="custom-logo-img">
                        <div class="logo">Work<span>Tap</span></div>
                    </div>
                </a>
                <div class="nav-links">
                    <a href="catalog.php">Искать услуги</a>
                    <a href="#">Стать исполнителем</a>
                    <div id="welcome">
                        <a href="profile.php" class="redirect-profile"><?php echo $_SESSION['session_username'];?></a>
                        <a href="logout.php" class="logout">Выйти</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="breadcrumbs">
                <a href="index.php">Главная</a> / <a href="catalog.php">Каталог</a> / <span>Личный кабинет</span>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="profile-layout">
            <div class="profile-sidebar">
                <div class="avatar">ПИ</div>
                <div class="profile-name">Павел Игнатов</div>
                <div class="profile-role">Дизайнер</div>
                <div class="stat-item"><span class="stat-label">Выполнено работ</span><span
                        class="stat-value">142</span></div>
                <div class="stat-item"><span class="stat-label">Рейтинг</span><span class="stat-value">4.98 ★</span>
                </div>
                <div class="stat-item"><span class="stat-label">На сайте</span><span class="stat-value">4 года</span>
                </div>
                <button class="contact-btn" id="contactBtn">Написать сообщение</button>
            </div>

            <div class="profile-main">
                <div class="about-card">
                    <div class="section-title">О себе</div>
                    <div class="about-text">
                        Занимаюсь дизайном больше 8 лет. Перебрал кучу направлений: от визиток и буклетов до сайтов и
                        мобильных приложений. Работал в типографиях, рекламных агентствах и на фрилансе с сотнями
                        клиентов. Сейчас в основном делаю фирменные стили и сайты под ключ.
                    </div>
                    <div class="skills">
                        <span class="skill-tag">Figma</span>
                        <span class="skill-tag">Adobe Photoshop</span>
                        <span class="skill-tag">Adobe Illustrator</span>
                        <span class="skill-tag">Corel Draw</span>
                        <span class="skill-tag">Adobe After Effects</span>
                        <span class="skill-tag">HTML/CSS</span>
                    </div>
                    <div class="detail-link" id="toggleDetailsBtn">
                        <span>Скрыть подробную информацию</span> <i class="fas fa-chevron-up" id="toggleIcon"></i>
                    </div>
                    <div class="detailed-info" id="detailedInfo">
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">Страна</div>
                                <div class="info-value">Россия, Барнаул</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">На сайте</div>
                                <div class="info-value">4 года</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Образование</div>
                                <div class="info-value">АлтГУ, Бакалавр / Магистратура</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Знание языков</div>
                                <div class="info-value">Русский, Английский</div>
                            </div>
                        </div>
                        <div class="certificate-list">
                            <div class="cert-item">📜 Сертификат 1, 2023 год</div>
                            <div class="cert-item">📜 Сертификат 2, 2025 год</div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="section-title">Мои ворки</div>
                    <div class="works-grid">
                        <div class="work-card">
                            <img src="https://placehold.co/400x240/eef2f6/2c3e50?text=Лендинг+для+студии"
                                class="work-img" alt="ворк">
                            <div class="work-info">
                                <div class="work-title">Лендинг для студии красоты</div>
                                <div class="work-price">15 000 ₽</div>
                            </div>
                        </div>
                        <div class="work-card">
                            <img src="https://placehold.co/400x240/eef2f6/2c3e50?text=Интернет-магазин+косметики"
                                class="work-img" alt="ворк">
                            <div class="work-info">
                                <div class="work-title">Интернет-магазин косметики</div>
                                <div class="work-price">45 000 ₽</div>
                            </div>
                        </div>
                        <div class="work-card">
                            <img src="https://placehold.co/400x240/eef2f6/2c3e50?text=Фирменный+стиль+бренда"
                                class="work-img" alt="ворк">
                            <div class="work-info">
                                <div class="work-title">Фирменный стиль бренда</div>
                                <div class="work-price">30 000 ₽</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="reviews-header">
                        <div class="section-title">Отзывы</div>
                        <div class="review-tabs">
                            <button class="review-tab active" data-type="positive">Положительные (65)</button>
                            <button class="review-tab" data-type="negative">Отрицательные (10)</button>
                        </div>
                    </div>
                    <div class="reviews-list" id="reviewsList"></div>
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
            <div class="copyright">© 2025 WorkTap — маркетплейс фриланс-услуг. Все сделки защищены.</div>
        </div>
    </footer>

    <div id="loginModal" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-close">&times;</div>
            <div class="modal-title">Добро пожаловать!</div>
            <div class="modal-sub">Войдите в свой аккаунт</div>
            <div class="input-group"><label>E-mail</label><input type="email" placeholder="E-mail" id="loginEmail">
            </div>
            <div class="input-group"><label>Пароль</label><input type="password" placeholder="Пароль"
                    id="loginPassword"></div>
            <div class="checkbox-row">
                <label><input type="checkbox"> Запомнить меня</label>
                <a href="#" class="forgot-link">Забыли пароль?</a>
            </div>
            <a href="profile.html" class="modal-btn">Войти</a>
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
            <div class="two-cols">
                <div class="input-group"><label>Ваше имя</label><input type="text" placeholder="Имя" id="regName"></div>
                <div class="input-group"><label>Ваша фамилия</label><input type="text" placeholder="Фамилия"
                        id="regSurname"></div>
            </div>
            <div class="input-group"><label>E-mail</label><input type="email" placeholder="E-mail" id="regEmail"></div>
            <div class="input-group"><label>Телефон номер</label><input type="tel" placeholder="Телефон" id="regPhone">
            </div>
            <div class="input-group"><label>Пароль</label><input type="password" placeholder="Пароль" id="regPassword">
            </div>
            <div class="input-group"><label>Повтарите пароль</label><input type="password" placeholder="Пароль"
                    id="regPasswordConfirm"></div>
            <div class="role-switch">
                <div class="role-option active" data-role="executor">Я исполнитель</div>
                <div class="role-option" data-role="customer">Я заказчик</div>
            </div>
            <a href="profile.html" class="modal-btn">Зарегистрироваться</a>
            <div class="register-note">У Вас есть аккаунт? <a href="#" id="switchToLoginFromRegister"
                    class="switch-link">Войдите</a></div>
        </div>
    </div>
</body>

</html>