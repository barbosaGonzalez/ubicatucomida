function miFuncionPedido() { 
    $.getJSON( base_url+'restaurantes/eliminarpedido/'+id)
    .done(function(data) {
        $('#mensaje').remove();
        if(data.status == 'OK')
        {
            $('#dataTables-example4').dataTable().fnDeleteRow('#'+id);
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>pedido</strong> eliminado con exito</div>');
        }
        if(data.status == 'NO')
            $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>pedido</strong> no eliminado con exito</div>');
    })
    .fail(function(data) {
         $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
    });
    /*$.ajax({
            url: '<?php echo base_url()?>restaurantes/eliminarpedido/'+id,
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
                $('#ponermensaje').append('<div id="mensaje" class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>pedido</strong> eliminado con exito</div>');
            }
            if(data.status == 'NO')
            {
                console.log("Entre");
                $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>pedido</strong> no eliminado con exito</div>');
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