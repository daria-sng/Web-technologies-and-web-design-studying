let emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/;
let passwordRegex = /^[a-zA-Z0-9]+$/;
let nameRegex = /^[a-zA-Zа-яА-Я0-9'`єіїЄІЇ]+$/;

function clean(formName){
    let form = document.forms[formName];
    let errors = form.getElementsByClassName("error");

    for(let i = 0; i < errors.length; i+=1){
        errors[i].innerHTML = "";
    }
    form.getElementsByClassName("result")[0].innerHTML = "";
}

function validate(){
    clean("login");
    let flag = true;

    let email = document.forms["login"]["email"].value;
    let password = document.forms["login"]["password"].value;

    if(email == ""){
        document.getElementById("loginEmailErr").innerHTML = "*Введіть пошту";
        flag = false;
    }
    else if(!emailRegex.test(email)){
        document.getElementById("loginEmailErr").innerHTML = "*Email введено некоректно";
        flag = false;
    }

    if(password == ""){
        document.getElementById("loginPasswErr").innerHTML = "*Введіть пароль";
        flag = false;
    }
    else if(password.length < 8 || !passwordRegex.test(password)){
        document.getElementById("loginPasswErr").innerHTML = "*Пароль має містити щонайменше 8 символів<br>Дозволено вводити літери та числа";
        flag = false;
    }

    if(flag){
        alert("Вхід виконано успішно, Вітаємо!");
        window.location.href = "catalog.html";
    }

    return false;
}

function validate2(){
    clean("registr");
    let flag = true;

    let name = document.forms["registr"]["name"].value.trim();
    let email = document.forms["registr"]["email"].value;
    let password = document.forms["registr"]["password"].value;
    let password2 = document.forms["registr"]["password2"].value;
    let agree = document.forms["registr"]["agree"].checked;

    if(name.length<2 || !nameRegex.test(name)){
        document.getElementById("registrNameErr").innerHTML = "*Ім'я має містити щонайменше 2 символи<br>Дозволено вводити літери та числа";
        flag = false;
    }

    if(email == ""){
        document.getElementById("registrEmailErr").innerHTML = "*Введіть пошту";
        flag = false;
    }
     else if(!emailRegex.test(email)){
        document.getElementById("registrEmailErr").innerHTML = "*Email введено некоректно";
        flag = false;
    }

    if(password.length < 8 || !passwordRegex.test(password)){
        document.getElementById("registrPasswErr").innerHTML = "*Пароль має містити щонайменше 8 символів<br>Дозволено вводити літери та числа";
        flag = false;
    }

    if(password2 != password || password2 == ""){
        document.getElementById("registrPasswErr2").innerHTML = "*Паролі не збігаються";
        flag = false;
    }

    if(!agree){
        document.getElementById("registrAgreeErr").innerHTML = "*Потрібно погодитися з правилами магазину";
        flag = false;
    }

    if(flag){
        alert("Дякуємо! Реєстрацію успішно завершено!");
        window.location.href = "catalog.html";
    }
    return false;
}

function validate3(){
    clean("partner");
    let flag = true;

    let company = document.forms["partner"]["company"].value;
    let name = document.forms["partner"]["name"].value;
    let email = document.forms["partner"]["email"].value;
    let phone = document.forms["partner"]["phone"].value;
    let type = document.forms["partner"]["type"].value;

    if(company.length < 2){
        document.getElementById("companyErr").innerHTML = "*Введіть назву компанії";
        flag = false;
    }

    if(name.length < 2 || !nameRegex.test(name)){
        document.getElementById("partnNameErr").innerHTML = "*Введіть коректне ім'я контактної особи";
        flag = false;
    }
    
    if(email == ""){
        document.getElementById("partnEmailErr").innerHTML = "*Введіть пошту";
        flag = false;
    }
     else if(!emailRegex.test(email)){
        document.getElementById("partnEmailErr").innerHTML = "*Email введено некоректно";
        flag = false;
    }

    if(!/^\+380\d{9}$/.test(phone)){
        document.getElementById("partnPhoneErr").innerHTML = "*Введіть коректний номер телефону";
        flag = false;
    }

    if(type == ""){
        document.getElementById("partnTypeErr").innerHTML = "*Оберіть тип співпраці";
        flag = false;
    }

    if(flag){
        document.getElementById("partnResult").innerHTML = "Дякуємо! Ваша заявка відправлена!";
    }
    return false;
}