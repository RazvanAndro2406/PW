$(document).ready(function() {
    const slides = [
        { link: "html5/inception.html", text: "Descoperă Inception - Christopher Nolan", image: "../images/Inception.jpg" },
        { link: "html5/interstellar.html", text: "Călătorește în Interstellar", image: "../images/Interstellar.jpg" },
        { link: "html5/gladiator.html", text: "Gladiator - Un clasic Ridley Scott", image: "../images/Gladiator.jpg" },
        { link: "html5/christopher_nolan.html", text: "Vezi profilul lui Christopher Nolan", image: "../images/Christopher_Nolan.jpg" },
        { link: "html5/ridley_scott.html", text: "Vezi profilul lui Ridley Scott", image: "../images/Ridley_Scott.jpg" }
    ];

    let currentIndex = 0;
    let autoRotation;

    const $slide = $('#carouselSlide');
    const $link = $('#carouselLink');

    function updateCarousel() {
        const current = slides[currentIndex];
        
        $slide.css('background-image', `url('${current.image}')`);
        
        $link.attr('href', current.link)
             .text(current.text);
    }

    function manualNav(direction) {
        if (direction === 1) {
            currentIndex = (currentIndex + 1) % slides.length;
        } else {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        }
        updateCarousel();
    }

    function startTimer() {
        clearInterval(autoRotation);
        autoRotation = setInterval(() => manualNav(1), 3000);
    }

    // Gestionarea evenimentelor cu .on()
    $('.carousel-btn').on('click', function() {
    const direction = $(this).hasClass('btn-next') ? 1 : -1;
    manualNav(direction);
    startTimer();
});

    updateCarousel();
    startTimer();
});