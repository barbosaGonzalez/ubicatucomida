</nav>
<div class="container">
    <div class="omb_login">
        <h3 class="omb_authTitle">Ingresa ó <a title="Crear cuenta" href="registrar/cliente">Registrate</a></h3>
        <!--<div class="row omb_row-sm-offset-3 omb_socialButtons">
            <div class="col-xs-4 col-sm-2">
                <a href="#" class="btn btn-lg btn-block omb_btn-facebook">
                    <i class="fa fa-facebook visible-xs"></i>
                    <span class="hidden-xs">Facebook</span>
                </a>
            </div>
            <div class="col-xs-4 col-sm-2">
                <a href="#" class="btn btn-lg btn-block omb_btn-twitter">
                    <i class="fa fa-twitter visible-xs"></i>
                    <span class="hidden-xs">Twitter</span>
                </a>
            </div>  
            <div class="col-xs-4 col-sm-2">
                <a href="#" class="btn btn-lg btn-block omb_btn-google">
                    <i class="fa fa-google-plus visible-xs"></i>
                    <span class="hidden-xs">Google+</span>
                </a>
            </div>  
        </div>-->

        <div class="row omb_row-sm-offset-3 omb_loginOr">
            <div class="col-xs-12 col-sm-6">
                <hr class="omb_hrOr">
                <span class="omb_spanOr">ó</span>
            </div>
        </div>

        <div class="row omb_row-sm-offset-3">
            <div class="col-xs-12 col-sm-6">    
                <form class="omb_loginForm" action="" autocomplete="off" method="POST">
                    <div clas="form-group">
                        <div id="input_usuario" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user"></i></span>
                            <input type="text" class="form-control" id="nickname" required autofocus name="nickname" placeholder="Nombre de usuario">
                        </div>
                        <span class="help-block"></span>
                    </div>  
                    <div clas="form-group">              
                        <div id="input_contra" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                            <input  type="password" class="form-control" id="password" required onkeypress="return esEnter(event)" name="password" placeholder="Contraseña">
                        </div>
                    </div>
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <i class="fa fa-info-circle"></i> <?php echo $error ?>
                        </div>
                    <?php endif; ?>
                    <!-- Change this to a button or input when using this as a form -->
                    <span class="form-control-feedback loading2"><img src="imagenes/Preloader_3.gif"></span><br>
                    <button title="Ingresar" class="btn btn-lg btn-success btn-block" type="button" onclick="verificarUsuario()">Ingresar</button>
                </form>
            </div>
        </div>
        <div id="ponermensaje" class="row omb_row-sm-offset-3">
            <div class="col-xs-12 col-sm-3">
                <label class="checkbox">
                    <input type="checkbox" name="remember" id="remember" value="Recuerdame">Recuerdame
                </label>
            </div>
            <div class="col-xs-12 col-sm-3">
                <p class="omb_forgotPwd">
                    <a href="#">¿Olvidaste tu contraseña?</a>
                </p>
            </div>
        </div>
    </div>
</div>
