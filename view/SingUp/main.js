
$('#frm').on('submit', function (event) {

    event.preventDefault()

    var form = $(this)[0]
    var data = new FormData(form)

    $.ajax({
        method: 'POST',
        url: 'SingUp',
        data: data,
        processData: false,
        contentType: false,
        success: function (response) {

            var data = JSON.parse(response)
            var status = data.status;
            
            if (status) {
                
                Swal.fire({
                    title: "Hecho",
                    text: "Se ha registrado exitosamente!",
                    icon: "success"
                }).then(() => {
                    window.location = "./SetCVData"
                })
            } else {
                
                var returned = data.returned

                Swal.fire({
                    title: "No pudimos registrarlo debido a un error",
                    text: returned,
                    icon: "error"
                });
            }
        }
    })
})

$('#contra').on('input', Verificar_contrasena)
$('#verify_contra').on('input', Verificar_contrasena)

function Verificar_contrasena() {

    var contra = $('#contra').val()
    var verify_contra = $('#verify_contra').val()

    if (contra == verify_contra & contra != "") {
        $(".btn-submit").prop("disabled", false);

        $('.fa-square-check').show()
        $('.fa-square-xmark').hide()

        setTimeout(() => {
            $('.fa-square-check').fadeOut()
        }, "1200");
    } else {
        $(".btn-submit").prop("disabled", true);

        $('.fa-square-check').hide()
        $('.fa-square-xmark').show()

    }
}