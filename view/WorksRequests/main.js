$.ajax({
    method: "POST",
    url: "WorksRequests",
    success: function(response){
        if(response){
            $('#Empleos').html(response);
        }else{
            $('#Empleos').html("<h3 class='text-center my-5'>Sin empleos solicitados por el momento</h3>");
        }
    }
})