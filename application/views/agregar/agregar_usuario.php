<?php if(!isset($_SESSION['nick'])): ?>
    </nav><div class="container col-md-offset-1">
<?php else: ?>
    <div id="page-wrapper">
<?php endif; ?>
<div class="row">
    <div id="ponermensaje" class="col-lg-9">
        <h1 class="page-header">&nbsp;<?php echo $tituloHeader ?></h1>
        <?php if(isset($_SESSION['nick'])): ?>
            <ol class="breadcrumb">
                <li>
                    <i class="fa fa-dashboard"></i> <a href="<?php echo base_url()?>panel">Inicio</a>
                </li>
                <li>
                    <i class="fa fa-user"></i> <a href="<?php echo base_url()?>ver_usuarios">Usuarios</a>
                </li>
                <li class="active">
                    <?php if($boton=="Guardar"): ?>
                        <i class="fa fa-user"></i> Editar
                    <?php else: ?>
                        <i class="fa fa-user"></i> <?php echo $titulo ?>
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
            <?php if(isset($mensaje)): ?>
                <div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <i class="fa fa-info-circle"></i>  <?php echo $mensaje ?>
                </div>
            <?php endif; ?>
            <div class="panel panel-default">
                <div class="panel-heading">
                    Esta información es necesaria antes de que puedas realizar acciones en la página.
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <?php if($boton=="Guardar"): ?>
                                <form action="usuario/guardarEdicion/<?php echo $contenido[0]["id_usuario"] ?>/<?php echo $contenido[0]["password"] ?>" method="POST" role="form" target="_self" onsubmit="return pregunta();">
                            <?php else: ?>
                                <form action="#" method="POST" role="form" enctype="multipart/form-data">
                            <?php endif; ?>
                                <div class="form-group">
                                    <label>Nombre</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                        <?php if($boton=="Guardar"): ?>
                                            <input class="form-control" type="text" id="nombre" name="nombre" value="<?php echo $contenido[0]["nombre"]?>">
                                        <?php else: ?>
                                            <input required autofocus class="form-control" type="text" id="nombre" name="nombre" placeholder="Ingresa nombre(s)">
                                        <?php endif; ?>
                                        <p class="help-block"></p>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Apellido Paterno</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                        <?php if($boton=="Guardar"): ?>
                                            <input class="form-control" type="text" id="apellido_paterno" name="apellido_paterno" value="<?php echo $contenido[0]["appat"]?>">
                                        <?php else: ?>
                                            <input required class="form-control" type="text" id="apellido_paterno" name="apellido_paterno" placeholder="Ingresa apellido">
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Apellido Materno</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                        <?php if($boton=="Guardar"): ?>
                                            <input class="form-control" type="text" id="apellido_materno" name="apellido_materno" value="<?php echo $contenido[0]["apmat"]?>">
                                        <?php else: ?>
                                            <input required class="form-control" type="text" id="apellido_materno" name="apellido_materno" placeholder="Ingresa apellido">
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Nombre de usuario</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                        <?php if($boton=="Guardar"): ?>
                                            <input class="form-control" readonly type="text" id="nick" name="nick" value="<?php echo $contenido[0]["nick"]?>">
                                        <?php else: ?>
                                            <input required onfocusout="validarNick()" class="form-control" type="text" id="nick" name="nick" placeholder="Ingresa nombre de usuario">
                                            <span class="form-control-feedback loading2"><img src="<?php echo base_url() ?>imagenes/Preloader_5.gif"></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Correo electronico</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-envelope"></i></span>
                                        <?php if($boton=="Guardar"): ?>
                                            <input class="form-control" type="email" id="correo" name="correo" value="<?php echo $contenido[0]["correo"]?>">
                                        <?php else: ?>
                                            <input required onfocusout="validarCorreo()" class="form-control" type="email" id="correo" name="correo" placeholder="ejemplo@ejemplo.com">
                                            <span class="form-control-feedback loading2"><img src="<?php echo base_url() ?>imagenes/Preloader_5.gif"></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <!--<div class="form-group"><label>Contraseña</label><input class="form-control" type="password" id="password" name="password" value="<?php echo $contenido[0]["password"]?>"></div>-->
                                <?php if($boton!="Guardar"): ?>
                                    <div class="form-group">
                                        <label>Contraseña</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                                            <input required class="form-control" type="password" id="password" name="password" placeholder="Ingresa contraseña">
                                        </div>
                                    </div>
                                    <!--<div class="form-group"><label>Repetir contraseña</label><input class="form-control" type="password" id="rep_password" name="rep_password" placeholder="Ingresa contraseña"></div>-->
                                    <div class="form-group">
                                        <label>Imágen de perfil</label>
                                        <p class="help-block">Puedes agregar imágen de ti mismo. Se permite solo el formato .jpg con un tamaño máximo de 2000 KB.</p>
                                        <input type="file" name="userfile" id="userfile">
                                    </div>
                                <?php endif; ?>
                                <!--<div class="form-group">
                                    <label>Domicilio</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-globe"></i></span>
                                        <?php if($boton=="Guardar"): ?>
                                            <input class="form-control" type="text" id="domicilio" name="domicilio" value="<?php echo $contenido[0]["domicilio"]?>">
                                        <?php else: ?>
                                            <input required class="form-control" type="text" id="domicilio" name="domicilio" placeholder="Ingresa tu domicilio">
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Colonia</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-globe"></i></span>
                                        <?php if($boton=="Guardar"): ?>
                                            <input class="form-control" type="text" id="colonia" name="colonia" value="<?php echo $contenido[0]["colonia"]?>">
                                        <?php else: ?>
                                            <input required class="form-control" type="text" id="colonia" name="colonia" placeholder="Ingresa tu colonia">
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Ciudad</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-globe"></i></span>
                                        <?php if($boton=="Guardar"): ?>
                                            <input class="form-control" type="text" id="ciudad" name="ciudad" value="<?php echo $contenido[0]["ciudad"]?>">
                                        <?php else: ?>
                                            <input required class="form-control" type="text" id="ciudad" name="ciudad" placeholder="Ingresa tu ciudad">
                                        <?php endif; ?>
                                    </div>
                                </div>-->
                                <div class="col-lg-6 form-group">
                                  <label class="control-label" for="name">Municipio</label>
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-globe"></i></span>
                                    <!--<?php if($boton=="Guardar"): ?>
                                         <select name="municipio" id="municipio" class="form-control" onchange="obtenerCodigos()">
                                            <option value="<?php echo $contenido[0]["Municipio"]?>"><?php echo $contenido[0]["Municipio"]?></option>
                                    <?php else: ?>-->
                                        <select name="municipio" id="municipio" class="form-control" required="required" onchange="obtenerCodigos()">
                                            <option value="0">Seleccione uno</option>
                                    <!--<?php endif; ?>-->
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
                                    <!--<?php if($boton=="Guardar"): ?>
                                        <select name="codigo" id="codigo" class="form-control" onchange="obtenerColonias()">
                                            <option value="<?php echo $contenido[0]["codigo"]?>"><?php echo $contenido[0]["codigo"]?></option>
                                    <?php else: ?>-->
                                        <select name="codigo" id="codigo" class="form-control" required="required" onchange="obtenerColonias()">
                                            <option value="0">Seleccione uno</option>
                                    <!--<?php endif; ?>-->
                                    </select>
                                  </div>
                                </div>
                                <div class="col-lg-6 form-group">
                                  <label class="control-label" for="name">Colonias</label>
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-globe"></i></span>
                                    <!--<?php if($boton=="Guardar"): ?>
                                        <select name="colonia" id="colonia" class="form-control">
                                            <option value="<?php echo $contenido[0]["colonia"]?>"><?php echo $contenido[0]["colonia"]?></option>
                                    <?php else: ?>-->
                                        <select name="colonia" id="colonia" class="form-control" required="required">
                                            <option value="0">Seleccione una</option>
                                    <!--<?php endif; ?>-->
                                    </select>
                                    </select>
                                  </div>
                                </div>
                                <div class="col-lg-6 form-group">
                                  <label class="control-label" for="name">Calle y número</label>
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-map-marker"></i></span>
                                    <?php if($boton=="Guardar"): ?>
                                        <input class="form-control" required id="domicilioUsuario" name="domicilioUsuario" value="<?php echo $contenido[0]["domicilio"]?>">
                                    <?php else: ?>
                                        <input type="text" class="form-control" id="domicilio-restaurante" name="domicilio-restaurante" placeholder="Ingresa tu calle y número">
                                    <?php endif; ?>
                                  </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Teléfono</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="glyphicon glyphicon-phone"></i></span>
                                                <?php if($boton=="Guardar"): ?>
                                                    <input class="form-control" type="tel" pattern="^\([0-9]{1,3}\)[0-9]{3}\-[0-9]{4}$" title="Lada entre parentesis seguido de 3 números, guión y los utimos 4 números" id="telefono" name="telefono" value="<?php echo $contenido[0]["telefono"]?>">
                                                <?php else: ?>
                                                    <input required class="form-control" type="tel" pattern="^\([0-9]{1,3}\)[0-9]{3}\-[0-9]{4}$" title="Lada entre parentesis seguido de 3 números, guión y los utimos 4 números" id="telefono" name="telefono" placeholder="(312)123-1234">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tarjeta de credito</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="glyphicon glyphicon-credit-card"></i></span>
                                                <?php if($boton=="Guardar"): ?>
                                                    <input class="form-control" type="text" pattern="^[0-9]{4}\-[0-9]{4}\-[0-9]{4}\-[0-9]{4}$" id="tarjeta" name="tarjeta" value="<?php echo $contenido[0]["num_tarjeta"]?>">
                                                <?php else: ?>
                                                    <input class="form-control" type="text" pattern="^[0-9]{4}\-[0-9]{4}\-[0-9]{4}\-[0-9]{4}$" title="16 números, cada 4 números separados por guiónes" id="tarjeta" name="tarjeta" placeholder="0000-1234-1234-0000">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php if($boton=="Guardar"): ?>
                                    <button title="Editar usuario" type="submit" class="btn btn-primary"><?php echo $boton?></button>
                                <?php else: ?>
                                    <?php if(!isset($_SESSION['nick'])):?>
                                        <label>Al registrarse, usted está de acuerdo con las <a href="<?php echo base_url(); ?>inicio/politicas">Politicas de privaciad</a> que presenta la página.</label><br>
                                    <?php endif ?>   
                                    <?php if(isset($_SESSION['nick'])):?>
                                        <button title="Agregar usuario" type="button" onclick="guardarUsuario('<?php echo $valor ?>', true)" class="btn btn-primary"><?php echo $boton?></button>
                                    <?php else: ?>
                                        <button title="Agregar usuario" type="button" onclick="guardarUsuario('<?php echo $valor ?>', false)" class="btn btn-primary"><?php echo $boton?></button>
                                    <?php endif ?>                                    
                                <?php endif; ?>
                                <button title="Borrar todos los campos" class="btn btn-default" type="reset">Borrar todo</button> 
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