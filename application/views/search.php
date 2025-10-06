</nav>
<div class="container">
    <hgroup class="mb20">
        <h1>Resultados de busqueda</h1>
        <h2 class="lead"><strong class="text-danger"><?php echo $contar?></strong> resultados fueron encontrado para el 
            <?php if(($genero == 'Americana') || ($genero == 'Argentina') || ($genero == 'Mexicana') || ($genero == 'Italiana') || ($genero == 'Cubana') || ($genero == 'China') || ($genero == 'Francesa') || ($genero == 'Japonesa') || ($genero == 'Oaxaquena') || ($genero == 'Pescados') || ($genero == 'Cafe')): ?>genero
            <?php else: ?>restaurante
            <?php endif ?>
     <strong class="text-danger">
        <?php if ($genero=='Oaxaquena'):?>Oaxaqueña
        <?php elseif ($genero=='Pescados'):?>Pescados y maricos
        <?php elseif ($genero=='Cafe'):?>Café/Té
        <?php else: echo $genero?>
        <?php endif ?>
    </strong></h2>                               
    </hgroup>
    <section class="col-xs-12 col-sm-6 col-md-12">
        <?php if($contar>0):  
            foreach ($restaurantes as $restaurante): ?>
                <article class="search-result row">
                    <div class="col-md-3">
                        <a href="restaurantes/index/<?php echo $restaurante['id_restaurante']?>" title="<?php echo $restaurante['nombre']?>" class="thumbnail"><img src="<?php echo base_url(); ?>imagenes/restaurantes/thumbs/<?php echo $restaurante['imagen']?>" alt="<?php echo $restaurante['nombre']?>" /></a>
                    </div>
                    <div class="col-md-2">
                        <ul class="meta-search">
                            <li><i class="glyphicon glyphicon-tag"></i> <span><?php echo $restaurante['genero']?></span></li>
                            <li><i class="glyphicon glyphicon-time"></i> <span><?php echo $restaurante['horarios']?></span></li>
                            <li><i class="glyphicon glyphicon-usd"></i> <span><?php echo $restaurante['precios_rango']?></span></li>
                        </ul>
                    </div>
                    <div class="col-md-7 excerpet">
                        <h3><a href="restaurantes/index/<?php echo $restaurante['id_restaurante']?>" title="<?php echo $restaurante['nombre']?>"><?php echo $restaurante['nombre']?></a></h3>
                        <p><?php echo $restaurante['descripcion']?></p>                        
                        <span class="plus"><a href="restaurantes/index/<?php echo $restaurante['id_restaurante']?>" title="<?php echo $restaurante['nombre']?>"><i class="glyphicon glyphicon-plus"></i></a></span>
                    </div>
                    <span class="clearfix borda"></span>
                </article>
            <?php endforeach;?>
        <?php else: ?>
            <div class="main">
                <h1>Oops no se pudo encontrar</h1>
                <p>Lo sentimos, pero el <?php if(($genero == 'Americana') || ($genero == 'Argentina') || ($genero == 'Mexicana') || ($genero == 'Italiana') || ($genero == 'Cubana') || ($genero == 'China') || ($genero == 'Francesa') || ($genero == 'Japonesa')|| ($genero == 'Oaxaquena') || ($genero == 'Pescados') || ($genero == 'Cafe')): ?>genero<?php else: ?>restaurante<?php endif ?> llamado 
                    <span class="error"> <?php if($contar>0):echo $genero;else:echo $genero;endif;?></span> no se encuentra con nosotros.<br>
                <span>No pierda su tiempo y busque otros restaurantes</span></p>
            </div>
        <?php endif;?>
    </section>
</div>