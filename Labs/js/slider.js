// Слайдер на головній сторінці: стрілки та крапки перемикають слайди

// Номер поточного слайда
let index = 1;
showSlides(index);

// Наступний слайд
function plusSlide(){
    showSlides(index += 1);
}

// Попередній слайд
function minusSlide(){
    showSlides(index -= 1);
}

// Слайд за номером (натискання на крапку)
function currSlide(n){
    showSlides(index = n);
}

// Показує слайд n (по колу) і підсвічує відповідну крапку
function showSlides(n){
    let slides = document.getElementsByClassName("slide");
    let slider_dots = document.getElementsByClassName("dot");

    if(n < 1){
        index = slides.length;
    }

    if(n > slides.length){
        index = 1;
    }

    for(let i = 0; i < slides.length; i+=1){
        slides[i].style.display = "none";
    }

    for(let j = 0; j < slider_dots.length; j+=1){
        slider_dots[j].className = slider_dots[j].className.replace(" act", "");
    }

    slides[index-1].style.display = "block";
    slider_dots[index-1].className += " act";
}