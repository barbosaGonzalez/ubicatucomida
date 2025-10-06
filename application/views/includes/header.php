<!DOCTYPE html>
<!--[if lt IE 7]><html lang="es" class="no-js lt-ie9 lt-ie8 lt-ie7"><![endif]-->
<!--[if IE 7]><html lang="es" class="no-js lt-ie9 lt-ie8"><![endif]-->
<!--[if IE 8]><html lang="es" class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html lang="es"> <!--<![endif]-->
    <head>
        <base href="<?php echo base_url();?>">
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php if(isset($titulo)):?>
            <title><?php echo $titulo?></title>
        <?php else: ?>
            <title>Ubicatucomida.com</title>
        <?php endif; ?>
        <link href='http://fonts.googleapis.com/css?family=Bree+Serif' rel='stylesheet' type='text/css'>
        <link href='http://fonts.googleapis.com/css?family=Philosopher' rel='stylesheet' type='text/css'>
        <link rel="shortcut icon" href="<?php echo base_url()?>imagenes/favicon.ico">
        <link  type="text/css" href="css/bootstrap.min.css" rel="stylesheet">
        <link  type="text/css" rel="stylesheet" href="css/animate.css">
        <link  type="text/css" href="css/jquery-ui.css" rel="stylesheet">
        <link  type="text/css" rel="stylesheet" href="css/font-awesome.min.css"/>
        <link  type="text/css" href="bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">
        <link  type="text/css" href="bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css" rel="stylesheet">
        <link  type="text/css" href="bower_components/datatables-responsive/css/dataTables.responsive.css" rel="stylesheet">
        <link  type="text/css" href="dist/css/sb-admin-2.css" rel="stylesheet">
        <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <link  type="text/css" href="css/bootstrap-theme.min.css" rel="stylesheet">
        <link  type="text/css" href="css/bootstrap-tokenfield.min.css" rel="stylesheet">
        <link  type="text/css" href="css/tokenfield-typeahead.min.css" rel="stylesheet">
        <script type="text/javascript"> var base_url = "<?php echo base_url()?>";</script>
        <script type="text/javascript" src="js/modernizr-2.6.2.min.js"></script>
        <?php if(isset($css)) {
            foreach ($css as $c): ?>
                <link  type="text/css" href="css/ubicatucomida/<?php echo $c?>.css" rel="stylesheet">
        <?php endforeach; }?>
        <link  type="text/css" href="css/ubicatucomida/ubicatucomida.css" rel="stylesheet">
        <!--[if lt IE 9]>
            <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
            <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
        <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?v=3.exp"></script>
    </head>
    <body>
        <div id="preloader">
            <div class="loder-box">
                <div class="battery"></div>
            </div>
        </div>
        <div id="wrap">
          <nav class="navbar navbar-default" role="navigation"  style="margin-bottom: 0">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                  </button>
                  <a class="navbar-brand" href="<?php echo base_url()?>inicio"><img src="<?php echo base_url()?>imagenes/logoubica.png" width="165px" height="25px" alt="Inicio"></a>
                </div>
                <div class="collapse navbar-collapse navbar-ex1-collapse">
                  <ul class="nav navbar-nav navbar-left">
                    <li><a href="<?php echo base_url()?>ayuda">Ayuda</a></li>
                            <li><a href="<?php echo base_url()?>acerca">Acerca</a></li>
                          <li><a href="<?php echo base_url()?>contactanos">Contactanos</a></li>
                        <li><a href="<?php echo base_url()?>inicio/ubica">¡Ubícame!</a></li>
                  </ul>
                  <ul class="nav navbar-nav navbar-right">
                    <?php if(!$this->session->userdata('nick')): ?>
                        <li><a href="<?php echo base_url(); ?>login">Ingresar o Registrarse</a></li>
                    <?php else: ?>
                      <li class="dropdown">
                          <!--
                          <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                              <i class="fa fa-bell fa-fw"></i>  <i class="fa fa-caret-down"></i>
                          </a>
                          <ul class="dropdown-menu dropdown-alerts">
                              <li>
                                  <a href="#">
                                      <div>
                                          <i class="fa fa-comment fa-fw"></i> New Comment
                                          <span class="pull-right text-muted small">4 minutes ago</span>
                                      </div>
                                  </a>
                              </li>
                              <li class="divider"></li>
                              <li>
                                  <a href="#">
                                      <div>
                                          <i class="fa fa-twitter fa-fw"></i> 3 New Followers
                                          <span class="pull-right text-muted small">12 minutes ago</span>
                                      </div>
                                  </a>
                              </li>
                              <li class="divider"></li>
                              <li>
                                  <a href="#">
                                      <div>
                                          <i class="fa fa-envelope fa-fw"></i> Message Sent
                                          <span class="pull-right text-muted small">4 minutes ago</span>
                                      </div>
                                  </a>
                              </li>
                              <li class="divider"></li>
                              <li>
                                  <a href="#">
                                      <div>
                                          <i class="fa fa-tasks fa-fw"></i> New Task
                                          <span class="pull-right text-muted small">4 minutes ago</span>
                                      </div>
                                  </a>
                              </li>
                              <li class="divider"></li>
                              <li>
                                  <a href="#">
                                      <div>
                                          <i class="fa fa-upload fa-fw"></i> Server Rebooted
                                          <span class="pull-right text-muted small">4 minutes ago</span>
                                      </div>
                                  </a>
                              </li>
                              <li class="divider"></li>
                              <li>
                                  <a class="text-center" href="#">
                                      <strong>See All Alerts</strong>
                                      <i class="fa fa-angle-right"></i>
                                  </a>
                              </li>
                          </ul>
                          -->
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown"><img src="imagenes/usuarios/thumbs/<?php echo $this->session->userdata('foto')?>" width="19" height="19">&nbsp;<?php echo $this->session->userdata('nick'); ?> <b class="caret"></b></a>
                        <ul class="dropdown-menu">
                          <li><?php if($titulo == "Tu panel"): ?>
                            <a href="#">
                          <?php else: ?>
                            <a href="panel">
                          <?php endif; ?>
                          <i class="fa fa-home fa-fw"></i> Mi panel</a></li>
                          <li><?php if($titulo == "Tu perfil"): ?>
                            <a href="#">
                          <?php else: ?>
                            <a href="inicio/perfil">
                          <?php endif; ?>
                          <i class="fa fa-user fa-fw"></i> Mi perfil</a></li>
                          <li><?php if($titulo == "Tu carrito"): ?><a href="#"><?php else: ?><li><a href="inicio/carrito"><?php endif; ?><i class="fa fa-user fa-fw"></i> Mi carrito</a></li>
                          <li class="divider"></li>
                          <li><a href="login/logout"><i class="fa fa-sign-out fa-fw"></i> Salir</a></li>
                        </ul>
                      </li>
                    <?php endif; ?>
                  </ul>
                </div>
              </div>