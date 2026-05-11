document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form');

    form.addEventListener('submit', (event) => {
        // Selectăm elementele pentru a le putea pune contur
        const numeEl = document.getElementById('nume');
        const emailEl = document.getElementById('email');
        const nrFilmeEl = document.getElementById('nr_filme');
        const birthdayEl = document.getElementsByName('birthday')[0];
        const genuriEl = document.getElementById('genuri');

        // Resetăm stilurile (scoatem bordura roșie de la încercarea anterioară)
        [numeEl, emailEl, nrFilmeEl, birthdayEl, genuriEl].forEach(el => {
            if(el) el.classList.remove('eroare-input');
        });

        let erori = [];
        const numeRegex = /^[a-zA-ZĂÂÎȘȚăâîșț\s]+$/;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // 1. Validare Nume
        if (numeEl.value.trim() === "") {
            erori.push("Numele este gol.");
            numeEl.classList.add('eroare-input');
        } else if (!numeRegex.test(numeEl.value.trim())) {
            erori.push("Numele trebuie să conțină doar litere.");
            numeEl.classList.add('eroare-input');
        }

        // 2. Validare Email
        if (emailEl.value.trim() === "") {
            erori.push("Emailul este gol.");
            emailEl.classList.add('eroare-input');
        } else if (!emailRegex.test(emailEl.value.trim())) {
            erori.push("Email invalid.");
            emailEl.classList.add('eroare-input');
        }

        // 3. Validare Număr Filme
        if (nrFilmeEl.value === "") {
            erori.push("Introdu numărul de filme.");
            nrFilmeEl.classList.add('eroare-input');
        }

        // 4. Validare Data Nașterii
        if (birthdayEl.value === "") {
            erori.push("Selectează data nașterii.");
            birthdayEl.classList.add('eroare-input');
        }

        // 5. Validare Genuri (Select multiple)
        if (genuriEl.selectedOptions.length === 0) {
            erori.push("Alege cel puțin un gen.");
            genuriEl.classList.add('eroare-input');
        }

        // Verificăm dacă avem erori
        if (erori.length > 0) {
            event.preventDefault();
            alert("Erori:\n" + erori.join("\n"));
        }
    });
});

function valideazaNolan(event) {
    // Selectăm elementele
    const numeEl = document.getElementById('nume');
    const nrFilmeEl = document.getElementById('nr_filme');
    const birthdayEl = document.getElementsByName('birthday')[0];
    const genuriEl = document.getElementById('genuri');
    const momenteCheckboxes = document.querySelectorAll('input[type="checkbox"]');

    // Resetăm stilul (scoatem conturul roșu de la verificarea anterioară)
    const elementeDeResetat = [numeEl, nrFilmeEl, birthdayEl, genuriEl];
    elementeDeResetat.forEach(el => {
        if (el) el.style.border = ""; 
    });

    let erori = [];
    const numeRegex = /^[a-zA-ZĂÂÎȘȚăâîșț\s]+$/;

    // 1. Validare Nume (doar litere, nu gol)
    if (numeEl.value.trim() === "") {
        erori.push("Câmpul 'Nume' este obligatoriu.");
        numeEl.style.border = "2px solid red";
    } else if (!numeRegex.test(numeEl.value.trim())) {
        erori.push("Numele trebuie să conțină doar litere.");
        numeEl.style.border = "2px solid red";
    }

    // 2. Validare Număr Filme
    if (nrFilmeEl.value === "") {
        erori.push("Te rugăm să introduci numărul de filme.");
        nrFilmeEl.style.border = "2px solid red";
    }

    if (nrFilmeEl.value <0) {
        erori.push("Numarul trebuie sa fie pozitiv.");
        nrFilmeEl.style.border = "2px solid red";
    }
    // 3. Validare Data Nașterii
    if (birthdayEl.value === "") {
        erori.push("Te rugăm să selectezi data nașterii.");
        //aici fac direct stilul din JS,ca sa nu mai schimb in CSS
        birthdayEl.style.border = "2px solid red";
    }

    // 4. Validare Genuri (Select multiple)
    if (genuriEl.selectedOptions.length === 0) {
        erori.push("Alege cel puțin un gen de film.");
        genuriEl.style.border = "2px solid red";
    }

    // 5. Validare Checkbox (Momentele zilei - cel puțin unul bifat)
    let momentBifat = false;
    momenteCheckboxes.forEach(cb => {
        if (cb.checked) momentBifat = true;
    });

    if (!momentBifat) {
        erori.push("Alege cel puțin un moment al zilei.");
    }

    // Verificăm dacă există erori
    if (erori.length > 0) {
        // Oprim trimiterea formularului
        event.preventDefault();
        alert("Atenție! Există erori:\n\n" + erori.join("\n"));
        return false;
    }

    alert("Validare reușită! Formularul se trimite.");
    return true;
}

function valideazaRidley(event) {
    const numeEl = document.getElementById('nume');
    const birthdayEl = document.getElementById('birthday');
    const varstaEl = document.getElementById('varsta');
    const genuriEl = document.getElementById('genuri');
    const mesajEl = document.getElementById('mesaj');
    const judetEl = document.getElementById('judet');
    const localitateEl = document.getElementById('localitate');

    // Resetare borduri
    [numeEl, birthdayEl, varstaEl, genuriEl, mesajEl, judetEl, localitateEl].forEach(el => { if(el) el.style.border = ""; });

    let erori = [];

    // 1. Validare Nume (Litere)
    const numeRegex = /^[a-zA-ZĂÂÎȘȚăâîșț\s]+$/;
    if (numeEl.value.trim() === "" || !numeRegex.test(numeEl.value.trim())) {
        erori.push("Numele este obligatoriu și trebuie să conțină doar litere.");
        numeEl.style.border = "2px solid red";
    }

    // 2. Validare corelație Birthday - Varsta
    if (birthdayEl.value === "") {
        erori.push("Te rugăm să alegi data nașterii.");
        birthdayEl.style.border = "2px solid red";
    } else {
        // Recalculăm vârsta pentru verificare manuală
        const dn = new Date(birthdayEl.value);
        const acum = new Date();
        let varstaCalculata = acum.getFullYear() - dn.getFullYear();
        if ((acum.getMonth() - dn.getMonth() < 0) || (acum.getMonth() === dn.getMonth() && acum.getDate() < dn.getDate())) {
            varstaCalculata--;
        }

        // Dacă utilizatorul a modificat vârsta manual și nu e egală cu cea calculată
        if (parseInt(varstaEl.value) !== varstaCalculata) {
            erori.push("Vârsta introdusă nu corespunde cu data nașterii!");
            varstaEl.style.border = "2px solid red";
        }
    }

    // 3. Validare Textarea (obligatoriu)
    if (mesajEl.value.trim() === "") {
        erori.push("Te rugăm să completezi motivul pentru care îți place stilul lui.");
        mesajEl.style.border = "2px solid red";
    }

    // 4.Validare Judet
    if (judetEl.value === ""){
        erori.push("Alege un judet")
        judetEl.style.border="2px solid red";
    }

    // 5.Validare Localitate
    if (localitateEl.value === ""){
        erori.push("Alege o localitate")
        localitateEl.style.border="2px solid red";
    }

    if (erori.length > 0) {
        event.preventDefault();
        alert("Erori:\n\n" + erori.join("\n"));
        return false;
    }

    alert("Totul este corect! Formular trimis.");
    return true;
}

//calcularea automata a varstei
document.addEventListener('DOMContentLoaded', () => {
    const birthdayInput = document.getElementById('birthday');
    const varstaInput = document.getElementById('varsta');

    if (birthdayInput && varstaInput) {
        birthdayInput.addEventListener('change', () => {
            const dataNasterii = new Date(birthdayInput.value);
            const astazi = new Date();
            
            if (!isNaN(dataNasterii)) {
                let varsta = astazi.getFullYear() - dataNasterii.getFullYear();
                const luna = astazi.getMonth() - dataNasterii.getMonth();
                
                // Ajustăm dacă ziua de naștere nu a venit încă în anul curent
                if (luna < 0 || (luna === 0 && astazi.getDate() < dataNasterii.getDate())) {
                    varsta--;
                }
                
                varstaInput.value = varsta >= 0 ? varsta : 0;
            }
        });
    }
});