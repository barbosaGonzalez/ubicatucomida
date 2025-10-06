function guardarRestaurante(session)
{
    var lat;
    var lng;
    var nombre = $('#nombre-restaurante').val();
    var municipio = $('#municipio').val();
    var codigo = $('#codigo').val();
    var colonia = $('#colonia').val();
    var domicilio = $('#domicilio-restaurante').val();
    var telefono = $('#telefono-restaurante').val();
    if(session=="2")
        var idEncargado = $("#encargado-id").val();
    else
        var idEncargado = $('#encargado-restaurante').val();
    var inputFileImage = document.getElementById('userfile');
    var file = inputFileImage.files[0];
    var descripcion = $('#descripcion-restaurante').val();
    var horario1 = $('#horario-restaurante1').val();
    var horario2 = $('#horario-restaurante2').val();
    var horario3 = horario1+" - "+horario2;
    var lugar = $('#lugar-restaurante').val();
    var zona = $('#zona-restaurante').val();
    var genero = $('#genero-restaurante').val();
    var newservicios = $('#servicio-restaurante').val();
    var rango = $('#precio-restaurante').val();
    var OK = reTelefono.exec(telefono);
    var validado = true;
    var servicios="";
    if(!newservicios)
    {
        validado = false;
        incorrectos("servicio-restaurante", "Selecciona al menos un servicio del restaurante");
    }
    else
    {
        correctos("servicio-restaurante");
        for(var i = 0; i<newservicios.length; i++)
        {
            if(i==newservicios.length-1)
                servicios += newservicios[i];
            else
                servicios += newservicios[i]+",";
        }
    }
    if(!descripcion)
    {
        validado = false;
        incorrectos("descripcion-restaurante", "Agrega una descripción del restaurante");
    }
    else
        correctos("descripcion-restaurante");
    if ((!telefono) || (!OK))
    {
        validado = false;
        incorrectos("telefono-restaurante", "Agrega el teléfono del restaurante usando el siguiente ejemplo: (312)123-1234");
    }
    else
        correctos("telefono-restaurante");
    if(!domicilio)
    {
        validado = false;
        incorrectos("domicilio-restaurante", "Agrega la calle y el número");
    }
    else
        correctos("domicilio-restaurante");
    if (municipio == 0)
    {
        validado = false;
        incorrectos("municipio", "Selecciona un municipio");
    }
    else
        correctos("municipio");
    if (codigo == 0)
    {
        validado = false;
        incorrectos("codigo", "Selecciona el codigo postal");
    }
    else
        correctos("codigo");
    if (colonia == 0)
    {
        validado = false;
        incorrectos("colonia", "Selecciona la colonia");
    }
    else
        correctos("colonia");
    if(!nombre)
    {
        validado = false;
        incorrectos("nombre-restaurante", "Agrega el nombre del restaurante");
    }
    else
        correctos("nombre-restaurante");
    if(genero=="Oaxaqueña")
        genero="Oaxaquena";
    else if(genero=="Pescados y mariscos")
        genero="Pescados";
    else if(genero=="Café/Té")
        genero="Cafe";
    if (validado)
    {
        var data = new FormData();
        if(file)
            data.append('userfile',file);
        data.append('nombre',nombre);
        data.append('telefono',telefono);
        data.append('descripcion',descripcion);
        data.append('horario',horario3);
        data.append('lugar',lugar);
        data.append('zona',zona);
        data.append('genero',genero);
        data.append('servicio',servicios);
        data.append('precio',rango);
        data.append('id_encargado',idEncargado);
        $.ajax({
            url: 'http://maps.googleapis.com/maps/api/geocode/json',
            type: 'GET',
            dataType: 'JSON',
            data: {address: domicilio},
        })
        .done(function(data) {
            console.log(data);
            if(data.status == 'OK')
            {
                lat = data.results[0].geometry.location.lat;
                lng = data.results[0].geometry.location.lng;
            }
        });
        $.ajax({
            url: base_url+'restaurantes/agregarRestaurante',
            type: 'POST',
            dataType: 'JSON',
            data: data,
            contentType:false,
            processData:false,
            cache:false
        })
        .done(function(data) 
        {
            console.log("success");
            console.log(data);
            if(data.status == 'OK')
            {
                $('#nombre-restaurante').val("");
                $('#domicilio-restaurante').val("");
                $('#telefono-restaurante').val("");
                $('#descripcion-restaurante').val("");
                $('#horario-restaurante1').val("09:00:00");
                $('#horario-restaurante2').val("21:45:00");
                $('#lugar-restaurante').val("Taquería");
                $('#zona-restaurante').val("Zona A");
                $('#genero-restaurante').val("Americana");
                $('#servicio-restaurante').val("Pago con tarjéta de crédito/débito");
                $('#precio-restaurante').val("50-100");
                $('html, body').animate({scrollTop:0}, 1000);
                $('#ponermensaje').append('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-check-circle"></i>  <strong>Restaurante</strong> agregado con exito</div>');
                $.ajax({
                    url: base_url+'restaurantes/agregarUbicacion',
                    type: 'POST',
                    dataType: 'JSON',
                    data: 
                    {
                        id_restaurante : data.id,
                        lat : lat,
                        lng : lng,
                        calle_numero: domicilio
                    },
                })
                .done(function(data) 
                {
                    console.log("success");
                    console.log(data);
                    
                })
                .fail(function(data) {
                    console.log(data);
                    console.log("error");
                })
                .always(function() {
                    console.log("complete");
                });

            }
            if(data.status == 'NO')
            {
                $('html, body').animate({scrollTop:0}, 1000);
                $('#ponermensaje').append('<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Restaurante</strong> no agregado con exito</div>');
            }
        })
        .fail(function() {
            $('html, body').animate({scrollTop:0}, 1000);
            $('#ponermensaje').append('<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
        });
    }
}

function validarNick()
{
    var restaurante = $('#nombre-restaurante').val();
    $('#nombre-restaurante').next().fadeIn();
    $.getJSON( base_url+'restaurantes/validarRestaurante/'+restaurante)
    .done(function( data ) {
        if(data.result=="1")
            incorrectos('nombre-restaurante', 'Este nombre de restaurante ya esta ocupado');
        else
            correctos('nombre-restaurante');
    })
    .always(function(data) {
        $('#nombre-restaurante').next().fadeOut();
    });
}

function miFuncionRestaurante() {
    $.getJSON( base_url+'restaurantes/eliminar/'+id)
    .done(function( data ) {
        $('#mensaje').remove();
        if(data.status == 'OK')
        {
            $('#dataTables-example3').dataTable().fnDeleteRow('#'+id);
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Restaurante</strong> eliminado con exito</div>');
        }
        if(data.status == 'NO')
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Restaurante</strong> no eliminado con exito</div>');
    })
    .fail(function(data) {
         $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
    });
    /*$.ajax({
        url: base_url+'restaurantes/eliminar/'+id,
        type: 'GET',
        dataType: 'JSON'
    })
    .done(function(data) {
        console.log(data);
        $('#mensaje').remove();
        if(data.status == 'OK')
        {
            debugger
            $('#dataTables-example3').dataTable().fnDeleteRow('#'+id)
            console.log("Entre");
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Restaurante</strong> eliminado con exito</div>');
        }
        if(data.status == 'NO')
        {
            console.log("Entre");
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Restaurante</strong> no eliminado con exito</div>');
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