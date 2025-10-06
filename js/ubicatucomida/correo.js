function enviarCoreo()
{
    var nombre = $("#fname").val();
    var apellidos = $("#lname").val();
    var email = $("#cemail").val();
    var telefono = $("#phone").val();
    var mensaje = $("#message").val();
    var asunto = $("#asunto").val();
    var OKnombre = reTextoGral.test(nombre);
    var OKapellido = reTextoGral.test(apellidos);
    var OKcorreo = reCorreo.test(email);
    var OKtel = reTelefono.test(telefono);
    var validado = true;
    if(!mensaje)
    {
        validado = false;
        incorrectosCorreo('message', 'Agrega tu mensaje');
    }
    else
        correctosCorreo('message');
    if(!asunto)
    {
        validado = false;
        incorrectosCorreo('asunto', 'Agrega tu asunto');
    }
    else
        correctosCorreo('asunto');
    if(!telefono || !OKtel)
    {
        validado = false;
        incorrectosCorreo('phone', 'Agrega tu número de celular usando el siguiente ejemplo: (312)123-1234');
    }
    else
        correctosCorreo('phone');
    if(!email || !OKcorreo)
    {
        validado = false;
        incorrectosCorreo('cemail', 'Agrega tu correo electrónico usando el siguiente ejemplo: micorreo@correo.com');
    }
    else
        correctosCorreo('cemail');
    if(!apellidos || !OKapellido)
    {
        validado = false;
        incorrectosCorreo('lname', 'Agrega tu(s) apellido(s). Solo permitiendo letras y espacios en blanco');
    }
    else
        correctosCorreo('lname');
    if(!nombre || !OKnombre)
    {
        validado = false;
        incorrectosCorreo('fname', 'Agrega tu(s) nombre(s). Solo permitiendo letras y espacios en blanco');
    }
    else
        correctosCorreo('fname');
    if(validado)
    {
        $.ajax({
            url: base_url+'mail.php',
            type: 'POST',
            dataType: 'JSON',
            data:
            {
                nombre : nombre,
                apellidos : apellidos,
                email : email,
                telefono: telefono,
                asunto: asunto,
                mensaje : mensaje
            },
             async: false,
        })
        .done(function(data) {
            $('html, body').animate({scrollTop:0}, 1000);
            var confirm = $("#myModalContacto");
            confirm.modal('show');
            $("#btnOKcontact").off('click').click(function () {
                confirm.modal("hide");
                window.location.href = base_url;
            });
        })
        .fail(function() {
            $('html, body').animate({scrollTop:0}, 1000);
            var confirmarAlerta = $("#myModalContactoAlerta");
            confirmarAlerta.modal('show');
            $("#btnOKcontactAlerta").off('click').click(function () {
                confirm.modal("hide");
            });
        })
        .always(function() {
            console.log("complete");
        });
    }
}

function incorrectosCorreo(id_div, mensaje)
{
    $('#s_'+id_div).remove();
    $('#'+id_div).animate({scrollTop:0}, 1000);
    $('#'+id_div).focus();
    $('#'+id_div).parent().addClass('has-error');
    $('#'+id_div).parent().append('<label class="control-label has-error" id="s_'+id_div+'">'+mensaje+'</label>');
}

function correctosCorreo(id_div)
{
    $('#s_'+id_div).remove();
    $('#'+id_div).parent().removeClass('has-error');
}