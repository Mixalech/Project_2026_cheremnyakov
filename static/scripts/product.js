let selectedOptions = [];
const basePrice = 25000;

function updateTotalAndRender() {
    let total = basePrice;
    selectedOptions.forEach(opt => { total += opt.price; });
    document.getElementById('totalPriceDisplay').innerText = total.toLocaleString() + ' ₽';
    const optionsContainer = document.getElementById('optionsList');
    if (selectedOptions.length === 0) {
        optionsContainer.innerHTML = '<div style="color:#6c7e94; font-size:14px; margin-bottom:12px;">Нет дополнительных опций</div>';
    } else {
        optionsContainer.innerHTML = selectedOptions.map(opt => `
                <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:14px;">
                    <span>➕ ${opt.name}</span>
                    <span>+ ${opt.price.toLocaleString()} ₽</span>
                </div>
            `).join('');
    }
    document.querySelectorAll('.add-btn').forEach(btn => {
        const name = btn.getAttribute('data-option');
        const already = selectedOptions.some(opt => opt.name === name);
        if (already) {
            btn.innerText = '✓ Добавлено';
            btn.style.background = '#eef2fa';
            btn.style.borderColor = '#cbdde9';
            btn.style.color = '#2ecc71';
            btn.disabled = true;
        } else {
            btn.innerText = 'Добавить';
            btn.style.background = 'transparent';
            btn.style.borderColor = '#2ecc71';
            btn.style.color = '#2ecc71';
            btn.disabled = false;
        }
    });
}

function addOption(name, price) {
    if (!selectedOptions.some(opt => opt.name === name)) {
        selectedOptions.push({ name, price });
        updateTotalAndRender();
    }
}

document.querySelectorAll('.add-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        const name = btn.getAttribute('data-option');
        const price = parseInt(btn.getAttribute('data-price'));
        addOption(name, price);
    });
});

function addToCartMessage() {
    let total = basePrice + selectedOptions.reduce((sum, opt) => sum + opt.price, 0);
    let optionsText = selectedOptions.length ? `\n➕ Допы: ${selectedOptions.map(o => o.name).join(', ')}` : '';
    alert(`✅ Заказ добавлен в корзину!\n\n📦 Эконом пакет: 25 000 ₽${optionsText}\n💰 Итого: ${total.toLocaleString()} ₽\n\nИсполнитель: Алексей Кравцов\nВы можете продолжить покупки или перейти к оформлению.`);
}
document.getElementById('addToOrderBtn')?.addEventListener('click', addToCartMessage);
document.getElementById('fullAddToOrderBtn')?.addEventListener('click', addToCartMessage);

function buyNow() {
    let total = basePrice + selectedOptions.reduce((sum, opt) => sum + opt.price, 0);
    alert(`💳 Переход к оплате\nСумма: ${total.toLocaleString()} ₽\nИсполнитель: Алексей Кравцов\nСпособ оплаты: карта, СБП, баланс WorkTap.\nСпасибо за заказ!`);
}
document.getElementById('buyMainBtn')?.addEventListener('click', buyNow);
document.getElementById('checkoutBtn')?.addEventListener('click', buyNow);

const faqItems = document.querySelectorAll('.faq-item');
faqItems.forEach(item => {
    const questionDiv = item.querySelector('.faq-question');
    const answerDiv = item.querySelector('.faq-answer');
    questionDiv.addEventListener('click', () => {
        const isOpen = answerDiv.classList.contains('show');
        document.querySelectorAll('.faq-answer').forEach(a => a.classList.remove('show'));
        if (!isOpen) answerDiv.classList.add('show');
    });
});
if (faqItems.length) faqItems[0].querySelector('.faq-answer').classList.add('show');

updateTotalAndRender();