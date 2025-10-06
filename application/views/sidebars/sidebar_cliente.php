</nav>
<br>
<div class="col-sm-4 col-md-3 sidebar">
    <div class="mini-submenu">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
    </div>
    <div class="list-group">
        <span href="#" class="list-group-item active">
            Panel de administración
            <span class="pull-right" id="slide-submenu">
                <i class="fa fa-times"></i>
            </span>
        </span>
        <ul class="nav" id="side-menu">
            <li class="sidebar-search">
                <div class="input-group custom-search-form">
                    <input type="text" class="form-control" placeholder="Buscar...">
                    <span class="input-group-btn">
                        <button class="btn btn-default" type="button">
                            <i class="fa fa-search"></i>
                        </button>
                    </span>
                </div>
                <!-- /input-group -->
            </li>
            <li>
                <a href="panel"><i class="fa fa-home fa-fw"></i> Inicio</a>
            </li>
            <li>
                <a href="#"><i class="fa fa-list-alt fa-fw"></i> Mis pedidos</a>
            </li>
            <li>
                <a href="#"><i class="fa fa-thumbs-o-up fa-fw"></i> Mis favoritos</a>
            </li>
            <li>
                <a href="#"><i class="fa fa-user fa-fw"></i> Mi perfil<span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
                    <li>
                        <a href="inicio/perfil/<?php echo $this->session->userdata('idUser'); ?>">Ver mi perfil</a>
                    </li>
                    <!--<li>
                        <a href="login.html">Editar mi información</a>
                    </li>-->
                </ul>
                <!-- /.nav-second-level -->
            </li>
        </ul>
    </div>
</div>