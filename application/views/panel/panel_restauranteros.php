<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Panel de restauranteros</h1>
            <ol class="breadcrumb">
                <li class="active">
                    <i class="fa fa-dashboard"></i> Inicio
                </li>
            </ol>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
    <div class="row">
       <?php if(isset($error)): ?>
            <div class="alert alert-info alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="fa fa-info-circle"></i>  <strong>Like SB Admin?</strong> Try out <a href="http://startbootstrap.com/template-overviews/sb-admin-2" class="alert-link">SB Admin 2</a> for additional features!
            </div>
        <?php endif; ?>
        <?php $totalrestaurantes=0 ;if ($restaurantes>0){foreach ($restaurantes as $restaurante){$totalrestaurantes++;}}?>
        <?php $totalplatillos=0 ;if ($platillos>0){foreach ($platillos as $platillo){$totalplatillos++;}}?>
        <?php $totalpedidos=0 ;if ($pedidos>0){foreach ($pedidos as $pedido){$totalpedidos++;}}?>
        <?php $totalcomplementos=0 ;if ($complementos>0){foreach ($complementos as $complemento){$totalcomplementos++;}}?>
        <div class="col-lg-3 col-md-6">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-cutlery fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge"><?php echo $totalrestaurantes ?></div>
                            <div>Restaurantes</div>
                        </div>
                    </div>
                </div>
                <a href="ver_restaurantes">
                    <div class="panel-footer">
                        <span class="pull-left">Ver</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="panel panel-green">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-glass fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge"><?php echo $totalplatillos ?></div>
                            <div>Platillos</div>
                        </div>
                    </div>
                </div>
                <a href="ver_platillos">
                    <div class="panel-footer">
                        <span class="pull-left">Ver</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="panel panel-yellow">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-shopping-cart fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge"><?php echo $totalpedidos ?></div>
                            <div>Nuevos pedidos</div>
                        </div>
                    </div>
                </div>
                <a href="pedidos">
                    <div class="panel-footer">
                        <span class="pull-left">Ver</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="panel panel-red">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-comments fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge"><?php echo $totalcomplementos ?></div>
                            <div>Complementos</div>
                        </div>
                    </div>
                </div>
                <a href="ver_complementos">
                    <div class="panel-footer">
                        <span class="pull-left">Ver</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <!-- /.row -->
</div>
<!-- /#page-wrapper -->