<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Platillos extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de la vista para agregar platillos]
	 * @category [Platillos]
	 * 
	 * Función Index para este controlador.
	 *
	 * Esta función es la primera que se ejecuta al
	 * momento de cargar el controlador si no es que
	 * se especifica la carga de alguno otro.
	 *
	 * Se establece el titulo del header, se carga este mismo y el footer. También se establece
	 * que archivos JS son necesario, y en caso de existir session iniciada
	 * mostrar la vista principal, de lo contrario una pagina de eror.
	 * 
	 * @example [URI] [http://ubicatucomida.com/agregar_platillo]
	 */
	public function index()
	{
		$data['titulo'] = 'Agregar platillo'; //Se establece el titulo de la página
		$data['js'] = array('platillos'); //Se indica que archivo JS se ocupara en la página
		$this->load->view('/includes/header', $data); //Se carga el header
		if($this->session->has_userdata('nivel') && $this->session->userdata('nivel')==2) //Si hay session y es restaurantero
		{
			$datos = array(
				'restaurantes' => $this->restaurantes->obtenerRestauranteCorto() //Obtener datos importantes de sus propios restaurantes
			);
			$this->load->view('/sidebars/sidebar_restaurantero'); //Se carga su sidebar
			$this->load->view('/agregar/agregar_platillo', $datos); //Se carga la vista principal para agregar platillos
		}
		else
			$this->load->view('/errors/error401'); //Se carga una página de error 401
		$this->load->view('/includes/footer', $data); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para agregar un platillo]
	 * @category [Platillos]
	 * 
	 * Función agregarPlatillo para este controlador.
	 *
	 * Se obtiene los datos importantes de un platillo y se guardan estos
	 * en una base de datoss, dependiendo su inserccion se mandan mensajes y
	 * se registra esta acción en la base de datos.
	 */
	public function agregarPlatillo()
	{
		$idRestaurante = $this->input->post('idRestaurante'); //Se obtiene valor del input de la vista
		$nombre = $this->input->post('nombrePlatillo'); //Se obtiene valor del input de la vista
		$precio = $this->input->post('precioPlatillo'); //Se obtiene valor del input de la vista
		$ingredientes = $this->input->post('ingredientesPlatillo'); //Se obtiene valor del input de la vista
		$personas = $this->input->post('personasPlatillo'); //Se obtiene valor del input de la vista
		$calorias = $this->input->post('caloriasPlatillo'); //Se obtiene valor del input de la vista
		//$id = $this->platillos->registrar($idRestaurante, $nombre, $precio, $ingredientes, $personas, $calorias);
		if(($this->platillos->registrar($idRestaurante, $nombre, $precio, $ingredientes, $personas, $calorias))>0) //Si el platillo es agregado exitosamente
		{
			$this->bitacora->agregar($id, 'Platillo agregado con éxito'); //Se registra exitosamente en bitacora
			echo json_encode(array('status' => 'OK')); //Se manda un mensaje de confirmación
		}
		else //Si no
		{
			$this->bitacora->agregar($id, 'Platillo no agregado con éxito'); //Se registra negativamente en bitacora
			echo json_encode(array('status' => 'NO')); //Se manda un mensaje de error
		}
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para eliminar platillos]
	 * @category [Platillos]
	 * 
	 * Función eliminarPlatillo para este controlador.
	 *
	 * Recibe el id del platillo a eliminar y ejecuta esta acción en la
	 * base de datos directamente.
	 */
	public function eliminarPlatillo($idPlatillo)
	{
		//$eliminado = $this->platillos->eliminar($idPlatillo);
		if($this->platillos->eliminar($idPlatillo)) //Si se elimina exitosamente el platillo
		{
			$this->bitacora->agregar($idPlatillo, 'Platillo eliminado con éxito'); //Se registra exitosamente en bitacora
			echo json_encode(array('status' => "OK")); //Se regresa un mensaje de afirmación
		}
		else
		{
			$this->bitacora->agregar($idPlatillo, 'Platillo no eliminado con éxito'); //Se registra negativamente en bitacora
			echo json_encode(array('status' => "NO")); //Se regresa un mensaje negativo
		}
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version de la vista para editar un platillo]
	 * @category [Platillos]
	 * 
	 * Función editarPlatillo para este controlador.
	 *
	 * Se obtiene el id del platillo a editar y se extrae de la base de datos
	 * su informacion y se muestra en la vista correspondiente.
	 * 
	 * @example [URI] [http://ubicatucomida.com/platillos/editarPlatillo/1]
	 */
	public function editarPlatillo($idPlatillo)
	{
		$data['titulo'] = 'Editar platillo'; //Se establece el titulo de la página
		$this->load->view('/includes/header', $data); //Se carga el header
		if($this->session->has_userdata('nivel') && $this->session->userdata('nivel')==2) //Si hay session y es restaurantero
		{
			$this->load->view("/sidebars/sidebar_restaurantero"); //Se carga su sidebar
			var_dump($idPlatillo); //Se muestra algo
		}
		else //Si no hay session
			$this->load->view('/errors/error401'); //Se carga una página de error 401
		$this->load->view("/includes/footer"); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para ver todos los platillos existentes]
	 * @category [Platillos]
	 * 
	 * Función verPlatillos para este controlador.
	 *
	 * Se muestran todos y cada uno de los complementos de cada restaurantero,
	 * siempre y cuando tengan session iniciada, si no se muestra página de error.
	 * 
	 * @example [URI] [http://ubicatucomida.com/ver_platillos]
	 */
	public function verPlatillos()
	{
		$data['titulo'] = 'Tus platillos'; //Se establece el titulo de la página
		$this->load->view('/includes/header', $data); //Se carga el header
		if($this->session->has_userdata('nivel') && $this->session->userdata('nivel')==2) //Si hay session y es restaurantero
		{
			$this->load->view("/sidebars/sidebar_restaurantero"); //Se carga su sidebar
			$datos = array(
				'platillos'=> $this->platillos->obtener($this->session->userdata('idUser')) //Se obtienen los platillos del restaurantero
			);
			$this->load->view("/ver/ver_platillos", $datos); //Se carga la vista principal con todos los platillos
		}
		else //Si no hay session
			$this->load->view('/errors/error401'); //Se carga una página de error 401
		$data['js'] = array('platillos'); //Se idica que JS se ocupara en la página
		$this->load->view("/includes/footer", $data); //Se carga el footer
	}
}