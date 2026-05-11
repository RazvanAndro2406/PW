document.addEventListener('DOMContentLoaded', () => {
    // Selectăm toate elementele care au clasa 'expandable'
    const expandableItems = document.querySelectorAll('.expandable');

    expandableItems.forEach(item => {
        // Adăugăm ascultător de eveniment pe fiecare element din listă
        item.addEventListener('click', function(e) {
            // Ne asigurăm că click-ul s-a dat pe părinte, nu pe elementele din interiorul sublistei
            if (e.target === this || e.target.tagName === 'SPAN' || e.target.tagName === 'STRONG') {
                // Toggle la clasa 'is-expanded'
                /* 6. .classList.toggle('is-expanded'):
                   Aceasta este "magia". Dacă elementul NU are clasa 'is-expanded', o adaugă. 
                   Dacă O ARE deja, o scoate. */
                this.classList.toggle('is-expanded');
            }
        });
    });
});