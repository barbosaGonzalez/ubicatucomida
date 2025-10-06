/* ========================================================================= */
/*  Preloader
/* ========================================================================= */

jQuery(window).load(function(){
    $("#preloader").fadeOut("slow");
});

var wow = new WOW ({
    offset:       75,          // distance to the element when triggering the animation (default is 0)
    mobile:       false,       // trigger animations on mobile devices (default is true)
});
wow.init();
var id=0;
var reNumeros = /^([0-9])*$/;
var rePrecio = /^\d+(?:\.\d{0,2})$/;
var reTextoGral = /^[a-zA-ZÑñÁáÉéÍíÓóÚúÜü\s]+$/;
var reCorreo = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,4})+$/;
var reTarjeta = /^[0-9]{4}\-[0-9]{4}\-[0-9]{4}\-[0-9]{4}$/;
var reTelefono = /^\([0-9]{1,3}\)[0-9]{3}\-[0-9]{4}$/;
var id_single=0;
var idRest=0;
var name="";
var prec=0.0;

function AsyncConfirmYesNo_Single(title, mensaje, yesFn) 
{
    var confirm = $("#myModal");
    confirm.modal('show');
    $("#lblNombre").html(name);
    $("#lblPrecio").html("$" + prec);
    $("#lblTotal").html("$" + prec);
    $("#lblMsgConfirmYesNo").html(mensaje);
    $("#btnYesConfirmYesNo").off('click').click(function () {
        yesFn();
        confirm.modal("hide");
    });
    $("#btnNoConfirmYesNo").off('click').click(function () {
        confirm.modal("hide");
    });
}

function confirmarPedido(id_rest, id_plat, nombresillo, preciecillo, session)
{
    if(session==1)
    {
        var confirmar2 = $("#myModalAlerta2");
        confirmar2.modal('show');
    }
    else
    {
        name = nombresillo;
        id_single = id_plat;
        idRest = id_rest;
        prec = preciecillo;
        AsyncConfirmYesNo_Single(
            "Eliminar restaurante ",
            "¿Seguro que quieres comprar " + name +"?",
            MyYesFunction
        );
    }
}

function buscarGenero()
{
    var genero = $('#genero_Restaurante').val();
    if(genero=="Oaxaqueña")
        genero="Oaxaquena";
    else if(genero=="Pescados y mariscos")
        genero="Pescados";
    else if(genero=="Café/Té")
        genero="Cafe";
    var ruta = base_url+"restaurantes/index/"+genero;
    window.location.href = ruta;
}

function buscarNombre()
{
    var nombre = $('#nombre_Buscar').val();
    var ruta = base_url+"restaurantes/index/"+nombre;
    window.location.href = ruta;
}

function incorrectos(idDiv, mensaje)
{
    $('#s_'+idDiv).remove();
    $('#'+idDiv).animate({scrollTop:0}, 1000);
    $('#'+idDiv).focus();
    $('#'+idDiv).parent().parent().addClass('has-error');
    $('#'+idDiv).parent().parent().append('<label class="control-label has-error" id="s_'+idDiv+'">'+mensaje+'</label>');
}

function correctos(idDiv)
{
    $('#s_'+idDiv).remove();
    $('#'+idDiv).parent().parent().removeClass('has-error');
    $('#'+idDiv).parent().addClass('has-success');
}

function preguntaEditar()
{ 
    if (confirm('¿Estas seguro de editar los datos?'))
      return true;
    return false;
}

function esEnter(e)
{
    if(e.keyCode == 13)
        verificarUsuario();
}

function establecerTotal()
{
    var cuantos = $('#iCuantos').val();
    var total = cuantos*prec;
    total=parseFloat(total);
    total = total.toFixed(2);
    $("#lblTotal").html("$" + total);
}

function obtenerCodigos()
{
  var idCiudad = $('#municipio').val();
  $.getJSON( 'inicio/obtenerCodigos/'+idCiudad)
    .done(function( data ) {
        $('#codigo').empty();
        $.each(data, function(index, val) {
          $('#codigo').append(new Option(val.codigo));
        });
    });
  /*$.ajax({
    url: 'inicio/getCodigos/'+idCiudad,
    type: 'GET',
    dataType: 'JSON'
  })
  .done(function(data) {
    $('#codigo').empty();
    $.each(data, function(index, val) {
      $('#codigo').append(new Option(val.codigo));
    });   
  })
  .fail(function(data) {
    console.log("error");
  })
  .always(function(data) {
    console.log("complete");
  });*/
}

function obtenerColonias()
{
  var codigo = $('#codigo').val();
  $.getJSON( 'inicio/obtenerColonias/'+codigo)
    .done(function( data ) {
        $('#colonia').empty();
        $.each(data, function(index, val) {
           $('#colonia').append(new Option(val.colonia, val.idColonia));
        });
    });
    /*$.ajax({
    url: 'inicio/getColonias/'+codigo,
    type: 'GET',
    dataType: 'JSON'
  })
  .done(function(data) {
    $('#colonia').empty();
    $.each(data, function(index, val) {
       $('#colonia').append(new Option(val.colonia, val.idColonia));
    });
        
  })
  .fail(function(data) {
    console.log("error");
  })
  .always(function(data) {
    console.log("complete");
  });*/
}

function AsyncConfirmYesNo(idRecivido, titulo, mensaje, boton, funcion) 
{
    id=idRecivido;
    var $confirm = $("#modalConfirmYesNo");
    $confirm.modal('show');
    $("#lblTitleConfirmYesNo").html(titulo);
    $("#lblMsgConfirmYesNo").html(mensaje);
    $("#btnYesConfirmYesNo").html(boton);
    $("#btnYesConfirmYesNo").off('click').click(function () {
        switch(funcion)
        {
            case 1:
                miFuncionLogin();
                break;
            case 2:
                miFuncionRestaurante();
                break;
            case 3:
                miFuncionUsuario();
                break;
            case 4:
                miFuncionRestaurantero();
                break;
            case 5:
                miFuncionPlatillo();
                break;
            case 6:
               miFuncion_Pedido();
                break;
            case 7:
                miFuncionComplemento();
                break;
        }
        $confirm.modal("hide");
    });
    $("#btnNoConfirmYesNo").off('click').click(function () {
        $confirm.modal("hide");
    });
}

$(document).ready(function(){
    var map;
    var latitud = $("#latitud").val();
    var longitud = $("#longitud").val();
    var titulo = $("#titulo").val();
    if(latitud!= null && longitud != null && titulo!= null)
    {
        var myLatlng = new google.maps.LatLng(latitud, longitud);
        var mapOptions = 
        {
            zoom: 15,
            panControl: true,
            zoomControl: true,
            mapTypeControl: true,
            scaleControl: true,
            streetViewControl: true,
            overviewMapControl: true,
            center: myLatlng
        };
        map = new google.maps.Map(document.getElementById('map-canvas'), mapOptions);
        var marker = new google.maps.Marker({
          position: myLatlng,
          map: map,
          title: titulo
        });
        map.addListener('zoom_changed', function() {
           
           map.panTo(myLatlng);
        });
    }
    
    $(function(){
        $(document).on( 'scroll', function(){
            if ($(window).scrollTop() > 100) {
                $('.scroll-top-wrapper').addClass('show');
            } else {
                $('.scroll-top-wrapper').removeClass('show');
            }
        });
     
        $('.scroll-top-wrapper').on('click', scrollToTop);

        $('#slide-submenu').on('click',function() {
            $(this).closest('.list-group').fadeOut('slide',function(){
                $('.mini-submenu').fadeIn();
            });
          });

        $('.mini-submenu').on('click',function(){
            $(this).next('.list-group').toggle('slide');
            $('.mini-submenu').hide();
        })
    });
 
    function scrollToTop() {
        verticalOffset = typeof(verticalOffset) != 'undefined' ? verticalOffset : 0;
        element = $('body');
        offset = element.offset();
        offsetTop = offset.top;
        $('html, body').animate({scrollTop: offsetTop}, 500, 'linear');
    }
});

$('#dataTables-example').DataTable
({
    language: 
    {
        processing:     "Procesando...",
        search:         "Buscar registros:",
        lengthMenu:    "Mostrar _MENU_ registros",
        info:           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
        infoEmpty:      "Mostrando registros del 0 al 0 de un total de 0 registros",
        infoFiltered:   "(filtrado de un total de _MAX_ registros)",
        infoPostFix:    "",
        loadingRecords: "Cargando...",
        zeroRecords:    "No se encontraron resultados",
        emptyTable:     "Ningún dato disponible en esta tabla",
        paginate: {
            first:      "Primero",
            previous:   "Anterior",
            next:       "Siguiente",
            last:       "Última"
        },
        aria: 
        {
            sortAscending:  ": Activar para ordenar la columna de manera ascendente",
            sortDescending: ": Activar para ordenar la columna de manera descendente"
        }
    }, responsive: true
});
$('#dataTables-example2').DataTable
({
    language: 
    {
        processing:     "Procesando...",
        search:         "Buscar registros:",
        lengthMenu:    "Mostrar _MENU_ registros",
        info:           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
        infoEmpty:      "Mostrando registros del 0 al 0 de un total de 0 registros",
        infoFiltered:   "(filtrado de un total de _MAX_ registros)",
        infoPostFix:    "",
        loadingRecords: "Cargando...",
        zeroRecords:    "No se encontraron resultados",
        emptyTable:     "Ningún dato disponible en esta tabla",
        paginate: {
            first:      "Primero",
            previous:   "Anterior",
            next:       "Siguiente",
            last:       "Última"
        },
        aria: 
        {
            sortAscending:  ": Activar para ordenar la columna de manera ascendente",
            sortDescending: ": Activar para ordenar la columna de manera descendente"
        }
    }, responsive: true
});
$('#dataTables-example3').DataTable
({
    language: 
    {
        processing:     "Procesando...",
        search:         "Buscar registros:",
        lengthMenu:    "Mostrar _MENU_ registros",
        info:           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
        infoEmpty:      "Mostrando registros del 0 al 0 de un total de 0 registros",
        infoFiltered:   "(filtrado de un total de _MAX_ registros)",
        infoPostFix:    "",
        loadingRecords: "Cargando...",
        zeroRecords:    "No se encontraron resultados",
        emptyTable:     "Ningún dato disponible en esta tabla",
        paginate: {
            first:      "Primero",
            previous:   "Anterior",
            next:       "Siguiente",
            last:       "Última"
        },
        aria: 
        {
            sortAscending:  ": Activar para ordenar la columna de manera ascendente",
            sortDescending: ": Activar para ordenar la columna de manera descendente"
        }
    }, responsive: true
});
$('#dataTables-example4').DataTable
({
    language: 
    {
        processing:     "Procesando...",
        search:         "Buscar registros:",
        lengthMenu:    "Mostrar _MENU_ registros",
        info:           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
        infoEmpty:      "Mostrando registros del 0 al 0 de un total de 0 registros",
        infoFiltered:   "(filtrado de un total de _MAX_ registros)",
        infoPostFix:    "",
        loadingRecords: "Cargando...",
        zeroRecords:    "No se encontraron resultados",
        emptyTable:     "Ningún dato disponible en esta tabla",
        paginate: {
            first:      "Primero",
            previous:   "Anterior",
            next:       "Siguiente",
            last:       "Última"
        },
        aria: 
        {
            sortAscending:  ": Activar para ordenar la columna de manera ascendente",
            sortDescending: ": Activar para ordenar la columna de manera descendente"
        }
    }, responsive: true
});
$('#dataTables-example5').DataTable
({
    language: 
    {
        processing:     "Procesando...",
        search:         "Buscar registros:",
        lengthMenu:    "Mostrar _MENU_ registros",
        info:           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
        infoEmpty:      "Mostrando registros del 0 al 0 de un total de 0 registros",
        infoFiltered:   "(filtrado de un total de _MAX_ registros)",
        infoPostFix:    "",
        loadingRecords: "Cargando...",
        zeroRecords:    "No se encontraron resultados",
        emptyTable:     "Ningún dato disponible en esta tabla",
        paginate: {
            first:      "Primero",
            previous:   "Anterior",
            next:       "Siguiente",
            last:       "Última"
        },
        aria: 
        {
            sortAscending:  ": Activar para ordenar la columna de manera ascendente",
            sortDescending: ": Activar para ordenar la columna de manera descendente"
        }
    }, responsive: true
});