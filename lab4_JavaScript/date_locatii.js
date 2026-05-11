const dateJudete = {
    "Bihor": ["Oradea", "Beius", "Stei"],
    "Cluj": ["Cluj-Napoca"],
    "Timis": ["Timisoara"],
    "Iasi": ["Iasi"],
    "Brasov": ["Brasov"]
};

document.addEventListener('DOMContentLoaded', () => {
    const selectJudet = document.getElementById('judet');
    const selectLocalitate = document.getElementById('localitate');

    if (selectJudet && selectLocalitate) {
        selectJudet.addEventListener('change', function() {
            const judetSelectat = this.value;

            // Curățăm lista actuală de localități
            selectLocalitate.innerHTML = '<option value="">-- Selectează Localitate --</option>';

            if (judetSelectat && dateJudete[judetSelectat]) {
                // Activăm select-ul de localități
                selectLocalitate.disabled = false;

                // Populăm cu datele din obiectul JSON
                dateJudete[judetSelectat].forEach(oras => {
                    const optiune = document.createElement('option');
                    optiune.value = oras.toLowerCase();
                    optiune.textContent = oras;
                    selectLocalitate.appendChild(optiune);
                });
            } else {
                // Dacă nu e selectat niciun județ, dezactivăm al doilea select
                selectLocalitate.disabled = true;
            }
        });
    }
});