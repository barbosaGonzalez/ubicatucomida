function guardarUsuario(quien, session)
{
    var nombre = $('#nombre').val();
    var apellidoPaterno = $('#apellido_paterno').val();
    var apellidoMaterno = $('#apellido_materno').val();
    var nick = $('#nick').val();
    var correo = $('#correo').val();
    var password = $('#password').val();
    var inputFileImage = document.getElementById('userfile');
    var file = inputFileImage.files[0];
    var domicilio = $('#domicilio').val();
    var colonia = $('#colonia').val();
    var ciudad = $('#ciudad').val();
    var telefono = $('#telefono').val();
    var tarjeta = $('#tarjeta').val();
    var OKcorreo = reCorreo.exec(correo);
    var OKtarjeta = reTarjeta.exec(tarjeta);
    var OKtelefono = reTelefono.exec(telefono);
    var OKnombre = reTextoGral.exec(nombre);
    var OKapppat = reTextoGral.exec(apellidoPaterno);
    var OKapmat = reTextoGral.exec(apellidoMaterno);
    var validado = true;
    if ((tarjeta) && (!OKtarjeta))
        incorrectos('tarjeta', 'Puedes o no agregar tu tarjeta, pero usa el siguiente ejemplo: 0000-1234-4321-0000');
    else
        correctos('tarjeta');
    if ((!correo) || (!OKcorreo))
    {
        validado = false;
        incorrectos('correo', 'Agrega tu correo usando el siguiente ejemplo: micorreo@correo.com');
    }
    else
        correctos('correo');
    if ((!telefono) || (!OKtelefono))
    {
        validado = false;
        incorrectos('telefono', 'Agrega tu telefono usando el siguiente ejemplo: (312)123-1234');
    }
    else
        correctos('telefono');
    if(!domicilio)
    {
        validado = false;
        incorrectos('domicilio', 'Agrega tu domicilio');
    }
    else
        correctos('domicilio');
    if(!colonia)
    {
        validado = false;
        incorrectos('colonia', 'Agrega tu colonia');
    }
    else
        correctos('colonia');
    if(!ciudad)
    {
        validado = false;
        incorrectos('ciudad', 'Agrega tu ciudad');
    }
    else
        correctos('ciudad');
    if(!password)
    {
        validado = false;
        incorrectos('password', 'Agrega tu contraseña');
    }
    else
        correctos('password');
    if(!nick)
    {
        validado = false;
        incorrectos('nick', 'Agrega tu nombre de usuario');
    }
    else
        correctos('nick');
    if(!apellidoMaterno || !OKapmat)
    {
        validado = false;
        incorrectos('apellido_materno', 'Agrega tu apellido materno. Solo permitiendo letras y espacios en blanco');
    }
    else
        correctos('apellido_materno');
    if(!apellidoPaterno || !OKapppat)
    {
        validado = false;
        incorrectos('apellido_paterno', 'Agrega tu apellido materno. Solo permitiendo letras y espacios en blanco');
    }
    else
        correctos('apellido_paterno');
    if(!nombre || !OKnombre)
    {
        validado = false;
        incorrectos('nombre', 'Agrega tu(s) nombre(s). Solo permitiendo letras y espacios en blanco');
    }
    else
        correctos('nombre');
    if ((validado))
    {
        var data = new FormData();
        if(file)
            data.append('userfile',file);
        data.append('nombre',nombre);
        data.append('nick',nick);
        data.append('password',password);
        data.append('apellidoPaterno',apellidoPaterno);
        data.append('apellidoMaterno',apellidoMaterno);
        data.append('correo',correo);
        data.append('colonia',colonia);
        data.append('ciudad',ciudad);
        data.append('tarjeta',tarjeta);
        data.append('domicilio',domicilio);
        data.append('telefono',telefono);
        $.ajax({
            url: base_url+'usuario/agregar/'+quien,
            type: 'POST',
            dataType: 'JSON',
            data: data,
            contentType:false,
            processData:false,
            cache:false
        })
        .done(function(data) 
        {
            if(data.status == 'NO')
                $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> no se pudo agregar el usuario</div>');
            else if(data.status == 'OK')
            {
                if(session)
                    window.location.href = base_url+"usuario/verusuarios/true/agregado";
                else
                    window.location.href = base_url+"panel/";
            }
        })
        .fail(function() {
            $('html, body').animate({scrollTop:0}, 1000);
            $('#ponermensaje').append('<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
        })
        .always(function() {
            console.log("complete");
        });
    }
}
function validarNick()
{
    var nickName = $('#nick').val();
    $('#nick').next().fadeIn();
    $.getJSON( base_url+'usuario/validarNick/'+nickName)
    .done(function( data ) {
        if(data.result=="1")
            incorrectos('nick', 'Este nombre de usuario ya esta ocupado');
        else
            correctos('nick');
    })
    .always(function(data) {
        $('#nick').next().fadeOut();
    });
}

function validarCorreo()
{
    var correo = $('#correo').val();
    $('#correo').next().fadeIn();
    $.getJSON( base_url+'usuario/validarCorreo/'+correo)
      .done(function( data ) {
         if(data.result=="1")
            incorrectos('correo', 'Este correo ya esta ocupado');
        else
            correctos('correo');
        })
        .always(function(data) {
            console.log("complete");
            $('#nick').next().fadeOut();
        });*/
}

function miFuncionRestaurantero() 
{ 
    $('#mensaje').remove();
        $.getJSON( base_url+'usuario/baja/'+id)
        .done(function( data ) {
            if(data.result=='OK')
            {
                $('#dataTables-example2').dataTable().fnDeleteRow('#'+id);
                $('#ponermensaje').append('<div id="mensaje" class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-check-circle"></i>  <strong>Restaurantero</strong> dado de baja con exito</div>');
            }
            if(data.status == 'NO')
                $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Restaurantero</strong> no dado de baja con exito</div>');
        })
        .fail(function(data) {
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
        });
    /*$.ajax({
        url: base_url+'usuario/baja/'+id,
        type: 'GET',
        dataType: 'JSON'
    })
    .done(function(data) {
        console.log(data);
        if(data.status == 'OK')
        {
            $('#dataTables-example2').dataTable().fnDeleteRow('#'+id)
            console.log("Entre");
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-check-circle"></i>  <strong>Restaurantero</strong> dado de baja con exito</div>');
        }
        if(data.status == 'NO')
        {
            console.log("Entre");
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Restaurantero</strong> no dado de baja con exito</div>');
        }
        
    })
    .fail(function(data) {
        console.log("error");
        $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
    })
    .always(function(data) {
        console.log("complete");
    });*/
    $("#lblTestResult").html("Eliminado");
}

function miFuncionUsuario() 
{
    $.getJSON( base_url+'usuario/baja/'+id)
    .done(function( data ) {
        if(data.result=='OK')
        {
            $('#dataTables-example').dataTable().fnDeleteRow('#'+id);
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-check-circle"></i>  <strong>Restaurantero</strong> dado de baja con exito</div>');
        }
        if(data.status == 'NO')
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Restaurantero</strong> no dado de baja con exito</div>');
    })
    .fail(function(data) {
        $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
    });
    /*$.ajax({
        url: base_url+'usuario/baja/'+id,
        type: 'GET',
        dataType: 'JSON'
    })
    .done(function(data) {
        console.log(data);
        $('#mensaje').remove();
        if(data.status == 'OK')
        {
            $('#dataTables-example').dataTable().fnDeleteRow('#'+id)
            console.log("Entre");
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Cliente</strong> dado de baja con exito</div>');
        }
        if(data.status == 'NO')
        {
            console.log("Entre");
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Cliente</strong> no dado de baja con exito</div>');
        }
        
    })
    .fail(function(data) {
        console.log("error");
         $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
    })
    .always(function(data) {
        console.log("complete");
    });*/
}