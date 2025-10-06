<div id="page-wrapper">
    <div class="row">
        <div id="ponermensaje" class="col-lg-12">
            <h1 class="page-header">Restaurantes</h1>
            <ol class="breadcrumb">
                <li>
                    <i class="fa fa-dashboard"></i>  <a href="<?php echo base_url()?>panel">Inicio</a>
                </li>
                <li class="active">
                    <i class="fa fa-cutlery"></i> Ver restaurantes
                </li>
            </ol>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
    <div class="row">
        <div class="col-lg-12">
            <?php if(isset($eliminado)): ?>
                <?php if ($eliminado == true): ?>
                        <div class="alert alert-success alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <i class="fa fa-info-circle"></i>  <?php echo $mensaje ?>
                        </div>
                    <?php elseif ($eliminado == false): ?>
                       <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <i class="fa fa-info-circle"></i>  <?php echo $mensaje ?>
                        </div>
                <?php endif; ?>
            <?php endif; ?>
            <div class="panel panel-default">
                <div class="panel-heading">
                    Tablas de datos mostrando los restaurantes guardados.
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <div class="dataTable_wrapper">
                        <table class="table table-striped table-bordered table-hover" id="dataTables-example3">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Domicilio</th>
                                    <th>Encargado</th>
                                    <th>Zona</th>
                                    <th>Precios - Rango</th>
                                    <th>Accion</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($restaurantes>0): ?>
                                    <?php foreach ($restaurantes as $restaurante): ?>  
                                        <tr id="<?php echo $restaurante['id_restaurante']?>" class="odd gradeX">
                                            <td><?php echo $restaurante['nombre'] ?></td>
                                            <td><?php echo $restaurante['domicilio'] ?></td>
                                            <td><?php echo $restaurante['encargado'] ?></td>
                                            <td><?php echo $restaurante['zona'] ?></td>
                                            <td><?php echo $restaurante['precios_rango'] ?></td>
                                            <td>
                                                <!-- Modal -->
                                                <a  title="Eliminar <?php echo $restaurante['nombre']?>" onclick="AsyncConfirmYesNo('<?php echo $restaurante['id_restaurante']?>', 'Eliminar restaurante ', '¿Seguro que quieres eliminar el restaurante <?php echo $restaurante['nombre']?>?', 'Eliminar', 2)">
                                                    <span class="glyphicon glyphicon-remove"></span>
                                                </a>&nbsp;&nbsp;
                                                <a title="Editar" href="<?php echo base_url()?>restaurantes/editar/<?php echo $restaurante['id_restaurante']?>">
                                                    <span class="glyphicon glyphicon-edit"></span>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- /.table-responsive -->
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
        </div> 
    </div>
    <!-- /.row -->
</div>
<!-- /#page-wrapper -->