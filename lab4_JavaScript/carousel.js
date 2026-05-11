
const slides = [
    {
        link: "html5/inception.html",
        text: "Descoperă Inception - Christopher Nolan",
        image: "../images/Inception.jpg"
    },
    {
        link: "html5/interstellar.html",
        text: "Călătorește în Interstellar",
        image: "../images/Interstellar.jpg"
    },
    {
        link: "html5/gladiator.html",
        text: "Gladiator - Un clasic Ridley Scott",
        image: "../images/Gladiator.jpg"
    },
    {
        link: "html5/christopher_nolan.html",
        text: "Vezi profilul lui Christopher Nolan",
        image: "../images/Christopher_Nolan.jpg"
    },
    {
        link: "html5/ridley_scott.html",
        text: "Vezi profilul lui Ridley Scott",
        image: "../images/Ridley_Scott.jpg"
    }
];

let currentIndex = 0;
let autoRotation = setInterval(nextSlide, 2000); // Rulare la 3 secunde

const slideElement = document.getElementById('carouselSlide');
const linkElement = document.getElementById('carouselLink');

function updateCarousel() {
    const current = slides[currentIndex];
    slideElement.style.backgroundImage = `url('${current.image}')`;
    linkElement.href = current.link;
    linkElement.textContent = current.text;
}

function nextSlide() {
    currentIndex = (currentIndex + 1) % slides.length;
    updateCarousel();
}

function prevSlide() {
    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
    updateCarousel();
}

// Navigare manuală (resetează și cronometrul pentru a nu sări imediat peste slide)
function manualNav(direction) {
    clearInterval(autoRotation);
    if (direction === 1) nextSlide();
    else prevSlide();
    autoRotation = setInterval(nextSlide, 3000); 
}

// Inițializare prima afișare
updateCarousel();
