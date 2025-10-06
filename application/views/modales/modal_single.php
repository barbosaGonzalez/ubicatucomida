<!--modal inicio-->
    <div class="modal" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="text-danger fa fa-times"></i></button>
                    <h4 class="modal-title" id="myModalLabel"><i class="text-muted fa fa-shopping-cart"></i> <strong>Confirma tu pedido</strong></h4>
                </div>
                <div class="modal-body">  
                    <table class="pull-left col-md-12 ">
                        <tbody>
                            <label>Pedido a nombre de: <?php echo $this->session->userdata('nombre_completo'); ?> </label><br>
                            <label>Dirección de envio: <?php echo $this->session->userdata('direccion'); ?></label>
                            <tr>
                                <th>Nombre del platillo:</th>
                                <th>Cuantos:</th>
                                <th>Precio:</th>
                            </tr>
                             <tr>
                                 <td id="lblNombre"></td>
                                 <td><input class="form-control" type="number" id="iCuantos" name="iCuantos" onfocusout="establecerTotal()" value="1"></td>
                                 <td id="lblPrecio" class="h5"></td>
                             </tr> 
                        </tbody>
                    </table>
                    <div class="clearfix"></div>
                    <p class="open_info hide">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
                </div>
                <div class="modal-footer">
                    <div class="text-left pull-left col-md-3">
                        Total: <br/> 
                        <span class="h3 text-muted" id="lblTotal"><strong></strong></span>
                    </div>
                    <button id="btnYesConfirmYesNo" type="button" class="btn btn-primary btn-ok">Confirmar</button>
                    <button id="btnNoConfirmYesNo" type="button" class="btn btn-default">Cancelar</button>
                </div>
            </div>
        </div>
    </div>
    <!--modal final-->


<div id="myModalAlerta" class="modal fadebs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Exito</h4>
      </div>
      <div class="modal-body">
        <p>Producto agrertgado</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-dismiss="modal">OK</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<div id="myModalAlerta2" class="modal fadebs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Problema</h4>
      </div>
      <div class="modal-body">
        <p>Necesitas iniciar sesion para poder comprar</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
