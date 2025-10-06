<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuario_model extends CI_Model {
	public function __construct()
	{
		/**
		* Niveles de estatus
			1 inactivo y verificado
			2 correo enviado y no verificado
			3 activo y verificado
		*/
		parent::__construct();
		$this->load->database();
		//Do your magic here
	}
	
	public function obtenerUsuarios()
	{  //ya es active record
		$this->db->select('id_usuario, nombre, appat, apmat, nick, correo, telefono');
		$this->db->where('nivel',1);
		$this->db->where('estatus',3);
		$result = $this->db->get('usuarios');
		//$result = $this->db->query("SELECT id_usuario, nombre, appat, apmat, nick, correo, telefono FROM usuarios WHERE nivel=1");
		return $result->result_array();
	}

	public function perfil($id, $nombre, $apellidoPaterno, $apellidoMaterno, $correo, $domicilio, $colonia, $ciudad, $telefono, $credit_card)
	{
		$this->db->insert('usuarios', array(
			'nombre' => $nombre,
			'apellidoPaterno' => $apellidoPaterno,
			'apellidoMaterno' => $apellidoMaterno,
			'correo' => $correo,
			//'idColonia' => $idColonia,
			'domicilio' => $domicilio,
			'colonia' => $colonia,
			'ciudad' => $ciudad,
			'telefono' => $telefono,
			'numeroTarjeta' => $credit_card
		));
		return $this->db->insert_id();
	}

	public function obtenerRestauranteros()
	{  //ya es active record
		$this->db->select('id_usuario, nombre, appat, apmat, nick, correo, telefono');
		$this->db->where('nivel',2);
		$this->db->where('estatus',3);
		$result = $this->db->get('usuarios');
		//$result = $this->db->query("SELECT id_usuario, nombre, appat, apmat, nick, correo, telefono FROM usuarios WHERE nivel=2");
		return $result->result_array();
	}

	public function validarNick($nick)
	{
		$sql = "SELECT COUNT(*) AS result FROM usuarios WHERE nick = '".$nick."'";
		$query = $this->db->query($sql);
		return $query->row();
	}

	public function validarCorreo($correo)
	{
		$sql = "SELECT COUNT(*) AS result FROM usuarios WHERE correo = '".$correo."'";
		$query = $this->db->query($sql);
		return $query->row();
	}

	public function registrar($nivel, $nombre, $ap_pat, $ap_mat, $nick, $correo, $pass, $domicilio, $colonia, $ciudad, $telefono, $credit_card, $imagen) //Active
	{
		$this->db->insert('usuarios', array(
			'nivel' => $nivel,
			'nombre' => $nombre,
			'appat' => $ap_pat,
			'apmat' => $ap_mat,
			'nick' => $nick,
			'correo' => $correo,
			'password' => $pass,
			'estatus' => 2,
			'domicilio' => $domicilio,
			'colonia' => $colonia,
			'ciudad' => $ciudad,
			'telefono' => $telefono,
			'num_tarjeta' => $credit_card,
			'foto' => $imagen,
			'fecha_creacion' => date("Y-m-d H:i:s", time())
		));
		return $this->db->insert_id();
	}

	public function baja($id)
	{
		if($result=$this->db->query("UPDATE usuarios SET estatus=1 WHERE id_usuario=$id"))
			return true;
		else
			return false;
	}

	public function obtenerPropiaInformacion($id) //Active
	{
		$result=$this->db->get_where('usuarios', array('id_usuario' => $id));
		return $result->result_array();
	}

	public function obtenerNombres() //Active
	{
		$this->db->select('id_usuario, nombre, appat, apmat');
		$this->db->where('nivel', 2);
		$result = $this->db->get('usuarios');
		return $result->result_array();
	}

	public function editar($id, $nombre, $ap_pat, $ap_mat, $nick, $correo, $pass, $domicilio, $colonia, $ciudad, $telefono, $credit_card, $imagen)
	{
		$actualizado = true;
		if($imagen != "")
		{
			if($result=$this->db->query("UPDATE usuarios SET nombre='".$nombre."', appat='".$ap_pat."', apmat='".$ap_mat."', nick='".$nick."', correo='".$correo."', password='".$pass."', domicilio='".$domicilio."', colonia='".$colonia."', ciudad='".$ciudad."', telefono='".$telefono."', num_tarjeta='".$credit_card."', foto='".$imagen."' WHERE id_usuario=$id"))
				$actualizado = true;
			else
				$actualizado = false;
		}
		elseif($imagen == "")
		{
			if($result=$this->db->query("UPDATE usuarios SET nombre='".$nombre."', appat='".$ap_pat."', apmat='".$ap_mat."', nick='".$nick."', correo='".$correo."', password='".$pass."', domicilio='".$domicilio."', colonia='".$colonia."', ciudad='".$ciudad."', telefono='".$telefono."', num_tarjeta='".$credit_card."' WHERE id_usuario=$id"))
				$actualizado = true;
			else
				$actualizado = false;
		}
		return $actualizado;
	}
}