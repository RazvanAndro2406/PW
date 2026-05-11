$(function() {
    const dateFilme = [
        { titlu: "Inception", an: 2010, buget: 160, boxOffice: 836 },
        { titlu: "Interstellar", an: 2014, buget: 165, boxOffice: 701 },
        { titlu: "Gladiator", an: 2000, buget: 103, boxOffice: 460 },
        { titlu: "The Dark Knight", an: 2008, buget: 185, boxOffice: 1006 },
        { titlu: "Oppenheimer", an: 2023, buget: 100, boxOffice: 960 }
    ];

    let sortDirection = 1; // 1 pentru ASC, -1 pentru DESC
    let currentSortCol = '';

    // Metodă pentru a obține clasa CSS de sortare
    function getSortClass(col) {
        if (currentSortCol !== col) return '';
        return 'active-sort ' + (sortDirection === 1 ? 'sort-asc' : 'sort-desc');
    }

    function genereazaTabelClasic(data) {
        const $container = $('#container-tabel-clasic');
        $container.empty(); // Curata containerul

        let html = `
            <table class="tabel-dinamic">
                <thead>
                    <tr>
                        <th class="sortable-header ${getSortClass('titlu')}" data-col="titlu">Titlu</th>
                        <th class="sortable-header ${getSortClass('an')}" data-col="an">An</th>
                        <th class="sortable-header ${getSortClass('buget')}" data-col="buget">Buget ($M)</th>
                        <th class="sortable-header ${getSortClass('boxOffice')}" data-col="boxOffice">Box Office ($M)</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>`;

        const $tabel = $(html);
        const $tbody = $tabel.find('tbody');

        $.each(data, function(i, film) {
            $tbody.append(`
                <tr>
                    <td>${film.titlu}</td>
                    <td>${film.an}</td>
                    <td>${film.buget}</td>
                    <td>${film.boxOffice}</td>
                </tr>`);
        });

        $container.append($tabel);
    }

    function genereazaTabelVertical(data) {
        const $container = $('#container-tabel-vertical');
        $container.empty();

        const coloane = ['titlu', 'an', 'buget', 'boxOffice'];
        const labeluri = ['Titlu', 'An Lansare', 'Buget ($M)', 'Box Office ($M)'];
        
        const $tabel = $('<table class="tabel-dinamic"></table>');
        
        $.each(coloane, function(index, col) {
            const $tr = $('<tr></tr>');
            $tr.append(`<th class="sortable-header ${getSortClass(col)}" data-col="${col}">${labeluri[index]}</th>`);
            
            $.each(data, function(i, film) {
                $tr.append(`<td>${film[col]}</td>`);
            });
            
            $tabel.append($tr);
        });
        
        $container.append($tabel);
    }

    function executaSortare(coloana) {
        if (currentSortCol === coloana) {
            sortDirection *= -1;
        } else {
            currentSortCol = coloana;
            sortDirection = 1;
        }

        dateFilme.sort((a, b) => {
            let valA = a[coloana];
            let valB = b[coloana];
            
            if (typeof valA === 'string') {
                return valA.localeCompare(valB) * sortDirection;
            }
            return (valA - valB) * sortDirection;
        });

        genereazaTabelClasic(dateFilme);
        genereazaTabelVertical(dateFilme);
    }

    $(document).on('click', '.sortable-header', function() {
        const coloana = $(this).data('col');
        executaSortare(coloana);
    });

    // Initializare
    genereazaTabelClasic(dateFilme);
    genereazaTabelVertical(dateFilme);
});