<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inicio extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [3] [Version final de la página principal]
	 * @category [Inicio]
	 * 
	 * Función Index para este controlador.
	 *
	 * Esta función es la primera que se ejecuta al
	 * momento de cargar el controlador si no es que
	 * se especifica la carga de alguno otro.
	 *
	 * Se crea la session en caso de existir una cookie vigente. También se
	 * extraen los datos de los restaurantes y se establece el titulo de la
	 * página, se carga el header, la vista principal y el footer.
	 * 
	 * @example [URI] [http://ubicatucomida.com/]
	 */
	public function index()
	{
		if((get_cookie('informacion')!="")&&(!$this->session->has_userdata('nick'))) //Si existe la cookie y no la session
		{
			$valores = explode("-", get_cookie('informacion')); //Obtenemos la cookie como un array
			$userdata=array(
				"idUser" => $valores[0], //Establecemos el id del usuario
				"nivel" => $valores[1],  //Establecemos el nivel del usuario
				"nick" => $valores[2],  //Establecemos el nickname del usuario
				"nombre_completo"=> $valores[3] //Establecemos el nombre completo del usuario
			);
			$this->session->set_userdata( $userdata ); //Se crea la session en el navegador
		}
		$datos = array(
			'restaurantes'=> $this->restaurantes->obtenerRestaurantes(''), //Se obtienen todos los restaurantes
			'titulo' => "Inicio" //Se establece el titulo de la página
		);
		$this->load->view('/includes/header', $datos); //Se carga el header
		$this->load->view('index', $datos); //Se carga la vista principal
		$this->load->view('/includes/footer'); //Se carga el footer
	}
	
	public function sendEmail()
	{
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para cargar la vista acerca de la página]
	 * @category [Inicio]
	 * 
	 * Función acerca para este controlador.
	 *
	 * Se establece el titulo del header así como los archivos
	 * css necesarios, se carga este mismo. De igual manera se carga la
	 * vista principal y el footer.
	 * 
	 * @example [URI] [http://ubicatucomida.com/acerca]
	 */
	public function acerca()
	{
		$datos = array(
			'css' => array('acerca'), //Se mencionan los archivos CSS a ocupar
			'titulo' => "Acerca de" //Se establece el titulo de la página
		);
		$this->load->view('/includes/header', $datos); //Se carga el header
		$this->load->view('acerca'); //Se carga la vista de acerca
		$this->load->view('/includes/footer'); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [2] [Version final para enviar correo]
	 * @category [Inicio]
	 * 
	 * Función contacta para este controlador.
	 *
	 * Se establece el titulo del header así como los archivos JS y CSS
	 * necesarios, se carga el header. De igual manera se revisa si existe
	 * session y iniciada, y de ser esto correcto se obtienen sus datos
	 * principales y se mandan a la vista.
	 * Tambien se cargan los modales del correo y el footer.
	 * 
	 * @example [URI] [http://ubicatucomida.com/contactanos]
	 */
	public function contacta()
	{
		$datos = array(
			'js' => array('correo'), //Se indica el archivo JS
			'css' => array('correo'), //Se indica el archivo CSS
			'titulo' => "Contactanos" //Se establece el titulo de la página
		);
		if($this->session->has_userdata('nivel')) //Si existe session
			$datos = array('contenido' => $this->usuario->obtenerPropiaInformacion($this->session->userdata('idUser'))); //Se obtienen los datos de la persona
		$this->load->view('/includes/header', $datos); //Se carga el header
		$this->load->view('contactus', $datos); //Se carga la vista principal
		$this->load->view('/modales/modal_correo'); //Se cargan los modales
		$this->load->view('/includes/footer', $datos); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para el perfil de la persona]
	 * @category [Inicio]
	 * 
	 * Función perfil para este controlador.
	 *
	 * Se carga el header y el footer, en caso de existir una session iniciada
	 * se cargan los datos de perfil de la persona en cuestion, si es lo contrario
	 * se carga una página de error 401.
	 * 
	 * @example [URI] [http://ubicatucomida.com/perfil]
	 */
	public function perfil()
	{
		$data['titulo'] = "Tu perfil"; //Se establece el titulo de la página
		$this->load->view('/includes/header', $data); //Se carga el header
		if($this->session->has_userdata('nivel')) //Si existe session iniciada
		{
			$datos = array('contenido' => $this->usuario->obtenerPropiaInformacion($this->session->userdata('idUser'))); //Se otienen los datos de la persona
			if($this->session->userdata('nivel')==1) //Si es cliente
				$this->load->view('/sidebars/sidebar_cliente'); //Se carga su sidebar
			elseif($this->session->userdata('nivel')==2) //Si es restaurantero
				$this->load->view('/sidebars/sidebar_restaurantero'); //Se carga su sidebar
			elseif($this->session->userdata('nivel')==3) //Si es administrador
				$this->load->view('/sidebars/sidebar_administrador'); //Se carga su sidebar
			$this->load->view('perfil', $datos); //Se carga la vista de perfil
		}
		else //Si no hay session
			$this->load->view('/errors/error401'); //Se carga la página de error
		$this->load->view('/includes/footer'); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para el carrito del cliente]
	 * @category [Inicio]
	 * 
	 * Función carrito para este controlador.
	 *
	 * Aquí se pueden ver los pedidos o compras realizadas por las personas
	 * mientras tengan activas sus sessiones, también podran comprar más
	 * de una ves un solo producto.
	 * 
	 * @example [URI] [http://ubicatucomida.com/carrito]
	 */
	public function carrito()
	{
		$data = array(
			'css' => array('carrito'), //Se establece el archivo CSS a usar
			'titulo' => "Tu carrito" //Se establece el titulo de la página
		);
		$this->load->view('/includes/header', $data); //Se carga el header
		if($this->session->has_userdata('nivel')) //Si hay session iniciada
		{
			$datos = array('contenido' => $this->usuario->obtenerPropiaInformacion($this->session->userdata('idUser')));
			if($this->session->userdata('nivel')==1) //Si es cliente
				$this->load->view('/sidebars/sidebar_cliente'); //Se carga su sidebar
			elseif($this->session->userdata('nivel')==2) //Si es restaurantero
				$this->load->view('/sidebars/sidebar_restaurantero'); //Se carga su sidebar
			elseif($this->session->userdata('nivel')==3) //Si es administrador
				$this->load->view('/sidebars/sidebar_administrador'); //Se carga su sidebar
			$this->load->view('carrito', $datos); //Se carga la vista de carrito
		}
		else //Si no hay session
			$this->load->view('/errors/error401'); //Se carga la página de error 401
		$this->load->view('/includes/footer'); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Inicio]
	 * 
	 * Función ayuda para este controlador.
	 *
	 * Se establece el titulo del header, se carga este mismo. De igual
	 * se carga la vista principal y el footer.
	 * 
	 * @example [URI] [http://ubicatucomida.com/ayuda]
	 */
	public function ayuda()
	{
		$datos['titulo'] = "Ayuda"; //Se establece el titulo de la pagina
		$this->load->view('/includes/header', $datos); //Se carga el header de la pagina
		$this->load->view('ayuda'); //Se carga la vista ayuda
		$this->load->view('/includes/footer'); //Se carga el footer de la pagina
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Eduardo Leonardo Jimenez Osorio] <[<ejimenez@gmail.com>]>
	 * @version [1] [Version final para cargar las politicas de privacidad]
	 * @category [Inicio]
	 * 
	 * Función politicas para este controlador.
	 *
	 * Se carga la página de politicas de privacidad
	 * 
	 * @example [URI] [http://ubicatucomida.com/politicas]
	 */
	public function politicas()
	{
		$datos['titulo'] = "Politicas de privacidad"; //Se establece el titulo de la pagina
		$this->load->view('/includes/header', $datos); //Se carga el header de la pagina
		$this->load->view('politicas'); //Se carga la vista de politicas
		$this->load->view('/includes/footer'); //Se carga el footer de la pagina
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Eduardo Leonardo Jimenez Osorio] <[<ejimenez@gmail.com>]>
	 * @version [1] [Version final para cargar la opción de ubicame]
	 * @category [Inicio]
	 * 
	 * Función ubica para este controlador.
	 *
	 * Se carga la página de ubicame.
	 * 
	 * @example [URI] [http://ubicatucomida.com/inicio/ubica]
	 */
	public function ubica(){
		$datos['titulo'] = "Ubicame"; //Se establece el titulo del header
		$this->load->view('/includes/header', $datos); //Se carga el header
		$this->load->view('ubica'); //Se carga la vista de ubicame
		$this->load->view('/includes/footer'); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Héctor Quintero] <[<hqmf@gmail.com>]>
	 * @version [1] [Version final obtener los codigos postales]
	 * @category [Inicio]
	 *
	 * Función obtenerCodigos para este controlador.
	 *
	 * Se manda el id del municipio de cual se quieren extraer sus
	 * respectivos codigos postales y se mandan de regreso a la vista.
	 * 
	 * @example [URI] [http://ubicatucomida.com/agregar_restaurante]
	 */
	public function obtenerCodigos($idMunicipio)
	{
		echo json_encode($this->ubicacion->obtenerCodigos($idMunicipio)); //Se manda id del municipio
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Héctor Quintero] <[<hqmf@gmail.com>]>
	 * @version [1] [Version final para obtener las colonias]
	 * @category [Errores]
	 * 
	 * Función obtenerColonias para este controlador.
	 *
	 * Se manda el id del codigo postal de la zona para poder obtener sus
	 * respectivas colonias y regresar estas a la vista.
	 * 
	 * @example [URI] [http://ubicatucomida.com/agregar_restaurante]
	 */
	public function obtenerColonias($idCodigo)
	{
		echo json_encode($this->ubicacion->obtenerColonias($idCodigo)); //Se manda id del codigo postal
	}
}
