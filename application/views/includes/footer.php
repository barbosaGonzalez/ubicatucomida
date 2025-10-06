        </div>
        <footer style="background:#1e1e1e;" id="footer">
            <div class="container">
                <p class="credit">
                    
                    <ul class="list-inline">
                        <li>
                        <p class="text-muted">
                            2015 <span class="glyphicon glyphicon-copyright-mark"></span> Derechos reservados | Ubica, observa, selecciona y pide tu comida | <a target="_blank" href="http://hectormanzo.github.io/" style="text-decoration:none">Pegasus Technology</a>.
                        </p>
                        </li>
                        <li>
                            <a href="#" class="btn-social btn-outline"><i class="fa fa-fw fa-facebook"></i></a>
                        </li>
                        <li>
                            <a href="#" class="btn-social btn-outline"><i class="fa fa-fw fa-google-plus"></i></a>
                        </li>
                        <li>
                            <a href="#" class="btn-social btn-outline"><i class="fa fa-fw fa-twitter"></i></a>
                        </li>
                        <li>
                            <a href="#" class="btn-social btn-outline"><i class="fa fa-fw fa-linkedin"></i></a>
                        </li>
                    </ul>
                </p>
            </div>
        </footer>
        <div class="scroll-top-wrapper ">
          <span class="scroll-top-inner">
            <i class="fa fa-2x fa-arrow-circle-up"></i>
          </span>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="pass-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-keyboard="false" data-backdrop="static">
          <div class="modal-dialog" role="document">
             <div class="modal-content">
                  <div class="modal-header login_modal_header">
                      <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
                      <h4 class="modal-title" id="myModalLabel">¡Olvidaste tu contraseña?</h4>
                  </div>
                  <div class="modal-body">
                    <div class="form-group">
                        <label for="username">Usuario</label>
                        <input type="text" placeholder="" class="form-control" id="username_reset" placeholder="Tu usuario" />
                    </div>
                    <div class="form-group">
                        <label for="password">Correo</label>
                        <input type="password" placeholder="" class="form-control" id="password_reset" placeholder="Tu correo eléctronico" />
                    </div>
            
                    <button class="btn btn-block btn-danger btn-lg">Enviar contraseña</button>
                    <button class="btn btn-block btn-danger btn-lg"  data-dismiss="modal">Cancelar</button>
                  </div>
                  <div class="clearfix"></div>
                    <div class="modal-footer login_modal_footer">
                    </div>
              </div>
          </div>
        </div>
        
        <script type="text/javascript" src="js/bootbox.min.js"></script>
        <script type="text/javascript" src="js/jquery-1.10.2.min.js"></script>
        <script type="text/javascript" src="js/jquery.js"></script>
        <script type="text/javascript" src="js/jquery-ui.js"></script>
        <script type="text/javascript" src="bower_components/jquery/dist/jquery.min.js"></script>
        <script type="text/javascript" src="js/bootstrap.min.js"></script>
        <script type="text/javascript" src="js/bootstrap-tabs.js"></script>
        <script type="text/javascript" src="bower_components/metisMenu/dist/metisMenu.min.js"></script>
        <script type="text/javascript" src="bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.min.js"></script>
        <script type="text/javascript" src="dist/js/sb-admin-2.js"></script>
        <script type="text/javascript" src="js/bootstrap-tokenfield.min.js"></script>
        <script type="text/javascript" src="js/bootstrap-tokenfield.js"></script>
        <script type="text/javascript" src="js/typeahead.bundle.min.js"></script>
        <script type="text/javascript" src="js/wow.min.js"></script>
        <?php if(isset($js))
        {foreach ($js as $j): ?>
            <script  type="text/javascript" src="js/ubicatucomida/<?php echo $j ?>.js"></script>
        <?php endforeach; 
        }?>
        <script type="text/javascript" src="js/ubicatucomida/ubicatucomida.js"></script>
    </body>
</html>