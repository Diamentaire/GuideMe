//script du menu nav responsive
const menuBtn = document.querySelector(".menu-btn");
const navigation = document.querySelector(".nav");

menuBtn.addEventListener("click", () =>{
    menuBtn.classList.toggle("activ");
    navigation.classList.toggle("activ");
});



const btns = document.querySelectorAll(".nav-btn");
const slides = document.querySelectorAll(".video-slider");
const contents = document.querySelectorAll(".content");

var slidernav = function(manual){
    btns.forEach((btn, i) => {
        btn.classList.remove("active");
    });
    slides.forEach((slide, i) => {
        slide.classList.remove("active");
    });
    contents.forEach((content, i) => {
        content.classList.remove("active");
    });
    
    btns[manual].classList.add("active");
    slides[manual].classList.add("active");
    contents[manual].classList.add("active");

   
}

btns.forEach((btn, i) => {
    btn.addEventListener("click", () => {
        slidernav(i);
    })
});
//Autoplay

var repeat = function () {
    let i = 0;

    var repeater = () => {
        let active = document.querySelectorAll('.active');

        active.forEach((activeSlide) => {
            activeSlide.classList.remove('active');
        });

        btns[i].classList.add("active");
        slides[i].classList.add("active");
        contents[i].classList.add("active");

        i++;
        if (i >= slides.length) {
            i = 0;
        }
        setTimeout(repeater, 5000); 
    }

    repeater(); // Lancer le répétiteur la première fois
}

repeat();
