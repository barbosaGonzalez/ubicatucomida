<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Complementos extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de la vista para agregar complemtneos]
	 * @category [Complementos]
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
	 * @example [URI] [http://ubicatucomida.com/agregar_complemento]
	 */
	public function index()
	{
		$data['titulo'] = 'Agregar complemento'; //Se establece el titulo de la página
		$data['js'] = array('complementos'); //Se establece que archivo JS se ocupara
		$this->load->view('/includes/header', $data); //Se carga el header
		if($this->session->has_userdata('nivel') && $this->session->userdata('nivel')==2) //Si hay sessio iniciada
		{
			$datos = array('restaurantes' => $this->restaurantes->obtenerRestauranteCorto()); //Se obtienen nombres y ids de restaurantes
			$this->load->view('/sidebars/sidebar_restaurantero'); //Se carga el sidebar del restaurantero
			$this->load->view('/agregar/agregar_complementos', $datos); //Se carga la vista principal
		}
		else //En caso de no existir session
			$this->load->view('/errors/error401'); //Se carga la página de error 401
		$this->load->view('/includes/footer', $data); //Se carga el foote
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para agregar complementos]
	 * @category [Complementos]
	 * 
	 * Función agregarComplementos para este controlador.
	 *
	 * Se obtiene los datos importantes de un complemento y se guardan estos
	 * en una base de datoss, dependiendo su inserccion se mandan mensajes y
	 * se registra esta acción en la base de datos.
	 */
	public function agregarComplemento()
	{
		$nombre = $this->input->post('nombreComplemento'); //Se obtiene valor del input de la vista
		$precio = $this->input->post('precioComplemento'); //Se obtiene valor del input de la vista
		$idRestaurante = $this->input->post('idRestaurante'); //Se obtiene valor del input de la vista
		//$id = $this->complementos->registrar($nombre, $precio, $idRestaurante);
		//$id=1;
		if(($this->complementos->registrar($nombre, $precio, $idRestaurante))>0) //Si se agrega exitosamente el complemento
		{
			$this->bitacora->agregar($id, 'Complemento agregado con éxito'); //Registrar exitosamente en bitacora
			echo json_encode(array('status' => 'OK', 'nombre'=>$nombre, 'precio'=>$precio, 'id_restaurante'=>$idRestaurante)); //Se manda mensaje afirmativo y los datos importantes del complemento
		}
		else
		{
			$this->bitacora->agregar($id, 'Complemento no agregado con éxito'); //Registrar negativamente en bitacora
			echo json_encode(array('status' => 'NO')); //Se manda mensaje negativo
		}
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para eliminar un complemento]
	 * @category [Complementos]
	 * 
	 * Función eliminarComplento para este controlador.
	 *
	 * Recibe el id del complemento a eliminar y ejecuta esta acción en la
	 * base de datos directamente.
	 */
	public function eliminarComplemento($idComplemento)
	{
		//$eliminado = $this->complementos->eliminar($idComplemento);
		if($this->complementos->eliminar($idComplemento)) //Si el complemento fue eliminado con exito
		{
			$this->bitacora->agregar($idComplemento, 'Complemeto eliminado con éxito'); //Se registra exitosamente en bitacora
			echo json_encode(array('status' => "OK")); //Se manda mensaje de afirmación
		}
		else //Si no lo fue
		{
			$this->bitacora->agregar($idComplemento, 'Complemento no eliminado con éxito'); //Se registra negativamente en bitacora
			echo json_encode(array('status' => "NO")); //Se manda mensaje de error
		}
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de la vista para editar complementos]
	 * @category [Complementos]
	 * 
	 * Función editarComplemento para este controlador.
	 *
	 * Se obtiene el id del complemento a editar y se extrae de la base de datos
	 * su informacion y se muestra en la vista correspondiente.
	 */
	public function editarComplemento($idComplemento)
	{
		$data['titulo'] = 'Editar complemento'; //Se establece el titulo de la página
		$this->load->view('/includes/header', $data); //Se carga el header
		if($this->session->has_userdata('nivel') && $this->session->userdata('nivel')==2) //Si hay session y es restaurantero
		{
			$this->load->view("/sidebars/sidebar_restaurantero"); //Se carga su sidebar
			var_dump($idComplemento); //Se muestra algo
		}
		else //Si no hay session
			$this->load->view('/errors/error401'); //Se carga página error 401
		$this->load->view("/includes/footer"); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final de la vista para ver todos los complementos]
	 * @category [Complementos]
	 * 
	 * Función verComplementos para este controlador.
	 *
	 * Se muestran todos y cada uno de los complementos de cada restaurantero,
	 * siempre y cuando tengan session iniciada, si no se muestra página de error.
	 * 
	 * @example [URI] [http://ubicatucomida.com/ver_complementos]
	 */
	public function verComplementos()
	{
		$data['titulo'] = 'Tus complementos'; //Se establece el titulo de la página
		$this->load->view('/includes/header', $data); //Se carga el header
		if($this->session->has_userdata('nivel') && $this->session->userdata('nivel')==2) //Si hay session y es restaurantero
		{
			$datos = array(
				'complementos'=> $this->complementos->obtener($this->session->userdata('idUser')) //Se obtienen los complementos del restaurantero
			);
			$this->load->view("/sidebars/sidebar_restaurantero"); //Se carga su sidebar
			$this->load->view("/ver/ver_complementos", $datos); //Se carga la página principal con los complementos a mostrar
			$this->load->view("/modales/modal_unico"); //Se carga un modal necesario
		}
		else
			$this->load->view('/errors/error401'); //Se carga página de error 401
		$data['js'] = array('complementos'); //Se indica que archivo JS ocupará la página
		$this->load->view("/includes/footer", $data); //Se carga el footer
	}
}