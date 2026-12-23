// Поведінка форм (сторінки сайту та адмін-панелі)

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
