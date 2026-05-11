$(function() {
    const dateJudete = {
        "Bihor": ["Oradea", "Beius", "Stei"],
        "Cluj": ["Cluj-Napoca"],
        "Timis": ["Timisoara"],
        "Iasi": ["Iasi"],
        "Brasov": ["Brasov"]
    };


    const $selectJudet = $('#judet');
    const $selectLocalitate = $('#localitate');

    $selectJudet.on('change', function() {
        const judetSelectat = $(this).val();

        $selectLocalitate.empty().append('<option value="">-- Selectează Localitate --</option>');

        if (judetSelectat && dateJudete[judetSelectat]) {
            
            $selectLocalitate.prop('disabled', false);

            // Iterăm prin array-ul de orașe folosind utilitarul $.each din jQuery
            $.each(dateJudete[judetSelectat], function(index, oras) {
                $('<option>', {
                    value: oras.toLowerCase(),
                    text: oras
                }).appendTo($selectLocalitate);
            });
        } else {
            // Dezactivăm select-ul dacă nu există selecție validă
            $selectLocalitate.prop('disabled', true);
        }
    });
});