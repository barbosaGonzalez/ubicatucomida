<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Restaurantes extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Restaurates]
	 * 
	 * Función Index para este controlador.
	 *
	 * Esta función es la primera que se ejecuta al
	 * momento de cargar el controlador si no es que
	 * se especifica la carga de alguno otro.
	 *
	 * Se obtienen los restaurantes según una peticion realizada (id de restaurantero,
	 * genero de comida o nombre de restauranter), así como sus platillos correspondientes
	 * 
	 * @example [URI] [http://ubicatucomida.com/restaurantes/index/Americana]
	 */
	public function index($peticion)
	{
		if(is_numeric($peticion)) //Si es busqueda por un solo restuantante
		{
			$datos = array(
				'restaurantes'=> $this->restaurantes->obtenerPropioRestaurante($peticion), //Obtener sus datos
				'platillos' => $this->platillos->obtenerMisPlatillos2($peticion), //Obtener sus platillos
				'titulo' => 'Restaurante individual' //Cargar el título de la página
			);
			$this->load->view('/includes/header', $datos); //Carga el header con el título
			$this->load->view('single', $datos); //Cargar la vista principal
			$this->load->view('/modales/modal_single'); //Cargar un modal
			$this->load->view('/includes/footer'); //Carga el footer
		}
		else
		{
			$contar = $this->restaurantes->contarRestaurantes($peticion); //Se cuenta el número de restaurantes
			if($contar>0) //Si hay uno o más de uno
				$restauranteMostrar = $this->restaurantes->obtenerRestaurantes($peticion); //Los restaurantes se obtienen y guardan
			else //Si no hay restaurantes
				$restauranteMostrar = $peticion; //El nombre del restaurante es la petición hecha
			$datos = array(
				'titulo' => 'Restaurantes encontrados', //Se carga el título de la página
				'restaurantes'=> $restauranteMostrar, //Se carga el nombre del restuarante
				'genero' => $peticion, //Se carga el genero de los restaurantes
				"contar" => $contar //Se carga el número de restaurantes encontrados
			);
			$this->load->view('/includes/header', $datos); //Se carga el header con el título
			$this->load->view('search', $datos); //Se carga la página principal
			$this->load->view('/includes/footer'); //Se carga el footer
		}
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Restaurantes]
	 * 
	 * Función restaurante para este controlador.
	 *
	 * Se crea una vista con todo lo necesario para agregar un nuevo
	 * restaurante, cargando datos de los posibles municipios para
	 * su ubicación, y el titulo de esta.
	 * Esta vista se muestra siempre y cuando exista session iniciada
	 * y sea la de un restaurantero.
	 * 
	 * @example [URI] [http://ubicatucomida.com/agregar_restaurante]
	 */
	public function restaurante()
	{
		$data['titulo'] = 'Agregar restaurante'; //Se establece un título
		$data['js'] = array('restaurantes'); //Se establece que archivos "js" se cargaran
		$data['municipios'] = $this->ubicacion->obtenerMunicipios(); //Se obtienen los municipios
		$this->load->view('/includes/header', $data); //Se carga el hader y el título
		if($this->session->has_userdata('nivel')) //Si hay session iniciada
		{
			if($this->session->userdata('nivel')==2) //Si es restaurantero
				$this->load->view('/sidebars/sidebar_restaurantero'); //Se carga el sidebar correspondiente
			elseif($this->session->userdata('nivel')==3) //Si es adminsitrador
				$this->load->view('/sidebars/sidebar_administrador'); //Se carga el sidebar correspondiente
			$datos = array(
				'tituloHeader'=>"Agregar Restaurante", //Se establece un subtítulo
				'valor' => "restaurantes/agregarRestaurante", //Se establece el valor del action en el form
				'boton' => "Agregar", //Se establece el texto del boton
				'usuario' => $this->usuario->obtenerNombres() //Se obtienen los nombres de los restuaranteros
			);
			$this->load->view('/agregar/agregar_restaurante', $datos); //Se carga la vista principal
		}
		else //Si no
			$this->load->view('/errors/error401'); //Se carga la página de error
		$this->load->view('/includes/footer', $data); //Se cara el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Restaurantes]
	 * 
	 * Función agregarRestaurante para este controlador.
	 *
	 * Se guardan los datos principales del restaurante así mimo se hace
	 * una serie de procesos para ejecutar la carga de una imagen en el
	 * servidor.
	 */
	public function agregarRestaurante()
	{
		$nombre = $this->input->post('nombre'); //Se obtiene valor del input de la vista
		$telefono = $this->input->post('telefono'); //Se obtiene valor del input de la vista
		$descripcion = $this->input->post('descripcion'); //Se obtiene valor del input de la vista
		$horario = $this->input->post('horario'); //Se obtiene valor del input de la vista
		$lugar = $this->input->post('lugar'); //Se obtiene valor del input de la vista
		$zona = $this->input->post('zona'); //Se obtiene valor del input de la vista
		$genero = $this->input->post('genero'); //Se obtiene valor del input de la vista
		$servicio = $this->input->post('servicio'); //Se obtiene valor del input de la vista
		$precio = $this->input->post('precio'); //Se obtiene valor del input de la vista
		$idUsuario = $this->input->post('idEncargado'); //Se obtiene valor del input de la vista
		if(isset($_FILES['userfile'])) //Si hay imágen cargada en la página
		{
			$respuesta = $this->_crearImagen($nombre); //Se carga la imagen en el servidor, se pasa el nombre deseado de esta
			if(!is_array($respuesta)) //Si no existe problema al cargarla
				$id = $this->restaurantes->registrar($idUsuario, $nombre, $domicilio, $telefono, $descripcion, $horario, $lugar, $zona, $servicio, $precio, $genero, $respuesta); //Se cargan los datos en la base de datos y el nombre de la imagen en cuestion
			else //Si existe problema
				$id = 0; //El id se establece 0, nulo o que no se pudo agregar la imágen
		}
		else  //Si no se a seleccionado una imagen
			$id = $this->restaurantes->registrar($idUsuario, $nombre, $domicilio, $telefono, $encargado, $descripcion, $horario, $lugar, $zona, $servicio, $precio, $genero, 'default.jpg'); //Se cargan los datos y una imagen por default
		if($id>0) //Si se guardaron los datos exitosamente
		{
			$this->bitacora->agregar($id, 'Restaurante agregado con éxito'); //Se registra en bitacora proceso con exito
			echo json_encode(array('status' => 'OK', 'id' => $id)); //Se retorna mensaje de afirmación y el id del restaurante
		}
		else
		{
			$this->bitacora->agregar($id, 'Restaurante no agregado con éxito'); //Se registra en bitacora proceso denegado
			echo json_encode(array('status' => 'NO')); //Se retorna mensaje de error
		}
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Restaurantes]
	 * 
	 * Función agregarUbicacion para este controlador.
	 *
	 * Se guarda tanto la latitud como la longitud de un restaurante en especifico.
	 */
	public function agregarUbicacion()
	{
		$idRestaurante = $this->input->post('id_restaurante'); //Se obtiene valor del input de la vista
		$lat = $this->input->post('lat'); //Se obtiene valor del input de la vista
		$lng = $this->input->post('lng'); //Se obtiene valor del input de la vista
		$calleNumero = $this->input->post('calle_numero'); //Se obtiene valor del input de la vista
		echo json_encode(array('status' => $this->ubicacion->agregarUbicacion($idRestaurante,$lat, $lng, $calleNumero))); //Se agrega a la base de datos la ubicación
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [israel965]
	 * @version [1] [Version final para la carga de imagenes]
	 * @category [Restaurantes]
	 * 
	 * Función _crearImagen para este controlador.
	 *
	 * Función necesaria para crear una imagen en el servidor, copia de la que
	 * el usuario cargo en la página web.
	 */
	function _crearImagen($nombre)
	{
		$config['upload_path'] = './imagenes/restaurantes'; //Se indica donde se cargara la imagen
		$config['allowed_types'] = 'jpg'; //Tipo de imagenes soportados
		$config['max_size'] = '81073'; //Tamaño máximo de la imágen
		$config['max_width'] = '2024'; //Ancho máximo de la imágen
		$config['max_height'] = '2008'; //Alto máximo de la imágen
		$config['file_name'] = $nombre; //Nombre de la imagen

		$this->load->library('upload', $config);//Cargamos la imagen
		if (!$this->upload->do_upload()) //Si el imagen falla al subir
		{
			$error = array('error' => $this->upload->display_errors()); //Creamos un error
			return $error; //Y lo mostramos en la vista
		}
		else //Por lo contrario
		{
			//Subimos la imagen, creamos la miniatura y hacemos 
			//Envíamos los datos al modelo para hacer la insrección
			$file_info = $this->upload->data();
			//Uusamos la función create_thumbnail y le pasamos el nombre de la imagen,
			//Así ya tenemos la imagen redimensionada
			$this->_create_thumbnail($file_info['file_name']);
			$data = array('upload_data' => $this->upload->data());
			$imagen = $file_info['file_name'];
            return $imagen;
		}
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [israel965]
	 * @version [1] [Version final para la miniatura de la imagen]
	 * @category [Restaurantes]
	 * 
	 * Función _create_thumbnail para este controlador.
	 *
	 * Función para crear la miniatura a la medida de la imagen que
	 * nosotros le digamos.
	 */
	function _create_thumbnail($filename)
	{
		$config['image_library'] = 'gd2'; //Se carga esta libreria
		$config['source_image'] = 'imagenes/restaurantes/'.$filename; //Carpeta de la imagen a redimensionar
		$config['create_thumb'] = TRUE; //Si se requiere thumbnail
		$config['thumb_marker'] = ''; //Marca del thmbnail
		$config['maintain_ratio'] = TRUE; //Si se mueve en un ratio inicial
		$config['new_image']='imagenes/restaurantes/thumbs/'; //Carpeta en la que guardamos la miniatura
		$config['width'] = 800; //Ancho de la imagen
		$config['height'] = 500; //Alto de la imagen
		$this->load->library('image_lib', $config);  //Se mandan los parametros para la creación
		$this->image_lib->resize(); //Se redimensiona la imagen
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Restaurantes]
	 * 
	 * Función verRestaurantes para este controlador.
	 *
	 * Se establece el titulo del header, se carga este mismo. De igual
	 * manera se obtienen los pedidos del restaurantero en cuestion y se
	 * carga el sidebar correspontiende así como la vista de los pedidos.
	 * 
	 * @example [URI] [http://ubicatucomida.com/ver_restaurantes]
	 */
	public function verRestaurantes($eliminado, $mensaje)
	{
		$data['titulo'] = 'Ver restaurantes'; //Se establece el título de la página
		$this->load->view('/includes/header', $data); //Se carga el header con el título
		if($this->session->has_userdata('nivel')) //Si existe session iniciada
		{
			if($this->session->userdata('nivel')==2) //Si es restaurantero
			{
				$datos = array(
					'restaurantes'=> $this->restaurantes->obtenerMisRestaurantes($this->session->userdata('idUser'))
				); //Se obtienen los restuanranter del propio restaurantero
				$this->load->view("/sidebars/sidebar_restaurantero"); //Se carga el sidebar correspondiente
			}
			elseif($this->session->userdata('nivel')==3) //Si es administrador
			{
				$datos = array(
					'restaurantes'=> $this->restaurantes->obtenerRestaurantes('') //Se obtienen todos los restaurantes
				);
				$this->load->view("/sidebars/sidebar_administrador"); //Se cargael sidebar correspondiente
			}
			if($mensaje!="") //Si no hay mensaje de error
			{
				$datos['eliminado'] = $eliminado; //Se establece valor de eliminación
				$datos['mensaje'] = $mensaje; //Se establece el mensaje de error
			}
			$this->load->view("/ver/ver_restaurantes", $datos); //Se carga la vista principañ
			$this->load->view("/modales/modal_unico"); //Se carga un modal unico
		}
		else //Si no hay session
			$this->load->view('/errors/error401'); //Se carga la página de error
		$data['js'] = array('restaurantes'); //Se indica que archivos "js" cargar
		$this->load->view("/includes/footer", $data); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para eliminar un restaurante]
	 * @category [Restaurantes]
	  
	 * Función eliminar para este controlador.
	 *
	 * Se elimina el restaurante pasando como parametro el id de este
	 * y dependiendo de la eliminacion se guarda dicha acción en bitacora.
	 */
	public function eliminar($idRestaurante)
	{
		//$eliminado = $this->restaurantes->eliminar($idRestaurante);
		if($this->restaurantes->eliminar($idRestaurante)) //Si se elimino correctamente
		{
			$this->bitacora->agregar($idRestaurante, 'Restaurante eliminado con éxito'); //Se registra eliminación exitosa en bitacora
			echo json_encode(array('status' => "OK")); //Se regresa mensaje de afirmación
		}
		else //Si no
		{
			$this->bitacora->agregar($idRestaurante, 'Restaurante no eliminado con éxito'); //Se registra eliminación negativa en la base de datos
			echo json_encode(array('status' => "NO")); //Se regresa mensaje de error
		}
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Restaurantes]
	 * 
	 * Función editar para este controlador.
	 *
	 * Se crea una vista para la edición de un retaurante correspondiente,
	 * se muestra siempre y cuando exista sesion iniciada y sea de un
	 * restaurantero o un administrador.
	 * 
	 * @example [URI] [http://ubicatucomida.com/restaurantes/editar/2]
	 */
	public function editar($id)
	{
		$data['titulo'] = 'Editar información'; //Se crea un título para la página
		$this->load->view('/includes/header', $data); //Se carga el header con el título
		if($this->session->has_userdata('nivel')) //Si existe sesion
		{
			$datos = array(
				'tituloHeader'=>"Editar Restaurante", //Se carga el subtitulo de la página
				'valor' => "restaurantes/guardarEdicion", //Se carga el valor del action form en la vista
				'boton' => "Guardar", //Se cambia el texto en el boton del formulario
				'contenido' => $this->restaurantes->obtenerPropiaInformacion($id) //Se carga la información del restaurante en cuestión
			);
			$datos['municipios'] = $this->ubicacion->obtenerMunicipios(); //Se obtienen municipios
			if($this->session->userdata('nivel')==3) //Si es administrador
				$this->load->view('/sidebars/sidebar_administrador'); //Se carga su sidebar
			elseif ($this->session->userdata('nivel')==2) //Si es restaurantero
				$this->load->view('/sidebars/sidebar_restaurantero'); //Se carga su sidebar
			$this->load->view('/agregar/agregar_restaurante', $datos); //Se carga la vista principal
		}
		else //Si no hay session
			$this->load->view('/errors/error401'); //Se carga la página de error
		$this->load->view('/includes/footer'); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Restaurantes]
	 * 
	 * Función guardarEdicion para este controlador.
	 *
	 * Se reciben los datos a editar en la basede datos y se editan
	 * posteriormente en esta.
	 * Si se editaron correctamente se reedirige a ver todos los
	 * restaurantes así como se guarda exitosamente en la bitacora, por
	 * lo contrario eres reedirigido al panel y se guarda engativamente
	 * en la bitacora
	 */
	public function guardarEdicion($id)
	{
		$nombre = $this->input->post('nombre-restaurante'); //Nombre del restaurante
		$domicilio = $this->input->post('domicilio-restaurante'); //Domicilio del restaurante
 		$telefono = $this->input->post('telefono-restaurante'); //Telefono del restaurante
		$descripcion = $this->input->post('descripcion-restaurante'); //Descripción del restaurante
		$horario = $this->input->post('horario-restaurante'); //Horario  del restaurante
		$lugar = $this->input->post('lugar-restaurante'); //Lugar  del restaurante
		$zona = $this->input->post('zona-restaurante'); //Zona  del restaurante
		$genero = $this->input->post('genero-restaurante'); //Genero  del restaurante
		$servicio = $this->input->post('servicio-restaurante'); //Servicio  del restaurante
		$precio = $this->input->post('precio-restaurante'); //Precio  del restaurante
		$encargado = $this->input->post('encargado-restaurante'); //Encargado  del restaurante
		$editar = $this->restaurantes->editar($id, $nombre, $domicilio, $telefono, $descripcion, $horario, $lugar, $zona, $genero, $servicio, $precio, $encargado); //Se mandan los datos a guardar
		if($editar) //Si se insertaron exitosamente
		{
			//alerta editado
			$this->bitacora->agregar($id, 'Restaurante editado con éxito'); //Se guarda exitosamente en bitacora
			header("Location:".base_url()."ver_restaurantes"); //Se redirige a ver los restaurante
		}
		else //Si no
		{
			//alerta no eeditado
			$this->bitacora->agregar($id, 'Restaurante no editado con éxito'); //Se guarda negativamente en bitacora
			header("Location:".base_url()."panel"); //Se redirige al panel //Se carga esta libreria
		}
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Restuantes]
	 * 
	 * Función validarNICK para este controlador.
	 *
	 * Se manda el nickname preferido del usuario y se verifica su existencia
	 * en la base de datos, sea cual sea el resultado se regresa a la vista.
	 */
	public function validarRestaurante($restuantante)
	{
		echo json_encode($this->restaurantes->validarRestaurante($restaurante)); //Se verifica si existe el nombre de usuario
	}
}