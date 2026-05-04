const titlesList = [
    "Написание SEO-статей для блога",
    "Продвижение Instagram + таргет", "Монтаж видео для YouTube", "Аудит и SEO оптимизация сайта",
    "Создание лендинга (Tilda/Webflow)", "Бизнес-план и финансовая модель", "Верстка email-писем",
    "Перевод документов (англ, нем)", "Разработка чат-бота для Telegram", "Дизайн презентации в PowerPoint",
    "Настройка рекламы ВК (таргет)", "Озвучка и звукорежиссура", "Создание интернет-магазина на Shopify",
    "Копирайтинг для соцсетей", "Разработка мобильного приложения", "3D-моделирование и визуализация",
    "Настройка контекстной рекламы", "Сборка ПК и настройка софта", "Юридические консультации",
    "Бухгалтерское сопровождение", "Создание анимационного ролика", "Дизайн упаковки продукта"
];

const descList = [
    "Копирайтинг, LSI-оптимизация. Быстро, качественно, с уникальным текстом. Под ключ.",
    "Настрою рекламу, сделаю креативы, приведу целевых подписчиков. Отчетность.",
    "Профессиональный монтаж, эффекты, звук, титры. Длительность до 20 мин.",
    "Технический аудит, сбор семантики, внутренняя оптимизация, рост позиций.",
    "Продающий лендинг под ключ, анимация, форма захвата, аналитика. Конверсия.",
    "Помогу с расчетами, стратегией, инвестиционной презентацией. Опыт 7 лет.",
    "Адаптивные шаблоны для рассылок, совместимость с почтовиками. Pixel perfect.",
    "Письменный перевод любой сложности, нотариальное заверение. Более 10 языков.",
    "Автоматизация продаж, уведомления, интеграции с CRM. Под ключ.",
    "Корпоративные шаблоны, инфографика, анимация. Стильный дизайн.",
    "Настройка и ведение рекламных кабинетов, понижение цены клика.",
    "Чистка звука, запись голоса, подложки для видео/подкастов.",
    "Профессиональная разработка магазина на Shopify с оплатой и доставкой.",
    "Посты, статьи, слоганы для Instagram, VK, Telegram. Быстро и с душой.",
    "iOS/Android приложение под ключ. Опыт 30+ проектов.",
    "3D-модели любой сложности, визуализация интерьеров, товаров.",
    "Настройка рекламных кампаний в Яндекс.Директ и Google Ads. Экономия бюджета.",
    "Сборка компьютера под задачи, установка ПО, настройка.",
    "Консультации по договорам, налогам, регистрации ООО/ИП.",
    "Ведение бухгалтерии, сдача отчетности, консультации.",
    "Создание 2D/3D анимации для рекламы, презентаций, соцсетей.",
    "Дизайн упаковки, этикетки, коробки для товаров."
];

const executorsList = [
    "Елена Морозова", "Иван Петров", "Мария Васильева",
    "Алексей Соколов", "Ольга Новикова", "Павел Зайцев", "Татьяна Власова", "Сергей Орлов",
    "Кристина Волкова", "Артем Белов", "Юлия Коваль", "Максим Тарасов", "Наталья Громова"
];

function getRandomPrice() { return Math.floor(Math.random() * 80000) + 5000; }
function getRandomCompleted() { return Math.floor(Math.random() * 250) + 15; }

const categoryMapping = [
    "text", "smm", "audio", "seo", "design", "business", "dev",
    "text", "dev", "design", "smm", "audio", "dev", "text", "dev", "design",
    "seo", "dev", "business", "business", "audio", "design"
];

const allWorks = [];
for (let i = 0; i < 46; i++) {
    const idx = i % titlesList.length;
    const category = categoryMapping[idx % categoryMapping.length];

    allWorks.push({
        id: i + 1,
        title: titlesList[idx] + (i > 30 ? ` (пакет ${i})` : ""),
        desc: descList[idx],
        price: getRandomPrice(),
        executor: executorsList[i % executorsList.length],
        completed: getRandomCompleted(),
        img: getRandomImage(),
        category: category,
        hot: Math.random() > 0.7
    });
}

const catalogGrid = document.getElementById('catalogGrid');
const paginationDiv = document.getElementById('paginationControls');
const categoriesPills = document.querySelectorAll('.cat-pill');
const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchButton');

let currentCategory = 'all';
let currentPage = 1;
const itemsPerPage = 15;
let currentSearchQuery = '';

function getFilteredWorks() {
    let filtered = [...allWorks];
    if (currentCategory !== 'all') {
        filtered = filtered.filter(work => work.category === currentCategory);
    }
    if (currentSearchQuery.trim() !== '') {
        const query = currentSearchQuery.trim().toLowerCase();
        filtered = filtered.filter(work =>
            work.title.toLowerCase().includes(query) ||
            work.desc.toLowerCase().includes(query)
        );
    }
    return filtered;
}

function renderCatalog() {
    const filtered = getFilteredWorks();
    const totalPages = Math.ceil(filtered.length / itemsPerPage);

    if (currentPage > totalPages && totalPages > 0) {
        currentPage = totalPages;
    } else if (currentPage < 1) {
        currentPage = 1;
    }

    const start = (currentPage - 1) * itemsPerPage;
    const paginatedWorks = filtered.slice(start, start + itemsPerPage);

    if (paginatedWorks.length === 0) {
        catalogGrid.innerHTML = `<div style="grid-column:1/-1; text-align:center; padding:60px 20px; background:#F9FAFE; border-radius:48px;">
                <i class="fas fa-search" style="font-size:48px; color:#cbd5e1;"></i>
                <h3 style="margin-top:20px;">Ничего не найдено</h3>
                <p>Попробуйте изменить категорию или поисковый запрос</p>
            </div>`;
    } else {
        catalogGrid.innerHTML = paginatedWorks.map(work => `
            <a href="product.html" class="product-card-link">
                <div class="work-card" data-id="${work.id}">
                    <img src="${work.img}" alt="${escapeHtml(work.title)}" class="card-img" onerror="this.src='https://placehold.co/400x240/eef2f6/999'">
                    <div class="card-content">
                        ${work.hot ? '<span class="badge-hot">🔥 Актуально</span>' : ''}
                        <div class="work-title">${escapeHtml(work.title)}</div>
                        <div class="work-desc">${escapeHtml(work.desc)}</div>
                        <div class="work-price">${work.price.toLocaleString()} ₽</div>
                        <div class="executor-info">
                            <span class="executor-name">${escapeHtml(work.executor)}</span>
                            <span class="completed-count">✅ ${work.completed} работ</span>
                        </div>
                    </div>
                </div>
            </a>
            `).join('');
    }

    renderPagination(totalPages);
}

function renderPagination(totalPages) {
    if (totalPages <= 1) {
        paginationDiv.innerHTML = '';
        return;
    }

    let pagesHtml = '';
    for (let i = 1; i <= totalPages; i++) {
        pagesHtml += `<div class="page-link ${i === currentPage ? 'active-page' : ''}" data-page="${i}">${i}</div>`;
    }
    paginationDiv.innerHTML = pagesHtml;

    document.querySelectorAll('.page-link').forEach(el => {
        el.addEventListener('click', (e) => {
            const page = parseInt(el.getAttribute('data-page'));
            if (!isNaN(page) && page !== currentPage) {
                currentPage = page;
                renderCatalog();
                window.scrollTo({ top: 400, behavior: 'smooth' });
            }
        });
    });
}

function setActiveCategory(categoryValue) {
    categoriesPills.forEach(pill => {
        const pillCat = pill.getAttribute('data-category');
        if (pillCat === categoryValue) {
            pill.classList.add('active');
        } else {
            pill.classList.remove('active');
        }
    });
    currentCategory = categoryValue;
    currentPage = 1;
    renderCatalog();
}

function performSearch() {
    currentSearchQuery = searchInput.value;
    currentPage = 1;
    renderCatalog();
}

function escapeHtml(str) {
    return str.replace(/[&<>]/g, function (m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

categoriesPills.forEach(pill => {
    pill.addEventListener('click', () => {
        const cat = pill.getAttribute('data-category');
        setActiveCategory(cat);
    });
});

searchBtn.addEventListener('click', performSearch);
searchInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') performSearch();
});

setActiveCategory('all');