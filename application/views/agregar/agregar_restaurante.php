<div id="page-wrapper">
    <div class="row">
        <div id="ponermensaje" class="col-lg-9">
            <h1 class="page-header">&nbsp;<?php echo $tituloHeader ?></h1>
            <?php if(isset($_SESSION['nick'])): ?>
                <ol class="breadcrumb">
                    <li>
                        <i class="fa fa-dashboard"></i> <a href="<?php echo base_url()?>panel">Inicio</a>
                    </li>
                    <li>
                        <i class="fa fa-cutlery"></i> <a href="<?php echo base_url()?>ver_restaurantes">Restaurantes</a>
                    </li>
                    <li class="active">
                        <?php if($boton=="Guardar"): ?>
                            <i class="fa fa-user"></i> Editar
                        <?php else: ?>
                            <i class="fa fa-user"></i> Agregar
                        <?php endif; ?>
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
                    Esta información es necesaria antes de que tu restaurante aparezca en la página.
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <?php if($boton=="Guardar"): ?>
                                <form action="<?php echo $valor ?>/<?php echo $contenido[0]["id_restaurante"] ?>" method="POST" role="form"  target="_self" onsubmit="return pregunta();">
                            <?php else: ?>
                                <form action="#" method="POST" role="form" enctype="multipart/form-data">
                            <?php endif; ?>
                            <div class="form-group col-lg-12">
                                <label>Nombre del restaurante</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-cutlery"></i></span>
                                    <?php if($boton=="Guardar"): ?>
                                        <input class="form-control" required id="nombre-restaurante" name="nombre-restaurante" value="<?php echo $contenido[0]["nombre"]?>">
                                    <?php else: ?>
                                        <input autofocus class="form-control" required id="nombre-restaurante" name="nombre-restaurante" placeholder="Ingresa el nombre del establecimiento">
                                    <?php endif; ?>
                                    <p class="help-block"></p>
                                </div>
                            </div>
                            <div class="col-lg-6 form-group">
                              <label class="control-label" for="name">Municipio</label>
                              <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-globe"></i></span>
                                <?php if($boton=="Guardar"): ?>
                                     <select name="municipio" id="municipio" class="form-control" onchange="obtenerCodigos()">
                                        <option value="<?php echo $contenido[0]["Municipio"]?>"><?php echo $contenido[0]["Municipio"]?></option>
                                <?php else: ?>
                                    <select name="municipio" id="municipio" class="form-control" required="required" onchange="obtenerCodigos()">
                                        <option value="0">Seleccione uno</option>
                                <?php endif; ?>
                                  <?php foreach ($municipios as $municipio):?>
                                    <option value="<?php echo $municipio->id_municipio?>"><?php echo $municipio->Municipio?></option>
                                  <?php endforeach;?>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-6 form-group">
                              <label class="control-label" for="name">Codigo postal</label>
                              <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-globe"></i></span>
                                <?php if($boton=="Guardar"): ?>
                                    <select name="codigo" id="codigo" class="form-control" onchange="obtenerColonias()">
                                        <option value="<?php echo $contenido[0]["codigo"]?>"><?php echo $contenido[0]["codigo"]?></option>
                                <?php else: ?>
                                    <select name="codigo" id="codigo" class="form-control" required="required" onchange="obtenerColonias()">
                                        <option value="0">Seleccione uno</option>
                                <?php endif; ?>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-6 form-group">
                              <label class="control-label" for="name">Colonias</label>
                              <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-globe"></i></span>
                                <?php if($boton=="Guardar"): ?>
                                    <select name="colonia" id="colonia" class="form-control">
                                        <option value="<?php echo $contenido[0]["colonia"]?>"><?php echo $contenido[0]["colonia"]?></option>
                                <?php else: ?>
                                    <select name="colonia" id="colonia" class="form-control" required="required">
                                        <option value="0">Seleccione una</option>
                                <?php endif; ?>
                                </select>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-6 form-group">
                              <label class="control-label" for="name">Calle y número</label>
                              <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-map-marker"></i></span>
                                <?php if($boton=="Guardar"): ?>
                                    <input class="form-control" required id="domicilio-restaurante" name="domicilio-restaurante" value="<?php echo $contenido[0]["calle_numero"]?>">
                                <?php else: ?>
                                    <input type="text" class="form-control" id="domicilio-restaurante" name="domicilio-restaurante" placeholder="Ingresa tu calle y número">
                                <?php endif; ?>
                              </div>
                            </div>
                            <div class="form-group col-lg-12">
                                <label>Teléfono</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-phone"></i></span>
                                    <?php if($boton=="Guardar"): ?>
                                        <input class="form-control" type="tel" required id="telefono-restaurante" name="telefono-restaurante" pattern="^\([0-9]{1,3}\)[0-9]{3}\-[0-9]{4}$" title="Lada entre parentesis seguido de 3 números, guión y los utimos 4 números" value="<?php echo $contenido[0]["telefono"]?>">
                                    <?php else: ?>
                                        <input class="form-control" type="tel" required id="telefono-restaurante" name="telefono-restaurante" pattern="^\([0-9]{1,3}\)[0-9]{3}\-[0-9]{4}$" title="Lada entre parentesis seguido de 3 números, guión y los utimos 4 números" placeholder="Ingresa el teléfono del establecimiento">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group col-lg-12">
                                <label>Encargado</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                    <?php if($boton=="Guardar"): ?>
                                        <input type="text" class="form-control" id="encargado-restaurante" name="encargado-restaurante" value="<?php echo $contenido[0]["encargado"]?>" readonly>
                                    <?php else: ?>
                                        <?php if($this->session->userdata('nivel')==2): ?>
                                            <input type="hidden" value="<?php echo $this->session->userdata('idUser')?>" id="encargado-id"></input>
                                            <input class="form-control" id="encargado-restaurante" name="encargado-restaurante" readonly value="<?php echo $this->session->userdata('nombre_completo'); ?>">
                                        <?php else: ?>
                                            <select class="form-control" id="encargado-restaurante" name="encargado-restaurante">
                                                <?php foreach ($usuario as $user): ?>
                                                    <option value="<?php echo $user["id_usuario"] ?>"><?php echo $user["nombre"]." ".$user["appat"]." ".$user["apmat"] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group col-lg-12">
                                <label>Imágen de restaurate</label>
                                <p class="help-block">Puedes agregar imágen de ti mismo. Se permite solo el formato .jpg con un tamaño máximo de 2000 KB.</p>
                                <input type="file" name="userfile" id="userfile">
                            </div>
                            <div class="form-group col-lg-12">
                                <label>Escribe una breve desripción de tu restaurante</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-font"></i></span>
                                    <?php if($boton=="Guardar"): ?>
                                        <textarea class="form-control" required rows="3" name="descripcion-restaurante"><?php echo $contenido[0]["descripcion"]?></textarea>
                                    <?php else: ?>
                                        <textarea class="form-control" required rows="3" id="descripcion-restaurante" name="descripcion-restaurante" placeholder="La descripción no debe superar las 300 palabras."></textarea>
                                    <?php endif; ?>
                                </div>
                            </div>
                             <div class="form-group col-lg-12">
                                <label>Horario</label><br>
                                <?php if($boton=="Guardar"): ?>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                        <input class="form-control" required id="horario-restaurante" name="horario-restaurante" value="<?php echo $contenido[0]["horarios"]?>">
                                    </div>
                                <?php else: ?>
                                    <div class="row">
                                        <div class="col-md-6">
                                            Desde: 
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                                    <input class="form-control" required type="time" id="horario-restaurante1" name="horario-restaurante1" value="09:00:00" max="22:30:00" min="06:00:00" step="1">
                                                </div>
                                        </div>
                                        <div class="col-md-6">
                                            Hasta: 
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                                    <input class="form-control" required type="time" id="horario-restaurante2" name="horario-restaurante2" value="21:45:00" max="22:30:00" min="06:00:00" step="1">
                                                </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="row col-lg-12">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Selecciona el tipo de lugar</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-tag"></i></span>
                                            <?php if($boton=="Guardar"): ?>
                                                <select class="form-control" name="lugar-restaurante" value="<?php echo $contenido[0]["tipo_lugar"]?>">
                                            <?php else: ?>
                                                <select class="form-control" name="lugar-restaurante" id="lugar-restaurante">
                                            <?php endif; ?>
                                                    <option>Taquería</option>
                                                    <option>Tortería</option>
                                                    <option>Pizzería</option>
                                                    <option>Cafetería</option>
                                                    <option>Fast food</option>
                                                </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Selecciona la zona</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-globe"></i></span>
                                            <?php if($boton=="Guardar"): ?>
                                                <select class="form-control" name="zona-restaurante" value="<?php echo $contenido[0]["zona"]?>">
                                            <?php else: ?>
                                                <select class="form-control" name="zona-restaurante" id="zona-restaurante">
                                            <?php endif; ?>
                                                    <option>Zona A</option>
                                                    <option>Zona B</option>
                                                    <option>Zona C</option>
                                                    <option>Zona D</option>
                                                </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-lg-12">
                                <label>Selecciona los servicios de tu restaurante</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-tags"></i></span>
                                    <?php if($boton=="Guardar"): ?>
                                        <select multiple class="form-control" name="servicio-restaurante" value="<?php echo $contenido[0]["servicios"]?>">
                                    <?php else: ?>
                                        <select multiple class="form-control" id="servicio-restaurante" name="servicio-restaurante">
                                    <?php endif; ?>
                                            <option>Pago con tarjéta de crédito/débito</option>
                                            <option>Vallet parking</option>
                                            <option>Estacionamiento</option>
                                            <option>Zona de fumadores</option>
                                            <option>Servicio a domicilio</option>
                                            <option>Ninguno</option>
                                        </select>
                                </div>
                            </div>
                            <div class="row col-lg-12">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Selecciona el género del lugar</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-tag"></i></span>
                                            <?php if($boton=="Guardar"): ?>
                                                <select class="form-control" name="genero-restaurante" value="<?php echo $contenido[0]['genero']?>">
                                            <?php else: ?>
                                                <select class="form-control" name="genero-restaurante" id="genero-restaurante">
                                            <?php endif; ?>
                                                    <option>Americana</option>
                                                    <option>Argentina</option>
                                                    <option>Mexicana</option>
                                                    <option>Italiana</option>
                                                    <option>Cubana</option>
                                                    <option>China</option>
                                                    <option>Francesa</option>
                                                    <option>Japonesa</option>
                                                    <option>Pescados y mariscos</option>
                                                    <option>Oaxaqueña</option>
                                                    <option>Café/Té</option>
                                                </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Selecciona el rango de precios (en pesos)</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-usd"></i></span>
                                            <?php if($boton=="Guardar"): ?>
                                                <select class="form-control" name="precio-restaurante" value="<?php echo $contenido[0]["precios_rango"]?>">
                                            <?php else: ?>
                                                <select class="form-control" name="precio-restaurante" id="precio-restaurante">
                                            <?php endif; ?>
                                                    <option>50-100</option>
                                                    <option>100-150</option>
                                                    <option>200-250</option>
                                                    <option>300-350</option>
                                                    <option>400-450</option>
                                                </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row col-lg-12">
                                <?php if($boton=="Guardar"): ?>
                                    <button title="Editar restaurante" type="submit" class="btn btn-primary"><?php echo $boton?></button>
                                <?php else: ?>
                                    <button title="Agregar restaurante" type="button" onclick="guardarRestaurante('<?php echo $this->session->userdata("nivel")?>')" class="btn btn-primary"><?php echo $boton?></button>
                                <?php endif; ?>
                                    <button title="Borrar todos los campos" type="reset" class="btn btn-default">Borrar todo</button>
                            </div>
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
<script type="text/javascript">
    function pregunta()
    { 
        if (confirm('¿Estas seguro de editar los datos?'))
            return true;
        return false;
    } 
</script>