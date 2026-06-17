// Inicio de despliege de navbar
let element = document.querySelector('#Scroll_header');

let observerCallback = (entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            $('#Menu_navbar').css({
                "position": "absolute",
                "background-color": "unset",
                "border-bottom": "unset"
            })
        } else {
            $('#Menu_navbar').css("display", "none")
            $('#Menu_navbar').slideDown("fast")
            $('#Menu_navbar').css({
                "position": "fixed",
                "background-color": "black",
                "border-bottom": "1px solid gray"
            })
        }
    });
};

let observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0
};

let observer = new IntersectionObserver(observerCallback, observerOptions);

observer.observe(element);
// Final de despliege de navbar



// Inicio de actividad de la barra de busqueda
$('#Search_Panel').on('shown.bs.offcanvas', function () {
    $(this).on('keydown', function (event) {

        var Buscar = $('#SearchParam').val()
        if (event.key === 'Enter' && Buscar != "") {
            window.location = "Search?fl="+Buscar;
        }
    });
});

$('#Search_Panel').on('hidden.bs.offcanvas', function () {
    $(this).off('keydown');
});
// Final de actividad de la barra de busqueda