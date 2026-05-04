<?php
require_once 'connect.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? 'all';
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1)
    $page = 1;

$itemsPerPage = 15;
$offset = ($page - 1) * $itemsPerPage;

$whereSQL = '';
$params = [];
$types = '';

if ($category !== 'all') {
    $whereSQL = "WHERE category = ?";
    $params[] = $category;
    $types .= 's';
}

if ($search !== '') {
    $whereSQL .= ($whereSQL === '') ? 'WHERE' : ' AND';
    $whereSQL .= " (title LIKE ? OR description LIKE ?)";

    $searchParam = '%' . $search . '%';
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= 'ss';
}

$countQuery = "SELECT COUNT(*) AS total FROM catalog $whereSQL";
$stmt = mysqli_prepare($db, $countQuery);
if ($types) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$countResult = mysqli_stmt_get_result($stmt);
$totalItems = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalItems / $itemsPerPage);

if ($page > $totalPages && $totalPages > 0) {
    $page = $totalPages;
    $offset = ($page - 1) * $itemsPerPage;
}

$dataQuery = "SELECT id, image_url, title, description, price, worker, count, category 
              FROM catalog 
              $whereSQL 
              ORDER BY id DESC 
              LIMIT ? OFFSET ?";

$stmt = mysqli_prepare($db, $dataQuery);
if ($types) {
    $allTypes = $types . 'ii';
    $allParams = array_merge($params, [$itemsPerPage, $offset]);
    mysqli_stmt_bind_param($stmt, $allTypes, ...$allParams);
} else {
    mysqli_stmt_bind_param($stmt, 'ii', $itemsPerPage, $offset);
}
mysqli_stmt_execute($stmt);
$works = mysqli_stmt_get_result($stmt);
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Каталог — WorkTap | Фриланс-услуги</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../styles/catalog.css">
    <script src="../scripts/modal.js" defer></script>

</head>

<body>

    <div class="top-background">
        <div class="container">
            <div class="navbar">
                <a href="index.php" style="text-decoration: none; display: flex; align-items: center; gap: 12px;">
                    <div class="logo-area">
                        <img src="../images/logo.png" width='50' height='50' viewBox='0 0 50 50' %3E%3Ccircle cx='25'
                            cy='25' r='22' fill='%232ecc71' /%3E%3Ctext x='25' y='35' text-anchor='middle'
                            font-size='28' fill='white' font-weight='bold' %3EWT%3C/text%3E%3C/svg%3E"
                            alt="Логотип WorkTap" class="custom-logo-img" style="height: 44px; width: auto;">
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

            <div class="catalog-hero">
                <h1 class="catalog-title">Какую работу ищете?</h1>
                <form method="get" action="catalog.php" class="search-wrapper">
                    <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
                    <input type="text" name="search" class="search-input"
                        placeholder="Например: дизайн сайта, копирайтинг, SMM..."
                        value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="search-btn">Найти</button>
                </form>
            </div>

            <div class="categories-row" id="categoriesList">
                <?php
                $categoriesList = [
                    'all' => 'Все категории',
                    'design' => 'Дизайн',
                    'dev' => 'Разработка',
                    'audio' => 'Аудио, видео монтаж',
                    'text' => 'Тексты и переводы',
                    'seo' => 'SEO и оптимизация',
                    'smm' => 'Соцсети и реклама',
                    'business' => 'Бизнес и жизнь'
                ];

                foreach ($categoriesList as $catValue => $catName):
                    $activeClass = ($category === $catValue) ? 'active' : '';
                    $queryParams = ['category' => $catValue];
                    if ($search !== '') {
                        $queryParams['search'] = $search;
                    }
                    $link = "catalog.php?" . http_build_query($queryParams);
                    ?>
                    <a href="<?= $link ?>" class="cat-pill <?= $activeClass ?>">
                        <?= htmlspecialchars($catName) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="catalog-grid" id="catalogGrid">
            <?php
            while ($row = mysqli_fetch_assoc($works)) {
                ?>
                <a href="product.php?id=<?= $row['id'] ?>" class="product-card-link">
                    <div class="work-card" data-id="<?php echo htmlspecialchars($row['id'] ?? ''); ?>">
                        <img class="card-img" onerror="this.src='https://placehold.co/400x240/eef2f6/999'"
                            src="../images/<?php echo htmlspecialchars($row['image_url'] ?? ''); ?>"
                            alt="<?php echo htmlspecialchars($row['title'] ?? ''); ?>">
                        <div class="card-content">
                            <div class="work-title"><?php echo htmlspecialchars($row['title'] ?? ''); ?></div>
                            <div class="work-desc"><?php echo htmlspecialchars($row['description'] ?? ''); ?></div>
                            <div class="work-price"><?php echo htmlspecialchars($row['price'] ?? ''); ?>₽</div>
                            <div class="executor-info">
                                <span class="executor-name"><?php echo htmlspecialchars($row['worker'] ?? ''); ?></span>
                                <span class="completed-count">✅ <?php echo htmlspecialchars($row['count'] ?? ''); ?>
                                    работ</span>
                            </div>
                        </div>
                    </div>
                </a>
                <?php
            }
            ?>
        </div>
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++):
                    $activeClass = ($i === $page) ? 'active-page' : '';
                    $pageLink = "catalog.php?" . http_build_query([
                        'category' => $category,
                        'search' => $search,
                        'page' => $i
                    ]);
                    ?>
                    <a href="<?= $pageLink ?>" class="page-link <?= $activeClass ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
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
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-telegram-plane"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-vk"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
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