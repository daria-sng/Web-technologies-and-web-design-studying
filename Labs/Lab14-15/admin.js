const users = [
    {name: "Андрій", email: "andriiservienko@gmail.com", date: "10.11.2026"},
    {name: "Олексій", email: "oleksii1704ghr@gmail.com", date: "15.11.2026"},
    {name: "Матвій", email: "matvkovalenko1588@gmail.com", date: "01.12.2026"},
    {name: "Катерина", email: "katyavitchenk9010@gmail.com", date: "03.12.2026"},
    {name: "Владислава", email: "petrenkolevg6016@gmail.com", date: "04.12.2026"},
]

const tabs = ["manage", "catalog", "users"];

function showTab(name){
    for(let i = 0; i < tabs.length; i+=1){
        const active = tabs[i] == name;
        document.getElementById("tab_" + tabs[i]).style.display = active ? "block" : "none";
        document.getElementById("lk_" + tabs[i]).className = active ? "active" : "";
    }
}

function createAdminCard(product){
    const card = document.createElement("div");
    card.className = "card";

    if(product.discount > 0){
        const sale = document.createElement("span");
        sale.className = "sales";
        sale.textContent = `-${product.discount}%`;
        card.appendChild(sale);
    }

    const image = document.createElement("img");
    image.src = product.image;
    image.alt = product.name;

    const name = document.createElement("h3");
    name.textContent = product.name;

    const category = document.createElement("span");
    category.className = "tag";
    category.textContent = categoryNames[product.category];

    const maker = document.createElement("p");
    maker.textContent = `Виробник: ${product.maker}`;

    const price = document.createElement("p");
    price.className = "price";
    price.textContent = `${product.price} ₴`;

    const amount = document.createElement("p");
    amount.textContent = product.amount > 0 ? `В наявності: ${product.amount} шт.` : "Немає в наявності";
    
    const edit = document.createElement("button");
    edit.className = "bttn";
    edit.type = "button";
    edit.textContent = "Редагувати";
    edit.onclick = function(){
        editProduct(product.id);
    }

    const del = document.createElement("button");
    del.className = "bttn-light";
    del.type = "button";
    del.textContent = "Видалити";
    del.onclick = function(){
       deleteProduct(product.id);
    }

    card.append(image, name, category, maker, price, amount, edit, del);
    return card;
}

function showCatalog(){
    const catalog = document.getElementById("admProducts");
    catalog.innerHTML = "";

    if(data.length == 0){
        catalog.innerHTML = "<p>Товарів немає</p>";
    }
    else{
        for(let i = 0; i < data.length; i+=1){
            catalog.appendChild(createAdminCard(data[i]));
        }
    }
}

function showManageTable(){
    const table = document.getElementById("manageTable");
    table.innerHTML = "<tr class=\"headlines\"><td>Код</td><td>Назва</td><td>Категорія</td><td>Ціна</td><td>Кількість</td><td>Дії</td></tr>";

    for(let i = 0; i < data.length; i+=1){
        const product = data[i];
        const row = document.createElement("tr");

        const values = [product.id, product.name, categoryNames[product.category], `${product.price} ₴`, product.amount];
        for(let j = 0; j < values.length; j+=1){
            const cell = document.createElement("td");
            cell.textContent = values[j];
            row.appendChild(cell);
        }

        const actions = document.createElement("td");

        const edit = document.createElement("button");
        edit.className = "bttn";
        edit.type = "button";
        edit.textContent = "Редагувати";
        edit.onclick = function(){
            editProduct(product.id);
        }

        const del = document.createElement("button");
        del.className = "bttn-light";
        del.type = "button";
        del.textContent = "Видалити";
        del.onclick = function(){
            deleteProduct(product.id);
        }

        actions.append(edit, del);
        row.appendChild(actions);
        table.appendChild(row);
    }
}

function showUsers(){
    const table = document.getElementById("usersTable");
    table.innerHTML = "<tr class=\"headlines\"><td>№</td><td>Ім'я</td><td>Електронна пошта</td><td>Дата реєстрації</td></tr>";

    for(let i = 0; i < users.length; i+=1){
        const row = document.createElement("tr");
        const values = [i+1, users[i].name, users[i].email, users[i].date];

        for(let j = 0; j < values.length; j+=1){
            const cell = document.createElement("td");
            cell.textContent = values[j];
            row.appendChild(cell);
        }
        table.appendChild(row);
    }
}


function cleanErr(){
    const errors = document.forms["product"].getElementsByClassName("error");

    for(let i = 0; i < errors.length; i+=1){
        errors[i].innerHTML = "";
    }
    document.getElementById("admResult").textContent = "";
}

function showErr(id, text){
    document.getElementById(id).textContent = text;
}

function resetForm(){
    document.forms["product"].reset();
    document.getElementById("edit").value = "";
    document.getElementById("formTitle").textContent = "Додавання товару";
    document.getElementById("saveBttn").textContent = "Додати";
    cleanErr();
}

function editProduct(id){
    const product = data.find(p => p.id == id);

    if(!product){
        return;
    }

    const details = productDetails.find(p => p.id == id);

    resetForm();
    document.getElementById("edit").value = product.id;
    document.getElementById("newName").value = product.name;
    document.getElementById("admCategory").value = product.category;
    document.getElementById("admMaker").value = product.maker;
    document.getElementById("admPrice").value = product.price;
    document.getElementById("admAmount").value = product.amount;
    document.getElementById("admDiscount").value = product.discount;
    document.getElementById("admImage").value = product.image;

    if(details){
        document.getElementById("admArticle").value = details.article;
        document.getElementById("admDescription").value = details.description;
        document.getElementById("admChars").value = details.characteristics.map(c => `${c.parameter}: ${c.value.trim()}`).join("\n");
    }

    document.getElementById("formTitle").textContent = `Редагування товару (код ${product.id})`;
    document.getElementById("saveBttn").textContent = "Зберегти";

    showTab("manage");
    window.location.href = "#tab_manage";
}

function deleteProduct(id){
    const i = data.findIndex(p => p.id == id);

    if(i < 0){
        return;
    }

    if(!confirm(`Видалити товар ${data[i].name}?`)){
        return;
    }

    data.splice(i, 1);
    const j = productDetails.findIndex(p=> p.id == id);
    if(j >= 0){
        productDetails.splice(j, 1);
    }

    if(document.getElementById("edit").value == id){
        resetForm();
    }
    showCatalog();
    showManageTable();
}

function saveProduct(){
    cleanErr();
    let flag = true;

    const name = document.getElementById("newName").value.trim();
    const category = document.getElementById("admCategory").value;
    const maker = document.getElementById("admMaker").value.trim();
    const price = document.getElementById("admPrice").value;
    const amount = document.getElementById("admAmount").value;
    const discount = document.getElementById("admDiscount").value;
    const image = document.getElementById("admImage").value;
    const article = document.getElementById("admArticle").value;
    const description = document.getElementById("admDescription").value;
    const lines = document.getElementById("admChars").value.split("\n");

    if(name.length < 2){
        showErr("newNameErr", "*Введіть назву товару");
        flag = false;
    }

    if(category == ""){
        showErr("admCategoryErr", "*Оберіть категорію")
        flag = false;
    }

    if(maker.length < 2){
        showErr("admMakerErr", "*Введіть виробника");
        flag = false;
    }

    if(price == "" || isNaN(price) || !Number.isInteger(+price) || price <= 0){
        showErr("admPriceErr", "*Ціна має бути цілим числом більше за 0");
        flag = false;
    }

    if(amount == "" || isNaN(amount) || !Number.isInteger(+amount) || amount < 0){
        showErr("admAmountErr", "*Кількість має бути цілим невід'ємним числом");
        flag = false;
    }

    if(discount == "" || isNaN(discount) || !Number.isInteger(+discount) || discount < 0 || discount > 100){
        showErr("admDiscountErr", "*Знижка має бути цілим числом від 0 до 100");
        flag = false;
    }

    if(image.length < 5){
        showErr("admImageErr", "*Введіть шлях до зображення");
        flag = false;
    }

    if(description.length < 10){
        showErr("admDescriptionErr", "*Опис має містити щонайменше 10 символів");
        flag = false;
    }

    const characteristics = [];
    for(let i = 0; i < lines.length; i+=1){
        const line = lines[i].trim();
        if(line == ""){
            continue;
        }

        const col = line.indexOf(":");
        if(col < 1 || col == line.length-1){
            showErr("admCharsErr", `*Рядок ${i+1}: введіть у форматі "Параметр: значення"`);
            flag = false;
            break;
        }

        characteristics.push({parameter: line.slice(0, col).trim(), value: line.slice(col + 1).trim()});
    }

    if(!flag){
        return false;
    }

    const id = document.getElementById("edit").value;
    let message;

    if(id == ""){
        return true;
    }

    const product = data.find(p => p.id == id);

    if(!product){
        return false;
    }
    
    product.name = name;
    product.category = category;
    product.maker = maker;
    product.price = +price;
    product.amount = +amount;
    product.image = image;
    product.discount = +discount;

    let details = productDetails.find(p => p.id == id);
    if(!details){
        details = {id: product.id};
        productDetails.push(details);
    }
    details.article = article;
    details.description = description;
    details.characteristics = characteristics;
    message = `Зміни товару ${name} збережено`;

    resetForm();
    document.getElementById("admResult").textContent = message;

    showCatalog();
    showManageTable();
    return false;
}

showCatalog();
showManageTable();
showUsers();
showTab("manage");