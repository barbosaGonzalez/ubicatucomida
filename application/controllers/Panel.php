<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Panel extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de panel de usuario]
	 * @category [Panel]
	 * 
	 * Función Index para este controlador.
	 *
	 * Esta función es la primera que se ejecuta al
	 * momento de cargar el controlador si no es que
	 * se especifica la carga de alguno otro.
	 *
	 * Se manda el titulo al header, se carga el sidebar de navegación
	 * así con el panel de datos correspondientes.
	 * 
	 * @example [URI] [http://ubicatucomida.com/panel]
	 */
	public function index()
	{
		$data['titulo'] = 'Tu panel'; //Titulo en header
		$this->load->view('/includes/header', $data); //Se carga vista del header
		if($this->session->has_userdata('nivel')) //En caso de existir session iniciada
		{
			if($this->session->userdata('nivel')==1) //Si el nivel del usuario es cliente
			{
				$this->load->view('/sidebars/sidebar_cliente'); //Se carga su sidebar
				$this->load->view("/panel/panel_clientes"); //Se carga su panel
			}
			if($this->session->userdata('nivel')==2) //Si el nivel del usuario es restaurantero
			{
				$datos = array(
					'restaurantes'=> $this->restaurantes->obtenerRestauranteCorto(), //Se obtienen sus restaurantes
					'platillos' => $this->platillos->obtener($this->session->userdata('idUser')), //Se obtienen sus platillos
					'pedidos' => $this->pedidos->obtener(), //Se obtienen sus pedidos
					'complementos' => $this->complementos->obtener($this->session->userdata('idUser')) //Se obtienen sus complementos
				);
				$this->load->view("/sidebars/sidebar_restaurantero"); //Se carga su sidebar
				$this->load->view("/panel/panel_restauranteros", $datos); //Se carga su panel
			}
			if($this->session->userdata('nivel')==3) //Si el nivel del usuario es administador
			{
				$this->load->view("/sidebars/sidebar_administrador"); //Se carga su sidebar
				$this->load->view("/panel/panel_administradores"); //Se carga su panel
			}
		}
		else //En caso de no existir sesion
			$this->load->view('/errors/error401'); //Cargar página de error
		$this->load->view("/includes/footer"); //Cargar vista del footer
	}
}