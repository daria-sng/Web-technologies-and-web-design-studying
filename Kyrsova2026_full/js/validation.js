// Валідація форм на стороні клієнта: вхід (validate), реєстрація (validate2), заява на співпрацю (validate3). Помилки показуються під полями, форма з помилками не надсилається. Ті самі правила повторно перевіряються на сервері (PHP)

// Шаблони для перевірки пошти, пароля, імені та телефону
let emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/;
let passwordRegex = /^[a-zA-Z0-9]+$/;
let nameRegex = /^[a-zA-Zа-яА-Я0-9'`єіїЄІЇ]+$/;
let phoneRegex = /^\+380\d{9}$/;

// Значення поля форми без пробілів на краях
function getValue(formName, fieldName){
    return document.forms[formName].elements[fieldName].value.trim();
}

// Прибирає повідомлення про помилки попередньої перевірки (зокрема, від сервера)
function clean(formName){
    let form = document.forms[formName];
    let errors = form.getElementsByClassName("error");

    while(errors.length > 0){
        errors[0].remove();
    }
}

// Показує повідомлення про помилку під полем
function showError(formName, fieldName, text){
    let field = document.forms[formName].elements[fieldName];
    let span = document.createElement("span");

    span.className = "error";
    span.textContent = text;
    field.closest("td").appendChild(span);
}

// Якщо є помилки - курсор у перше поле з помилкою; повертає результат перевірки
function finish(formName, flag){
    if(!flag){
        let firstError = document.forms[formName].getElementsByClassName("error")[0];
        firstError.closest("td").querySelector("input, select, textarea").focus();
    }
    return flag;
}

// Форма входу: пошта та пароль
function validate(){
    clean("login");
    let flag = true;

    let email = getValue("login", "email");
    let password = getValue("login", "password");

    if(email == ""){
        showError("login", "email", "*Введіть пошту");
        flag = false;
    }
    else if(!emailRegex.test(email)){
        showError("login", "email", "*Email введено некоректно");
        flag = false;
    }

    if(password == ""){
        showError("login", "password", "*Введіть пароль");
        flag = false;
    }

    return finish("login", flag);
}

// Форма реєстрації: ім'я, пошта, пароль, повтор пароля, згода з правилами
function validate2(){
    clean("registr");
    let flag = true;

    let name = getValue("registr", "name");
    let email = getValue("registr", "email");
    let password = getValue("registr", "password");
    let password2 = getValue("registr", "password2");
    let agree = document.forms["registr"].elements["agree"].checked;

    if(name.length < 2 || name.length > 20 || !nameRegex.test(name)){
        showError("registr", "name", "*Ім'я має містити від 2 до 20 символів. Дозволено вводити літери та числа");
        flag = false;
    }

    if(email == ""){
        showError("registr", "email", "*Введіть пошту");
        flag = false;
    }
    else if(!emailRegex.test(email)){
        showError("registr", "email", "*Email введено некоректно");
        flag = false;
    }

    if(password.length < 8 || !passwordRegex.test(password)){
        showError("registr", "password", "*Пароль має містити щонайменше 8 символів. Дозволено вводити літери та числа");
        flag = false;
    }

    if(password2 == "" || password2 != password){
        showError("registr", "password2", "*Паролі не збігаються");
        flag = false;
    }

    if(!agree){
        showError("registr", "agree", "*Потрібно погодитися з правилами магазину");
        flag = false;
    }

    return finish("registr", flag);
}

// Форма «Заява на співпрацю»: компанія, контактна особа, пошта, телефон, тип співпраці, повідомлення
function validate3(){
    clean("partner");
    let flag = true;

    let company = getValue("partner", "company");
    let name = getValue("partner", "name");
    let email = getValue("partner", "email");
    let phone = getValue("partner", "phone");
    let type = getValue("partner", "type");
    let message = getValue("partner", "message");

    if(company.length < 2 || company.length > 30){
        showError("partner", "company", "*Введіть назву компанії (від 2 до 30 символів)");
        flag = false;
    }

    if(name.length < 2 || name.length > 30 || !nameRegex.test(name)){
        showError("partner", "name", "*Введіть коректне ім'я контактної особи (від 2 до 30 літер, без пробілів)");
        flag = false;
    }

    if(email == ""){
        showError("partner", "email", "*Введіть пошту");
        flag = false;
    }
    else if(!emailRegex.test(email) || email.length > 255){
        showError("partner", "email", "*Email введено некоректно");
        flag = false;
    }

    if(!phoneRegex.test(phone)){
        showError("partner", "phone", "*Введіть номер телефону у форматі +380XXXXXXXXX");
        flag = false;
    }

    if(type == ""){
        showError("partner", "type", "*Оберіть тип співпраці");
        flag = false;
    }

    if(message.length > 1000){
        showError("partner", "message", "*Повідомлення не може бути довшим за 1000 символів");
        flag = false;
    }

    return finish("partner", flag);
}

// Перевірка перед надсиланням форми, форма з помилками не надсилається
document.addEventListener("submit", function(event){
    let formName = event.target.getAttribute("name");
    let valid = true;

    if(formName == "login"){
        valid = validate();
    }
    else if(formName == "registr"){
        valid = validate2();
    }
    else if(formName == "partner"){
        valid = validate3();
    }

    if(!valid){
        event.preventDefault();
        event.stopPropagation();
    }
}, true);