document.addEventListener('DOMContentLoaded', () => {
    const temaSalvata = localStorage.getItem("tema");
    const stil = document.getElementById("theme-style");
    const buton = document.getElementById("dark-mode-toggle");

    // Dacă utilizatorul a ales Dark Mode anterior, îl aplicăm direct
    if (temaSalvata === "dark") {
        stil.setAttribute("href", "../lab2/stil_dark_mode.css");
        if(buton) buton.textContent = "☀️ Light Mode";
    }
});

function schimbaTema() {
    // Selectăm elementul link care încarcă CSS-ul

    //!!!Ca sa vizualizezi du-te cu F12 ->Application->Local Storage
    //ar trebui sa vezi acolo tema Light/Dark

    const temaSalvata = localStorage.getItem("tema");
    let stil = document.getElementById("theme-style");
    let buton = document.getElementById("dark-mode-toggle");

    // Verificăm ce fișier este activ în prezent
    // Folosim .includes() pentru a evita problemele cu căile relative (../)
    if (stil.getAttribute("href").includes("stil_normal.css")) {
        // Trecem la Dark Mode
        stil.setAttribute("href", "../lab2/stil_dark_mode.css");
        buton.textContent = "☀️ Light Mode";
        localStorage.setItem("tema", "dark");
    } else {
        // Revenim la stilul Normal
        stil.setAttribute("href", "../lab2/stil_normal.css");
        buton.textContent = "🌙 Dark Mode";
        localStorage.setItem("tema", "light");
    }
}