</nav>
<hr>
<div class="embed-responsive embed-responsive-16by9" style="text-align:center;">
<div id="mapholder" style="margin: 0 auto;"></div>
    <script type="text/javascript">
      if (navigator.geolocation){
        navigator.geolocation.getCurrentPosition(mostrarUbicacion);
      }
      else{
        alert("¡Error! Este navegador no soporta la Geolocalización");
      }
      function mostrarUbicacion(position)
      {
        var latlon=new google.maps.LatLng(position.coords.latitude, position.coords.longitude);
        var mapholder=document.getElementById('mapholder');
        mapholder.style.height='500px';
        mapholder.style.width='750px';
        console.log(latlon);
        var myOptions=
        {
          center:latlon,zoom:15,
          mapTypeId:google.maps.MapTypeId.ROADMAP,
          mapTypeControl:false,
          navigationControlOptions:{style:google.maps.NavigationControlStyle.SMALL}
        };
        
        var map=new google.maps.Map(document.getElementById("mapholder"),myOptions);
        var marker=new google.maps.Marker({position:latlon,map:map,title:"Usted está aquí!", icon:base_url+"imagenes/picmaps/car.png"});
        
        /* AGREGANDO MAS MARCADORES */
        var pos2 = new google.maps.LatLng(19.256891, -103.717978);
        var marker2 = new google.maps.Marker({position:pos2,map:map,title:"Jugos Periferico", icon:"http://ubicatucomida.com/imagenes/picmaps/pian.png", animation: google.maps.Animation.DROP});
        var pos3 = new google.maps.LatLng(19.252629, -103.712986);
        var marker3 = new google.maps.Marker({position:pos3,map:map,title:"La barra del teriyaky", icon:"http://ubicatucomida.com/imagenes/picmaps/pian.png", animation: google.maps.Animation.DROP});
        //var pos4 = new google.maps.LatLng(19.259743, -103.733422));
        //var marker4 = new google.maps.Marker({position:pos4,map:map,title:"Otro marcador más!",animation: google.maps.Animation.DROP});
        /****************************/
        
      }
    </script>
  </div>