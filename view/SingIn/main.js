
$("#frm").on('submit', function(event){

    event.preventDefault();

    var form = $(this)[0]
    var data = new FormData(form)

    $.ajax({
        method: "POST",
        url: "SingIn",
        data: data,
        processData: false,
        contentType: false,
        success: function(response){

            if (response == 1) {
                window.location = "./"
            } else {
                Swal.fire({
                    title: "El usuario o la contraseña son incorrectos",
                    text: "Por favor vuelva a intentar",
                    icon: "error"
                });
            }
        }
    })

})


var visibility = false
$('form i').on('click', function () {

    if (visibility) {
        $("#contra").attr("type", "password")

        $('.fa-eye').show()
        $('.fa-eye-slash').hide()

        visibility = false
    } else {
        $("#contra").attr("type", "text")

        $('.fa-eye').hide()
        $('.fa-eye-slash').show()

        visibility = true
    }
})