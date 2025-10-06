<div id="page-wrapper">
    <div class="row">
        <div id="ponermensaje" class="col-lg-12">
            <h1 class="page-header">Platillos</h1>
            <ol class="breadcrumb">
                <li>
                    <i class="fa fa-dashboard"></i>  <a href="<?php echo base_url()?>panel">Inicio</a>
                </li>
                <li class="active">
                    <i class="fa fa-cutlery"></i> Ver platillos
                </li>
            </ol>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Tablas de datos mostrando los platillos guardados.
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <div class="dataTable_wrapper">
                        <table class="table table-striped table-bordered table-hover" id="dataTables-example4">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Precio</th>
                                    <th>Ingredientes</th>
                                    <th>Cuantas personas</th>
                                    <th>Calorias</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($platillos>0): ?>
                                    <?php foreach ($platillos as $platillo): ?>  
                                        <tr id="<?php echo $platillo['id_platillo']?>" class="odd gradeX">
                                            <td><?php echo $platillo['nombre'] ?></td>
                                            <td>$<?php echo $platillo['precio'] ?></td>
                                            <td><?php echo $platillo['ingredientes'] ?></td>
                                            <td><?php echo $platillo['num_personas'] ?></td>
                                            <td><?php echo $platillo['calorias'] ?></td>
                                            <td>
                                                <a title="Eliminar <?php echo $platillo['nombre']?>" onclick="AsyncConfirmYesNo('<?php echo $platillo['id_platillo']?>', 'Eliminar platillo ', '¿Seguro que quieres eliminar el platillo <?php echo $platillo['nombre']?>?', 'Eliminar', 5)">
                                                    <span class="glyphicon glyphicon-remove"></span>
                                                </a><a title="Editar" href="<?php echo base_url()?>platillos/editarPlatillo/<?php echo $platillo['id_platillo']?>">
                                                    <span class="glyphicon glyphicon-edit"></span>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <!-- Modal -->
                        <div id="modalConfirmYesNo" class="modal fade">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        <h4 id="lblTitleConfirmYesNo" class="modal-title">Confirmation</h4>
                                    </div>
                                    <div class="modal-body">
                                        <p id="lblMsgConfirmYesNo"></p>
                                    </div>
                                    <div class="modal-footer">
                                        <button id="btnYesConfirmYesNo" type="button" class="btn btn-primary btn-ok">Eliminar</button>
                                        <button id="btnNoConfirmYesNo" type="button" class="btn btn-default">Cancelar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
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