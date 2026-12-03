import fetch from "node-fetch";

const categoriesComplet = ["tablets", "laptops", "smartphones", "mobile-accessories"];

async function fetchProducts() {
    try {
        const products = await fetch('https://dummyjson.com/products?limit=0');

        console.log(products);

        const data = await products.json();
        console.log("All products");
        data.products.filter( p => categoriesComplet.includes(p.category)).forEach( p => console.log(p.id, p.title));
    } catch (error) {
        console.error(error);
    }
}

function fetchProductById(id) {
    fetch('https://dummyjson.com/products/' + id)
        .then(res => res.json())
        .then(product =>console.log(product))
        .catch(error => console.error(error));
}

function fetchCategories() {
    fetch('https://dummyjson.com/products/categories')
        .then(res => res.json())
        .then(categories => {
            console.log("Categories");
            categories.filter( a => categoriesComplet.includes(a.slug)).forEach(a => console.log(a.slug));
        })
        .catch(error => console.error(error));
}

function fetchProductsByCategory(category){
    fetch('https://dummyjson.com/products/category/' + category)
        .then(res => res.json())
        .then( data => data.products.forEach (p => console.log(p.id, p.title)))
        .catch(error => console.error(error));
}

fetchProducts();
fetchCategories();
fetchProductById(1);
fetchProductsByCategory("tablets");