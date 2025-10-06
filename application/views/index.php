</nav>
    <!-- Full Width Image Header -->
    <header class="header-image">
        <div class="headline">
            <div class="container">
                <h2>Ubica y pide tu comida</h2>
                <h3>Puedes buscar por género de comidas</h3>
                <form method="POST" role="form">
                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-3">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-cutlery"></i></span>
                                <select class="form-control  input-lg" id="genero_Restaurante" name="genero_Restaurante" value="">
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
                        <div class="col-md-1">
                            <button type="button" onclick="buscarGenero()" class="btn btn-lg btn-primary">Buscar</button>
                        </div>
                    </div>
                </form>
                <h3>Tambien puedes buscar por nombre de restaurante</h3>
                <form method="POST" role="form">
                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-3">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-cutlery"></i></span>
                                <input class="form-control input-lg" type="text" id="nombre_Buscar" name="nombre_Buscar" placeholder="Ingresa el nombre del restaurante">
                            </div>
                        </div>
                        <div class="col-md-1">
                            <button type="button" onclick="buscarNombre()" class="btn btn-lg btn-primary">Buscar</button>
                        <div>
                    </div>  
                </form>
            </div>
        </div>
    </header>
    <div class="container">
        <hr>
        <!-- Title -->
        <div class="row">
            <div class="col-lg-12">
                <h3>Restaurantes mas populares</h3>
            </div>
        </div>
        <!-- /.row -->
        <!-- Page Features -->
        <div class="row text-center">
            <?php if($restaurantes>0):?>
                <?php for($i=0; $i<4; $i++):?>
                    <div class="col-md-3 col-sm-6 hero-feature">
                        <div class="thumbnail">
                            <img src="imagenes/restaurantes/thumbs/<?php echo $restaurantes[$i]['imagen']?>" alt="">
                            <div class="caption">
                                <h3><?php echo $restaurantes[$i]['nombre']?></h3>
                                <p><?php echo substr($restaurantes[$i]['descripcion'], 0, 50)?></p>
                                <p>
                                    <!--<a href="<?php echo base_url()?>inicio/ver_menu/<?php echo $restaurantes[$i][$id_restaurante]?>" class="btn btn-primary">Ir al menú!</a>-->
                                    <a href="restaurantes/index/<?php echo $restaurantes[$i]['id_restaurante']?>" class="btn btn-primary">Más información</a>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            <?php else: ?>
                <div class="col-md-3 col-sm-6 hero-feature">
                <div class="thumbnail">
                    <img src="http://placehold.it/800x500" alt="">
                    <div class="caption">
                        <h3>Feature Label</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
                        <p>
                            <a href="#" class="btn btn-primary">Buy Now!</a> <a href="#" class="btn btn-default">More Info</a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 hero-feature">
                <div class="thumbnail">
                    <img src="http://placehold.it/800x500" alt="">
                    <div class="caption">
                        <h3>Feature Label</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
                        <p>
                            <a href="#" class="btn btn-primary">Buy Now!</a> <a href="#" class="btn btn-default">More Info</a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 hero-feature">
                <div class="thumbnail">
                    <img src="http://placehold.it/800x500" alt="">
                    <div class="caption">
                        <h3>Feature Label</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
                        <p>
                            <a href="#" class="btn btn-primary">Buy Now!</a> <a href="#" class="btn btn-default">More Info</a>
                        </p>
                    </div>
                </div>
            </div>
               <div class="col-md-3 col-sm-6 hero-feature">
                <div class="thumbnail">
                    <img src="http://placehold.it/800x500" alt="">
                    <div class="caption">
                        <h3>Restaurante 1</h3>
                        <p>Pequeña descripción del restaurate.</p>
                        <p>
                            <a href="#" class="btn btn-primary">Ir al menú!</a> <a href="#" class="btn btn-default">Mas información</a>
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        </div>
        <!-- /.row -->
    </div>