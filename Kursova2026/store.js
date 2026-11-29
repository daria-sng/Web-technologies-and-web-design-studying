const data = [
    {
        id: 1,
        name: "Palit GeForce RTX 5060 Ti Dual OC 8GB",
        category: "videoCard",
        maker: "Palit",
        price: 32000,
        amount: 5,
        image: "images/products/Palit_RTX_5060Ti.jpg",
        discount: 15
    },
    {
        id: 2,
        name: "Intel Core™ i5 12400F",
        category: "processor",
        maker: "Intel",
        price: 7078,
        amount: 4,
        image: "images/products/Intel_i5.jpg",
        discount: 10
    },
    {
        id: 3,
        name: "Asus PRIME B550M-A",
        category: "motherboard",
        maker: "ASUS",
        price: 4339,
        amount: 8,
        image: "images/products/Asus_B550MA.jpg",
        discount: 0
    },
    {
        id: 4,
        name: "AMD Ryzen 5 5600X",
        category: "processor",
        maker: "AMD",
        price: 6300,
        amount: 8,
        image: "images/products/AMD_Ryzen5.jpg",
        discount: 0
    },
    {
        id: 5,
        name: "MSI SSD Spatium M560 1TB M.2 2280 NVMe PCIe 5.0",
        category: "ssd",
        maker: "MSI",
        price: 12700,
        amount: 5,
        image: "images/products/MSI_Spatium_M560.jpg",
        discount: 0
    },
    {
        id: 6,
        name: "INTEL Core™ i7 12700K",
        category: "processor",
        maker: "Intel",
        price: 15000,
        amount: 2,
        image: "images/products/Intel_i7.jpg",
        discount: 15
    },
    {
        id: 7,
         name: "ASUS Radeon RX 9060 XT 16Gb DUAL OC",
        category: "videoCard",
        maker: "ASUS",
        price: 44000,
        amount: 7,
        image: "images/products/Asus_Radeon_RX9060.jpg",
        discount: 0
    },
    {
        id: 8,
        name: "Asus TUF GAMING A520M-PLUS II DDR4",
        category: "motherboard",
        maker: "ASUS",
        price: 3600,
        amount: 4,
        image: "images/products/Asus_TUF_Gaming.jpg",
        discount: 10
    },
    {
        id: 9,
        name: "MSI Spatium S270 240GB 2.5 SATAIII 3D TLC",
        category: "ssd",
        maker: "MSI",
        price: 2300,
        amount: 2,
        image: "images/products/MSI_Spatium_S270.jpg",
        discount: 0
    },
    {
        id: 10,
        name: "MSI GeForce RTX3060 12Gb VENTUS 2X OC",
        category: "videoCard",
        maker: "MSI",
        price: 27000,
        amount: 3,
        image: "images/products/MSI_GF_PTX3060.jpg",
        discount: 10
    },
    {
        id: 11,
        name: "MSI SSD G4 M.2 NVME 500GB",
        category: "ssd",
        maker: "MSI",
        price: 5000,
        amount: 8,
        image: "images/products/MSI_SSD_G4.jpg",
        discount: 10
    },
    {
        id: 12,
        name: "MSI Pro B550M-P WiFi6E Socket AM4",
        category: "motherboard",
        maker: "MSI",
        price: 5320,
        amount: 7,
        image: "images/products/MSI_Pro_B550MP.png",
        discount: 0
    }
]

const categoryNames ={
    videoCard: "Відеокарта",
    processor: "Процесор",
    ssd: "Накопичувач SSD",
    motherboard: "Материнська плата"
}

const productDetails = [
    {
        id: 1,
        article: "NE7506TT19P1-GB2062D",
        description: "Palit GeForce RTX 5060 Ti Dual OC 8GB (NE7506TT19P1-GB2062D) розрахована на Full HD і 1440p-геймінг у системах, де важливі сучасні функції RTX 50, але немає бажання встановлювати масивну тривентиляторну відеокарту. Два 95-мм вентилятори та компактний двослотовий корпус роблять цю версію зручною для корпусів середнього й малого формату, а міцна задня пластина додає конструкції жорсткості. GPU на архітектурі NVIDIA Blackwell підтримує DLSS нового покоління, AI-прискорення та сучасне трасування променів, тому у важких іграх карта може компенсувати частину навантаження технологіями масштабування й генерації кадрів. ",
        characteristics: [
            {parameter: "GPU", value: "GeForce RTX 5060 Ti"},
            {parameter: "Обсяг пам'яті, ГБ", value: "8"},
            {parameter: "Інтерфейс", value: "PCI Express 5.0"},
            {parameter: "Тип пам'яті", value: "GDDR7"},
            {parameter: "Базова частота роботи GPU, МГц", value: "2407"},
            {parameter: "Максимальна частота роботи GPU, МГц", value: "2632"},
            {parameter: "Швидкість пам'яті, Gbps", value: "28"},
            {parameter: "Шина пам'яті, біт", value: "128"}
        ]
    },
    {
        id: 2,
        article: "BX8071512400F",
        description: "Intel Core i5-12400F (BX8071512400F) – процесор середнього рівня в лінійці 12-го покоління рішень компанії Intel, під кодовою назвою Alder Lake і на основі техпроцесу Intel 7. Він має роз'єм Socket 1700 і добре підійде як основа для ігрового або робочого комп'ютера. Індекс F у назві Intel Core i5-12400F (BX8071512400F) означає відсутність вбудованого графічного рішення, що дозволяє зменшити нагрівання при максимальному навантаженні, покращити тепловідведення, а також мати трохи більший потенціал для ручного розгону.",
        characteristics: [
            {parameter: "Базова частота продуктивних ядер, ГГц", value:"2,5"},
            {parameter: "Максимальна частота продуктивних ядер, ГГц", value:"4,4"},
            {parameter: "Загальна кількість ядер", value:"6"},
            {parameter: "Кількість потоків", value:"12"},
            {parameter: "Максимальний обсяг пам'яті, ГБ", value:"128"},
            {parameter: "Тип пам'яті", value:"DDR5-4800/DDR4-3200"},
            {parameter: "Об'єм кеш-пам'яті третього рівня, МБ", value:"18"},
        ]
    },
    {
        id: 3,
        article: "90MB14I0-M0EAY0",
        description: "ASUS PRIME B550M-A (90MB14I0-M0EAY0) — це microATX-плата на AMD B550 для сокета AM4, у якій зроблено ставку на збалансований набір функцій для Ryzen-системи без переходу в ігровий преміум-клас. У специфікації ASUS PRIME B550M-A (90MB14I0-M0EAY0) заявлено два M.2, підтримку PCIe 4.0, гігабітний Ethernet, SATA 6 Гбіт/с і USB 3.2 Gen 2 Type-A, тому плата придатна як для швидкого системного SSD, так і для подальшого розширення накопичувачами та периферією.",
        characteristics: [
            {parameter: "Чіпсет", value:"AMD B550"},
            {parameter: "DIMM", value:"	4xDDR4 4800 МГц, до 128 ГБ"},
            {parameter: "PCI Express x16", value:"1x PCI Express 4.0 x16 (x16)"},
            {parameter: "PCI Express x1", value:"2"},
            {parameter: "Форм-фактор", value:"microATX, 244х244 мм"},
            {parameter: "Кількість М.2", value:"2"},
            {parameter: "Тип М.2", value:"1x PCI-E 4.0 x4/SATA3, 1x PCI-E 3.0 x4/SATA3"}
        ]
    },
    {
        id: 4,
        article: "100-100000065BOX",
        description: "AMD Ryzen 5 5600X (100-100000065BOX) - процесор з лінійки 2020 року компанії AMD. Він виконаний на основі архітектури Zen 3, яка отримала безліч змін і поліпшень, які дозволили збільшити продуктивність на такт в 19%, зменшити затримки в кеші і багато іншого. AMD Ryzen 5 5600X (100-100000065BOX) базується на 7 нм техпроцесі, тому має ще і досить збалансоване тепловиділення на рівні 65 Вт. Тактова частота процесора становить 3,7 ГГц в звичайному і 4,6 ГГц в турбо режимі.",
        characteristics: [
            {parameter: "Базова частота продуктивних ядер, ГГц", value:"3,7"},
            {parameter: "Максимальна частота продуктивних ядер, ГГц", value:"4,6"},
            {parameter: "Загальна кількість ядер", value:"6"},
            {parameter: "Кількість потоків", value:"12"},
            {parameter: "Максимальний обсяг пам'яті, ГБ", value:"128"},
            {parameter: "Тип пам'яті", value:"DDR4-3200"},
            {parameter: "Об'єм кеш-пам'яті третього рівня, МБ", value:"32"},
        ]
    },
    {
        id: 5,
        article: "S78-440L0F0-P83",
        description: "MSI Spatium M560 — лінійка внутрішніх SSD для користувачів, які збирають або оновлюють швидкий ПК під ігри, монтаж, роботу з великими проєктами й сучасні платформи з підтримкою PCIe 5.0. Формат M.2 2280 робить ці накопичувачі сумісними з більшістю актуальних десктопів і частиною ноутбуків, але перед купівлею важливо перевірити не лише слот M.2, а й підтримку PCIe Gen5 x4 з боку материнської плати або ноутбука: у слоті PCIe 4.0 диск працюватиме, але без повного розкриття швидкості. Послідовне читання до 10 300 МБ/с і запис до 8 700 МБ/с мають сенс у сценаріях, де накопичувач регулярно обробляє великі файли, завантажує важкі ігри, переносить відеоматеріали або працює з кешем творчих застосунків; для звичайного браузера й офісних документів різниця з якісним PCIe 4.0 SSD буде менш помітною. ",
        characteristics: [
            {parameter: "Об'єм, ГБ", value:"1000"},
            {parameter: "Інтерфейс", value:"M.2 (PCI-E 5.0 x4)"},
            {parameter: "Тип флеш-пам'яті NAND", value:"3D NAND"},
            {parameter: "Форм-фактор", value:"M.2"},
            {parameter: "Максимальна швидкість читання, МБ/с", value:"10200"},
            {parameter: "Максимальна швидкість запису, МБ/c", value:"8400"},
        ]
    },
    {
        id: 6,
        article: "BX8071512700K",
        description: "Intel Core i7-12700K (BX8071512700K) - гібридний процесор з нової лінійки компанії Intel, представленої в четвертому кварталі 2021 року, яка отримала кодову назву Alder Lake. Він виготовлений на основі техпроцесу Intel 7 і призначений для встановлення в материнські плати із сокетом FCLGA1700. Завдяки гібридній архітектурі в Intel Core i7-12700K (BX8071512700K) передбачено 8 стандартних ядер і 4 енергоефективних, а загальна кількість потоків дорівнює 20. ",
        characteristics: [
            {parameter: "Базова частота продуктивних ядер, ГГц", value:"3,6"},
            {parameter: "Максимальна частота продуктивних ядер, ГГц", value:"5,0"},
            {parameter: "Загальна кількість ядер", value:"12"},
            {parameter: "Кількість потоків", value:"20"},
            {parameter: "Максимальний обсяг пам'яті, ГБ", value:"128"},
            {parameter: "Тип пам'яті", value:"DDR5-4800/DDR4-3200"},
            {parameter: "Об'єм кеш-пам'яті третього рівня, МБ", value:"25"},
        ]
    },
    {
        id: 7,
        article: "90YV0LG2-M0NA00",
        description: "ASUS DUAL-RX9060XT-16G - відеокарта на архітектурі AMD RDNA 4 з 16 ГБ GDDR6 і шиною 128 біт, розрахована на роботу в системах з PCIe 5.0 x16 і орієнтована на ігри в 1080p/1440p з використанням сучасних технологій рендерингу. У моделі ASUS DUAL-RX9060XT-16G застосовано двовентиляторний охолоджувальний блок із лопатями Axial-tech, зупинкою вентиляторів при низькому навантаженні (0 dB) і 2,5-слотовим виконанням для сумісності з компактними корпусами; посилена металева пластина запобігає вигину друкованої плати і захищає елементи.",
        characteristics: [
            {parameter: "GPU", value:"Radeon RX 9060 XT"},
            {parameter: "Обсяг пам'яті, ГБ", value:"16"},
            {parameter: "Інтерфейс", value:"PCI Express 5.0"},
            {parameter: "Тип пам'яті", value:"GDDR6"},
            {parameter: "Базова частота роботи GPU, МГц", value:"2620"},
            {parameter: "Максимальна частота роботи GPU, МГц", value:"3250"},
            {parameter: "Швидкість пам'яті, Gbps", value:"20"},
            {parameter: "Шина пам'яті, біт", value:"128"}
        ]
    },
    {
        id: 8,
        article: "90MB17G0-M0EAY0",
        description: "Материнська плата ASUS TUF GAMING A520M-PLUS II (90MB17G0-M0EAY0) розроблена для процесорів з роз'ємом Socket AM4 і побудована на базі чипсета AMD A520. Вона підтримує встановлення чотирьох модулів оперативної пам'яті DDR4 з максимальною частотою до 4866 МГц і загальним об'ємом до 128 ГБ. Для підключення відеокарт та інших пристроїв використовується один слот PCI Express 3.0 x16, посилений для додаткової надійності, а також два слоти PCI Express x1. Зберігання даних забезпечується наявністю чотирьох портів SATA Revision 3.0 і одного слота M.2, сумісного з інтерфейсами PCI-E 3.0 x4 і SATA3.",
        characteristics: [
            {parameter: "Чіпсет", value:"AMD A520"},
            {parameter: "DIMM", value:"4xDDR4 4866 МГц, до 128 ГБ"},
            {parameter: "PCI Express x16", value:"1x PCI Express 3.0 x16 (x16)"},
            {parameter: "PCI Express x1", value:"2"},
            {parameter: "Форм-фактор", value:"microATX, 244х244 мм"},
            {parameter: "Кількість М.2", value:"1"},
            {parameter: "Тип М.2", value:"1x PCI-E 3.0 x4/SATA3"}
        ]
    },
    {
        id: 9,
        article: "S78-440N070-P83",
        description: "SSD накопичувач MSI Spatium S270 240 GB - це лінійка 2,5-дюймових SATA SSD для апгрейду ноутбуків, настільних ПК та систем, де потрібен простий перехід з HDD на твердотільний накопичувач без зміни платформи. Серія MSI Spatium S270 працює через інтерфейс SATA III 6 Гбіт/с, сумісна також із SATA II та SATA I, використовує 3D NAND і випускається у версіях 120 ГБ, 240 ГБ, 480 ГБ та 960 ГБ. Для всієї лінійки MSI Spatium S270 заявлена швидкість читання до 500 МБ/с, тоді як швидкість запису залежить від обсягу: до 360 МБ/с у 120 ГБ, до 400 МБ/с у 240 ГБ і до 450 МБ/с у 480 ГБ та 960 ГБ.",
        characteristics: [
            {parameter: "Об'єм, ГБ", value:"240"},
            {parameter: "Інтерфейс", value:"SATA rev. 3.0"},
            {parameter: "Тип флеш-пам'яті NAND", value:"3D TLC"},
            {parameter: "Форм-фактор", value:"2,5"},
            {parameter: "Максимальна швидкість читання, МБ/с", value:"500"},
            {parameter: "Максимальна швидкість запису, МБ/с", value:"400"},
        ]
    },
    {
        id: 10,
        article: "4719072793814",
        description: "MSI GeForce RTX 3060 VENTUS 2X 12G OC - представник універсальних відеокарт в лінійці представлених в 2020 році рішень. Вона відмінно підходить для зборки як досить просунутої ігрової, так і робочої системи. В MSI GeForce RTX 3060 VENTUS 2X 12G OC встановлюються графічні чипи NVIDIA Ampere, які отримали великий перелік оптимізацій і поліпшень. Крім цього вони доповнені другим поколінням ядер RT і третім поколінням тензорних ядер. Загальна кількість обчислювальних блоків CUDA в відеокарті становить 3584. ",
        characteristics: [
            {parameter: "GPU", value:"GeForce RTX 3060"},
            {parameter: "Обсяг пам'яті, ГБ", value:"12"},
            {parameter: "Інтерфейс", value:"PCI Express 4.0 x16"},
            {parameter: "Тип пам'яті", value:"GDDR6"},
            {parameter: "Базова частота роботи GPU, МГц", value:"1320"},
            {parameter: "Максимальна частота роботи GPU, МГц", value:"1807"},
            {parameter: "Швидкість пам'яті, Gbps", value:"15"},
            {parameter: "Шина пам'яті, біт", value:"192"}
        ]
    },
    {
        id: 11,
        article: "S78-440K380-P83",
        description: "MSI Spatium M450 V1 — це лінійка NVMe SSD початково-середнього рівня для систем, яким потрібен перехід на PCIe 4.0 без переплати за флагманські моделі. Уся серія MSI Spatium M450 V1 виконана у форматі M.2 2280, використовує інтерфейс PCIe Gen4 x4 з NVMe 1.4, контролер Phison E19T і 3D NAND, тому добре підходить для робочих і домашніх ПК, де важлива краща швидкість системи, встановлення ігор і швидке копіювання великих файлів.",
        characteristics: [
            {parameter: "Об'єм, ГБ", value:"500"},
            {parameter: "Інтерфейс", value:"M.2 (PCI-E 4.0)"},
            {parameter: "Тип флеш-пам'яті NAND", value:"3D NAND"},
            {parameter: "Форм-фактор", value:"M.2 2280"},
            {parameter: "Максимальна швидкість читання, МБ/с", value:"3000"},
            {parameter: "Максимальна швидкість запису, МБ/с", value:"2000"},
        ]
    },
    {
        id: 12,
        article: "4711377453547",
        description: "Материнська плата MSI Pro B550M-P WiFi6E формату Micro-ATX на чипсеті AMD B550 з підтримкою процесорів Ryzen 5000 серії, інтерфейсом PCIe 4.0 M.2 та модулем Wi-Fi 6E.",
        characteristics: [
            {parameter: "Чіпсет", value:"AMD B550"},
            {parameter: "DIMM", value:"4xDDR4 4400+ МГц, до 128 ГБ"},
            {parameter: "PCI Express x16", value:"1x PCI Express 4.0 x16 (x16)"},
            {parameter: "PCI Express x1", value:"2"},
            {parameter: "Форм-фактор", value:"Micro-ATX, 243,84x243,84 мм"},
            {parameter: "Кількість М.2", value:"2"},
            {parameter: "Тип М.2", value:"1хPCI-E 3.0 x4, 1хPCI-E 4.0 x4/SATA"}
        ]
    }
]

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

    addToBasket(i){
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

const productsElem = document.getElementById("products");
const basketElem = document.getElementById("productsAdd");
const lastElem = document.getElementById("lastAdd");
const countElem = document.getElementById("count");
const totalElem = document.getElementById("total");
const panelElem = document.getElementById("basketPanel");
const basketLb = document.getElementById("basketLabel");
const unavailableElem = document.getElementById("unavailable");

function create(product, i, unavailable = false){
    const card = document.createElement("div");
    card.className = "card";

    if(product.discount > 0){
        const sale = document.createElement("span");
        sale.className = "sales";
        sale.textContent = `-${product.discount}%`;
        card.appendChild(sale);
    }

    const imageLink = document.createElement("a");
    imageLink.href = `product.html?id=${product.id}`;

    const image = document.createElement("img");
    image.src = product.image;
    image.alt = product.name;
    imageLink.appendChild(image);

    const name = document.createElement("h3");
    const nameLink = document.createElement("a");
    nameLink.href = `product.html?id=${product.id}`;
    nameLink.textContent = product.name;
    name.appendChild(nameLink);

    const category = document.createElement("span");
    category.className = "tag ";
    category.textContent = categoryNames[product.category];

    const maker = document.createElement("p");
    maker.textContent = `Виробник: ${product.maker}`;

    card.append(imageLink, name, category, maker);
    
    const button = document.createElement("button");
    button.className = "bttn";
    button.type = "button";

    if(unavailable){
        button.textContent = "Немає в наявності";
        button.disabled = true;
    }
    else{
        const price = document.createElement("p");
        price.className = "price";
        price.textContent = `${product.price} ₴`;

        const amount = document.createElement("p");
        amount.textContent = `В наявності: ${product.amount} шт.`;
        card.append(price, amount);

        button.textContent = "Купити";
        button.onclick = function (){
            buy(i);
        };
    }

    card.appendChild(button);
    return card;
}

function showProducts(){
    productsElem.innerHTML = "";

    for(let i = 0; i < store.products.length; i+=1){
        const card = create(store.products[i], i);
        productsElem.appendChild(card);
    }
}

function buy(i){
    const added = store.addToBasket(i);

    if(added){
        lastElem.textContent = `Додано: ${added.name} (${added.addAt})`;
    
        showProducts();
        showUnavailable();
        showBasket();
    }
}

function showUnavailable(){
    unavailableElem.innerHTML = "";

    document.getElementById("unavailableTitle").style.display = store.unavailableProducts.length > 0 ? "block" : "none";

    for(let i = 0; i < store.unavailableProducts.length; i+=1){
        const card = create(store.unavailableProducts[i], i, true);
        unavailableElem.appendChild(card);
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

    countElem.textContent = items.length;
    totalElem.textContent = `${store.basket.total()} ₴`;
    basketElem.innerHTML = "";

    for(let i = 0; i < group.length; i+=1){
        const li = document.createElement("li");

        const name = document.createElement("span");
        name.textContent = group[i].name;

        const amount = document.createElement("span");
        amount.textContent = `Кількість: ${group[i].amount} шт.`;

        const price = document.createElement("b");
        price.textContent = `${group[i].sum} ₴`;

        const del = document.createElement("button");
        del.type = "button";
        del.textContent = "✕";
        del.title = "Видалити один товар";
        del.onclick = function(){
            const idx = items.findIndex(p => p.id == group[i].id);
            store.removeFromBasket(idx);
            lastElem.textContent = "";
            showProducts();
            showUnavailable();
            showBasket();
        }

        li.append(name, amount, price, del);
        basketElem.appendChild(li);
    }
}


if(basketLb){
    basketLb.onclick = function (){
        panelElem.hidden = !panelElem.hidden;
    }
}

function init(){
    const category = location.search.split("=")[1];

    let list = data;
    if(location.search.includes("category=")){
        list = data.filter(item => item.category == category);
    }

    store.fillStoreWithProducts(list);
    showProducts();
    showUnavailable();
    showBasket();
}

if(productsElem){
    init();
}