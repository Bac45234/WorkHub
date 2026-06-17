
var email = localStorage.getItem("email")

let params = new URLSearchParams(location.search);
var st = params.get('st');

if (email == null & st == "RenewPassword") {
    window.location = "./ResetPassword?st=SetEmail"
}

if (st == "SetEmail") {

    localStorage.clear()

    function Action() {

        email = $('#email').val()
        localStorage.setItem("email", email);
        window.location = "./ResetPassword?st=RenewPassword"

    }

}

if (st == "RenewPassword") {

    // localStorage.clear()
    $('strong').html(email)
    
    // Start Timer
    var countdownDuration;
    function updateTimer() {
        let minutes = Math.floor(countdownDuration / 60);
        let seconds = countdownDuration % 60;

        seconds = seconds < 10 ? '0' + seconds : seconds;
        
        $('t').html(minutes + ":" + seconds + " minutos");
        
        countdownDuration--;
        
        if (countdownDuration < 0) {
            clearInterval(timerInterval);
            $.ajax({
                method: "POST",
                url: "ResetPassword/SetInvalid"
            })
            $('#ReenviarCod').fadeIn()
            $('#ReenviarCod').on('click', SendEmail)

        }
    }
    // End Timer
    var timerInterval;
    
    SendEmail()

    function SendEmail() {
        
        $.ajax({
            method: "POST",
            url: "ResetPassword/Send",
            data: { email: email }
        })

        clearInterval(timerInterval);
        countdownDuration = 10 * 60;
        timerInterval = setInterval(updateTimer, 1000)
        updateTimer()
        $('#ReenviarCod').fadeOut()
    }

    function Action() {

        $code = $('#reset-code').val()
        $contrasena = $('#new-password').val()
        $cfmcontra = $('#confirm-password').val()

        if ($contrasena == $cfmcontra) {
            $.ajax({
                method: "POST",
                url: "ResetPassword/Verify",
                data: {
                    code: $code,
                    NewContra: $contrasena
                },
                success: function (response) {
                    if (response != "InvalidCode") {
                        localStorage.clear()
                        Swal.fire({
                            title: "Hecho!",
                            text: "Su contraseña se actualizo correctamente",
                            icon: "success"
                        }).then(() => {
                            window.location = "SingIn"
                        });
                    } else {
                        Swal.fire({
                            text: "El código de verificación que ingreso es invalido",
                            icon: "error"
                        });
                    }
                }
            })
        }

    }

    var visibility = false
    $('form i').on('click', function () {

        if (visibility) {
            $("#new-password").attr("type", "password")
            $("#confirm-password").attr("type", "password")

            $('.fa-eye').show()
            $('.fa-eye-slash').hide()

            visibility = false
        } else {
            $("#new-password").attr("type", "text")
            $("#confirm-password").attr("type", "text")

            $('.fa-eye').hide()
            $('.fa-eye-slash').show()

            visibility = true
        }
    })

}


$('#frm').on('submit', function (event) {
    event.preventDefault();

    Action();
})