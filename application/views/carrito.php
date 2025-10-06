</nav>
<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
<div id="page-wrapper">
    <div class="row">
        <div id="ponermensaje" class="col-lg-12">
            <h1 class="page-header">Carrito</h1>
            <ol class="breadcrumb">
                <li>
                    <i class="fa fa-dashboard"></i>  <a href="panel">Inicio</a>
                </li>
                <li class="active">
                    <i class="fa fa-cutlery"></i> Carrito
                </li>
            </ol>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info panel-shadow">
                <div class="panel-heading">
                    <h3>
                        <img class="img-circle img-thumbnail" src="imagenes/usuarios/thumbs/<?php echo $contenido[0]["foto"]?>">
                        <?php echo $contenido[0]['nombre']." ".$contenido[0]['appat']." ".$contenido[0]['apmat'] ?>
                    </h3>
                </div>
                <div class="col-md-11 col-md-offset-1 panel-body"> 
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Platillo</th>
                                    <th>Ingredientes</th>
                                    <th>Cantidad</th>
                                    <th>Precio</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><img src="http://lorempixel.com/400/200/fashion/2/" class="img-cart"></td>
                                    <td><strong>Product 1</strong><p>Calorias : 26</p></td>
                                    <td>
                                        <form class="form-inline">
                                            <input class="form-control" type="text" id="iCuantos" name="iCuantos" onfocusout="setTotal()" value="1">
                                            <button rel="tooltip" class="btn btn-default"><i class="fa fa-pencil"></i></button>
                                            <a href="#" class="btn btn-primary"><i class="fa fa-trash-o"></i></a>
                                        </form>
                                    </td>
                                    <td>$54.00</td>
                                    <td>$54.00</td>
                                </tr>
                                <tr>
                                    <td><img src="http://lorempixel.com/400/200/fashion/1/" class="img-cart"></td>
                                    <td><strong>Product 2</strong><p>Size : M</p></td>
                                    <td>
                                        <form class="form-inline">
                                            <input class="form-control" type="text" value="2">
                                            <button class="btn btn-default" ><i class="fa fa-pencil"></i></button>
                                            <a href="#" class="btn btn-primary" rel="tooltip" ><i class="fa fa-trash-o"></i></a>
                                        </form>
                                    </td>
                                    <td>$16.00</td>
                                    <td>$32.00</td>
                                </tr>
                                <tr>
                                    <td colspan="6">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-right">Total de productos</td>
                                    <td>$86.00</td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-right">Total de impuestos</td>
                                    <td>$2.00</td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-right"><strong>Total</strong></td>
                                    <td>$88.00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <a href="#" class="btn btn-success"><span class="glyphicon glyphicon-arrow-left"></span>&nbsp;Continuar comprando</a>
            <a href="#" class="btn btn-primary pull-right">Comprar<span class="glyphicon glyphicon-chevron-right"></span></a>
        </div> 
    </div>
    <!-- /.row -->
</div>