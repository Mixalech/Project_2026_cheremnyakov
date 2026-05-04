const positiveReviews = [
    { author: "Екатерина С.", rating: 5, text: "Очень доволен сотрудничеством! Сайт получился именно таким, каким я его представлял, — стильным, современным и, что самое важное, удобным для пользователей. Специалист учел все пожелания, предложил несколько интересных решений по структуре. Работа выполнена в срок, на связи были постоянно. Всем рекомендую!" },
    { author: "Дмитрий К.", rating: 5, text: "Отличный дизайнер! Сделал лендинг за 4 дня, все правки внес моментально. Очень доволен результатом, буду обращаться еще." },
    { author: "Анна М.", rating: 5, text: "Профессионал своего дела. Создал фирменный стиль с нуля, логотип и айдентику. Клиент остался в восторге. Спасибо!" },
    { author: "Игорь В.", rating: 5, text: "Работали над интернет-магазином. Павел предложил крутой UX, конверсия выросла. Рекомендую как эксперта." }
];
const negativeReviews = [
    { author: "Олег Н.", rating: 2, text: "Немного затянули сроки, но в итоге всё сделали. Дизайн хороший, но общение могло быть лучше." },
    { author: "Марина П.", rating: 3, text: "В целом нормально, но несколько правок пришлось переделывать. Результат приемлемый." }
];

let currentReviewType = 'positive';

function renderReviews() {
    const reviews = currentReviewType === 'positive' ? positiveReviews : negativeReviews;
    const container = document.getElementById('reviewsList');
    if (!container) return;
    container.innerHTML = reviews.map(rev => `
            <div class="review-card">
                <div class="review-header">
                    <span class="review-author">${escapeHtml(rev.author)}</span>
                    <span class="review-rating">${'★'.repeat(rev.rating)}${'☆'.repeat(5 - rev.rating)}</span>
                </div>
                <div class="review-text">${escapeHtml(rev.text)}</div>
            </div>
        `).join('');
}

function escapeHtml(str) {
    return str.replace(/[&<>]/g, function (m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

const positiveTab = document.querySelector('.review-tab[data-type="positive"]');
const negativeTab = document.querySelector('.review-tab[data-type="negative"]');
if (positiveTab && negativeTab) {
    positiveTab.addEventListener('click', () => {
        positiveTab.classList.add('active');
        negativeTab.classList.remove('active');
        currentReviewType = 'positive';
        renderReviews();
    });
    negativeTab.addEventListener('click', () => {
        negativeTab.classList.add('active');
        positiveTab.classList.remove('active');
        currentReviewType = 'negative';
        renderReviews();
    });
}

const toggleBtn = document.getElementById('toggleDetailsBtn');
const detailedDiv = document.getElementById('detailedInfo');
const toggleIcon = document.getElementById('toggleIcon');
if (toggleBtn && detailedDiv) {
    let detailsVisible = true;
    toggleBtn.addEventListener('click', () => {
        if (detailsVisible) {
            detailedDiv.classList.remove('show');
            toggleBtn.querySelector('span').innerText = 'Показать подробную информацию';
            toggleIcon.classList.remove('fa-chevron-up');
            toggleIcon.classList.add('fa-chevron-down');
        } else {
            detailedDiv.classList.add('show');
            toggleBtn.querySelector('span').innerText = 'Скрыть подробную информацию';
            toggleIcon.classList.remove('fa-chevron-down');
            toggleIcon.classList.add('fa-chevron-up');
        }
        detailsVisible = !detailsVisible;
    });
    detailedDiv.classList.add('show');
}

const contactBtn = document.getElementById('contactBtn');
if (contactBtn) {
    contactBtn.addEventListener('click', () => {
        alert('💬 Чат с Павлом Игнатовым откроется в личном кабинете. (Демо-режим)');
    });
}

document.querySelectorAll('.work-card').forEach(card => {
    card.addEventListener('click', () => {
        alert('🔍 Страница заказа будет доступна в следующей версии.');
    });
});

renderReviews();