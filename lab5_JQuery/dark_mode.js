$(function() {
    const $stil = $('#theme-style');
    const $buton = $('#dark-mode-toggle');

    // 1. Verificăm tema salvată la încărcarea paginii
    const temaSalvata = localStorage.getItem("tema");

    if (temaSalvata === "dark") {
        $stil.attr("href", "../lab2/stil_dark_mode.css");
        $buton.text("☀️ Light Mode");
    }

    
    $buton.on('click', function() {
        
        const currentHref = $stil.attr("href");

        if (currentHref.includes("stil_normal.css")) {
            // Trecem la Dark Mode
            $stil.attr("href", "../lab2/stil_dark_mode.css");
            $(this).text("☀️ Light Mode"); // $(this) se referă la butonul apăsat
            localStorage.setItem("tema", "dark");
        } else {
            // Revenim la stilul Normal
            $stil.attr("href", "../lab2/stil_normal.css");
            $(this).text("🌙 Dark Mode");
            localStorage.setItem("tema", "light");
        }
    });
});