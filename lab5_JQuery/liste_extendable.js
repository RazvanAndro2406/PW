$(function() {
    // Selectez elementele cu clasa 'expandable'
    $('.expandable').on('click', function(e) {
        
        /* În jQuery, verificăm dacă click-ul a fost pe elementul listă 
           sau pe descendenții săi imediați (span, strong), 
           evitând declanșarea când se dă click pe sublista deja deschisă.
        */
        if ($(e.target).closest('ul').get(0) !== $(this).find('ul').get(0)) {
            
            // 1. Toggle clasa pentru styling (de ex. pentru a roti o săgeată din CSS)
            $(this).toggleClass('is-expanded');

            $(this).children('ul').slideToggle(300);
            $(this).siblings('.expandable').removeClass('is-expanded').children('ul').slideUp(300);
        }
    });
});