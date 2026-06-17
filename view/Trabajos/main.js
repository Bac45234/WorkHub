fetch('ClientData/CompanysData.json')
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok ' + response.statusText);
        }
        return response.json();
    })
    .then(data => {

        try {

            const keys = Object.keys(data);

            var work = 0;
            for (let c = 0; c < keys.length; c++) {
                const key = keys[c];
                const company = data[key];

                var Empleos = company['Empleos'];
                var Empleo;
                for (let i = 0; i < Empleos.length; i++) {
                    Empleo =
                        '<div class="accordion-item">' +
                            '<h2 class="accordion-header">' +
                                '<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#Empleo-'+work+'">'+ Empleos[i]['Titulo'] +'</button>' +
                            '</h2>' +
                            '<div id="Empleo-'+work+'" class="accordion-collapse collapse" data-bs-parent="#Empleos">' +
                                '<div class="accordion-body">' +
                                    '<div class="mb-3"><h2 class="text-center">'+ key +'</h2></div>' +
                                    '<div class="mb-3"><i class="fa-solid fa-location-dot"></i> '+ Empleos[i]['Ubicacion'] +'</div>' +
                                    '<div class="mb-3"><i class="fa-solid fa-business-time"></i> '+ Empleos[i]['Jornada'] +'</div>' +
                                    '<div class="mb-4"><i class="fa-solid fa-dumbbell"></i> '+ Empleos[i]['Aptitudes'] +'</div>' +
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
                                    '<button type="button" class="btn btn-dark mt-3" onclick="SaveWork(`' + key + '`, ' + i + ')">Solicitar empleo</button>' +
                                '</div>' +
                            '</div>' +
                        '</div>';

                    $('#Empleos').append(Empleo);

                    work++;
                }
            }


        } catch (error) {
            window.location = "./";
        }

    })
    .catch(error => {
        console.error('Hubo un problema con la solicitud Fetch:', error);
    });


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