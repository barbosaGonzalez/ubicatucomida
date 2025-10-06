<div id="page-wrapper">
    <div class="row">
        <div id="ponermensaje" class="col-lg-12">
            <h1 class="page-header">Complementos</h1>
            <ol class="breadcrumb">
                <li>
                    <i class="fa fa-dashboard"></i>  <a href="<?php echo base_url()?>panel">Inicio</a>
                </li>
                <li class="active">
                    <i class="fa fa-cutlery"></i> Ver complementos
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
                    Tablas de datos mostrando los complementos guardados.
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <div class="dataTable_wrapper">
                        <table class="table table-striped table-bordered table-hover" id="dataTables-example5">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Precio</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($complementos>0): ?>
                                    <?php foreach ($complementos as $complemento): ?>  
                                        <tr id="<?php echo $complemento['id_complemento']?>" class="odd gradeX">
                                            <td><?php echo $complemento['nombre'] ?></td>
                                            <td>$<?php echo $complemento['precio'] ?></td>
                                            <td align="center">
                                                <!-- Modal -->
                                                <a  title="Eliminar <?php echo $complemento['nombre']?>" onclick="AsyncConfirmYesNo('<?php echo $complemento['id_complemento']?>', 'Eliminar complemento ', '¿Seguro que quieres eliminar el complemento <?php echo $complemento['nombre']?>?', 'Eliminar', 7)">
                                                    <span class="glyphicon glyphicon-remove"></span>
                                                </a>
                                                <a title="Editar" href="<?php echo base_url()?>complementos/editarComplemento/<?php echo $complemento['id_complemento']?>">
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