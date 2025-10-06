</nav>
<hr>
<div class="container">
    <!-- Contact Form - START -->
    <div class="container">
        <div class="row">
        <div id="ponermensaje" class="col-lg-12"></div>
            <div id="mensaje" class="col-md-12">
                <div class="well well-sm">
                    <form class="form-horizontal" method="post">
                        <fieldset>
                            <legend class="text-center header-contac">Contactanos</legend>
                            <div class="form-group">
                                <span class="col-md-1 col-md-offset-2 text-center"><i class="fa fa-user bigicon"></i></span>
                                <div class="col-md-8">
                                    <?php if(isset($contenido)): ?>
                                        <input id="fname" readonly name="name" type="text" value="<?php echo $contenido[0]["nombre"]?>" class="form-control">
                                    <?php else: ?>
                                        <input id="fname" autofocus name="name" type="text" placeholder="Nombre(s)" class="form-control">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <span class="col-md-1 col-md-offset-2 text-center"><i class="fa fa-user bigicon"></i></span>
                                <div class="col-md-8">
                                    <?php if(isset($contenido)): ?>
                                        <input id="lname" readonly name="name" type="text" value="<?php echo $contenido[0]["appat"].' '.$contenido[0]["apmat"]?>" class="form-control">
                                    <?php else: ?>
                                        <input id="lname" name="name" type="text" placeholder="Apellido(s)" class="form-control">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <span class="col-md-1 col-md-offset-2 text-center"><i class="fa fa-envelope-o bigicon"></i></span>
                                <div class="col-md-8">
                                    <?php if(isset($contenido)): ?>
                                        <input id="cemail" readonly name="cemail" type="text" value="<?php echo $contenido[0]["correo"]?>" class="form-control">
                                    <?php else: ?>
                                        <input id="cemail" name="cemail" type="text" placeholder="Correo electronico" class="form-control">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <span class="col-md-1 col-md-offset-2 text-center"><i class="fa fa-phone-square bigicon"></i></span>
                                <div class="col-md-8">
                                    <?php if(isset($contenido)): ?>
                                        <input id="phone" readonly name="phone" type="text" value="<?php echo $contenido[0]["telefono"]?>" class="form-control">
                                    <?php else: ?>
                                        <input id="phone" name="phone" type="text" placeholder="Telefono" class="form-control">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <span class="col-md-1 col-md-offset-2 text-center"><i class="fa fa-envelope-o bigicon"></i></span>
                                <div class="col-md-8">
                                    <input id="asunto" name="asunto" type="text" placeholder="Asunto" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <span class="col-md-1 col-md-offset-2 text-center"><i class="fa fa-pencil-square-o bigicon"></i></span>
                                <div class="col-md-8">
                                    <textarea class="form-control" id="message" name="message" placeholder="Pon tu pensaje para nosotros aquí. Nos pondremos en contacto con usted lo antes posible." rows="7"></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12 text-center">
                                    <button type="button" onclick="enviarCoreo()" class="btn btn-primary btn-lg">Enviar mensaje</button>
                                </div>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>
<!-- Contact Form - END -->
</div>