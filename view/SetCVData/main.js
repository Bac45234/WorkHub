$.ajax({
    method: "POST",
    url: "GetCVData",
    success: function (response) {
        if (response == "error" || response == "UnExist") {
            return;
        }

        var data = JSON.parse(response)

        if (data['AboutMe'] == "") {
            return;
        }

        $('#ImgFoto').attr("src", "data:image/*;base64," + data['Foto']);
        $('#aboutme').val(data['AboutMe']);
        $('#contact-tel').val(data['Contacto'][0]);
        $('#contact-email').val(data['Contacto'][1]);

        let lenguajes = data['Idiomas'];
        $('#first-lenguaje').val(lenguajes[0]['idioma']);
        $('#first-level').val(lenguajes[0]['nivel']);

        for (let l = 1; l < lenguajes.length; l++) {
            $('#lenguages').append(
                '<div class="d-flex">' +
                    '<input type="text" name="idiomas[]" class="m-1" placeholder="Idiomas" value="'+lenguajes[l]['idioma'] +'">' +
                    '<select name="idiomas[]" class="m-1" id="lenguaje-'+l+'">' +
                        '<option value="Basico">Basico</option>' +
                        '<option value="Intermedio">Intermedio</option>' +
                        '<option value="Avanzado">Avanzado</option>' +
                    '</select>' +
                '</div>'
            )
            $('#lenguaje-'+l).val(lenguajes[l]['nivel'])
        }

        $('#educacion-nivel').val(data['Educacion'][0]);
        $('#educacion-location').val(data['Educacion'][1]);
        $('#educacion-year').val(data['Educacion'][2]);
        $('#experiens-puesto').val(data['ExperienciaLaboral'][0]);
        $('#experiens-empresa').val(data['ExperienciaLaboral'][1]);
        $('#experiens-year').val(data['ExperienciaLaboral'][2]);

        let referencias = data['Referencias'];
        $('#first-name').val(referencias[0]['nombre']);
        $('#first-phone').val(referencias[0]['tel']);

        for (let r = 1; r < referencias.length; r++) {
            $('#references').append(
                '<div class="d-flex">' +
                    '<input type="text" name="referencias[]" class="m-1" placeholder="Nombre persona" value="'+ referencias[r]['nombre'] +'">' +
                    '<input type="tel" name="referencias[]" class="m-1" placeholder="Tel: xxxx xxxx" value="'+ referencias[r]['tel'] +'" maxlength="9" pattern="[0-9]{4} [0-9]{4}"' +
                '</div>'
            )
        }
    }
})



$('#frm').on('submit', function (event) {

    event.preventDefault()

    var form = $(this)[0]
    var data = new FormData(form)

    $.ajax({
        method: 'POST',
        url: 'SetCVData',
        data: data,
        enctype: 'multipart/form-data',
        processData: false,
        contentType: false,
        cache: false,
        success: function (response) {

            var data = JSON.parse(response)

            var status = data.status
            var returned = data.returned

            if (status) {
                Swal.fire({
                    title: "Hecho",
                    text: "Tu curriculum se ha actualizado exitosamente!",
                    icon: "success"
                }).then(() => {
                    window.location = "./"
                })
            } else {
                Swal.fire({
                    title: "No se puedo crear el curriculum",
                    text: returned,
                    icon: "error"
                });
            }
        }
    })
})


$('#add-lenguage').on('click', function () {
    $('#lenguages').append(
        '<div class="d-flex">' +
            '<input type="text" name="idiomas[]" class="m-1" placeholder="Idiomas">' +
            '<select name="idiomas[]" class="m-1">' +
                '<option value="Basico">Basico</option>' +
                '<option value="Intermedio">Intermedio</option>' +
                '<option value="Avanzado">Avanzado</option>' +
            '</select>' +
        '</div>'
    )
})

$('#add-reference').on('click', function () {
    $('#references').append(
        '<div class="d-flex">' +
            '<input type="text" name="referencias[]" class="m-1" placeholder="Nombre persona">' +
            '<input type="tel" name="referencias[]" class="m-1" placeholder="Tel: xxxx xxxx"  maxlength="9" pattern="[0-9]{4} [0-9]{4}"' +
        '</div>'
    )
})

$('#urlFoto').on('change', function () {
    let file = document.getElementById("urlFoto");

    const reader = new FileReader();
    reader.addEventListener('load', (event) => {
        $('#ImgFoto').attr('src', event.target.result)
    });

    reader.readAsDataURL(file.files[0]);
})