var engine = new Bloodhound
({
    local: [{value: 'ajo'}, {value: 'comino'}, {value: 'guajillo'} , {value: 'hojas de laurel'}, {value: 'jalapeño'}, {value: 'morron'}, {value: 'pimienta molida'}, {value: 'sal'}, {value: 'tomillo'}],
    datumTokenizer: function(d) 
    { return Bloodhound.tokenizers.whitespace(d.value); },
    queryTokenizer: Bloodhound.tokenizers.whitespace
});
engine.initialize();
$('#tokenfield-typeahead').tokenfield
({
    typeahead: [null, { source: engine.ttAdapter() }]
});

function guardarPlatillo()
{
    var idRestaurante = $('#restaurante-platillo').val();
    var platillo = $('#nombre-platillo').val();
    var precio = $('#precio-platillo').val();
    var OKprecio = rePrecio.test(precio);
    var ingredientes = $('#tokenfield-typeahead').val();
    var cuantos = $('#personas-platillo').val();
    var OKcuantos =reNumeros.test(cuantos);
    var caloriras = $('#calorias-platillo').val();
    var OKcalorias = reNumeros.test(caloriras);
    var validado = true;
    if(!caloriras || !OKcalorias)
    {
        validado = false;
        incorrectos('calorias-platillo', 'Agrega las calorias del platillo, solo números');
    }
    else
        correctos('calorias-platillo');
    if(!cuantos || !OKcuantos)
    {
        validado = false;
        incorrectos('personas-platillo', 'Agrega para cuantas personas es el platillo, escribe solo números');
    }
    else
        correctos('personas-platillo');
    if(!ingredientes)
    {
        validado = false;
        $('#s_ingredientes').remove();
        $('#tokenfield-typeahead').animate({scrollTop:0}, 1000);
        $('#tokenfield-typeahead').focus();
        $('#tokenfield-typeahead').parent().parent().parent().addClass('has-error');
        $('#tokenfield-typeahead').parent().parent().parent().append('<label class="control-label has-error" id="s_ingredientes">Agrega los ingredientes del platillo</label>');
    }
    else
    {
        $('#s_ingredientes').remove();
        $('#tokenfield-typeahead').parent().parent().removeClass('has-error');
    }
    if(!precio || !OKprecio)
    {
        validado = false;
        incorrectos('precio-platillo', 'Agrega el precio del platillo. Ejemplo 99.99');
    }
    else
        correctos('precio-platillo');
    if(!platillo)
    {
        validado = false;
        incorrectos('nombre-platillo', 'Agrega el nombre del platillo');
    }
    else
        correctos('nombre-platillo');
    if(validado)
    {
        $.ajax({
            url: base_url+'platillos/agregarPlatillo',
            type: 'POST',
            dataType: 'JSON',
            data: 
            {
                idRestaurante : idRestaurante,
                nombrePlatillo : platillo,
                precioPlatillo : precio,
                ingredientesPlatillo : ingredientes,
                personasPlatillo : cuantos,
                caloriasPlatillo : caloriras
            },
        })
        .done(function(data) {
            console.log("success");
            console.log(data);
            if(data.status == 'OK')
            {
                $('#restaurate-complemento').val("Selecciona uno");
                $('#nombre-platillo').val("");
                $('#precio-platillo').val("");
                $('#tokenfield-typeahead').val("");
                $('#personas-platillo').val("");
                $('#calorias-platillo').val("");
                $('html, body').animate({scrollTop:0}, 1000);
                $('#ponermensaje').append('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-check-circle"></i>  <strong>Platillo</strong> agregado con exito</div>');
            }
            if(data.status == 'NO')
            {
                $('html, body').animate({scrollTop:0}, 1000);
                $('#ponermensaje').append('<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Platillo</strong> no agregado con exito</div>');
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

function miFuncionPlatillo() {
    $.getJSON( base_url+'platillos/eliminarPlatillo/'+id)
    .done(function( data ) {
        $('#mensaje').remove();
        if(data.status == 'OK')
        {
            $('#dataTables-example4').dataTable().fnDeleteRow('#'+id);
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Platillo</strong> eliminado con exito</div>');
        }
        if(data.status == 'NO')
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Platillo</strong> no eliminado con exito</div>');
    })
    .fail(function(data) {
         $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
    });
    /*$.ajax({
        url: base_url+'platillos/eliminarPlatillo/'+id,
        type: 'GET',
        dataType: 'JSON'
    })
    .done(function(data) {
        console.log(data);
        $('#mensaje').remove();
        if(data.status == 'OK')
        {
            debugger
            $('#dataTables-example4').dataTable().fnDeleteRow('#'+id)
            console.log("Entre");
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Platillo</strong> eliminado con exito</div>');
        }
        if(data.status == 'NO')
        {
            console.log("Entre");
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Platillo</strong> no eliminado con exito</div>');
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