$(document).ready(function(){
    $("#btn_submit").click(function(){
        console.log("hola mundo")
        toastr["success"]("Successful upload", "review has been added")
    });
    toastr.options = {
        "progressBar": true,
        "positionClass": "toast-top-right",
        "showDuration": "300",
        "hideDuration": "1000",
    }
});

