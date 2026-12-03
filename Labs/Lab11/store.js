let data = [];

const categoryNames ={
    videoCard: "Відеокарта",
    processor: "Процесор",
    ssd: "Накопичувач SSD",
    motherboard: "Материнська плата"
}

class Product{
    constructor(id, name, category, maker, price, amount, image, discount){
        this.id = id;
        this.name= name;
        this.category = category;
        this.maker = maker;
        this.price = price;
        this.amount = amount;
        this.image = image;
        this.discount = discount;
    }

    addToBasket(){
        console.log(`Товар ${this.name} успішно додано до кошика!`);
    }
}

class VideoCard extends Product{
    constructor(id, name, maker, price, amount, image, discount){
        super(id, name, "videoCard", maker, price, amount, image, discount);
    }
}

class Processor extends Product{
    constructor(id, name, maker, price, amount, image, discount){
        super(id, name, "processor", maker, price, amount, image, discount);
    }
}

class SSD extends Product{
    constructor(id, name, maker, price, amount, image, discount){
        super(id, name, "ssd", maker, price, amount, image, discount);
    }
}

class Motherboard extends Product{
    constructor(id, name, maker, price, amount, image, discount){
        super(id, name, "motherboard", maker, price, amount, image, discount);
    }
}

function productFactory(product){
    if(product.category == "videoCard"){
        return new VideoCard(product.id, product.name, product.maker, product.price, product.amount, product.image, product.discount);
    }

    if(product.category == "processor"){
        return new Processor(product.id, product.name, product.maker, product.price, product.amount, product.image, product.discount);
    }

    if(product.category == "ssd"){
        return new SSD(product.id, product.name, product.maker, product.price, product.amount, product.image, product.discount);
    }

    if(product.category == "motherboard"){
        return new Motherboard(product.id, product.name, product.maker, product.price, product.amount, product.image, product.discount);
    }
}

class Basket{
    constructor(){
        this.products = [];
    }

    add(product){
        product.addAt = new Date().toLocaleTimeString(`uk-UA`);
        this.products.push(product);
        product.addToBasket();
        return product;
    }

    remove(i){
        return this.products.splice(i, 1)[0];
    }

    total(){
        return this.products.reduce((sum, product) => sum + product.price, 0);
    }
}

class Store{
    constructor(){
        this.products = [];
        this.unavailableProducts = [];
        this.basket = new Basket();
    }

    fillStoreWithProducts(data){
        this.products = data.map(product => productFactory(product));
    }

    addToBasket(id){
        const i = this.products.findIndex(p => p.id == id);
        const product = this.products[i];
        if(!product || product.amount <= 0){
            return null;
        }

        const item = productFactory({
            id: product.id,
            name: product.name,
            category: product.category,
            maker: product.maker,
            price: product.price,
            amount: 1,
            image: product.image,
            discount: product.discount
        });

        const added = this.basket.add(item);
        product.amount -=1;

        if(product.amount == 0){
            this.products.splice(i, 1);
            this.unavailableProducts.push(product);
        }
        return added;
    }

    removeFromBasket(i){
        const item = this.basket.remove(i);
        let product = this.products.find(p => p.id == item.id);

        if(!product){
            const j = this.unavailableProducts.findIndex(p => p.id == item.id);
            product = this.unavailableProducts.splice(j, 1)[0];
            this.products.push(product);
            this.products.sort((a, b) => a.id - b.id);
        }
        product.amount += 1; 
    }
}

const store = new Store();

const productsElem = $("#products");
const basketElem = $("#productsAdd");
const lastElem = $("#lastAdd");
const countElem = $("#count");
const totalElem = $("#total");
const unavailableElem = $("#unavailable");

function create(product, unavailable = false){
    const card = $("<div></div>").addClass("card");

    if(product.discount > 0){
        const sale = $("<span></span>").addClass("sales").text(`-${product.discount}%`);
        card.append(sale);
    }

    const image = $("<img>").attr({src: product.image, alt: product.name});
    const name = $("<h3></h3>").text(product.name);
    const category =$("<span></span>").addClass("tag").text(categoryNames[product.category]);
    const maker = $("<p></p>").text(`Виробник: ${product.maker}`);

    card.append(image, name, category, maker);
    
    const button = $("<button></button>").addClass("bttn").attr("type", "button");

    if(unavailable){
        button.text("Немає в наявності").prop("disabled", true);
    }
    else{
        const price = $("<p></p>").addClass("price").text(`${product.price} ₴`);
        const amount = $("<p></p>").text(`В наявності: ${product.amount} шт.`);

        card.append(price, amount);

        button.text("Купити");
        button.click(function (){
            buy(product.id);
        });
    }

    card.append(button);
    return card;
}

let applied = {name: "", category: "", maker: ""};

function applyFilter(){
    applied = {
        name: $("input[name='productName']").val().trim().toLowerCase(),
        category: $("#category").val(),
        maker: $("#maker").val()
    }
    applied.active = applied.name !== "" || applied.category !== "" || applied.maker !== "";
}

function check(product){
    return product.name.toLowerCase().includes(applied.name) && (applied.category == "" || product.category == applied.category) && (applied.maker == "" || product.maker == applied.maker);
}

function showProducts(animate = false){
    productsElem.empty();
    let found = 0;

    for(let i = 0; i < store.products.length; i+=1){
        if(check(store.products[i])){
            const card = create(store.products[i]);
            productsElem.append(card);
            found +=1;

            if(animate){
                card.hide().fadeIn(400);
            }
        }
    }

    if(found == 0){
        productsElem.html("<p>За вашим запитом товарів не знайдено</p>");
    }

    $("#found").text(`Знайдено товарів: ${found}`).toggle(applied.active);
}

function buy(id){
    const added = store.addToBasket(id);

    if(added){
        lastElem.text(`Додано: ${added.name} (${added.addAt})`);
    
        showProducts();
        showUnavailable();
        showBasket();
        countElem.fadeOut(100).fadeIn(100);
    }
}

function showUnavailable(){
    unavailableElem.empty();
    let found = 0;

    for(let i = 0; i < store.unavailableProducts.length; i+=1){
        if(check(store.unavailableProducts[i])){
            const card = create(store.unavailableProducts[i], true);
            unavailableElem.append(card);
            found += 1;
        }
    }

    if(found > 0){
        $("#unavailableTitle").show();
    }
    else{
        $("#unavailableTitle").hide();
    }
}

function showBasket(){
    const items = store.basket.products;
    const group = [];

    for(let i = 0; i< items.length; i+=1){
        let product = group.find(p => p.id == items[i].id);

        if(product){
            product.amount += 1;
            product.sum += items[i].price;
        }
        else{
            group.push({
                id: items[i].id,
                name: items[i].name,
                amount: 1,
                sum: items[i].price
            });
        }
    }

    countElem.text(items.length);
    totalElem.text(`${store.basket.total()} ₴`);
    basketElem.empty();

    for(let i = 0; i < group.length; i+=1){
        const li = $("<li></li>");

        const name = $("<span></span>").text(group[i].name);
        const amount = $("<span></span>").text(`Кількість: ${group[i].amount} шт.`);
        const price = $("<b></b>").text(`${group[i].sum} ₴`);

        const del = $("<button></button>").attr("type", "button").attr("title", "Видалити один товар").text("✕");
      
        del.click (function(){
            const idx = items.findIndex(p => p.id == group[i].id);
            store.removeFromBasket(idx);
            lastElem.text("");
            showProducts();
            showUnavailable();
            showBasket();
        });

        li.append(name, amount, price, del);
        basketElem.append(li);
    }
}

function showAll(){
    showProducts(true);
    showUnavailable();
}

function init(){
    applyFilter();

    $(".goods").prepend("<p id='found'></p>");

    store.fillStoreWithProducts(data);
    showAll();
    showBasket();
}

$(document).ready(function(){
    $("#basketLabel").click(function(){
        $("#basketPanel").slideToggle();
    })

    if(productsElem.length){
        $(".search").submit(function(e){
            e.preventDefault();
            applyFilter();
            showAll();
        });

        $("input[name='productName']").focus(function(){
            $(this).css("background-color", "#eaeaea");
        });

        $("input[name='productName']").blur(function(){
            $(this).css("background-color", "#ffffff");
        });

        $(".filters form").submit(function(e){
            e.preventDefault();
            applyFilter();
            showAll();
        });

        $(".filters .bttn-light").click(function(e){
            e.preventDefault();
            $("#category").val("");
            $("#maker").val("");
            $("input[name = 'productName']").val("");
            applyFilter();
            showAll();
        });

        $.getJSON("store.json", function(json){
            data = json;
            init();
        }).fail(function(){
            productsElem.text("Не вдалося завантажити store.json! Запустіть сторінку через локальний сервер");
        });
    }
});