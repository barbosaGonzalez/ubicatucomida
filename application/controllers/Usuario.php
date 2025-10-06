<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuario extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de la vista para registrar un nuevo usuario]
	 * @category [Usuario]
	 * 
	 * Función registrar para este controlador.
	 *
	 * Se carga una vista donde sera posible guardar 2 tipos de personas, o bien
	 * un restaurantero o bien un usuario normal.
	 * 
	 * @example [URI] [http://ubicatucomida.com/registrar/cliente]
	 */
	public function registrar($opcion, $mensaje)
	{
		if($opcion=="cliente") //Se se quiere registrar un cliente
		{
			$datos = array(
				'tituloHeader'=>"Agregar Cliente", //Se carga un subtitulo
				'valor' => "cliente" //Se le da un valor al action del formulario
			);
		}
		elseif($opcion=="restaurantero") //Si se quiere registrar un restuarantero
		{
			$datos = array(
				'tituloHeader'=>"Agregar Restaurantero", //Se carga un subtitulo
				'valor' => "restaurantero" //Se le da un valor al action el formulario
			);
		}
		if($mensaje!="") //Si existe un mensaje de error
			$datos['mensaje'] = $mensaje; //Se establece el mensaje de error para la página
		$datos['boton'] = "Agregar"; //Se establece el texto del boton
		$data['js'] = array('usuarios'); //Se indica que archivo JS se necesita en la página
		$data['titulo'] = "Agregar usuario"; //Se establece el titulo de la página
		$datos['municipios'] = $this->ubicacion->obtenerMunicipios(); //Se obtienen los municipios
		$this->load->view('/includes/header', $data); //Se carga el header
		if($this->session->userdata('nivel')==3) //Si es un administrador
			$this->load->view('/sidebars/sidebar_administrador'); //Se carga su sidebar
		$this->load->view('/agregar/agregar_usuario', $datos); //Se carga la vista para registrar un usuario
		$this->load->view('/includes/footer', $data); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Usuario]
	 * 
	 * Función verUsuarios para este controlador.
	 *
	 * Se carga una vista donde el administrador podra ver todos
	 * y cada uno de los clientes y los restauranteros.
	 * 
	 * @example [URI] [http://ubicatucomida.com/ver_usuario]
	 */
	public function verUsuarios($agregado, $mensaje)
	{
		$datos['titulo'] = "Ver usuarios"; //Se establece el titulo de la página
		$this->load->view('/includes/header', $datos); //Se carga el header
		if($this->session->has_userdata('nivel') && $this->session->userdata('nivel')==3) //Si hay session iniciada y es un administrador
		{
			$datos = array(
				'usuarios'=> $this->usuario->obtenerUsuarios(), //Se obtienen todos los usuarios
				'restauranteros'=> $this->usuario->obtenerRestauranteros(), //Se obtienen todos los restauranteros
				'titulo' => 'Ver usuarios' //Se establece un subtitulo
			);
			$this->load->view("/sidebars/sidebar_administrador"); //Se carga su sidebar
			if($mensaje!="") //Si hay mensaje de error
			{
				$datos['agregado'] = $agregado; //Se carga algo a la vista
				$datos['mensaje'] = $mensaje; //Se carga el mensaje a la vista
			}
			$this->load->view("/ver/ver_usuarios", $datos); //Se carga la vista para ver los usuarios
			$this->load->view("/modales/modal_unico"); //Se carga  un modal unico
		}
		else //Por lo contrario
			$this->load->view('/errors/error401'); //Se muestra la página de error 401
		$datos['js'] = array('usuarios'); //Se indica que archivo JS se necesita en la página
		$this->load->view("/includes/footer", $datos); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Usuario]
	 * 
	 * Función baja para este controlador.
	 *
	 * Funcion para dar de baja a un usuario y en caso de ser correcta
	 * la operación se manda mensaje de afirmación por lo contrario
	 * de error. Adicionalmente se registra lo echo en bitacora.
	 */
	public function baja($id) //dar de baja
	{
		//$baja = $this->usuario->baja($id);
		if($this->usuario->baja($id)) //Si se da de baja correctamente el usuario
		{
			$this->bitacora->agregar($id, 'Usuario dado de baja con éxito'); //Registar exitosamente en bitacora
			echo json_encode(array('status' => "OK")); //Retornar mensaje de afirmación
		}
		else //Por lo contrario
		{
			$this->bitacora->agregar($id, 'Usuario no dado de baja con éxito'); //Registrar negativamente en bitacora
			echo json_encode(array('status' => "NO")); //Retornar mensaje de error
		}
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Usuario]
	 * 
	 * Función agregrar para este controlador.
	 *
	 * Se guardan los datos principales de un nuevo usuario así mimo se hace
	 * una serie de procesos para ejecutar la carga de una imagen en el
	 * servidor.
	 */
	public function agregar($opcion)
	{
		$nick = $this->input->post('nick'); //Se obtiene valor del input de la vista
		$password = $this->input->post('password'); //Se obtiene valor del input de la vista
		$pass = md5($password); //Se codifica la contraseña
		$nombre = $this->input->post('nombre'); //Se obtiene valor del input de la vista
		$apellidoPaterno = $this->input->post('apellidoPaterno'); //Se obtiene valor del input de la vista
		$apellidoMaterno = $this->input->post('apellidoMaterno'); //Se obtiene valor del input de la vista
		$correo = $this->input->post('correo'); //Se obtiene valor del input de la vista
		$domicilio = $this->input->post('domicilio'); //Se obtiene valor del input de la vista
		$colonia = $this->input->post('colonia'); //Se obtiene valor del input de la vista
		$ciudad = $this->input->post('ciudad'); //Se obtiene valor del input de la vista
		$telefono = $this->input->post('telefono'); //Se obtiene valor del input de la vista
		$nombreCompleto = $nombre.' '.$apellidoPaterno.' '.$apellidoMaterno;
		if($this->input->post('tarjeta')!="")
			$credit_card = $this->input->post('tarjeta');
		else
			$credit_card = "0000-0000-0000-0000";
		if($opcion=="cliente")
			$nivel = 1;
		elseif ($opcion=="restaurantero") 
			$nivel = 2;
		//Si se a seleccionado una imagen
		if(isset($_FILES['userfile'])) //Si hay imágen cargada en la página
		{
			$respuesta = $this->_crearImagen($nick); //Se carga la imagen en el servidor, se pasa el nombre deseado de esta
			if(!is_array($respuesta)) //Si no existe problema al cargarla
			{
				$id = $this->usuario->registrar($nivel, $nick, $pass, $respuesta); //Se cargan los datos en la base de datos y el nombre de la imagen en cuestion
				if($id>0)
					$idPerfil = $this->usuario->perfil($id, $nombre, $apellidoPaterno, $apellidoMaterno, $correo, $domicilio, $colonia, $ciudad, $telefono, $credit_card); //Se cargan los datos en la base de datos y el nombre de la imagen en cuestion
			}
			else //Si existe problema
				$id = 0;  //El id se establece 0, nulo o que no se pudo agregar la imágen
		}
		else  //Si no se a seleccionado una imagen
		{
			$id = $this->usuario->registrar($nivel, $nick, $pass, 'profile.jpg'); //Se cargan los datos y una imagen por default
			if($id>0)
					$idPerfil = $this->usuario->perfil($id, $nombre, $apellidoPaterno, $apellidoMaterno, $correo, $domicilio, $colonia, $ciudad, $telefono, $credit_card); //Se cargan los datos en la base de datos y el nombre de la imagen en cuestion
		}
		if($id>0 && $idPerfil>0) //Si se guardaron los datos exitosamente
		{
			if(!$this->session->has_userdata('nick')) //Si no hay session iniciada
			{
				$userdata=array("idUser"=>$id,"nivel"=> $nivel, "nick"=>$nick, "nombre_completo"=>$nombreCompleto); //Se establecen los datos para el inicio de session
				$this->session->set_userdata( $userdata ); //Se inicia la session
			}
			$this->bitacora->agregar($id, 'Usuario agregado con éxito'); //Se registra en bitacora proceso con exito
			echo json_encode(array('status' => 'OK')); //Se retorna mensaje de afirmacións
		}
		else //Si no se guardaron
		{
			echo json_encode(array('status' => 'NO')); //Se retorna mensaje de error
			$this->bitacora->agregar($id, 'Usuario no agregado con éxito'); //Se registra en bitacora proceso denegado
		}
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [israel965]
	 * @version [1] [Version final para la carga de imagenes]
	 * @category [Usuario]
	 * 
	 * Función _crearImagen para este controlador.
	 *
	 * Función necesaria para crear una imagen en el servidor, copia de la que
	 * el usuario cargo en la página web.
	 */
	function _crearImagen($nick)
	{
		$config['upload_path'] = './imagenes/usuarios';
		$config['allowed_types'] = 'jpg'; //Tipo de imagenes soportados
		$config['max_size'] = '2000'; //Tamaño máximo de la imágen
		$config['max_width'] = '2024'; //Ancho máximo de la imágen
		$config['max_height'] = '2008'; //Alto máximo de la imágen
		$config['file_name'] = $nick; //Nombre de la imagen

		$this->load->library('upload', $config); //Cargamos la imágen
		//Si la imagen falla al subir mostramos el erroe en la vista
		if (!$this->upload->do_upload()) //Si la imágen falla al subir
		{
			$error = array('error' => $this->upload->display_errors()); //Se crea mensaje de error
			return $error; //Se manda a la vista
		}
		else //En otro caso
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
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Usuario]
	 * 
	 * Función validarNICK para este controlador.
	 *
	 * Se manda el nickname preferido del usuario y se verifica su existencia
	 * en la base de datos, sea cual sea el resultado se regresa a la vista.
	 * 
	 * @example [URI] [http://ubicatucomida.com/registrar/cliente]
	 */
	public function validarNick($nick)
	{
		echo json_encode($this->usuario->validarNick($nick)); //Se verifica si existe el nombre de usuario
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Usuario]
	 * 
	 * Función validarCorreo para este controlador.
	 *
	 * Se manda el correo del usuario y se verifica su existencia
	 * en la base de datos, sea cual sea el resultado se regresa a la vista.
	 * 
	 * @example [URI] [http://ubicatucomida.com/registrar/cliente]
	 */
	public function validarCorreo($correo)
	{
		echo json_encode($this->usuario->validarCorreo($correo)); //Se verifica si existe el correo
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [israel965]
	 * @version [1] [Version final para la miniatura de la imagen]
	 * @category [Usuario]
	 * 
	 * Función _create_thumbnail para este controlador.
	 *
	 * Función para crear la miniatura a la medida de la imagen que
	 * nosotros le digamos.
	 */
	function _create_thumbnail($filename)
	{
		$config['image_library'] = 'gd2'; //Se carga esta libreria
		$config['source_image'] = 'imagenes/usuarios/'.$filename; //Carpeta de la imagen a redimensionar
		$config['create_thumb'] = TRUE; //Si se requiere thumbnail
		$config['thumb_marker'] = ''; //Marca del thmbnail
		$config['maintain_ratio'] = TRUE; //Si se mueve en un ratio inicial
		$config['new_image']='imagenes/usuarios/thumbs/'; //Carpeta en la que guardamos la miniatura
		$config['width'] = 100; //Ancho de la imagen
		$config['height'] = 100; //Alto de la imagen
		$this->load->library('image_lib', $config);  //Se mandan los parametros para la creación
		$this->image_lib->resize(); //Se redimensiona la imagen
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Usuario]
	 * 
	 * Función editar para este controlador.
	 *
	 * Se carga una vista en el cual se pueden ver los datos de la pesona en cuestion
	 * para de esta manera editar todos y cada uno de los datos.
	 * 
	 * @example [URI] [http://ubicatucomida.com/usuario/editar/restaurantero/2]
	 */
	public function editar($opcion, $id)
	{
		$data['titulo'] = "Editar información"; //Se establece el titulo de la página
			$this->load->view('/includes/header', $datos); //Se carga el header
		if($this->session->has_userdata('nivel') && $this->session->userdata('nivel')==3) //Si hay session iniciada y es administrador
		{
			if($opcion="cliente") //Si la opcion es editar un cliente
				$datos = array('tituloHeader'=>"Editar Cliente"); //Se establece un titulo
			elseif ($opcion="restaurantero") //Si la opción es editar un restaurantero
				$datos = array('tituloHeader'=>"Editar Restaurantero"); //Se establece un titulo
			$datos['contenido'] = $this->usuario->obtenerPropiaInformacion($id); //Se obtienen los datos de esa persona
			$datos['boton'] = "Guardar"; //Se le da un texto al boton
			$this->load->view('/sidebars/sidebar_administrador'); //Se carga su sidebar
			$this->load->view('/agregar/agregar_usuario', $datos); //Se carga la vista principal
		}
		else //Si no hay session
			$this->load->view('/errors/error401'); //Se carga la página de error 401
		$this->load->view('/includes/footer'); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Usuarios]
	 * 
	 * Función guardarEdicion para este controlador.
	 *
	 * Se obtienen los datos actualizados de la persona, por defecto se
	 * actualizan todos y cada uno de ellos, en caso de existir una imagen
	 * cargada en la página se borra la anterior del usuario y se sube la
	 * nueva.
	 */
	public function guardarEdicion($id, $password)
	{
		$nick = $this->input->post('nick'); //Se obtiene valor del input de la vista
		if($password ==  $this->input->post('password')) //Si la contraseña es la misma a la guardada
			$pass = $this->input->post('password'); //Se obtiene valor del input de la vista
		else
			$pass = md5($this->input->post('password')); //Se obtiene valor del input de la vista y se codifica
		$nombre = $this->input->post('nombre'); //Se obtiene valor del input de la vista
		$apellidoPaterno = $this->input->post('apellido_paterno'); //Se obtiene valor del input de la vista
		$apellidoMaterno = $this->input->post('apellido_materno'); //Se obtiene valor del input de la vista
		$correo = $this->input->post('correo'); //Se obtiene valor del input de la vista
		$domicilio = $this->input->post('domicilio'); //Se obtiene valor del input de la vista
		$colonia = $this->input->post('colonia'); //Se obtiene valor del input de la vista
		$ciudad = $this->input->post('ciudad'); //Se obtiene valor del input de la vista
		$telefono = $this->input->post('telefono'); //Se obtiene valor del input de la vista
		if($this->input->post('tarjeta')!="") //Si el campo de tarjeta no esta vacio
			$credit_card = $this->input->post('tarjeta'); //Se obtiene valor del input de la vista
		else //Si si lo esta
			$credit_card = "0000-0000-0000-0000"; //Se establece un número de tarjeta por default
		if($_FILES['userfile']['name'] != '') //Si hay una imagen seleccionada
		{
			unlink(base_url().'imagenes/usuarios/'.$nick.'.jpg'); //Se elimina la imagen principal
			unlink(base_url().'imagenes/usuarios/thumbs/'.$nick.'.jpg'); //Se elimina el thumbnail
			$respuesta = $this->_crearImagen($nick); //Se crea la imagen
			if(!is_array($respuesta)) //Si se pudo crear la imagen
				$editar = $this->usuario->editar($id, $nombre, $apellidoPaterno, $apellidoMaterno, $nick, $correo, $pass, $domicilio, $colonia, $ciudad, $telefono, $credit_card, $respuesta); //Se actualizan los datos en la BDD
			else
				$editar = false; //Se indica que no se pudieron actualizar los datos
		}
		else //Si no hay ninguna imágen
			$editar = $this->usuario->editar($id, $nombre, $apellidoPaterno, $apellidoMaterno, $nick, $correo, $pass, $domicilio, $colonia, $ciudad, $telefono, $credit_card, ""); //Se actualizan los datos
		if($editar) //Si se pudieron editar los datos y la imágen
		{
			if($this->session->userdata('nivel')==3 && $this->session->userdata('idUser')!=$id) //Si es un restaurantero y no hay sessio  iniciada
				header("Location:".base_url()."ver_usuarios"); //Se redirecciona a la vista para ver los usuarios
			elseif ($this->session->userdata('nivel')==2 || ($this->session->userdata('nivel')==3 && $this->session->userdata('idUser')==$id)) //Si es un restaurantero o es un administrador y hay session
				header("Location:".base_url()."panel"); //Se redirecciona al panel
			else //Si es un cliente
				header("Location:".base_url()."inicio"); //Se redirecciona la pantalla de inicio
			$this->bitacora->agregar($id, 'Usuario editado con éxito'); //Se registra con exito los datos en la bitacora
		}
		else
		{
			$this->bitacora->agregar($id, 'Usuario no editado con éxito'); //Se registran negativamente los datos en la bitacora
			header("Location:".base_url()."panel"); //Se redirecciona al panel
		}
	}
}