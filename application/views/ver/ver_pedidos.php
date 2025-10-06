<div id="page-wrapper">
    <div class="row">
        <div id="ponermensaje" class="col-lg-12">
            <h1 class="page-header">Pedidos</h1>
            <ol class="breadcrumb">
                <li>
                    <i class="fa fa-dashboard"></i>  <a href="<?php echo base_url()?>panel">Inicio</a>
                </li>
                <li class="active">
                    <i class="fa fa-cutlery"></i> Ver pedidos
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
                    Tablas de datos mostrando los pedidos guardados.
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <div class="dataTable_wrapper">
                        <table class="table table-striped table-bordered table-hover" id="dataTables-example4">
                            <thead>
                                <tr>
                                    <th>Id pedido</th>
                                    <th>Restaurante</th>
                                    <th>Usuario</th>
                                    <th>Platillo</th>
                                    <th>Total</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($pedidos>0): ?>
                                    <?php foreach ($pedidos as $pedido): ?>  
                                        <tr id="<?php echo $pedido['id_pedido']?>" class="odd gradeX">
                                            <td><?php echo $pedido['id_pedido'] ?></td>
                                            <td><?php echo $pedido['nombre_res'] ?></td>
                                            <td><?php echo $pedido['nombre_user'] ?></td>
                                            <td><?php echo $pedido['nombre_pla'] ?></td>
                                            <td><?php echo $pedido['total'] ?></td>
                                            <td>
                                                <a  title="Eliminar <?php echo $pedido['nombre_pla']?>" onclick="AsyncConfirmYesNo('<?php echo $pedido['id_pedido']?>', 'Eliminar pedido ', '¿Seguro que quieres eliminar el pedido <?php echo $pedido['nombre_pla']?>?', 'Eliminar', 6)">
                                                    <span class="glyphicon glyphicon-remove"></span>
                                                </a>&nbsp;&nbsp;
                                                <a title="Editar" href="<?php echo base_url()?>restaurantes/editarpedido/<?php echo $pedido['id_pedido']?>">
                                                    <span class="glyphicon glyphicon-edit"></span>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>                    </div>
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