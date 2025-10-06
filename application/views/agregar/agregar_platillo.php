<div id="page-wrapper">
	<div class="row">
        <div id="ponermensaje" class="col-lg-9">
            <h1 class="page-header">&nbsp;Agregar platillo</h1>
            <?php if(isset($_SESSION['nick'])): ?>
                <ol class="breadcrumb">
                    <li>
                        <i class="fa fa-dashboard"></i> <a href="<?php echo base_url()?>panel">Inicio</a>
                    </li>
                    <li>
                        <i class="fa fa-user"></i> <a href="#">Platillos</a>
                    </li>
                    <li class="active">
                        <i class="fa fa-user"></i> Agregar platillo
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
                    Esta información es necesaria antes de que tu platillo aparezca en la página.
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form action="platillos/agregarPlatillo" method="POST" role="form">
                                <div class="form-group">
                                    <label>Selecciona el restaurante</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-cutlery"></i></span>
                                        <select class="form-control" id="restaurante-platillo" name="restaurante-platillo">
                                                <?php foreach ($restaurantes as $restaurnte)
                                                { ?>
                                                    <option value="<?php echo $restaurnte['id_restaurante']?>"><?php echo $restaurnte['nombre']?></option>
                                                <?php } ?>
                                        </select>                                        
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Nombre del platillo</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-cutlery"></i></span>
                                        <input class="form-control" required id="nombre-platillo" autofocus name="nombre-platillo" placeholder="Ingresa el nombre del platillo">
                                    </div>
                                    <p class="help-block"></p>
                                </div>
                                <div class="form-group">
                                    <label>Precio</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-usd"></i></span>
                                        <input class="form-control" required id="precio-platillo" pattern="\d+(\.\d{2})?" title="Ejemplo: 99.99" name="precio-platillo" placeholder="Ingresa el precio del platillo (Ejemplo 99.99)">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Ingredientes</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-tag"></i></span>
                                        <input class="form-control" placeholder="Ingresa los ingredientes presionando enter" required type="text" name="ingredientes-platillo" id="tokenfield-typeahead" value="">
                                    </div>
                                    
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                         <div class="form-group">
                                            <label>Este platillo es para:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                                <input class="form-control" type="numeric" required id="personas-platillo" name="personas-platillo" placeholder="Ingresa para cantidad de personas que cubre este platillo">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Calorias</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="glyphicon glyphicon-heart"></i></span>
                                                <input class="form-control" type="numeric" required id="calorias-platillo" name="calorias-platillo" placeholder="Ingresa la cantidad de colorias">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button title="Agregar platillo" type="button" onclick="guardarPlatillo()" class="btn btn-primary">Agregar</button>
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