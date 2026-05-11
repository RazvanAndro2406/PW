$(function() {
    const $form = $('form');
    const numeRegex = /^[a-zA-ZĂÂÎȘȚăâîșț\s]+$/;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // --- 1. Logica pentru calculul automat al varstei ---
    $('#birthday').on('change', function() {
        const dataNasterii = new Date($(this).val());
        const astazi = new Date();
        
        if (!isNaN(dataNasterii)) {
            let varsta = astazi.getFullYear() - dataNasterii.getFullYear();
            const m = astazi.getMonth() - dataNasterii.getMonth();
            if (m < 0 || (m === 0 && astazi.getDate() < dataNasterii.getDate())) {
                varsta--;
            }
            $('#varsta').val(varsta >= 0 ? varsta : 0);
        }
    });

    // --- 2. Funcție generală de resetare stiluri ---
    function resetErrors($elements) {
        // În jQuery, poți reseta stilurile pasând un obiect gol sau eliminând clase
        $elements.css('border', '').removeClass('eroare-input');
    }

    // --- 3. Validare Nolan ---
    window.valideazaNolan = function(event) {
        const $nume = $('#nume'), $nrFilme = $('#nr_filme'), $birthday = $('[name="birthday"]'), 
              $genuri = $('#genuri'), $momente = $('input[type="checkbox"]');
        
        resetErrors($([$nume[0], $nrFilme[0], $birthday[0], $genuri[0]]));
        let erori = [];

        if ($.trim($nume.val()) === "" || !numeRegex.test($nume.val())) {
            erori.push("Nume invalid.");
            $nume.css('border', '2px solid red');
        }

        if ($nrFilme.val() === "") {
            erori.push("Introdu numărul de filme.");
            $nrFilme.css('border', '2px solid red');
        }

        if ($nrFilme.val() <0) {
            erori.push("Nu poate fi negativ numarul de filme vazute.");
            $nrFilme.css('border', '2px solid red');
        }

        if ($birthday.val() === "") {
            erori.push("Selectează data nașterii.");
            $birthday.css('border', '2px solid red');
        }

        // jQuery .val() pe un select multiple returnează un array (sau null)
        if (!$genuri.val() || $genuri.val().length === 0) {
            erori.push("Alege cel puțin un gen.");
            $genuri.css('border', '2px solid red');
        }

        // Verificăm dacă există cel puțin un checkbox bifat
        if ($momente.filter(':checked').length === 0) {
            erori.push("Alege cel puțin un moment al zilei.");
        }

        if (erori.length > 0) {
            //preventDefault ii zice browserului
            //sa nu faca actiunea default care in acest context
            //ar fi sa trimita formularul cu date eronate 
            //si sa dea refresh la pagina

            //in acest fel utilizatorul vede ce a gresit
            event.preventDefault();
            alert("Erori Nolan:\n" + erori.join("\n"));
            return false;
        }
        return true;
    };

    // --- 4. Validare Ridley ---
    window.valideazaRidley = function(event) {
        const $inputs = $('#nume, #birthday, #varsta, #genuri, #mesaj, #judet, #localitate');
        resetErrors($inputs);
        
        let erori = [];
        const $nume = $('#nume'), $birthday = $('#birthday'), $varsta = $('#varsta'), 
              $mesaj = $('#mesaj'), $judet = $('#judet'), $localitate = $('#localitate');

        // 1. Validare Nume (Litere)
        if ($.trim($nume.val()) === "" || !numeRegex.test($nume.val())) {
            erori.push("Nume invalid.");
            $nume.css('border', '2px solid red');
        }

        // 2. Validare corelație Birthday - Varsta
        if ($birthday.val() === "") {
            erori.push("Data nașterii lipsește.");
            $birthday.css('border', '2px solid red');
        } else {
            // Verificare corelație (calcul scurt)
            const dn = new Date($birthday.val());
            const acum = new Date();
            let vCalc = acum.getFullYear() - dn.getFullYear();
            if (acum.getMonth() < dn.getMonth() || (acum.getMonth() === dn.getMonth() && acum.getDate() < dn.getDate())) vCalc--;
            
            if (parseInt($varsta.val()) !== vCalc) {
                erori.push("Vârsta nu corespunde!");
                $varsta.css('border', '2px solid red');
            }
        }

        // 3. Validare Textarea (obligatoriu)
        if ($.trim($mesaj.val()) === "") {
            erori.push("Completează motivul.");
            $mesaj.css('border', '2px solid red');
        }

          // 4.Validare Judet
        if ($judet.val() === "") {
            erori.push("Alege un județ.");
            $judet.css('border', '2px solid red');
        }

            // 5.Validare Localitate
        if ($localitate.val() === "") {
            erori.push("Alege o localitate.");
            $localitate.css('border', '2px solid red');
        }

        if (erori.length > 0) {
            event.preventDefault();
            alert("Erori Ridley:\n" + erori.join("\n"));
            return false;
        }
        return true;
    };
});