
var company = new URLSearchParams(location.search).get('cn');

if (company == null | company == "") {
    window.location = "./";
}

fetch('ClientData/CompanysData.json')
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok ' + response.statusText);
        }
        return response.json();
    })
    .then(data => {

        try {
            $('#NameCompany').html(data[company]['Nombre']);
            $('#AboutCompany').html(data[company]['Descripcion']);

            var Anuncios = data[company]['Anuncios'];
            var Anuncio;
            for (let i = 1; i <= Anuncios; i++) {
                Anuncio = '<div class="col-md-auto"><img src="img/anuncios/' + company + '-' + i + '.webp" alt="Anuncio" class="img-thumbnail"></div>';
                $('#Anuncios').append(Anuncio);
            }

            var Empleos = data[company]['Empleos'];
            if (Empleos.length == 0) {
                $('#Empleos').html('Ninguna oferta de trabajo displonible por el momento…');
                return;
            }
            var Empleo;
            for (let i = 0; i < Empleos.length; i++) {
                Empleo =
                    '<div class="accordion-item">' +
                        '<h2 class="accordion-header">' +
                        '<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#Empleo-' + i + '">' + Empleos[i]['Titulo'] + '</button>' +
                        '</h2>' +
                        '<div id="Empleo-' + i + '" class="accordion-collapse collapse" data-bs-parent="#Empleos">' +
                            '<div class="accordion-body">' +
                                '<div class="mb-3"><i class="fa-solid fa-location-dot"></i> ' + Empleos[i]['Ubicacion'] + '</div>' +
                                '<div class="mb-3"><i class="fa-solid fa-business-time"></i> ' + Empleos[i]['Jornada'] + '</div>' +
                                '<div class="mb-4"><i class="fa-solid fa-dumbbell"></i> ' + Empleos[i]['Aptitudes'] + '</div>' +
                                '<div class="mb-4">' +
                                    '<h5>Requisitos</h5>';
                                    var Requisito = Empleos[i]['Requisitos'];
                                    for (let r = 0; r < Requisito.length; r++) {
                                        Empleo += "- " + Requisito[r] + "<br>";
                                    }
                Empleo +=
                                '</div>' +
                                '<div class="mb-2">' +
                                    '<h5>Ofrecemos</h5>';
                                    var Ofrecemos = Empleos[i]['Ofrecemos'];
                                    for (let o = 0; o < Ofrecemos.length; o++) {
                                        Empleo += "- " + Ofrecemos[o] + "<br>";
                                    }
                Empleo +=
                                '</div>' +
                                '<button type="button" class="btn btn-dark mt-3" onclick="SaveWork(`' + company + '`, ' + i + ')">Solicitar empleo</button>' +
                            '</div>' +
                        '</div>' +
                    '</div>';

                $('#Empleos').append(Empleo);
            }

        } catch (error) {
            window.location = "./";
        }

    })
    .catch(error => {
        console.error('Hubo un problema con la solicitud Fetch:', error);
    });

$('#btncomment').on('click', function(){
    var comment =  $('#comment').val()
    if (comment == "") {
        Swal.mixin({
            toast: true,
            position: "bottom-end",
        }).fire({
            icon: "info",
            title: "No es posible ingresar un comentario vacio"
        });
        return;
    }

    var stars = 0;
    for (let i = 1; i <= 5; i++) {
        if($('#star'+i).hasClass('fa-solid')){
            stars ++;
        }
    }

    $.ajax({
        method: "POST",
        url: "SendComment",
        data: {
            company: company,
            comment: comment,
            stars: stars
        },
        success: function(response){
            if (response == "tolog") {
                window.location = "SingIn";
                return;
            }

            if (response == 1) {
                Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                }).fire({
                    icon: "success",
                    title: "Su comentario fue enviado"
                });
            }else{
                Swal.mixin({
                    toast: true,
                    position: "center",
                }).fire({
                    icon: "error",
                    title: "Su comentario no se pudo enviar, intente mas tarde"
                });
            }
        }
    })
})

function SaveWork(Company, indice) {
    Swal.fire({
        text: "Esta seguro de querer aplicar para este empleo?",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si, estoy seguro"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                method: "POST",
                url: "Company",
                data: {
                    company: Company,
                    index: indice
                },
                beforeSend: function(){
                    Swal.fire({
                        allowOutsideClick: false,
                        title: "Enviando solicitud...",
                        html: "Puede visualizar sus trabajos solicitados llendo al menu de usuarios en 'Trabajos solicitados'",
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });
                },
                success: function (response) {
                    switch (response) {
                        case "1":
                            Swal.fire({
                                title: "Hecho!",
                                text: "Tu aplicacion para este trabajo se ha realizado con exito",
                                icon: "success"
                            })
                            break;

                        case "tolog":
                            window.location = "SingIn";
                            break;

                        default:
                            Swal.fire({
                                text: response,
                                icon: "warning"
                            })
                            break;
                    }
                }
            })
        }
    })
}



$('#star1').on('click', function () {
    $(this).addClass('fa-solid')
    $('#star2').removeClass('fa-solid')
    $('#star3').removeClass('fa-solid')
    $('#star4').removeClass('fa-solid')
    $('#star5').removeClass('fa-solid')
})

$('#star2').on('click', function () {
    $('#star1').addClass('fa-solid')
    $(this).addClass('fa-solid')
    $('#star3').removeClass('fa-solid')
    $('#star4').removeClass('fa-solid')
    $('#star5').removeClass('fa-solid')
})

$('#star3').on('click', function () {
    $('#star1').addClass('fa-solid')
    $('#star2').addClass('fa-solid')
    $(this).addClass('fa-solid')
    $('#star4').removeClass('fa-solid')
    $('#star5').removeClass('fa-solid')
})

$('#star4').on('click', function () {
    $('#star1').addClass('fa-solid')
    $('#star2').addClass('fa-solid')
    $('#star3').addClass('fa-solid')
    $(this).addClass('fa-solid')
    $('#star5').removeClass('fa-solid')
})

$('#star5').on('click', function () {
    $('#star1').addClass('fa-solid')
    $('#star2').addClass('fa-solid')
    $('#star3').addClass('fa-solid')
    $('#star4').addClass('fa-solid')
    $(this).addClass('fa-solid')
})