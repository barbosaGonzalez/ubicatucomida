<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para la vista del login]
	 * @category [Login]
	 * 
	 * Función Index para este controlador.
	 *
	 * Esta función es la primera que se ejecuta al
	 * momento de cargar el controlador si no es que
	 * se especifica la carga de alguno otro.
	 *
	 * Carga la vista principal de login donde el usuario podra
	 * ingresar sus datos y navegar de una buena manera en la página.
	 * 
	 * @example [URI] [http://ubicatucomida.com/login]
	 */
	public function index()
	{
		$datos = array(
			'js' => array('login'), //Se establece el archivo JS a usar 
			'css' => array('login'), //Se establece el archivo CSS a usar
			'titulo' => "Inicia sesión" //Se establece el titulo de la página
		);
		$this->load->view('/includes/header', $datos); //Se carga el header
		$this->load->view('login'); //Se carga la vista principal
		$this->load->view('/modales/modal_unico'); //Se carga el modal del login
		$this->load->view('/includes/footer', $datos); //Se carga el footer
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para veriicar la existencia de una persona]
	 * @category [Login]
	 * 
	 * Función verificar para este controlador.
	 *
	 * Esta sirve para ver si la persona que intenta loguarse esta registrada
	 * en la base de datos, de ser esto correscto se inicia la session y si fue
	 * requerido por esta ultima iniciar la cookie.
	 */
	public function verificar()
	{
		$username = $this->input->post('nickname'); //Se obtiene valor del input de la vista
		$contrasena = $this->input->post('contrasena'); //Se obtiene valor del input de la vista
		$pass = md5($contrasena); //Se codifica la contraseña
		$recuerdame = $this->input->post('recuerdame'); //Se obtiene valor del chekbox de la vista
		$user = $this->login->login($username, $pass); //Se comparan los datos con los guardados en la base de datos
		$numeroUsuarios = count($user); //Se cuenta el total de registros retornados
		$this->user = $user;
		if($numeroUsuarios>=1) //Si el usuario existe
		{
			if($user[0]->estatus==3) //Si el usuario esta activo
			{
				$estatus = true;
				$id=$user[0]->id_usuario; //Se obtiene el id del usuario que quiere loguarse
				$nick = $user[0]->nick; //Se obtiene el nickname del usuario que quiere loguarse
				$nivel = $user[0]->nivel; //Se obtiene el nivel del usuario que quiere loguarse
				$direcccion = $user[0]->domicilio." ".$user[0]->colonia; //Se obtiene la dirección del usuario que quiere loguarse
				$nombre_completo = $user[0]->nombre.' '.$user[0]->appat.' '.$user[0]->apmat; //Se obtiene el nombre completo del usuario que quiere loguarse
				$foto = $user[0]->foto; //Se obtiene la foto del usuario que quiere loguarse
				$userdata=array(
					"idUser"=>$id, //Se carga el idUser de la persona en la session
					"nivel"=> $nivel, //Se carga el nivel de la persona en la session
					"nick"=>$nick, //Se carga el nickname de la persona en la session
					"nombre_completo"=> $nombre_completo, //Se carga el nombre completo de la persona en la session
					"direccion" =>$direcccion, //Se carga la dirección de la persona en la session
					"foto" => $foto //Se carga la foto de la persona en la session
				);
				$this->session->set_userdata( $userdata ); //Se crea la session
				if($recuerdame=="true") //Si se pide hacer la cookie
				{
					$cookie = array(
					'name'   => 'informacion', //Se carga el nombre de la cookie
					'value'  => $id."-".$nivel."-".$nick."-".$nombre_completo,//Se carga el valor de la cookie
					'expire' => +604800 //Se establece el perdiodo de vida de la cookie
					);
					set_cookie($cookie); //Se crea la cookie
				}
			}
			$this->bitacora->agregar($user[0]->id_usuario, 'Usuario logueado con éxito'); //Registar en bitacora logueo exitoso
			echo json_encode(array('status' => 'OK', 'nivel' => $user[0]->nivel, 'id' => $user[0]->id_usuario, 'estado' => $user[0]->estatus)); //Se regresan los datos principales de la persona que se logueara
		}
		elseif ($numeroUsuarios == 0) //Si el usuario no existe
		{
			$this->bitacora->agregar('0', 'Usuario no logueado con éxito'); //Registrar en bitacora que no existe
			echo json_encode(array('status' => 'NO')); //Retornar mensaje de error
		}
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para activar a una persona inactiva]
	 * @category [Login]
	 * 
	 * Función activar para este controlador.
	 *
	 * En caso de que la persona que guste loguearse se encuentre inactiva se
	 * podra loguear sin mucho problema.
	 */
	public function activar()
	{
		//$id = $this->input->post('id'); //Se recive el id de la persona
		if($this->login->activar($$this->input->post('id'))) //Si se pudo activar
			echo json_encode(array('status' => 'OK')); //Se regresa un ok
		else //Si no
			echo json_encode(array('status' => 'NO')); //Se regresa un no
	}

	/**
	 * @package [root]\[application]\[controllers]
	 * @author [Edsel Barbosa Gonzalez] <[<barbosa_gonzalez@outlook.com>]>
	 * @version [1] [Version final para terminar la session]
	 * @category [Login]
	 * 
	 * Función logout para este controlador.
	 *
	 * Sirve para desloguarte de la página, perdiendo así la session
	 * y tambien la cookie.
	 */
	public function logout()
	{
		$cookie = array(
			'name'   => 'informacion', //Se busca la session por nombre
			'value'  => '', //Se le borran los valores
			'expire' => 0 //Se pone a cero o nula
		);
		delete_cookie($cookie); //Se borra la cookie
		$this->session->sess_destroy(); //Se destruye la session
		header("Location:".base_url()."inicio"); //Se redirecciona a la página de inicio
	}
}