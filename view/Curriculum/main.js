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



$.ajax({
    method: "POST",
    url: "GetUserCV",
    success: function (response) {
        switch (response) {
            case "UnExist":
                window.location = "CreateCV";
                break;
                
            case "error":
                $('#cvcontainer').html("Error al intentar generar el PDF");
                break;

            default:
                const ahora = new Date();
                const fecha = ahora.toLocaleDateString('es-ES');
                
                $('#downloadcv').attr("download", "Currirulum - "+ fecha + ".pdf");
                $('#downloadcv').attr("href", "data:application/pdf;base64," + response);

                var byteCharacters = atob(response);
                var byteNumbers = new Array(byteCharacters.length);
                for (var i = 0; i < byteCharacters.length; i++) {
                    byteNumbers[i] = byteCharacters.charCodeAt(i);
                }
                var byteArray = new Uint8Array(byteNumbers);
                var blob = new Blob([byteArray], { type: 'application/pdf' });
                var url = URL.createObjectURL(blob);
                $('#cvcontainer').html('<object data="' + url + '" type="application/pdf" width="100%" height="100%"></object>');

                break;
        }
    }
})