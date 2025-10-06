<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Error404 extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}
	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [2] [Version final de error 404]
	 * @category [Errores]
	 * 
	 * Función Index para este controlador.
	 *
	 * Esta función es la primera que se ejecuta al
	 * momento de cargar el controlador si no es que
	 * se especifica la carga de alguno otro.
	 *
	 * Se carga una página de error 404 en caso de que
	 * la ruta especificada en la URL no concuerda con
	 * algun controlador o funcion encontrada en el servidor.
	 * 
	 * @example [URI] [http://ubicatucomida.com/casitas]
	 */
	public function index()
	{
		$datos['titulo'] = "Error"; //Titulo de la página
		$this->load->view('/includes/header', $datos); //Se carga la cabecera HTML y se le pasa información
		$this->load->view('errors/error404'); //Se carga la página principal
		$this->load->view('/includes/footer'); //Se carga el pie de página HTML
	}
}