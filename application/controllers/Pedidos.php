<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pedidos extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de los pedidos al restaurantero]
	 * @category [Pedidos]
	 * 
	 * Función Index para este controlador.
	 *
	 * Esta función es la primera que se ejecuta al
	 * momento de cargar el controlador si no es que
	 * se especifica la carga de alguno otro.
	 *
	 * Se establece el titulo del header, se carga este mismo. De igual
	 * manera se obtienen los pedidos del restaurantero en cuestion y se
	 * carga el sidebar correspontiende así como la vista de los pedidos.
	 * 
	 * @example [URI] [http://ubicatucomida.com/pedidos]
	 */
	public function index()
	{
		$data['titulo'] = 'Tus pedidos'; //Se carga el titulo del header
		$this->load->view('/includes/header', $data); //Se carga el header
		if($this->session->has_userdata('nivel') && $this->session->userdata('nivel')==2) //Si es un restaurantero
		{
			$datos = array(
				'pedidos' => $this->pedidos->obtener() //Se obtienen sus pedidos
			);
			$this->load->view('/sidebars/sidebar_restaurantero'); //Se carga su sidebar
			$this->load->view('/ver/ver_pedidos', $datos); //Se carga la vista con sus pedidos
			$this->load->view('/modales/modal_unico'); //Se carga un modal
		}
		else //Si no
			$this->load->view('/errors/error401'); //Se carga la pagina de error
		$data['js'] = array('pedidoss'); //Se establece un array con los javascript a ejecutar
		$this->load->view('/includes/footer', $data); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para agregar pedidos]
	 * @category [Pedidos]
	 * 
	 * Función agregar para este controlador.
	 *
	 * Se obtienen los datos necesarios para hacer el registro de un nuevo
	 * pedido en la base de datos, de igual manera si esto fue exitoso o no
	 * se lleva un registro en una bitacora.
	 * 
	 * @example [URI] [http://ubicatucomida.com/restaurantes/index/2]
	 */
	public function agregar()
	{
		$idRestaurante = $this->input->post('idRestaurante'); //Se obtiene el id del restaurante
		$idPlatillo = $this->input->post('idPlatillo'); //Se obtiene el id del platillo
		$idUsuario = $this->input->post('idUsuario'); //Se obtiene el id del usuario
		$total = $this->input->post('total'); //Se obtiene el total del pedido
		$id = $this->pedidos->agregar($idPlatillo, $idRestaurante, $idUsuario, $total); //Se guardan los datos
		if($id>0) //Si se guardo exitosamente
		{
			$this->bitacora->agregar($id, 'Pedido agregado con éxito'); //Se registra en bitacora
			echo json_encode(array('status' => 'OK')); //Se retorna mensaje de error
		}
		else //Si no
		{
			$this->bitacora->agregar($id, 'Pedido no agregado con éxito'); //Se registra en bitacora
			echo json_encode(array('status' => 'NO')); //Se retorna mensaje de error
		}
	}
}