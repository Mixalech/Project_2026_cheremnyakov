const mainCats = document.querySelectorAll('#mainCategoryGrid .cat-item');
const subGrid = document.getElementById('subCategoryGrid');
function setActiveCategory(active) {
    mainCats.forEach(c => c.classList.remove('active'));
    active.classList.add('active');
    const selected = active.innerText;
    if (selected === 'Дизайн') {
        subGrid.innerHTML = `<div class="cat-item">Дизайн сайтов</div><div class="cat-item">Дизайн логотипа</div><div class="cat-item">Дизайн визиток</div><div class="cat-item">Арт и иллюстрации</div><div class="cat-item">Флаера и брошюры</div><div class="cat-item">Баннеры и стенды</div><div class="cat-item">Дизайн презентации</div>`;
    } else if (selected === 'Разработка') {
        subGrid.innerHTML = `<div class="cat-item">Веб-разработка</div><div class="cat-item">Мобильные приложения</div><div class="cat-item">Backend</div><div class="cat-item">Frontend</div><div class="cat-item">Техподдержка</div>`;
    } else {
        subGrid.innerHTML = `<div class="cat-item">Популярные услуги</div><div class="cat-item">Спецпредложения</div><div class="cat-item">Топ фрилансеры</div>`;
    }
}
mainCats.forEach(cat => { cat.addEventListener('click', () => setActiveCategory(cat)); });

document.querySelectorAll('.btn-view').forEach(btn => btn.addEventListener('click', () => alert('🔍 Детали ворка (демо)')));
document.querySelectorAll('.btn-message').forEach(btn => btn.addEventListener('click', () => alert('💬 Чат с исполнителем')));
document.getElementById('allSubcategoriesLink')?.addEventListener('click', () => alert('Все подкатегории'));
document.getElementById('seeAllWorksLink')?.addEventListener('click', () => alert('Все ворки'));
document.getElementById('startNowBtn')?.addEventListener('click', () => alert('Начать работу с WorkTap'));