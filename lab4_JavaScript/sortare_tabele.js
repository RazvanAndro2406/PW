const dateFilme = [
    { titlu: "Inception", an: 2010, buget: 160, boxOffice: 836 },
    { titlu: "Interstellar", an: 2014, buget: 165, boxOffice: 701 },
    { titlu: "Gladiator", an: 2000, buget: 103, boxOffice: 460 },
    { titlu: "The Dark Knight", an: 2008, buget: 185, boxOffice: 1006 },
    { titlu: "Oppenheimer", an: 2023, buget: 100, boxOffice: 960 }
];


let sortDirection = 1; // 1 pentru ASC, -1 pentru DESC
let currentSortCol = '';

function genereazaTabelClasic(data) {
    let html = `<table class="tabel-dinamic">
        <thead>
            <tr>
                <th class="sortable-header ${currentSortCol === 'titlu' ? 'active-sort ' + (sortDirection === 1 ? 'sort-asc' : 'sort-desc') : ''}" onclick="sorteaza('titlu', 'clasic')">Titlu</th>
                <th class="sortable-header ${currentSortCol === 'an' ? 'active-sort ' + (sortDirection === 1 ? 'sort-asc' : 'sort-desc') : ''}" onclick="sorteaza('an', 'clasic')">An</th>
                <th class="sortable-header ${currentSortCol === 'buget' ? 'active-sort ' + (sortDirection === 1 ? 'sort-asc' : 'sort-desc') : ''}" onclick="sorteaza('buget', 'clasic')">Buget ($M)</th>
                <th class="sortable-header ${currentSortCol === 'boxOffice' ? 'active-sort ' + (sortDirection === 1 ? 'sort-asc' : 'sort-desc') : ''}" onclick="sorteaza('boxOffice', 'clasic')">Box Office ($M)</th>
            </tr>
        </thead>
        <tbody>`;
    
    data.forEach(film => {
        html += `<tr>
            <td>${film.titlu}</td>
            <td>${film.an}</td>
            <td>${film.buget}</td>
            <td>${film.boxOffice}</td>
        </tr>`;
    });
    html += '</tbody></table>';
    document.getElementById('container-tabel-clasic').innerHTML = html;
}

function genereazaTabelVertical(data) {
    const coloane = ['titlu', 'an', 'buget', 'boxOffice'];
    const labeluri = ['Titlu', 'An Lansare', 'Buget ($M)', 'Box Office ($M)'];
    
    let html = `<table class="tabel-dinamic">`;
    
    coloane.forEach((col, index) => {
        html += `<tr>
            <th class="sortable-header ${currentSortCol === col ? 'active-sort ' + (sortDirection === 1 ? 'sort-asc' : 'sort-desc') : ''}" 
                onclick="sorteaza('${col}', 'vertical')">${labeluri[index]}</th>`;
        
        data.forEach(film => {
            html += `<td>${film[col]}</td>`;
        });
        html += `</tr>`;
    });
    
    html += `</table>`;
    document.getElementById('container-tabel-vertical').innerHTML = html;
}

function sorteaza(coloana, tip) {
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

// Initializare
window.onload = () => {
    genereazaTabelClasic(dateFilme);
    genereazaTabelVertical(dateFilme);
};