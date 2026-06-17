// Inicio de despliege de navbar
let element = document.querySelector('#Banner');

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
    rootMargin: '-500px 0px',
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
            window.location = "Search?fl=" + Buscar;
        }
    });
});

$('#Search_Panel').on('hidden.bs.offcanvas', function () {
    $(this).off('keydown');
});
// Final de actividad de la barra de busqueda


new Swiper('.icons-slider', {
    loop: true,
    autoplay: {
        delay: 0,
        pauseOnMouseEnter: true,
        disableOnInteraction: false,
    },
    speed: 3000,
    slidesPerView: 2,
    breakpoints: {
        700: {
            slidesPerView: 5
        },
    },
})

$.ajax({
    method: "POST",
    url: "GetComments",
    success: function (response) {
        if (response == "error") {
            $(".reviw-container").html("");
            return;
        } else if (response == "Sin reseñas por el momento") {
            $(".reviw-container").html(
                "<h4 class='text-center'>Reseñas</h4>" +
                "<h5 class='my-5'>" + response + "<h5>"
            );
            return;
        }


        $('.review-slider .swiper-wrapper').html(response)
    }
})

// Inicio de configuracion de carrusel
setTimeout(() => {
    new Swiper('.review-slider', {
        loop: true,
        allowTouchMove: false,
        centeredSlides: true,
        effect: "coverflow",
        coverflowEffect: {
            rotate: 0,
            depth: 200,
            stretch: 30,
            modifier: 1,
            scale: 1,
            slideShadows: true,
        },
        pagination: {
            el: '.swiper-pagination',
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        slidesPerView: 2,
        breakpoints: {
            700: {
                slidesPerView: 4
            },
        },
    })
}, 1000);
// Final de configuracion de carrusel