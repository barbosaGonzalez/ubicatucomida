function guardarComplemento()
{
    var nombre = $('#nombre-complemeto').val();
    var precio = $('#precio-complemento').val();
    var idRestaurante = $('#restaurante-complemento').val();
    var OKprecio = rePrecio.test(precio);
    var validado = true;
    if(!precio || !OKprecio)
    {
        validado = false;
        incorrectos('precio-complemento', 'Agrega el precio del complemento. Ejemplo 99.99');
    }
    else
        correctos('precio-complemento');
    if(!nombre)
    {
        validado = false;
        incorrectos('nombre-complemeto', 'Agrega el nombre del complemento');
    }
    else
        correctos('nombre-complemeto');
    if(validado)
    {
        $.ajax({
            url: base_url+'complementos/agregarComplemento',
            type: 'POST',
            dataType: 'JSON',
            data: 
            {
                idRestaurante : idRestaurante,
                nombreComplemento : nombre,
                precioComplemento : precio
            },
        })
        .done(function(data) {
            console.log("success");
            console.log(data);
            if(data.status == 'OK')
            {
                $('#nombre-complemeto').val("");
                $('#precio-complemento').val("");
                $('#restaurante-complemento').val("Selecciona uno");
                $('html, body').animate({scrollTop:0}, 1000);
                $('#ponermensaje').append('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-check-circle"></i>  <strong>Complemento</strong> agregado con exito</div>');
            }
            if(data.status == 'NO')
            {
                $('html, body').animate({scrollTop:0}, 1000);
                $('#ponermensaje').append('<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Complemento</strong> no agregado con exito</div>');
            }
        })
        .fail(function() {
            console.log("error");
            $('html, body').animate({scrollTop:0}, 1000);
            $('#ponermensaje').append('<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
        })
        .always(function() {
            console.log("complete");
        });
    }
}

function miFuncionComplemento()
{ 
    $.getJSON( base_url+'complementos/eliminarComplemento/'+id)
    .done(function(data) {
        $('#mensaje').remove();
        if(data.status == 'OK')
        {
            $('#dataTables-example5').dataTable().fnDeleteRow('#'+id);
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Complemento</strong> eliminado con exito</div>');
        }
        if(data.status == 'NO')
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Complemento</strong> no eliminado con exito</div>');
    })
    .fail(function(data) {
         $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
    });
    /*$.ajax({
            url: base_url+'complementos/eliminarComplemento/'+id,
            type: 'GET',
            dataType: 'JSON'
        })
        .done(function(data) {
            console.log(data);
            $('#mensaje').remove();
            if(data.status == 'OK')
            {
                debugger
                $('#dataTables-example5').dataTable().fnDeleteRow('#'+id)
                console.log("Entre");
                $('#ponermensaje').append('<div id="mensaje" class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Complemento</strong> eliminado con exito</div>');
            }
            if(data.status == 'NO')
            {
                console.log("Entre");
                $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Complemento</strong> no eliminado con exito</div>');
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