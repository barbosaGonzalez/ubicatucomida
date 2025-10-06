<div id="page-wrapper">
	<div class="row">
        <div id="ponermensaje" class="col-lg-9">
            <h1 class="page-header">&nbsp;Agregar complemento</h1>
            <?php if(isset($_SESSION['nick'])): ?>
                <ol class="breadcrumb">
                    <li>
                        <i class="fa fa-dashboard"></i> <a href="<?php echo base_url()?>panel">Inicio</a>
                    </li>
                    <li>
                        <i class="fa fa-user"></i> <a href="#">Platillos</a>
                    </li>
                    <li class="active">
                        <i class="fa fa-user"></i> Agregar complemento
                    </li>
                </ol>
            <?php endif; ?>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
    <div class="row">
        <div class="col-lg-9">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Esta información es necesaria antes de que tu complemento aparezca en la página.
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form action="complementos/agregarComplemento" method="POST" role="form">
                                <div class="form-group">
                                    <label>Selecciona el restaurnte</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-cutlery"></i></span>
                                        <select class="form-control" id="restaurante-complemento" name="restaurante-complemento">
                                            <?php foreach ($restaurantes as $restaurnte)
                                            { ?>
                                                <option value="<?php echo $restaurnte['id_restaurante']?>"><?php echo $restaurnte['nombre']?></option>
                                            <?php } ?>
                                        </select>
                                    </div>                                    
                                </div>
                                <div class="form-group">
                                    <label>Nombre del Complemento</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-cutlery"></i></span>
                                        <input class="form-control" required id="nombre-complemeto" name="nombre-complemento" placeholder="Ingresa el nombre del platillo">
                                    </div>
                                    <p class="help-block"></p>
                                </div>
                                <div class="form-group">
                                    <label>Precio del complemento</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-usd"></i></span>
                                        <input class="form-control" required id="precio-complemento" name="precio-complemento" pattern="\d+(\.\d{2})?" title="Ejemplo: 99.99" placeholder="Ingresa el precio del complemento (Ejemplo 99.99)">
                                    </div>
                                    <p class="help-block"></p>
                                </div>
                                <button title="Agregar complemento" type="button" onclick="guardarComplemento()" class="btn btn-primary">Agregar</button>
                                <button title="Borrar todos los campos" type="reset" class="btn btn-default">Borrar todo</button>
                            </form>
                        </div>
                        <!-- /.col-lg-6 (nested) -->
                    </div>
                    <!-- /.row (nested) -->
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
        </div>
    </div>
</div>