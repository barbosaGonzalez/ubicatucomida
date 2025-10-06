<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pruebas extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->library('unit_test');
		//Do your magic here
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de para las pruebas de la página]
	 * @category [Pruebas]
	 * 
	 * Función Index para este controlador.
	 *
	 * Esta función es la primera que se ejecuta al
	 * momento de cargar el controlador si no es que
	 * se especifica la carga de alguno otro.
	 *
	 * Se establecen diferentes tipos de pruebas unitarias, se obtienen
	 * estadisticas  y se cargan estos en una vista especifica con el
	 * respectivo sidebar del usuario.
	 */
	public function index()
	{
		$this->unit->run($this->login->login('ejimenez', 'edleon'), 'is_array', 'Iniciar sesión', 'Prueba unitaria para iniciar sesión'); //Se prueba si el ogin funciona
		$this->unit->run($this->usuario->baja(98), 'is_bool', 'Dar de baja', 'Prueba unitaria para dar de baja a un usuario');
		$prueba = $this->platillos->agregarPlatillo(44, 'Romeritos', '39.45', 'arroz, algas, champiñones', '2', '50');
		$resultado = ($prueba>0);
		$this->unit->run($prueba, $resultado, 'Insertar platillo', 'Prueba unitaria para poder insertar un platillo a un restaurante');
		$this->unit->run($this->usuario->obtenerUsuarios(), 'is_array', 'Obtener todos los usuarios', 'Prueba unitaria para obtener todos los usuarios');
		$this->unit->run($this->restaurantes->eliminar(56), 'is_bool', 'Elimnar restaurante', 'Prueba unitaria para eliminar un restaurante');
		$datos['prueba'] = $this->unit->report();
		$this->load->view('includes/header'); //Se carga el header
		if($this->session->userdata('nivel')==1) //Si es cliente
			$this->load->view('/sidebars/sidebar_cliente'); //Se carga su sidebar
		elseif($this->session->userdata('nivel')==2) //Si es restaurantero
			$this->load->view('/sidebars/sidebar_restaurantero'); //Se carga su sidebar
		elseif($this->session->userdata('nivel')==3) //Si es administrador
			$this->load->view('/sidebars/sidebar_administrador'); //Se carga su sidebar
		$this->load->view('pruebas', $datos); //Se carga la vista para las pruebas
		$this->load->view('includes/footer'); //Se carga el footer
		$prueba = $this->login->login('ejimenez', 'edleon');
		$nombre = "Ejemplo"; //Nombre de la prueba
		$datos['prueba'] = $this->unit->run($prueba, 'is_array', $nombre); //Se estalecen array con las estadisticas
		$this->load->view('pruebas', $datos); //Se carga la vista para las pruebas
		$this->load->view('includes/footer'); //Se carga el footer
	}

}

/* End of file pruebas.php */
/* Location: ./application/controllers/pruebas.php */