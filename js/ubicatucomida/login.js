function verificarUsuario()
{
    var nickname = $('#nickname').val();
    var contrasena = $('#password').val();
    var recuerdame = $('#remember').is(':checked');
    var validado = true;
    var activar = false;
    var id = 0;
    $("#mensaje").remove();
    if(!nickname)
    {
        validado = false;
        incorrectos("nickname", "Agrega tu nombre de usuario");
    }
    else
        correctos("nickname");
    if(!contrasena)
    {
        validado = false;
        incorrectos("password", "Agrega tu contraseña");
    }
    else
        correctos("password");
    if(validado)
    {
        $('.loading2').fadeIn();
        $.ajax({
            url: base_url+'login/verificar/',
            type: 'POST',
            dataType: 'JSON',
            data: {
                nickname : nickname,
                contrasena : contrasena,
                recuerdame : recuerdame
            },
        })
        .done(function(data)
        {
            if(data.status == 'NO')
            {
                $("#input_usuario").removeClass('has-success');
                $("#input_contra").removeClass('has-success');
                $("#nickname").focus();
                $('#ponermensaje').parent().append('<div id="mensaje" class="alert alert-danger alert-dismissable col-md-6 col-md-offset-3"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> usuario y/o contraseña incorrecta</div>');
            }
            else if(data.status == 'OK' && data.estado == "3")
                window.location.href = base_url+"panel/";
            else if(data.status == 'OK' && data.estado == "1")
                AsyncConfirmYesNo(data.id, "Cuenta inactiva", "¿Seguro que quieres reactivar tu cuenta?", "Activar cuenta", 1);
        })
        .fail(function(data) {
            $('#ponermensaje').parent().append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
        })
        .always(function() {
            $('.loading2').fadeOut();
        });
    }
}

function miFuncionLogin() {
    $.ajax({
        url: base_url+'/login/activar/',
        type: 'POST',
        dataType: 'JSON',
        data: {id: id},
    })
    .done(function(data)
    {
        if(data.status=="OK")
            $('#ponermensaje').parent().append('<div id="mensaje" class="alert alert-success alert-dismissable col-md-6 col-md-offset-3"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Éxito</strong> usuario activado</div>');
        else if(data.status=="NO")
            $('#ponermensaje').parent().append('<div id="mensaje" class="alert alert-success alert-dismissable col-md-6 col-md-offset-3"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Error</strong> usuario no activado</div>');
    })
    .fail(function() {
        $('#ponermensaje').parent().append('<div id="mensaje" class="alert alert-danger alert-dismissable col-md-6 col-md-offset-3"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
    });
}