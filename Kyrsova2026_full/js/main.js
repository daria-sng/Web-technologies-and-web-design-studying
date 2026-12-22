// Поведінка форм і кошика (сторінки сайту та адмін-панелі)

// Підтвердження небезпечних дій (атрибут data-confirm) і захист від повторного надсилання форми при подвійному натисканні
document.addEventListener('submit', function (event) {
    const form = event.target;
    const message = form.dataset.confirm;
    if (message && !confirm(message)) {
        event.preventDefault();
        return;
    }
    if (form.method === 'post') {
        if (form.dataset.sent) {
            event.preventDefault();
            return;
        }
        form.dataset.sent = '1';
    }
});

// Після повернення на сторінку кнопкою «Назад» форми знову працюють
window.addEventListener('pageshow', function () {
    const sentForms = document.querySelectorAll('form[data-sent]');
    for (let i = 0; i < sentForms.length; i += 1) {
        delete sentForms[i].dataset.sent;
    }
});

// Відкриття / закриття панелі кошика
const panelElem = document.getElementById('basketPanel');
const basketLb = document.getElementById('basketLabel');

if (basketLb) {
    basketLb.onclick = function () {
        panelElem.hidden = !panelElem.hidden;
    };
}

// Зміна кількості товару в кошику: форма надсилається одразу після зміни значення
const amountInputs = document.querySelectorAll("#productsAdd input[type='number']");
for (let i = 0; i < amountInputs.length; i += 1) {
    amountInputs[i].onchange = function () {
        if (!this.form.dataset.sent) {
            this.form.dataset.sent = '1';
            this.form.submit();
        }
    };
}