    </nav>
    <hr>
    <!-- Page Content -->
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <p class="lead">Géneros</p>
                <div class="list-group">
                    <?php if ($restaurantes[0]['genero']=="Americana"):?>
                        <a href="restaurantes/index/Americana" class="list-group-item active">Americana</a>
                    <?php else: ?>
                        <a href="restaurantes/index/Americana" class="list-group-item">Americana</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['genero']=="Argentina"):?>
                        <a href="restaurantes/index/Argentina" class="list-group-item active">Argentina</a>
                    <?php else: ?>
                        <a href="restaurantes/index/Argentina" class="list-group-item">Argentina</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['genero']=="Mexicana"):?>
                        <a href="restaurantes/index/Mexicana" class="list-group-item active">Mexicana</a>
                    <?php else: ?>
                        <a href="restaurantes/index/Mexicana" class="list-group-item">Mexicana</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['genero']=="Italiana"):?>
                        <a href="restaurantes/index/Italiana" class="list-group-item active">Italiana</a>
                    <?php else: ?>
                        <a href="restaurantes/index/Italiana" class="list-group-item">Italiana</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['genero']=="Cubana"):?>
                        <a href="restaurantes/index/Cubana" class="list-group-item active">Cubana</a>
                    <?php else: ?>
                        <a href="restaurantes/index/Cubana" class="list-group-item">Cubana</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['genero']=="China"):?>
                        <a href="restaurantes/index/China" class="list-group-item active">China</a>
                    <?php else: ?>
                        <a href="restaurantes/index/China" class="list-group-item">China</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['genero']=="Francesa"):?>
                        <a href="restaurantes/index/Francesa" class="list-group-item active">Francesa</a>
                    <?php else: ?>
                        <a href="restaurantes/index/Francesa" class="list-group-item">Francesa</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['genero']=="Japonesa"):?>
                        <a href="restaurantes/index/Japonesa" class="list-group-item active">Japonesa</a>
                    <?php else: ?>
                        <a href="restaurantes/index/Japonesa" class="list-group-item">Japonesa</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['genero']=="Pescados"):?>
                        <a href="restaurantes/index/Pescados" class="list-group-item active">Pescados y mariscos</a>
                    <?php else: ?>
                        <a href="restaurantes/index/Pescados" class="list-group-item">Pescados y mariscos</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['genero']=="Oaxaquena"):?>
                        <a href="restaurantes/index/Oaxaquena" class="list-group-item active">Oaxaqueña</a>
                    <?php else: ?>
                        <a href="restaurantes/index/Oaxaquena" class="list-group-item">Oaxaqueña</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['genero']=="Cafe"):?>
                        <a href="restaurantes/index/Cafe" class="list-group-item active">Café/Té</a>
                    <?php else: ?>
                        <a href="restaurantes/index/Cafe" class="list-group-item">Café/Té</a>
                    <?php endif; ?>
                </div>
                <p class="lead">Tipo de lugar</p>
                <div class="list-group">
                    <?php if ($restaurantes[0]['tipo_lugar']=="Taquería"):?>
                        <a class="list-group-item  active">Taquería</a>
                    <?php else: ?>
                        <a class="list-group-item">Taquería</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['tipo_lugar']=="Tortería"):?>
                        <a class="list-group-item  active">Tortería</a>
                    <?php else: ?>
                        <a class="list-group-item">Tortería</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['tipo_lugar']=="Pizzería"):?>
                        <a class="list-group-item  active">Pizzería</a>
                    <?php else: ?>
                        <a class="list-group-item">Pizzería</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['tipo_lugar']=="Cafetería"):?>
                        <a class="list-group-item  active">Cafetería</a>
                    <?php else: ?>
                        <a class="list-group-item">Cafetería</a>
                    <?php endif; ?>
                    <?php if ($restaurantes[0]['tipo_lugar']=="Fast food"):?>
                        <a class="list-group-item  active">Fast food</a>
                    <?php else: ?>
                        <a class="list-group-item">Fast food</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-9">
                <div class="thumbnail">
                    <img class="img-responsive" src="imagenes/restaurantes/thumbs/<?php echo $restaurantes[0]['imagen']?>" alt="">
                    <div class="caption-full">
                        <h3 class="pull-right">Rango de precio: $<?php echo $restaurantes[0]['precios_rango']?></h3>
                        <h2><a href="#"><?php echo $restaurantes[0]['nombre']?></a>
                        </h2>
                        <p><strong>Descripción: </strong><?php echo $restaurantes[0]['descripcion']?>.</p>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Horarios:</th>
                                    <th>Domicilio</th>
                                    <th>Teléfono:</th>
                                    <th>Tipo de lugar:</th>
                                    <th>Zona:</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="active"><?php echo $restaurantes[0]['horarios']?></td>
                                    <td class="active"><?php echo $restaurantes[0]['domicilio']?></td>
                                    <td class="active"><?php echo $restaurantes[0]['telefono']?></td>
                                    <td class="active"><?php echo $restaurantes[0]['tipo_lugar']?></td>
                                    <td class="active"><?php echo $restaurantes[0]['zona']?></td>
                                </tr>
                            </tbody>
                        </table>
                        <input type="hidden" id="titulo" name="titulo" value="<?php echo $restaurantes[0]['domicilio']?>">
                        <input type="hidden" id="latitud" name="latitud" value="<?php echo $restaurantes[0]['latitud']?>">
                        <input type="hidden" id="longitud" name="longitud" value="<?php echo $restaurantes[0]['longitud']?>">
                    </div>
                    <div class="ratings">
                        <p class="pull-right">3 reviews</p>
                        <p>
                            <span class="glyphicon glyphicon-star"></span>
                            <span class="glyphicon glyphicon-star"></span>
                            <span class="glyphicon glyphicon-star"></span>
                            <span class="glyphicon glyphicon-star"></span>
                            <span class="glyphicon glyphicon-star-empty"></span>
                            4.0 estrellas
                        </p>
                    </div>
                </div>
                <div id="ponermensaje"></div>
                <div id="map-canvas"></div>
                <br>
                <div class="panel panel-default">
                <div class="panel-heading">
                    Tablas de datos mostrando los platillos.
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <div class="dataTable_wrapper">
                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                            <thead>
                                <tr>
                                    <th>Nombre(s)</th>
                                    <th>Precio</th>
                                    <th>Ingredientes</th>
                                    <th>Accion</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($platillos)>0): ?>
                                    <?php foreach ($platillos as $platillo): ?>
                                        <tr class="odd gradeX">
                                            <td><?php echo $platillo['nombre'] ?></td>
                                            <td><?php echo $platillo['precio'] ?></td>
                                            <td><?php echo $platillo['ingredientes'] ?></td>
                                            <td align="center">
                                                <?php if(!$this->session->has_userdata('nivel')): ?>
                                                    <button type="button" class="btn btn-primary" onclick="confirmarPedido('<?php echo $restaurantes[0]['id_restaurante']?>','<?php echo $platillo['id_platillo']?>','<?php echo $platillo['nombre']?>','<?php echo $platillo['precio']?>', 1)">
                                                    Ordenar
                                                </button>
                                                <?php else: ?>
                                                    <button type="button" class="btn btn-primary" onclick="confirmarPedido('<?php echo $restaurantes[0]['id_restaurante']?>','<?php echo $platillo['id_platillo']?>','<?php echo $platillo['nombre']?>','<?php echo $platillo['precio']?>', 2)">
                                                    Ordenar
                                                </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- /.table-responsive -->
                </div>
            </div>
            </div>
        </div>
    </div>
    <!-- /.container -->
<script type="text/javascript">
    function MyYesFunction()
    {
        <?php if(!$this->session->has_userdata('nivel')): ?>
            var idUsuario = 0;
        <?php else: ?>
            var idUsuario = <?php echo $this->session->userdata('idUser')?>;
            $.ajax({
                url: base_url+'pedidos/agregar/',
                type: 'POST',
                dataType: 'JSON',
                data: {idPlatillo : id, idRestaurante : idRest, idUsuario : idUsuario, total : prec},
            })
            .done(function(data) {
                $('#mensaje').remove();
                if(data.status=='OK')
                {
                    var confirmar = $("#myModalAlerta");
                        confirmar.modal('show');
                }
                else
                {
                    $('#ponermensaje').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Pedido</strong> no agrergado con exito</div>');
                    $('#ponermensaje').animate({scrollTop:0}, 1000);
                }
            })
            .fail(function(data) {
                $('#ponermensaje').next().append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacte al programador</div>');
            });

        <?php endif; ?>
    }
</script>