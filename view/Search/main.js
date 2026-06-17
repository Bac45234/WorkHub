
var filtro = new URLSearchParams(location.search).get('fl');

$('.container h1').text("Resultados de "+filtro);

$.ajax({
    method: "POST",
    url: "Search",
    data: { filtro: filtro},
    success: function(response){
        if(response == ""){
            $('#Empleos').html("<h4 class='text-center my-5'>Sin resultados</h4>");
            return;
        }
        $('#Empleos').html(response);
    }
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