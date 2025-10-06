    <div id="page-wrapper">
        <div class="row">
            <div  id="ponermensaje" class="col-lg-12">
                <h1 class="page-header">Usuarios</h1>
                <ol class="breadcrumb">
                    <li>
                        <i class="fa fa-dashboard"></i>  <a href="<?php echo base_url()?>panel">Inicio</a>
                    </li>
                    <li class="active">
                        <i class="fa fa-user"></i> Usuarios
                    </li>
                </ol>
                <?php if(isset($agregado)): ?>
                <div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <i class="fa fa-info-circle"></i>  <strong>Usuario</strong> <?php echo $mensaje?>
                </div>
            <?php endif; ?>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div  class="row">
            <div class="col-lg-12">
            	<ul class="nav nav-tabs" role="tablist">
			        <li role="presentation" class="active"><a href="#usuarios" aria-controls="usuarios" role="tab" data-toggle="tab">Clientes</a></li>
			        <li role="presentation"><a href="#restauranteros" aria-controls="restauranteros" role="tab" data-toggle="tab">Restauranteros</a></li>
			    </ul>
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane active" id="usuarios">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Tablas de datos mostrando los usuarios.
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="dataTable_wrapper">
                                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                        <thead>
                                            <tr>
                                                <th>Nombre(s)</th>
                                                <th>Apellidos</th>
                                                <th>Nick</th>
                                                <th>Correo</th>
                                                <th>Telefono</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(count($usuarios)>0): ?>
                                                <?php foreach ($usuarios as $usuario): ?>
                                                    <tr id="<?php echo $usuario['id_usuario']?>" class="odd gradeX">
                                                        <td><?php echo $usuario['nombre'] ?></td>
                                                        <td><?php echo $usuario['appat'] ?>&nbsp;<?php echo $usuario['apmat'] ?></td>
                                                        <td><?php echo $usuario['nick'] ?></td>
                                                        <td><?php echo $usuario['correo'] ?></td>
                                                        <td><?php echo $usuario['telefono'] ?></td>
                                                        <td>
                                                            <a title="Dar de baja <?php echo $usuario['nick']?>" onclick="AsyncConfirmYesNo('<?php echo $usuario['id_usuario']?>', 'Dar de baja cliente', '¿Seguro que quieres dar de baja el cliente <?php echo $usuario['nombre']?>?', 'Dar de baja', 3)">
                                                                <span class="glyphicon glyphicon-remove"></span>
                                                            </a>&nbsp;&nbsp; 
                                                            <a title="Editar" href="<?php echo base_url()?>usuario/editar/cliente/<?php echo $usuario['id_usuario']?>">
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
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane" id="restauranteros">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Tablas de datos mostrando los restauranteros.
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="dataTable_wrapper">
                                    <table class="table table-striped table-bordered table-hover" id="dataTables-example2">
                                        <thead>
                                            <tr>
                                                <th>Nombre(s)</th>
                                                <th>Apellidos</th>
                                                <th>Nick</th>
                                                <th>Correo</th>
                                                <th>Telefono</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(count($restauranteros)>0): ?>
                                                <?php foreach ($restauranteros as $restaurantero): ?>
                                                    <tr id="<?php echo $restaurantero['id_usuario']?>" class="odd gradeX">
                                                        <td><?php echo $restaurantero['nombre'] ?></td>
                                                        <td><?php echo $restaurantero['appat'] ?>&nbsp;<?php echo $restaurantero['apmat'] ?></td>
                                                        <td><?php echo $restaurantero['nick'] ?></td>
                                                        <td><?php echo $restaurantero['correo'] ?></td>
                                                        <td><?php echo $restaurantero['telefono'] ?></td>
                                                        <td> 
                                                            <a  title="Dar de baja <?php echo $restaurantero['nick']?>" onclick="AsyncConfirmYesNo('<?php echo $restaurantero['id_usuario']?>', 'Dar de baja restaurantero', '¿Seguro que quieres dar de baja el restaurantero <?php echo $restaurantero['nombre']?>?', 'Dar de baja', 4)">
                                                                <span class="glyphicon glyphicon-remove"></span>
                                                            </a>&nbsp;&nbsp;
                                                            <a  title="Editar usuario" href="<?php echo base_url()?>usuario/editar/restaurantero/<?php echo $restaurantero['id_usuario']?>">
                                                                <span class="glyphicon glyphicon-edit"></span>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                <!-- /.table-responsive -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
    </div>
    <!-- /.row -->
</div>
<!-- /#page-wrapper -->

