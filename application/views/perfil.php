<div id="page-wrapper">
  <div class="row">
        <div class="col-lg-9">
            <h1 class="page-header">&nbsp;Editar Perfil</h1>
            <?php if(isset($_SESSION['nick'])): ?>
                <ol class="breadcrumb">
                    <li>
                        <i class="fa fa-dashboard"></i> <a href="panel">Inicio</a>
                    </li>
                    <li>
                        <i class="fa fa-user"></i> Mi perfil
                    </li>
                    <li class="active">
                        <i class="fa fa-user"></i> Editar mi perfil
                    </li>
                </ol>
            <?php endif; ?>
        </div>
<!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3>Información personal</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12">
                              <form action="usuario/guardaredicion/<?php echo $contenido[0]["id_usuario"] ?>/<?php echo $contenido[0]["password"] ?>" enctype="multipart/form-data" method="POST" class="form-horizontal" role="form" target="_self" onsubmit="return preguntaEditar();">
                                <div class="text-center">
                                  <img src="imagenes/usuarios/thumbs/<?php echo $contenido[0]["foto"]?>" class="avatar img-circle img-thumbnail" alt="avatar">
                                  <h6>Cargar una foto diferente...</h6>
                                  <input type="file" name="userfile" class="text-center center-block well well-sm">
                                </div>
                                <div class="form-group">
                                  <label class="col-lg-3 control-label">Nombre(s):</label>
                                  <div class="col-lg-8">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                      <input required autofocus id="nombre" name="nombre" class="form-control" value="<?php echo $contenido[0]["nombre"]?>" type="text">
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-lg-3 control-label">Apellido paterno:</label>
                                  <div class="col-lg-8">
                                    <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                      <input required class="form-control" id="apellido_paterno" name="apellido_paterno" value="<?php echo $contenido[0]["appat"]?>" type="text">
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-lg-3 control-label">Apellido materno:</label>
                                  <div class="col-lg-8">
                                    <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                      <input required class="form-control" id="apellido_paterno" name="apellido_materno" value="<?php echo $contenido[0]["apmat"]?>" type="text">
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-lg-3 control-label">Nick:</label>
                                  <div class="col-lg-8">
                                    <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                      <input required class="form-control" readonly id="nick" name="nick" value="<?php echo $contenido[0]["nick"]?>" type="text">
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-lg-3 control-label">Correo electronico:</label>
                                  <div class="col-lg-8">
                                    <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-envelope"></i></span>
                                      <input required class="form-control" id="correo" name="correo" value="<?php echo $contenido[0]["correo"]?>" type="email">
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-md-3 control-label">Password:</label>
                                  <div class="col-md-8">
                                    <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                                      <input required class="form-control" id="password" name="password" value="<?php echo $contenido[0]["password"]?>" type="password">
                                    </div>
                                  </div>
                                </div>
                                <!--<div class="form-group">
                                  <label class="col-md-3 control-label">Confirm password:</label>
                                  <div class="col-md-8">
                                    <input required class="form-control" value="<?php //echo $contenido[0]["password"]?>" type="password">
                                  </div>
                                </div>-->
                                <div class="form-group">
                                  <label class="col-lg-3 control-label">Domicilio:</label>
                                  <div class="col-lg-8">
                                    <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-globe"></i></span>
                                      <input required class="form-control" id="domicilio" name="domicilio" value="<?php echo $contenido[0]["domicilio"]?>" type="text">
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-lg-3 control-label">Colonia:</label>
                                  <div class="col-lg-8">
                                    <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-globe"></i></span>
                                      <input required class="form-control" id="colonia" name="colonia" value="<?php echo $contenido[0]["colonia"]?>" type="text">
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-lg-3 control-label">Ciudad:</label>
                                  <div class="col-lg-8">
                                    <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-globe"></i></span>
                                      <input required class="form-control" id="ciudad" name="ciudad" value="<?php echo $contenido[0]["ciudad"]?>" type="text">
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-lg-3 control-label">Teléfono:</label>
                                  <div class="col-lg-8">
                                    <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-phone"></i></span>
                                      <input required class="form-control"  id="telefono" name="telefono" value="<?php echo $contenido[0]["telefono"]?>" type="text">
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-lg-3 control-label">Número de tarjeta:</label>
                                  <div class="col-lg-8">
                                    <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-credit-card"></i></span>
                                      <input required class="form-control" id="tarjeta" name="tarjeta" value="<?php echo $contenido[0]["num_tarjeta"]?>" type="text">
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="col-md-3 control-label"></label>
                                  <div class="col-md-8">
                                    <button title="Editar usuario" type="submit" class="btn btn-primary">Editar</button>
                                    <!--<a href="#modal-dialog" class="modal-toggle" data-toggle="modal" data-href="<?php //echo base_url();?>usuario/guardaredicion/<?php //echo $contenido[0]["id_usuario"] ?>/<?php //echo $contenido[0]["password"] ?>" data-modal-type="confirm" data-modal-title="Delete Property example" data-modal-text="Are you sure you want to delete {$property.address_string}?" data-modal-confirm-url="{$base_url}residential-lettings/properties/do-delete/property/{$property.id}"><i class="icon-trash"></i> 1Modal Submit</a>-->
                                    <button class="btn btn-default" type="reset">Borrar</button>
                                  </div>
                                </div>
                              </form>
                              <!--<div id="modal-dialog" class="modal fade">
                                <div class="modal-dialog modal-sm">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                        <a href="#" data-dismiss="modal" aria-hidden="true" class="close">×</a>
                                         <h3>Are you sure</h3>
                                    </div>
                                    <div class="modal-body">
                                         <p>Do you want to submit the form?</p>
                                    </div>
                                    <div class="modal-footer">
                                      <a href="#" id="btnYes" class="btn confirm">Yes</a>
                                      <a href="#" data-dismiss="modal" aria-hidden="true" class="btn secondary">No</a>
                                    </div>
                                  </div>
                                </div>
                                </div>-->
                            </div>
                            <!-- /.col-lg-6 (nested) -->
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
  
  /*$('#modal-dialog').on('show', function() {
      var link = $(this).data('link'),
          confirmBtn = $(this).find('.confirm');
  })


  $('btnYes').click(function() {
    
      // handle form processing here
      
      alert('submit form');
      $('form').submit();
    
  });*/

</script>
